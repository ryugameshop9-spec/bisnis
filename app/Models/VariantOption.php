<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VariantOption extends Model
{
    use HasFactory;

    protected $fillable = [
        'variant_type_id',
        'name',
        'sort_order',
    ];

    /**
     * Get the variant type that owns this option.
     */
    public function variantType(): BelongsTo
    {
        return $this->belongsTo(VariantType::class);
    }

    /**
     * Scope a query to order by sort order.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order');
    }

    /**
     * Scope a query to filter by variant type.
     */
    public function scopeByVariantType($query, $variantTypeId)
    {
        return $query->where('variant_type_id', $variantTypeId);
    }

   
}