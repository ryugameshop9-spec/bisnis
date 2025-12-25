<?php

namespace App\Livewire;

use App\Models\Category;
use Livewire\Component;
use App\Models\QnaSection;
use App\Models\Setting;

class GuidePage extends Component
{
    public $searchTerm = '';
    public $faqs;
    public $filteredFaqs;
    public $setting;
    public $categories;

    public function mount()
    {
        $this->setting = Setting::first();
        $this->faqs = QnaSection::all();
        $this->filteredFaqs = $this->faqs;
        $this->categories = Category::take(4)->get();
    }

    public function updatedSearchTerm()
    {
        if (empty($this->searchTerm)) {
            $this->filteredFaqs = $this->faqs;
        } else {
            $this->filteredFaqs = $this->faqs->filter(function ($faq) {
                return stripos($faq->question, $this->searchTerm) !== false ||
                       stripos($faq->answer, $this->searchTerm) !== false;
            });
        }
    }

    public function render()
    {
        return view('livewire.guide-page')
            ->layout('layouts.app', [
                'setting' => $this->setting,
                'categories' => $this->categories,
            ])
            ->title('Panduan Pengguna - ' . ($this->setting->store_name ?? 'Toko Digital'));
    }
}