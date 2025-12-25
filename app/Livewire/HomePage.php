<?php

namespace App\Livewire;

use App\Models\Product;
use App\Models\Setting;
use App\Models\Voucher;
use Livewire\Component;
use App\Models\Category;
use App\Models\PaymentMethod;

class HomePage extends Component
{
    public $categories;
    public $settings;
    public $popularProducts;
    public $newProducts;
    public $voucher;
    public $banks;

    public function mount()
    {
        $this->categories = Category::take(4)->get();
        $this->settings = Setting::first();
        $this->popularProducts = Product::active()->popular()->get();
        $this->newProducts = Product::active()->new()->get();
        $this->voucher = Voucher::active()->valid()->available()->get();
        $this->banks = PaymentMethod::active()->get();
    }
   

    public function formatPrice($price)
    {
        return 'Rp ' . number_format($price, 0, ',', '.');
    }

    public function render()
    {
        return view('livewire.home-page')
        ->layout('layouts.app', [
            'setting' => $this->settings,
            'categories' => $this->categories,
        ])
        ->title('Home - ' . $this->settings->store_name);
    }
}