<?php

namespace App\Helpers;

use App\Models\Order;

class TransactionHelper
{
    public static function generateUniqueTrxId(): string
    {
        $prefix = 'RC';
        do {
            $randomString = $prefix . mt_rand(100000, 999999); 
        } while (Order::where('order_number', $randomString)->exists());

        return $randomString;
    }
}
