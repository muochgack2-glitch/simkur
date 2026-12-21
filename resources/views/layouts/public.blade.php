<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Survey Pemetaan Guru Wali - SMK PGRI Blora' }}</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        [x-cloak] { display: none !important; }
    </style>
    
    @livewireStyles
</head>
<body class="bg-gradient-to-br from-blue-50 via-white to-blue-50 min-h-screen">
    
    <!-- Header -->
    <header class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-3 sm:py-4">
            <div class="flex items-center justify-center space-x-2.5 sm:space-x-3">
                <svg class="w-8 h-8 sm:w-10 sm:h-10 text-blue-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                </svg>
                <div class="text-center">
                    <h1 class="text-lg sm:text-2xl font-bold text-gray-800 leading-tight">Survey Pemetaan Guru Wali</h1>
                    <p class="text-xs sm:text-sm text-gray-600">SMK PGRI Blora</p>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="py-4 sm:py-8">
        {{ $slot }}
    </main>

    <!-- Footer -->
    <footer class="mt-8 sm:mt-12 px-4 py-6 text-center text-xs sm:text-sm text-gray-500">
        <p>&copy; {{ date('Y') }} SMK PGRI Blora. All rights reserved.</p>
        <p class="mt-1">Sistem Informasi Manajemen Kurikulum (SIMKUR)</p>
    </footer>

    @livewireScripts
    <script src="//unpkg.com/alpinejs" defer></script>
</body>
</html>
