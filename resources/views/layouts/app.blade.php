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

        /* Animasi Loading Bar Splash Screen */
        @keyframes ispProgress {
            0% { width: 0%; }
            100% { width: 100%; }
        }
        .isp-progress-bar {
            animation: ispProgress 1s ease-out forwards;
        }
    </style>
</head>
<body class="bg-[#f5f7fa] text-slate-800 antialiased">

    <!-- ANIMATED PWA SPLASH SCREEN -->
    <div id="isp-splash"
         style="z-index: 99999; transition: opacity 0.45s ease, transform 0.45s ease;"
         class="fixed inset-0 bg-gradient-to-br from-sky-700 via-sky-600 to-blue-700 flex flex-col items-center justify-center text-white px-6">
        
        <!-- Logo Lebih Kecil & Rapi -->
        <div class="bg-white px-4 py-3 rounded-2xl shadow-xl shadow-sky-950/30 flex items-center justify-center">
            <img src="{{ asset('images/isp.jpg') }}" alt="ISP Logo" class="h-10 w-auto object-contain">
        </div>

        <!-- Brand Title -->
        <div class="mt-4 text-center space-y-0.5">
            <h1 class="text-base font-extrabold tracking-tight">ISP ORDER</h1>
            <p class="text-[11px] text-sky-100 font-medium">PT. Intan Selaras Pertiwi</p>
        </div>

        <!-- Animasi Loading Bar + Spinner -->
        <div class="mt-5 w-36 h-1.5 bg-white/25 rounded-full overflow-hidden">
            <div class="h-full bg-amber-400 rounded-full isp-progress-bar"></div>
        </div>
        <div class="mt-2.5 flex items-center gap-1.5 text-[10px] text-sky-100/90 font-semibold">
            <i class="fa-solid fa-circle-notch fa-spin"></i>
            <span>Memuat sistem...</span>
        </div>
    </div>

    <script>
        (function () {
            const splash = document.getElementById('isp-splash');
            if (!splash) return;

            // Kalau sudah pernah tampil di sesi ini, langsung hapus seketika
            if (sessionStorage.getItem('isp_splash_shown')) {
                splash.remove();
                return;
            }

            // Tampil 1.1 detik, lalu fade-out halus & hapus permanen dari DOM
            setTimeout(() => {
                splash.style.opacity = '0';
                splash.style.transform = 'scale(1.03)';
                sessionStorage.setItem('isp_splash_shown', '1');
                setTimeout(() => splash.remove(), 450);
            }, 1100);
        })();
    </script>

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
