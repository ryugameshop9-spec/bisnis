<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Setting;
use App\Models\TermsCondition;
use Livewire\Component;

class TermsPage extends Component
{
    public $terms;
    public $setting;
    public $categories;

    public function mount()
    {
        $this->setting = Setting::first();
        $this->terms = TermsCondition::first();
        $this->categories = Category::take(4)->get();
    }

    public function render()
    {
        return view('livewire.terms-page')
            ->layout('layouts.app', [
                'setting' => $this->setting,
                'categories' => $this->categories,
            ])
            ->title('Syarat dan Ketentuan - ' . ($this->setting->store_name ?? 'Toko Digital'));
    }
}