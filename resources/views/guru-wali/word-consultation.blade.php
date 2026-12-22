<html xmlns:o="urn:schemas-microsoft-com:office:office"
      xmlns:w="urn:schemas-microsoft-com:office:word"
      xmlns="http://www.w3.org/TR/REC-html40">
<head>
    <meta charset="UTF-8">
    <title>Catatan Konsultasi & Tindak Lanjut</title>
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
        table.ttd { width: 100%; border-collapse: collapse; margin-top: 24pt; font-size: 10.5pt; }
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
        <h1>Catatan Konsultasi &amp; Tindak Lanjut</h1>
        <p>Program Guru Wali — Tahun Pelajaran {{ $period?->academicYear?->name ?? '-' }}</p>
    </div>

    <table class="meta">
        <tr>
            <td style="width:23%;">Nama Peserta Didik</td>
            <td style="width:29%;">: <strong>{{ $isTemplate ? '....................................' : ($consultation->student?->name ?? '-') }}</strong></td>
            <td style="width:20%;">Guru Wali</td>
            <td style="width:28%;">: {{ $teacher?->name ?? '-' }}</td>
        </tr>
        <tr>
            <td>NIS / Kelas</td>
            <td>: {{ $isTemplate ? '............. / ...................' : (($consultation->student?->nis ?? '-') . ' / ' . ($consultation->student?->schoolClass?->name ?? '-')) }}</td>
            <td>NIP / NUPTK</td>
            <td>: {{ $teacher?->nip_nuptk ?? '-' }}</td>
        </tr>
        <tr>
            <td>Tanggal Konsultasi</td>
            <td>: {{ $isTemplate ? '....................................' : $consultation->consultation_date->locale('id')->isoFormat('D MMMM YYYY') }}</td>
            <td>Kategori</td>
            <td>: {{ $isTemplate ? 'Akademik / Disiplin / Sosial / Pribadi / PD *' : $consultation->category_label }}</td>
        </tr>
        <tr>
            <td>Status Tindak Lanjut</td>
            <td colspan="3">: {{ $isTemplate ? 'Dipantau / Rujukan BK / Koordinasi Ortu / Selesai *' : $consultation->status_label }}</td>
        </tr>
    </table>

    <div class="sec-title">A. Ringkasan Konsultasi / Permasalahan</div>
    <table class="box">
        <tr>
            <td style="height:88pt;">
                @if(!$isTemplate && filled($consultation->issue_summary))
                    {!! nl2br(e($consultation->issue_summary)) !!}
                @else
                    <br><br><br><br>
                @endif
            </td>
        </tr>
    </table>

    <div class="sec-title">B. Tindakan / Rencana Tindak Lanjut</div>
    <table class="box">
        <tr>
            <td style="height:76pt;">
                @if(!$isTemplate && filled($consultation->action_taken))
                    {!! nl2br(e($consultation->action_taken)) !!}
                @else
                    <br><br><br>
                @endif
            </td>
        </tr>
    </table>

    <div class="sec-title">C. Pihak yang Berkoordinasi</div>
    <table class="box">
        <tr>
            <td style="height:40pt;">
                @if(!$isTemplate && filled($consultation->coordination_with))
                    {{ $consultation->coordination_with }}
                @else
                    Guru BK &nbsp;/&nbsp; Wali Kelas &nbsp;/&nbsp; Orang Tua / Wali &nbsp;/&nbsp; Lainnya: ..............................
                @endif
            </td>
        </tr>
    </table>

    @if($isTemplate)
        <p style="font-size:9.5pt; margin:3pt 0 0 0;"><em>* Coret yang tidak perlu.</em></p>
    @endif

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
            <p>Catatan Konsultasi &amp; Tindak Lanjut — <em>(Tidak perlu dicetak jika hanya membutuhkan formulir kosong pada Halaman 1)</em></p>
        </div>

        <table class="box" style="background-color:#f8fafc;">
            <tr>
                <td>
                    <strong>Penjelasan Singkat:</strong><br>
                    Formulir ini diisi <strong>hanya saat terdapat keluhan, kasus, atau kebutuhan pendampingan khusus</strong> bagi 1 peserta didik binaan. Catatan dijaga kerahasiaannya dan hanya dapat diakses oleh Guru Wali terkait serta Waka Kurikulum / Kepala Sekolah.
                </td>
            </tr>
        </table>

        <div class="sec-title">Contoh Pengisian Faktual</div>
        <table class="meta" style="font-size:10pt;">
            <tr>
                <td>Siswa: <strong>Ahmad Bagus Nur Hidayat</strong> (X AKL) &nbsp;|&nbsp; Tanggal: 28 Februari 2027</td>
            </tr>
            <tr>
                <td>Kategori: <strong>Kedisiplinan</strong> &nbsp;|&nbsp; Status: <strong>Koordinasi Ortu</strong></td>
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
                    <td><strong>A. Ringkasan Konsultasi / Permasalahan</strong></td>
                    <td>Siswa menyampaikan bahwa keterlambatan pagi terjadi karena tidur larut (pukul 23.00) membantu orang tua menutup warung. Siswa merasa kesulitan bangun pagi dan mengantuk di jam pertama.</td>
                </tr>
                <tr>
                    <td><strong>B. Tindakan / Rencana Tindak Lanjut</strong></td>
                    <td>Menyepakati jadwal belajar sore sebelum membantu warung, mendorong jam tidur lebih awal, dan memantau kehadiran selama 2 minggu ke depan. Jika kehadiran membaik, status diubah menjadi <em>Selesai</em>.</td>
                </tr>
                <tr>
                    <td><strong>C. Pihak yang Berkoordinasi</strong></td>
                    <td>Wali Kelas X AKL dan Orang Tua / Wali siswa.</td>
                </tr>
            </tbody>
        </table>
    @endif
</div>
</body>
</html>
