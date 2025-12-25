<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\QnaSection;

class QnaSectionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faqs = [
            [
                'question' => 'Bagaimana cara melakukan pembelian produk digital?',
                'answer' => 'Untuk melakukan pembelian, pilih produk yang diinginkan, klik tombol "Beli Sekarang", isi data pembeli, pilih metode pembayaran, dan lakukan pembayaran. Setelah pembayaran dikonfirmasi, Anda akan mendapatkan link download melalui email.',            ],
            [
                'question' => 'Metode pembayaran apa saja yang tersedia?',
                'answer' => 'Kami menyediakan berbagai metode pembayaran melalui Midtrans, termasuk transfer bank (BCA, BNI, BRI, Mandiri), e-wallet (GoPay, OVO, DANA), kartu kredit/debit, dan virtual account.',            ],
            [
                'question' => 'Berapa lama proses konfirmasi pembayaran?',
                'answer' => 'Konfirmasi pembayaran biasanya dilakukan secara otomatis dalam 1-5 menit setelah pembayaran berhasil. Untuk transfer bank manual, konfirmasi dapat memakan waktu hingga 1x24 jam pada hari kerja.',            ],
            [
                'question' => 'Bagaimana cara download produk setelah pembayaran?',
                'answer' => 'Setelah pembayaran dikonfirmasi, Anda akan menerima email yang berisi link download produk. Link download juga dapat diakses melalui halaman detail pesanan di website kami.',            ],
            [
                'question' => 'Apakah ada batas waktu untuk download produk?',
                'answer' => 'Link download produk berlaku selamanya dan dapat diakses kapan saja. Namun, kami menyarankan untuk segera mendownload dan menyimpan produk setelah pembelian.',            ],
            [
                'question' => 'Bagaimana jika link download tidak berfungsi?',
                'answer' => 'Jika mengalami masalah dengan link download, silakan hubungi customer service kami melalui WhatsApp atau email dengan menyertakan nomor order. Kami akan membantu mengirimkan ulang link download.',            ],
            [
                'question' => 'Apakah produk yang dibeli bisa di-refund?',
                'answer' => 'Karena sifat produk digital yang dapat langsung digunakan setelah download, kami tidak menyediakan kebijakan refund. Pastikan untuk membaca deskripsi produk dengan teliti sebelum melakukan pembelian.',            ],
            [
                'question' => 'Apakah produk dilengkapi dengan dokumentasi?',
                'answer' => 'Ya, sebagian besar produk kami dilengkapi dengan dokumentasi lengkap, termasuk cara instalasi, konfigurasi, dan penggunaan. Dokumentasi biasanya tersedia dalam format PDF atau file README.',            ],
            [
                'question' => 'Bagaimana cara mendapatkan support teknis?',
                'answer' => 'Untuk support teknis, Anda dapat menghubungi kami melalui WhatsApp, email, atau live chat di website. Tim support kami siap membantu Anda dengan masalah instalasi dan konfigurasi produk.',            ],
            [
                'question' => 'Apakah ada diskon untuk pembelian dalam jumlah banyak?',
                'answer' => 'Ya, kami menyediakan voucher diskon dan promo khusus untuk pembelian dalam jumlah tertentu. Pantau terus website dan media sosial kami untuk mendapatkan informasi promo terbaru.',
            ],
            [
                'question' => 'Bagaimana cara menggunakan voucher diskon?',
                'answer' => 'Masukkan kode voucher pada halaman checkout sebelum melakukan pembayaran. Pastikan voucher masih berlaku dan memenuhi syarat minimum pembelian yang ditentukan.',
            ],
            [
                'question' => 'Apakah produk dapat digunakan untuk keperluan komersial?',
                'answer' => 'Lisensi penggunaan produk berbeda-beda tergantung jenis produk. Silakan baca keterangan lisensi pada deskripsi produk atau hubungi kami untuk informasi lebih detail mengenai penggunaan komersial.',
            ]
        ];

        foreach ($faqs as $faq) {
            QnaSection::create($faq);
        }
    }
}