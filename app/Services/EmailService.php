<?php

namespace App\Services;

use App\Mail\OrderProductEmail;
use App\Models\Order;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class EmailService
{
    /**
     * Mengirim email berisi link produk dan informasi order ke customer
     *
     * @param Order $order
     * @return bool
     */
    public function sendOrderProductEmail(Order $order): bool
    {
        try {
            // Validasi apakah order memiliki email customer
            if (empty($order->customer_email)) {
                Log::error('Order tidak memiliki email customer', ['order_id' => $order->id]);
                return false;
            }

            // Validasi apakah order memiliki produk
            if (empty($order->product_id)) {
                Log::error('Order tidak memiliki produk', ['order_id' => $order->id]);
                return false;
            }

            // Load relasi product jika belum di-load
            if (!$order->relationLoaded('product')) {
                $order->load('product');
            }

            // Validasi apakah produk masih ada
            if (!$order->product) {
                Log::error('Produk tidak ditemukan untuk order', ['order_id' => $order->id, 'product_id' => $order->product_id]);
                return false;
            }

            // Kirim email
            Mail::to($order->customer_email)->send(new OrderProductEmail($order));

            Log::info('Email order produk berhasil dikirim', [
                'order_id' => $order->id,
                'customer_email' => $order->customer_email,
                'product_name' => $order->product_name
            ]);

            return true;
        } catch (\Exception $e) {
            Log::error('Gagal mengirim email order produk', [
                'order_id' => $order->id,
                'customer_email' => $order->customer_email ?? 'N/A',
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return false;
        }
    }
}