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

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        [x-cloak] { display: none !important; }
    </style>
    <script src="//unpkg.com/alpinejs" defer></script>
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen" x-data="{ tab: 'semua' }">

    <!-- Top Header -->
    <header class="bg-white/95 backdrop-blur border-b border-slate-200 sticky top-0 z-40">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-3 flex items-center justify-between gap-3">
            <div class="flex items-center gap-2.5 min-w-0">
                <div class="w-9 h-9 rounded-xl bg-blue-600 text-white flex items-center justify-center flex-shrink-0 shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                </div>
                <div class="min-w-0">
                    <div class="text-sm sm:text-base font-bold text-slate-900 truncate">Mengenal Guru Wali</div>
                    <div class="text-xs text-slate-500 truncate">SMK PGRI Blora · SIMKUR</div>
                </div>
            </div>

            <a href="{{ route('public.homeroom-survey.landing') }}"
               class="inline-flex items-center gap-1.5 px-3 sm:px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs sm:text-sm font-semibold rounded-lg transition flex-shrink-0 shadow-sm">
                <span>Isi Angket</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                </svg>
            </a>
        </div>
    </header>

    <main class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-10 space-y-8">

        <!-- Hero Section -->
        <section class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-blue-900 via-blue-800 to-teal-700 text-white p-6 sm:p-10 shadow-lg">
            <div class="relative z-10 max-w-3xl">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 text-blue-100 text-xs font-medium mb-4">
                    Kemendikdasmen · Budaya Sekolah Aman dan Nyaman (BSAN)
                </span>
                <h1 class="text-2xl sm:text-4xl font-extrabold tracking-tight leading-tight">
                    Mengenal <span class="text-amber-300">Guru Wali</span>
                </h1>
                <p class="mt-3 sm:mt-4 text-sm sm:text-base text-blue-50 leading-relaxed">
                    <strong>Guru wali</strong> adalah guru mata pelajaran, termasuk guru bimbingan dan konseling, yang <strong>ditetapkan oleh kepala sekolah</strong> untuk melaksanakan pendampingan murid secara <strong>personal, berkelanjutan, dan utuh</strong>, sejak murid terdaftar hingga menyelesaikan pendidikannya pada satuan pendidikan tersebut.
                </p>
                <div class="mt-5 flex flex-wrap gap-2">
                    <span class="px-3 py-1 rounded-lg bg-white/10 text-xs font-medium">Personal</span>
                    <span class="px-3 py-1 rounded-lg bg-white/10 text-xs font-medium">Berkelanjutan</span>
                    <span class="px-3 py-1 rounded-lg bg-white/10 text-xs font-medium">Utuh &amp; Menyeluruh</span>
                    <span class="px-3 py-1 rounded-lg bg-white/10 text-xs font-medium">Bagian Tugas Pokok</span>
                </div>
            </div>
        </section>

        <!-- Role Switcher Tabs -->
        <div class="bg-white rounded-xl p-1.5 shadow-sm border border-slate-200 flex gap-1 overflow-x-auto">
            <button @click="tab = 'semua'"
                    :class="tab === 'semua' ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100'"
                    class="flex-1 min-w-[110px] px-3 py-2 rounded-lg text-xs sm:text-sm font-semibold transition">
                Semua Ringkasan
            </button>
            <button @click="tab = 'siswa'"
                    :class="tab === 'siswa' ? 'bg-emerald-600 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100'"
                    class="flex-1 min-w-[120px] px-3 py-2 rounded-lg text-xs sm:text-sm font-semibold transition">
                Untuk Siswa Binaan
            </button>
            <button @click="tab = 'guru'"
                    :class="tab === 'guru' ? 'bg-amber-600 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100'"
                    class="flex-1 min-w-[110px] px-3 py-2 rounded-lg text-xs sm:text-sm font-semibold transition">
                Untuk Guru
            </button>
        </div>

        <!-- Filosofi Ki Hadjar Dewantara -->
        <section x-show="tab === 'semua' || tab === 'siswa' || tab === 'guru'" class="bg-white rounded-2xl shadow-sm border border-slate-200 p-5 sm:p-8">
            <div class="mb-5">
                <h2 class="text-lg sm:text-xl font-bold text-slate-900">Filosofi Keberadaan Guru Wali</h2>
                <p class="text-sm text-slate-600 mt-1 italic">
                    Setiap murid adalah pribadi yang unik dan membutuhkan pendampingan yang bersifat personal — sosok "orang tua kedua" di sekolah sekaligus "teman" yang mendukung tumbuh kembangnya.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-5">
                <div class="rounded-xl overflow-hidden border border-teal-800/15">
                    <div class="bg-teal-900 text-white px-4 py-2.5 text-sm font-semibold">Ing Ngarso Sung Tulodo</div>
                    <div class="bg-white px-4 py-4 text-sm text-slate-700 font-medium">Di depan memberi teladan</div>
                </div>
                <div class="rounded-xl overflow-hidden border border-teal-800/15">
                    <div class="bg-teal-900 text-white px-4 py-2.5 text-sm font-semibold">Ing Madyo Mangun Karso</div>
                    <div class="bg-white px-4 py-4 text-sm text-slate-700 font-medium">Di tengah membangun semangat</div>
                </div>
                <div class="rounded-xl overflow-hidden border border-teal-800/15">
                    <div class="bg-teal-900 text-white px-4 py-2.5 text-sm font-semibold">Tut Wuri Handayani</div>
                    <div class="bg-white px-4 py-4 text-sm text-slate-700 font-medium">Di belakang memberi dorongan</div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="rounded-xl bg-sky-50 border border-sky-100 p-4">
                    <h3 class="text-sm font-bold text-sky-950 mb-1">Mendukung, bukan mengambil alih</h3>
                    <p class="text-xs sm:text-sm text-slate-700 leading-relaxed">
                        Guru wali tidak menggantikan peran orang tua, wali kelas, maupun guru BK, melainkan memperkuat peran yang sudah ada melalui kolaborasi dan komunikasi aktif.
                    </p>
                </div>
                <div class="rounded-xl bg-sky-50 border border-sky-100 p-4">
                    <h3 class="text-sm font-bold text-sky-950 mb-1">Sosok yang konsisten</h3>
                    <p class="text-xs sm:text-sm text-slate-700 leading-relaxed">
                        Pembeda utama: dikenal dekat oleh murid sepanjang masa pendidikan di satuan pendidikan (berbeda dari wali kelas yang berganti setiap tahun).
                    </p>
                </div>
                <div class="rounded-xl bg-sky-50 border border-sky-100 p-4">
                    <h3 class="text-sm font-bold text-sky-950 mb-1">Panggilan profesional</h3>
                    <p class="text-xs sm:text-sm text-slate-700 leading-relaxed">
                        Bukan peran administratif semata — menuntut empati, kesabaran, komitmen jangka panjang, dan menjadi pelindung pertama murid.
                    </p>
                </div>
            </div>
        </section>

        <!-- Poin Penting untuk Siswa Binaan -->
        <section x-show="tab === 'semua' || tab === 'siswa'" class="bg-white rounded-2xl shadow-sm border border-emerald-200 p-5 sm:p-8">
            <div class="flex items-center gap-3 mb-5">
                <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-lg sm:text-xl font-bold text-slate-900">Poin Penting untuk Siswa Binaan</h2>
                    <p class="text-xs sm:text-sm text-slate-600">Hal-hal yang perlu dipahami murid saat didampingi oleh Guru Wali.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
                <div class="p-4 rounded-xl bg-emerald-50/70 border border-emerald-100">
                    <h3 class="text-sm font-bold text-emerald-900 mb-1">1. Punya sosok terpercaya di sekolah</h3>
                    <p class="text-xs sm:text-sm text-slate-700">Guru wali adalah orang dewasa terpercaya yang mendampingi kamu dari awal masuk hingga lulus — bukan hanya saat ada masalah.</p>
                </div>
                <div class="p-4 rounded-xl bg-emerald-50/70 border border-emerald-100">
                    <h3 class="text-sm font-bold text-emerald-900 mb-1">2. Tempat bercerita &amp; berdiskusi</h3>
                    <p class="text-xs sm:text-sm text-slate-700">Kamu bisa berbagi cerita soal belajar, bakat/minat, pertemanan, semangat, atau hal lain yang kamu butuhkan dengan aman dan rahasia.</p>
                </div>
                <div class="p-4 rounded-xl bg-emerald-50/70 border border-emerald-100">
                    <h3 class="text-sm font-bold text-emerald-900 mb-1">3. Pendampingan jangka panjang</h3>
                    <p class="text-xs sm:text-sm text-slate-700">Berbeda dengan wali kelas yang biasanya berganti tiap tahun, guru wali mendampingi kamu secara konsisten selama bersekolah di sini.</p>
                </div>
                <div class="p-4 rounded-xl bg-emerald-50/70 border border-emerald-100">
                    <h3 class="text-sm font-bold text-emerald-900 mb-1">4. Terhubung ke dukungan yang tepat</h3>
                    <p class="text-xs sm:text-sm text-slate-700">Bila perlu bantuan lebih lanjut, guru wali akan bekerja sama dengan orang tua, wali kelas, guru mapel, atau guru BK.</p>
                </div>
            </div>

            <div>
                <h3 class="text-sm font-bold text-slate-800 mb-3">6 Aspek Pendampingan Menyeluruh yang Kamu Dapatkan</h3>
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-2.5 text-center">
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 text-xs font-semibold text-slate-700">Perkembangan Akademik</div>
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 text-xs font-semibold text-slate-700">Bakat &amp; Minat</div>
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 text-xs font-semibold text-slate-700">Keterampilan</div>
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 text-xs font-semibold text-slate-700">Kematangan Sosial-Emosional</div>
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 text-xs font-semibold text-slate-700">Nilai Spiritualitas</div>
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 text-xs font-semibold text-slate-700">Karakter</div>
                </div>
            </div>
        </section>

        <!-- Poin Penting untuk Guru -->
        <section x-show="tab === 'semua' || tab === 'guru'" class="bg-white rounded-2xl shadow-sm border border-amber-200 p-5 sm:p-8 space-y-6">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-lg sm:text-xl font-bold text-slate-900">Poin Penting untuk Guru</h2>
                    <p class="text-xs sm:text-sm text-slate-600">Guru wali bukan tugas tambahan, melainkan bagian dari tugas pokok guru (M4).</p>
                </div>
            </div>

            <!-- Tugas Pokok M1-M5 -->
            <div>
                <h3 class="text-sm font-bold text-slate-800 mb-3">Kedudukan dalam 5 Pilar Tugas Pokok Guru (M1–M5)</h3>
                <div class="grid grid-cols-1 sm:grid-cols-5 gap-2.5">
                    <div class="rounded-xl bg-green-700 text-white p-3">
                        <div class="text-xs font-bold opacity-90">M1</div>
                        <div class="text-xs mt-1 leading-snug">Merencanakan pembelajaran / pembimbingan</div>
                    </div>
                    <div class="rounded-xl bg-green-800 text-white p-3">
                        <div class="text-xs font-bold opacity-90">M2</div>
                        <div class="text-xs mt-1 leading-snug">Melaksanakan pembelajaran / pembimbingan</div>
                    </div>
                    <div class="rounded-xl bg-teal-800 text-white p-3">
                        <div class="text-xs font-bold opacity-90">M3</div>
                        <div class="text-xs mt-1 leading-snug">Menilai hasil pembelajaran / pembimbingan</div>
                    </div>
                    <div class="rounded-xl bg-amber-600 text-white p-3 ring-2 ring-amber-300">
                        <div class="text-xs font-bold">M4 · Guru Wali</div>
                        <div class="text-xs mt-1 leading-snug">Membimbing &amp; melatih murid (bagian tugas pokok)</div>
                    </div>
                    <div class="rounded-xl bg-rose-900 text-white p-3">
                        <div class="text-xs font-bold opacity-90">M5</div>
                        <div class="text-xs mt-1 leading-snug">Tugas tambahan (Waka, Kaprog, Perpus, Lab/TeFa, Wali Kelas, dll.)</div>
                    </div>
                </div>
                <p class="mt-3 text-xs sm:text-sm text-slate-600">
                    <strong>Peran Ganda Guru:</strong> (1) mengajar mata pelajaran / layanan BK bagi murid di satuan pendidikan, dan (2) menjadi guru wali bagi sekelompok murid dampingan di luar konteks pembelajaran di kelas.
                </p>
            </div>

            <!-- Formula & Dasar Pertimbangan -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="rounded-xl bg-blue-900 text-white p-5">
                    <div class="text-xs font-semibold text-amber-300 uppercase tracking-wider">Formula Pembagian Dampingan</div>
                    <div class="mt-2 text-sm sm:text-base font-bold">
                        Jumlah Murid Dampingan =
                    </div>
                    <div class="mt-1 text-xs sm:text-sm text-blue-100 border-l-2 border-amber-300 pl-3">
                        Total Murid dalam Satu Angkatan ÷ Total Guru Mata Pelajaran (termasuk Guru BK)
                    </div>
                    <p class="mt-3 text-xs text-blue-200">
                        Semakin kecil rasio antara guru wali dan murid dampingan, semakin optimal kualitas pendampingannya.
                    </p>
                </div>

                <div class="rounded-xl bg-slate-50 border border-slate-200 p-5">
                    <div class="text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">Dasar Pertimbangan Pembagian</div>
                    <ol class="list-decimal list-inside space-y-1 text-xs sm:text-sm text-slate-700">
                        <li>Mata pelajaran yang diampu</li>
                        <li>Tugas tambahan</li>
                        <li>Tidak memiliki riwayat kekerasan terhadap anak atau kecenderungan impulsif</li>
                        <li>Tidak pernah terbukti melakukan kekerasan atau perbuatan tercela</li>
                        <li>Tidak sedang menjalani sanksi disiplin / pelanggaran sedang atau berat</li>
                        <li>Penugasan lain</li>
                    </ol>
                </div>
            </div>

            <!-- Masa, Perubahan, Berakhirnya Penugasan -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="rounded-xl border border-blue-200 bg-blue-50/50 p-4">
                    <h3 class="text-sm font-bold text-blue-900 mb-2">Masa Penugasan</h3>
                    <p class="text-xs sm:text-sm text-slate-700 leading-relaxed">
                        Sejak murid terdaftar hingga lulus, pindah, atau berhenti. Ditinjau setiap tahun ajaran melalui monev kinerja.
                    </p>
                </div>
                <div class="rounded-xl border border-amber-200 bg-amber-50/50 p-4">
                    <h3 class="text-sm font-bold text-amber-900 mb-2">Perubahan Penugasan</h3>
                    <ul class="list-disc list-inside space-y-1 text-xs text-slate-700">
                        <li>Berhalangan tetap (mutasi, pensiun, berhenti, meninggal dunia)</li>
                        <li>Alasan kesehatan / alasan yang dapat dipertanggungjawabkan</li>
                        <li>Ketidaksesuaian signifikan berdasarkan evaluasi kepala sekolah</li>
                    </ul>
                    <p class="mt-2 text-[11px] text-slate-500 italic">Ditetapkan lewat SK baru disertai serah terima dokumen.</p>
                </div>
                <div class="rounded-xl border border-emerald-200 bg-emerald-50/50 p-4">
                    <h3 class="text-sm font-bold text-emerald-900 mb-2">Berakhirnya Penugasan</h3>
                    <ul class="list-disc list-inside space-y-1 text-xs text-slate-700">
                        <li>Murid lulus, pindah, atau berhenti/putus sekolah</li>
                        <li>Guru wali terbukti melanggar kode etik</li>
                        <li>Murid/orang tua keberatan terhadap pendampingan</li>
                        <li>Guru wali tidak lagi bertugas di sekolah</li>
                    </ul>
                    <p class="mt-2 text-[11px] text-slate-500 italic">Guru wali menyusun laporan akhir pendampingan.</p>
                </div>
            </div>
        </section>

        <!-- Perbandingan Peran -->
        <section x-show="tab === 'semua' || tab === 'siswa' || tab === 'guru'" class="bg-white rounded-2xl shadow-sm border border-slate-200 p-5 sm:p-8">
            <h2 class="text-lg sm:text-xl font-bold text-slate-900 mb-1">Perbandingan Peran: Guru Wali, Wali Kelas, dan Guru BK</h2>
            <p class="text-xs sm:text-sm text-slate-600 mb-4 italic">Guru wali bukan jabatan struktural baru, melainkan peran fungsional yang melekat pada guru yang sudah ada.</p>

            <div class="overflow-x-auto -mx-2 px-2">
                <table class="min-w-[640px] w-full text-sm border-collapse">
                    <thead>
                        <tr class="bg-teal-900 text-white text-left">
                            <th class="px-4 py-3 font-semibold rounded-tl-lg">Aspek</th>
                            <th class="px-4 py-3 font-semibold">Guru Wali</th>
                            <th class="px-4 py-3 font-semibold">Wali Kelas</th>
                            <th class="px-4 py-3 font-semibold rounded-tr-lg">Guru BK</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 text-xs sm:text-sm">
                        <tr>
                            <td class="px-4 py-3 font-bold text-slate-800 bg-slate-50">Definisi</td>
                            <td class="px-4 py-3 bg-blue-50/40 text-slate-700">Guru mata pelajaran, termasuk guru bimbingan dan konseling</td>
                            <td class="px-4 py-3 text-slate-700">Guru dengan tugas tambahan mengelola kelas</td>
                            <td class="px-4 py-3 text-slate-700">Guru dengan kompetensi khusus dalam bimbingan dan konseling</td>
                        </tr>
                        <tr>
                            <td class="px-4 py-3 font-bold text-slate-800 bg-slate-50">Tanggung Jawab</td>
                            <td class="px-4 py-3 bg-blue-50/40 text-slate-700">Membangun kedekatan dengan murid sebagai proses pembimbingan</td>
                            <td class="px-4 py-3 text-slate-700">Mengelola administrasi kelas dan perkembangan murid secara umum</td>
                            <td class="px-4 py-3 text-slate-700">Memberikan layanan bimbingan dan konseling kepada murid</td>
                        </tr>
                        <tr>
                            <td class="px-4 py-3 font-bold text-slate-800 bg-slate-50">Hubungan dengan Murid</td>
                            <td class="px-4 py-3 bg-blue-50/40 text-slate-700">Mendampingi murid mencapai perkembangan akademik, kompetensi, keterampilan, dan karakter</td>
                            <td class="px-4 py-3 text-slate-700">Mengelola kelas, menyelenggarakan administrasi kelas, mengelola kemajuan belajar murid</td>
                            <td class="px-4 py-3 text-slate-700">Memfasilitasi perkembangan murid dalam mencapai kemandirian dalam kehidupannya</td>
                        </tr>
                        <tr>
                            <td class="px-4 py-3 font-bold text-slate-800 bg-slate-50">Administrasi Murid</td>
                            <td class="px-4 py-3 bg-blue-50/40 text-slate-700">Menggunakan data murid dari MPLS atau wakasek kesiswaan untuk kepentingan pendampingan</td>
                            <td class="px-4 py-3 text-slate-700">Mengisi buku induk, absensi, rapor, dan data murid</td>
                            <td class="px-4 py-3 text-slate-700">Mencatat hasil layanan konseling dan evaluasi perkembangan pribadi murid</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Ekosistem Sekolah -->
        <section x-show="tab === 'semua' || tab === 'guru'" class="bg-white rounded-2xl shadow-sm border border-slate-200 p-5 sm:p-8">
            <h2 class="text-lg sm:text-xl font-bold text-slate-900 mb-4">Kedudukan Guru Wali dalam Ekosistem Sekolah</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                <div class="rounded-xl border border-slate-200 p-4">
                    <div class="text-sm font-bold text-blue-900 mb-1">Kepala Sekolah</div>
                    <p class="text-xs sm:text-sm text-slate-600">Penanggung jawab tertinggi: menetapkan, membina, dan mengevaluasi kinerja guru wali.</p>
                </div>
                <div class="rounded-xl border border-slate-200 p-4">
                    <div class="text-sm font-bold text-blue-900 mb-1">Wali Kelas</div>
                    <p class="text-xs sm:text-sm text-slate-600">Fungsi manajerial kelas; berkoordinasi terkait perkembangan akademik murid.</p>
                </div>
                <div class="rounded-xl border border-slate-200 p-4">
                    <div class="text-sm font-bold text-blue-900 mb-1">Guru BK</div>
                    <p class="text-xs sm:text-sm text-slate-600">Dukungan profesional aspek psikologis; rujukan bila ada indikasi masalah psikososial.</p>
                </div>
                <div class="rounded-xl border border-slate-200 p-4">
                    <div class="text-sm font-bold text-blue-900 mb-1">Murid</div>
                    <p class="text-xs sm:text-sm text-slate-600">Pusat pendampingan secara personal, berkelanjutan, dan utuh.</p>
                </div>
                <div class="rounded-xl border border-slate-200 p-4">
                    <div class="text-sm font-bold text-blue-900 mb-1">Orang Tua / Wali</div>
                    <p class="text-xs sm:text-sm text-slate-600">Mitra pengasuhan dan pendampingan murid di lingkungan keluarga.</p>
                </div>
                <div class="rounded-xl border border-slate-200 p-4">
                    <div class="text-sm font-bold text-blue-900 mb-1">Guru Mata Pelajaran</div>
                    <p class="text-xs sm:text-sm text-slate-600">Berbagi informasi capaian belajar dan kondisi murid.</p>
                </div>
            </div>
        </section>

        <!-- 7 Langkah Penetapan & Peran Pengawas -->
        <section x-show="tab === 'semua' || tab === 'guru'" class="bg-white rounded-2xl shadow-sm border border-slate-200 p-5 sm:p-8 space-y-6">
            <div>
                <h2 class="text-lg sm:text-xl font-bold text-slate-900 mb-3">7 Langkah Penetapan Guru Wali oleh Kepala Sekolah</h2>
                <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-7 gap-2.5">
                    @foreach([
                        ['1', 'Pemetaan', 'Jumlah murid & kebutuhan pendampingan'],
                        ['2', 'Identifikasi', 'Guru sesuai kriteria & persyaratan'],
                        ['3', 'Konfirmasi', 'Rencana penugasan ke calon guru wali'],
                        ['4', 'Pembagian', 'Murid dampingan sesuai rasio ideal'],
                        ['5', 'Pembekalan', 'Teknis oleh sekolah atau dinas'],
                        ['6', 'Penerbitan SK', 'Daftar murid, masa, tugas & koordinator'],
                        ['7', 'Sosialisasi', 'Informasi ke murid & orang tua/wali'],
                    ] as [$no, $title, $desc])
                        <div class="rounded-xl bg-slate-50 border border-slate-200 p-3">
                            <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-blue-900 text-white text-xs font-bold">{{ $no }}</span>
                            <div class="mt-2 text-xs font-bold text-slate-900">{{ $title }}</div>
                            <p class="mt-1 text-[11px] text-slate-600 leading-snug">{{ $desc }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-2 border-t border-slate-100">
                <div>
                    <h3 class="text-sm font-bold text-green-800 mb-2">Peran Kepala Sekolah</h3>
                    <ul class="space-y-1.5 text-xs sm:text-sm text-slate-700">
                        <li>• <strong>Perencanaan:</strong> pemetaan jumlah murid, kebutuhan, ketersediaan guru, karakteristik sekolah.</li>
                        <li>• <strong>Penetapan:</strong> mekanisme jelas &amp; transparan hingga SK; menetapkan koordinator.</li>
                        <li>• <strong>Pelaksanaan:</strong> waktu, koordinasi, mekanisme rujukan, budaya kerahasiaan.</li>
                        <li>• <strong>Pembinaan:</strong> arahan, umpan balik, refleksi, diskusi kasus terbatas, pengembangan kompetensi.</li>
                        <li>• <strong>Monev:</strong> keterlaksanaan, kualitas relasi, tindak lanjut, kolaborasi, kontribusi pada BSAN.</li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-amber-800 mb-2">Peran Pengawas Sekolah</h3>
                    <ul class="space-y-1.5 text-xs sm:text-sm text-slate-700">
                        <li>• Memantau kesiapan sekolah (kebijakan internal, penetapan, pembagian, pembekalan, dokumentasi, monev).</li>
                        <li>• Memberi umpan balik kepada kepala sekolah berdasarkan hasil supervisi.</li>
                        <li>• Memastikan tidak ada tumpang tindih peran dengan wali kelas dan guru BK.</li>
                        <li>• Memfasilitasi berbagi praktik baik, refleksi, dan koordinasi dengan dinas pendidikan.</li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- Dasar Hukum & Kebijakan BSAN -->
        <section x-show="tab === 'semua' || tab === 'guru'" class="bg-white rounded-2xl shadow-sm border border-slate-200 p-5 sm:p-8">
            <h2 class="text-lg sm:text-xl font-bold text-slate-900 mb-1">Dasar Hukum &amp; Kebijakan Kemendikdasmen</h2>
            <p class="text-xs sm:text-sm text-slate-600 mb-4">Guru wali bukan program yang berdiri sendiri, melainkan bagian dari penyelenggaraan <strong>Budaya Sekolah Aman dan Nyaman (BSAN)</strong> — Pasal 18.</p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="rounded-xl bg-slate-50 border border-slate-200 p-4 space-y-3">
                    <div class="text-xs font-bold text-blue-800 uppercase tracking-wider">1. Pemenuhan Beban Kerja Guru</div>
                    <div>
                        <div class="text-sm font-bold text-slate-900">Permendikdasmen Nomor 11 Tahun 2025</div>
                        <p class="text-xs sm:text-sm text-slate-600">Landasan utama pengakuan tugas guru wali sebagai bagian dari pemenuhan beban kerja guru.</p>
                    </div>
                    <div>
                        <div class="text-sm font-bold text-slate-900">Kepmendikdasmen Nomor 221/P/2025</div>
                        <p class="text-xs sm:text-sm text-slate-600">Petunjuk teknis yang menguraikan tugas guru wali dalam pemenuhan beban kerja guru.</p>
                    </div>
                </div>

                <div class="rounded-xl bg-slate-50 border border-slate-200 p-4 space-y-3">
                    <div class="text-xs font-bold text-amber-800 uppercase tracking-wider">2. Budaya Sekolah Aman dan Nyaman</div>
                    <div>
                        <div class="text-sm font-bold text-slate-900">Permendikdasmen Nomor 6 Tahun 2026</div>
                        <p class="text-xs sm:text-sm text-slate-600">Menegaskan posisi strategis guru wali melalui pendampingan, deteksi dini, serta pencegahan dan penanganan pelanggaran.</p>
                    </div>
                    <div>
                        <div class="text-sm font-bold text-slate-900">Kepmendikdasmen Nomor 17 Tahun 2026</div>
                        <p class="text-xs sm:text-sm text-slate-600">Pedoman penyelenggaraan yang menjelaskan peran guru wali dalam memperkuat budaya sekolah aman dan nyaman.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Call To Action -->
        <section class="rounded-2xl bg-gradient-to-r from-blue-600 to-indigo-700 text-white p-6 sm:p-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 shadow-md">
            <div>
                <h2 class="text-lg sm:text-xl font-bold">Siap mengisi Survey Pemetaan Guru Wali?</h2>
                <p class="text-xs sm:text-sm text-blue-100 mt-1">Pilih guru yang membuatmu nyaman bercerita, percaya, dan termotivasi di sekolah.</p>
            </div>
            <a href="{{ route('public.homeroom-survey.landing') }}"
               class="inline-flex items-center justify-center gap-2 px-5 py-3 bg-white text-blue-700 hover:bg-blue-50 font-bold text-sm rounded-xl transition flex-shrink-0 shadow-sm">
                <span>Buka Angket Guru Wali</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                </svg>
            </a>
        </section>

    </main>

    <footer class="py-8 px-4 text-center text-xs sm:text-sm text-slate-500">
        <p>&copy; {{ date('Y') }} SMK PGRI Blora · Sistem Informasi Manajemen Kurikulum (SIMKUR)</p>
        <p class="mt-1">Disarikan dari Sosialisasi Panduan Guru Wali &amp; Pelatihan Mandiri BSAN — Kemendikdasmen</p>
    </footer>

</body>
</html>
