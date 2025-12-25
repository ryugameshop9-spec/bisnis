<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Voucher extends Model
{
    protected $fillable = [
        'code',
        'name',
        'type',
        'value',
        'usage_limit',
        'used_count',
        'valid_from',
        'valid_until',
        'is_active',
    ];

    protected $casts = [
        'valid_from' => 'date',
        'valid_until' => 'date',
        'is_active' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($voucher) {
            $voucher->code = strtoupper($voucher->code);
        });
        
        static::updating(function ($voucher) {
            if ($voucher->isDirty('code')) {
                $voucher->code = strtoupper($voucher->code);
            }
        });
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeValid($query)
    {
        $now = Carbon::now();
        return $query->where('valid_from', '<=', $now)
                    ->where('valid_until', '>=', $now);
    }

    public function scopeAvailable($query)
    {
        return $query->where(function ($q) {
            $q->whereNull('usage_limit')
              ->orWhereRaw('used_count < usage_limit');
        });
    }

    public function isValid(): bool
    {
        $now = Carbon::now();
        return $this->is_active 
            && $this->valid_from <= $now 
            && $this->valid_until >= $now;
    }

    public function isAvailable(): bool
    {
        return $this->usage_limit === null || $this->used_count < $this->usage_limit;
    }

    public function canBeUsed(): bool
    {
        return $this->isValid() 
            && $this->isAvailable();
    }

    public function incrementUsage(): void
    {
        $this->increment('used_count');
    }

}
