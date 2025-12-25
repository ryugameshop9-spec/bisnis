<main>
    <!-- Hero Section -->
    <section class="relative overflow-hidden px-4 mt-8 sm:px-6 lg:px-8 py-8 sm:py-12 bg-gradient-to-l from-[#0D1164] to-[#17313E] rounded-4xl mx-4">
        <div class="absolute inset-0">
            <div class="absolute inset-0 bg-gradient-to-l from-[#0D1164] to-[#17313E] opacity-90"></div>
            <div class="absolute inset-0 bg-grid-white/[0.05] bg-grid-12"></div>
        </div>
        
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col items-center justify-center text-center">
            <h1 class="text-3xl md:text-4xl lg:text-5xl font-bold text-white mb-4">Syarat dan Ketentuan</h1>
            <p class="text-lg text-white/80 max-w-3xl">
                Informasi lengkap mengenai syarat dan ketentuan penggunaan layanan kami
            </p>
        </div>
    </section>

    <!-- Terms Content Section -->
    <section class="content-teks py-12 md:py-16">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-[32px] shadow-sm p-6 md:p-10">
                @if($terms)
                    <div class="prose prose-blue max-w-none">
                        {!! $terms->content !!}
                    </div>
                @else
                    <div class="text-center py-10">
                        <div class="mb-4">
                            <i data-lucide="file-question" class="w-16 h-16 mx-auto text-gray-400"></i>
                        </div>
                        <h3 class="text-lg font-medium text-gray-900">Syarat dan Ketentuan Belum Tersedia</h3>
                        <p class="mt-2 text-sm text-gray-500">Mohon maaf, syarat dan ketentuan sedang dalam proses pembuatan.</p>
                    </div>
                @endif
            </div>
        </div>
    </section>

    <!-- Contact Support Section -->
    <section class="py-12 md:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-gradient-to-l from-[#0D1164] to-[#17313E] rounded-[32px] overflow-hidden">
                <div class="px-6 py-12 md:p-12 lg:p-16 flex flex-col md:flex-row items-center justify-between gap-8">
                    <div class="text-center md:text-left">
                        <h2 class="text-2xl md:text-3xl font-bold text-white mb-4">Butuh Bantuan Lebih Lanjut?</h2>
                        <p class="text-white/80 max-w-xl">
                            Jika Anda memiliki pertanyaan lebih lanjut tentang syarat dan ketentuan kami, jangan ragu untuk menghubungi tim dukungan kami.
                        </p>
                    </div>
                    
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="https://wa.me/{{ $setting->store_phone }}" class="inline-flex items-center justify-center px-6 py-3 bg-white text-blue-900 font-medium rounded-full hover:bg-blue-50 transition-all duration-200 gap-2">
                            <i data-lucide="message-circle" class="w-5 h-5"></i>
                            <span>WhatsApp</span>
                        </a>
                        <a href="mailto:{{ $setting->store_email }}" class="inline-flex items-center justify-center px-6 py-3 bg-transparent border border-white text-white font-medium rounded-full hover:bg-white/10 transition-all duration-200 gap-2">
                            <i data-lucide="mail" class="w-5 h-5"></i>
                            <span>Email</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/content.css') }}">
@endpush