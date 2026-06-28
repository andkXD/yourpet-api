<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Midtrans\Config as MidtransConfig;
use Midtrans\Snap;
use Midtrans\Transaction as MidtransTransaction;

class PaymentController extends Controller
{
    public function __construct()
    {
        MidtransConfig::$serverKey = config('services.midtrans.server_key');
        MidtransConfig::$isProduction = filter_var(config('services.midtrans.is_production'), FILTER_VALIDATE_BOOLEAN);
        MidtransConfig::$isSanitized = true;
        MidtransConfig::$is3ds = true;
    }

    /**
     * Bikin transaksi Snap (sandbox) buat sebuah order, kembalikan snap_token & redirect_url.
     */
    public function pay(Request $request, $id)
    {
        $order = Order::where('id_order', $id)
            ->where('id_user', $request->user()->id)
            ->with('items.product')
            ->firstOrFail();

        if ($order->payment_status === 'paid') {
            return response()->json([
                'message' => 'Order ini sudah dibayar.',
            ], 400);
        }

        // Reuse midtrans_order_id kalau sudah pernah dibuat, biar gak bikin transaksi duplikat
        $midtransOrderId = $order->midtrans_order_id ?? ('ORDER-' . $order->id_order . '-' . time());

        $params = [
            'transaction_details' => [
                'order_id'     => $midtransOrderId,
                'gross_amount' => (int) round($order->total_amount),
            ],
            'customer_details' => [
                'first_name' => $request->user()->name,
                'email'      => $request->user()->email,
            ],
            'item_details' => $order->items->map(function ($item) {
                return [
                    'id'       => (string) $item->id_product,
                    'price'    => (int) round($item->price),
                    'quantity' => $item->quantity,
                    'name'     => substr($item->product->name ?? 'Produk', 0, 50),
                ];
            })->toArray(),
        ];

        try {
            $snapTransaction = Snap::createTransaction($params);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal membuat transaksi pembayaran: ' . $e->getMessage(),
            ], 500);
        }

        $order->update(['midtrans_order_id' => $midtransOrderId]);

        return response()->json([
            'snap_token'   => $snapTransaction->token,
            'redirect_url' => $snapTransaction->redirect_url,
            'order'        => $order,
        ]);
    }

    /**
     * Cek status pembayaran terbaru ke Midtrans, lalu sinkronkan ke database.
     */
    public function checkStatus(Request $request, $id)
    {
        $order = Order::where('id_order', $id)
            ->where('id_user', $request->user()->id)
            ->firstOrFail();

        if (!$order->midtrans_order_id) {
            return response()->json([
                'message' => 'Order ini belum punya transaksi pembayaran.',
            ], 400);
        }

        try {
            $status = MidtransTransaction::status($order->midtrans_order_id);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal cek status pembayaran: ' . $e->getMessage(),
            ], 500);
        }

        $transactionStatus = $status->transaction_status ?? null;

        if (in_array($transactionStatus, ['capture', 'settlement'])) {
            $order->payment_status = 'paid';
            $order->order_status = 'paid';
        } elseif (in_array($transactionStatus, ['cancel', 'deny', 'expire'])) {
            $order->payment_status = 'failed';
            $order->order_status = 'cancelled';
        } elseif ($transactionStatus === 'pending') {
            $order->payment_status = 'pending';
        }

        $order->save();

        return response()->json([
            'transaction_status' => $transactionStatus,
            'order'              => $order,
        ]);
    }
}
