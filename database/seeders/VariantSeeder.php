<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\VariantType;
use App\Models\VariantOption;

class VariantSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            'Durasi' => [
                ['name' => '1 Bulan'],
                ['name' => '3 Bulan'],
                ['name' => '6 Bulan'],
                ['name' => '12 Bulan'],
            ],
            'Akun' => [
                ['name' => 'Invite'],
                ['name' => 'Private'],
                ['name' => 'Sharing'],
            ],
            'Tipe' => [
                ['name' => 'Individu'],
                ['name' => 'Family'],
            ],
            'Seat' => [
                ['name' => '1'],
                ['name' => '5'],
            ],
            'Limit' => [
                ['name' => 'Standar'],
                ['name' => 'Pro'],
            ],
            'Format' => [
                ['name' => 'PDF'],
                ['name' => 'EPUB'],
                ['name' => 'SVG'],
                ['name' => 'PNG'],
                ['name' => 'SVG+PNG'],
            ],
            'Lisensi' => [
                ['name' => 'Personal'],
                ['name' => 'Komersial'],
            ],
        ];

        foreach ($data as $typeName => $options) {
            $type = VariantType::firstOrCreate(['name' => $typeName]);

            foreach ($options as $opt) {
                VariantOption::firstOrCreate(
                    [
                        'variant_type_id' => $type->id,
                        'name' => $opt['name'],
                    ]
                );
            }
        }
    }
}