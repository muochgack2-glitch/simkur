<html xmlns:o="urn:schemas-microsoft-com:office:office"
      xmlns:w="urn:schemas-microsoft-com:office:word"
      xmlns="http://www.w3.org/TR/REC-html40">
<head>
    <meta charset="UTF-8">
    <title>Jurnal Pertemuan Guru Wali</title>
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
        table.meta td { padding: 2pt 3pt; vertical-align: top; }
        .sec-title { font-weight: bold; font-size: 10.5pt; margin: 10pt 0 4pt 0; text-transform: uppercase; }
        table.box { width: 100%; border-collapse: collapse; margin-bottom: 6pt; }
        table.box td {
            border: 1pt solid #000000;
            padding: 6pt 8pt;
            vertical-align: top;
            font-size: 10.5pt;
        }
        table.att { width: 100%; border-collapse: collapse; font-size: 10pt; }
        table.att th, table.att td { border: 1pt solid #000000; padding: 4pt 6pt; }
        table.att th { background-color: #f3f4f6; text-align: center; font-weight: bold; }
        .rekap { margin-top: 5pt; font-size: 10pt; }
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
        <h1>Jurnal Pertemuan Guru Wali</h1>
        <p>Tahun Pelajaran {{ $period?->academicYear?->name ?? '-' }}</p>
    </div>

    <table class="meta">
        <tr>
            <td style="width:20%;">Nama Guru Wali</td>
            <td style="width:32%;">: {{ $teacher?->name ?? '-' }}</td>
            <td style="width:18%;">Hari / Tanggal</td>
            <td style="width:30%;">: {{ $isTemplate ? '........................................' : $journal->meeting_date->locale('id')->isoFormat('dddd, D MMMM YYYY') }}</td>
        </tr>
        <tr>
            <td>NIP / NUPTK</td>
            <td>: {{ $teacher?->nip_nuptk ?? '-' }}</td>
            <td>Periode Bulan</td>
            <td>: {{ $isTemplate ? '........................................' : \Carbon\Carbon::createFromFormat('Y-m', $journal->month_period)->locale('id')->isoFormat('MMMM YYYY') }}</td>
        </tr>
        <tr>
            <td>Jenis Pertemuan</td>
            <td>: {{ $isTemplate ? 'Perdana / Rutin / Khusus *' : $journal->meeting_type_label }}</td>
            <td>Mode Pertemuan</td>
            <td>: {{ $isTemplate ? 'Kelompok / Individu *' : $journal->meeting_mode_label }}</td>
        </tr>
        <tr>
            <td>Tema / Topik</td>
            <td colspan="3">: <strong>{{ $isTemplate ? '..................................................................................................' : $journal->topic }}</strong></td>
        </tr>
    </table>

    <div class="sec-title">A. Ringkasan / Hasil Pertemuan</div>
    <table class="box">
        <tr>
            <td style="height:75pt;">
                @if($isTemplate)
                    <br><br><br>
                @else
                    {!! nl2br(e($journal->summary)) !!}
                @endif
            </td>
        </tr>
    </table>

    <div class="sec-title">B. Rencana Tindak Lanjut</div>
    <table class="box">
        <tr>
            <td style="height:50pt;">
                @if($isTemplate)
                    <br><br>
                @else
                    {!! nl2br(e($journal->follow_up ?: '-')) !!}
                @endif
            </td>
        </tr>
    </table>

    <div class="sec-title">C. Daftar Hadir Peserta Didik Binaan</div>
    <table class="att">
        <thead>
            <tr>
                <th style="width:30pt;">No</th>
                <th style="width:70pt;">NIS</th>
                <th>Nama Peserta Didik</th>
                <th style="width:75pt;">Kelas</th>
                <th style="width:65pt;">Status</th>
                <th style="width:110pt;">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @if($isTemplate)
                @forelse($students as $i => $a)
                    <tr>
                        <td style="text-align:center;">{{ $i + 1 }}</td>
                        <td style="text-align:center;">{{ $a->student?->nis ?? '-' }}</td>
                        <td>{{ $a->student?->name ?? '-' }}</td>
                        <td style="text-align:center;">{{ $a->student?->schoolClass?->name ?? '-' }}</td>
                        <td style="text-align:center;">H / I / S / A</td>
                        <td>&nbsp;</td>
                    </tr>
                @empty
                    @for($i = 1; $i <= 8; $i++)
                        <tr>
                            <td style="text-align:center;">{{ $i }}</td>
                            <td>&nbsp;</td>
                            <td>&nbsp;</td>
                            <td>&nbsp;</td>
                            <td style="text-align:center;">H / I / S / A</td>
                            <td>&nbsp;</td>
                        </tr>
                    @endfor
                @endforelse
            @else
                @foreach($attendances as $i => $att)
                    <tr>
                        <td style="text-align:center;">{{ $i + 1 }}</td>
                        <td style="text-align:center;">{{ $att->student?->nis ?? '-' }}</td>
                        <td>{{ $att->student?->name ?? '-' }}</td>
                        <td style="text-align:center;">{{ $att->student?->schoolClass?->name ?? '-' }}</td>
                        <td style="text-align:center;">{{ $att->status_label }}</td>
                        <td>{{ $att->note ?? '' }}</td>
                    </tr>
                @endforeach
            @endif
        </tbody>
    </table>

    @if($isTemplate)
        <div class="rekap"><em>* Coret yang tidak perlu. Status kehadiran: H = Hadir, I = Izin, S = Sakit, A = Alpha.</em></div>
    @else
        <div class="rekap">
            <strong>Rekap Kehadiran:</strong>
            Hadir = {{ $attendances->where('status', 'hadir')->count() }} &nbsp;|&nbsp;
            Izin = {{ $attendances->where('status', 'izin')->count() }} &nbsp;|&nbsp;
            Sakit = {{ $attendances->where('status', 'sakit')->count() }} &nbsp;|&nbsp;
            Alpha = {{ $attendances->where('status', 'alpha')->count() }}
        </div>
    @endif

    @if(!$isTemplate && ($attachmentDataUri || $journal->attachment_path))
        <div class="sec-title">D. Dokumentasi / Lampiran</div>
        <table class="box">
            <tr>
                <td style="text-align:center;">
                    @if($attachmentDataUri)
                        <img src="{{ $attachmentDataUri }}" style="max-width:15cm; max-height:9cm; height:auto;" alt="Dokumentasi">
                    @else
                        Lampiran dokumen PDF terlampir: {{ basename($journal->attachment_path) }}
                    @endif
                </td>
            </tr>
        </table>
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
</div>
</body>
</html>
