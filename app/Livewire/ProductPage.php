<?php

namespace App\Livewire;

use App\Models\Product;
use App\Models\Setting;
use Livewire\Component;
use App\Models\Category;
use Livewire\WithPagination;

class ProductPage extends Component
{
    use WithPagination;
    public $settings;
    public $selectedCategory = null;
    public $sortBy = 'newest'; 
    public $search = '';
    public $showProductModal = false;
    public $selectedProduct = null;

    protected $queryString = [
        'selectedCategory' => ['except' => null],
        'sortBy' => ['except' => 'newest'],
        'search' => ['except' => '']
    ];

    public function mount()
    {
        $this->settings = Setting::first();
    }

    public function resetFilters()
    {
        $this->reset(['selectedCategory', 'sortBy', 'search']);
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedSelectedCategory()
    {
        $this->resetPage();
    }

    public function updatedSortBy($value)
    {
        // Validasi nilai sort agar tidak menyebabkan error
        $allowed = ['newest', 'highest_price', 'lowest_price', 'discount', 'popular'];
        if (!in_array($value, $allowed, true)) {
            $this->sortBy = 'newest';
        }
        $this->resetPage();
    }

    public function selectCategory($categoryId)
    {
        $this->selectedCategory = $categoryId === $this->selectedCategory ? null : $categoryId;
        $this->resetPage();
    }

    public function setSortBy($sort)
    {
        $allowed = ['newest', 'highest_price', 'lowest_price', 'discount', 'popular'];
        $this->sortBy = in_array($sort, $allowed, true) ? $sort : 'newest';
        $this->resetPage();
    }

    public function showProduct($productId)
    {
        $this->selectedProduct = Product::with('category')->find($productId);
        $this->showProductModal = true;
    }

    public function closeModal()
    {
        $this->showProductModal = false;
        $this->selectedProduct = null;
    }

    public function getProductsProperty()
    {
        $query = Product::with(['category', 'product_variants'])->active();

        // Filter by search
        if ($this->search) {
            $query->where(function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('description', 'like', '%' . $this->search . '%');
            });
        }

        // Filter by category
        if ($this->selectedCategory) {
            $query->where('category_id', $this->selectedCategory);
        }

        // Apply sorting
        switch ($this->sortBy) {
            case 'highest_price':
                $query->highPrice();
                break;
            case 'lowest_price':
                $query->lowPrice();
                break;
            case 'discount':
                $query->discount();
                break;
            case 'popular':
                // Jangan reset query agar filter kategori & pencarian tetap konsisten
                $query->orderByPopularity();
                break;
            default: // newest
                $query->orderBy('created_at', 'desc');
                break;
        }

        return $query->paginate(12);
    }

    public function getCategoriesProperty()
    {
        return Category::query()
            ->withCount(['activeProducts'])
            ->orderBy('created_at', 'desc')
            ->get();
    }


    public function getSortLabel()
    {
        return match($this->sortBy) {
            'newest' => 'Terbaru',
            'highest_price' => 'Harga Tertinggi',
            'lowest_price' => 'Harga Terendah',
            'discount' => 'Diskon Terbesar',
            'popular' => 'Populer',
            default => 'Terbaru'
        };
    }

    public function formatPrice($price)
    {
        return 'Rp ' . number_format($price, 0, ',', '.');
    }

    public function render()
    {
        return view('livewire.product-page', [
            'products' => $this->products,
            'categories' => $this->categories,
        ])->layout('layouts.app', [
            'setting' => $this->settings,
            'categories' => $this->categories->take(4),
        ])->title('Produk - ' . $this->settings->store_name);
    }
}