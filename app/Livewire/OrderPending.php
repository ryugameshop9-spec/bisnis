<?php

namespace App\Livewire;

use App\Models\Order;
use Livewire\Component;
use App\Models\Setting;
use App\Models\Category;

class OrderPending extends Component
{
    public $order;
    public $settings;
    public $categories;

    public function mount($token)
    {
        $this->order = Order::with('product')->where('token', $token)->firstOrFail();
        if ($this->order->status == 'approved' && $this->order->payment_status == 'paid') {
            return redirect()->route('payment.success', $this->order->token);
        } 
        if ($this->order->status == 'rejected' && $this->order->payment_status == 'unpaid') {
            return redirect()->route('home');
        }

        $this->settings = Setting::first();
        $this->categories = Category::take(4)->get();
    }
    
    public function formatPrice($price)
    {
        return 'Rp ' . number_format($price, 0, ',', '.');
    }
    
    public function render()
    {
        return view('livewire.order-pending')
        ->layout('layouts.app', [
            'setting' => $this->settings,
            'categories' => $this->categories,
        ])
        ->title('Instruksi Pembayaran - Order #' . $this->order->order_number);
    }
}