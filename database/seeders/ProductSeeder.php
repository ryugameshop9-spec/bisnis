<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'category' => 'Streaming & Hiburan',
                'name' => 'Netflix Premium 4K',
                'description' => 'Akun Netflix premium 4K UHD, tanpa iklan, siap pakai. Cocok untuk keluarga dan hiburan harian.',
                'is_popular' => true,
                'variants' => [
                    [
                        'variant_type1' => 'Durasi',
                        'variant_option1' => '1 Bulan',
                        'variant_type2' => 'Profil',
                        'variant_option2' => '1',
                        'price' => 120000,
                        'discount_price' => 99000,
                        'download_url' => 'https://example.com/download/netflix-premium-1b-1p'
                    ],
                    [
                        'variant_type1' => 'Durasi',
                        'variant_option1' => '1 Bulan',
                        'variant_type2' => 'Profil',
                        'variant_option2' => '2',
                        'price' => 180000,
                        'discount_price' => 149000,
                        'download_url' => 'https://example.com/download/netflix-premium-1b-2p'
                    ],
                    [
                        'variant_type1' => 'Durasi',
                        'variant_option1' => '3 Bulan',
                        'variant_type2' => 'Profil',
                        'variant_option2' => '1',
                        'price' => 350000,
                        'discount_price' => 299000,
                        'download_url' => 'https://example.com/download/netflix-premium-3b-1p'
                    ],
                ],
                'benefits' => [
                    'Kualitas streaming 4K UHD',
                    'Tanpa iklan',
                    'Garansi login selama masa aktif',
                    'Support multi-perangkat',
                ],
            ],

            [
                'category' => 'Streaming & Hiburan',
                'name' => 'Spotify Premium',
                'description' => 'Akun Spotify Premium untuk mendengarkan musik tanpa iklan, offline download, dan kualitas audio tinggi.',
                'is_popular' => false,
                'variants' => [
                    [
                        'variant_type1' => 'Durasi',
                        'variant_option1' => '1 Bulan',
                        'variant_type2' => 'Tipe',
                        'variant_option2' => 'Individu',
                        'price' => 59000,
                        'discount_price' => 49000,
                        'download_url' => 'https://example.com/download/spotify-premium-1b-individu'
                    ],
                    [
                        'variant_type1' => 'Durasi',
                        'variant_option1' => '1 Bulan',
                        'variant_type2' => 'Tipe',
                        'variant_option2' => 'Family',
                        'price' => 99000,
                        'discount_price' => 89000,
                        'download_url' => 'https://example.com/download/spotify-premium-1b-family'
                    ],
                    [
                        'variant_type1' => 'Durasi',
                        'variant_option1' => '3 Bulan',
                        'variant_type2' => 'Tipe',
                        'variant_option2' => 'Individu',
                        'price' => 159000,
                        'discount_price' => 139000,
                        'download_url' => 'https://example.com/download/spotify-premium-3b-individu'
                    ],
                ],
                'benefits' => [
                    'Tanpa iklan',
                    'Download lagu untuk offline',
                    'Kualitas audio tinggi',
                ],
            ],

            [
                'category' => 'Bisnis & Marketing',
                'name' => 'Canva Pro',
                'description' => 'Akun Canva Pro untuk kebutuhan desain profesional: brand kit, background remover, editor premium, dan stock assets.',
                'is_popular' => true,
                'variants' => [
                    [
                        'variant_type1' => 'Akun',
                        'variant_option1' => 'invite',
                        'variant_type2' => 'Durasi',
                        'variant_option2' => '1 Bulan',
                        'price' => 75000,
                        'discount_price' => 65000,
                        'download_url' => 'https://example.com/download/canva-pro-1b-1s'
                    ],
                    [
                        'variant_type1' => 'Akun',
                        'variant_option1' => 'invite',
                        'variant_type2' => 'Durasi',
                        'variant_option2' => '3 Bulan',
                        'price' => 249000,
                        'discount_price' => 219000,
                        'download_url' => 'https://example.com/download/canva-pro-3b-1s'    
                    ],
                    [
                        'variant_type1' => 'Akun',
                        'variant_option1' => 'invite',
                        'variant_type2' => 'Durasi',
                        'variant_option2' => '6 Bulan',
                        'price' => 399000,
                        'discount_price' => 359000,
                        'download_url' => 'https://example.com/download/canva-pro-6b-1s'
                    ],
                ],
                'benefits' => [
                    'Akses semua fitur Pro',
                    'Brand Kit & Template premium',
                    'Stock foto, video, dan audio',
                ],
            ],

            [
                'category' => 'AI Tools',
                'name' => 'ChatGPT Plus / GPT-4',
                'description' => 'Akun akses GPT-4 untuk generasi konten, coding assistant, analisis data, dan integrasi workflow.',
                'is_popular' => true,
                'variants' => [
                    [
                        'variant_type1' => 'Durasi',
                        'variant_option1' => '1 Bulan',
                        'variant_type2' => 'Limit',
                        'variant_option2' => 'Standar',
                        'price' => 250000,
                        'discount_price' => 229000,
                        'download_url' => 'https://example.com/download/chatgpt-plus-1b-std'
                    ],
                    [
                        'variant_type1' => 'Durasi',
                        'variant_option1' => '1 Bulan',
                        'variant_type2' => 'Limit',
                        'variant_option2' => 'Pro',
                        'price' => 350000,
                        'discount_price' => 329000,
                        'download_url' => 'https://example.com/download/chatgpt-plus-1b-pro'
                    ],
                    [
                        'variant_type1' => 'Durasi',
                        'variant_option1' => '3 Bulan',
                        'variant_type2' => 'Limit',
                        'variant_option2' => 'Standar',
                        'price' => 699000,
                        'discount_price' => 649000,
                        'download_url' => 'https://example.com/download/chatgpt-plus-3b-std'
                    ],
                ],
                'benefits' => [
                    'Akses GPT-4',
                    'Prioritas akses saat peak time',
                    'Integrasi dengan plugin/tools pendukung',
                ],
            ],

            [
                'category' => 'Ebook',
                'name' => 'Ebook Sukses Bisnis Digital',
                'description' => 'Ebook komprehensif tentang strategi bisnis digital, funneling, automation, dan monetisasi konten.',
                'is_popular' => false,
                'variants' => [
                    [
                        'variant_type1' => 'Format',
                        'variant_option1' => 'PDF',
                        'variant_type2' => 'Lisensi',
                        'variant_option2' => 'Personal',
                        'price' => 49000,
                        'discount_price' => 39000,
                        'download_url' => 'https://example.com/download/ebook-bisnis-pdf-personal'
                    ],
                    [
                        'variant_type1' => 'Format',
                        'variant_option1' => 'EPUB',
                        'variant_type2' => 'Lisensi',
                        'variant_option2' => 'Personal',
                        'price' => 59000,
                        'discount_price' => 45000,
                        'download_url' => 'https://example.com/download/ebook-bisnis-epub-personal'
                    ],
                    [
                        'variant_type1' => 'Format',
                        'variant_option1' => 'PDF',
                        'variant_type2' => 'Lisensi',
                        'variant_option2' => 'Komersial',
                        'price' => 149000,
                        'discount_price' => 129000,
                        'download_url' => 'https://example.com/download/ebook-bisnis-pdf-komersial'
                    ],
                ],
                'benefits' => [
                    'Konten mendalam dan studi kasus',
                    'Update gratis untuk revisi minor',
                    'Bisa dibaca di multi device',
                ],
            ],

            [
                'category' => 'Aset Digital',
                'name' => 'Icon Pack Pro 10.000+ Asset',
                'description' => 'Koleksi icon premium untuk UI/UX, mobile, dan web. Termasuk SVG, PNG, dan varian warna.',
                'is_popular' => false,
                'variants' => [
                    [
                        'variant_type1' => 'Format',
                        'variant_option1' => 'SVG',
                        'variant_type2' => 'Lisensi',
                        'variant_option2' => 'Personal',
                        'price' => 79000,
                        'discount_price' => 69000,
                        'download_url' => 'https://example.com/download/icon-pack-svg-personal'
                    ],
                    [
                        'variant_type1' => 'Format',
                        'variant_option1' => 'PNG',
                        'variant_type2' => 'Lisensi',
                        'variant_option2' => 'Personal',
                        'price' => 59000,
                        'discount_price' => 49000,
                        'download_url' => 'https://example.com/download/icon-pack-png-personal'
                    ],
                    [
                        'variant_type1' => 'Format',
                        'variant_option1' => 'SVG+PNG',
                        'variant_type2' => 'Lisensi',
                        'variant_option2' => 'Komersial',
                        'price' => 199000,
                        'discount_price' => 179000,
                        'download_url' => 'https://example.com/download/icon-pack-bundle-komersial'
                    ],
                ],
                'benefits' => [
                    'File siap pakai untuk desain',
                    'Termasuk varian warna dan ukuran',
                    'Dukungan format modern (SVG/PNG)',
                ],
            ],
            [
                'category' => 'Streaming & Hiburan',
                'name' => 'Disney+ Hotstar Premium',
                'description' => 'Akun Disney+ Hotstar premium untuk streaming film dan series terbaru tanpa iklan.',
                'is_popular' => true,
                'variants' => [
                    [
                        'variant_type1' => 'Durasi',
                        'variant_option1' => '1 Bulan',
                        'variant_type2' => 'Tipe',
                        'variant_option2' => 'Individu',
                        'price' => 49000,
                        'discount_price' => 45000,
                        'download_url' => 'https://example.com/download/disney-hotstar-1b-individu'
                    ],
                    [
                        'variant_type1' => 'Durasi',
                        'variant_option1' => '3 Bulan',
                        'variant_type2' => 'Tipe',
                        'variant_option2' => 'Individu',
                        'price' => 129000,
                        'discount_price' => 119000,
                        'download_url' => 'https://example.com/download/disney-hotstar-3b-individu'
                    ],
                    [
                        'variant_type1' => 'Durasi',
                        'variant_option1' => '1 Bulan',
                        'variant_type2' => 'Tipe',
                        'variant_option2' => 'Family',
                        'price' => 99000,
                        'discount_price' => 89000,
                        'download_url' => 'https://example.com/download/disney-hotstar-1b-family'
                    ],
                ],
                'benefits' => [
                    'Akses konten eksklusif',
                    'Tanpa iklan',
                    'Kualitas HD',
                ],
            ],

            [
                'category' => 'Streaming & Hiburan',
                'name' => 'YouTube Premium Family',
                'description' => 'Langganan YouTube Premium Family untuk menonton tanpa iklan dan akses YouTube Music.',
                'is_popular' => false,
                'variants' => [
                    [
                        'variant_type1' => 'Durasi',
                        'variant_option1' => '1 Bulan',
                        'variant_type2' => 'Seat',
                        'variant_option2' => '1',
                        'price' => 79000,
                        'discount_price' => 69000,
                        'download_url' => 'https://example.com/download/youtube-premium-1b-1seat'
                    ],
                    [
                        'variant_type1' => 'Durasi',
                        'variant_option1' => '1 Bulan',
                        'variant_type2' => 'Seat',
                        'variant_option2' => '5',
                        'price' => 149000,
                        'discount_price' => 129000,
                        'download_url' => 'https://example.com/download/youtube-premium-1b-5seat'
                    ],
                    [
                        'variant_type1' => 'Durasi',
                        'variant_option1' => '3 Bulan',
                        'variant_type2' => 'Seat',
                        'variant_option2' => '1',
                        'price' => 219000,
                        'discount_price' => 199000,
                        'download_url' => 'https://example.com/download/youtube-premium-3b-1seat'
                    ],
                ],
                'benefits' => [
                    'Tanpa iklan',
                    'Akses YouTube Music',
                    'Mode background dan download',
                ],
            ],

            [
                'category' => 'Bisnis & Marketing',
                'name' => 'Microsoft 365 Family',
                'description' => 'Lisensi Microsoft 365 Family untuk 6 user, termasuk Word, Excel, PowerPoint, OneDrive.',
                'is_popular' => true,
                'variants' => [
                    [
                        'variant_type1' => 'Durasi',
                        'variant_option1' => '1 Bulan',
                        'variant_type2' => 'Seat',
                        'variant_option2' => '1',
                        'price' => 99000,
                        'discount_price' => 89000,
                        'download_url' => 'https://example.com/download/ms365-1b-1seat'
                    ],
                    [
                        'variant_type1' => 'Durasi',
                        'variant_option1' => '3 Bulan',
                        'variant_type2' => 'Seat',
                        'variant_option2' => '5',
                        'price' => 279000,
                        'discount_price' => 249000,
                        'download_url' => 'https://example.com/download/ms365-3b-5seat'
                    ],
                ],
                'benefits' => [
                    'Aplikasi Office lengkap',
                    'Penyimpanan OneDrive',
                    'Lisensi resmi',
                ],
            ],

            [
                'category' => 'Bisnis & Marketing',
                'name' => 'Adobe Creative Cloud Express',
                'description' => 'Akun Adobe Express untuk desain cepat, social media content, dan template profesional.',
                'is_popular' => false,
                'variants' => [
                    [
                        'variant_type1' => 'Durasi',
                        'variant_option1' => '1 Bulan',
                        'variant_type2' => 'Tipe',
                        'variant_option2' => 'Individu',
                        'price' => 99000,
                        'discount_price' => 89000,
                        'download_url' => 'https://example.com/download/adobe-express-1b-individu'
                    ],
                    [
                        'variant_type1' => 'Durasi',
                        'variant_option1' => '3 Bulan',
                        'variant_type2' => 'Tipe',
                        'variant_option2' => 'Individu',
                        'price' => 279000,
                        'discount_price' => 249000,
                        'download_url' => 'https://example.com/download/adobe-express-3b-individu'
                    ],
                ],
                'benefits' => [
                    'Template premium',
                    'Integrasi brand kit',
                    'Aset siap pakai',
                ],
            ],

            [
                'category' => 'AI Tools',
                'name' => 'Midjourney Subscription',
                'description' => 'Akses Midjourney untuk generasi gambar AI berkualitas tinggi.',
                'is_popular' => true,
                'variants' => [
                    [
                        'variant_type1' => 'Durasi',
                        'variant_option1' => '1 Bulan',
                        'variant_type2' => 'Limit',
                        'variant_option2' => 'Standar',
                        'price' => 150000,
                        'discount_price' => 139000,
                        'download_url' => 'https://example.com/download/midjourney-1b-std'
                    ],
                    [
                        'variant_type1' => 'Durasi',
                        'variant_option1' => '1 Bulan',
                        'variant_type2' => 'Limit',
                        'variant_option2' => 'Pro',
                        'price' => 250000,
                        'discount_price' => 229000,
                        'download_url' => 'https://example.com/download/midjourney-1b-pro'
                    ],
                ],
                'benefits' => [
                    'Hasil gambar berkualitas',
                    'Akses prioritas',
                    'Cocok untuk branding',
                ],
            ],

            [
                'category' => 'AI Tools',
                'name' => 'Notion AI',
                'description' => 'Akses Notion AI untuk membantu menulis, merangkum, dan mengelola pengetahuan.',
                'is_popular' => false,
                'variants' => [
                    [
                        'variant_type1' => 'Durasi',
                        'variant_option1' => '1 Bulan',
                        'variant_type2' => 'Tipe',
                        'variant_option2' => 'Individu',
                        'price' => 79000,
                        'discount_price' => 69000,
                        'download_url' => 'https://example.com/download/notion-ai-1b-individu'
                    ],
                    [
                        'variant_type1' => 'Durasi',
                        'variant_option1' => '3 Bulan',
                        'variant_type2' => 'Tipe',
                        'variant_option2' => 'Individu',
                        'price' => 219000,
                        'discount_price' => 199000,
                        'download_url' => 'https://example.com/download/notion-ai-3b-individu'
                    ],
                ],
                'benefits' => [
                    'Penulisan cepat',
                    'Auto-summarize',
                    'Integrasi workspace',
                ],
            ],

            [
                'category' => 'Ebook',
                'name' => 'Ebook UI Design System',
                'description' => 'Panduan lengkap membangun Design System untuk produk digital.',
                'is_popular' => false,
                'variants' => [
                    [
                        'variant_type1' => 'Format',
                        'variant_option1' => 'PDF',
                        'variant_type2' => 'Lisensi',
                        'variant_option2' => 'Personal',
                        'price' => 69000,
                        'discount_price' => 59000,
                        'download_url' => 'https://example.com/download/ebook-ui-pdf-personal'
                    ],
                    [
                        'variant_type1' => 'Format',
                        'variant_option1' => 'PDF',
                        'variant_type2' => 'Lisensi',
                        'variant_option2' => 'Komersial',
                        'price' => 159000,
                        'discount_price' => 139000,
                        'download_url' => 'https://example.com/download/ebook-ui-pdf-komersial'
                    ],
                ],
                'benefits' => [
                    'Best practice industri',
                    'Contoh komponen siap pakai',
                    'Update berkala',
                ],
            ],

            [
                'category' => 'Aset Digital',
                'name' => 'UI Kit Web Dashboard',
                'description' => 'UI Kit profesional untuk dashboard web, termasuk layout, tabel, grafik, dan form.',
                'is_popular' => true,
                'variants' => [
                    [
                        'variant_type1' => 'Format',
                        'variant_option1' => 'SVG',
                        'variant_type2' => 'Lisensi',
                        'variant_option2' => 'Personal',
                        'price' => 149000,
                        'discount_price' => 129000,
                        'download_url' => 'https://example.com/download/uikit-dashboard-svg-personal'
                    ],
                    [
                        'variant_type1' => 'Format',
                        'variant_option1' => 'SVG+PNG',
                        'variant_type2' => 'Lisensi',
                        'variant_option2' => 'Komersial',
                        'price' => 249000,
                        'discount_price' => 219000,
                        'download_url' => 'https://example.com/download/uikit-dashboard-bundle-komersial'
                    ],
                ],
                'benefits' => [
                    'Komponen siap produksi',
                    'Dokumentasi ringkas',
                    'Mudah dikustomisasi',
                ],
            ],

            [
                'category' => 'Aset Digital',
                'name' => 'Illustration Pack Flat Style',
                'description' => 'Paket ilustrasi flat style untuk presentasi, landing page, dan sosial media.',
                'is_popular' => false,
                'variants' => [
                    [
                        'variant_type1' => 'Format',
                        'variant_option1' => 'PNG',
                        'variant_type2' => 'Lisensi',
                        'variant_option2' => 'Personal',
                        'price' => 79000,
                        'discount_price' => 69000,
                        'download_url' => 'https://example.com/download/illustration-pack-png-personal'
                    ],
                    [
                        'variant_type1' => 'Format',
                        'variant_option1' => 'SVG',
                        'variant_type2' => 'Lisensi',
                        'variant_option2' => 'Komersial',
                        'price' => 179000,
                        'discount_price' => 159000,
                        'download_url' => 'https://example.com/download/illustration-pack-svg-komersial'
                    ],
                ],
                'benefits' => [
                    'Ratusan ilustrasi tematik',
                    'Cocok untuk brand modern',
                    'Kualitas tinggi',
                ],
            ],
        ];

        foreach ($products as $p) {
            $category = Category::where('name', $p['category'])->first();
            if (! $category) {
                // Skip jika kategori tidak ditemukan
                continue;
            }

            $product = Product::create([
                'category_id' => $category->id,
                'name' => $p['name'],
                'description' => $p['description'],
                'image' => 'products/default-product.jpg',
                'is_active' => true,
                'is_popular' => $p['is_popular'] ?? false,
            ]);

            foreach ($p['variants'] as $v) {
                $product->product_variants()->create([
                    'variant_type1' => $v['variant_type1'] ?? null,
                    'variant_option1' => $v['variant_option1'] ?? null,
                    'variant_type2' => $v['variant_type2'] ?? null,
                    'variant_option2' => $v['variant_option2'] ?? null,
                    'price' => $v['price'],
                    'discount_price' => $v['discount_price'] ?? 0,
                    'download_url' => $v['download_url'],
                ]);
            }

            foreach ($p['benefits'] as $benefit) {
                $product->benefits()->create([
                    'benefit' => $benefit,
                ]);
            }
        }
    }
}