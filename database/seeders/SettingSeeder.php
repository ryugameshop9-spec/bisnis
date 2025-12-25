<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Setting::create([
            'store_logo' => 'store-logo/01K52J34AEE3YHSZ8HRMJ75XXC.jpeg',
            'store_name' => 'Ruang Digital',
            'store_description' => 'Platform terpercaya untuk membeli produk digital berkualitas tinggi. Kami menyediakan software, e-book, template, kursus online, dan berbagai produk digital lainnya dengan harga terjangkau.',
            'store_email' => 'info@ruangdigital.com',
            'store_phone' => '6281234567890',
            'social_facebook' => 'https://facebook.com/ruangdigital',
            'social_tiktok' => 'https://tiktok.com/@ruangdigital',
            'social_instagram' => 'https://instagram.com/ruangdigital',
            'social_youtube' => 'https://youtube.com/ruangdigital',
            'payment_gateway' => false,
            'whatsapp_notification' => false,
        ]);
    }
}