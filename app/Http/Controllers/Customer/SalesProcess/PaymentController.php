<?php

namespace App\Http\Controllers\Customer\SalesProcess;

use App\Models\Market\Copan;
use App\Models\Market\Order;
use Illuminate\Http\Request;
use App\Models\Market\Payment;
use App\Models\Market\Product;
use App\Models\Market\CartItem;
use App\Models\Market\CashPayment;
use App\Http\Controllers\Controller;
use App\Models\Market\OnlinePayment;
use App\Models\Market\Guarantee;
use Illuminate\Support\Facades\Auth;
use App\Models\Market\OfflinePayment;
use Illuminate\Support\Facades\DB;
use App\Models\Market\ProductColor;
use App\Http\Services\Payment\PaymentService;
use RuntimeException;

class PaymentController extends Controller
{
    public function payment()
    {
        $cartItems = CartItem::with(['product', 'color', 'guarantee'])->where('user_id', auth()->id())->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('customer.sales-process.cart');
        }

        $order = Order::where('user_id', Auth::user()->id)->where('order_status', 0)->first();

        if (! $order || ! $this->orderMatchesCart($order, $cartItems)) {
            return redirect()->route('customer.sales-process.address-and-delivery')
                ->with('alert-section-error', 'لطفا اطلاعات ارسال را دوباره تایید کنید');
        }

