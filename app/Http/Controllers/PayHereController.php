<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PayHereController extends Controller
{
    public function checkout(Order $order)
    {
        abort_unless(
            $order->user_id === auth()->id(),
            403
        );

        $order->load([
            'payment',
            'items.product',
        ]);

        if (
            ! $order->payment ||
            $order->payment->payment_method
                !== 'payhere'
        ) {
            return redirect()
                ->route(
                    'orders.show',
                    $order
                )
                ->with(
                    'error',
                    'This order does not use PayHere.'
                );
        }

        if (
            $order->payment
                ->payment_status ===
            'paid'
        ) {

            return redirect()
                ->route(
                    'payhere.success',
                    $order
                );
        }

        $merchantId =
            config(
                'services.payhere.merchant_id'
            );

        $merchantSecret =
            config(
                'services.payhere.merchant_secret'
            );

        $currency = 'LKR';

        $amount =
            (float)
            $order->payment->amount;

        $payhereOrderId =
            $order->order_number;

        $hash =
            strtoupper(

                md5(
                    $merchantId.
                    $payhereOrderId.
                    number_format(
                        $amount,
                        2,
                        '.',
                        ''
                    ).

                    $currency.
                    strtoupper(
                        md5(
                            $merchantSecret
                        )
                    )
                )
            );

        $payhereUrl =
            config(
                'services.payhere.sandbox'
            )
            ? 'https://sandbox.payhere.lk/pay/checkout'
            : 'https://www.payhere.lk/pay/checkout';

        return view(
            'payments.payhere',
            compact(
                'order',
                'merchantId',
                'currency',
                'amount',
                'hash',
                'payhereUrl',
                'payhereOrderId'
            )
        );
    }

    public function notify(Request $request)
    {
        $merchantId =
            $request->merchant_id;

        $orderNumber =
            $request->order_id;

        $payhereAmount =
            $request->payhere_amount;

        $payhereCurrency =
            $request->payhere_currency;

        $statusCode =
            $request->status_code;

        $md5sig =
            $request->md5sig;

        if (
            $merchantId !==
            config(
                'services.payhere.merchant_id'
            )
        ) {

            return response(
                'Invalid merchant',
                400
            );
        }

        $merchantSecret =
            config(
                'services.payhere.merchant_secret'
            );

        $localMd5sig =
            strtoupper(
                md5(
                    $merchantId.
                    $orderNumber.
                    $payhereAmount.
                    $payhereCurrency.
                    $statusCode.

                    strtoupper(
                        md5(
                            $merchantSecret
                        )
                    )
                )

            );

        if (
            ! hash_equals(
                $localMd5sig,
                (string) $md5sig
            )
        ) {

            return response(
                'Invalid signature',
                400
            );
        }

        $order =
            Order::where(
                'order_number',
                $orderNumber
            )
                ->with([
                    'payment',
                    'user.cart.items',
                ])
                ->first();

        if (! $order) {

            return response(
                'Order not found',
                404
            );
        }

        if (
            $payhereCurrency !==
            'LKR'
        ) {

            return response(
                'Invalid currency',
                400
            );
        }

        $expectedAmount =
            number_format(
                (float)
                $order->payment->amount,
                2,
                '.',
                ''
            );

        if (
            $expectedAmount !==
            $payhereAmount
        ) {

            return response(
                'Amount mismatch',
                400
            );
        }

        DB::transaction(
            function () use (
                $order,
                $statusCode
            ) {
                if ($statusCode == 2) {

                    $order->payment->update([

                        'payment_status' => 'paid',

                    ]);

                    $order->update([

                        'payment_status' => 'paid',

                    ]);

                    $cart =
                        Cart::where(
                            'user_id',
                            $order->user_id
                        )
                            ->first();

                    if ($cart) {

                        $cart
                            ->items()
                            ->delete();
                    }
                } elseif ($statusCode == 0) {

                    $order->payment->update([

                        'payment_status' => 'pending',

                    ]);
                } elseif ($statusCode == -1) {

                    $order->payment->update([

                        'payment_status' => 'cancelled',

                    ]);
                } elseif ($statusCode == -2) {

                    $order->payment->update([

                        'payment_status' => 'failed',

                    ]);
                } elseif ($statusCode == -3) {

                    $order->payment->update([

                        'payment_status' => 'chargedback',

                    ]);
                }

            }
        );

        return response(
            'OK',
            200
        );
    }

    public function success(Order $order)
    {
        abort_unless(
            $order->user_id ===
            auth()->id(),
            403
        );

        $order->load(
            'payment'
        );

        return view(
            'payments.success',
            compact('order')
        );
    }

    public function cancel(Order $order)
    {
        abort_unless(
            $order->user_id ===
            auth()->id(),
            403
        );

        return view(
            'payments.cancel',
            compact('order')
        );
    }
}
