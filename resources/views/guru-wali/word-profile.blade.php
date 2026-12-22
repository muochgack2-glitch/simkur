<html xmlns:o="urn:schemas-microsoft-com:office:office"
      xmlns:w="urn:schemas-microsoft-com:office:word"
      xmlns="http://www.w3.org/TR/REC-html40">
<head>
    <meta charset="UTF-8">
    <title>Profil Awal Peserta Didik Binaan</title>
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
            line-height: 1.4;
        }
        .kop-fallback {
            text-align: center;
            border-bottom: 3pt double #000000;
            padding-bottom: 6pt;
            margin-bottom: 10pt;
        }
        .title { text-align: center; margin: 8pt 0 14pt 0; }
        .title h1 { margin: 0; font-size: 13pt; text-transform: uppercase; text-decoration: underline; }
        .title p { margin: 2pt 0 0 0; font-size: 10.5pt; }
        table.meta { width: 100%; border-collapse: collapse; margin-bottom: 12pt; font-size: 10.5pt; }
        table.meta td { padding: 2.5pt 4pt; vertical-align: top; }
        .sec-title { font-weight: bold; font-size: 10.5pt; margin: 11pt 0 4pt 0; text-transform: uppercase; }
        table.box { width: 100%; border-collapse: collapse; margin-bottom: 6pt; }
        table.box td {
            border: 1pt solid #000000;
            padding: 7pt 9pt;
            vertical-align: top;
            font-size: 10.5pt;
        }
        table.ttd { width: 100%; border-collapse: collapse; margin-top: 26pt; font-size: 10.5pt; }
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
        <h1>Profil Awal Peserta Didik Binaan</h1>
        <p>Program Guru Wali — Tahun Pelajaran {{ $period?->academicYear?->name ?? '-' }}</p>
    </div>

    <table class="meta">
        <tr>
            <td style="width:24%;">Nama Peserta Didik</td>
            <td style="width:28%;">: <strong>{{ $isTemplate ? '....................................' : ($student?->name ?? '-') }}</strong></td>
            <td style="width:20%;">Guru Wali</td>
            <td style="width:28%;">: {{ $teacher?->name ?? '-' }}</td>
        </tr>
        <tr>
            <td>NIS / NISN</td>
            <td>: {{ $isTemplate ? '................ / ................' : (($student?->nis ?? '-') . ' / ' . ($student?->nisn ?? '-')) }}</td>
            <td>NIP / NUPTK</td>
            <td>: {{ $teacher?->nip_nuptk ?? '-' }}</td>
        </tr>
        <tr>
            <td>Kelas</td>
            <td>: {{ $isTemplate ? '....................................' : ($student?->schoolClass?->name ?? '-') }}</td>
            <td>Periode</td>
            <td>: {{ $period?->name ?? '-' }}</td>
        </tr>
        <tr>
            <td>No. HP Siswa / Ortu</td>
            <td colspan="3">: {{ $isTemplate ? '........................ / ........................' : (($student?->no_hp ?? '-') . ' / ' . ($student?->parent_phone ?? '-')) }}</td>
        </tr>
    </table>

    <div class="sec-title">A. Kondisi Awal Peserta Didik</div>
    <table class="box">
        <tr>
            <td style="height:82pt;">
                @if(!$isTemplate && filled($profile?->kondisi_awal))
                    {!! nl2br(e($profile->kondisi_awal)) !!}
                @else
                    <br><br><br>
                @endif
            </td>
        </tr>
    </table>

    <div class="sec-title">B. Minat, Bakat &amp; Potensi</div>
    <table class="box">
        <tr>
            <td style="height:68pt;">
                @if(!$isTemplate && filled($profile?->minat_bakat))
                    {!! nl2br(e($profile->minat_bakat)) !!}
                @else
                    <br><br>
                @endif
            </td>
        </tr>
    </table>

    <div class="sec-title">C. Harapan &amp; Target Pendampingan</div>
    <table class="box">
        <tr>
            <td style="height:68pt;">
                @if(!$isTemplate && filled($profile?->harapan))
                    {!! nl2br(e($profile->harapan)) !!}
                @else
                    <br><br>
                @endif
            </td>
        </tr>
    </table>

    <div class="sec-title">D. Catatan Penting Lainnya</div>
    <table class="box">
        <tr>
            <td style="height:62pt;">
                @if(!$isTemplate && filled($profile?->catatan_penting))
                    {!! nl2br(e($profile->catatan_penting)) !!}
                @else
                    <br><br>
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
            <p>Profil Awal Peserta Didik Binaan — <em>(Tidak perlu dicetak jika hanya membutuhkan formulir kosong pada Halaman 1)</em></p>
        </div>

        <table class="box" style="background-color:#f8fafc;">
            <tr>
                <td>
                    <strong>Penjelasan Singkat:</strong><br>
                    Formulir <strong>Profil Awal</strong> diisi <strong>1 kali di awal periode</strong> untuk setiap Peserta Didik Binaan. Tujuannya agar Guru Wali mengenal gambaran awal, potensi, dan kebutuhan pendampingan siswa secara personal.
                </td>
            </tr>
        </table>

        <div class="sec-title">Contoh Pengisian Faktual</div>
        <table class="meta">
            <tr>
                <td style="width:24%;">Nama Peserta Didik</td>
                <td>: <strong>Ahmad Bagus Nur Hidayat</strong> (NIS: 2024 / Kelas: X AKL)</td>
            </tr>
        </table>

        <table class="att" style="font-size:10pt;">
            <thead>
                <tr>
                    <th style="width:32%;">Bagian</th>
                    <th>Contoh Isi</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>A. Kondisi Awal Peserta Didik</strong></td>
                    <td>Siswa cukup aktif mengikuti pelajaran produktif akuntansi, ramah terhadap teman sekelas, dan jarang membolos. Namun, tercatat 2 kali terlambat datang pagi selama bulan pertama.</td>
                </tr>
                <tr>
                    <td><strong>B. Minat, Bakat &amp; Potensi</strong></td>
                    <td>Gemar desain grafis dan olah data spreadsheet; berminat mengikuti ekstrakurikuler jurnalistik / publikasi sekolah.</td>
                </tr>
                <tr>
                    <td><strong>C. Harapan &amp; Target Pendampingan</strong></td>
                    <td>Ingin mempertahankan nilai rapor di atas KKM, lebih disiplin datang tepat waktu, dan berani mengikuti lomba tingkat kabupaten.</td>
                </tr>
                <tr>
                    <td><strong>D. Catatan Penting Lainnya</strong></td>
                    <td>Membantu orang tua menutup usaha warung di sore/malam hari. Perlu pemantauan manajemen waktu istirahat dan belajar di rumah.</td>
                </tr>
            </tbody>
        </table>
    @endif
</div>
</body>
</html>
