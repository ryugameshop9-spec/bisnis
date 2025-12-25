<?php

namespace Database\Seeders;

use App\Models\TermsCondition;
use Illuminate\Database\Seeder;

class TermsConditionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        TermsCondition::create([
            'content' => '<h2>Syarat dan Ketentuan Penggunaan</h2>

            <p>Selamat datang di platform kami. Dengan mengakses dan menggunakan layanan kami, Anda menyetujui untuk terikat oleh syarat dan ketentuan berikut:</p>

            <h3>1. Ketentuan Umum</h3>
            <p>Dengan menggunakan layanan kami, Anda menyatakan bahwa Anda telah membaca, memahami, dan menyetujui untuk terikat oleh syarat dan ketentuan ini. Jika Anda tidak setuju dengan syarat dan ketentuan ini, mohon untuk tidak menggunakan layanan kami.</p>

            <h3>2. Penggunaan Layanan</h3>
            <p>Anda setuju untuk menggunakan layanan kami hanya untuk tujuan yang sah dan sesuai dengan syarat dan ketentuan ini. Anda tidak diperkenankan untuk:</p>
            <ul>
                <li>Melanggar hukum atau peraturan yang berlaku</li>
                <li>Melanggar hak kekayaan intelektual pihak lain</li>
                <li>Menyebarkan konten yang melanggar hukum atau tidak pantas</li>
                <li>Menggunakan layanan untuk tujuan yang merugikan pihak lain</li>
            </ul>

            <h3>3. Akun Pengguna</h3>
            <p>Untuk mengakses beberapa fitur layanan kami, Anda mungkin perlu membuat akun. Anda bertanggung jawab untuk menjaga kerahasiaan informasi akun Anda dan semua aktivitas yang terjadi di bawah akun Anda.</p>

            <h3>4. Pembelian dan Pembayaran</h3>
            <p>Dengan melakukan pembelian melalui platform kami, Anda menyetujui untuk:</p>
            <ul>
                <li>Memberikan informasi pembayaran yang akurat dan lengkap</li>
                <li>Membayar semua biaya yang timbul dari akun Anda</li>
                <li>Mematuhi syarat dan ketentuan pembayaran yang berlaku</li>
            </ul>

            <h3>5. Pengembalian Dana dan Pembatalan</h3>
            <p>Kebijakan pengembalian dana dan pembatalan kami adalah sebagai berikut:</p>
            <ul>
                <li>Produk digital tidak dapat dikembalikan atau dibatalkan setelah diunduh</li>
                <li>Permintaan pengembalian dana harus diajukan dalam waktu 7 hari setelah pembelian</li>
                <li>Pengembalian dana akan diproses dalam waktu 14 hari kerja</li>
            </ul>

            <h3>6. Hak Kekayaan Intelektual</h3>
            <p>Semua konten yang tersedia melalui layanan kami, termasuk tetapi tidak terbatas pada teks, grafik, logo, ikon, gambar, klip audio, unduhan digital, dan kompilasi data, adalah milik kami atau pemberi lisensi kami dan dilindungi oleh hukum hak cipta.</p>

            <h3>7. Batasan Tanggung Jawab</h3>
            <p>Kami tidak bertanggung jawab atas kerugian langsung, tidak langsung, insidental, khusus, atau konsekuensial yang timbul dari penggunaan atau ketidakmampuan untuk menggunakan layanan kami.</p>

            <h3>8. Perubahan Syarat dan Ketentuan</h3>
            <p>Kami berhak untuk mengubah syarat dan ketentuan ini kapan saja. Perubahan akan efektif segera setelah diposting di platform kami. Penggunaan berkelanjutan Anda atas layanan kami setelah perubahan tersebut merupakan persetujuan Anda terhadap syarat dan ketentuan yang diubah.</p>

            <h3>9. Hukum yang Berlaku</h3>
            <p>Syarat dan ketentuan ini diatur oleh dan ditafsirkan sesuai dengan hukum Indonesia, tanpa memperhatikan prinsip-prinsip konflik hukum.</p>

            <h3>10. Hubungi Kami</h3>
            <p>Jika Anda memiliki pertanyaan tentang syarat dan ketentuan ini, silakan hubungi kami melalui informasi kontak yang tersedia di platform kami.</p>'
        ]);
    }
}
