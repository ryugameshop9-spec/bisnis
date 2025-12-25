<div>
    <div class="px-4 mt-8 sm:px-6 lg:px-8 py-8 sm:py-12 bg-gradient-to-l from-[#0D1164] to-[#17313E] rounded-4xl mx-4">
        <div class="mx-auto">
            <div class="text-center ">
                <div class="inline-flex items-center gap-1 sm:gap-2 bg-blue-100 text-blue-800 text-xs sm:text-sm font-medium px-3 sm:px-4 py-1.5 sm:py-2 rounded-full mb-3 sm:mb-4">
                    <i data-lucide="layers" class="w-3 h-3 sm:w-4 sm:h-4"></i>
                    Jelajahi Produk Kami
                </div>
                <h2 class="text-2xl sm:text-4xl md:text-5xl font-bold text-gray-200 mb-3 sm:mb-4 leading-tight">
                    Temukan Produk Digital
                    <span class="bg-gradient-to-r from-blue-300 to-purple-300 bg-clip-text text-transparent">Terbaik</span>
                </h2>
                <p class="text-sm sm:text-base md:text-xl text-gray-300 max-w-3xl mx-auto leading-relaxed">
                    Temukan semua yang Anda butuhkan untuk mengembangkan proyek digital yang luar biasa
                </p>
            </div>
        </div>
    </div>

    <div class="px-4 sm:px-6 lg:px-8 mt-8">
        <!-- Section Header -->
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-6 gap-4">
            <div>
                <h3 class="text-xl sm:text-2xl font-bold text-gray-900">Produk Populer</h3>
                <p class="text-sm text-gray-500">Temukan produk-produk populer</p>
            </div>
            <a href="{{ route('products') }}" class="flex items-center gap-1 text-[#0D1164] text-sm font-medium hover:text-blue-700 transition-colors">
                <span>Lihat Semua</span>
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
        </div>

        <!-- Products Popular - Responsive -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach ($popularProducts as $product)
            <div class="product-card flex md:flex-col rounded-[18px] bg-white overflow-hidden hover:shadow-lg transition-shadow duration-300">
                    <a href="{{ route('product.detail', $product->slug) }}" class="thumbnail md:w-full p-2 md:p-0 w-[110px] h-[90px] md:h-[180px] flex shrink-0 overflow-hidden relative">
                        <img src="{{ asset('storage/' . $product->image) }}" class="w-full h-full rounded-[18px] md:rounded-none object-cover" alt="thumbnail">
                        <div class="absolute hidden md:block top-3 left-3">
                            <span class="bg-gradient-to-r from-[#0D1164] to-[#17313E] backdrop-blur-sm text-gray-200 text-xs font-medium px-2 py-1 rounded-full border border-white/20">
                                {{ $product->category->name }}
                            </span>
                        </div>
                        @if ($product->hasDiscount())
                        <div class="absolute flex top-2 right-2 bg-red-500 text-white text-xs md:text-sm text-center items-center font-bold px-2 py-1 rounded-full md:gap-1 gap-0">
                            <span class="block md:hidden text-center items-center">-</span>
                            {{ $product->discountPercentage }}%
                            <span class="md:text-xs hidden md:block text-center items-center">OFF</span>
                        </div>
                        @endif
                        @if($product->is_popular)
                        <div class="absolute bottom-3 left-3">
                            <span class="bg-[#001BB7] text-white text-xs font-medium px-2 py-1 rounded-full">
                                <img src="{{ asset('images/icons/star.svg') }}" class="w-3 h-3 inline-block mr-1">
                                Populer
                            </span>
                        </div>
                        @endif
                    </a>
                    <div class="p-[10px_14px_12px] h-full flex flex-col justify-between gap-[2px] md:gap-[14px]">
                        <div class="flex flex-col gap-1">
                            <div class="block md:hidden">
                                <span class="bg-gradient-to-r from-[#0D1164] to-[#17313E] backdrop-blur-sm text-gray-200 text-xs font-medium px-1 rounded-full border border-white/20">
                                    {{ $product->category->name }}
                                </span>
                            </div>
                            <a href="{{ route('product.detail', $product->slug) }}" class="product-name text-sm md:text-base font-semibold font-poppins line-clamp-2 md:hover:line-clamp-none hover:text-blue-600 transition-colors">
                                {{ $product->name }}</a>
                            <div class="flex flex-row items-center gap-1 md:gap-2">
                                @if ($product->hasDiscount())
                                <p class="bg-[#F5F3F6] font-semibold font-poppins text-[10px] md:text-sm text-red-500 line-through rounded-[4px] p-[4px_6px] w-fit">
                                    {{ 'Rp ' . number_format($product->price, 0, ',', '.') }}
                                </p>
                                <p class="font-bold font-poppins p-[4px_8px] text-xs md:text-lg text-black z-10">{{ 'Rp ' . number_format($product->final_price, 0, ',', '.') }}</p>
                                @else
                                <p class="font-bold font-poppins p-[4px_8px] text-xs md:text-lg text-black z-10">{{ 'Rp ' . number_format($product->price, 0, ',', '.') }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Voucher -->
        @if($voucher->count() > 0)
        <div class="bg-gradient-to-r from-[#0D1164] to-[#17313E] rounded-[24px] p-6 md:p-8 mt-10">
            <div class="flex flex-col items-center text-center mb-8">
                <h3 class="text-2xl sm:text-3xl font-bold text-white mb-2">Voucher Diskon</h3>
                <p class="text-sm text-gray-300">Gunakan voucher spesial untuk mendapatkan harga terbaik</p>
            </div>

            <!-- Voucher Cards Container -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                @foreach ($voucher as $voucher)
                <div class="bg-white rounded-2xl p-4 border border-blue-100 shadow-sm hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <h4 class="font-bold text-base md:text-lg mb-2">{{ $voucher->code }}</h4>
                            <div class="flex gap-2">
                                <span class="text-xs md:text-sm text-blue-600 font-semibold bg-blue-50 px-2 py-1 rounded-full">Diskon</span>
                                <span class="text-xs md:text-sm text-red-600 font-semibold bg-blue-50 px-2 py-1 rounded-full">{{ $voucher->type == 'percentage' ? $voucher->value . '% OFF' : 'Rp ' . number_format($voucher->value, 0, ',', '.') }}</span>
                            </div>
                        </div>
                        <button id="{{ $voucher->code }}" onclick="copyVoucher('{{ $voucher->code }}')" class="bg-blue-600 hover:bg-blue-700 text-white px-2 sm:px-4 py-1.5 sm:py-2 rounded-xl text-xs sm:text-sm font-medium transition-colors">
                            <i data-lucide="copy" class="w-3 h-3 sm:w-4 sm:h-4 inline-block mr-1"></i>
                            Copy
                        </button>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Section Header -->
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-6 gap-4 mt-10">
            <div>
                <h3 class="text-xl sm:text-2xl font-bold text-gray-900">Produk Terbaru</h3>
                <p class="text-sm text-gray-500">Dapatkan produk-produk terbaru</p>
            </div>
            <a href="{{ route('products') }}" class="flex items-center gap-1 text-[#0D1164] text-sm font-medium hover:text-blue-700 transition-colors">
                <span>Lihat Semua</span>
                <i data-lucide="arrow-right" class="md:w-4 md:h-4 w-3 h-3"></i>
            </a>
        </div>

        <!-- Products New - Responsive -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach ($newProducts as $product)
            <div class="product-card flex md:flex-col rounded-[18px] bg-white overflow-hidden hover:shadow-lg transition-shadow duration-300">
                    <a href="{{ route('product.detail', $product->slug) }}" class="thumbnail md:w-full p-2 md:p-0 w-[110px] h-[90px] md:h-[180px] flex shrink-0 overflow-hidden relative">
                        <img src="{{ asset('storage/' . $product->image) }}" class="w-full h-full rounded-[18px] md:rounded-none object-cover" alt="thumbnail">
                        <div class="absolute hidden md:block top-3 left-3">
                            <span class="bg-gradient-to-r from-[#0D1164] to-[#17313E] backdrop-blur-sm text-gray-200 text-xs font-medium px-2 py-1 rounded-full border border-white/20">
                                {{ $product->category->name }}
                            </span>
                        </div>
                        @if ($product->hasDiscount())
                        <div class="absolute flex top-2 right-2 bg-red-500 text-white text-xs md:text-sm text-center items-center font-bold px-2 py-1 rounded-full md:gap-1 gap-0">
                            <span class="block md:hidden text-center items-center">-</span>
                            {{ $product->discountPercentage }}%
                            <span class="md:text-xs hidden md:block text-center items-center">OFF</span>
                        </div>
                        @endif
                        @if($product->is_popular)
                        <div class="absolute bottom-3 left-3">
                            <span class="bg-[#001BB7] text-white text-xs font-medium px-2 py-1 rounded-full">
                                <img src="{{ asset('images/icons/star.svg') }}" class="w-3 h-3 inline-block mr-1">
                                Populer
                            </span>
                        </div>
                        @endif
                    </a>
                    <div class="p-[10px_14px_12px] h-full flex flex-col justify-between gap-[2px] md:gap-[14px]">
                        <div class="flex flex-col gap-1">
                            <div class="block md:hidden">
                                <span class="bg-gradient-to-r from-[#0D1164] to-[#17313E] backdrop-blur-sm text-gray-200 text-xs font-medium px-1 rounded-full border border-white/20">
                                    {{ $product->category->name }}
                                </span>
                            </div>
                            <a href="{{ route('product.detail', $product->slug) }}" class="product-name text-sm md:text-base font-semibold font-poppins line-clamp-2 md:hover:line-clamp-none hover:text-blue-600 transition-colors">
                                {{ $product->name }}</a>
                            <div class="flex flex-row items-center gap-1 md:gap-2">
                                @if ($product->hasDiscount())
                                <p class="bg-[#F5F3F6] font-semibold font-poppins text-[10px] md:text-sm text-red-500 line-through rounded-[4px] p-[4px_6px] w-fit">
                                    {{ 'Rp ' . number_format($product->price, 0, ',', '.') }}
                                </p>
                                <p class="font-bold font-poppins p-[4px_8px] text-xs md:text-lg text-black z-10">{{ 'Rp ' . number_format($product->final_price, 0, ',', '.') }}</p>
                                @else
                                <p class="font-bold font-poppins p-[4px_8px] text-xs md:text-lg text-black z-10">{{ 'Rp ' . number_format($product->price, 0, ',', '.') }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="py-16 sm:py-20 md:py-24 lg:py-28">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <div class="mx-auto max-w-3xl text-center">
            <h2 class="text-sm sm:text-base font-semibold leading-7 text-blue-600">Transaksi Aman & Mudah</h2>
            <p class="mt-2 text-2xl sm:text-3xl md:text-4xl font-bold tracking-tight text-gray-900">
                Beragam Metode Pembayaran Terpercaya
            </p>
            </div>

            <div class="mx-auto mt-12 sm:mt-16 grid max-w-2xl grid-cols-1 gap-6 sm:gap-8 lg:mx-0 lg:max-w-none lg:grid-cols-2">

            <div class="flex flex-col rounded-2xl bg-slate-50 p-6 sm:p-8 ring-1 ring-inset ring-slate-200 transition-transform duration-300 hover:scale-[1.03]">
                <div class="flex items-center gap-3 sm:gap-4">
                <div class="flex h-10 w-10 sm:h-12 sm:w-12 items-center justify-center rounded-lg bg-blue-100">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 sm:h-6 sm:w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15A2.25 2.25 0 0 0 2.25 6.75v10.5A2.25 2.25 0 0 0 4.5 19.5Z" />
                    </svg>
                </div>
                <h3 class="text-lg sm:text-xl font-semibold leading-7 text-gray-900">Transfer Bank</h3>
                </div>
                <p class="mt-3 sm:mt-4 flex-auto text-sm sm:text-base leading-relaxed text-gray-600">
                Lakukan pembayaran dengan mudah melalui transfer antar bank terkemuka di Indonesia.
                </p>
                <div class="mt-5 sm:mt-6">
                <p class="text-xs sm:text-sm font-medium text-gray-500 mb-2 sm:mb-3">Bank Populer:</p>
                <div class="flex flex-wrap items-center gap-x-3 sm:gap-x-4 gap-y-2">
                    @foreach ($banks as $bank)
                    <img src="{{ asset('storage/' . $bank->logo) }}" alt="{{ $bank->bank_name }}" class="h-6 sm:h-7 object-contain">
                    @endforeach
                </div>
                </div>
            </div>

            <div class="flex flex-col rounded-2xl bg-slate-50 p-6 sm:p-8 ring-1 ring-inset ring-slate-200 transition-transform duration-300 hover:scale-[1.03]">
                <div class="flex items-center gap-3 sm:gap-4">
                <div class="flex h-10 w-10 sm:h-12 sm:w-12 items-center justify-center rounded-lg bg-green-100">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 sm:h-6 sm:w-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                    </svg>
                </div>
                <h3 class="text-lg sm:text-xl font-semibold leading-7 text-gray-900">Pembayaran Instan</h3>
                </div>
                <p class="mt-3 sm:mt-4 flex-auto text-sm sm:text-base leading-relaxed text-gray-600">
                Nikmati verifikasi otomatis dan cepat menggunakan e-wallet, kartu kredit, hingga QRIS.
                </p>
                <div class="mt-5 sm:mt-6">
                <p class="text-xs sm:text-sm font-medium text-gray-500 mb-2 sm:mb-3">Didukung oleh:</p>
                <div class="flex flex-wrap items-center gap-x-3 sm:gap-x-4 gap-y-2 sm:gap-y-3">
                    <img src="{{ asset('images/payment/midtrans.png') }}" alt="Midtrans" class="h-6 sm:h-7 object-contain">
                </div>
                </div>
            </div>

            </div>

            <div class="mt-12 sm:mt-16 text-center">
                <a href="{{route('products')}}" class="rounded-md bg-[#0D1164] px-4 sm:px-5 py-2.5 sm:py-3 text-sm sm:text-base font-semibold text-white shadow-sm hover:bg-blue-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 transition-colors">
                    Mulai Belanja Sekarang
                </a>
            </div>

        </div>
    </div>
</div>

@push('scripts')
<script>
    function copyVoucher(code) {
        navigator.clipboard.writeText(code).then(() => {
            // Get the button that was clicked
            const button = document.getElementById(code);
            const originalText = button.innerHTML;

            // Change button text and style
            button.innerHTML = 'Copied!';
            button.classList.remove('bg-blue-600', 'hover:bg-blue-700');
            button.classList.add('bg-[#0D1164]');

            // Reset button after 2 seconds
            setTimeout(() => {
                button.innerHTML = originalText;
                button.classList.remove('bg-[#0D1164]');
                button.classList.add('bg-blue-600', 'hover:bg-blue-700');
            }, 1000);
        }).catch(err => {
            console.error('Failed to copy text: ', err);
        });
    }
</script>
@endpush