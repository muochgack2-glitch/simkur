<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mengenal Guru Wali - SMK PGRI Blora</title>

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">

    <style>
        *, *::before, *::after { box-sizing: border-box; }
        html { scroll-behavior: smooth; font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif; }
        body { margin: 0; background: #f1f5f9; color: #1e293b; line-height: 1.55; -webkit-font-smoothing: antialiased; }
        a { text-decoration: none; color: inherit; }

        .gw-header {
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid #e2e8f0;
            position: sticky;
            top: 0;
            z-index: 40;
        }
        .gw-container { max-width: 1024px; margin: 0 auto; padding: 0 16px; }
        .gw-header-inner { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 12px 0; }
        .gw-brand { display: flex; align-items: center; gap: 10px; min-width: 0; }
        .gw-brand-icon {
            width: 38px; height: 38px; border-radius: 10px;
            background: #2563eb; color: #fff;
            display: flex; align-items: center; justify-content: center; flex-shrink: 0;
            box-shadow: 0 2px 6px rgba(37, 99, 235, 0.25);
        }
        .gw-brand-title { font-size: 15px; font-weight: 700; color: #0f172a; line-height: 1.2; }
        .gw-brand-sub { font-size: 12px; color: #64748b; }
        .gw-btn-primary {
            display: inline-flex; align-items: center; gap: 6px;
            background: #2563eb; color: #fff; font-size: 13px; font-weight: 600;
            padding: 9px 14px; border-radius: 8px; flex-shrink: 0;
            transition: background 0.15s ease;
        }
        .gw-btn-primary:hover { background: #1d4ed8; }

        .gw-main { padding: 20px 0 40px; display: flex; flex-direction: column; gap: 24px; }

        /* Hero */
        .gw-hero {
            background: linear-gradient(135deg, #1e3a8a 0%, #1d4ed8 55%, #0f766e 100%);
            color: #fff; border-radius: 18px; padding: 28px 22px;
            box-shadow: 0 10px 25px rgba(30, 58, 138, 0.18);
        }
        .gw-badge {
            display: inline-block; padding: 4px 12px; border-radius: 999px;
            background: rgba(255, 255, 255, 0.16); color: #dbeafe;
            font-size: 12px; font-weight: 500; margin-bottom: 14px;
        }
        .gw-hero h1 { margin: 0; font-size: 28px; font-weight: 800; line-height: 1.2; letter-spacing: -0.02em; }
        .gw-hero h1 span { color: #fcd34d; }
        .gw-hero p { margin: 14px 0 0; font-size: 15px; color: #eff6ff; max-width: 760px; }
        .gw-pills { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 18px; }
        .gw-pill {
            padding: 5px 11px; border-radius: 8px;
            background: rgba(255, 255, 255, 0.12); color: #fff;
            font-size: 12px; font-weight: 600;
        }

        /* Tabs */
        .gw-tabs {
            background: #fff; border: 1px solid #e2e8f0; border-radius: 14px;
            padding: 6px; display: flex; gap: 6px; overflow-x: auto;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        }
        .gw-tab {
            flex: 1; min-width: 118px; border: 0; cursor: pointer;
            background: transparent; color: #475569;
            padding: 10px 12px; border-radius: 10px;
            font-size: 13px; font-weight: 600; font-family: inherit;
            transition: all 0.15s ease; white-space: nowrap;
        }
        .gw-tab:hover { background: #f1f5f9; }
        .gw-tab.active-semua { background: #2563eb; color: #fff; box-shadow: 0 2px 6px rgba(37, 99, 235, 0.25); }
        .gw-tab.active-siswa { background: #059669; color: #fff; box-shadow: 0 2px 6px rgba(5, 150, 105, 0.25); }
        .gw-tab.active-guru { background: #d97706; color: #fff; box-shadow: 0 2px 6px rgba(217, 119, 6, 0.25); }

        /* Cards */
        .gw-card {
            background: #fff; border: 1px solid #e2e8f0; border-radius: 16px;
            padding: 22px 18px; box-shadow: 0 1px 4px rgba(15, 23, 42, 0.04);
        }
        .gw-card-emerald { border-color: #a7f3d0; }
        .gw-card-amber { border-color: #fde68a; }
        .gw-card h2 { margin: 0; font-size: 19px; font-weight: 700; color: #0f172a; }
        .gw-card-desc { margin: 4px 0 0; font-size: 13.5px; color: #475569; }
        .gw-section-head { display: flex; align-items: center; gap: 12px; margin-bottom: 18px; }
        .gw-icon-box {
            width: 40px; height: 40px; border-radius: 10px;
            display: flex; align-items: center; justify-content: center; flex-shrink: 0;
        }
        .gw-icon-emerald { background: #d1fae5; color: #047857; }
        .gw-icon-amber { background: #fef3c7; color: #b45309; }

        /* Grids */
        .gw-grid-3 { display: grid; grid-template-columns: 1fr; gap: 12px; }
        .gw-grid-2 { display: grid; grid-template-columns: 1fr; gap: 12px; }
        .gw-grid-5 { display: grid; grid-template-columns: 1fr; gap: 10px; }
        .gw-grid-6 { display: grid; grid-template-columns: repeat(2, 1fr); gap: 10px; }
        .gw-grid-7 { display: grid; grid-template-columns: repeat(2, 1fr); gap: 10px; }

        /* KHD boxes */
        .gw-khd { border: 1px solid #cbd5e1; border-radius: 12px; overflow: hidden; }
        .gw-khd-head { background: #134e4a; color: #fff; padding: 10px 14px; font-size: 13.5px; font-weight: 700; }
        .gw-khd-body { background: #fff; padding: 12px 14px; font-size: 13.5px; font-weight: 500; color: #334155; }

        /* Info tiles */
        .gw-tile { border-radius: 12px; padding: 14px; border: 1px solid #e2e8f0; background: #f8fafc; }
        .gw-tile-sky { background: #f0f9ff; border-color: #bae6fd; }
        .gw-tile-emerald { background: #ecfdf5; border-color: #a7f3d0; }
        .gw-tile-blue { background: #eff6ff; border-color: #bfdbfe; }
        .gw-tile-amber { background: #fffbeb; border-color: #fde68a; }
        .gw-tile h3 { margin: 0 0 6px; font-size: 14px; font-weight: 700; color: #0f172a; }
        .gw-tile-sky h3 { color: #0c4a6e; }
        .gw-tile-emerald h3 { color: #065f46; }
        .gw-tile-blue h3 { color: #1e3a8a; }
        .gw-tile-amber h3 { color: #78350f; }
        .gw-tile p, .gw-tile li { margin: 0; font-size: 13px; color: #334155; }
        .gw-tile ul, .gw-tile ol { margin: 0; padding-left: 18px; display: flex; flex-direction: column; gap: 4px; }
        .gw-note { margin-top: 8px !important; font-size: 11.5px !important; color: #64748b !important; font-style: italic; }

        /* 6 Aspects */
        .gw-aspect {
            padding: 12px 8px; border-radius: 10px; text-align: center;
            background: #f8fafc; border: 1px solid #e2e8f0;
            font-size: 12px; font-weight: 600; color: #334155;
        }

        /* M1-M5 */
        .gw-m { border-radius: 12px; padding: 12px; color: #fff; }
        .gw-m-1 { background: #15803d; }
        .gw-m-2 { background: #166534; }
        .gw-m-3 { background: #115e59; }
        .gw-m-4 { background: #d97706; box-shadow: 0 0 0 3px #fcd34d; }
        .gw-m-5 { background: #881337; }
        .gw-m-label { font-size: 12px; font-weight: 800; margin-bottom: 4px; }
        .gw-m-text { font-size: 12px; line-height: 1.4; opacity: 0.96; }

        /* Formula box */
        .gw-formula {
            background: #1e3a8a; color: #fff; border-radius: 12px; padding: 18px;
        }
        .gw-formula-tag { font-size: 11px; font-weight: 700; color: #fcd34d; text-transform: uppercase; letter-spacing: 0.05em; }
        .gw-formula-main { margin-top: 8px; font-size: 15px; font-weight: 700; }
        .gw-formula-eq {
            margin-top: 6px; padding-left: 12px; border-left: 3px solid #fcd34d;
            font-size: 13.5px; color: #dbeafe;
        }
        .gw-formula-sub { margin: 12px 0 0; font-size: 12px; color: #bfdbfe; }

        /* Table */
        .gw-table-wrap { overflow-x: auto; margin-top: 14px; border-radius: 12px; border: 1px solid #cbd5e1; }
        table.gw-table { width: 100%; min-width: 640px; border-collapse: collapse; font-size: 13px; }
        .gw-table thead tr { background: #134e4a; color: #fff; text-align: left; }
        .gw-table th { padding: 12px 14px; font-weight: 700; }
        .gw-table td { padding: 12px 14px; border-top: 1px solid #e2e8f0; vertical-align: top; color: #334155; }
        .gw-table td.gw-col-label { font-weight: 700; color: #0f172a; background: #f8fafc; width: 16%; }
        .gw-table td.gw-col-wali { background: #eff6ff; color: #1e293b; }

        /* Steps */
        .gw-step { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 12px; }
        .gw-step-num {
            display: inline-flex; align-items: center; justify-content: center;
            width: 24px; height: 24px; border-radius: 999px;
            background: #1e3a8a; color: #fff; font-size: 12px; font-weight: 700;
        }
        .gw-step-title { margin-top: 8px; font-size: 12.5px; font-weight: 700; color: #0f172a; }
        .gw-step-desc { margin: 4px 0 0; font-size: 11.5px; color: #475569; line-height: 1.35; }

        /* List bullets */
        .gw-list { margin: 0; padding-left: 18px; display: flex; flex-direction: column; gap: 6px; font-size: 13px; color: #334155; }
        .gw-subheading { margin: 0 0 10px; font-size: 14px; font-weight: 700; color: #0f172a; }
        .gw-divider { border-top: 1px solid #e2e8f0; margin-top: 20px; padding-top: 18px; }

        /* CTA */
        .gw-cta {
            background: linear-gradient(90deg, #2563eb 0%, #4338ca 100%);
            color: #fff; border-radius: 16px; padding: 24px 20px;
            display: flex; flex-direction: column; gap: 14px;
            box-shadow: 0 8px 20px rgba(37, 99, 235, 0.2);
        }
        .gw-cta h2 { margin: 0; font-size: 19px; font-weight: 700; color: #fff; }
        .gw-cta p { margin: 4px 0 0; font-size: 13.5px; color: #dbeafe; }
        .gw-btn-white {
            display: inline-flex; align-items: center; justify-content: center; gap: 8px;
            background: #fff; color: #1d4ed8; font-weight: 700; font-size: 14px;
            padding: 12px 20px; border-radius: 10px; flex-shrink: 0;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        }
        .gw-btn-white:hover { background: #eff6ff; }

        .gw-footer { text-align: center; padding: 20px 16px 36px; font-size: 12.5px; color: #64748b; }
        .gw-footer p { margin: 4px 0; }

        .gw-hidden { display: none !important; }
        .gw-spacer { margin-top: 16px; }
        .gw-spacer-lg { margin-top: 20px; }

        /* Responsive */
        @media (min-width: 640px) {
            .gw-hero { padding: 40px 36px; }
            .gw-hero h1 { font-size: 36px; }
            .gw-card { padding: 28px; }
            .gw-grid-2 { grid-template-columns: repeat(2, 1fr); gap: 16px; }
            .gw-grid-6 { grid-template-columns: repeat(3, 1fr); }
            .gw-grid-7 { grid-template-columns: repeat(4, 1fr); }
            .gw-cta { flex-direction: row; align-items: center; justify-content: space-between; padding: 28px 32px; }
        }
        @media (min-width: 768px) {
            .gw-grid-3 { grid-template-columns: repeat(3, 1fr); gap: 16px; }
            .gw-grid-5 { grid-template-columns: repeat(5, 1fr); }
            .gw-grid-6 { grid-template-columns: repeat(6, 1fr); }
        }
        @media (min-width: 960px) {
            .gw-grid-7 { grid-template-columns: repeat(7, 1fr); }
        }
    </style>
</head>
<body>

    <!-- Top Header -->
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
    <header class="gw-header">
        <div class="gw-container">
            <div class="gw-header-inner">
                <div class="gw-brand">
                    @if($gwLogoUrl)
                        <img src="{{ $gwLogoUrl }}" alt="Logo {{ $gwSchoolName }}" style="width:38px;height:38px;object-fit:contain;border-radius:8px;flex-shrink:0;">
                    @else
                        <div class="gw-brand-icon">
                            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                            </svg>
                        </div>
                    @endif
                    <div>
                        <div class="gw-brand-title">Mengenal Guru Wali</div>
                        <div class="gw-brand-sub">{{ $gwSchoolName }} · SIMKUR</div>
                    </div>
                </div>

                <a href="{{ route('public.homeroom-survey.landing') }}" class="gw-btn-primary">
                    <span>Isi Angket</span>
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                    </svg>
                </a>
            </div>
        </div>
    </header>

    <main class="gw-container">
        <div class="gw-main">

            <!-- Hero Section -->
            <section class="gw-hero">
                <span class="gw-badge">Kemendikdasmen · Budaya Sekolah Aman dan Nyaman (BSAN)</span>
                <h1>Mengenal <span>Guru Wali</span></h1>
                <p>
                    <strong>Guru wali</strong> adalah guru mata pelajaran, termasuk guru bimbingan dan konseling, yang <strong>ditetapkan oleh kepala sekolah</strong> untuk melaksanakan pendampingan murid secara <strong>personal, berkelanjutan, dan utuh</strong>, sejak murid terdaftar hingga menyelesaikan pendidikannya pada satuan pendidikan tersebut.
                </p>
                <div class="gw-pills">
                    <span class="gw-pill">Personal</span>
                    <span class="gw-pill">Berkelanjutan</span>
                    <span class="gw-pill">Utuh &amp; Menyeluruh</span>
                    <span class="gw-pill">Bagian Tugas Pokok</span>
                </div>
            </section>

            <!-- Role Switcher Tabs -->
            <div class="gw-tabs" role="tablist">
                <button type="button" class="gw-tab active-semua" data-tab="semua">Semua Ringkasan</button>
                <button type="button" class="gw-tab" data-tab="siswa">Untuk Siswa Binaan</button>
                <button type="button" class="gw-tab" data-tab="guru">Untuk Guru</button>
            </div>

            <!-- Filosofi Ki Hadjar Dewantara -->
            <section class="gw-card" data-show="semua siswa guru">
                <h2>Filosofi Keberadaan Guru Wali</h2>
                <p class="gw-card-desc" style="font-style: italic; margin-bottom: 16px;">
                    Setiap murid adalah pribadi yang unik dan membutuhkan pendampingan yang bersifat personal — sosok "orang tua kedua" di sekolah sekaligus "teman" yang mendukung tumbuh kembangnya.
                </p>

                <div class="gw-grid-3">
                    <div class="gw-khd">
                        <div class="gw-khd-head">Ing Ngarso Sung Tulodo</div>
                        <div class="gw-khd-body">Di depan memberi teladan</div>
                    </div>
                    <div class="gw-khd">
                        <div class="gw-khd-head">Ing Madyo Mangun Karso</div>
                        <div class="gw-khd-body">Di tengah membangun semangat</div>
                    </div>
                    <div class="gw-khd">
                        <div class="gw-khd-head">Tut Wuri Handayani</div>
                        <div class="gw-khd-body">Di belakang memberi dorongan</div>
                    </div>
                </div>

                <div class="gw-grid-3 gw-spacer">
                    <div class="gw-tile gw-tile-sky">
                        <h3>Mendukung, bukan mengambil alih</h3>
                        <p>Guru wali tidak menggantikan peran orang tua, wali kelas, maupun guru BK, melainkan memperkuat peran yang sudah ada melalui kolaborasi dan komunikasi aktif.</p>
                    </div>
                    <div class="gw-tile gw-tile-sky">
                        <h3>Sosok yang konsisten</h3>
                        <p>Pembeda utama: dikenal dekat oleh murid sepanjang masa pendidikan di satuan pendidikan (berbeda dari wali kelas yang berganti setiap tahun).</p>
                    </div>
                    <div class="gw-tile gw-tile-sky">
                        <h3>Panggilan profesional</h3>
                        <p>Bukan peran administratif semata — menuntut empati, kesabaran, komitmen jangka panjang, dan menjadi pelindung pertama murid.</p>
                    </div>
                </div>
            </section>

            <!-- Poin Penting untuk Siswa Binaan -->
            <section class="gw-card gw-card-emerald" data-show="semua siswa">
                <div class="gw-section-head">
                    <div class="gw-icon-box gw-icon-emerald">
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                        </svg>
                    </div>
                    <div>
                        <h2>Poin Penting untuk Siswa Binaan</h2>
                        <p class="gw-card-desc">Hal-hal yang perlu dipahami murid saat didampingi oleh Guru Wali.</p>
                    </div>
                </div>

                <div class="gw-grid-2">
                    <div class="gw-tile gw-tile-emerald">
                        <h3>1. Punya sosok terpercaya di sekolah</h3>
                        <p>Guru wali adalah orang dewasa terpercaya yang mendampingi kamu dari awal masuk hingga lulus — bukan hanya saat ada masalah.</p>
                    </div>
                    <div class="gw-tile gw-tile-emerald">
                        <h3>2. Tempat bercerita &amp; berdiskusi</h3>
                        <p>Kamu bisa berbagi cerita soal belajar, bakat/minat, pertemanan, semangat, atau hal lain yang kamu butuhkan dengan aman dan rahasia.</p>
                    </div>
                    <div class="gw-tile gw-tile-emerald">
                        <h3>3. Pendampingan jangka panjang</h3>
                        <p>Berbeda dengan wali kelas yang biasanya berganti tiap tahun, guru wali mendampingi kamu secara konsisten selama bersekolah di sini.</p>
                    </div>
                    <div class="gw-tile gw-tile-emerald">
                        <h3>4. Terhubung ke dukungan yang tepat</h3>
                        <p>Bila perlu bantuan lebih lanjut, guru wali akan bekerja sama dengan orang tua, wali kelas, guru mapel, atau guru BK.</p>
                    </div>
                </div>

                <div class="gw-spacer-lg">
                    <h3 class="gw-subheading">6 Aspek Pendampingan Menyeluruh yang Kamu Dapatkan</h3>
                    <div class="gw-grid-6">
                        <div class="gw-aspect">Perkembangan Akademik</div>
                        <div class="gw-aspect">Bakat &amp; Minat</div>
                        <div class="gw-aspect">Keterampilan</div>
                        <div class="gw-aspect">Kematangan Sosial-Emosional</div>
                        <div class="gw-aspect">Nilai Spiritualitas</div>
                        <div class="gw-aspect">Karakter</div>
                    </div>
                </div>
            </section>

            <!-- Poin Penting untuk Guru -->
            <section class="gw-card gw-card-amber" data-show="semua guru">
                <div class="gw-section-head">
                    <div class="gw-icon-box gw-icon-amber">
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <div>
                        <h2>Poin Penting untuk Guru</h2>
                        <p class="gw-card-desc">Guru wali bukan tugas tambahan, melainkan bagian dari tugas pokok guru (M4).</p>
                    </div>
                </div>

                <h3 class="gw-subheading">Kedudukan dalam 5 Pilar Tugas Pokok Guru (M1–M5)</h3>
                <div class="gw-grid-5">
                    <div class="gw-m gw-m-1">
                        <div class="gw-m-label">M1</div>
                        <div class="gw-m-text">Merencanakan pembelajaran / pembimbingan</div>
                    </div>
                    <div class="gw-m gw-m-2">
                        <div class="gw-m-label">M2</div>
                        <div class="gw-m-text">Melaksanakan pembelajaran / pembimbingan</div>
                    </div>
                    <div class="gw-m gw-m-3">
                        <div class="gw-m-label">M3</div>
                        <div class="gw-m-text">Menilai hasil pembelajaran / pembimbingan</div>
                    </div>
                    <div class="gw-m gw-m-4">
                        <div class="gw-m-label">M4 · Guru Wali</div>
                        <div class="gw-m-text">Membimbing &amp; melatih murid (bagian tugas pokok)</div>
                    </div>
                    <div class="gw-m gw-m-5">
                        <div class="gw-m-label">M5</div>
                        <div class="gw-m-text">Tugas tambahan (Waka, Kaprog, Perpus, Lab/TeFa, Wali Kelas, dll.)</div>
                    </div>
                </div>
                <p class="gw-card-desc" style="margin-top: 12px;">
                    <strong>Peran Ganda Guru:</strong> (1) mengajar mata pelajaran / layanan BK bagi murid di satuan pendidikan, dan (2) menjadi guru wali bagi sekelompok murid dampingan di luar konteks pembelajaran di kelas.
                </p>

                <div class="gw-grid-2 gw-spacer-lg">
                    <div class="gw-formula">
                        <div class="gw-formula-tag">Formula Pembagian Dampingan</div>
                        <div class="gw-formula-main">Jumlah Murid Dampingan =</div>
                        <div class="gw-formula-eq">Total Murid dalam Satu Angkatan ÷ Total Guru Mata Pelajaran (termasuk Guru BK)</div>
                        <p class="gw-formula-sub">Semakin kecil rasio antara guru wali dan murid dampingan, semakin optimal kualitas pendampingannya.</p>
                    </div>

                    <div class="gw-tile">
                        <h3>Dasar Pertimbangan Pembagian</h3>
                        <ol>
                            <li>Mata pelajaran yang diampu</li>
                            <li>Tugas tambahan</li>
                            <li>Tidak memiliki riwayat kekerasan terhadap anak atau kecenderungan impulsif</li>
                            <li>Tidak pernah terbukti melakukan kekerasan atau perbuatan tercela</li>
                            <li>Tidak sedang menjalani sanksi disiplin / pelanggaran sedang atau berat</li>
                            <li>Penugasan lain</li>
                        </ol>
                    </div>
                </div>

                <div class="gw-grid-3 gw-spacer">
                    <div class="gw-tile gw-tile-blue">
                        <h3>Masa Penugasan</h3>
                        <p>Sejak murid terdaftar hingga lulus, pindah, atau berhenti. Ditinjau setiap tahun ajaran melalui monev kinerja.</p>
                    </div>
                    <div class="gw-tile gw-tile-amber">
                        <h3>Perubahan Penugasan</h3>
                        <ul>
                            <li>Berhalangan tetap (mutasi, pensiun, berhenti, meninggal dunia)</li>
                            <li>Alasan kesehatan / alasan yang dapat dipertanggungjawabkan</li>
                            <li>Ketidaksesuaian signifikan berdasarkan evaluasi kepala sekolah</li>
                        </ul>
                        <p class="gw-note">Ditetapkan lewat SK baru disertai serah terima dokumen.</p>
                    </div>
                    <div class="gw-tile gw-tile-emerald">
                        <h3>Berakhirnya Penugasan</h3>
                        <ul>
                            <li>Murid lulus, pindah, atau berhenti/putus sekolah</li>
                            <li>Guru wali terbukti melanggar kode etik</li>
                            <li>Murid/orang tua keberatan terhadap pendampingan</li>
                            <li>Guru wali tidak lagi bertugas di sekolah</li>
                        </ul>
                        <p class="gw-note">Guru wali menyusun laporan akhir pendampingan.</p>
                    </div>
                </div>
            </section>

            <!-- Perbandingan Peran -->
            <section class="gw-card" data-show="semua siswa guru">
                <h2>Perbandingan Peran: Guru Wali, Wali Kelas, dan Guru BK</h2>
                <p class="gw-card-desc" style="font-style: italic;">Guru wali bukan jabatan struktural baru, melainkan peran fungsional yang melekat pada guru yang sudah ada.</p>

                <div class="gw-table-wrap">
                    <table class="gw-table">
                        <thead>
                            <tr>
                                <th>Aspek</th>
                                <th>Guru Wali</th>
                                <th>Wali Kelas</th>
                                <th>Guru BK</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="gw-col-label">Definisi</td>
                                <td class="gw-col-wali">Guru mata pelajaran, termasuk guru bimbingan dan konseling</td>
                                <td>Guru dengan tugas tambahan mengelola kelas</td>
                                <td>Guru dengan kompetensi khusus dalam bimbingan dan konseling</td>
                            </tr>
                            <tr>
                                <td class="gw-col-label">Tanggung Jawab</td>
                                <td class="gw-col-wali">Membangun kedekatan dengan murid sebagai proses pembimbingan</td>
                                <td>Mengelola administrasi kelas dan perkembangan murid secara umum</td>
                                <td>Memberikan layanan bimbingan dan konseling kepada murid</td>
                            </tr>
                            <tr>
                                <td class="gw-col-label">Hubungan dengan Murid</td>
                                <td class="gw-col-wali">Mendampingi murid mencapai perkembangan akademik, kompetensi, keterampilan, dan karakter</td>
                                <td>Mengelola kelas, menyelenggarakan administrasi kelas, mengelola kemajuan belajar murid</td>
                                <td>Memfasilitasi perkembangan murid dalam mencapai kemandirian dalam kehidupannya</td>
                            </tr>
                            <tr>
                                <td class="gw-col-label">Administrasi Murid</td>
                                <td class="gw-col-wali">Menggunakan data murid dari MPLS atau wakasek kesiswaan untuk kepentingan pendampingan</td>
                                <td>Mengisi buku induk, absensi, rapor, dan data murid</td>
                                <td>Mencatat hasil layanan konseling dan evaluasi perkembangan pribadi murid</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- Ekosistem Sekolah -->
            <section class="gw-card" data-show="semua guru">
                <h2 style="margin-bottom: 14px;">Kedudukan Guru Wali dalam Ekosistem Sekolah</h2>
                <div class="gw-grid-3">
                    <div class="gw-tile">
                        <h3 style="color: #1e3a8a;">Kepala Sekolah</h3>
                        <p>Penanggung jawab tertinggi: menetapkan, membina, dan mengevaluasi kinerja guru wali.</p>
                    </div>
                    <div class="gw-tile">
                        <h3 style="color: #1e3a8a;">Wali Kelas</h3>
                        <p>Fungsi manajerial kelas; berkoordinasi terkait perkembangan akademik murid.</p>
                    </div>
                    <div class="gw-tile">
                        <h3 style="color: #1e3a8a;">Guru BK</h3>
                        <p>Dukungan profesional aspek psikologis; rujukan bila ada indikasi masalah psikososial.</p>
                    </div>
                    <div class="gw-tile">
                        <h3 style="color: #1e3a8a;">Murid</h3>
                        <p>Pusat pendampingan secara personal, berkelanjutan, dan utuh.</p>
                    </div>
                    <div class="gw-tile">
                        <h3 style="color: #1e3a8a;">Orang Tua / Wali</h3>
                        <p>Mitra pengasuhan dan pendampingan murid di lingkungan keluarga.</p>
                    </div>
                    <div class="gw-tile">
                        <h3 style="color: #1e3a8a;">Guru Mata Pelajaran</h3>
                        <p>Berbagi informasi capaian belajar dan kondisi murid.</p>
                    </div>
                </div>
            </section>

            <!-- 7 Langkah Penetapan & Peran Pengawas -->
            <section class="gw-card" data-show="semua guru">
                <h2 style="margin-bottom: 14px;">7 Langkah Penetapan Guru Wali oleh Kepala Sekolah</h2>
                <div class="gw-grid-7">
                    @foreach([
                        ['1', 'Pemetaan', 'Jumlah murid & kebutuhan pendampingan'],
                        ['2', 'Identifikasi', 'Guru sesuai kriteria & persyaratan'],
                        ['3', 'Konfirmasi', 'Rencana penugasan ke calon guru wali'],
                        ['4', 'Pembagian', 'Murid dampingan sesuai rasio ideal'],
                        ['5', 'Pembekalan', 'Teknis oleh sekolah atau dinas'],
                        ['6', 'Penerbitan SK', 'Daftar murid, masa, tugas & koordinator'],
                        ['7', 'Sosialisasi', 'Informasi ke murid & orang tua/wali'],
                    ] as [$no, $title, $desc])
                        <div class="gw-step">
                            <span class="gw-step-num">{{ $no }}</span>
                            <div class="gw-step-title">{{ $title }}</div>
                            <p class="gw-step-desc">{{ $desc }}</p>
                        </div>
                    @endforeach
                </div>

                <div class="gw-grid-2 gw-divider">
                    <div>
                        <h3 class="gw-subheading" style="color: #166534;">Peran Kepala Sekolah</h3>
                        <ul class="gw-list">
                            <li><strong>Perencanaan:</strong> pemetaan jumlah murid, kebutuhan, ketersediaan guru, karakteristik sekolah.</li>
                            <li><strong>Penetapan:</strong> mekanisme jelas &amp; transparan hingga SK; menetapkan koordinator.</li>
                            <li><strong>Pelaksanaan:</strong> waktu, koordinasi, mekanisme rujukan, budaya kerahasiaan.</li>
                            <li><strong>Pembinaan:</strong> arahan, umpan balik, refleksi, diskusi kasus terbatas, pengembangan kompetensi.</li>
                            <li><strong>Monev:</strong> keterlaksanaan, kualitas relasi, tindak lanjut, kolaborasi, kontribusi pada BSAN.</li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="gw-subheading" style="color: #b45309;">Peran Pengawas Sekolah</h3>
                        <ul class="gw-list">
                            <li>Memantau kesiapan sekolah (kebijakan internal, penetapan, pembagian, pembekalan, dokumentasi, monev).</li>
                            <li>Memberi umpan balik kepada kepala sekolah berdasarkan hasil supervisi.</li>
                            <li>Memastikan tidak ada tumpang tindih peran dengan wali kelas dan guru BK.</li>
                            <li>Memfasilitasi berbagi praktik baik, refleksi, dan koordinasi dengan dinas pendidikan.</li>
                        </ul>
                    </div>
                </div>
            </section>

            <!-- Dasar Hukum & Kebijakan BSAN -->
            <section class="gw-card" data-show="semua guru">
                <h2>Dasar Hukum &amp; Kebijakan Kemendikdasmen</h2>
                <p class="gw-card-desc" style="margin-bottom: 14px;">Guru wali bukan program yang berdiri sendiri, melainkan bagian dari penyelenggaraan <strong>Budaya Sekolah Aman dan Nyaman (BSAN)</strong> — Pasal 18.</p>

                <div class="gw-grid-2">
                    <div class="gw-tile">
                        <div style="font-size: 11px; font-weight: 800; color: #1d4ed8; text-transform: uppercase; letter-spacing: 0.04em; margin-bottom: 10px;">1. Pemenuhan Beban Kerja Guru</div>
                        <div style="margin-bottom: 10px;">
                            <div style="font-size: 14px; font-weight: 700; color: #0f172a;">Permendikdasmen Nomor 11 Tahun 2025</div>
                            <p>Landasan utama pengakuan tugas guru wali sebagai bagian dari pemenuhan beban kerja guru.</p>
                        </div>
                        <div>
                            <div style="font-size: 14px; font-weight: 700; color: #0f172a;">Kepmendikdasmen Nomor 221/P/2025</div>
                            <p>Petunjuk teknis yang menguraikan tugas guru wali dalam pemenuhan beban kerja guru.</p>
                        </div>
                    </div>

                    <div class="gw-tile">
                        <div style="font-size: 11px; font-weight: 800; color: #b45309; text-transform: uppercase; letter-spacing: 0.04em; margin-bottom: 10px;">2. Budaya Sekolah Aman dan Nyaman</div>
                        <div style="margin-bottom: 10px;">
                            <div style="font-size: 14px; font-weight: 700; color: #0f172a;">Permendikdasmen Nomor 6 Tahun 2026</div>
                            <p>Menegaskan posisi strategis guru wali melalui pendampingan, deteksi dini, serta pencegahan dan penanganan pelanggaran.</p>
                        </div>
                        <div>
                            <div style="font-size: 14px; font-weight: 700; color: #0f172a;">Kepmendikdasmen Nomor 17 Tahun 2026</div>
                            <p>Pedoman penyelenggaraan yang menjelaskan peran guru wali dalam memperkuat budaya sekolah aman dan nyaman.</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- CTA -->
            <section class="gw-cta">
                <div>
                    <h2>Siap mengisi Survey Pemetaan Guru Wali?</h2>
                    <p>Pilih guru yang membuatmu nyaman bercerita, percaya, dan termotivasi di sekolah.</p>
                </div>
                <a href="{{ route('public.homeroom-survey.landing') }}" class="gw-btn-white">
                    <span>Buka Angket Guru Wali</span>
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                    </svg>
                </a>
            </section>

        </div>
    </main>

    <footer class="gw-footer">
        <p>&copy; {{ date('Y') }} SMK PGRI Blora · Sistem Informasi Manajemen Kurikulum (SIMKUR)</p>
        <p>Disarikan dari Sosialisasi Panduan Guru Wali &amp; Pelatihan Mandiri BSAN — Kemendikdasmen</p>
    </footer>

    <script>
        (function () {
            const buttons = document.querySelectorAll('.gw-tab');
            const sections = document.querySelectorAll('[data-show]');

            function setTab(tab) {
                buttons.forEach((btn) => {
                    btn.classList.remove('active-semua', 'active-siswa', 'active-guru');
                    if (btn.dataset.tab === tab) {
                        btn.classList.add('active-' + tab);
                    }
                });

                sections.forEach((sec) => {
                    const allowed = sec.dataset.show.split(' ');
                    sec.classList.toggle('gw-hidden', !allowed.includes(tab));
                });
            }

            buttons.forEach((btn) => {
                btn.addEventListener('click', () => setTab(btn.dataset.tab));
            });

            setTab('semua');
        })();
    </script>
</body>
</html>
