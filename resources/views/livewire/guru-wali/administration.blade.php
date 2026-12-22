<div class="gwu-page">
    @include('guru-wali._ui-styles')

    <style>
        .gwa-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 12px;
        }
        .gwa-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 16px;
            display: flex;
            flex-direction: column;
            gap: 12px;
            box-shadow: 0 2px 8px -4px rgba(15, 23, 42, 0.07);
            transition: transform 0.12s ease, box-shadow 0.15s ease;
        }
        .gwa-card:hover {
            box-shadow: 0 8px 20px -10px rgba(15, 23, 42, 0.14);
        }
        .gwa-head {
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }
        .gwa-num {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);
            color: #fff;
            font-size: 14px;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .gwa-title {
            margin: 0;
            font-size: 15px;
            font-weight: 700;
            color: #0f172a;
            line-height: 1.3;
        }
        .gwa-desc {
            margin: 4px 0 0;
            font-size: 12.5px;
            color: #64748b;
            line-height: 1.45;
        }
        .gwa-status-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            font-size: 12px;
        }
        .gwa-actions {
            margin-top: auto;
            padding-top: 10px;
            border-top: 1px dashed #e2e8f0;
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }
        @media (min-width: 640px) {
            .gwa-grid { grid-template-columns: repeat(2, 1fr); gap: 14px; }
            .gwa-card { padding: 18px; }
        }
    </style>

    <!-- Hero Banner -->
    <div class="gwu-hero">
        <div>
            <div class="gwu-hero-kicker">Bagian J · Program Kerja Guru Wali</div>
            <h1>Pusat Administrasi Guru Wali</h1>
            <p>Unduh seluruh 8 dokumen administrasi wajib dalam format Word (.doc), PDF, atau cetak A4 berkop surat resmi.</p>
        </div>
        <div class="gwu-hero-actions">
            <a href="{{ route('public.guru-wali.info') }}" target="_blank" class="gwu-btn gwu-btn-glass">
                ℹ️ Mengenal Guru Wali
            </a>
        </div>
    </div>

    <!-- Sub-nav Pills -->
    <nav class="gwu-subnav">
        <a href="{{ route('guru-wali.administration') }}" class="is-active">📂 Pusat Administrasi</a>
        <a href="{{ route('guru-wali.students') }}">👥 Binaan Saya</a>
        <a href="{{ route('guru-wali.journals') }}">📝 Jurnal Pertemuan</a>
        <a href="{{ route('guru-wali.progress') }}">📊 Perkembangan &amp; Tindak Lanjut</a>
        @if(auth()->user()->isAdmin() || auth()->user()->isWakaKurikulum() || auth()->user()->isKepalaSekolah())
            <a href="{{ route('guru-wali.monev') }}">🗂️ Monev</a>
        @endif
    </nav>

    <!-- Period Selector -->
    <div class="gwu-toolbar">
        <label style="font-size:13px;font-weight:700;color:#475569;">Periode:</label>
        <select wire:model.live="periodId" class="gwu-control" style="max-width:340px;">
            @forelse($periods as $p)
                <option value="{{ $p->id }}">{{ $p->name }}{{ $p->is_active ? ' (Aktif)' : '' }}</option>
            @empty
                <option value="">Belum ada periode</option>
            @endforelse
        </select>
        @if($period && $period->academicYear)
            <span style="font-size:12.5px;color:#64748b;">Tahun Pelajaran <strong>{{ $period->academicYear->name }}</strong></span>
        @endif
    </div>

    @if(!$period)
        <div class="gwu-empty">
            <div class="gwu-empty-icon">📂</div>
            <p class="gwu-empty-title">Belum ada periode Guru Wali</p>
            <p class="gwu-empty-sub">Silakan hubungi Admin / Waka Kurikulum untuk membuat periode terlebih dahulu.</p>
        </div>
    @else
        <div class="gwa-grid">
            <!-- 1. SK Penugasan -->
            <div class="gwa-card">
                <div class="gwa-head">
                    <span class="gwa-num">1</span>
                    <div>
                        <h3 class="gwa-title">Surat Keputusan (SK) Penugasan Guru Wali</h3>
                        <p class="gwa-desc">Dokumen resmi penugasan Guru Wali yang diunggah oleh Admin / Waka Kurikulum.</p>
                    </div>
                </div>
                <div class="gwa-status-row">
                    @if($stats['has_sk'])
                        <span class="gwu-badge gwu-badge-green">✓ Tersedia</span>
                    @else
                        <span class="gwu-badge gwu-badge-yellow">Belum Diunggah</span>
                    @endif
                </div>
                <div class="gwa-actions">
                    @if($stats['has_sk'])
                        <a href="{{ route('guru-wali.sk.download', $period->id) }}" target="_blank" class="gwu-btn gwu-btn-sm gwu-btn-primary">
                            📑 Unduh PDF SK
                        </a>
                    @else
                        <span style="font-size:12px;color:#64748b;">Menunggu unggahan dari Admin / Waka Kurikulum.</span>
                    @endif
                </div>
            </div>

            <!-- 2. Daftar Peserta Didik Binaan -->
            <div class="gwa-card">
                <div class="gwa-head">
                    <span class="gwa-num">2</span>
                    <div>
                        <h3 class="gwa-title">Daftar Peserta Didik Binaan</h3>
                        <p class="gwa-desc">Daftar otomatis siswa binaan Anda lengkap dengan NIS, kelas, dan kontak siswa/orang tua.</p>
                    </div>
                </div>
                <div class="gwa-status-row">
                    @if($stats['students_count'] > 0)
                        <span class="gwu-badge gwu-badge-green">✓ {{ $stats['students_count'] }} siswa</span>
                    @else
                        <span class="gwu-badge gwu-badge-yellow">Belum Ditetapkan</span>
                    @endif
                </div>
                <div class="gwa-actions">
                    <a href="{{ route('guru-wali.students.word', $period->id) }}" class="gwu-btn gwu-btn-sm gwu-btn-soft-indigo">
                        📄 Unduh Word
                    </a>
                    <a href="{{ route('guru-wali.students') }}" class="gwu-btn gwu-btn-sm gwu-btn-ghost">
                        Buka Halaman
                    </a>
                </div>
            </div>

            <!-- 3. Profil Awal -->
            <div class="gwa-card">
                <div class="gwa-head">
                    <span class="gwa-num">3</span>
                    <div>
                        <h3 class="gwa-title">Data / Profil Awal Peserta Didik Binaan</h3>
                        <p class="gwa-desc">Template Word kosong lengkap dengan panduan &amp; contoh pengisian faktual di halaman 2.</p>
                    </div>
                </div>
                <div class="gwa-status-row">
                    <span class="gwu-badge {{ $stats['profiles_count'] > 0 ? 'gwu-badge-blue' : 'gwu-badge-gray' }}">
                        {{ $stats['profiles_count'] }} / {{ $stats['students_count'] }} terisi
                    </span>
                </div>
                <div class="gwa-actions">
                    <a href="{{ route('guru-wali.profiles.template-word', $period->id) }}" class="gwu-btn gwu-btn-sm gwu-btn-soft-indigo">
                        📄 Template Word
                    </a>
                    <a href="{{ route('guru-wali.students') }}" class="gwu-btn gwu-btn-sm gwu-btn-ghost">
                        Isi / Upload Scan
                    </a>
                </div>
            </div>

            <!-- 4. Catatan Pertemuan Perdana -->
            <div class="gwa-card">
                <div class="gwa-head">
                    <span class="gwa-num">4</span>
                    <div>
                        <h3 class="gwa-title">Catatan Pertemuan Perdana</h3>
                        <p class="gwa-desc">Format pertemuan awal perkenalan, penyampaian tujuan, dan kesepakatan pendampingan.</p>
                    </div>
                </div>
                <div class="gwa-status-row">
                    @if($stats['perdana_count'] > 0)
                        <span class="gwu-badge gwu-badge-green">✓ {{ $stats['perdana_count'] }} catatan</span>
                    @else
                        <span class="gwu-badge gwu-badge-yellow">Belum Ada</span>
                    @endif
                </div>
                <div class="gwa-actions">
                    <a href="{{ route('guru-wali.journals.template-word', $period->id) }}" class="gwu-btn gwu-btn-sm gwu-btn-soft-indigo">
                        📄 Template Word
                    </a>
                    @if($firstPerdana)
                        <a href="{{ route('guru-wali.journals.print', $firstPerdana->id) }}" target="_blank" class="gwu-btn gwu-btn-sm gwu-btn-soft-green">
                            🖨️ Cetak A4
                        </a>
                    @endif
                    <a href="{{ route('guru-wali.journals') }}" class="gwu-btn gwu-btn-sm gwu-btn-ghost">
                        Buka Jurnal
                    </a>
                </div>
            </div>

            <!-- 5. Jurnal Pertemuan Rutin Bulanan -->
            <div class="gwa-card">
                <div class="gwa-head">
                    <span class="gwa-num">5</span>
                    <div>
                        <h3 class="gwa-title">Jurnal Pertemuan Rutin Bulanan</h3>
                        <p class="gwa-desc">Catatan pertemuan minimal 1x setiap bulan (kelompok/individu), daftar hadir, dan lampiran foto.</p>
                    </div>
                </div>
                <div class="gwa-status-row">
                    <span class="gwu-badge {{ $stats['rutin_count'] > 0 ? 'gwu-badge-green' : 'gwu-badge-gray' }}">
                        {{ $stats['rutin_count'] }} rutin · {{ $stats['total_journals'] }} total
                    </span>
                </div>
                <div class="gwa-actions">
                    <a href="{{ route('guru-wali.journals.template-word', $period->id) }}" class="gwu-btn gwu-btn-sm gwu-btn-soft-indigo">
                        📄 Template Word
                    </a>
                    <a href="{{ route('guru-wali.journals') }}" class="gwu-btn gwu-btn-sm gwu-btn-ghost">
                        Isi / Upload Scan
                    </a>
                </div>
            </div>

            <!-- 6. Lembar Pemantauan Perkembangan -->
            <div class="gwa-card">
                <div class="gwa-head">
                    <span class="gwa-num">6</span>
                    <div>
                        <h3 class="gwa-title">Lembar Pemantauan Perkembangan</h3>
                        <p class="gwa-desc">Pemantauan berkala 5 aspek (Akademik, Disiplin, Sosial, Pribadi, Pengembangan Diri) skala 1–4.</p>
                    </div>
                </div>
                <div class="gwa-status-row">
                    <span class="gwu-badge {{ $stats['dev_count'] > 0 ? 'gwu-badge-blue' : 'gwu-badge-gray' }}">
                        {{ $stats['dev_count'] }} catatan
                    </span>
                </div>
                <div class="gwa-actions">
                    <a href="{{ route('guru-wali.development.template-word', $period->id) }}" class="gwu-btn gwu-btn-sm gwu-btn-soft-indigo">
                        📄 Template Word
                    </a>
                    <a href="{{ route('guru-wali.progress') }}" class="gwu-btn gwu-btn-sm gwu-btn-ghost">
                        Isi / Upload Scan
                    </a>
                </div>
            </div>

            <!-- 7. Catatan Konsultasi & Tindak Lanjut -->
            <div class="gwa-card">
                <div class="gwa-head">
                    <span class="gwa-num">7</span>
                    <div>
                        <h3 class="gwa-title">Catatan Konsultasi &amp; Tindak Lanjut</h3>
                        <p class="gwa-desc">Diisi jika ada kasus khusus yang memerlukan pemantauan, koordinasi orang tua, atau rujukan BK.</p>
                    </div>
                </div>
                <div class="gwa-status-row">
                    <span class="gwu-badge {{ $stats['consult_count'] > 0 ? 'gwu-badge-purple' : 'gwu-badge-gray' }}">
                        {{ $stats['consult_count'] }} catatan
                    </span>
                </div>
                <div class="gwa-actions">
                    <a href="{{ route('guru-wali.consultations.template-word', $period->id) }}" class="gwu-btn gwu-btn-sm gwu-btn-soft-indigo">
                        📄 Template Word
                    </a>
                    <a href="{{ route('guru-wali.progress') }}" class="gwu-btn gwu-btn-sm gwu-btn-ghost">
                        Isi / Upload Scan
                    </a>
                </div>
            </div>

            <!-- 8. Laporan Akhir Semester -->
            <div class="gwa-card">
                <div class="gwa-head">
                    <span class="gwa-num">8</span>
                    <div>
                        <h3 class="gwa-title">Laporan Pelaksanaan Akhir Semester</h3>
                        <p class="gwa-desc">Rekap otomatis seluruh binaan, pertemuan, perkembangan 5 aspek, dan tindak lanjut siap tanda tangan.</p>
                    </div>
                </div>
                <div class="gwa-status-row">
                    <span class="gwu-badge gwu-badge-blue">Otomatis dari SIMKUR</span>
                </div>
                <div class="gwa-actions">
                    <a href="{{ route('guru-wali.report.print', $period->id) }}" target="_blank" class="gwu-btn gwu-btn-sm gwu-btn-soft-green">
                        🖨️ Cetak A4 / PDF
                    </a>
                    <a href="{{ route('guru-wali.report.word', $period->id) }}" class="gwu-btn gwu-btn-sm gwu-btn-soft-indigo">
                        📄 Unduh Word
                    </a>
                </div>
            </div>
        </div>
    @endif
</div>
