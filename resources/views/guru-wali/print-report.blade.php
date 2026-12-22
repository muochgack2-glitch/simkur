<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Akhir Guru Wali - {{ $teacher->name }}</title>
    <style>
        @page { size: A4 portrait; margin: 14mm; }
        * { box-sizing: border-box; }
        body {
            font-family: "Times New Roman", Times, serif;
            font-size: 10.5pt;
            color: #000;
            margin: 0;
            background: #e5e7eb;
        }
        .toolbar {
            background: #1e3a8a;
            color: #fff;
            padding: 10px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-family: system-ui, sans-serif;
            font-size: 14px;
        }
        .toolbar button {
            background: #fff;
            color: #1e3a8a;
            border: 0;
            padding: 7px 16px;
            border-radius: 6px;
            font-weight: 700;
            cursor: pointer;
        }
        .sheet {
            width: 210mm;
            min-height: 297mm;
            margin: 16px auto;
            padding: 14mm;
            background: #fff;
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.15);
        }
        .kop img { width: 100%; height: auto; display: block; margin-bottom: 10px; }
        .kop-fallback { text-align: center; border-bottom: 3px double #000; padding-bottom: 8px; margin-bottom: 12px; }
        .kop-fallback h2 { margin: 0; font-size: 15pt; text-transform: uppercase; }
        .title { text-align: center; margin: 8px 0 14px; }
        .title h1 { margin: 0; font-size: 13pt; text-transform: uppercase; text-decoration: underline; }
        .title p { margin: 3px 0 0; font-size: 10.5pt; }
        table.meta { width: 100%; border-collapse: collapse; margin-bottom: 12px; font-size: 10.5pt; }
        table.meta td { padding: 2px 4px; }
        .sec-title { font-weight: bold; font-size: 10.5pt; margin: 14px 0 5px; text-transform: uppercase; }
        table.data { width: 100%; border-collapse: collapse; font-size: 9.5pt; }
        table.data th, table.data td { border: 1px solid #000; padding: 4px 6px; vertical-align: top; }
        table.data th { background: #f3f4f6; text-align: center; }
        .ttd { width: 100%; margin-top: 28px; border-collapse: collapse; page-break-inside: avoid; }
        .ttd td { width: 50%; vertical-align: top; text-align: center; font-size: 10.5pt; }
        .ttd-space { height: 60px; }
        @media print {
            body { background: #fff; }
            .toolbar { display: none; }
            .sheet { width: auto; min-height: auto; margin: 0; padding: 0; box-shadow: none; }
        }
    </style>
</head>
<body>
    @if(empty($isWord))
        <div class="toolbar">
            <div>Laporan Pelaksanaan Program Guru Wali — Format A4</div>
            <button onclick="window.print()">🖨️ Cetak / Simpan PDF</button>
        </div>
    @endif

    <div class="sheet">
        <div class="kop">
            @if($kopSuratUrl)
                <img src="{{ $kopSuratUrl }}" alt="Kop Surat {{ $schoolName }}">
            @else
                <div class="kop-fallback"><h2>{{ $schoolName }}</h2></div>
            @endif
        </div>

        <div class="title">
            <h1>Laporan Pelaksanaan Program Guru Wali</h1>
            <p>{{ $period->name }} — Tahun Pelajaran {{ $period->academicYear?->name ?? '-' }}</p>
        </div>

        <table class="meta">
            <tr>
                <td style="width:22%;">Nama Guru Wali</td>
                <td style="width:33%;">: {{ $teacher->name }}</td>
                <td style="width:22%;">Jumlah Binaan</td>
                <td style="width:23%;">: {{ $assignments->count() }} siswa</td>
            </tr>
            <tr>
                <td>NIP / NUPTK</td>
                <td>: {{ $teacher->nip_nuptk ?? '-' }}</td>
                <td>Total Pertemuan</td>
                <td>: {{ $journals->count() }} kali</td>
            </tr>
        </table>

        <div class="sec-title">A. Daftar Peserta Didik Binaan &amp; Ringkasan Perkembangan</div>
        <table class="data">
            <thead>
                <tr>
                    <th style="width:28px;">No</th>
                    <th>Nama Peserta Didik</th>
                    <th style="width:75px;">Kelas</th>
                    <th style="width:65px;">Profil Awal</th>
                    <th style="width:45px;">Aka</th>
                    <th style="width:45px;">Dis</th>
                    <th style="width:45px;">Sos</th>
                    <th style="width:45px;">Pri</th>
                    <th style="width:45px;">PD</th>
                </tr>
            </thead>
            <tbody>
                @forelse($assignments as $i => $a)
                    @php
                        $latestDev = ($devRecords->get($a->student_id) ?? collect())->first();
                        $hasProfile = $profiles->has($a->student_id);
                    @endphp
                    <tr>
                        <td style="text-align:center;">{{ $i + 1 }}</td>
                        <td>{{ $a->student?->name ?? '-' }}</td>
                        <td style="text-align:center;">{{ $a->student?->schoolClass?->name ?? '-' }}</td>
                        <td style="text-align:center;">{{ $hasProfile ? 'Ada' : '-' }}</td>
                        <td style="text-align:center;">{{ $latestDev?->aspek_akademik ?? '-' }}</td>
                        <td style="text-align:center;">{{ $latestDev?->aspek_kedisiplinan ?? '-' }}</td>
                        <td style="text-align:center;">{{ $latestDev?->aspek_sosial ?? '-' }}</td>
                        <td style="text-align:center;">{{ $latestDev?->aspek_pribadi ?? '-' }}</td>
                        <td style="text-align:center;">{{ $latestDev?->aspek_pengembangan ?? '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="9" style="text-align:center;">Belum ada data binaan.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div style="font-size:8.5pt;margin-top:3px;">Keterangan skala: 1 = Perlu Perhatian, 2 = Cukup, 3 = Baik, 4 = Sangat Baik (Aka: Akademik, Dis: Kedisiplinan, Sos: Sosial, Pri: Pribadi, PD: Pengembangan Diri).</div>

        <div class="sec-title">B. Rekap Jurnal Pertemuan</div>
        <table class="data">
            <thead>
                <tr>
                    <th style="width:28px;">No</th>
                    <th style="width:78px;">Tanggal</th>
                    <th style="width:88px;">Jenis / Mode</th>
                    <th>Tema / Topik</th>
                    <th style="width:65px;">Hadir</th>
                </tr>
            </thead>
            <tbody>
                @forelse($journals as $i => $j)
                    <tr>
                        <td style="text-align:center;">{{ $i + 1 }}</td>
                        <td style="text-align:center;">{{ $j->meeting_date->format('d/m/Y') }}</td>
                        <td style="text-align:center;">{{ $j->meeting_type_label }}<br>({{ $j->meeting_mode_label }})</td>
                        <td>{{ $j->topic }}</td>
                        <td style="text-align:center;">{{ $j->attendances->where('status', 'hadir')->count() }} / {{ $j->attendances->count() }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" style="text-align:center;">Belum ada jurnal pertemuan.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div class="sec-title">C. Catatan Konsultasi &amp; Tindak Lanjut</div>
        <table class="data">
            <thead>
                <tr>
                    <th style="width:28px;">No</th>
                    <th style="width:75px;">Tanggal</th>
                    <th style="width:130px;">Siswa</th>
                    <th style="width:80px;">Kategori</th>
                    <th>Ringkasan &amp; Tindak Lanjut</th>
                    <th style="width:80px;">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($consultations as $i => $c)
                    <tr>
                        <td style="text-align:center;">{{ $i + 1 }}</td>
                        <td style="text-align:center;">{{ $c->consultation_date->format('d/m/Y') }}</td>
                        <td>{{ $c->student?->name ?? '-' }}</td>
                        <td style="text-align:center;">{{ $c->category_label }}</td>
                        <td>
                            {{ $c->issue_summary }}
                            @if($c->action_taken)
                                <br><em>Tindak lanjut: {{ $c->action_taken }}</em>
                            @endif
                        </td>
                        <td style="text-align:center;">{{ $c->status_label }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" style="text-align:center;">Tidak ada catatan konsultasi khusus.</td></tr>
                @endforelse
            </tbody>
        </table>

        <table class="ttd">
            <tr>
                <td>
                    Mengetahui,<br>
                    Kepala {{ $schoolName }}
                    <div class="ttd-space"></div>
                    <strong><u>{{ $principalName ?: '........................................' }}</u></strong><br>
                    NIY. {{ $principalNiy ?: '........................' }}
                </td>
                <td>
                    {{ $signatureCity }}, {{ now()->locale('id')->isoFormat('D MMMM YYYY') }}<br>
                    Guru Wali,
                    <div class="ttd-space"></div>
                    <strong><u>{{ $teacher->name }}</u></strong><br>
                    NIP/NUPTK. {{ $teacher->nip_nuptk ?? '-' }}
                </td>
            </tr>
        </table>
    </div>
</body>
</html>
