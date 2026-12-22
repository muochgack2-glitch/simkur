<html xmlns:o="urn:schemas-microsoft-com:office:office"
      xmlns:w="urn:schemas-microsoft-com:office:word"
      xmlns="http://www.w3.org/TR/REC-html40">
<head>
    <meta charset="UTF-8">
    <title>Daftar Peserta Didik Binaan</title>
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
        body { font-family: "Times New Roman", Times, serif; font-size: 11pt; color: #000; line-height: 1.35; }
        .kop-fallback { text-align: center; border-bottom: 3pt double #000; padding-bottom: 6pt; margin-bottom: 10pt; }
        .title { text-align: center; margin: 8pt 0 12pt 0; }
        .title h1 { margin: 0; font-size: 13pt; text-transform: uppercase; text-decoration: underline; }
        .title p { margin: 2pt 0 0 0; font-size: 10.5pt; }
        table.meta { width: 100%; border-collapse: collapse; margin-bottom: 10pt; font-size: 10.5pt; }
        table.meta td { padding: 2pt 4pt; vertical-align: top; }
        table.data { width: 100%; border-collapse: collapse; font-size: 10pt; }
        table.data th, table.data td { border: 1pt solid #000; padding: 5pt 6pt; vertical-align: middle; }
        table.data th { background-color: #f3f4f6; text-align: center; font-weight: bold; }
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
        <h1>Daftar Peserta Didik Binaan</h1>
        <p>{{ $period->name }} — Tahun Pelajaran {{ $period->academicYear?->name ?? '-' }}</p>
    </div>

    <table class="meta">
        <tr>
            <td style="width:22%;">Nama Guru Wali</td>
            <td style="width:33%;">: <strong>{{ $teacher->name }}</strong></td>
            <td style="width:22%;">Jumlah Binaan</td>
            <td style="width:23%;">: {{ $assignments->count() }} siswa</td>
        </tr>
        <tr>
            <td>NIP / NUPTK</td>
            <td>: {{ $teacher->nip_nuptk ?? '-' }}</td>
            <td>Tahun Pelajaran</td>
            <td>: {{ $period->academicYear?->name ?? '-' }}</td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th style="width:30pt;">No</th>
                <th style="width:70pt;">NIS / NISN</th>
                <th>Nama Peserta Didik</th>
                <th style="width:75pt;">Kelas</th>
                <th style="width:85pt;">No. HP Siswa</th>
                <th style="width:85pt;">No. HP Ortu</th>
            </tr>
        </thead>
        <tbody>
            @forelse($assignments as $i => $a)
                <tr>
                    <td style="text-align:center;">{{ $i + 1 }}</td>
                    <td style="text-align:center;">{{ $a->student?->nis ?? '-' }}{{ $a->student?->nisn ? ' / ' . $a->student->nisn : '' }}</td>
                    <td>{{ $a->student?->name ?? '-' }}</td>
                    <td style="text-align:center;">{{ $a->student?->schoolClass?->name ?? '-' }}</td>
                    <td style="text-align:center;">{{ $a->student?->no_hp ?? '-' }}</td>
                    <td style="text-align:center;">{{ $a->student?->parent_phone ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align:center;">Belum ada peserta didik binaan pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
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
                {{ $signatureCity }}, {{ now()->locale('id')->isoFormat('D MMMM YYYY') }}<br>
                Guru Wali,<br><br><br><br>
                <strong><u>{{ $teacher->name }}</u></strong><br>
                NIP/NUPTK. {{ $teacher->nip_nuptk ?? '-' }}
            </td>
        </tr>
    </table>
</div>
</body>
</html>
