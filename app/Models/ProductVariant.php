<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductVariant extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'variant_type1',
        'variant_option1',
        'variant_type2',
        'variant_option2',
        'price',
        'discount_price',
        'download_url'
    ];

    /**
     * Get the product that owns this variant.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Get the first variant type.
     */
    public function variantType1(): BelongsTo
    {
        return $this->belongsTo(VariantType::class, 'variant_type1', 'name');
    }
    
    /**
     * Get the second variant type.
     */
    public function variantType2(): BelongsTo
    {
        return $this->belongsTo(VariantType::class, 'variant_type2', 'name');
    }
    
    /**
     * Get formatted variant name.
     */
    public function getVariantNameAttribute(): string
    {
        $parts = [];
        
        if ($this->variant_type1 && $this->variant_option1) {
            $parts[] = $this->variant_type1 . ': ' . $this->variant_option1;
        }
        
        if ($this->variant_type2 && $this->variant_option2) {
            $parts[] = $this->variant_type2 . ': ' . $this->variant_option2;
        }
        
        return implode(' | ', $parts);
    }

    public function getDiscountPercentageAttribute()
    {
        return $this->discount_price ? (int)(($this->price - $this->discount_price) / $this->price * 100) : 0;
    }

    public function hasDiscount()
    {
        return $this->discount_price > 0;
    }

    public function getFinalPriceAttribute()
    {
        return $this->hasDiscount() ? $this->discount_price : $this->price;
    }

}