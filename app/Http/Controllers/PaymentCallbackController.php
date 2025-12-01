<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\MidtransService;
use Illuminate\Http\Request;
use App\Models\Payment; // Kalau mau simpan log payment
use App\Services\StockService;

class PaymentCallbackController extends Controller
{
    public function receive(Request $request)
    {
        // 1. Ambil data notifikasi dari Midtrans
        // Midtrans ngirim data via POST Body
        $serverKey = config('services.midtrans.server_key');
        
        // Verifikasi Signature (Opsional tapi recommended buat keamanan)
        // $hashed = hash("sha512", $request->order_id.$request->status_code.$request->gross_amount.$serverKey);
        // if ($hashed != $request->signature_key) {
        //     return response()->json(['message' => 'Invalid signature'], 403);
        // }

        $order = Order::where('order_number', $request->order_id)->first();

        if (!$order) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        // 2. Cek Status Transaksi
        $status = $request->transaction_status;
        $type = $request->payment_type;
        $fraud = $request->fraud_status;

        if ($status == 'capture') {
            if ($fraud == 'challenge') {
                $order->update(['status' => 'pending']);
            } else {
                $order->update(['status' => 'paid']);
                StockService::deductStock($order);
            }
        } else if ($status == 'settlement') {
            // Ini status paling umum kalau bayar sukses (VA/QRIS)
            $order->update(['status' => 'paid']);
            StockService::deductStock($order);
        } else if ($status == 'pending') {
            $order->update(['status' => 'pending']);
        } else if ($status == 'deny') {
            $order->update(['status' => 'failed']);
        } else if ($status == 'expire') {
            $order->update(['status' => 'failed']);
        } else if ($status == 'cancel') {
            $order->update(['status' => 'cancelled']);
        }

        return response()->json(['message' => 'Callback received successfully']);
    }
}