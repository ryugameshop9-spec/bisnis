<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Primary Meta Tags -->
    <meta name="title" content="{{ $title }}">
    <meta name="description" content="{{ $setting->description ?? 'Platform terpercaya untuk mendapatkan source code dan produk digital berkualitas tinggi untuk developer Indonesia.' }}">
    <meta name="keywords" content="source code, produk digital, developer indonesia, {{ strtolower($setting->store_name) }}, {{ implode(', ', $categories->pluck('name')->toArray()) }}">
    <meta name="author" content="{{ $setting->store_name }}">
    <meta name="robots" content="index, follow">
    <meta name="language" content="{{ str_replace('_', '-', app()->getLocale()) }}">
    <meta name="revisit-after" content="7 days">
    <meta name="generator" content="Laravel">

    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $setting->description ?? 'Platform terpercaya untuk mendapatkan source code dan produk digital berkualitas tinggi untuk developer Indonesia.' }}">
    <meta property="og:image" content="{{ asset('storage/'.$setting->store_logo) }}">

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('storage/'.$setting->store_logo) }}">

    <!-- PWA Meta Tags -->
    <meta name="application-name" content="{{ $setting->store_name }}">
    <meta name="theme-color" content="#ffffff">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="{{ $setting->store_name }}">
    <meta name="format-detection" content="telephone=no">
    <meta name="mobile-web-app-capable" content="yes">

    <title>{{ $title }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" />
    

    <style>
            /* custom scrollbar */
        @media (min-width: 1024px) {
            ::-webkit-scrollbar {
                width: 6px;
            }
            
            ::-webkit-scrollbar-thumb {
                background-color: #E5E7EB;
                border-radius: 50px;
            }
            
            ::-webkit-scrollbar-track {
                background: #f1f1f1;
            }
        }

        @media (max-width: 1023px) {
            ::-webkit-scrollbar {
                width: 0;
                background: transparent;
            }
        }
    </style>

    @stack('styles')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="font-poppins antialiased bg-blue-50">
    <!-- Navigation -->
    <header class="bg-white shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center">
                        <img src="{{ asset('storage/'.$setting->store_logo) }}" alt="Logo" class="w-full">
                    </div>
                    <span class="text-xl font-bold text-gray-900">{{ $setting->store_name ? $setting->store_name : 'Toko Digital' }}</span>
                </div>
                
                <!-- Navigation (Desktop) -->
                <nav class="hidden md:flex space-x-8">
                    <a href="{{ route('home') }}" class="text-gray-600 hover:text-blue-600 transition-colors {{ request()->routeIs('home') ? 'text-blue-600 font-semibold' : '' }}">Beranda</a>
                    <a href="{{ route('products') }}" class="text-gray-600 hover:text-blue-600 transition-colors {{ request()->routeIs('products') ? 'text-blue-600 font-semibold' : '' }}">Produk</a>
                    <a href="{{ route('guide') }}" class="text-gray-600 hover:text-blue-600 transition-colors {{ request()->routeIs('guide') ? 'text-blue-600 font-semibold' : '' }}">Panduan</a>
                </nav>
                
                <!-- Actions -->
                <div class="flex items-center space-x-4">
                    <a href="https://wa.me/{{$setting->store_phone}}" class="flex items-center px-4 py-2 bg-gradient-to-l from-[#0D1164] to-[#17313E] rounded-full text-white space-x-2 hover:scale-110 transition-transform duration-300">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-chat" viewBox="0 0 16 16">
                            <path d="M2.678 11.894a1 1 0 0 1 .287.801 11 11 0 0 1-.398 2c1.395-.323 2.247-.697 2.634-.893a1 1 0 0 1 .71-.074A8 8 0 0 0 8 14c3.996 0 7-2.807 7-6s-3.004-6-7-6-7 2.808-7 6c0 1.468.617 2.83 1.678 3.894m-.493 3.905a22 22 0 0 1-.713.129c-.2.032-.352-.176-.273-.362a10 10 0 0 0 .244-.637l.003-.01c.248-.72.45-1.548.524-2.319C.743 11.37 0 9.76 0 8c0-3.866 3.582-7 8-7s8 3.134 8 7-3.582 7-8 7a9 9 0 0 1-2.347-.306c-.52.263-1.639.742-3.468 1.105"/>
                        </svg>
                        <span class="hidden sm:block">Chat Admin</span>
                        <span class="block sm:hidden">Chat</span>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto pb-20 md:pb-0">
        @yield('content')
        {{ $slot ?? '' }}
    </main>

    <!-- Mobile Bottom Navigation -->
    <nav class="fixed bottom-0 left-0 right-0 bg-white/95 backdrop-blur-md border-t border-gray-200 shadow-2xl md:hidden z-40">
        <div class="flex justify-around items-center py-1">
            <!-- Home -->
            <a wire:navigate href="{{ route('home') }}" class="flex flex-col items-center py-2 px-4 rounded-xl transition-all duration-300 hover:scale-105 {{ request()->routeIs('home') ? 'bg-gradient-to-r from-[#0D1164] to-[#17313E] text-white' : 'text-gray-500 hover:text-blue-600 hover:bg-blue-50/50' }}">
                <div class="relative">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-house-door" viewBox="0 0 16 16">
                    <path d="M8.354 1.146a.5.5 0 0 0-.708 0l-6 6A.5.5 0 0 0 1.5 7.5v7a.5.5 0 0 0 .5.5h4.5a.5.5 0 0 0 .5-.5v-4h2v4a.5.5 0 0 0 .5.5H14a.5.5 0 0 0 .5-.5v-7a.5.5 0 0 0-.146-.354L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293zM2.5 14V7.707l5.5-5.5 5.5 5.5V14H10v-4a.5.5 0 0 0-.5-.5h-3a.5.5 0 0 0-.5.5v4z"/>
                    </svg>
                </div>
                <span class="text-xs mt-1 font-medium">Beranda</span>
            </a>
            
            <!-- Products -->
            <a wire:navigate href="{{ route('products') }}" class="flex flex-col items-center py-2 px-4 rounded-xl transition-all duration-300 hover:scale-105 {{ request()->routeIs('products') ? 'bg-gradient-to-r from-[#0D1164] to-[#17313E] text-white' : 'text-gray-500 hover:text-blue-600 hover:bg-blue-50/50' }}">
                <div class="relative">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-box" viewBox="0 0 16 16">
                    <path d="M8.186 1.113a.5.5 0 0 0-.372 0L1.846 3.5 8 5.961 14.154 3.5zM15 4.239l-6.5 2.6v7.922l6.5-2.6V4.24zM7.5 14.762V6.838L1 4.239v7.923zM7.443.184a1.5 1.5 0 0 1 1.114 0l7.129 2.852A.5.5 0 0 1 16 3.5v8.662a1 1 0 0 1-.629.928l-7.185 2.874a.5.5 0 0 1-.372 0L.63 13.09a1 1 0 0 1-.63-.928V3.5a.5.5 0 0 1 .314-.464z"/>
                    </svg>
                </div>
                <span class="text-xs mt-1 font-medium">Produk</span>
            </a>
            
            <!-- Guide -->
            <a wire:navigate href="{{ route('guide') }}" class="flex flex-col items-center py-2 px-4 rounded-xl transition-all duration-300 hover:scale-105 {{ request()->routeIs('guide') ? 'bg-gradient-to-r from-[#0D1164] to-[#17313E] text-white' : 'text-gray-500 hover:text-blue-600 hover:bg-blue-50/50' }}">
                <div class="relative">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-book" viewBox="0 0 16 16">
                    <path d="M1 2.828c.885-.37 2.154-.769 3.388-.893 1.33-.134 2.458.063 3.112.752v9.746c-.935-.53-2.12-.603-3.213-.493-1.18.12-2.37.461-3.287.811zm7.5-.141c.654-.689 1.782-.886 3.112-.752 1.234.124 2.503.523 3.388.893v9.923c-.918-.35-2.107-.692-3.287-.81-1.094-.111-2.278-.039-3.213.492zM8 1.783C7.015.936 5.587.81 4.287.94c-1.514.153-3.042.672-3.994 1.105A.5.5 0 0 0 0 2.5v11a.5.5 0 0 0 .707.455c.882-.4 2.303-.881 3.68-1.02 1.409-.142 2.59.087 3.223.877a.5.5 0 0 0 .78 0c.633-.79 1.814-1.019 3.222-.877 1.378.139 2.8.62 3.681 1.02A.5.5 0 0 0 16 13.5v-11a.5.5 0 0 0-.293-.455c-.952-.433-2.48-.952-3.994-1.105C10.413.809 8.985.936 8 1.783"/>
                    </svg>
                </div>
                <span class="text-xs mt-1 font-medium">Panduan</span>
            </a>
        </div>
    </nav>

    <footer class="bg-gray-900 text-white mt-20 hidden md:block">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 md:gap-26">
                <!-- Company Info -->
                <div class="lg:col-span-1">
                    <div class="flex items-center space-x-3 mb-4">
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center">
                            <img src="{{ asset('storage/'.$setting->store_logo) }}" alt="Logo" class="w-full h-full rounded-xl">
                        </div>
                        <span class="text-xl font-bold">{{ $setting->store_name ? $setting->store_name : 'Toko Digital' }}</span>
                    </div>
                    <p class="text-gray-400 mb-6">
                        {{ $setting->store_description ? $setting->store_description : 'Platform terpercaya untuk mendapatkan source code dan produk digital berkualitas tinggi untuk developer Indonesia.' }}
                    </p>
                    <div class="flex space-x-4">
                        @if($setting->social_facebook)
                        <a href="{{ $setting->social_facebook }}" class="text-gray-400 hover:text-blue-400 transition-colors">
                            <i data-lucide="facebook" class="w-6 h-6"></i>
                        </a>
                        @endif
                        @if($setting->social_instagram)
                        <a href="{{ $setting->social_instagram }}" class="text-gray-400 hover:text-blue-400 transition-colors">
                            <i data-lucide="instagram" class="w-6 h-6"></i>
                        </a>
                        @endif
                        @if($setting->social_tiktok)
                        <a href="{{ $setting->social_tiktok }}" class="text-gray-400 hover:text-blue-400 transition-colors">
                            <i data-lucide="square-play" class="w-6 h-6"></i>
                        </a>
                        @endif
                        @if($setting->social_youtube)
                        <a href="{{ $setting->social_youtube }}" class="text-gray-400 hover:text-blue-400 transition-colors">
                            <i data-lucide="youtube" class="w-6 h-6"></i>
                        </a>
                        @endif
                    </div>
                </div>
                
                <!-- Product Links -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">Kategori Produk</h3>
                    <ul class="space-y-2">
                        @if($categories)
                            @foreach($categories as $category)
                                <li><a href="{{ route('products') }}" class="text-gray-400 hover:text-white transition-colors">{{ $category->name }}</a></li>
                            @endforeach
                        @endif
                    </ul>
                </div>
                
                <!-- Support Links -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">Dukungan</h3>
                    <ul class="space-y-2">
                        <li><a href="{{ route('guide') }}" class="text-gray-400 hover:text-white transition-colors">Panduan Pengguna</a></li>
                        <li><a href="{{ route('terms') }}" class="text-gray-400 hover:text-white transition-colors">Syarat & Ketentuan</a></li>
                        <li><a href="https://wa.me/{{ $setting->store_phone }}" class="text-gray-400 hover:text-white transition-colors">Hubungi Kami</a></li>
                    </ul>
                </div>
            </div>
            
            <!-- Bottom Footer -->
            <div class="border-t border-gray-800 mt-8 pt-8 flex flex-col sm:flex-row justify-between items-center">
                <p class="text-gray-400 text-sm">
                    © 2025 Toko Digital. Semua hak dilindungi.
                </p>
                <div class="flex items-center space-x-6 mt-4 sm:mt-0">
                    <div class="flex items-center gap-2">
                        <i data-lucide="shield-check" class="w-5 h-5 text-green-400"></i>
                        <span class="text-sm text-gray-400">Pembayaran Aman</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i data-lucide="download" class="w-5 h-5 text-blue-400"></i>
                        <span class="text-sm text-gray-400">Download Instan</span>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    @livewireScripts
<script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
    <script>
        // Initialize Lucide icons
        lucide.createIcons();

        document.addEventListener('DOMContentLoaded', function() {
            const mobileMenuButton = document.querySelector('[aria-controls="mobile-menu"]');
            const mobileMenu = document.getElementById('mobile-menu');
            
            if (mobileMenuButton && mobileMenu) {
                mobileMenuButton.addEventListener('click', function() {
                    const isExpanded = mobileMenuButton.getAttribute('aria-expanded') === 'true';
                    mobileMenuButton.setAttribute('aria-expanded', !isExpanded);
                    mobileMenu.classList.toggle('hidden');
                });
            }
        });
        
        // Initialize Lucide icons
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
        // Add smooth scroll behavior for better UX
        document.documentElement.style.scrollBehavior = 'smooth';
    </script>

    @stack('scripts')
</body>
</html>