<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = [
        'store_logo',
        'store_name',
        'store_description',
        'store_email',
        'store_phone',
        'social_facebook',
        'social_tiktok',
        'social_instagram',
        'social_youtube',
        'payment_gateway',
        'service_fee_midtrans',
        'whatsapp_notification',
        'whatsapp_number_notification',
    ];

    protected $casts = [
        'payment_gateway' => 'boolean',
        'whatsapp_notification' => 'boolean',
    ];
}
