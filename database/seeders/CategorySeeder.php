<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
        [
            'name' => 'Streaming & Hiburan',
        ],
        [       
            'name' => 'Bisnis & Marketing',
        ],
        [
            'name' => 'AI Tools',
        ],
        [
            'name' => 'Aset Digital',
        ],
        [
            'name' => 'Ebook',
        ]
    ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}