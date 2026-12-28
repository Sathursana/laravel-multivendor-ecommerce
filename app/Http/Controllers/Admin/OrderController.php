<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['user', 'items.product', 'payment'])
            ->latest()
            ->get();

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load(['user', 'items.product', 'items.vendor', 'payment', 'shipping', 'discount']);

        return view('admin.orders.show', compact('order'));
    }

    public function update(Request $request, Order $order)
    {
        $data = $request->validate([
            'payment_status' => ['required', 'in:pending,paid,failed'],
            'shipment_status' => ['required', 'in:pending,processing,shipped,delivered'],
        ]);

        $order->update($data);

        if ($order->payment) {
            $order->payment->update([
                'payment_status' => $data['payment_status'],
                'paid_at' => $data['payment_status'] === 'paid' ? ($order->payment->paid_at ?? now()) : null,
            ]);
        }

        if ($order->shipping) {
            $shippingData = ['shipping_status' => $data['shipment_status']];

            if ($data['shipment_status'] === 'shipped') {
                $shippingData['shipped_at'] = $order->shipping->shipped_at ?? now();
            }

            if ($data['shipment_status'] === 'delivered') {
                $shippingData['delivered_at'] = $order->shipping->delivered_at ?? now();
            }

            $order->shipping->update($shippingData);
        }

        return back()->with('updated', $order->order_number);
    }
}
