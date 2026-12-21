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
        body.gwp-body {
            margin: 0;
            min-height: 100vh;
            background:
                radial-gradient(circle at 12% 10%, rgba(37, 99, 235, 0.10), transparent 38%),
                radial-gradient(circle at 88% 18%, rgba(15, 118, 110, 0.09), transparent 36%),
                linear-gradient(180deg, #f0f6ff 0%, #f8fafc 45%, #eef2f7 100%);
            color: #1e293b;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            -webkit-font-smoothing: antialiased;
        }
        .gwp-header {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(226, 232, 240, 0.9);
            position: sticky;
            top: 0;
            z-index: 40;
        }
        .gwp-header-inner {
            max-width: 960px;
            margin: 0 auto;
            padding: 12px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }
        .gwp-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
        }
        .gwp-brand-icon {
            width: 38px;
            height: 38px;
            border-radius: 11px;
            background: linear-gradient(135deg, #1d4ed8 0%, #0f766e 100%);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 4px 12px rgba(29, 78, 216, 0.24);
        }
        .gwp-brand-title {
            font-size: 15px;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.2;
            letter-spacing: -0.01em;
        }
        .gwp-brand-sub {
            font-size: 12px;
            color: #64748b;
            line-height: 1.25;
        }
        .gwp-info-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 12px;
            border-radius: 999px;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1d4ed8;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            white-space: nowrap;
            flex-shrink: 0;
            transition: all 0.15s ease;
        }
        .gwp-info-link:hover {
            background: #dbeafe;
            border-color: #93c5fd;
        }
        .gwp-main {
            padding: 20px 0 32px;
        }
        .gwp-footer {
            padding: 16px 16px 32px;
            text-align: center;
            font-size: 12.5px;
            color: #64748b;
        }
        .gwp-footer p { margin: 3px 0; }

        @media (min-width: 640px) {
            .gwp-header-inner { padding: 14px 24px; }
            .gwp-brand-icon { width: 42px; height: 42px; }
            .gwp-brand-title { font-size: 17px; }
            .gwp-info-link { font-size: 13px; padding: 8px 14px; }
            .gwp-main { padding: 34px 0 40px; }
        }
    </style>

    @livewireStyles
</head>
<body class="gwp-body">

    <!-- Header -->
    @php
        $gwLogoPath = \App\Models\Setting::getValue('school_logo', null);
        $gwLogoUrl = null;
        if ($gwLogoPath && file_exists(public_path($gwLogoPath))) {
            $gwLogoUrl = asset($gwLogoPath);
        } elseif ($gwLogoPath && file_exists(storage_path('app/public/' . $gwLogoPath))) {
            $gwLogoUrl = asset('storage/' . $gwLogoPath);
        } elseif (file_exists(public_path('images/logo.png'))) {
            $gwLogoUrl = asset('images/logo.png');
        } elseif (file_exists(public_path('images/logo.jpg'))) {
            $gwLogoUrl = asset('images/logo.jpg');
        } elseif (file_exists(public_path('images/logo.svg'))) {
            $gwLogoUrl = asset('images/logo.svg');
        }
        $gwSchoolName = \App\Models\Setting::getValue('school_name', 'SMK PGRI Blora');
    @endphp
    <header class="gwp-header">
        <div class="gwp-header-inner">
            <div class="gwp-brand">
                @if($gwLogoUrl)
                    <img src="{{ $gwLogoUrl }}" alt="Logo {{ $gwSchoolName }}" style="width:38px;height:38px;object-fit:contain;border-radius:8px;flex-shrink:0;">
                @else
                    <div class="gwp-brand-icon">
                        <svg width="21" height="21" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                    </div>
                @endif
                <div style="min-width:0;">
                    <div class="gwp-brand-title">Survey Pemetaan Guru Wali</div>
                    <div class="gwp-brand-sub">{{ $gwSchoolName }} · SIMKUR</div>
                </div>
            </div>

            <a href="{{ route('public.guru-wali.info') }}" class="gwp-info-link">
                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span>Apa itu Guru Wali?</span>
            </a>
        </div>
    </header>

    <!-- Main Content -->
    <main class="gwp-main">
        {{ $slot }}
    </main>

    <!-- Footer -->
    <footer class="gwp-footer">
        <p>&copy; {{ date('Y') }} SMK PGRI Blora · All rights reserved.</p>
        <p>Sistem Informasi Manajemen Kurikulum (SIMKUR)</p>
    </footer>

    @livewireScripts
    <script src="//unpkg.com/alpinejs" defer></script>
</body>
</html>
