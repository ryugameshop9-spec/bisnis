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
    
    <!-- Scripts Icons-->
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>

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
    <!-- Simple Header with Logo Only -->
    <header class="bg-white shadow-sm py-4">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-center items-center">
                <!-- Logo -->
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center">
                        <img src="{{ asset('storage/'.$setting->store_logo) }}" alt="Logo" class="w-full">
                    </div>
                    <span class="text-xl font-bold text-gray-900">{{ $setting->store_name ? $setting->store_name : 'Toko Digital' }}</span>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="min-h-screen">
        @yield('content')
        {{ $slot ?? '' }}
    </main>

    @livewireScripts

    <script>
        // Initialize Lucide icons
        lucide.createIcons();
        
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