<main wire:poll.5s class="flex flex-col w-full max-w-[1280px] mx-auto px-4 sm:px-8 lg:px-16 gap-6  mt-8 lg:mt-16">
    <!-- Breadcrumb -->
    <div class="flex flex-col gap-4 lg:gap-6">
        <h1 class="font-Grifter font-bold text-2xl lg:text-[32px] leading-tight lg:leading-[33px]">Informasi Pesanan</h1>
    </div>

    <!-- Success Message -->
    <div class="bg-green-100 border border-green-400 text-green-700 px-6 py-4 rounded-[20px] mb-6">
        <div class="flex items-center gap-3">
            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <div>
                <h3 class="font-semibold text-lg">Pesanan Berhasil Dibuat!</h3>
                <p class="text-sm">Pesanan sedang dalam proses tunggu persetujuan dari admin.</p>
            </div>
        </div>
    </div>

    <div class="flex flex-col lg:flex-row gap-6 lg:gap-9 mb-12 lg:mb-20">
        <!-- Payment Instructions -->
        <div class="flex flex-col w-full lg:max-w-[670px] shrink-0 gap-6 lg:gap-9">
            <!-- Order Details -->
            <div class="flex flex-col rounded-[32px] p-4 sm:p-6 lg:p-8 gap-4 lg:gap-6 bg-white">
                <h2 class="font-bold text-lg sm:text-xl leading-tight">Detail Pesanan</h2>
                <hr class="border border-gray-400">
                
                <div class="flex flex-col gap-4">
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">Nomor Pesanan:</span>
                        <span class="font-semibold text-blue-600">{{ $order->order_number }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">Produk:</span>
                        <span class="font-semibold">{{ $order->product_name }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">Nama Pembeli:</span>
                        <span class="font-semibold">{{ $order->customer_name }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">Email:</span>
                        <span class="font-semibold">{{ $order->customer_email }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">Telepon:</span>
                        <span class="font-semibold">{{ $order->customer_phone }}</span>
                    </div>
                    <hr class="border border-gray-300">
                    <div class="flex justify-between items-center">
                        <span class="font-bold text-lg">Total Pembayaran:</span>
                        <span class="font-bold text-lg text-blue-600">{{ $this->formatPrice($order->total_amount) }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Summary Sidebar -->
        <div class="flex flex-col w-full lg:max-w-[400px] gap-6">
            <div class="flex flex-col rounded-[32px] p-4 sm:p-6 lg:p-8 gap-4 lg:gap-6 bg-white sticky top-8">
                <h3 class="font-bold text-lg leading-tight">Status Pesanan</h3>
                <hr class="border border-gray-400">
                
                <div class="flex flex-col gap-4">
                    <div class="flex items-center gap-3 p-3 bg-yellow-50 border border-yellow-200 rounded-xl">
                        <div class="w-3 h-3 bg-yellow-500 rounded-full animate-pulse"></div>
                        <div>
                            <p class="font-semibold text-yellow-800">Menunggu Persetujuan</p>
                            <p class="text-xs text-yellow-600">Admin akan segera memproses pesanan Anda.</p>
                        </div>
                    </div>
                </div>
                <div class="flex flex-col gap-4">
                    <a href="https://wa.me/{{ $settings->store_phone }}?text=Halo%20Admin,%20saya%20sudah%20transfer%20untuk:%0ANomor%20Pesanan:%20{{ $order->order_number }}%0ANama:%20{{ $order->customer_name }}%0AProduk:%20{{ $order->product_name }}%0AJumlah:%20{{ $this->formatPrice($order->total_amount) }}" 
                       target="_blank"
                       class="w-full bg-green-500 hover:bg-green-600 text-white font-semibold py-4 px-6 rounded-full transition-all duration-200 flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488"/>
                        </svg>
                        Hubungi WhatsApp Admin
                    </a>
                </div>
                <div class="flex flex-col gap-4">
                    <a href="{{ route('products') }}" 
                    class="w-full bg-gray-100 hover:bg-gray-200 text-gray-800 font-semibold py-4 px-6 rounded-full transition-all duration-200 flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M19 12H5M5 12L12 19M5 12L12 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        Kembali Belanja
                    </a>
                </div>
            </div>
        </div>
    </div>
</main>