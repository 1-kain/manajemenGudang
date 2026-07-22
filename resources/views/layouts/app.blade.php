<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Aplikasi Gudang' }}</title>
    
    <!-- PWA Meta Tags -->
    <meta name="theme-color" content="#2563eb">
    <link rel="manifest" href="/manifest.json">
    <link rel="apple-touch-icon" href="/images/icon-192.png">

    <!-- Styling dasar untuk menyembunyikan elemen Alpine sebelum JS dimuat sempurna -->
    <style>
        [x-cloak] { display: none !important; }
    </style>

    <!-- Vite Asset Bundler (Tailwind CSS & Alpine.js di-load dari sini) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen text-gray-800 antialiased font-sans">

    <!-- Flash Notification Container (Pop-up Toast) -->
    <div class="max-w-md mx-auto px-4 pt-4">
        @if(session('success'))
            <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl mb-3 text-xs font-medium flex justify-between items-center shadow-sm">
                <span>{{ session('success') }}</span>
                <button onclick="this.parentElement.remove()" class="text-green-500 font-bold ml-2">&times;</button>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-3 text-xs font-medium flex justify-between items-center shadow-sm">
                <span>{{ session('error') }}</span>
                <button onclick="this.parentElement.remove()" class="text-red-500 font-bold ml-2">&times;</button>
            </div>
        @endif
    </div>

    <!-- Tempat file view lain disuntikkan -->
    <main>
        @yield('content')
    </main>

    <!-- Register PWA Service Worker -->
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js')
                    .then(reg => console.log('PWA Service Worker registered'))
                    .catch(err => console.log('PWA Service Worker failed', err));
            });
        }
    </script>

</body>
</html>