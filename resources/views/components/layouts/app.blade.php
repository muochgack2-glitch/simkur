<!DOCTYPE html>
<html lang="id" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
    <title>{{ $title ?? 'Dashboard' }} - SIM Kurikulum SMK PGRI Blora</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="64x64" href="{{ asset('favicon-64x64.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('android-chrome-192x192.png') }}">
    <link rel="icon" type="image/png" sizes="512x512" href="{{ asset('android-chrome-512x512.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    
    <style>
        [x-cloak] { display: none !important; }
        /* Force light mode - disable dark mode */
        html.light * {
            color-scheme: light !important;
        }
    </style>
    
    <script>
        // Force light mode on load
        document.documentElement.classList.remove('dark');
        document.documentElement.classList.add('light');
        
        // Override Tailwind dark mode detection
        if (window.matchMedia) {
            window.matchMedia('(prefers-color-scheme: dark)').matches = false;
        }
    </script>
</head>
<body class="bg-gray-50">
    
    <!-- Navigation -->
    <nav class="bg-white shadow-sm border-b border-gray-200" x-data="{ mobileMenuOpen: false }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <!-- Logo & Brand -->
                <div class="flex items-center space-x-8">
                    <div class="flex-shrink-0 flex items-center">
                        @if(file_exists(public_path('images/logo.png')))
                            <img src="{{ asset('images/logo.png') }}" alt="Logo" class="w-8 h-8 object-contain">
                        @elseif(file_exists(public_path('images/logo.jpg')))
                            <img src="{{ asset('images/logo.jpg') }}" alt="Logo" class="w-8 h-8 object-contain">
                        @elseif(file_exists(public_path('images/logo.svg')))
                            <img src="{{ asset('images/logo.svg') }}" alt="Logo" class="w-8 h-8 object-contain">
                        @else
                            <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                            </svg>
                        @endif
                        <div class="ml-2">
                            <div class="text-sm font-bold text-gray-800 leading-tight">SIM Kurikulum</div>
                            <div class="text-xs text-gray-600 leading-tight">SMK PGRI Blora</div>
                        </div>
                    </div>

                    <!-- Main Menu -->
                    <div class="hidden md:flex items-center space-x-1">
                        <!-- Dashboard -->
                        <a href="{{ route('dashboard') }}" class="px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('dashboard') ? 'bg-blue-50 text-blue-700' : 'text-gray-700 hover:bg-gray-100' }} transition">
                            📊 Dashboard
                        </a>

                        @if(auth()->user()->role === 'admin')
                        <a href="{{ route('whatsapp.monitor') }}" class="px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('whatsapp.*') ? 'bg-blue-50 text-blue-700' : 'text-gray-700 hover:bg-gray-100' }} transition">
                            💬 WhatsApp
                        </a>
                        @endif
                        
                        <!-- Kalender Akademik (Dropdown for Admin/Guru) -->
                        @if(auth()->user()->canManageActivities() || auth()->user()->isGuru())
                            <div x-data="{ open: false }" class="relative">
                                <button @click="open = !open" class="px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('activities.*') || request()->routeIs('effective-days.*') || request()->routeIs('academic-years.*') || request()->routeIs('activity-types.*') ? 'bg-blue-50 text-blue-700' : 'text-gray-700 hover:bg-gray-100' }} transition flex items-center">
                                    📅 Kalender Akademik
                                    <svg class="ml-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>
                                <div x-show="open" @click.away="open = false" x-cloak
                                     class="absolute left-0 mt-2 w-56 rounded-lg bg-white shadow-lg ring-1 ring-black ring-opacity-5 z-50">
                                    <div class="py-1">
                                        <a href="{{ route('activities.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                            📆 Kalender Kegiatan
                                        </a>
                                        <a href="{{ route('effective-days.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                            📊 Hari Efektif
                                        </a>
                                        <a href="{{ route('academic-years.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                            📚 Tahun Pelajaran
                                        </a>
                                        <a href="{{ route('activity-types.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                            🏷️ Jenis Kegiatan
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endif
                        
                        <!-- Master Data (Admin & Kepsek) -->
                        @if(auth()->user()->canManageUsers() || auth()->user()->isWakaKurikulum())
                            <div x-data="{ open: false }" class="relative">
                                <button @click="open = !open" class="px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('subjects.*') || request()->routeIs('classes.*') || request()->routeIs('users.*') || request()->routeIs('class-promotion.*') || request()->routeIs('teaching-schedule.*') ? 'bg-blue-50 text-blue-700' : 'text-gray-700 hover:bg-gray-100' }} transition flex items-center">
                                    📂 Master Data
                                    <svg class="ml-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>
                                <div x-show="open" @click.away="open = false" x-cloak
                                     class="absolute left-0 mt-2 w-56 rounded-lg bg-white shadow-lg ring-1 ring-black ring-opacity-5 z-50">
                                    <div class="py-1">
                                        @if(auth()->user()->canManageUsers())
                                            <a href="{{ route('users.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                                👥 Data Pengguna
                                            </a>
                                            <a href="{{ route('users.alumni') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                                👨‍🎓 Alumni
                                            </a>
                                            @if(in_array(auth()->user()->role ?? '', ['admin','kepala_sekolah','waka_kurikulum']))
                                            <a href="{{ route('arsip.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                                &#128230; Arsip Data
                                            </a>
                                            @endif
                                            <a href="{{ route('classes.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                                🏫 Data Kelas
                                            </a>
                                            <a href="{{ route('subjects.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                                📚 Mata Pelajaran
                                            </a>
                                        @endif
                                        @if(auth()->user()->isAdmin() || auth()->user()->isWakaKurikulum() || auth()->user()->isKepalaSekolah())
                                            @if(auth()->user()->canManageUsers())
                                                <hr class="my-1">
                                            @endif
                                            <a href="{{ route('teaching-schedule.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                                📅 Jadwal Mengajar
                                            </a>
                                        @endif
                                        @if(auth()->user()->isAdmin() || auth()->user()->isWakaKurikulum())
                                            <a href="{{ route('class-promotion.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                                🎓 Kenaikan Kelas
                                            </a>
                                            <a href="{{ route('class-promotion.history') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                                📊 Riwayat Kenaikan
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endif
                        
                        <!-- Jurnal Mengajar (Guru, Waka, Kepsek, Admin) -->
                        @if(auth()->user()->isGuru() || auth()->user()->canManageUsers() || auth()->user()->isWakaKurikulum())
                            <a href="{{ route('teaching-journal.index') }}" class="px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('teaching-journal.*') ? 'bg-blue-50 text-blue-700' : 'text-gray-700 hover:bg-gray-100' }} transition">
                                📓 Jurnal Mengajar
                            </a>
                        @endif
                        
                        <!-- PKL Dropdown -->
                        @if(auth()->user()->isGuru() || auth()->user()->canManageUsers() || auth()->user()->isWakaKurikulum() || auth()->user()->isWaliKelas() || (auth()->user()->isSiswa() && (auth()->user()->is_pkl || auth()->user()->isInPklClass())))
                        <div x-data="{ open: false }" class="relative">
                            <button @click="open = !open" class="px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('pkl-learning.*') || request()->routeIs('teaching-schedule.pkl-management') ? 'bg-blue-50 text-blue-700' : 'text-gray-700 hover:bg-gray-100' }} transition flex items-center gap-1">
                                📋 PKL
                                <svg class="w-3 h-3 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </button>
                            <div x-show="open" @click.away="open = false" x-transition class="absolute left-0 mt-1 w-56 bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 py-1 z-50">
                                @if(auth()->user()->isSiswa())
                                    <a href="{{ route('pkl-learning.student.dashboard') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 {{ request()->routeIs('pkl-learning.student.*') ? 'bg-blue-50 text-blue-700 font-medium' : '' }}">📚 Pembelajaran Saya</a>
                                    <a href="{{ route('pkl-field.journal') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 {{ request()->routeIs('pkl-field.journal') ? 'bg-blue-50 text-blue-700 font-medium' : '' }}">📔 Jurnal PKL</a>
                                @else
                                    <a href="{{ route('pkl-learning.dashboard') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 {{ request()->routeIs('pkl-learning.dashboard') || request()->routeIs('pkl-learning.show') || request()->routeIs('pkl-learning.create') || request()->routeIs('pkl-learning.edit') ? 'bg-blue-50 text-blue-700 font-medium' : '' }}">📚 Pembelajaran PKL</a>
                                    @if(auth()->user()->isWaliKelas())
                                    <a href="{{ route('pkl-learning.wali-monitoring') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 {{ request()->routeIs('pkl-learning.wali-monitoring') ? 'bg-blue-50 text-blue-700 font-medium' : '' }}">🎓 Monitoring Kelas Saya</a>
                                @endif
                                @if(in_array(auth()->user()->role, ['admin','kepala_sekolah','waka_kurikulum']))
                                    <a href="{{ route('pkl-learning.periods') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 {{ request()->routeIs('pkl-learning.periods') ? 'bg-blue-50 text-blue-700 font-medium' : '' }}">📅 Periode Pembelajaran</a>
                                    <a href="{{ route('pkl-learning.monitoring') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 {{ request()->routeIs('pkl-learning.monitoring') ? 'bg-blue-50 text-blue-700 font-medium' : '' }}">📊 Monitoring Pembelajaran</a>
                                    <a href="{{ route('teaching-schedule.pkl-management') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 {{ request()->routeIs('teaching-schedule.pkl-management') ? 'bg-blue-50 text-blue-700 font-medium' : '' }}">⚙ Manajemen PKL</a>
                                    <hr class="my-1 border-gray-200">
                                    <p class="px-4 py-1 text-xs font-bold text-gray-400 uppercase">Lapangan</p>
                                    <a href="{{ route('pkl-field.companies') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 {{ request()->routeIs('pkl-field.companies') ? 'bg-blue-50 text-blue-700 font-medium' : '' }}">🏭 DU/DI</a>
                                    <a href="{{ route('pkl-field.placements') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 {{ request()->routeIs('pkl-field.placements') ? 'bg-blue-50 text-blue-700 font-medium' : '' }}">👥 Penempatan</a>
                                    <a href="{{ route('pkl-field.supervisors') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 {{ request()->routeIs('pkl-field.supervisors') ? 'bg-blue-50 text-blue-700 font-medium' : '' }}">👨‍🏫 Pembimbing</a>
                                    <a href="{{ route('pkl-field.assessment-setting') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 {{ request()->routeIs('pkl-field.assessment-setting') ? 'bg-blue-50 text-blue-700 font-medium' : '' }}">⚙️ Setting Penilaian</a>
                                    @endif
                                    {{-- Guru + Admin: Kunjungan, Review Jurnal, Penilaian --}}
                                    @if(in_array(auth()->user()->role, ['guru','admin','kepala_sekolah','waka_kurikulum']))
                                    <a href="{{ route('pkl-field.visits') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 {{ request()->routeIs('pkl-field.visits') ? 'bg-blue-50 text-blue-700 font-medium' : '' }}">📅 Kunjungan</a>
                                    <a href="{{ route('pkl-field.journal-review') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 {{ request()->routeIs('pkl-field.journal-review') ? 'bg-blue-50 text-blue-700 font-medium' : '' }}">📔 Review Jurnal</a>
                                    <a href="{{ route('pkl-field.assessment-grading') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 {{ request()->routeIs('pkl-field.assessment-grading') ? 'bg-blue-50 text-blue-700 font-medium' : '' }}">📊 Penilaian Akhir</a>
                                    @endif
                                @endif
                            </div>
                        </div>
                        @endif
                        
                        <!-- Perangkat Ajar (Guru, Waka, Kepsek, Admin) -->
                        @if(auth()->user()->isGuru() || auth()->user()->canManageUsers() || auth()->user()->isWakaKurikulum())
                            @if(auth()->user()->isWakaKurikulum() || auth()->user()->isAdmin())
                                <!-- Dropdown untuk Admin & Waka (ada Approval & Monitoring) -->
                                <div x-data="{ open: false }" class="relative">
                                    <button @click="open = !open" class="px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('teaching-materials.*') ? 'bg-blue-50 text-blue-700' : 'text-gray-700 hover:bg-gray-100' }} transition flex items-center">
                                        📚 Perangkat Ajar
                                        <svg class="ml-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </button>
                                    <div x-show="open" @click.away="open = false" x-cloak
                                         class="absolute left-0 mt-2 w-56 rounded-lg bg-white shadow-lg ring-1 ring-black ring-opacity-5 z-50">
                                        <div class="py-1">
                                            <a href="{{ route('teaching-materials.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                                📖 Lihat Semua
                                            </a>
                                            <a href="{{ route('teaching-materials.approval') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                                ⏳ Approval
                                            </a>
                                            <a href="{{ route('teaching-materials.monitoring') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                                📊 Monitoring Kelengkapan
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @elseif(auth()->user()->isKepalaSekolah())
                                <!-- Dropdown untuk Kepsek (ada Monitoring) -->
                                <div x-data="{ open: false }" class="relative">
                                    <button @click="open = !open" class="px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('teaching-materials.*') ? 'bg-blue-50 text-blue-700' : 'text-gray-700 hover:bg-gray-100' }} transition flex items-center">
                                        📚 Perangkat Ajar
                                        <svg class="ml-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </button>
                                    <div x-show="open" @click.away="open = false" x-cloak
                                         class="absolute left-0 mt-2 w-56 rounded-lg bg-white shadow-lg ring-1 ring-black ring-opacity-5 z-50">
                                        <div class="py-1">
                                            <a href="{{ route('teaching-materials.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                                📖 Lihat Semua
                                            </a>
                                            <a href="{{ route('teaching-materials.monitoring') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                                📊 Monitoring Kelengkapan
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <!-- Link langsung untuk Guru (tanpa Approval & Monitoring) -->
                                <a href="{{ route('teaching-materials.index') }}" class="px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('teaching-materials.*') ? 'bg-blue-50 text-blue-700' : 'text-gray-700 hover:bg-gray-100' }} transition">
                                    📚 Perangkat Ajar
                                </a>
                            @endif
                        @endif
                        
                        <!-- Asesmen (Dropdown for Admin/Waka/Guru/Kepsek) -->
                        @if(auth()->user()->canManageAssessments() || auth()->user()->canViewAllStudentProfiles() || auth()->user()->isSiswa())
                            <div x-data="{ open: false }" class="relative">
                                <button @click="open = !open" class="px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('assessment.*') || request()->routeIs('student.assessment.*') ? 'bg-blue-50 text-blue-700' : 'text-gray-700 hover:bg-gray-100' }} transition flex items-center">
                                    📝 Asesmen
                                    <svg class="ml-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>
                                <div x-show="open" @click.away="open = false" x-cloak
                                     class="absolute left-0 mt-2 w-64 rounded-xl bg-white shadow-xl ring-1 ring-black ring-opacity-5 z-50 overflow-hidden">

                                    {{-- Siswa --}}
                                    @if(auth()->user()->isSiswa())
                                        <div class="py-1">
                                            <a href="{{ route('student.assessment.index') }}" class="flex items-center gap-2 px-4 py-2 text-sm {{ request()->routeIs('student.assessment.*') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-gray-700 hover:bg-gray-50' }}">
                                                ✍️ Asesmen Saya
                                            </a>
                                            @if(auth()->user()->is_pkl)
                                            <a href="{{ route('pkl-learning.student.dashboard') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                                📚 Pembelajaran PKL
                                            </a>
                                            @endif
                                        </div>
                                    @endif

                                    {{-- Kelompok GURU --}}
                                    @if(auth()->user()->isGuru() || auth()->user()->isAdmin() || auth()->user()->isWakaKurikulum())
                                        <div class="border-t border-gray-100">
                                            <p class="px-4 pt-2 pb-1 text-xs font-semibold text-gray-400 uppercase tracking-wider">Guru</p>
                                            <a href="{{ route('teacher.assessment.index') }}" class="flex items-center gap-2 px-4 py-2 text-sm {{ request()->routeIs('teacher.assessment.index') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-gray-700 hover:bg-gray-50' }}">
                                                📝 Kuis / Soal Guru
                                            </a>
                                            @if(auth()->user()->isActiveHomeroomTeacher())
                                                <a href="{{ route('teacher.assessment.rapor-asts') }}" class="flex items-center gap-2 px-4 py-2 text-sm {{ request()->routeIs('teacher.assessment.rapor-asts') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-gray-700 hover:bg-gray-50' }}">
                                                    📋 Rapor ASTS (Wali Kelas)
                                                </a>
                                            @endif
                                        </div>
                                    @endif

                                    {{-- Kelompok ADMIN --}}
                                    @if(auth()->user()->canManageAssessments() || auth()->user()->isAdmin() || auth()->user()->isWakaKurikulum())
                                        <div class="border-t border-gray-100">
                                            <p class="px-4 pt-2 pb-1 text-xs font-semibold text-gray-400 uppercase tracking-wider">Admin</p>
                                            @if(auth()->user()->canManageAssessments())
                                                <a href="{{ route('assessment.index') }}" class="flex items-center gap-2 px-4 py-2 text-sm {{ request()->routeIs('assessment.index') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-gray-700 hover:bg-gray-50' }}">
                                                    🧠 Asesmen Gaya Belajar
                                                </a>
                                            @endif
                                            @if(auth()->user()->isAdmin() || auth()->user()->isWakaKurikulum())
                                                <a href="{{ route('assessment-labels.index') }}" class="flex items-center gap-2 px-4 py-2 text-sm {{ request()->routeIs('assessment-labels.*') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-gray-700 hover:bg-gray-50' }}">
                                                    🏷️ Jenis Asesmen
                                                </a>
                                                <a href="{{ route('admin.asts-monitoring.index') }}" class="flex items-center gap-2 px-4 py-2 text-sm {{ request()->routeIs('admin.asts-monitoring.*') ? 'bg-indigo-50 text-indigo-700 font-medium' : 'text-gray-700 hover:bg-gray-50' }}">
                                                    📊 Monitoring Jadwal ASTS
                                                </a>
                                                <a href="{{ route('admin.rapor-asts.index') }}" class="flex items-center gap-2 px-4 py-2 text-sm {{ request()->routeIs('admin.rapor-asts.*') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-gray-700 hover:bg-gray-50' }}">
                                                    📜 Rapor ASTS (Admin)
                                                </a>
                                            @endif
                                            @if(auth()->user()->canViewAllStudentProfiles())
                                                <a href="{{ route('assessment.class-report') }}" class="flex items-center gap-2 px-4 py-2 text-sm {{ request()->routeIs('assessment.class-report') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-gray-700 hover:bg-gray-50' }}">
                                                    📈 Profil Belajar Siswa
                                                </a>
                                            @endif
                                        </div>
                                    @endif

                                    <div class="h-1"></div>
                                </div>
                            </div>
                        @endif
                        
                        <!-- Guru Wali (Combined Menu for Guru, Waka, Kepsek, Admin) -->
                        @if(auth()->user()->isGuru() || auth()->user()->isAdmin() || auth()->user()->isWakaKurikulum() || auth()->user()->isKepalaSekolah())
                            @php
                                $activeHomeroomSurveyPeriod = \App\Models\HomeroomSurveyPeriod::where('is_active', true)->first();
                            @endphp
                            <div x-data="{ open: false }" class="relative">
                                <button @click="open = !open" class="px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('homeroom-survey.*') || request()->routeIs('guru-wali.*') ? 'bg-blue-50 text-blue-700' : 'text-gray-700 hover:bg-gray-100' }} transition flex items-center">
                                    📋 Guru Wali
                                    <svg class="ml-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>
                                <div x-show="open" @click.away="open = false" x-cloak
                                     class="absolute left-0 mt-2 w-64 rounded-xl bg-white shadow-xl ring-1 ring-black ring-opacity-5 z-50 overflow-hidden">
                                    <div class="py-1">
                                        <p class="px-4 pt-2 pb-1 text-xs font-semibold text-gray-400 uppercase tracking-wider">Pendampingan</p>
                                        <a href="{{ route('guru-wali.administration') }}" class="block px-4 py-2 text-sm {{ request()->routeIs('guru-wali.administration') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-gray-700 hover:bg-gray-100' }}">
                                            📂 Pusat Administrasi
                                        </a>
                                        <a href="{{ route('guru-wali.students') }}" class="block px-4 py-2 text-sm {{ request()->routeIs('guru-wali.students') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-gray-700 hover:bg-gray-100' }}">
                                            👥 Binaan Saya
                                        </a>
                                        <a href="{{ route('guru-wali.journals') }}" class="block px-4 py-2 text-sm {{ request()->routeIs('guru-wali.journals*') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-gray-700 hover:bg-gray-100' }}">
                                            📝 Jurnal Pertemuan
                                        </a>
                                        <a href="{{ route('guru-wali.progress') }}" class="block px-4 py-2 text-sm {{ request()->routeIs('guru-wali.progress') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-gray-700 hover:bg-gray-100' }}">
                                            📊 Perkembangan &amp; Tindak Lanjut
                                        </a>
                                        <a href="{{ route('public.guru-wali.info') }}" target="_blank" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                            ℹ️ Mengenal Guru Wali
                                        </a>

                                        @if(auth()->user()->isAdmin() || auth()->user()->isWakaKurikulum() || auth()->user()->isKepalaSekolah())
                                            <hr class="my-1 border-gray-200">
                                            <p class="px-4 pt-1 pb-1 text-xs font-semibold text-gray-400 uppercase tracking-wider">Admin &amp; Monev</p>
                                            <a href="{{ route('guru-wali.monev') }}" class="block px-4 py-2 text-sm {{ request()->routeIs('guru-wali.monev*') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-gray-700 hover:bg-gray-100' }}">
                                                🗂️ Monev Guru Wali
                                            </a>
                                        @endif

                                        @if(auth()->user()->isAdmin() || auth()->user()->isWakaKurikulum())
                                            <a href="{{ route('homeroom-survey.admin.periods.index') }}" class="block px-4 py-2 text-sm {{ request()->routeIs('homeroom-survey.admin.periods.*') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-gray-700 hover:bg-gray-100' }}">
                                                📅 Kelola Periode &amp; SK
                                            </a>
                                            <a href="{{ route('homeroom-survey.admin.questions.settings') }}" class="block px-4 py-2 text-sm {{ request()->routeIs('homeroom-survey.admin.questions.*') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-gray-700 hover:bg-gray-100' }}">
                                                ⚙️ Pengaturan Pertanyaan
                                            </a>
                                            @if($activeHomeroomSurveyPeriod)
                                                <a href="{{ route('homeroom-survey.admin.monitoring.responders', $activeHomeroomSurveyPeriod->id) }}" class="block px-4 py-2 text-sm {{ request()->routeIs('homeroom-survey.admin.monitoring.responders') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-gray-700 hover:bg-gray-100' }}">
                                                    👥 Monitoring Responden
                                                </a>
                                                <a href="{{ route('homeroom-survey.admin.monitoring.results', $activeHomeroomSurveyPeriod->id) }}" class="block px-4 py-2 text-sm {{ request()->routeIs('homeroom-survey.admin.monitoring.results') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-gray-700 hover:bg-gray-100' }}">
                                                    📊 Hasil &amp; Penetapan
                                                </a>
                                            @endif
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- Pengaturan (Admin only) -->
                        @if(auth()->user()->isAdmin())
                            <div x-data="{ open: false }" class="relative">
                                <button @click="open = !open" class="px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('settings.*') ? 'bg-blue-50 text-blue-700' : 'text-gray-700 hover:bg-gray-100' }} transition flex items-center">
                                    ⚙️ Pengaturan
                                    <svg class="ml-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>
                                <div x-show="open" @click.away="open = false" x-cloak
                                     class="absolute left-0 mt-2 w-56 rounded-lg bg-white shadow-lg ring-1 ring-black ring-opacity-5 z-50">
                                    <div class="py-1">
                                        <a href="{{ route('settings.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                            🏫 Pengaturan Umum
                                        </a>
                                        <a href="{{ route('settings.time-slots') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                            ⏰ Jam Mengajar
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Right Navigation -->
                <div class="flex items-center space-x-4">
                    <!-- Mobile Menu Button (ONLY visible on mobile, hidden on md and up) -->
                    <button @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden p-2 rounded-lg text-gray-600 hover:bg-gray-100 transition">
                        <svg x-show="!mobileMenuOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                        <svg x-show="mobileMenuOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display: none;">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                    


                    <!-- Dropdown Menu -->
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open" class="flex items-center space-x-2 p-2 rounded-lg hover:bg-gray-100 transition">
                            <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center text-white font-bold">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                            <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>

                        <!-- Dropdown Menu -->
                        <div x-show="open" @click.away="open = false" 
                             x-transition:enter="transition ease-out duration-100"
                             x-transition:enter-start="transform opacity-0 scale-95"
                             x-transition:enter-end="transform opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-75"
                             x-transition:leave-start="transform opacity-100 scale-100"
                             x-transition:leave-end="transform opacity-0 scale-95"
                             class="absolute right-0 mt-2 w-64 bg-white rounded-lg shadow-lg py-1 z-50 border border-gray-200"
                             style="display: none;">
                            
                            {{-- Header: Nama & Role --}}
                            <div class="px-4 py-3 border-b border-gray-100">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center text-white font-bold text-sm flex-shrink-0">
                                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-sm font-semibold text-gray-900 leading-snug">{{ auth()->user()->name }}</p>
                                        <p class="text-xs text-gray-500 capitalize">{{ str_replace('_', ' ', auth()->user()->role) }}</p>
                                    </div>
                                </div>
                            </div>

                            <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                <span class="flex items-center">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                    Edit Profil
                                </span>
                            </a>
                            <a href="{{ route('profile.change-password') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                <span class="flex items-center">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path>
                                    </svg>
                                    Ganti Password
                                </span>
                            </a>
                            
                            <hr class="my-1">
                            
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                                    <span class="flex items-center">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                        </svg>
                                        Logout
                                    </span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Mobile Menu -->
            <div x-show="mobileMenuOpen" 
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 -translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 -translate-y-2"
                 class="md:hidden pb-4"
                 style="display: none;">
                <div class="space-y-1">
                    <!-- Dashboard -->
                    <a href="{{ route('dashboard') }}" class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('dashboard') ? 'bg-blue-50 text-blue-700' : 'text-gray-700 hover:bg-gray-100' }}">
                        📊 Dashboard
                    </a>
                    
                    <!-- Kalender Akademik -->
                    @if(auth()->user()->canManageActivities() || auth()->user()->isGuru())
                        <div x-data="{ open: false }">
                            <button @click="open = !open" class="flex items-center justify-between w-full px-3 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-100 rounded-lg transition">
                                <span>📅 Kalender Akademik</span>
                                <svg :class="open && 'rotate-180'" class="w-4 h-4 text-gray-400 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </button>
                            <div x-show="open" x-cloak class="border-l-2 border-gray-200 pl-2 ml-2 space-y-1 mt-1">
                            <a href="{{ route('activities.index') }}" class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-lg">
                                📆 Kalender Kegiatan
                            </a>
                            <a href="{{ route('effective-days.index') }}" class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-lg">
                                📊 Hari Efektif
                            </a>
                            <a href="{{ route('academic-years.index') }}" class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-lg">
                                📚 Tahun Pelajaran
                            </a>
                            <a href="{{ route('activity-types.index') }}" class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-lg">
                                🏷️ Jenis Kegiatan
                            </a>
                            </div>
                        </div>
                    @endif
                    
                    <!-- Master Data -->
                    @if(auth()->user()->canManageUsers() || auth()->user()->isWakaKurikulum())
                        <div x-data="{ open: false }">
                            <button @click="open = !open" class="flex items-center justify-between w-full px-3 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-100 rounded-lg transition">
                                <span>📂 Master Data</span>
                                <svg :class="open && 'rotate-180'" class="w-4 h-4 text-gray-400 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </button>
                            <div x-show="open" x-cloak class="border-l-2 border-gray-200 pl-2 ml-2 space-y-1 mt-1">
                            @if(auth()->user()->canManageUsers())
                                <a href="{{ route('users.index') }}" class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-lg">
                                    👥 Data Pengguna
                                </a>
                                <a href="{{ route('users.alumni') }}" class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-lg">
                                    👨‍🎓 Alumni
                                </a>
                                <a href="{{ route('classes.index') }}" class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-lg">
                                    🏫 Data Kelas
                                </a>
                                <a href="{{ route('subjects.index') }}" class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-lg">
                                    📚 Mata Pelajaran
                                @if(in_array(auth()->user()->role ?? '', ['admin','kepala_sekolah','waka_kurikulum']))
                                <a href="{{ route('arsip.index') }}" class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-lg">
                                    &#128230; Arsip Data
                                </a>
                                @endif
                                </a>
                            @endif
                            @if(auth()->user()->isAdmin() || auth()->user()->isWakaKurikulum() || auth()->user()->isKepalaSekolah())
                                <a href="{{ route('teaching-schedule.index') }}" class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-lg">
                                    📅 Jadwal Mengajar
                                </a>
                            @endif
                            @if(auth()->user()->isAdmin() || auth()->user()->isWakaKurikulum())
                                <a href="{{ route('class-promotion.index') }}" class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-lg">
                                    🎓 Kenaikan Kelas
                                </a>
                                <a href="{{ route('class-promotion.history') }}" class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-lg">
                                    📊 Riwayat Kenaikan
                                </a>
                            @endif
                            </div>
                        </div>
                        </div>
                    @endif
                    
                    <!-- Jurnal Mengajar -->
                    @if(auth()->user()->isGuru() || auth()->user()->canManageUsers() || auth()->user()->isWakaKurikulum())
                        <a href="{{ route('teaching-journal.index') }}" class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('teaching-journal.*') ? 'bg-blue-50 text-blue-700' : 'text-gray-700 hover:bg-gray-100' }}">
                            📓 Jurnal Mengajar
                        </a>
                    @endif
                    
                    
                    <!-- PKL (Mobile) -->
                    @if(auth()->user()->isSiswa() && (auth()->user()->is_pkl || auth()->user()->isInPklClass()))
                        <div x-data="{ open: false }">
                            <button @click="open = !open" class="flex items-center justify-between w-full px-3 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-100 rounded-lg transition">
                                <span>📋 PKL</span>
                                <svg :class="open && 'rotate-180'" class="w-4 h-4 text-gray-400 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </button>
                            <div x-show="open" x-cloak class="border-l-2 border-gray-200 pl-2 ml-2 space-y-1 mt-1">
                                <a href="{{ route('pkl-learning.student.dashboard') }}" class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-lg">📚 Pembelajaran Saya</a>
                                <a href="{{ route('pkl-field.journal') }}" class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-lg">📖 Jurnal PKL</a>
                            </div>
                        </div>
                    @endif
                    @if(in_array(auth()->user()->role, ['guru','admin','kepala_sekolah','waka_kurikulum']))
                        <div x-data="{ open: false }">
                            <button @click="open = !open" class="flex items-center justify-between w-full px-3 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-100 rounded-lg transition">
                                <span>📋 PKL</span>
                                <svg :class="open && 'rotate-180'" class="w-4 h-4 text-gray-400 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </button>
                            <div x-show="open" x-cloak class="border-l-2 border-gray-200 pl-2 ml-2 space-y-1 mt-1">
                                <a href="{{ route('pkl-learning.dashboard') }}" class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-lg">📚 Pembelajaran PKL</a>
                                @if(auth()->user()->isWaliKelas())
                                <a href="{{ route('pkl-learning.wali-monitoring') }}" class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-lg">🏫 Monitoring Kelas Saya</a>
                                @endif
                                @if(in_array(auth()->user()->role, ['admin','kepala_sekolah','waka_kurikulum']))
                                <a href="{{ route('pkl-learning.periods') }}" class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-lg">📅 Periode Pembelajaran</a>
                                <a href="{{ route('pkl-learning.monitoring') }}" class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-lg">📊 Monitoring Pembelajaran</a>
                                <a href="{{ route('teaching-schedule.pkl-management') }}" class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-lg">⚙️ Manajemen PKL</a>
                                <div class="border-t border-gray-200 my-1"></div>
                                <p class="px-3 py-1 text-xs font-bold text-gray-400 uppercase">Lapangan</p>
                                <a href="{{ route('pkl-field.companies') }}" class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-lg">🏭 DU/DI</a>
                                <a href="{{ route('pkl-field.placements') }}" class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-lg">👥 Penempatan</a>
                                <a href="{{ route('pkl-field.supervisors') }}" class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-lg">👨‍🏫 Pembimbing</a>
                                <a href="{{ route('pkl-field.assessment-setting') }}" class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-lg">⚙️ Setting Penilaian</a>
                                @endif
                                <a href="{{ route('pkl-field.visits') }}" class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-lg">📅 Kunjungan</a>
                                <a href="{{ route('pkl-field.journal-review') }}" class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-lg">📖 Review Jurnal</a>
                                <a href="{{ route('pkl-field.assessment-grading') }}" class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-lg">📊 Penilaian Akhir</a>
                            </div>
                        </div>
                    @endif
                    <!-- Perangkat Ajar -->
                    @if(auth()->user()->isGuru() || auth()->user()->canManageUsers() || auth()->user()->isWakaKurikulum())
                        @if(auth()->user()->isWakaKurikulum() || auth()->user()->isAdmin())
                            <!-- Dropdown untuk Admin & Waka (ada Approval & Monitoring) -->
                            <div x-data="{ open: false }">
                                <button @click="open = !open" class="flex items-center justify-between w-full px-3 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-100 rounded-lg transition">
                                    <span>📚 Perangkat Ajar</span>
                                    <svg :class="open && 'rotate-180'" class="w-4 h-4 text-gray-400 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                </button>
                                <div x-show="open" x-cloak class="border-l-2 border-gray-200 pl-2 ml-2 space-y-1 mt-1">
                                <a href="{{ route('teaching-materials.index') }}" class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-lg">
                                    📖 Lihat Semua
                                </a>
                                <a href="{{ route('teaching-materials.approval') }}" class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-lg">
                                    ⏳ Approval
                                </a>
                                <a href="{{ route('teaching-materials.monitoring') }}" class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-lg">
                                    📊 Monitoring Kelengkapan
                                </a>
                            </div>
                            </div>
                        @elseif(auth()->user()->isKepalaSekolah())
                            <!-- Dropdown untuk Kepsek (ada Monitoring) -->
                            <div x-data="{ open: false }">
                                <button @click="open = !open" class="flex items-center justify-between w-full px-3 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-100 rounded-lg transition">
                                    <span>📚 Perangkat Ajar</span>
                                    <svg :class="open && 'rotate-180'" class="w-4 h-4 text-gray-400 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                </button>
                                <div x-show="open" x-cloak class="border-l-2 border-gray-200 pl-2 ml-2 space-y-1 mt-1">
                                <a href="{{ route('teaching-materials.index') }}" class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-lg">
                                    📖 Lihat Semua
                                </a>
                                <a href="{{ route('teaching-materials.monitoring') }}" class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-lg">
                                    📊 Monitoring Kelengkapan
                                </a>
                            </div>
                            </div>
                        @else
                            <!-- Link langsung untuk Guru (tanpa Approval & Monitoring) -->
                            <a href="{{ route('teaching-materials.index') }}" class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('teaching-materials.*') ? 'bg-blue-50 text-blue-700' : 'text-gray-700 hover:bg-gray-100' }}">
                                📚 Perangkat Ajar
                            </a>
                        @endif
                    @endif
                    
                    <!-- Asesmen -->
                    @if(auth()->user()->canManageAssessments() || auth()->user()->canViewAllStudentProfiles() || auth()->user()->isSiswa())
                        <div x-data="{ open: false }">
                            <button @click="open = !open" class="flex items-center justify-between w-full px-3 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-100 rounded-lg transition">
                                <span>📝 Asesmen</span>
                                <svg :class="open && 'rotate-180'" class="w-4 h-4 text-gray-400 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </button>
                            <div x-show="open" class="border-l-2 border-gray-200 pl-2 ml-2 mt-1">

                                {{-- Siswa --}}
                                @if(auth()->user()->isSiswa())
                                    <div class="space-y-1 py-1">
                                        <a href="{{ route('student.assessment.index') }}" class="block px-3 py-2 text-sm rounded-lg {{ request()->routeIs('student.assessment.*') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-gray-700 hover:bg-gray-100' }}">
                                            ✍️ Asesmen Saya
                                        </a>
                                        @if(auth()->user()->is_pkl)
                                        <a href="{{ route('pkl-learning.student.dashboard') }}" class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-lg">
                                            📚 Pembelajaran PKL
                                        </a>
                                        @endif
                                    </div>
                                @endif

                                {{-- Kelompok GURU --}}
                                @if(auth()->user()->isGuru() || auth()->user()->isAdmin() || auth()->user()->isWakaKurikulum())
                                    <p class="px-3 pt-2 pb-0.5 text-xs font-semibold text-gray-400 uppercase tracking-wider">Guru</p>
                                    <div class="space-y-1">
                                        <a href="{{ route('teacher.assessment.index') }}" class="block px-3 py-2 text-sm rounded-lg {{ request()->routeIs('teacher.assessment.index') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-gray-700 hover:bg-gray-100' }}">
                                            📝 Kuis / Soal Guru
                                        </a>
                                        @if(auth()->user()->isActiveHomeroomTeacher())
                                            <a href="{{ route('teacher.assessment.rapor-asts') }}" class="block px-3 py-2 text-sm rounded-lg {{ request()->routeIs('teacher.assessment.rapor-asts') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-gray-700 hover:bg-gray-100' }}">
                                                📋 Rapor ASTS (Wali Kelas)
                                            </a>
                                        @endif
                                    </div>
                                @endif

                                {{-- Kelompok ADMIN --}}
                                @if(auth()->user()->canManageAssessments() || auth()->user()->isAdmin() || auth()->user()->isWakaKurikulum())
                                    <p class="px-3 pt-2 pb-0.5 text-xs font-semibold text-gray-400 uppercase tracking-wider">Admin</p>
                                    <div class="space-y-1 pb-1">
                                        @if(auth()->user()->canManageAssessments())
                                            <a href="{{ route('assessment.index') }}" class="block px-3 py-2 text-sm rounded-lg {{ request()->routeIs('assessment.index') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-gray-700 hover:bg-gray-100' }}">
                                                🧠 Asesmen Gaya Belajar
                                            </a>
                                        @endif
                                        @if(auth()->user()->isAdmin() || auth()->user()->isWakaKurikulum())
                                            <a href="{{ route('assessment-labels.index') }}" class="block px-3 py-2 text-sm rounded-lg {{ request()->routeIs('assessment-labels.*') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-gray-700 hover:bg-gray-100' }}">
                                                🏷️ Jenis Asesmen
                                            </a>
                                            <a href="{{ route('admin.asts-monitoring.index') }}" class="flex items-center gap-2 px-4 py-2 text-sm {{ request()->routeIs('admin.asts-monitoring.*') ? 'bg-indigo-50 text-indigo-700 font-medium' : 'text-gray-700 hover:bg-gray-50' }}">
                                                    📊 Monitoring Jadwal ASTS
                                                </a>
                                                <a href="{{ route('admin.rapor-asts.index') }}" class="block px-3 py-2 text-sm rounded-lg {{ request()->routeIs('admin.rapor-asts.*') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-gray-700 hover:bg-gray-100' }}">
                                                📜 Rapor ASTS (Admin)
                                            </a>
                                        @endif
                                        @if(auth()->user()->canViewAllStudentProfiles())
                                            <a href="{{ route('assessment.class-report') }}" class="block px-3 py-2 text-sm rounded-lg {{ request()->routeIs('assessment.class-report') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-gray-700 hover:bg-gray-100' }}">
                                                📈 Profil Belajar Siswa
                                            </a>
                                        @endif
                                    </div>
                                @endif

                            </div>
                    @endif
                    
                    <!-- Guru Wali (Combined Mobile Menu) -->
                    @if(auth()->user()->isGuru() || auth()->user()->isAdmin() || auth()->user()->isWakaKurikulum() || auth()->user()->isKepalaSekolah())
                        @php
                            $activeHomeroomSurveyPeriodMobile = \App\Models\HomeroomSurveyPeriod::where('is_active', true)->first();
                        @endphp
                        <div x-data="{ open: false }">
                            <button @click="open = !open" class="flex items-center justify-between w-full px-3 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-100 rounded-lg transition">
                                <span>📋 Guru Wali</span>
                                <svg :class="open && 'rotate-180'" class="w-4 h-4 text-gray-400 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </button>
                            <div x-show="open" class="border-l-2 border-gray-200 pl-2 ml-2 space-y-1 mt-1">
                                <a href="{{ route('guru-wali.administration') }}" class="block px-3 py-2 text-sm rounded-lg {{ request()->routeIs('guru-wali.administration') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-gray-700 hover:bg-gray-100' }}">
                                    📂 Pusat Administrasi
                                </a>
                                <a href="{{ route('guru-wali.students') }}" class="block px-3 py-2 text-sm rounded-lg {{ request()->routeIs('guru-wali.students') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-gray-700 hover:bg-gray-100' }}">
                                    👥 Binaan Saya
                                </a>
                                <a href="{{ route('guru-wali.journals') }}" class="block px-3 py-2 text-sm rounded-lg {{ request()->routeIs('guru-wali.journals*') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-gray-700 hover:bg-gray-100' }}">
                                    📝 Jurnal Pertemuan
                                </a>
                                <a href="{{ route('guru-wali.progress') }}" class="block px-3 py-2 text-sm rounded-lg {{ request()->routeIs('guru-wali.progress') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-gray-700 hover:bg-gray-100' }}">
                                    📊 Perkembangan &amp; Tindak Lanjut
                                </a>
                                <a href="{{ route('public.guru-wali.info') }}" target="_blank" class="block px-3 py-2 text-sm rounded-lg text-gray-700 hover:bg-gray-100">
                                    ℹ️ Mengenal Guru Wali
                                </a>
                                @if(auth()->user()->isAdmin() || auth()->user()->isWakaKurikulum() || auth()->user()->isKepalaSekolah())
                                    <a href="{{ route('guru-wali.monev') }}" class="block px-3 py-2 text-sm rounded-lg {{ request()->routeIs('guru-wali.monev*') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-gray-700 hover:bg-gray-100' }}">
                                        🗂️ Monev Guru Wali
                                    </a>
                                @endif
                                @if(auth()->user()->isAdmin() || auth()->user()->isWakaKurikulum())
                                    <a href="{{ route('homeroom-survey.admin.periods.index') }}" class="block px-3 py-2 text-sm rounded-lg {{ request()->routeIs('homeroom-survey.admin.periods.*') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-gray-700 hover:bg-gray-100' }}">
                                        📅 Kelola Periode &amp; SK
                                    </a>
                                    <a href="{{ route('homeroom-survey.admin.questions.settings') }}" class="block px-3 py-2 text-sm rounded-lg {{ request()->routeIs('homeroom-survey.admin.questions.*') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-gray-700 hover:bg-gray-100' }}">
                                        ⚙️ Pengaturan Pertanyaan
                                    </a>
                                    @if($activeHomeroomSurveyPeriodMobile)
                                        <a href="{{ route('homeroom-survey.admin.monitoring.responders', $activeHomeroomSurveyPeriodMobile->id) }}" class="block px-3 py-2 text-sm rounded-lg {{ request()->routeIs('homeroom-survey.admin.monitoring.responders') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-gray-700 hover:bg-gray-100' }}">
                                            👥 Monitoring Responden
                                        </a>
                                        <a href="{{ route('homeroom-survey.admin.monitoring.results', $activeHomeroomSurveyPeriodMobile->id) }}" class="block px-3 py-2 text-sm rounded-lg {{ request()->routeIs('homeroom-survey.admin.monitoring.results') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-gray-700 hover:bg-gray-100' }}">
                                            📊 Hasil &amp; Penetapan
                                        </a>
                                    @endif
                                @endif
                            </div>
                        </div>
                    @endif

                    <!-- Pengaturan -->
                    @if(auth()->user()->isAdmin())
                        <div x-data="{ open: false }">
                            <button @click="open = !open" class="flex items-center justify-between w-full px-3 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-100 rounded-lg transition">
                                <span>⚙️ Pengaturan</span>
                                <svg :class="open && 'rotate-180'" class="w-4 h-4 text-gray-400 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </button>
                            <div x-show="open" class="border-l-2 border-gray-200 pl-2 ml-2 space-y-1 mt-1">
                            <a href="{{ route('settings.index') }}" class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-lg">
                                🏫 Pengaturan Umum
                            </a>
                            <a href="{{ route('settings.time-slots') }}" class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-lg">
                                ⏰ Jam Mengajar
                            </a>
                        </div>
                    @endif
                    
                    <!-- WhatsApp Gateway (Mobile) -->
                    @if(auth()->user()->role === 'admin')
                    <a href="{{ route('whatsapp.monitor') }}" class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('whatsapp.*') ? 'bg-blue-50 text-blue-700' : 'text-gray-700 hover:bg-gray-100' }}">
                        💬 WhatsApp Gateway
                    </a>
                    @endif
                    
                    <!-- User Actions -->
                    <div class="border-t border-gray-200 pt-2 mt-2">
                        <a href="{{ route('profile.edit') }}" class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-lg">
                            👤 Edit Profil
                        </a>
                        <a href="{{ route('profile.change-password') }}" class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-lg">
                            🔑 Ganti Password
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full text-left px-3 py-2 text-sm text-red-600 hover:bg-red-50 rounded-lg">
                                🚪 Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Flash Messages -->
        @if (session('success'))
            <div class="mb-4 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-4 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg">
                {{ session('error') }}
            </div>
        @endif

        {{ $slot }}
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-200 mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <div class="text-center md:text-left mb-4 md:mb-0">
                    <p class="text-sm text-gray-600">
                        © {{ date('Y') }} <span class="font-semibold">SMK PGRI Blora</span>
                    </p>
                    <p class="text-xs text-gray-500 mt-1">
                        Sistem Informasi Manajemen Kurikulum
                    </p>
                </div>
                <div class="text-center md:text-right">
                    <p class="text-xs text-gray-500">
                        Versi 2.0 • Jurusan: MPLB • AKL • BUSANA
                    </p>
                </div>
            </div>
        </div>
    </footer>

    @livewireScripts
</body>
</html>