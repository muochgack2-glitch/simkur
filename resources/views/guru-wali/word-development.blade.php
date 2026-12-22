<html xmlns:o="urn:schemas-microsoft-com:office:office"
      xmlns:w="urn:schemas-microsoft-com:office:word"
      xmlns="http://www.w3.org/TR/REC-html40">
<head>
    <meta charset="UTF-8">
    <title>Lembar Pemantauan 5 Aspek Perkembangan</title>
    <!--[if gte mso 9]>
    <xml>
        <w:WordDocument>
            <w:View>Print</w:View>
            <w:Zoom>100</w:Zoom>
            <w:DoNotOptimizeForBrowser/>
        </w:WordDocument>
    </xml>
    <![endif]-->
    <style>
        @page WordSection1 {
            size: 21cm 29.7cm;
            margin: 1.5cm 1.5cm 1.5cm 1.5cm;
            mso-header-margin: 1cm;
            mso-footer-margin: 1cm;
        }
        div.WordSection1 { page: WordSection1; }
        body {
            font-family: "Times New Roman", Times, serif;
            font-size: 11pt;
            color: #000000;
            line-height: 1.35;
        }
        .kop-fallback {
            text-align: center;
            border-bottom: 3pt double #000000;
            padding-bottom: 6pt;
            margin-bottom: 10pt;
        }
        .title { text-align: center; margin: 8pt 0 12pt 0; }
        .title h1 { margin: 0; font-size: 13pt; text-transform: uppercase; text-decoration: underline; }
        .title p { margin: 2pt 0 0 0; font-size: 10.5pt; }
        table.meta { width: 100%; border-collapse: collapse; margin-bottom: 10pt; font-size: 10.5pt; }
        table.meta td { padding: 2.5pt 4pt; vertical-align: top; }
        .sec-title { font-weight: bold; font-size: 10.5pt; margin: 10pt 0 4pt 0; text-transform: uppercase; }
        table.box { width: 100%; border-collapse: collapse; margin-bottom: 6pt; }
        table.box td {
            border: 1pt solid #000000;
            padding: 6pt 8pt;
            vertical-align: top;
            font-size: 10.5pt;
        }
        table.att { width: 100%; border-collapse: collapse; font-size: 10pt; }
        table.att th, table.att td { border: 1pt solid #000000; padding: 5pt 6pt; vertical-align: top; }
        table.att th { background-color: #f3f4f6; text-align: center; font-weight: bold; }
        table.ttd { width: 100%; border-collapse: collapse; margin-top: 22pt; font-size: 10.5pt; }
        table.ttd td { width: 50%; text-align: center; vertical-align: top; }
    </style>
</head>
<body>
<div class="WordSection1">
    @if($kopDataUri)
        <p style="margin:0 0 8pt 0; text-align:center;">
            <img src="{{ $kopDataUri }}" style="width:100%; max-width:17.8cm; height:auto;" alt="Kop Surat">
        </p>
    @else
        <div class="kop-fallback">
            <p style="margin:0; font-size:14pt; font-weight:bold; text-transform:uppercase;">{{ $schoolName }}</p>
        </div>
    @endif

    <div class="title">
        <h1>Lembar Pemantauan 5 Aspek Perkembangan</h1>
        <p>Program Guru Wali — Tahun Pelajaran {{ $period?->academicYear?->name ?? '-' }}</p>
    </div>

    <table class="meta">
        <tr>
            <td style="width:23%;">Nama Peserta Didik</td>
            <td style="width:29%;">: <strong>{{ $isTemplate ? '....................................' : ($record->student?->name ?? '-') }}</strong></td>
            <td style="width:20%;">Guru Wali</td>
            <td style="width:28%;">: {{ $teacher?->name ?? '-' }}</td>
        </tr>
        <tr>
            <td>NIS / Kelas</td>
            <td>: {{ $isTemplate ? '............. / ...................' : (($record->student?->nis ?? '-') . ' / ' . ($record->student?->schoolClass?->name ?? '-')) }}</td>
            <td>NIP / NUPTK</td>
            <td>: {{ $teacher?->nip_nuptk ?? '-' }}</td>
        </tr>
        <tr>
            <td>Tanggal Pemantauan</td>
            <td>: {{ $isTemplate ? '....................................' : $record->record_date->locale('id')->isoFormat('D MMMM YYYY') }}</td>
            <td>Periode Bulan</td>
            <td>: {{ $isTemplate ? '....................................' : \Carbon\Carbon::createFromFormat('Y-m', $record->month_period)->locale('id')->isoFormat('MMMM YYYY') }}</td>
        </tr>
    </table>

    <div class="sec-title">A. Penilaian 5 Aspek Perkembangan</div>
    <table class="att">
        <thead>
            <tr>
                <th style="width:28pt;">No</th>
                <th style="width:130pt;">Aspek Pendampingan</th>
                <th style="width:100pt;">Skor (1–4)</th>
                <th>Catatan Perkembangan</th>
            </tr>
        </thead>
        <tbody>
            @php
                $items = [
                    [1, 'Akademik', 'aspek_akademik', 'catatan_akademik'],
                    [2, 'Kedisiplinan', 'aspek_kedisiplinan', 'catatan_kedisiplinan'],
                    [3, 'Sosial & Pergaulan', 'aspek_sosial', 'catatan_sosial'],
                    [4, 'Pribadi', 'aspek_pribadi', 'catatan_pribadi'],
                    [5, 'Pengembangan Diri', 'aspek_pengembangan', 'catatan_pengembangan'],
                ];
            @endphp
            @foreach($items as [$no, $label, $scoreCol, $noteCol])
                <tr>
                    <td style="text-align:center;">{{ $no }}</td>
                    <td><strong>{{ $label }}</strong></td>
                    <td style="text-align:center; height:36pt;">
                        @if($isTemplate)
                            1 &nbsp; 2 &nbsp; 3 &nbsp; 4
                        @else
                            <strong>{{ $record->$scoreCol }}</strong><br>
                            <span style="font-size:9pt;">({{ \App\Models\GwDevelopmentRecord::scoreLabel($record->$scoreCol) }})</span>
                        @endif
                    </td>
                    <td>
                        @if(!$isTemplate)
                            {{ $record->$noteCol ?? '-' }}
                        @else
                            &nbsp;
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <p style="font-size:9.5pt; margin:4pt 0 0 0;">
        <em>Keterangan Skor: <strong>1</strong> = Perlu Perhatian &nbsp;|&nbsp; <strong>2</strong> = Cukup &nbsp;|&nbsp; <strong>3</strong> = Baik &nbsp;|&nbsp; <strong>4</strong> = Sangat Baik.</em>
        @if(!$isTemplate)
            &nbsp;&nbsp; <strong>Rata-rata Skor: {{ $record->average_score }}</strong>
        @endif
    </p>

    <div class="sec-title">B. Catatan Umum &amp; Rekomendasi</div>
    <table class="box">
        <tr>
            <td style="height:68pt;">
                @if(!$isTemplate && filled($record->overall_note))
                    {!! nl2br(e($record->overall_note)) !!}
                @else
                    <br><br><br>
                @endif
            </td>
        </tr>
    </table>

    <table class="ttd">
        <tr>
            <td>
                Mengetahui,<br>
                Kepala {{ $schoolName }}<br><br><br><br>
                <strong><u>{{ $principalName ?: '........................................' }}</u></strong><br>
                NIY. {{ $principalNiy ?: '........................' }}
            </td>
            <td>
                {{ $signatureCity }}, {{ $isTemplate ? '............................ 20...' : now()->locale('id')->isoFormat('D MMMM YYYY') }}<br>
                Guru Wali,<br><br><br><br>
                <strong><u>{{ $teacher?->name ?? '-' }}</u></strong><br>
                NIP/NUPTK. {{ $teacher?->nip_nuptk ?? '-' }}
            </td>
        </tr>
    </table>

    @if($isTemplate)
        <br clear="all" style="page-break-before:always; mso-break-type:section-break;">
        <div class="title" style="margin-top:6pt;">
            <h1 style="font-size:12pt;">Panduan &amp; Contoh Pengisian Faktual</h1>
            <p>Lembar Pemantauan 5 Aspek Perkembangan — <em>(Tidak perlu dicetak jika hanya membutuhkan formulir kosong pada Halaman 1)</em></p>
        </div>

        <table class="box" style="background-color:#f8fafc;">
            <tr>
                <td>
                    <strong>Penjelasan Singkat:</strong><br>
                    Lembar ini diisi <strong>secara berkala</strong> (misalnya setiap bulan / tengah semester / akhir semester) untuk <strong>1 peserta didik binaan</strong>. Tujuannya memotret perkembangan siswa pada 5 aspek agar penurunan sikap, nilai, atau semangat belajar dapat terdeteksi lebih dini.
                </td>
            </tr>
        </table>

        <div class="sec-title">Contoh Pengisian Faktual</div>
        <table class="meta" style="font-size:10pt;">
            <tr>
                <td>Siswa: <strong>Ahmad Bagus Nur Hidayat</strong> (X AKL) &nbsp;|&nbsp; Tanggal: 26 Februari 2027</td>
            </tr>
        </table>
        <table class="att" style="font-size:10pt;">
            <thead>
                <tr>
                    <th style="width:120pt;">Aspek</th>
                    <th style="width:85pt;">Skor</th>
                    <th>Contoh Catatan</th>
                </tr>
            </thead>
            <tbody>
                <tr><td><strong>1. Akademik</strong></td><td style="text-align:center;">3 (Baik)</td><td>Nilai tugas akuntansi stabil, aktif bertanya saat diskusi.</td></tr>
                <tr><td><strong>2. Kedisiplinan</strong></td><td style="text-align:center;">2 (Cukup)</td><td>Terlambat masuk pagi 3 kali dalam bulan Februari.</td></tr>
                <tr><td><strong>3. Sosial &amp; Pergaulan</strong></td><td style="text-align:center;">3 (Baik)</td><td>Mudah bekerja sama dalam tugas kelompok.</td></tr>
                <tr><td><strong>4. Pribadi</strong></td><td style="text-align:center;">2 (Cukup)</td><td>Terlihat sering mengantuk pada jam pelajaran pertama.</td></tr>
                <tr><td><strong>5. Pengembangan Diri</strong></td><td style="text-align:center;">3 (Baik)</td><td>Tertarik mengikuti lomba desain poster tingkat sekolah.</td></tr>
            </tbody>
        </table>
        <p style="font-size:9.5pt; margin-top:6pt;"><strong>Catatan Umum:</strong> Aspek kedisiplinan dan pribadi perlu ditindaklanjuti melalui sesi konsultasi individu untuk mengetahui penyebab keterlambatan pagi.</p>
    @endif
</div>
</body>
</html>
