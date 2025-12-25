<?php

namespace App\Livewire;

use App\Models\Order;
use App\Models\Setting;
use App\Models\Category;
use Livewire\Component;
use Illuminate\Support\Facades\Log;

class PaymentSuccess extends Component
{
    public $order;
    public $orderNumber;
    public $settings;
    public $categories;

    public function mount($token)
    {
        $this->orderNumber = $token;
        $this->settings = Setting::first();
        $this->categories = Category::take(4)->get();

        $this->order = Order::where('token', $token)
            ->where('status', 'approved')
            ->first();

        if (!$this->order) {
            return redirect()->route('home');
        }

    }

    public function formatPrice($price)
    {
        return 'Rp ' . number_format($price, 0, ',', '.');
    }

    public function downloadProduct()
    {
        if ($this->order && $this->order->product && $this->order->productVariant->download_url) {
            Log::info('Product downloaded', [
                'order_number' => $this->order->order_number,
                'customer_email' => $this->order->customer_email,
                'product_name' => $this->order->product_name,
                'product_variant_name' => $this->order->product_variant_name
            ]);
            
            return redirect($this->order->productVariant->download_url);
        }
        
        session()->flash('error', 'Link download tidak tersedia.');
    }

    public function render()
    {
        return view('livewire.payment-success')
            ->layout('layouts.minimal', [
                'setting' => $this->settings,
                'categories' => $this->categories,
            ])
            ->title('Pembayaran Berhasil - ' . $this->settings->store_name);
    }
}