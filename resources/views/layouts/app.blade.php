<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>{{ $title ?? 'ISP Order Marketplace & ERP — PT. Intan Selaras Pertiwi' }}</title>

    <!-- PWA Meta Tags -->
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <meta name="theme-color" content="#0284c7">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="ISP Order">
    <link rel="apple-touch-icon" href="{{ asset('images/isp.jpg') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-[#f5f7fa] text-slate-800 antialiased">

    <!-- ANIMATED PWA SPLASH SCREEN -->
    <div x-cloak
         x-data="{
            showSplash: !sessionStorage.getItem('isp_splash_shown')
         }"
         x-init="if (showSplash) { setTimeout(() => { showSplash = false; sessionStorage.setItem('isp_splash_shown', '1'); }, 1100); }"
         x-show="showSplash"
         x-transition:leave="transition ease-in-out duration-500"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-105"
         class="fixed inset-0 z-[9999] bg-gradient-to-br from-sky-700 via-sky-600 to-blue-700 flex flex-col items-center justify-center text-white px-6">
        
        <!-- Logo Container dengan Animasi Halus -->
        <div class="bg-white p-4 rounded-3xl shadow-2xl shadow-sky-950/30 animate-bounce">
            <img src="{{ asset('images/isp.jpg') }}" alt="ISP Logo" class="h-16 w-auto object-contain">
        </div>

        <!-- Brand Title -->
        <div class="mt-5 text-center space-y-1">
            <h1 class="text-xl font-extrabold tracking-tight">ISP ORDER</h1>
            <p class="text-xs text-sky-100 font-medium">PT. Intan Selaras Pertiwi &bull; Facility & Pest Control</p>
        </div>

        <!-- Loading Indicator -->
        <div class="mt-6 w-32 h-1.5 bg-white/20 rounded-full overflow-hidden">
            <div class="h-full bg-amber-400 rounded-full animate-pulse w-full"></div>
        </div>
    </div>

    {{ $slot }}

    <!-- Register PWA Service Worker -->
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js').catch(() => {});
            });
        }
    </script>
</body>
</html>
