<?php

namespace App\Services;

use App\Models\Order;
use Midtrans\Config;
use Midtrans\Snap;

class MidtransService
{
    public function __construct()
    {
        Config::$serverKey = config('services.midtrans.server_key');
        Config::$clientKey = config('services.midtrans.client_key');
        Config::$isProduction = config('services.midtrans.is_production');
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    public function createTransaction(Order $order)
    {
        $params = [
            'transaction_details' => [
                'order_id' => 'ORDER-' . $order->id . '-' . time(),
                'gross_amount' => $order->total_amount,
            ],
            'customer_details' => [
                'first_name' => $order->user->name,
                'email' => $order->user->email,
            ],
            'item_details' => $this->getItemDetails($order),
        ];

        try {
            $snapToken = Snap::getSnapToken($params);
            
            $order->update([
                'midtrans_order_id' => $params['transaction_details']['order_id']
            ]);
            
            return $snapToken;
        } catch (\Exception $e) {
            throw new \Exception('Midtrans error: ' . $e->getMessage());
        }
    }

    private function getItemDetails(Order $order)
    {
        $items = [];
        
        foreach ($order->items as $item) {
            $items[] = [
                'id' => $item->product_id,
                'price' => $item->price,
                'quantity' => $item->quantity,
                'name' => $item->product->name,
            ];
        }

        // Tambah biaya pengiriman
        if ($order->shipping_cost > 0) {
            $items[] = [
                'id' => 'shipping',
                'price' => $order->shipping_cost,
                'quantity' => 1,
                'name' => 'Biaya Pengiriman',
            ];
        }

        return $items;
    }

    public function handleNotification(Request $request)
    {
        $notification = new \Midtrans\Notification();
        
        $order = Order::where('midtrans_order_id', $notification->order_id)->first();
        
        if (!$order) {
            return ['status' => 'error', 'message' => 'Order not found'];
        }

        $transactionStatus = $notification->transaction_status;
        $fraudStatus = $notification->fraud_status;

        if ($transactionStatus == 'capture') {
            if ($fraudStatus == 'challenge') {
                $order->update([
                    'midtrans_transaction_status' => 'challenge',
                    'status' => Order::STATUS_PENDING
                ]);
            } else if ($fraudStatus == 'accept') {
                $order->update([
                    'midtrans_transaction_status' => 'success',
                    'status' => Order::STATUS_PAID
                ]);
            }
        } else if ($transactionStatus == 'settlement') {
            $order->update([
                'midtrans_transaction_status' => 'settlement',
                'status' => Order::STATUS_PAID
            ]);
        } else if ($transactionStatus == 'pending') {
            $order->update([
                'midtrans_transaction_status' => 'pending',
                'status' => Order::STATUS_PENDING
            ]);
        } else if ($transactionStatus == 'deny' || 
                   $transactionStatus == 'expire' || 
                   $transactionStatus == 'cancel') {
            $order->update([
                'midtrans_transaction_status' => $transactionStatus,
                'status' => Order::STATUS_CANCELLED
            ]);
            
            // Kembalikan stok
            foreach ($order->items as $item) {
                $item->product->increment('stock', $item->quantity);
            }
        }

        return ['status' => 'success', 'message' => 'Notification handled'];
    }
}