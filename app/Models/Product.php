<?php

namespace App\Models;

use App\Models\Order;
use App\Models\Category;
use App\Helpers\SlugHelper;
use App\Models\ProductVariant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'image',
        'is_active',
        'is_popular',
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($product) {
            if (empty($product->slug)) {
                $product->slug = SlugHelper::generateUniqueSlug($product->name, $product);
            }
        });
        
        static::updating(function ($product) {
            if ($product->isDirty('name') && empty($product->slug)) {
                $product->slug = SlugHelper::generateUniqueSlug($product->name, $product);
            }
        });
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function product_variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function benefits(): HasMany
    {
        return $this->hasMany(ProductBenefit::class);
    }

    public function getDownloadUrlAttribute()
    {
        return $this->product_variants()->first()?->download_url;
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopePopular($query)
    {
        return $query->where('is_popular', true);
    }

    public function scopeOrderByPopularity($query, $search = null)
    {
        return $query
            ->when($search, fn($q) => $q->where('name', 'like', "%{$search}%"))
            ->withCount('orders')
            ->orderByRaw('CASE WHEN is_popular = 1 THEN 0 ELSE 1 END')
            ->orderByDesc('orders_count');
    }

    public function scopeByCategory($query, $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }
    
    public function scopeNew($query)
    {
        return $query->orderBy('created_at', 'desc')->take(4);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function scopeDiscount($query)
    {
        // Filter produk yang punya diskon pada salah satu variannya
        $query->whereExists(function ($q) {
            $q->selectRaw(1)
              ->from('product_variants')
              ->whereColumn('product_variants.product_id', 'products.id')
              ->where('product_variants.discount_price', '>', 0);
        });

        // Urutkan berdasarkan persentase diskon terbesar dari varian pertama
        return $query->orderByRaw('(
            SELECT CASE 
                WHEN product_variants.discount_price > 0 AND product_variants.price > 0 THEN 
                    ((product_variants.price - product_variants.discount_price) / product_variants.price * 100)
                ELSE 0 
            END
            FROM product_variants
            WHERE product_variants.product_id = products.id
            ORDER BY product_variants.id ASC
            LIMIT 1
        ) DESC');
    }

    public function scopeHighPrice($query)
    {
        // Urutkan berdasarkan final price TERTINGGI dari semua varian (discount_price jika ada, kalau tidak price)
        // Menggunakan MAX untuk memastikan produk dengan beberapa varian diurutkan berdasarkan harga maksimum.
        return $query->orderByRaw('COALESCE((
            SELECT MAX(COALESCE(NULLIF(product_variants.discount_price, 0), product_variants.price))
            FROM product_variants
            WHERE product_variants.product_id = products.id
        ), 0) DESC')
        // Tie-breaker agar urutan stabil ketika harga sama
        ->orderBy('products.id', 'desc');
    }

    public function scopeLowPrice($query) 
    {
        // Urutkan berdasarkan final price TERENDAH dari semua varian (discount_price jika ada, kalau tidak price)
        // Menggunakan MIN untuk memastikan produk dengan beberapa varian diurutkan berdasarkan harga minimum.
        return $query->orderByRaw('COALESCE((
            SELECT MIN(COALESCE(NULLIF(product_variants.discount_price, 0), product_variants.price))
            FROM product_variants
            WHERE product_variants.product_id = products.id
        ), 0) ASC')
        // Tie-breaker agar urutan stabil ketika harga sama
        ->orderBy('products.id', 'asc');
    }

    /**
     * Get the first variant of the product
     */
    public function getFirstVariantAttribute()
    {
        return $this->product_variants()->first();
    }

    /**
     * Get price from the first variant
     */
    public function getPriceAttribute()
    {
        return $this->first_variant?->price ?? 0;
    }

    /**
     * Get discount price from the first variant
     */
    public function getDiscountPriceAttribute()
    {
        return $this->first_variant?->discount_price ?? 0;
    }

    /**
     * Check if the product has discount (from first variant)
     */
    public function hasDiscount()
    {
        return $this->first_variant?->hasDiscount() ?? false;
    }

    /**
     * Get final price from the first variant
     */
    public function getFinalPriceAttribute()
    {
        return $this->first_variant?->final_price ?? $this->price;
    }

    /**
     * Get discount percentage from the first variant
     */
    public function getDiscountPercentageAttribute()
    {
        return $this->first_variant?->discount_percentage ?? 0;
    }
   
}
