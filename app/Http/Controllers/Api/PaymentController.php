<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function show(Request $request, Order $order)
    {
        if ($order->user_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized.',
            ], 403);
        }

        $order->load('payment');

        if (! $order->payment) {
            return response()->json([
                'success' => false,
                'message' => 'Payment record not found.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Payment retrieved successfully.',
            'data' => $order->payment,
        ]);
    }

    public function payhere(Request $request, Order $order)
{
    if ($order->user_id !== $request->user()->id) {
        return response()->json([
            'success' => false,
            'message' => 'Unauthorized.',
        ], 403);
    }

    $order->load('payment');

    if (! $order->payment) {
        return response()->json([
            'success' => false,
            'message' => 'Payment record not found.',
        ], 404);
    }

    if ($order->payment->payment_method !== 'payhere') {
        return response()->json([
            'success' => false,
            'message' => 'This order does not use PayHere.',
        ], 422);
    }

    if ($order->payment->payment_status === 'paid') {
        return response()->json([
            'success' => false,
            'message' => 'This order has already been paid.',
        ], 422);
    }

    $merchantId = config('services.payhere.merchant_id');
    $merchantSecret = config('services.payhere.merchant_secret');

    $currency = 'LKR';

    $amount = (float) $order->payment->amount;

    $payhereOrderId = $order->order_number;

    $hash = strtoupper(
        md5(
            $merchantId .
            $payhereOrderId .
            number_format($amount, 2, '.', '') .
            $currency .
            strtoupper(md5($merchantSecret))
        )
    );

    $checkoutUrl = config('services.payhere.sandbox')
        ? 'https://sandbox.payhere.lk/pay/checkout'
        : 'https://www.payhere.lk/pay/checkout';

    return response()->json([
        'success' => true,
        'message' => 'PayHere payment data generated successfully.',
        'data' => [
            'checkout_url' => $checkoutUrl,
            'merchant_id' => $merchantId,
            'return_url' => route(
                'payhere.success',
                $order
            ),
            'cancel_url' => route(
                'payhere.cancel',
                $order
            ),
            'notify_url' => route(
                'payhere.notify'
            ),
            'order_id' => $payhereOrderId,
            'items' => 'Order '.$order->order_number,
            'currency' => $currency,
            'amount' => number_format(
                $amount,
                2,
                '.',
                ''
            ),
            'first_name' => $order->shipping_name,
            'last_name' => '',
            'email' => $order->shipping_email,
            'phone' => $order->shipping_phone,
            'address' => $order->shipping_address,
            'city' => 'Colombo',
            'country' => 'Sri Lanka',
            'hash' => $hash,
        ],
    ]);
}
}


