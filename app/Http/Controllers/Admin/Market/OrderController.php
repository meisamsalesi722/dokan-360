<?php

namespace App\Http\Controllers\Admin\Market;

use App\Models\Market\Order;
use App\Models\Market\Product;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function newOrders(){
        $orders = Order::with(['payment.paymentable', 'delivery'])->where('order_status' , 0)->get();
        Order::whereIn('id', $orders->pluck('id'))->update(['order_status' => 1]);
        $orders->each(function ($order) {
            $order->order_status = 1;
        });
        return view('admin.market.order.index', compact('orders'));
        
    }
    public function all(){
        $orders = Order::with(['payment.paymentable', 'delivery'])->get();
        return view('admin.market.order.index', compact('orders'));
    }
    public function sending(){
        $orders = Order::with(['payment.paymentable', 'delivery'])->where('delivery_status' , 1)->get();
        return view('admin.market.order.index' , compact('orders'));
    }
    public function unpaid(){
        $orders = Order::with(['payment.paymentable', 'delivery'])->where('payment_status' , 0)->get();

        return view('admin.market.order.index' , compact('orders'));
    }
    public function canceled(){
        $orders = Order::with(['payment.paymentable', 'delivery'])->where('order_status' , 4)->get();

        return view('admin.market.order.index' , compact('orders'));
    }
    public function returned(){
        $orders = Order::with(['payment.paymentable', 'delivery'])->where('order_status' , 5)->get();

        return view('admin.market.order.index' , compact('orders'));
    }
    public function show(Order $order){
        return view('admin.market.order.show' , compact('order'));
    }


    public function detail(Order $order){
        return view('admin.market.order.detail' , compact('order'));
    }


    public function changeSendStatus(Order $order){
        switch ($order->delivery_status) {
            case 0:
                $order->delivery_status = 1;
                break;
                case 1:

                $order->delivery_status = 2;
                break;
                case 2:

                    $order->delivery_status = 3;
                    break;
                    default:
                    $order->delivery_status = 0;

        }
        $order->save();
        return back();
    }
    public function changeOrderStatus(Order $order){
        $newStatus = match ((int) $order->order_status) {
            1 => 2,
            2 => 3,
            3 => 4,
            4 => 5,
            default => 1,
        };

        if ($newStatus === 4) {
            $this->cancelOrderAndRestoreStock($order);
            return back();
        }

        $order->update(['order_status' => $newStatus]);
        return back();
    }

    public function cancelOrder(Order $order){
        $this->cancelOrderAndRestoreStock($order);
        return back();
    }

    private function cancelOrderAndRestoreStock(Order $order): void
    {
        DB::transaction(function () use ($order) {
            $lockedOrder = Order::whereKey($order->id)->lockForUpdate()->first();

            if (! $lockedOrder || in_array((int) $lockedOrder->order_status, [4, 5], true)) {
                return;
            }

            $orderItems = $lockedOrder->orderItems()->get();
            $products = Product::whereIn('id', $orderItems->pluck('product_id')->unique())
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($orderItems as $orderItem) {
                $product = $products->get($orderItem->product_id);

                if (! $product) {
                    continue;
                }

                if ((int) $lockedOrder->payment_status === 1) {
                    $product->update([
                        'marketable_number' => (int) $product->marketable_number + (int) $orderItem->number,
                        'sold_number' => max(0, (int) $product->sold_number - (int) $orderItem->number),
                    ]);
                } else {
                    $product->update([
                        'frozen_number' => max(0, (int) $product->frozen_number - (int) $orderItem->number),
                    ]);
                }
            }

            if ($lockedOrder->payment && (int) $lockedOrder->payment->status === 0) {
                $lockedOrder->payment->update(['status' => 2]);
                $lockedOrder->payment->paymentable?->update(['status' => 2]);
            }

            if ((int) $lockedOrder->payment_status === 1) {
                $lockedOrder->payment_status = 2;
            }

            $lockedOrder->order_status = 4;
            $lockedOrder->save();
        });
    }
}
