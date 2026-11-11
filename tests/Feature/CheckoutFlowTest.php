<?php

namespace Tests\Feature;

use App\Http\Services\Payment\PaymentService;
use App\Models\Market\Adress;
use App\Models\Market\CartItem;
use App\Models\Market\City;
use App\Models\Market\Copan;
use App\Models\Market\Delivery;
use App\Models\Market\Order;
use App\Models\Market\OnlinePayment;
use App\Models\Market\Payment;
use App\Models\Province;
use Tests\Concerns\CreatesCompleteUsers;
use Tests\Concerns\CreatesProducts;
use Tests\TestCase;

class CheckoutFlowTest extends TestCase
{
    use CreatesCompleteUsers;
    use CreatesProducts;

    private function createAddress(int $userId): Adress
    {
        $province = Province::firstOrCreate(['name' => 'Tehran']);
        $city = City::firstOrCreate(['name' => 'Tehran', 'province_id' => $province->id]);

        return Adress::create([
            'user_id' => $userId,
            'province_id' => $province->id,
            'city_id' => $city->id,
            'postal_code' => '3456789013',
            'adress' => 'Checkout street',
            'no' => '1',
            'unit' => '2',
        ]);
    }

    private function prepareCheckout(array $productOverrides = [], int $quantity = 2): array
    {
        $user = $this->createCompleteUser();
        $product = $this->createProduct($productOverrides);

        CartItem::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'number' => $quantity,
        ]);

        $address = $this->createAddress($user->id);
        $delivery = Delivery::create(['name' => 'Express', 'amount' => 5000, 'status' => 1]);

        $this->actingAs($user)
            ->post(route('customer.sales-process.choose-address-and-delivery'), [
                'address_id' => $address->id,
                'delivery_id' => $delivery->id,
            ])
            ->assertRedirect(route('customer.sales-process.payment'));

        $order = Order::where('user_id', $user->id)->where('order_status', 0)->firstOrFail();

        return [$user, $product, $order];
    }

    private function mockGatewaySuccess(): void
    {
        $this->mock(PaymentService::class, function ($mock) {
            $mock->shouldReceive('zarinPal')->once()
                ->andReturn(redirect('https://sandbox.zarinpal.com/pg/StartPay/TEST-AUTHORITY'));
        });
    }

    public function test_cart_cannot_exceed_available_stock()
    {
        $user = $this->createCompleteUser();
        $product = $this->createProduct(['marketable_number' => 2]);

        $this->actingAs($user)
            ->post(route('customer.sales-process.add-to-cart', $product->slug), ['number' => 3])
            ->assertSessionHasErrors('number');

        $this->assertDatabaseMissing('cart_items', [
            'user_id' => $user->id,
            'product_id' => $product->id,
        ]);
    }

    public function test_cart_update_cannot_exceed_available_stock()
    {
        $user = $this->createCompleteUser();
        $product = $this->createProduct(['marketable_number' => 2]);
        $cartItem = CartItem::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'number' => 1,
        ]);

        $this->actingAs($user)
            ->post(route('customer.sales-process.update-cart'), ['number' => [$cartItem->id => 3]])
            ->assertSessionHasErrors('number.'.$cartItem->id);

        $this->assertDatabaseHas('cart_items', ['id' => $cartItem->id, 'number' => 1]);
    }

    public function test_checkout_rejects_quantities_above_stock()
    {
        $user = $this->createCompleteUser();
        $product = $this->createProduct(['marketable_number' => 2]);

        CartItem::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'number' => 3,
        ]);

        $address = $this->createAddress($user->id);
        $delivery = Delivery::create(['name' => 'Express', 'amount' => 5000, 'status' => 1]);

        $this->actingAs($user)
            ->post(route('customer.sales-process.choose-address-and-delivery'), [
                'address_id' => $address->id,
                'delivery_id' => $delivery->id,
            ])
            ->assertRedirect(route('customer.sales-process.cart'));

        $this->assertDatabaseMissing('orders', ['user_id' => $user->id]);
    }

    public function test_checkout_creates_an_order_item_snapshot()
    {
        [, $product, $order] = $this->prepareCheckout([], 2);

        $this->assertDatabaseHas('orders', ['id' => $order->id, 'payment_status' => 0]);
        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_id' => $product->id,
            'number' => 2,
        ]);
    }

    public function test_online_payment_starts_pending_and_freezes_stock()
    {
        [$user, $product, $order] = $this->prepareCheckout([], 2);

        $this->mockGatewaySuccess();

        $this->actingAs($user)
            ->post(route('customer.sales-process.payment-submit'), ['payment_type' => 1])
            ->assertRedirect('https://sandbox.zarinpal.com/pg/StartPay/TEST-AUTHORITY');

        $order->refresh();
        $payment = Payment::findOrFail($order->payment_id);
        $onlinePayment = OnlinePayment::findOrFail($payment->paymentable_id);

        $this->assertSame(0, (int) $payment->status);
        $this->assertSame(0, (int) $onlinePayment->status);
        $this->assertSame(2, (int) $product->fresh()->frozen_number);
        $this->assertSame(10, (int) $product->fresh()->marketable_number);
    }

    public function test_successful_callback_marks_the_order_paid_and_consumes_stock()
    {
        [$user, $product, $order] = $this->prepareCheckout([], 2);

        $this->mockGatewaySuccess();
        $this->actingAs($user)->post(route('customer.sales-process.payment-submit'), ['payment_type' => 1]);

        $order->refresh();
        $payment = Payment::findOrFail($order->payment_id);
        $onlinePayment = OnlinePayment::findOrFail($payment->paymentable_id);

        $this->mock(PaymentService::class, function ($mock) {
            $mock->shouldReceive('zarinPalVerify')->once()
                ->andReturn(['message' => ['success', 'paid']]);
        });

        $this->actingAs($user)
            ->get(route('customer.sales-process.payment-call-back', [$order, $onlinePayment]).'?Authority=TEST-AUTHORITY')
            ->assertRedirect(route('customer.home'));

        $this->assertSame(1, (int) $order->fresh()->payment_status);
        $this->assertSame(3, (int) $order->fresh()->order_status);
        $this->assertSame(1, (int) $payment->fresh()->status);
        $this->assertSame(0, (int) $product->fresh()->frozen_number);
        $this->assertSame(8, (int) $product->fresh()->marketable_number);
        $this->assertSame(2, (int) $product->fresh()->sold_number);
        $this->assertSame(0, CartItem::where('user_id', $user->id)->count());
        $this->assertNotNull($order->orderItems()->first()->final_total_price);
    }

    public function test_failed_callback_releases_frozen_stock()
    {
        [$user, $product, $order] = $this->prepareCheckout([], 2);

        $this->mockGatewaySuccess();
        $this->actingAs($user)->post(route('customer.sales-process.payment-submit'), ['payment_type' => 1]);

        $order->refresh();
        $payment = Payment::findOrFail($order->payment_id);
        $onlinePayment = OnlinePayment::findOrFail($payment->paymentable_id);

        $this->mock(PaymentService::class, function ($mock) {
            $mock->shouldReceive('zarinPalVerify')->once()
                ->andReturn(['message' => ['error', 'failed']]);
        });

        $this->actingAs($user)
            ->get(route('customer.sales-process.payment-call-back', [$order, $onlinePayment]).'?Authority=TEST-AUTHORITY');

        $this->assertSame(0, (int) $product->fresh()->frozen_number);
        $this->assertSame(10, (int) $product->fresh()->marketable_number);
        $this->assertSame(2, (int) $order->fresh()->payment_status);
        $this->assertSame(2, (int) $order->fresh()->order_status);
    }

    public function test_private_coupon_cannot_be_used_by_another_user()
    {
        [, , $order] = $this->prepareCheckout();
        $owner = $this->createCompleteUser();

        Copan::create([
            'code' => 'PRIVATE10',
            'amount' => 10,
            'amount_type' => 0,
            'type' => 1,
            'status' => 1,
            'start_date' => now()->subDay(),
            'end_date' => now()->addDay(),
            'user_id' => $owner->id,
        ]);

        $this->actingAs($order->user)
            ->post(route('customer.sales-process.copan-discount'), ['copan' => 'PRIVATE10'])
            ->assertSessionHasErrors('copan');

        $this->assertNull($order->fresh()->copan_id);
    }

    public function test_fixed_coupon_discount_is_capped_at_the_order_amount()
    {
        [$user, , $order] = $this->prepareCheckout();

        Copan::create([
            'code' => 'HUGE',
            'amount' => 9999999,
            'amount_type' => 1,
            'type' => 0,
            'status' => 1,
            'start_date' => now()->subDay(),
            'end_date' => now()->addDay(),
        ]);

        $base = (float) $order->original_price;

        $this->actingAs($user)
            ->post(route('customer.sales-process.copan-discount'), ['copan' => 'HUGE'])
            ->assertSessionHasNoErrors();

        $order->refresh();

        $this->assertSame(0.0, (float) $order->order_final_amount);
        $this->assertSame($base, (float) $order->order_copan_discount_amount);
    }

    public function test_a_coupon_cannot_be_reused_on_a_second_order()
    {
        $user = $this->createCompleteUser();
        $copan = Copan::create([
            'code' => 'ONCE',
            'amount' => 10,
            'amount_type' => 0,
            'type' => 0,
            'status' => 1,
            'start_date' => now()->subDay(),
            'end_date' => now()->addDay(),
        ]);

        Order::create([
            'user_id' => $user->id,
            'order_status' => 1,
            'payment_status' => 0,
            'copan_id' => $copan->id,
        ]);

        $product = $this->createProduct();
        CartItem::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'number' => 1,
        ]);
        $address = $this->createAddress($user->id);
        $delivery = Delivery::create(['name' => 'Express', 'amount' => 5000, 'status' => 1]);

        $this->actingAs($user)
            ->post(route('customer.sales-process.choose-address-and-delivery'), [
                'address_id' => $address->id,
                'delivery_id' => $delivery->id,
            ]);

        $this->actingAs($user)
            ->post(route('customer.sales-process.copan-discount'), ['copan' => 'ONCE'])
            ->assertSessionHasErrors('copan');
    }
}
