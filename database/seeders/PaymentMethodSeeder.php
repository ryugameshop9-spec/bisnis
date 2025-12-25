<?php

namespace Database\Seeders;

use App\Models\PaymentMethod;
use Illuminate\Database\Seeder;

class PaymentMethodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $paymentMethods = [
            [
                'id' => 1,
                'account_name' => 'Ruang Digital',
                'account_number' => '108273627718282',
                'bank_name' => 'BRI',
                'logo' => 'payment-methods/01K52PBMBNGAHTF0J7NWNAE0P1.png',
                'is_active' => 1,
            ],
            [
                'id' => 2,
                'account_name' => 'Ruang Digital',
                'account_number' => '10827362771',
                'bank_name' => 'BCA',
                'logo' => 'payment-methods/01K52PE1Y0NMQJDTNHGR8DB51V.svg',
                'is_active' => 1,
            ],
            [
                'id' => 3,
                'account_name' => 'Ruang Digital',
                'account_number' => '1082736277183',
                'bank_name' => 'BNI',
                'logo' => 'payment-methods/01K52PFQ671TD8KGY6NE2PVR4P.svg',
                'is_active' => 1,
            ]
        ];

        foreach ($paymentMethods as $paymentMethod) {
            PaymentMethod::create($paymentMethod);
        }
    }
}
