<main class="flex flex-col w-full max-w-[1280px] mx-auto px-4 sm:px-8 lg:px-16 gap-6 lg:gap-9 mt-8 lg:mt-16">
    <!-- Success Content -->
    <div class="flex flex-col lg:flex-row gap-6 lg:gap-9 mb-12 lg:mb-20">
        <!-- Main Content -->
        <div class="flex flex-col w-full lg:max-w-[670px] shrink-0 gap-6 lg:gap-9">
            <!-- Success Message -->
            <div class="flex flex-col rounded-[32px] p-6 lg:p-8 gap-6 bg-gradient-to-r from-green-50 to-emerald-50 border border-green-200">
                <div class="flex items-center gap-4 text-center sm:text-start">
                    <div>
                        <h2 class="font-bold text-lg lg:text-2xl text-green-800 mb-2">Pembayaran Berhasil!</h2>
                        <p class="text-sm lg:text-base text-green-700">Terima kasih atas pembelian Anda. Pesanan telah dikonfirmasi dan siap untuk diunduh.</p>
                    </div>
                </div>
            </div>

            <!-- Order Details -->
            <div class="flex flex-col rounded-[32px] p-6 lg:p-8 gap-6 bg-white">
                <h3 class="font-bold text-lg lg:text-xl">Detail Pesanan</h3>
                <hr class="border border-gray-300">
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-600 mb-1">Nomor Pesanan</p>
                        <p class="font-semibold text-gray-900">{{ $order->order_number }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600 mb-1">Tanggal Pembelian</p>
                        <p class="font-semibold text-gray-900">{{ $order->created_at->format('d M Y, H:i') }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600 mb-1">Status Pembayaran</p>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                            <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            Lunas
                        </span>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600 mb-1">Metode Pembayaran</p>
                        <p class="font-semibold text-gray-900">Midtrans Gateway</p>
                    </div>
                </div>
            </div>

            <!-- Product Information -->
            <div class="flex flex-col rounded-[32px] p-6 lg:p-8 gap-6 bg-white">
                <h3 class="font-bold text-lg lg:text-xl">Produk yang Dibeli</h3>
                <hr class="border border-gray-300">
                
                <div class="flex gap-4">
                    <img src="{{ asset('storage/' . $order->product->image) }}"
                        alt="{{ $order->product_name }}"
                        class="w-20 h-20 sm:w-32 sm:h-24 rounded-[18px] object-cover flex-shrink-0">
                    <div class="flex flex-col gap-2 flex-1">
                        <h4 class="font-semibold text-sm sm:text-lg leading-tight">{{ $order->product_name }}</h4>
                        @if($order->productVariant)
                            <div class="flex flex-col gap-1">
                                <span class="text-xs sm:text-sm text-gray-600">Varian yang dipilih:</span>
                                <span class="text-sm sm:text-base font-medium text-blue-600">{{ $order->productVariant->variant_name ?? '-' }}</span>
                            </div>
                        @endif
                        <div class="flex flex-col sm:flex-row gap-1 sm:gap-2">
                            @if($order->product_discount > 0)
                                <span class="text-sm md:text-lg font-bold text-red-500 line-through">{{ $this->formatPrice($order->product_price) }}</span>
                                <span class="font-bold text-lg md:text-2xl">{{ $this->formatPrice($order->product_discount) }}</span>
                            @else
                                <span class="font-bold text-lg text-gray-900">{{ $this->formatPrice($order->product_price) }}</span>
                            @endif
                        </div>
                        <div class="flex flex-col sm:flex-row gap-1 sm:gap-2">
                            @if($order->service_fee_midtrans > 0)
                                <div class="flex items-center gap-2 mt-2">
                                    <span class="text-sm text-gray-600">Service Fee:</span>
                                    <span class="text-sm text-green-600 font-medium">+{{ $this->formatPrice($order->service_fee_midtrans) }}</span>
                                </div>
                            @endif
                            @if($order->voucher_code)
                                <div class="flex items-center gap-2 mt-2">
                                    <span class="text-sm text-gray-600">Voucher:</span>
                                    <span class="text-sm text-red-600 font-medium">-{{ $this->formatPrice($order->voucher_discount) }}</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                
                <div class="border-t border-gray-200 pt-4">
                    <div class="flex justify-between items-center">
                        <span class="text-sm sm:text-base">Total Pembayaran</span>
                        <span class="font-bold text-lg md:text-xl text-green-600">{{ $this->formatPrice($order->total_amount) }}</span>
                    </div>
                </div>
            </div>

            <!-- Download Section -->
            <div class="flex flex-col rounded-[32px] p-6 lg:p-8 gap-6 bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-200">
                <div class="flex flex-col sm:flex-row items-center gap-3 sm:text-start text-center">
                    <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-indigo-500 rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-lg text-blue-800">Unduh Produk Anda</h3>
                        <p class="text-blue-700 text-sm">Klik tombol di bawah untuk mengunduh produk yang telah Anda beli</p>
                    </div>
                </div>
                
                @if($order->product && $order->productVariant->download_url)
                    <button wire:click="downloadProduct" 
                        class="w-full bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 text-white font-semibold py-4 px-6 rounded-full transition-all duration-300 transform hover:scale-105 flex items-center justify-center gap-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        Unduh Sekarang
                    </button>
                @else
                    <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded-lg">
                        <p class="text-sm">Link download akan dikirim ke email Anda dalam beberapa menit.</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Sidebar -->
        <div class="flex flex-col w-full lg:max-w-[400px] gap-6">
            <!-- Customer Information -->
            <div class="flex flex-col rounded-[32px] p-6 gap-6 bg-white">
                <h3 class="font-bold text-lg">Informasi Pembeli</h3>
                <hr class="border border-gray-300">
                
                <div class="space-y-4">
                    <div>
                        <p class="text-sm text-gray-600 mb-1">Nama Lengkap</p>
                        <p class="font-semibold text-gray-900">{{ $order->customer_name }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600 mb-1">Email</p>
                        <p class="font-semibold text-gray-900">{{ $order->customer_email }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600 mb-1">No. Telepon</p>
                        <p class="font-semibold text-gray-900">{{ $order->customer_phone }}</p>
                    </div>
                </div>
            </div>

            <!-- Support Information -->
            <div class="flex flex-col rounded-[32px] p-6 gap-6 bg-gradient-to-r from-gray-50 to-slate-50 border border-gray-200">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-gradient-to-r from-gray-500 to-slate-500 rounded-full flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192L5.636 18.364M12 2.25a9.75 9.75 0 11-9.75 9.75 9.75 9.75 0 019.75-9.75z"></path>
                        </svg>
                    </div>
                    <h3 class="font-bold text-lg text-gray-800">Butuh Bantuan?</h3>
                </div>
                
                <div class="space-y-3">
                    <p class="text-sm text-gray-700">Jika Anda mengalami kesulitan dalam mengunduh atau menggunakan produk, jangan ragu untuk menghubungi kami.</p>
                    
                    <a href="https://wa.me/6281234567890?text=Halo,%20saya%20membutuhkan%20bantuan%20untuk%20pesanan%20{{ $order->order_number }}" 
                       target="_blank"
                       class="w-full bg-green-500 hover:bg-green-600 text-white font-semibold py-3 px-4 rounded-full transition-all duration-200 flex items-center justify-center gap-2 text-sm">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.687"/>
                        </svg>
                        Hubungi Support
                    </a>
                </div>
            </div>

            <!-- Next Steps -->
            <div class="flex flex-col rounded-[32px] p-6 gap-6 bg-white">
                <h3 class="font-bold text-lg">Langkah Selanjutnya</h3>
                <hr class="border border-gray-300">
                
                <div class="space-y-4">
                    <div class="flex items-start gap-3">
                        <div class="w-6 h-6 bg-blue-500 text-white rounded-full flex items-center justify-center text-xs font-bold mt-0.5">1</div>
                        <p class="text-sm text-gray-700">Unduh produk menggunakan tombol di atas</p>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="w-6 h-6 bg-blue-500 text-white rounded-full flex items-center justify-center text-xs font-bold mt-0.5">2</div>
                        <p class="text-sm text-gray-700">Ekstrak file jika diperlukan</p>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="w-6 h-6 bg-blue-500 text-white rounded-full flex items-center justify-center text-xs font-bold mt-0.5">3</div>
                        <p class="text-sm text-gray-700">Ikuti dokumentasi yang disertakan</p>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="w-6 h-6 bg-blue-500 text-white rounded-full flex items-center justify-center text-xs font-bold mt-0.5">4</div>
                        <p class="text-sm text-gray-700">Hubungi support jika ada kendala</p>
                    </div>
                </div>
            </div>

            <!-- Back to Home -->
            <a href="{{ route('home') }}" 
               class="w-full bg-gradient-to-r from-[#0D1164] to-[#17313E] text-white font-semibold py-3 px-6 rounded-full transition-all duration-200 flex items-center justify-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                </svg>
                Kembali ke Beranda
            </a>
        </div>
    </div>
</main>