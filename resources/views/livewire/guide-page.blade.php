<div class="min-h-screen mt-12">
    <!-- Hero Section -->
    <div class="px-4 mt-8 sm:px-6 lg:px-8 py-8 sm:py-12 bg-gradient-to-l from-[#0D1164] to-[#17313E] rounded-4xl mx-4">
        <div class="mx-auto text-center">
            <div class="inline-flex items-center gap-1 sm:gap-2 bg-blue-100 text-blue-800 text-xs sm:text-sm font-medium px-3 sm:px-4 py-1.5 sm:py-2 rounded-full mb-3 sm:mb-4">
                <i data-lucide="help-circle" class="w-3 h-3 sm:w-4 sm:h-4"></i>
                Panduan Pengguna
            </div>
            <h1 class="text-2xl sm:text-4xl md:text-5xl font-bold text-gray-200 mb-3 sm:mb-4 leading-tight">
                Panduan Lengkap
                <span class="bg-gradient-to-r from-blue-300 to-purple-300 bg-clip-text text-transparent">Pengguna</span>
            </h1>
            <p class="text-sm sm:text-base md:text-xl text-gray-300 max-w-3xl mx-auto leading-relaxed mb-6">
                Temukan jawaban atas pertanyaan yang sering diajukan dan pelajari cara menggunakan platform kami dengan mudah
            </p>
            
            <!-- Search Box -->
            <div class="max-w-md mx-auto">
                <div class="relative">
                    <input type="text" 
                           wire:model.live.debounce.300ms="searchTerm"
                           placeholder="Cari pertanyaan..."
                           class="w-full px-4 py-3 pl-12 bg-white border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-900">
                    <img src="{{asset('images/icons/search_alt.svg')}}" class="w-5 h-5 absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- FAQ Section -->
    <div class="px-4 sm:px-6 lg:px-8 mt-12 mb-12">
        <div class="max-w-4xl mx-auto">
            <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-8 text-center">Frequently Asked Questions (FAQ)</h2>
            
            @if($filteredFaqs->count() > 0)
                <div class="space-y-4">
                    @foreach($filteredFaqs as $index => $faq)
                        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                            <div class="accordion-header cursor-pointer p-3 sm:p-6 hover:bg-gray-50 transition-colors duration-200" 
                                 onclick="toggleAccordion({{ $index }})">
                                <div class="flex items-center justify-between">
                                    <h3 class="text-sm sm:text-lg font-semibold text-gray-900 pr-4">{{ $faq->question }}</h3>
                                    <div class="flex-shrink-0">
                                        <img src="{{asset('images/icons/arrow-circle-down.svg')}}" class="w-5 h-5 transform transition-transform duration-200" id="icon-{{ $index }}"/>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-content hidden" id="content-{{ $index }}">
                                <div class="px-6 pb-6">
                                    <div class="border-t border-gray-200 pt-4">
                                        <p class="text-gray-700 text-xs sm:text-base leading-relaxed">{{ $faq->answer }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-12">
                    <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <img src="{{asset('images/icons/search_alt.svg')}}" class="w-8 h-8 text-gray-400">
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Tidak ada hasil ditemukan</h3>
                    <p class="text-gray-600">Coba gunakan kata kunci yang berbeda untuk pencarian Anda</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Contact Support Section -->
    <div class="px-4 sm:px-6 lg:px-8 mt-12 mb-12">
        <div class="max-w-4xl mx-auto">
            <div class="bg-gradient-to-r from-[#0D1164] to-[#17313E] rounded-3xl p-8 text-center relative overflow-hidden">
                <!-- Background decoration -->
                <div class="absolute inset-0 opacity-10">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-white rounded-full -mr-16 -mt-16"></div>
                    <div class="absolute bottom-0 left-0 w-48 h-48 bg-white rounded-full -ml-24 -mb-24"></div>
                    <div class="absolute top-1/2 left-1/2 w-32 h-32 bg-white rounded-full -ml-16 -mt-16"></div>
                </div>

                <div class="relative z-10">
                    <h3 class="text-2xl md:text-3xl font-bold text-white mb-4">
                        Masih Ada Pertanyaan?
                    </h3>
                    <p class="text-sm sm:text-lg text-blue-100 mb-8 max-w-2xl mx-auto">
                        Tim customer service kami siap membantu Anda 24/7. Jangan ragu untuk menghubungi kami!
                    </p>

                    <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                        <a href="{{ $setting->store_phone }}" target="_blank" class="group bg-black text-white font-bold py-4 px-8 rounded-2xl transition-all duration-300 transform hover:scale-105 shadow-xl flex items-center gap-2">
                            <img src="{{asset('images/icons/Chat_alt_2.svg')}}" class="w-5 h-5">
                            Chat WhatsApp
                        </a>
                        <a href="{{ $setting->store_email }}" target="_blank" class="group border-2 bg-gray-800 border-black text-white font-bold py-4 px-8 rounded-2xl transition-all duration-300 transform hover:scale-105 flex items-center gap-2">
                            <img src="{{asset('images/icons/Message_fill.svg')}}" class="w-5 h-5">
                            Kirim Email
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function toggleAccordion(index) {
        const content = document.getElementById(`content-${index}`);
        const icon = document.getElementById(`icon-${index}`);
        
        if (content.classList.contains('hidden')) {
            content.classList.remove('hidden');
            icon.style.transform = 'rotate(180deg)';
        } else {
            content.classList.add('hidden');
            icon.style.transform = 'rotate(0deg)';
        }
    }
</script>