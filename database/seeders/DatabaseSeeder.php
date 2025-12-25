<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        User::factory()->create([
            'name' => 'Admin Ruang Digital',
            'email' => 'admin@gmail.com',
        ]);

        // Run all seeders
        $this->call([
            CategorySeeder::class,
            VariantSeeder::class,
            ProductSeeder::class,
            SettingSeeder::class,
            VoucherSeeder::class,
            QnaSectionSeeder::class,
            TermsConditionSeeder::class,
            PaymentMethodSeeder::class,
        ]);
    }
}
