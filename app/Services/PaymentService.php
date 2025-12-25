<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Voucher;
use Illuminate\Support\Str;
use App\Models\ProductVariant;
use App\Helpers\TransactionHelper;
use Illuminate\Support\Facades\Log;

class PaymentService
{
    protected $midtransService;

    public function __construct(
        MidtransService $midtransService
    )
    {
        $this->midtransService = $midtransService;
    }

    public function createPayment(array $orderData): array
    {
        try {         
            $token = (string) Str::uuid();
            // Create Midtrans payment parameters
            $params = [
                'transaction_details' => [
                    'order_id' => TransactionHelper::generateUniqueTrxId(),
                    'gross_amount' => $orderData['total_amount'],
                ],
                'customer_details' => [
                    'first_name' => $orderData['customer_name'],
                    'email' => $orderData['customer_email'],
                    'phone' => $orderData['customer_phone'],
                ],
                'item_details' => [
                    [
                        'id' => $orderData['product_id'],
                        'price' => $orderData['total_amount'],
                        'quantity' => 1,
                        'name' => Str::limit($orderData['product_name'], 30),
                    ]
                ],
                'custom_field1' => json_encode([
                    'customer_name' => $orderData['customer_name'],
                    'customer_email' => $orderData['customer_email'], 
                    'customer_phone' => $orderData['customer_phone'],
                    'product_id' => $orderData['product_id'],
                    'product_variant_id' => (int) $orderData['product_variant_id'],
                    'voucher_id' => $orderData['voucher_id'],
                ]),
                'custom_field2' => $token,
                'callbacks' => [
                    'finish' => route('payment.success', $token),
                ],
            ];

            $snapToken = $this->midtransService->createSnapToken($params);

            return [
                'snap_token' => $snapToken,
            ];

        } catch (\Exception $e) {
            Log::error('Payment creation failed: ' . $e->getMessage());
            throw $e;
        }
    }

    public function handlePaymentNotification()
    {
        $notification = $this->midtransService->handleNotification();

        if (in_array($notification['transaction_status'], ['capture', 'settlement'])) {
            $this->createOrderFromPayment($notification);
        }

        return $notification['transaction_status'];
    }

    public function createOrderFromPayment(array $notification)    
    {
        try {
            $settings = Setting::first();
            $orderData = json_decode($notification['custom_field1'], true);
            $product = Product::find($orderData['product_id']);
            $variant = ProductVariant::find($orderData['product_variant_id']);
            $productPrice = $variant->discount_price ? $variant->discount_price : $variant->price;

            if ($orderData['voucher_id'] !== null) {
                $voucher = Voucher::find($orderData['voucher_id']);
                if ($voucher) {
                    if ($voucher->type === 'percentage') {
                        $discount = ($productPrice * $voucher->value) / 100;
                    } else {
                        $discount = min($voucher->value, $productPrice);
                    }
                    $voucherCode = $voucher->code;
                    $voucherDiscount = $discount;
                }
            } else {
                $voucher = null;
                $voucherCode = null;
                $voucherDiscount = 0;
            }
            
            
            // Create new order directly with approved status when payment is settlement
            $order = Order::create([
                'token' => $notification['custom_field2'],
                'order_number' => $notification['order_id'],
                'product_id' => $product->id,
                'product_name' => $product->name,
                'product_variant_id' => $orderData['product_variant_id'],
                'product_variant_name' => $variant->variant_name,
                'product_price' => $variant->price,
                'product_discount' => $variant->discount_price,
                'service_fee_midtrans' => $settings->service_fee_midtrans,
                'voucher_id' => $voucher?->id,
                'voucher_code' => $voucherCode,
                'voucher_discount' => $voucherDiscount,
                'total_amount' => $notification['gross_amount'],
                'customer_name' => $orderData['customer_name'],
                'customer_email' => $orderData['customer_email'],
                'customer_phone' => $orderData['customer_phone'],
                'payment_type' => 'midtrans',
                'status' => 'approved',
                'payment_status' => 'paid',
                'paid_at' => $notification['transaction_time'] ?? now(),
            ]);
            
            // Increment voucher usage if exists
            if ($voucher && $order) {
                $voucher->incrementUsage();
            }
            
            if ($order) {
                $this->sendProductEmail($order);
                if ($settings->whatsapp_notification) {
                    $this->sendNotifWhatsapp($order,$settings->whatsapp_number_notification);
                }
            }
            

            return Log::info('Order created successfully with Order Number: ' . $order->order_number);
        } catch (\Exception $e) {
            Log::error('Failed to create order from payment: ' . $e->getMessage());
            throw $e;
        }
    }

    private function sendProductEmail($order)
    {
        $emailService = new EmailService();
        $emailService->sendOrderProductEmail($order);
    }

    private function sendNotifWhatsapp($order,$number)
    {
            $notificationService = app(NotificationWhatsappService::class);
            $message = "*Halo Admin👋,*\n\n";
            $message .= "*Ada pesanan baru yang berhasil dibayar:*\n\n";
            $message .= "Nomor Pesanan: *" . $order->order_number . "*\n";
            $message .= "Nama Produk: *" . $order->product_name . "*\n";
            $message .= "Variasi Produk: *" . $order->product_variant_name . "*\n";
            $message .= "Harga Produk: *" . $this->formatPrice($order->product_price) . "*\n";
            if ($order->product_discount > 0) {
                $message .= "Harga Diskon: *" . $this->formatPrice($order->product_discount) . "*\n";
            }
            if ($order->voucher_discount > 0) {
                $message .= "Diskon Voucher: *" . $this->formatPrice($order->voucher_discount) . "*\n";
                $message .= "Kode Voucher: *" . $order->voucher_code . "*\n";
            }
            $message .= "Biaya Layanan: *" . $this->formatPrice($order->service_fee_midtrans) . "*\n\n";
            $message .= "Total Pembayaran: *" . $this->formatPrice($order->total_amount) . "*\n\n";
            $message .= "*Detail Pelanggan:*\n";
            $message .= "Nama: *" . $order->customer_name . "*\n";
            $message .= "Email: *" . $order->customer_email . "*\n";
            $message .= "Telepon: *" . $order->customer_phone . "*\n\n";
            $message .= "*Pembayaran telah berhasil. Email konfirmasi telah dikirim ke pelanggan.*\n\n";
            $message .= "*Cek Pesanan: " . env('APP_URL') . "*";

            $notificationService->sendWhatsapp($message, $number);
    }

    private function formatPrice($price)
    {
        return 'Rp ' . number_format($price, 0, ',', '.');
    }
}
