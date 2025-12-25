<main class="flex flex-col w-full max-w-[1280px] mx-auto px-4 sm:px-8 lg:px-16 gap-6 lg:gap-9 mt-8 lg:mt-16">
    <div class="flex flex-col gap-4 lg:gap-6">
        <div class="flex items-center gap-2 text-sm lg:text-base">
            <a href="{{ route('home') }}" class="font-semibold leading-[22px] text-gray-800 transition-colors">Beranda</a>
            <svg class="w-4 h-4 text-gray-800" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M9 18l6-6-6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
            <a href="{{ route('products') }}" class="font-semibold leading-[22px] text-gray-800 transition-colors">Produk</a>
            <svg class="w-4 h-4 text-gray-800" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M9 18l6-6-6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
            <p class="font-semibold line-clamp-1">{{ $product->name }}</p>
        </div>
        <h1 class="font-Grifter font-bold text-2xl lg:text-[32px] leading-tight lg:leading-[33px]">Detail Produk</h1>
    </div>
    <div class="flex flex-col lg:flex-row gap-6 lg:gap-9 mb-12 lg:mb-20">
        <div id="Details-Content" class="flex flex-col w-full lg:max-w-[670px] shrink-0 gap-6 lg:gap-9">
            <div class="flex flex-col rounded-[32px] bg-white overflow-hidden">
                <div class="flex w-full h-[200px] sm:h-[350px] overflow-hidden">
                    @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                    @else
                    <div class="w-full h-full flex items-center justify-center bg-gradient-to-r from-blue-600 to-purple-600">
                        <div class="text-white text-center">
                            <svg class="w-16 h-16 sm:w-20 sm:h-20 mx-auto mb-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd" />
                            </svg>
                            <p class="text-sm sm:text-base font-semibold">{{ $product->name }}</p>
                        </div>
                    </div>
                    @endif
                </div>
                <div class="flex flex-col p-4 sm:p-6 lg:p-8 gap-4 lg:gap-6">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 sm:w-[62px] sm:h-[62px] flex shrink-0 rounded-xl overflow-hidden bg-gradient-to-r from-blue-600 to-purple-600 items-center justify-center">
                            <svg class="w-6 h-6 sm:w-8 sm:h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M6 2a2 2 0 00-2 2v12a2 2 0 002 2h8a2 2 0 002-2V4a2 2 0 00-2-2H6zm1 2a1 1 0 000 2h6a1 1 0 100-2H7zM6 7a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="font-bold text-base sm:text-xl leading-tight">{{ $product->name }}</h2>
                            <div class="flex items-center gap-[2px] mt-[2px]">
                                <svg class="w-3 h-3 sm:w-6 sm:h-6 flex shrink-0" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" fill="#FFD700" />
                                </svg>
                                <p class="font-bold text-sm sm:text-base leading-[22px]">4.9</p>
                                <p class="font-semibold text-xs sm:text-base leading-[20px] text-gray-800">({{ $orderCount }} Terjual)</p>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col rounded-3xl border border-gray-400 p-3 sm:p-4 gap-3 sm:gap-4">
                        <div class="flex flex-row sm:items-center justify-between gap-2">
                            <div class="flex flex-col">
                                @if($this->hasCurrentDiscount())
                                <p class="font-semibold text-sm line-through text-red-600">{{ $this->formatPrice($this->getCurrentPrice()) }}</p>
                                <p class="font-extrabold text-xl sm:text-2xl leading-tight text-gray-800">{{ $this->formatPrice($this->getCurrentFinalPrice()) }}</p>
                                @else
                                <p class="font-extrabold text-xl sm:text-2xl leading-tight">{{ $this->formatPrice($this->getCurrentPrice()) }}</p>
                                @endif
                            </div>
                            @if($this->hasCurrentDiscount())
                            <div class="flex items-center rounded-lg p-2 gap-1 bg-red-600/10 w-fit">
                                <p class="font-bold text-sm sm:text-base leading-5 text-red-600">Hemat {{ $this->getCurrentDiscountPercentage() }}%</p>
                            </div>
                            @endif
                        </div>
                        <hr class="border border-gray-400">
                        <div class="flex items-center gap-2">
                            <svg class="w-[16px] flex shrink-0" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="12" cy="12" r="10" fill="#10b981" />
                                <path d="M9 12l2 2 4-4" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            <p class="font-medium text-xs sm:text-base leading-[22px] text-gray-800">Produk digital berkualitas tinggi</p>
                        </div>
                    </div>
                    <div class="flex flex-col gap-3">
                        <h2 class="font-bold text-sm sm:text-xl leading-tight">Tentang {{ $product->name }}</h2>
                        <p class="font-semibold text-xs sm:text-base leading-relaxed text-gray-800">{{ $product->description }}</p>
                    </div>
                    
                    <div class="flex flex-col gap-3">
                        <h2 class="font-bold text-sm sm:text-xl leading-tight">Benefit</h2>
                        <div class="flex flex-col gap-1 sm:gap-2">
                            @foreach($product->benefits as $benefit)
                            <div class="flex items-start gap-2">
                                <svg class="w-4 h-4 sm:w-6 sm:h-6 flex shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="12" cy="12" r="10" fill="#3b82f6" />
                                    <path d="M9 12l2 2 4-4" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <p class="font-semibold text-xs sm:text-base leading-relaxed text-gray-800">{{ $benefit->benefit }}</p>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="flex flex-col rounded-[32px] p-4 sm:p-6 lg:p-8 gap-4 lg:gap-6 bg-white">
                <div class="flex items-center rounded-full">
                    <label class="tab-link flex justify-center items-center w-full rounded-full border border-transparent text-gray-800 transition-all duration-300">
                        <span class="font-bold text-sm sm:text-lg leading-tight">Cara Pemesanan</span>
                    </label>
                </div>
                <hr class="border border-gray-400">
                <div class="flex">
                    <div class="flex flex-col gap-4 sm:gap-5">
                        <ol class="font-semibold text-xs sm:text-base leading-relaxed text-gray-800 list-decimal pl-4 sm:pl-5 space-y-2">
                            <li>Pilih software yang Anda inginkan dari katalog kami</li>
                            <li>Lakukan pembayaran melalui metode yang tersedia</li>
                            <li>Dapatkan software langsung setelah pembayaran dikonfirmasi</li>
                            <li>Download software dan nikmati fitur premium yang tersedia</li>
                            <li>Hubungi support jika ada kendala dalam proses download</li>
                        </ol>
                        <div class="flex items-start rounded-xl p-3 sm:p-4 gap-3 bg-green-50">
                            <p class="font-semibold text-xs sm:text-base leading-relaxed text-green-700">Garansi uang kembali 100% jika produk tidak sesuai dengan deskripsi atau mengalami masalah teknis.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div id="Price-Details" class="sticky top-20 flex flex-col w-full h-fit rounded-[32px] p-6 lg:p-8 gap-6 bg-white overflow-hidden">
            <!-- Header with Icon -->
            <div class="flex items-center gap-3">
                <div class="relative">
                    <div class="w-12 h-12 bg-orange-400 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                        </svg>
                    </div>
                    <div class="absolute -top-1 -right-1 w-6 h-6 bg-blue-600 rounded-full flex items-center justify-center">
                        <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                        </svg>
                    </div>
                </div>
                <h2 class="font-bold text-sm sm:text-xl text-gray-800">{{ $product->name }}</h2>
            </div>

            <!-- Price -->
            <div class="flex flex-col gap-2">
                <div class="text-3xl font-bold text-gray-900 flex flex-col">
                    @if($this->hasCurrentDiscount())
                    <p class="font-semibold text-sm line-through text-red-600">{{ $this->formatPrice($this->getCurrentPrice()) }}</p>
                    <p class="font-extrabold text-xl sm:text-2xl leading-tight text-gray-800">{{ $this->formatPrice($this->getCurrentFinalPrice()) }}</p>
                    @else
                    {{ $this->formatPrice($this->getCurrentPrice()) }}
                    @endif
                </div>
            </div>

            <!-- Variant Selection -->
            @if($product->product_variants->isNotEmpty() && count($variantTypes) > 0)
            <div class="flex flex-col p-3 sm:p-4 gap-3 sm:gap-4">
                <div class="flex flex-col gap-4">
                    @php
                    $variantType1 = null;
                    $variantType2 = null;

                    // Get variant types from the first variant
                    if($product->product_variants->isNotEmpty()) {
                    $firstVariant = $product->product_variants->first();
                    $variantType1 = $firstVariant->variant_type1;
                    $variantType2 = $firstVariant->variant_type2;
                    }
                    @endphp

                    <!-- First Variant Type -->
                    @if($variantType1)
                    <div class="flex flex-col gap-3">
                        <label class="font-semibold text-sm text-gray-700">Pilih {{ $variantType1 }}:</label>
                        <div class="grid grid-cols-2 gap-2">
                            @foreach($this->getAllOptionsForType($variantType1) as $option)
                            @php
                            $isSelected = $selectedVariantOption1 === $option;
                            $isDisabled = $this->isOptionDisabled($variantType1, $option);
                            @endphp
                            <button
                                wire:click="selectVariantOption1('{{ $option }}')"
                                @if($isDisabled) disabled @endif
                                class="px-3 py-2 rounded-xl font-medium text-sm transition-all duration-200 border-2
                                                    @if($isSelected)
                                                        bg-gradient-to-r from-[#0D1164] to-[#17313E] text-white border-[#0D1164] shadow-lg cursor-pointer
                                                    @elseif($isDisabled)
                                                        bg-gray-100 text-gray-400 border-gray-200 cursor-not-allowed opacity-50
                                                    @else
                                                        bg-white text-gray-700 border-gray-300 hover:border-[#0D1164] hover:bg-gray-50 cursor-pointer
                                                    @endif
                                                ">
                                {{ $option }}
                            </button>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <!-- Second Variant Type - Show if variant_type2 exists -->
                    @if($variantType2 && count($this->getAllOptionsForType($variantType2)) > 0)
                    <div class="flex flex-col gap-3">
                        <label class="font-semibold text-sm text-gray-700">Pilih {{ $variantType2 }}:</label>
                        <div class="grid grid-cols-2 gap-2">
                            @foreach($this->getAllOptionsForType($variantType2) as $option)
                            @php
                                $isSelected = $selectedVariantOption2 === $option;
                                $isDisabled = $this->isOption2Disabled($variantType2, $option);
                            @endphp
                            <button
                                wire:click="selectVariantOption2('{{ $option }}')"
                                @if($isDisabled) disabled @endif
                                class="px-3 py-2 rounded-xl font-medium text-sm transition-all duration-200 border-2
                                    @if($isSelected)
                                        bg-gradient-to-r from-[#0D1164] to-[#17313E] text-white border-[#0D1164] shadow-lg cursor-pointer
                                    @elseif($isDisabled)
                                        bg-gray-100 text-gray-400 border-gray-200 cursor-not-allowed opacity-50
                                    @else
                                        bg-white text-gray-700 border-gray-300 hover:border-[#0D1164] hover:bg-gray-50 cursor-pointer
                                    @endif
                                ">
                                {{ $option }}
                            </button>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>
            </div>
            @endif

            <!-- Action Buttons -->
            <div class="flex flex-col gap-3 mt-4 text-center">
                @php $canBuy = $this->isVariantSelectionComplete(); @endphp
                <button 
                    wire:click="buyNow"
                    @if(!$canBuy) disabled @endif
                    class="w-full font-semibold text-sm sm:text-base py-4 px-6 rounded-full transition-all duration-200
                        @if($canBuy)
                            bg-gradient-to-r from-[#0D1164] to-[#17313E] text-white hover:scale-105 cursor-pointer
                        @else
                            bg-gradient-to-r from-[#0D1164] to-[#17313E] text-white cursor-not-allowed opacity-70
                        @endif
                    ">
                    Lanjut Pesanan
                </button>
                <a href="https://wa.me/{{ $settings->store_phone }}?text=Halo Admin, saya ingin konsultasi mengenai produk *{{ urlencode($product->name) }}*." target="_blank" class="w-full bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold text-sm sm:text-base py-4 px-6 rounded-full hover:scale-105 transition-all duration-200">
                    Konsultasi
                </a>
            </div>
        </div>
    </div>
</main>
