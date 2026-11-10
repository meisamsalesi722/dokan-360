<?php

namespace Tests\Feature;

use App\Models\Market\OnlinePayment;
use App\Models\Market\Order;
use App\Models\Market\Payment;
use Tests\Concerns\CreatesCompleteUsers;
use Tests\TestCase;

class PaymentCallbackTest extends TestCase
{
    use CreatesCompleteUsers;

    private function createPendingPayment(int $userId, float $amount, float $orderAmount): array
    {
        $onlinePayment = OnlinePayment::create([
            'amount' => $amount,
            'user_id' => $userId,
            'gateway' => 'zarinpal',
            'status' => 0,
        ]);

        $payment = Payment::create([
            'amount' => $amount,
            'user_id' => $userId,
            'status' => 0,
            'type' => 0,
            'paymentable_id' => $onlinePayment->id,
            'paymentable_type' => OnlinePayment::class,
        ]);

        $order = Order::create([
            'user_id' => $userId,
            'payment_id' => $payment->id,
            'order_final_amount' => $orderAmount,
            'payment_status' => 0,
            'order_status' => 1,
        ]);

        return [$order, $onlinePayment];
    }

    public function test_callback_rejects_an_order_owned_by_another_user()
    {
        $owner = $this->createCompleteUser();
        $other = $this->createCompleteUser();
        [$order, $onlinePayment] = $this->createPendingPayment($owner->id, 1000, 1000);

        $this->actingAs($other)
            ->get(route('customer.sales-process.payment-call-back', [$order, $onlinePayment]))
            ->assertForbidden();
    }

    public function test_callback_rejects_an_amount_mismatch()
    {
        $user = $this->createCompleteUser();
        [$order, $onlinePayment] = $this->createPendingPayment($user->id, 1000, 2000);

        $this->actingAs($user)
            ->get(route('customer.sales-process.payment-call-back', [$order, $onlinePayment]))
            ->assertForbidden();
    }

    public function test_guest_is_redirected_before_reaching_the_callback()
    {
        $user = $this->createCompleteUser();
        [$order, $onlinePayment] = $this->createPendingPayment($user->id, 1000, 1000);

        $this->get(route('customer.sales-process.payment-call-back', [$order, $onlinePayment]))
            ->assertRedirect();
    }
}