        return view('customer.sales-process.payment', compact('cartItems', 'order'));
    }


    public function copan(Request $request)
    {
        $validated = $request->validate([
            'copan' => 'required|string|max:255',
        ]);

        $code = trim($validated['copan']);

        $copan = Copan::where('code', $code)
            ->where('status', 1)
            ->where('start_date', '<', now())
            ->where('end_date', '>', now())
            ->first();

        if (! $copan) {
            return redirect()->back()->withErrors(['copan' => ['کد وارد شده نامعتبر است']]);
        }

        if ($copan->user_id !== null && (int) $copan->user_id !== (int) auth()->id()) {
            return redirect()->back()->withErrors(['copan' => ['کد وارد شده نامعتبر است']]);
        }

        $order = Order::where('user_id', auth()->id())->where('order_status', 0)->first();

        if (! $order) {
            return redirect()->back()->withErrors(['copan' => ['کد وارد شده نامعتبر است']]);
        }

        $alreadyUsed = Order::where('user_id', auth()->id())
            ->where('copan_id', $copan->id)
            ->whereKeyNot($order->id)
            ->whereNotIn('order_status', [2, 4, 5])
            ->exists();

        if ($alreadyUsed) {
            return redirect()->back()->withErrors(['copan' => ['این کد تخفیف قبلا توسط شما استفاده شده است']]);
        }

        $baseAmount = (float) ($order->original_price ?: $order->order_final_amount);

        if ($baseAmount <= 0) {
            return redirect()->back()->withErrors(['copan' => ['کد وارد شده نامعتبر است']]);
        }

        if ((int) $copan->amount_type === 0) {
            $copanDiscountAmount = $baseAmount * ((float) $copan->amount / 100);

            if ($copan->discount_ceiling !== null && $copanDiscountAmount > $copan->discount_ceiling) {
                $copanDiscountAmount = (float) $copan->discount_ceiling;
            }
        } else {
            $copanDiscountAmount = (float) $copan->amount;
        }

        $copanDiscountAmount = max(0, min($copanDiscountAmount, $baseAmount));
        $previousCopanDiscount = (float) $order->order_copan_discount_amount;
        $totalDiscount = (float) $order->order_total_products_discount_amount - $previousCopanDiscount + $copanDiscountAmount;

        $order->update([
            'copan_id' => $copan->id,
            'copan_object' => json_encode($copan),
            'order_final_amount' => $baseAmount - $copanDiscountAmount,
            'order_copan_discount_amount' => $copanDiscountAmount,
            'order_total_products_discount_amount' => $totalDiscount,
        ]);

        return redirect()->back()->with('alert-section-success', 'کد تخفیف شما با موفقیت اعمال شد');
    }


    public function paymentSubmit(Request $request, PaymentService $paymentService)
    {
        $request->validate([
            'payment_type' => 'required|in:1,2,3',
        ]);

        $userId = auth()->id();
        $cartItems = CartItem::with(['product'])->where('user_id', $userId)->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('customer.sales-process.cart')
                ->withErrors(['error' => 'سبد خرید شما خالی است']);
        }

        switch ((int) $request->payment_type) {
            case 1:
                $targetModel = OnlinePayment::class;
                $type = 0;
                break;
            case 2:
                $targetModel = OfflinePayment::class;
                $type = 1;
                break;
            default:
                $targetModel = CashPayment::class;
                $type = 2;
                break;
        }

        try {
            $result = DB::transaction(function () use ($userId, $targetModel, $type, $cartItems) {
                $order = Order::where('user_id', $userId)->where('order_status', 0)->lockForUpdate()->first();

                if (! $order) {
                    return ['outcome' => 'no_order'];
                }

                if ((int) $order->payment_status === 1) {
                    return ['outcome' => 'already_paid'];
                }

                if (! $this->orderMatchesCart($order, $cartItems)) {
                    return ['outcome' => 'cart_changed'];
                }

                $orderItems = $order->orderItems()->get();
                $products = $this->lockProducts($orderItems);

                $existingPayment = $order->payment_id
                    ? Payment::with('paymentable')->whereKey($order->payment_id)->first()
                    : null;

                $ownReserved = [];

                if ($existingPayment
                    && (int) $existingPayment->status === 0
                    && (int) $existingPayment->type === 0
                    && $existingPayment->paymentable
                    && (int) $existingPayment->paymentable->status === 0) {
                    foreach ($orderItems as $orderItem) {
                        $ownReserved[$orderItem->product_id] = ($ownReserved[$orderItem->product_id] ?? 0) + (int) $orderItem->number;
                    }
                }

                $this->ensureStockIsAvailable($orderItems, $products, $ownReserved);

                $pendingPayment = null;
                $paymented = null;

                if ($existingPayment) {
                    if ((int) $existingPayment->status === 0) {
                        $isReusable = (int) $existingPayment->type === $type
                            && $existingPayment->paymentable
                            && (int) $existingPayment->paymentable->status === 0;

                        if ($isReusable) {
                            $pendingPayment = $existingPayment;
                            $paymented = $existingPayment->paymentable;
                            $paymented->update(['amount' => $order->order_final_amount]);
                            $pendingPayment->update(['amount' => $order->order_final_amount]);
                        } else {
                            if ((int) $existingPayment->type === 0) {
                                $this->releaseFrozenStock($orderItems, $products);
                            }

                            $existingPayment->update(['status' => 2]);
                            $existingPayment->paymentable?->update(['status' => 2]);
                        }
                    }
                }

                if (! $pendingPayment) {
                    $paymentableInputs = [
                        'amount' => $order->order_final_amount,
                        'user_id' => $userId,
                        'status' => $type === 0 ? 0 : 1,
                    ];

                    if ($type !== 0) {
                        $paymentableInputs['pay_date'] = now();
                    }

                    if ($type === 2) {
                        $address = $order->address;
                        $cashReceiver = $address
                            ? trim(($address->recipient_first_name ?? '') . ' ' . ($address->recipient_last_name ?? ''))
                            : '';
                        $paymentableInputs['cash_receiver'] = $cashReceiver === '' ? null : $cashReceiver;
                    }

                    $paymented = $targetModel::create($paymentableInputs);

                    $pendingPayment = Payment::create([
                        'amount' => $order->order_final_amount,
                        'user_id' => $userId,
                        'type' => $type,
                        'paymentable_id' => $paymented->id,
                        'paymentable_type' => $targetModel,
                        'status' => $type === 0 ? 0 : 1,
                    ]);

                    $order->update([
                        'payment_id' => $pendingPayment->id,
                        'payment_type' => $type,
                    ]);

                    if ($type === 0) {
                        $this->freezeStock($orderItems, $products);
                    }
                }

                if ($type !== 0) {
                    $order->update(['order_status' => 3]);
                    $this->applySoldStock($orderItems, $products);
                    $this->finalizeOrder($order, $products);

                    return ['outcome' => 'offline_done'];
                }

                return [
                    'outcome' => 'online_ready',
                    'order_id' => $order->id,
                    'paymentable_id' => $paymented->id,
                ];
            });
        } catch (RuntimeException $exception) {
            $message = $exception->getMessage() === 'insufficient_stock'
                ? 'موجودی برخی از محصولات سبد خرید کافی نیست'
                : 'ثبت سفارش با خطا مواجه شد';

            return redirect()->route('customer.sales-process.cart')->with('alert-section-error', $message);
        }

        if ($result['outcome'] === 'no_order') {
            return redirect()->route('customer.sales-process.cart')
                ->withErrors(['error' => 'سبد خرید یا سفارش فعالی یافت نشد']);
        }

        if ($result['outcome'] === 'already_paid') {
            return redirect()->route('customer.home')->with('alert-section-success', 'این سفارش قبلا پرداخت شده است');
        }

        if ($result['outcome'] === 'cart_changed') {
            return redirect()->route('customer.sales-process.address-and-delivery')
                ->with('alert-section-error', 'سبد خرید شما تغییر کرده است، لطفا اطلاعات ارسال را دوباره تایید کنید');
        }

        if ($result['outcome'] === 'offline_done') {
            return redirect()->route('customer.home')->with('alert-section-success', 'سفارش شما با موفقیت ثبت شد');
        }

        $order = Order::findOrFail($result['order_id']);
        $onlinePayment = OnlinePayment::findOrFail($result['paymentable_id']);

        $response = $paymentService->zarinPal($order->order_final_amount, $order, $onlinePayment);

        if (str_starts_with($response->getTargetUrl(), 'https://sandbox.zarinpal.com')) {
            return $response;
        }

        $this->failOnlinePayment($order->id);

        return $response;
    }

    public function paymentCallback(Request $request, Order $order, OnlinePayment $onlinePayment, PaymentService $paymentService)
    {
        if ((int) $order->user_id !== (int) auth()->id()) {
            abort(403);
        }

        $payment = Payment::where('paymentable_id', $onlinePayment->id)
            ->where('paymentable_type', OnlinePayment::class)
            ->where('user_id', auth()->id())
            ->first();

        if (! $payment || (int) $order->payment_id !== (int) $payment->id) {
            abort(403);
        }

        if (number_format((float) $order->order_final_amount, 3, '.', '') !== number_format((float) $onlinePayment->amount, 3, '.', '')) {
            abort(403);
        }

        if ((int) $order->payment_status === 1) {
            return redirect()->route('customer.home')->with('alert-section-success', 'این سفارش قبلاً پرداخت شده است');
        }

        if (! in_array((int) $order->order_status, [0, 1], true)) {
            return redirect()->route('customer.home')->with('alert-section-error', 'وضعیت این سفارش اجازه پرداخت را نمی‌دهد');
        }

        $result = $paymentService->zarinPalVerify($onlinePayment->amount, $onlinePayment, $request->query('Authority'));

        if ($result['message'][0] !== 'success') {
            $this->failOnlinePayment($order->id);

            return redirect()->route('customer.home')->with('alert-section-' . $result['message'][0], $result['message'][1]);
        }

        DB::transaction(function () use ($order, $payment, $onlinePayment) {
            $lockedOrder = Order::whereKey($order->id)->lockForUpdate()->first();

            if (! $lockedOrder || (int) $lockedOrder->payment_status === 1) {
                return;
            }

            $orderItems = $lockedOrder->orderItems()->get();
            $products = $this->lockProducts($orderItems);

            $payment->update(['status' => 1]);
            $onlinePayment->update(['status' => 1]);

            $lockedOrder->update([
                'order_status' => 3,
                'payment_status' => 1,
            ]);

            $this->applySoldStock($orderItems, $products);
            $this->finalizeOrder($lockedOrder, $products);
        });

        return redirect()->route('customer.home')->with('alert-section-success', $result['message'][1]);
    }

    private function failOnlinePayment(int $orderId): void
    {
        DB::transaction(function () use ($orderId) {
            $order = Order::whereKey($orderId)->lockForUpdate()->first();

            if (! $order || (int) $order->payment_status === 1) {
                return;
            }

            $orderItems = $order->orderItems()->get();
            $products = $this->lockProducts($orderItems);

            $this->releaseFrozenStock($orderItems, $products);

            $order->update([
                'order_status' => 2,
                'payment_status' => 2,
            ]);

            if ($order->payment) {
                $order->payment->update(['status' => 2]);
                $order->payment->paymentable?->update(['status' => 2]);
            }
        });
    }

    private function orderMatchesCart(Order $order, $cartItems): bool
    {
        $total = 0;

        foreach ($cartItems as $cartItem) {
            $total += $cartItem->cartItemFinalPrice();
        }

        $expectedBase = $total + (float) $order->delivery_amount;

        return abs((float) $order->original_price - $expectedBase) < 1.0;
    }

    private function lockProducts($orderItems)
    {
        return Product::whereIn('id', $orderItems->pluck('product_id')->unique())
            ->lockForUpdate()
            ->get()
            ->keyBy('id');
    }

    private function ensureStockIsAvailable($orderItems, $products, array $ownReserved = []): void
    {
        foreach ($orderItems as $orderItem) {
            $product = $products->get($orderItem->product_id);

            if (! $product || ! $product->marketable) {
                throw new RuntimeException('insufficient_stock');
            }

            $available = $product->availableStock() + ($ownReserved[$orderItem->product_id] ?? 0);

            if ((int) $orderItem->number > $available) {
                throw new RuntimeException('insufficient_stock');
            }
        }
    }

    private function freezeStock($orderItems, $products): void
    {
        foreach ($orderItems as $orderItem) {
            $product = $products->get($orderItem->product_id);

            if ($product) {
                $product->increment('frozen_number', (int) $orderItem->number);
            }
        }
    }

    private function releaseFrozenStock($orderItems, $products): void
    {
        foreach ($orderItems as $orderItem) {
            $product = $products->get($orderItem->product_id);

            if ($product) {
                $product->update([
                    'frozen_number' => max(0, (int) $product->frozen_number - (int) $orderItem->number),
                ]);
            }
        }
    }

    private function applySoldStock($orderItems, $products): void
    {
        foreach ($orderItems as $orderItem) {
            $product = $products->get($orderItem->product_id);

            if (! $product) {
                continue;
            }

            $product->update([
                'frozen_number' => max(0, (int) $product->frozen_number - (int) $orderItem->number),
                'marketable_number' => max(0, (int) $product->marketable_number - (int) $orderItem->number),
                'sold_number' => (int) $product->sold_number + (int) $orderItem->number,
            ]);
        }
    }

    private function finalizeOrder(Order $order, $products): void
    {
        foreach ($order->orderItems as $orderItem) {
            $product = $products->get($orderItem->product_id);

            if (! $product) {
                continue;
            }

            $unitPrice = (float) $product->price;

            if ($orderItem->color_id) {
                $unitPrice += (float) (ProductColor::find($orderItem->color_id)->price_increase ?? 0);
            }

            if ($orderItem->guarantee_id) {
                $unitPrice += (float) (Guarantee::find($orderItem->guarantee_id)->price_increase ?? 0);
            }

            $amazingSale = $product->activeAmazingSales();
            $discountAmount = $amazingSale ? $unitPrice * ($amazingSale->percentage / 100) : 0;
            $finalUnitPrice = $unitPrice - $discountAmount;

            $orderItem->update([
                'amazing_sale_id' => $amazingSale->id ?? null,
                'amazing_sale_objrct' => $amazingSale ? json_encode($amazingSale) : json_encode(null),
                'amazing_sale_discount_amount' => $discountAmount * $orderItem->number,
                'final_product_price' => $finalUnitPrice,
                'final_total_price' => $finalUnitPrice * $orderItem->number,
            ]);
        }

        CartItem::where('user_id', $order->user_id)->delete();
    }
}
