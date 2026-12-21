<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Jurnal Pertemuan Guru Wali - {{ $journal->meeting_date->format('d-m-Y') }}</title>
    <style>
        @page { size: A4 portrait; margin: 15mm; }
        * { box-sizing: border-box; }
        body {
            font-family: "Times New Roman", Times, serif;
            font-size: 11.5pt;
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
            padding: 15mm;
            background: #fff;
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.15);
        }
        .kop img { width: 100%; height: auto; display: block; margin-bottom: 10px; }
        .kop-fallback {
            text-align: center;
            border-bottom: 3px double #000;
            padding-bottom: 8px;
            margin-bottom: 12px;
        }
        .kop-fallback h2 { margin: 0; font-size: 15pt; text-transform: uppercase; }
        .title { text-align: center; margin: 8px 0 14px; }
        .title h1 { margin: 0; font-size: 13.5pt; text-transform: uppercase; text-decoration: underline; }
        .title p { margin: 3px 0 0; font-size: 11pt; }
        table.meta { width: 100%; border-collapse: collapse; margin-bottom: 14px; font-size: 11pt; }
        table.meta td { padding: 3px 4px; vertical-align: top; }
        .sec-title { font-weight: bold; font-size: 11pt; margin: 12px 0 5px; text-transform: uppercase; }
        .box {
            border: 1px solid #000;
            padding: 8px 10px;
            min-height: 54px;
            white-space: pre-line;
            line-height: 1.45;
            font-size: 11pt;
        }
        table.att { width: 100%; border-collapse: collapse; font-size: 10.5pt; }
        table.att th, table.att td { border: 1px solid #000; padding: 5px 7px; }
        table.att th { background: #f3f4f6; text-align: center; }
        .rekap { margin-top: 6px; font-size: 10.5pt; }
        .photo-box { border: 1px solid #000; padding: 8px; text-align: center; }
        .photo-box img { max-width: 100%; max-height: 95mm; object-fit: contain; }
        .ttd { width: 100%; margin-top: 26px; border-collapse: collapse; page-break-inside: avoid; }
        .ttd td { width: 50%; vertical-align: top; text-align: center; font-size: 11pt; }
        .ttd-space { height: 64px; }
        .page-break { page-break-before: auto; break-inside: avoid; }
        @media print {
            body { background: #fff; }
            .toolbar { display: none; }
            .sheet { width: auto; min-height: auto; margin: 0; padding: 0; box-shadow: none; }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <div>Jurnal Pertemuan Guru Wali — Format A4</div>
        <button onclick="window.print()">🖨️ Cetak / Simpan PDF</button>
    </div>

    <div class="sheet">
        <div class="kop">
            @if($kopSuratUrl)
                <img src="{{ $kopSuratUrl }}" alt="Kop Surat {{ $schoolName }}">
            @else
                <div class="kop-fallback">
                    <h2>{{ $schoolName }}</h2>
                </div>
            @endif
        </div>

        <div class="title">
            <h1>Jurnal Pertemuan Guru Wali</h1>
            <p>Tahun Pelajaran {{ $journal->period?->academicYear?->name ?? '-' }}</p>
        </div>

        <table class="meta">
            <tr>
                <td style="width:20%;">Nama Guru Wali</td>
                <td style="width:32%;">: {{ $journal->teacher?->name ?? '-' }}</td>
                <td style="width:18%;">Hari / Tanggal</td>
                <td style="width:30%;">: {{ $journal->meeting_date->locale('id')->isoFormat('dddd, D MMMM YYYY') }}</td>
            </tr>
            <tr>
                <td>NIP / NUPTK</td>
                <td>: {{ $journal->teacher?->nip_nuptk ?? '-' }}</td>
                <td>Periode Bulan</td>
                <td>: {{ \Carbon\Carbon::createFromFormat('Y-m', $journal->month_period)->locale('id')->isoFormat('MMMM YYYY') }}</td>
            </tr>
            <tr>
                <td>Jenis Pertemuan</td>
                <td>: {{ $journal->meeting_type_label }}</td>
                <td>Mode Pertemuan</td>
                <td>: {{ $journal->meeting_mode_label }}</td>
            </tr>
            <tr>
                <td>Tema / Topik</td>
                <td colspan="3">: <strong>{{ $journal->topic }}</strong></td>
            </tr>
        </table>

        <div class="sec-title">A. Ringkasan / Hasil Pertemuan</div>
        <div class="box">{{ $journal->summary }}</div>

        <div class="sec-title">B. Rencana Tindak Lanjut</div>
        <div class="box">{{ $journal->follow_up ?: '-' }}</div>

        <div class="sec-title">C. Daftar Hadir Peserta Didik Binaan</div>
        @php
            $sortedAtt = $journal->attendances->sortBy(fn ($a) => $a->student?->name ?? '')->values();
            $hadir = $sortedAtt->where('status', 'hadir')->count();
            $izin = $sortedAtt->where('status', 'izin')->count();
            $sakit = $sortedAtt->where('status', 'sakit')->count();
            $alpha = $sortedAtt->where('status', 'alpha')->count();
        @endphp
        <table class="att">
            <thead>
                <tr>
                    <th style="width:34px;">No</th>
                    <th style="width:85px;">NIS</th>
                    <th>Nama Peserta Didik</th>
                    <th style="width:95px;">Kelas</th>
                    <th style="width:70px;">Status</th>
                    <th style="width:130px;">Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($sortedAtt as $i => $att)
                    <tr>
                        <td style="text-align:center;">{{ $i + 1 }}</td>
                        <td style="text-align:center;">{{ $att->student?->nis ?? '-' }}</td>
                        <td>{{ $att->student?->name ?? '-' }}</td>
                        <td style="text-align:center;">{{ $att->student?->schoolClass?->name ?? '-' }}</td>
                        <td style="text-align:center;">{{ $att->status_label }}</td>
                        <td>{{ $att->note ?? '' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="rekap">
            <strong>Rekap Kehadiran:</strong>
            Hadir = {{ $hadir }} &nbsp;|&nbsp;
            Izin = {{ $izin }} &nbsp;|&nbsp;
            Sakit = {{ $sakit }} &nbsp;|&nbsp;
            Alpha = {{ $alpha }}
        </div>

        @if($attachmentUrl)
            <div class="page-break">
                <div class="sec-title">D. Dokumentasi / Lampiran</div>
                @if($journal->attachment_is_image)
                    <div class="photo-box">
                        <img src="{{ $attachmentUrl }}" alt="Dokumentasi Pertemuan">
                    </div>
                @else
                    <div class="box">Lampiran dokumen PDF terlampir: {{ basename($journal->attachment_path) }}</div>
                @endif
            </div>
        @endif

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
                    <strong><u>{{ $journal->teacher?->name ?? '-' }}</u></strong><br>
                    NIP/NUPTK. {{ $journal->teacher?->nip_nuptk ?? '-' }}
                </td>
            </tr>
        </table>
    </div>
</body>
</html>
