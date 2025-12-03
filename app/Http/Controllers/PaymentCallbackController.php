<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\MidtransService;
use Illuminate\Http\Request;

class PaymentCallbackController extends Controller
{
    protected $midtransService;

    public function __construct(MidtransService $midtransService)
    {
        $this->midtransService = $midtransService;
    }

    /**
     * Handle notification dari Midtrans
     */
    public function notification(Request $request)
    {
        try {
            $notification = json_decode($request->getContent());

            // Verifikasi signature
            if (!$this->midtransService->verifySignature($notification)) {
                return response()->json(['message' => 'Invalid signature'], 403);
            }

            $transactionStatus = $notification->transaction_status;
            $fraudStatus = $notification->fraud_status ?? null;
            $orderNumber = $notification->order_id;

            $order = Order::where('order_number', $orderNumber)->firstOrFail();

            // Update status berdasarkan notifikasi
            if ($transactionStatus == 'capture') {
                if ($fraudStatus == 'accept') {
                    $order->update([
                        'status' => 'paid',
                        'payment_type' => $notification->payment_type,
                        'paid_at' => now(),
                    ]);
                }
            } elseif ($transactionStatus == 'settlement') {
                $order->update([
                    'status' => 'paid',
                    'payment_type' => $notification->payment_type,
                    'paid_at' => now(),
                ]);
            } elseif ($transactionStatus == 'pending') {
                $order->update(['status' => 'pending']);
            } elseif (in_array($transactionStatus, ['deny', 'expire', 'cancel'])) {
                $order->update(['status' => $transactionStatus]);
            }

            return response()->json(['message' => 'Notification handled']);

        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }

    /**
     * Halaman sukses pembayaran
     */
    public function success(Request $request)
    {
        $order = Order::where('order_number', $request->order_id)->first();
        return view('checkout.success', compact('order'));
    }

    /**
     * Halaman pending pembayaran
     */
    public function pending(Request $request)
    {
        $order = Order::where('order_number', $request->order_id)->first();
        return view('checkout.pending', compact('order'));
    }
}