<main class="flex flex-col w-full max-w-[1280px] mx-auto px-4 sm:px-8 lg:px-16 gap-6 lg:gap-9 mt-8 lg:mt-16">
    <!-- Flash Messages -->
    @if(session()->has('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-[20px] mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if(session()->has('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-[20px] mb-4">
            {{ session('error') }}
        </div>
    @endif

    @if(session()->has('info'))
        <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded-[20px] mb-4">
            {{ session('info') }}
        </div>
    @endif

        <!-- Checkout Form -->
        <form wire:submit="checkout" class="flex flex-col lg:flex-row gap-6 lg:gap-9 mb-12 lg:mb-20">
            <div class="flex flex-col w-full lg:max-w-[670px] shrink-0 gap-6 lg:gap-9">
                <!-- Product Summary -->
                <div class="flex flex-col rounded-[32px] p-4 sm:p-6 lg:p-8 gap-4 lg:gap-6 bg-white">
                    <h2 class="font-bold text-base sm:text-xl leading-tight">Ringkasan Produk</h2>
                    <hr class="border border-gray-400">
                    <div class="flex gap-4">
                        <img src="{{ asset('storage/' . $product->image) }}"
                            alt="{{ $product->name }}"
                            class="w-20 h-20 sm:w-32 sm:h-24 rounded-[18px] object-cover flex-shrink-0"
                            wire:ignore>
                        <div class="flex flex-col gap-2 flex-1">
                            <h3 class="font-semibold text-sm sm:text-lg leading-tight">{{ $product->name }}</h3>
                            
                            @if($selectedVariant)
                                <div class="flex flex-col gap-1">
                                    <span class="text-xs sm:text-sm text-gray-600">Varian yang dipilih:</span>
                                    <span class="text-sm sm:text-base font-medium text-blue-600">{{ $selectedVariant->variant_name }}</span>
                                </div>
                            @endif
                            
                            <div class="flex md:flex-row flex-col justify-between gap-2">
                                @if($this->hasCurrentDiscount())
                                <div class="items-center gap-4">
                                    <span class="text-sm md:text-lg font-bold text-red-500 line-through">{{ $this->formatPrice($this->getCurrentPrice()) }}</span>
                                    <span class="font-bold text-lg md:text-2xl">{{ $this->formatPrice($this->getCurrentDiscountPrice()) }}</span>
                                </div>
                                @else
                                    <span class="font-bold text-lg text-gray-900">{{ $this->formatPrice($this->getCurrentPrice()) }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Customer Information -->
                <div class="flex flex-col rounded-[32px] p-4 sm:p-6 lg:p-8 gap-4 lg:gap-6 bg-white">
                    <h2 class="font-bold text-base sm:text-xl leading-tight">Informasi Pembeli</h2>
                    <hr class="border border-gray-400">

                    <div class="flex flex-col gap-4">
                        <!-- Full Name -->
                        <div class="flex flex-col gap-2">
                            <label for="fullName" class="font-semibold text-sm text-gray-700">Nama Lengkap *</label>
                            <input type="text" id="fullName" wire:model="fullName"
                                class="w-full px-4 py-3 border font-semibold text-sm sm:text-base border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                placeholder="Masukkan nama lengkap Anda">
                            @error('fullName')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div class="flex flex-col gap-2">
                            <label for="email" class="font-semibold text-sm text-gray-700">Email *</label>
                            <input type="email" id="email" wire:model="email"
                                class="w-full px-4 py-3 border font-semibold text-sm sm:text-base border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                placeholder="contoh@email.com">
                            @error('email')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Phone Number -->
                        <div class="flex flex-col gap-2">
                            <label for="phone" class="font-semibold text-sm text-gray-700">Nomor Telepon *</label>
                            <input type="text" id="phone" wire:model="phone"
                                class="w-full px-4 py-3 border font-semibold text-sm sm:text-base border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                placeholder="08XXXXXXXX">
                            @error('phone')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Payment Method -->
                <div class="flex flex-col rounded-[32px] p-4 sm:p-6 lg:p-8 gap-4 lg:gap-6 bg-white">
                    <h2 class="font-bold text-base sm:text-xl leading-tight">Metode Pembayaran</h2>
                    <hr class="border border-gray-400">

                    <div class="flex flex-col md:flex-row gap-3">
                        <!-- Manual Transfer -->
                        <button type="button" wire:click="$set('paymentMethod', 'manual')"
                            class="flex items-center w-full p-4 border {{ $paymentMethod === 'manual' ? 'border-blue-500 bg-blue-50' : 'border-gray-300' }} rounded-xl hover:bg-gray-50 transition-colors">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z">
                                        </path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-900">Transfer Manual</p>
                                </div>
                            </div>
                        </button>

                        <!-- Midtrans -->
                        @if($paymentMidtrans)
                        <button type="button" wire:click="$set('paymentMethod', 'midtrans')"
                            class="flex items-center w-full p-4 border {{ $paymentMethod === 'midtrans' ? 'border-blue-500 bg-blue-50' : 'border-gray-300' }} rounded-xl hover:bg-gray-50 transition-colors">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z">
                                        </path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-900">Midtrans</p>
                                </div>
                            </div>
                        </button>
                        @endif
                    </div>
                    @error('paymentMethod')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Payment Proof Upload for Midtrans -->
                @if($showPaymentProofUpload)
                    <div class="flex flex-col rounded-[32px] p-4 sm:p-6 lg:p-8 gap-4 lg:gap-6 bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-200">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <h3 class="font-bold text-lg text-blue-900">Panduan Pembayaran</h3>
                        </div>
                        <hr class="border border-blue-300">
                        <div class="flex flex-col gap-4">
                            <div class="bg-white p-4 rounded-xl border border-blue-200">
                                <h4 class="font-semibold text-blue-900 mb-2">Langkah-langkah:</h4>
                                <ol class="list-decimal list-inside space-y-1 text-sm text-gray-700">
                                    <li>Pilih metode pembayaran yang tersedia</li>
                                    <li>Lakukan pembayaran sesuai nominal</li>
                                    <li>Pembayaran akan dikonfirmasi otomatis</li>
                                    <li>Link download akan dikirim ke email</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Transfer Guide (Conditional) -->
                @if($showTransferGuide)
                    <div wire:ignore class="flex flex-col rounded-[32px] p-4 gap-4 lg:gap-6">
                        <div class="flex flex-col gap-4">
                            <div id="Popular-Payment-Tab" class="tab-content flex flex-col w-full gap-5">
                                @foreach($paymentMethods as $paymentMethod)
                                <div class="group flex flex-col w-full rounded-3xl border border-[#F1F1F1] p-4 md:p-6 bg-white">
                                    <label class="flex items-center w-full justify-between h-10 overflow-hidden">
                                        <img src="{{ asset('storage/' . $paymentMethod->logo) }}" class="h-10 flex shrink-0 object-contain" alt="logo">
                                        <input type="radio" name="payment-method" id="" class="appearance-none w-4 h-4 md:w-6 md:h-6 rounded-full mr-[2px] ring-[0.5px] md:ring-[1.5px] ring-border ring-gray-400 checked:ring-blue-700 border-4 border-white bg-gray-500 checked:bg-blue-700 transition-all duration-300">
                                    </label>
                                    <div class="content h-0 group-has-[:checked]:!h-[104px] md:group-has-[:checked]:!h-[114px] transition-all duration-300 overflow-hidden">
                                        <hr class="border my-4 text-gray-500">
                                        <div class="bank-details flex items-center justify-between">
                                            <div class="flex flex-col gap-[3px] md:gap-[6px]">
                                                <p class="font-semibold text-sm md:text-lg md:leading-[22px] text-gray-700">No.Rekening:</p>
                                                <p class="Transfer-To font-bold text-md md:text-xl leading-[25px]">{{ $paymentMethod->account_number }}</p>
                                                <p class="font-semibold text-sm md:text-lg md:leading-[22px] text-gray-700">A.N: {{ $paymentMethod->account_name }}</p>
                                            </div>
                                            <button type="button" id="{{ $paymentMethod->account_number }}" onclick="copyVoucher('{{ $paymentMethod->account_number }}')" class="bg-blue-600 hover:bg-blue-700 text-white px-2 sm:px-4 py-1.5 sm:py-2 rounded-xl text-xs sm:text-sm font-medium transition-colors">
                                                <img src="{{asset('images/icons/Copy.svg')}}" class="w-3 h-3 sm:w-4 sm:h-4 inline-block mr-1">
                                                Copy
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            <div class="bg-white p-4 rounded-xl border border-blue-200">
                                <h4 class="font-semibold text-blue-900 mb-2">Langkah-langkah:</h4>
                                <ol class="list-decimal list-inside space-y-1 text-xs md:text-sm text-gray-700">
                                    <li>Transfer sesuai nominal yang tertera</li>
                                    <li>Simpan bukti transfer</li>
                                    <li>Kirim ke form upload bukti pembayaran</li>
                                    <li>Akan dikonfirmasi admin paling lama 1x24 jam</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                    <div class="flex flex-col rounded-[20px] p-4 sm:p-6 gap-4 bg-white border border-blue-200">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12">
                                </path>
                            </svg>
                            <h3 class="font-semibold text-blue-900">Upload Bukti Pembayaran</h3>
                        </div>

                        <div class="space-y-3">
                            <p class="text-sm text-blue-700">
                                Silakan upload bukti pembayaran Anda (screenshot atau file PDF).
                            </p>
                            <div class="flex flex-col gap-2">
                                <input type="file" wire:model="paymentProof" accept=".jpg,.jpeg,.png,.pdf"
                                    class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 border border-blue-300 rounded-lg">

                                @error('paymentProof')
                                    <span class="text-red-500 text-sm">{{ $message }}</span>
                                @enderror

                                @if($paymentProof)
                                    <div class="flex items-center gap-2 text-sm text-green-600">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        <span>File berhasil dipilih:
                                            {{ $paymentProof->getClientOriginalName() }}</span>
                                    </div>
                                @endif
                            </div>

                            <div class="bg-blue-100 p-3 rounded-lg">
                                <h4 class="font-medium text-blue-900 mb-1">Catatan Penting:</h4>
                                <ul class="text-xs md:text-sm text-blue-700 space-y-1">
                                    <li>• Format file yang diterima: JPG, JPEG, PNG, PDF</li>
                                    <li>• Ukuran maksimal: 2MB</li>
                                    <li>• Pastikan bukti pembayaran jelas dan dapat dibaca</li>
                                    <li>• Sertakan informasi transaksi yang lengkap</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Order Summary Sidebar -->
            <div class="flex flex-col w-full lg:max-w-[400px] gap-6">
                <div class="flex flex-col rounded-[32px] p-4 sm:p-6 lg:p-8 gap-4 lg:gap-6 bg-white sticky top-20">
                    <h3 class="font-bold text-lg leading-tight text-center">Ringkasan Pesanan</h3>
                    <hr class="border border-gray-400">

                    <div class="flex flex-col gap-3">
                        <!-- Voucher Section -->
                        <div class="bg-gray-50 p-2 text-sm rounded-xl border border-gray-200">
                            @if(!$voucherApplied)
                                <div class="flex gap-2">
                                    <input type="text" wire:model="voucherCode" placeholder="Masukan kode voucher"
                                        class="flex-1 px-2 py-1 sm:px-3 sm:py-2 min-w-[40px] border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    <button type="button" wire:click="applyVoucher"
                                        class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors font-medium">
                                        Terapkan
                                    </button>
                                </div>
                            @else
                                <div
                                    class="flex items-center justify-between bg-green-50 border border-green-200 rounded-lg p-2">
                                    <div class="flex items-center gap-2">
                                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        <span class="text-green-800 font-medium">{{ $appliedVoucher->code }}</span>
                                    </div>
                                    <button type="button" wire:click="removeVoucher"
                                        class="text-red-600 hover:text-red-700 text-sm font-medium">
                                        Hapus
                                    </button>
                                </div>
                            @endif

                            @if($voucherMessage)
                                <p
                                    class="mt-2 text-sm {{ $voucherApplied ? 'text-green-600' : 'text-red-600' }}">
                                    {{ $voucherMessage }}
                                </p>
                            @endif
                        </div>

                        @if(!$product->hasDiscount())
                            <div class="flex justify-between items-center text-sm md:text-base">
                                <span class="text-gray-700">Harga Normal:</span>
                                <span class="font-semibold">{{ $this->formatPrice($product->price) }}</span>
                            </div>
                        @else
                            <div class="flex justify-between items-center text-sm md:text-base">
                                <span class="text-gray-700">Harga Normal:</span>
                                <span
                                    class="font-semibold line-through text-red-600">{{ $this->formatPrice($this->getCurrentPrice()) }}</span>
                            </div>
                            <div class="flex justify-between items-center text-sm md:text-base">
                                <span class="text-gray-700">Harga Diskon:</span>
                                <span
                                    class="font-semibold">{{ $this->formatPrice($this->getCurrentDiscountPrice()) }}</span>
                            </div>
                        @endif
                        
                        <div class="space-y-2">
                            @if($showServiceFee)
                                <div class="flex justify-between items-center text-sm md:text-base">
                                    <span class="text-gray-600">Service Fee:</span>
                                    <span
                                        class="font-semibold text-green-600">+{{ $this->formatPrice($serviceFee) }}</span>
                                </div>
                            @endif
                        </div>

                        <!-- Price Calculation -->
                        <div class="space-y-2">
                            @if($discount > 0)
                                <div class="flex justify-between items-center text-sm md:text-base">
                                    <span class="text-gray-600">Diskon Voucher:</span>
                                    <span
                                        class="font-semibold text-red-600">-{{ $this->formatPrice($discount) }}</span>
                                </div>
                            @endif
                        </div>

                        <hr class="border border-gray-300">

                        <div class="flex justify-between items-center">
                            <span class="font-bold text-lg">Total:</span>
                            <span
                                class="font-bold text-lg text-blue-600">{{ $this->formatPrice($this->total) }}</span>
                        </div>
                    </div>


                    <!-- Terms and Conditions -->
                    <div class="flex flex-col rounded-[32px] gap-4 lg:gap-6 bg-white">
                        <div class="flex items-start gap-3">
                            <input type="checkbox" id="agreeToTerms" wire:model="agreeToTerms"
                                class="w-4 h-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded mt-1">
                            <label for="agreeToTerms" class="text-sm text-gray-700 cursor-pointer">
                                Saya setuju dengan <a href="{{ route('terms') }}" class="text-blue-600 hover:underline" target="_blank">syarat dan
                                    ketentuan</a> yang berlaku
                            </label>
                        </div>
                        @error('agreeToTerms')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Checkout Button -->
                    <button type="submit"
                        class="w-full bg-gradient-to-r from-[#0D1164] to-[#17313E] text-white font-semibold text-sm sm:text-base py-4 px-6 rounded-full hover:scale-105 transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:scale-100"
                        wire:target="checkout">
                        <span wire:loading.remove wire:target="checkout">Lanjutkan Pembayaran</span>
                        <span wire:loading wire:target="checkout">Memproses...</span>
                    </button>

                </div>
            </div>
        </form>
</main>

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
<script src="{{ asset('js/accordion.js') }}"></script>

<!-- mode production -->
<!-- <script type="text/javascript" src="https://app.midtrans.com/snap/snap.js"
    data-client-key="{{ config('midtrans.clientKey') }}"></script> -->

<!-- mode sandbox -->
<script type="text/javascript" src="https://app.sandbox.midtrans.com/snap/snap.js"
    data-client-key="{{ config('midtrans.clientKey') }}"></script>

<script>
    // Listen for Livewire event to initiate Midtrans payment
    document.addEventListener('livewire:init', function () {
        Livewire.on('initiateMidtransPayment', function (data) {
            const snapToken = data.snapToken;
            
            if (snapToken && window.snap) {
                window.snap.pay(snapToken, {
                    onPending: function (result) {
                        window.location.reload();
                    },
                    onError: function (result) {
                        console.log('Payment error:', result);
                        alert('Terjadi kesalahan dalam pembayaran. Silakan coba lagi.');
                    },
                    onClose: function () {
                        console.log('Payment popup closed');
                        alert('Pembayaran dibatalkan.');
                    }
                });
            } else {
                console.error('Snap token not found or Midtrans Snap not loaded');
                alert('Gagal memuat sistem pembayaran. Silakan refresh halaman.');
            }
        });
    });
</script>
