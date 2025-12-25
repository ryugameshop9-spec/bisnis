<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderProductEmail extends Mailable
{
    use Queueable, SerializesModels;

    public Order $order;

    /**
     * Create a new message instance.
     */
    public function __construct(Order $order)
    {
        $this->order = $order;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Link Download Produk - ' . $this->order->product_name,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.order-product',
            with: [
                'order' => $this->order,
                'product' => $this->order->product,
                'customerName' => $this->order->customer_name,
                'productName' => $this->order->product_name,
                'productVariant' => $this->order->product_variant_name,
                'orderNumber' => $this->order->order_number,
                'downloadUrl' => $this->order->product->download_url ?? '#',
                'totalAmount' => $this->order->total_amount,
                'productPrice' => $this->order->product_price,
                'productDiscount' => $this->order->product_discount,
                'serviceFee' => $this->order->service_fee_midtrans,
                'voucherDiscount' => $this->order->voucher_discount,
            ]
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}