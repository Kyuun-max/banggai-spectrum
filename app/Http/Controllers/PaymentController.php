<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\MidtransService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    public function process(Order $order)
    {
        if ($order->user_id !== Auth::id() || $order->status !== 'pending') {
            abort(403);
        }

        if ($order->payment_method !== 'midtrans') {
            return redirect()->route('orders.show', $order);
        }

        $midtransService = new MidtransService();
        $snapToken = $midtransService->createTransaction($order);

        return view('payment.process', compact('order', 'snapToken'));
    }

    public function notification(Request $request)
    {
        $midtransService = new MidtransService();
        return $midtransService->handleNotification($request);
    }

    public function success(Order $order)
    {
        return view('payment.success', compact('order'));
    }

    public function pending(Order $order)
    {
        return view('payment.pending', compact('order'));
    }

    public function error(Order $order)
    {
        return view('payment.error', compact('order'));
    }
}