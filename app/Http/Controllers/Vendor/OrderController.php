<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['user', 'items' => function ($query) {
            $query->where('vendor_id', auth()->id())->with('product');
        }])
            ->whereHas('items', function ($query) {
                $query->where('vendor_id', auth()->id());
            })
            ->latest()
            ->get();

        return view('vendor.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $this->ensureVendorOrder($order);

        $order->load(['user', 'payment', 'shipping']);
        $items = $order->items()->with('product')->where('vendor_id', auth()->id())->get();

        return view('vendor.orders.show', compact('order', 'items'));
    }

    public function update(Request $request, OrderItem $orderItem)
    {
        abort_unless($orderItem->vendor_id === auth()->id(), 403);

        $data = $request->validate([
            'fulfillment_status' => ['required', 'in:pending,processing,shipped,delivered'],
        ]);

        $orderItem->update($data);
        $orderItem->order->refreshShipmentStatus();

        if ($data['fulfillment_status'] === 'shipped' && $orderItem->order->shipping) {
            $orderItem->order->shipping->update([
                'shipping_status' => 'shipped',
                'shipped_at' => $orderItem->order->shipping->shipped_at ?? now(),
            ]);
        }

        if ($data['fulfillment_status'] === 'delivered' && $orderItem->order->shipping) {
            $orderItem->order->shipping->update([
                'shipping_status' => 'delivered',
                'delivered_at' => $orderItem->order->shipping->delivered_at ?? now(),
            ]);
        }

        return back()->with('updated', $orderItem->product?->name ?? 'Order item');
    }

    protected function ensureVendorOrder(Order $order): void
    {
        $ownsItem = $order->items()->where('vendor_id', auth()->id())->exists();

        abort_unless($ownsItem, 403);
    }
}
