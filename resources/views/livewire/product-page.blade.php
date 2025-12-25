<div class="min-h-screen mt-12">
    <div class="mb-8 px-4 sm:px-6 lg:px-8 mt-8">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div class="text-center md:text-start">
                <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 mb-2">Semua Produk Digital</h1>
                <p class="text-gray-600">Temukan source code dan template terbaik untuk proyek Anda</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8 px-4 sm:px-6 lg:px-8 mt-8 ">
        <div class="lg:hidden px-4 py-4 rounded-2xl bg-gradient-to-r from-[#0D1164] to-[#17313E]">
            <div class="relative">
                <input type="text" placeholder="Cari produk..."
                    wire:model.live.debounce.300ms="search"
                    class="w-full px-4 py-3 pl-10 bg-white border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500">
                <img src="{{ asset('images/icons/search_alt.svg') }}" alt="Search" class="w-5 h-5 absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"/>
            </div>
            <div class="mt-4">
                <h3 class="text-sm font-semibold text-gray-400 mb-2">Urutkan berdasarkan:</h3>
                <select wire:model.live="sortBy" class="w-full px-4 py-3 bg-white border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="newest">Terbaru</option>
                    <option value="highest_price">Harga Tertinggi</option>
                    <option value="lowest_price">Harga Terendah</option>
                    <option value="discount">Diskon Terbesar</option>
                    <option value="popular">Populer</option>
                </select>
            </div>
        </div>

        <!-- Filter Button for Mobile -->
        <div class="lg:hidden fixed bottom-20 left-1/2 transform -translate-x-1/2 z-30">
            <button onclick="openFilterModal()" 
                class="bg-gradient-to-r from-[#0D1164] to-[#17313E] text-white px-6 py-3 rounded-full shadow-lg flex items-center gap-2">
                <img src="{{ asset('images/icons/filter_alt_fill.svg') }}" alt="Filter" class="w-5 h-5"/>
                <span class="text-sm font-medium">Filters</span>
            </button>
        </div>

        <!-- Desktop Filter Sidebar -->
        <div class="lg:col-span-1 hidden lg:block">
            <div class="px-2 py-2 bg-white rounded-3xl sticky top-24">
                <div class=" p-6 h-[80vh] overflow-y-auto">
                    <!-- Search Filter -->
                    <div class="mb-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Pencarian</h3>
                        <div class="relative">
                            <input type="text" placeholder="Cari produk..."
                                wire:model.live.debounce.300ms="search"
                                class="w-full px-4 py-3 pl-10 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <img src="{{ asset('images/icons/search_alt.svg') }}" alt="Search" class="w-5 h-5 absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"/>
                        </div>
                    </div>
    
                    <!-- Category Filter -->
                    <div class="mb-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Kategori</h3>
                        <div class="space-y-3">
                            <button wire:click="selectCategory(null)"
                                class="flex items-center w-full cursor-pointer group {{ $selectedCategory === null ? 'bg-gradient-to-r from-[#0D1164] to-[#17313E] text-white' : 'hover:bg-gray-100' }} transition-colors rounded-lg py-2 px-2">
                                <span class="ml-3">Semua Kategori</span>
                            </button>
    
                            @foreach($categories as $category)
                            <button wire:click="selectCategory({{ $category->id }})"
                                class="flex items-center w-full cursor-pointer group {{ $selectedCategory == $category->id ? 'bg-gradient-to-r from-[#0D1164] to-[#17313E] text-white' : 'hover:bg-gray-100' }} transition-colors rounded-lg py-2 px-2">
                                <span class="ml-3">{{ $category->name }}</span>
                            </button>
                            @endforeach
                        </div>
                    </div>
                    <!-- Sort Filter -->
                    <div class="mb-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Urutkan</h3>
                        <select wire:model.live="sortBy" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="newest">Terbaru</option>
                            <option value="popular">Terpopuler</option>
                            <option value="highest_price">Harga Tertinggi</option>
                            <option value="lowest_price">Harga Terendah</option>
                            <option value="discount">Diskon Terbesar</option>
                        </select>
                    </div>
    
                    <!-- Clear Filters -->
                    <button wire:click="resetFilters"
                        class="w-full bg-gradient-to-r from-[#E4004B] to-[#E43636] hover:bg-gradient-to-r hover:from-[#E43636] hover:to-[#E4004B] text-gray-300 font-medium py-3 px-4 rounded-xl transition-colors">
                        Reset Filter
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Filter Modal -->
        <div id="filterModal" class="lg:hidden fixed inset-0 z-40 px-4 flex items-center justify-center hidden">
            <!-- Backdrop -->
            <div class="fixed inset-0 bg-black opacity-50 transition-opacity duration-300" onclick="closeFilterModal()"></div>
            <!-- Modal Content -->
            <div class="inset-x-0 bg-white rounded-3xl max-h-[60vh] overflow-y-auto transform transition-transform duration-300 translate-y-full" id="filterModalContent">
                <div class="p-6">
                    <div class="flex justify-between items-center">
                        <div></div>
                        <button onclick="closeFilterModal()" class="text-gray-400 hover:text-gray-600">
                            <img src="{{ asset('images/icons/close_ring_duotone.svg') }}" alt="Close" class="w-8 h-8">
                        </button>
                    </div>

                    <!-- Categories Filter -->
                    <div class="mb-6 max-h-[60vh] overflow-y-auto">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Kategori</h3>
                        <div class="space-y-2">
                            <button wire:click="selectCategory(null)" onclick="closeFilterModal()"
                            class="flex items-center w-full cursor-pointer group {{ $selectedCategory === null ? 'bg-gradient-to-r from-[#0D1164] to-[#17313E] text-white' : 'hover:bg-gray-100' }} transition-colors rounded-lg py-2 px-2">
                            <span class="ml-3">Semua Kategori</span>
                        </button>

                        @foreach($categories as $category)
                        <button wire:click="selectCategory({{$category->id}})" onclick="closeFilterModal()"
                            class="flex items-center w-full cursor-pointer group {{ $selectedCategory == $category->id ? 'bg-gradient-to-r from-[#0D1164] to-[#17313E] text-white' : 'hover:bg-gray-100' }} transition-colors rounded-lg py-2 px-2">
                            <span class="ml-3">{{ $category->name }}</span>
                        </button>
                        @endforeach
                        </div>
                    </div>
                    <!-- Clear Filters -->
                    <div class="pt-4 border-t border-gray-200">
                        <button wire:click="resetFilters"
                            class="w-full bg-gradient-to-r from-[#E4004B] to-[#E43636] hover:bg-gradient-to-r hover:from-[#E43636] hover:to-[#E4004B] text-gray-300 font-medium py-3 px-4 rounded-xl transition-colors">
                            Reset Filter
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="lg:col-span-3">
            <!-- Active Filters -->
            @if($search || $selectedCategory || $sortBy !== 'newest')
            <div class="mb-6">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="text-sm font-medium text-gray-700">Filter aktif:</span>
                    <div class="flex flex-wrap gap-2">
                        @if($search)
                        <span class="bg-blue-100 text-blue-800 text-xs font-medium px-2 py-1 rounded-full">
                            Pencarian: "{{ $search }}"
                        </span>
                        @endif
                        @if($selectedCategory)
                        <span class="bg-green-100 text-green-800 text-xs font-medium px-2 py-1 rounded-full">
                            Kategori: {{ $categories->find($selectedCategory)->name ?? 'Unknown' }}
                        </span>
                        @endif
                        @if($sortBy !== 'newest')
                        <span class="bg-purple-100 text-purple-800 text-xs font-medium px-2 py-1 rounded-full">
                            Urutan: {{ $this->getSortLabel() }}
                        </span>
                        @endif
                    </div>
                </div>
            </div>
            @endif

            <!-- Products Grid -->
            @if($products->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">
                @foreach($products as $product)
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
                                @php
                                    // Kumpulkan final price per varian (discount_price jika ada, jika tidak price)
                                    $variantFinalPrices = $product->product_variants->map(function ($v) {
                                        return ($v->discount_price ?? 0) > 0 ? $v->discount_price : ($v->price ?? 0);
                                    });
                                    $minFinal = $variantFinalPrices->isNotEmpty() ? $variantFinalPrices->min() : 0;
                                    $maxFinal = $variantFinalPrices->isNotEmpty() ? $variantFinalPrices->max() : 0;

                                    // Tentukan varian referensi sesuai sort, agar harga yang ditampilkan konsisten
                                    if ($sortBy === 'lowest_price') {
                                        $refVariant = $product->product_variants->sortBy(function ($v) {
                                            return ($v->discount_price ?? 0) > 0 ? $v->discount_price : ($v->price ?? 0);
                                        })->first();
                                        $displayFinal = $minFinal;
                                    } elseif ($sortBy === 'highest_price') {
                                        $refVariant = $product->product_variants->sortByDesc(function ($v) {
                                            return ($v->discount_price ?? 0) > 0 ? $v->discount_price : ($v->price ?? 0);
                                        })->first();
                                        $displayFinal = $maxFinal;
                                    } else {
                                        $refVariant = $product->first_variant;
                                        $displayFinal = $product->final_price;
                                    }

                                    $refHasDiscount = $refVariant && (($refVariant->discount_price ?? 0) > 0);
                                    $refBasePrice = $refVariant ? ($refVariant->price ?? 0) : 0;
                                @endphp

                                @if ($refHasDiscount)
                                    <p class="bg-[#F5F3F6] font-semibold font-poppins text-[10px] md:text-sm text-red-500 line-through rounded-[4px] p-[4px_6px] w-fit">
                                        {{ 'Rp ' . number_format($refBasePrice, 0, ',', '.') }}
                                    </p>
                                    <p class="font-bold font-poppins p-[4px_8px] text-xs md:text-lg text-black z-10">{{ 'Rp ' . number_format($displayFinal, 0, ',', '.') }}</p>
                                @else
                                    <p class="font-bold font-poppins p-[4px_8px] text-xs md:text-lg text-black z-10">{{ 'Rp ' . number_format($displayFinal, 0, ',', '.') }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-8 flex justify-center mb-18">
                @if ($products->hasPages())
                    <nav role="navigation" aria-label="Pagination Navigation" class="flex items-center gap-4">
                        <!-- Previous Page Button -->
                        <span>
                            @if ($products->onFirstPage())
                                <button class="px-4 py-2 text-sm font-medium text-gray-400 bg-gray-100 rounded-lg cursor-not-allowed">
                                    <div class="flex items-center gap-2">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                                        </svg>
                                        Previous
                                    </div>
                                </button>
                            @else
                                <button wire:click="previousPage" 
                                    wire:loading.attr="disabled" 
                                    rel="prev"
                                    class="px-4 py-2 text-sm font-medium text-white bg-gradient-to-r from-[#0D1164] to-[#17313E] rounded-lg hover:opacity-90 transition-opacity duration-200 flex items-center gap-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                                    </svg>
                                    Previous
                                </button>
                            @endif
                        </span>

                        <!-- Page Information -->
                        <span class="text-sm text-gray-700">
                            <span class="font-medium">{{ $products->currentPage() }}</span> of <span class="font-medium">{{ $products->lastPage() }}</span>
                        </span>
            
                        <!-- Next Page Button -->
                        <span>
                            @if ($products->onLastPage())
                                <button class="px-4 py-2 text-sm font-medium text-gray-400 bg-gray-100 rounded-lg cursor-not-allowed">
                                    <div class="flex items-center gap-2">
                                        Next
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                        </svg>
                                    </div>
                                </button>
                            @else
                                <button wire:click="nextPage" 
                                    wire:loading.attr="disabled" 
                                    rel="next"
                                    class="px-4 py-2 text-sm font-medium text-white bg-gradient-to-r from-[#0D1164] to-[#17313E] rounded-lg hover:opacity-90 transition-opacity duration-200 flex items-center gap-2">
                                    Next
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </button>
                            @endif
                        </span>
                    </nav>
                @endif
            </div>
            @else
            <!-- No Results -->
            <div class="text-center py-12">
                <div class="max-w-md mx-auto">
                    <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i data-lucide="search-x" class="w-12 h-12 text-gray-400"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Tidak ada produk ditemukan</h3>
                    <p class="text-gray-600 mb-6">Coba ubah kata kunci pencarian atau filter yang Anda gunakan</p>
                    <button wire:click="resetFilters"
                        class="bg-blue-500 hover:bg-blue-600 text-white font-medium py-2 px-6 rounded-xl transition-colors">
                        Reset Semua Filter
                    </button>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>


<script>
function openFilterModal() {
    const modal = document.getElementById('filterModal');
    const modalContent = document.getElementById('filterModalContent');
    
    modal.classList.remove('hidden');
    
    setTimeout(() => {
        modalContent.classList.remove('translate-y-full');
        modalContent.classList.add('translate-y-0');
    }, 10);
    
    document.body.style.overflow = 'hidden';
}

function closeFilterModal() {
    const modal = document.getElementById('filterModal');
    const modalContent = document.getElementById('filterModalContent');
    
    modalContent.classList.remove('translate-y-0');
    modalContent.classList.add('translate-y-full');
    
    setTimeout(() => {
        modal.classList.add('hidden');
        document.body.style.overflow = 'auto';
    }, 300);
}

document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('filterModal');
    
    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            closeFilterModal();
        }
    });
    
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
            closeFilterModal();
        }
    });
});
</script>