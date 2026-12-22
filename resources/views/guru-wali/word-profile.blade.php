<html xmlns:o="urn:schemas-microsoft-com:office:office"
      xmlns:w="urn:schemas-microsoft-com:office:word"
      xmlns="http://www.w3.org/TR/REC-html40">
<head>
    <meta charset="UTF-8">
    <title>Biodata &amp; Profil Awal Peserta Didik Binaan</title>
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
            margin: 1.4cm 1.5cm 1.4cm 1.5cm;
            mso-header-margin: 1cm;
            mso-footer-margin: 1cm;
        }
        div.WordSection1 { page: WordSection1; }
        body {
            font-family: "Times New Roman", Times, serif;
            font-size: 10.5pt;
            color: #000000;
            line-height: 1.3;
        }
        .kop-fallback {
            text-align: center;
            border-bottom: 3pt double #000000;
            padding-bottom: 6pt;
            margin-bottom: 10pt;
        }
        .title { text-align: center; margin: 6pt 0 10pt 0; }
        .title h1 { margin: 0; font-size: 12.5pt; text-transform: uppercase; text-decoration: underline; }
        .title p { margin: 2pt 0 0 0; font-size: 10pt; }
        table.meta { width: 100%; border-collapse: collapse; margin-bottom: 8pt; font-size: 10pt; }
        table.meta td { padding: 2pt 3pt; vertical-align: top; }
        .sec-title { font-weight: bold; font-size: 10pt; margin: 8pt 0 3pt 0; text-transform: uppercase; }
        table.bio { width: 100%; border-collapse: collapse; margin-bottom: 6pt; font-size: 10pt; }
        table.bio td, table.bio th {
            border: 1pt solid #000000;
            padding: 3.5pt 6pt;
            vertical-align: top;
        }
        table.bio th { background-color: #f3f4f6; text-align: left; font-weight: bold; }
        table.box { width: 100%; border-collapse: collapse; margin-bottom: 5pt; }
        table.box td {
            border: 1pt solid #000000;
            padding: 5pt 7pt;
            vertical-align: top;
            font-size: 10pt;
        }
        table.ttd { width: 100%; border-collapse: collapse; margin-top: 18pt; font-size: 10pt; }
        table.ttd td { width: 50%; text-align: center; vertical-align: top; }
    </style>
</head>
<body>
<div class="WordSection1">
    @if($kopDataUri)
        <p style="margin:0 0 6pt 0; text-align:center;">
            <img src="{{ $kopDataUri }}" style="width:100%; max-width:17.8cm; height:auto;" alt="Kop Surat">
        </p>
    @else
        <div class="kop-fallback">
            <p style="margin:0; font-size:14pt; font-weight:bold; text-transform:uppercase;">{{ $schoolName }}</p>
        </div>
    @endif

    <div class="title">
        <h1>Biodata &amp; Profil Awal Peserta Didik Binaan</h1>
        <p>Program Guru Wali — {{ $period?->name ?? '-' }} (Tahun Pelajaran {{ $period?->academicYear?->name ?? '-' }})</p>
    </div>

    <div class="sec-title">I. Identitas Guru Wali</div>
    <table class="bio">
        <tr>
            <td style="width:28%;">Nama</td>
            <td style="width:72%;"><strong>{{ $teacher?->name ?? '-' }}</strong></td>
        </tr>
        <tr>
            <td>Tempat, Tanggal Lahir</td>
            <td>&nbsp;</td>
        </tr>
        <tr>
            <td>NIP / NUPTK</td>
            <td>{{ $teacher?->nip_nuptk ?? '-' }}</td>
        </tr>
        <tr>
            <td>Alamat</td>
            <td>&nbsp;</td>
        </tr>
        <tr>
            <td>Nama Sekolah</td>
            <td>{{ $schoolName }}</td>
        </tr>
        <tr>
            <td>Alamat Sekolah</td>
            <td>{{ $schoolAddress ?? '-' }}</td>
        </tr>
        <tr>
            <td>Mata Pelajaran yang Diampu</td>
            <td>&nbsp;</td>
        </tr>
        <tr>
            <td>Jabatan</td>
            <td>Guru / Guru Wali</td>
        </tr>
    </table>

    <div class="sec-title">II. Biodata Siswa Binaan</div>
    <table class="bio">
        <thead>
            <tr>
                <th style="width:32%;">Parameter Data</th>
                <th style="width:68%;">Isian Data Siswa</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Nama Lengkap Siswa</td>
                <td><strong>{{ $isTemplate ? '' : ($student?->name ?? '-') }}</strong>&nbsp;</td>
            </tr>
            <tr>
                <td>Tempat, Tanggal Lahir</td>
                <td>
                    @if(!$isTemplate && $student?->birth_date)
                        {{ \Carbon\Carbon::parse($student->birth_date)->locale('id')->isoFormat('D MMMM YYYY') }}
                    @else
                        &nbsp;
                    @endif
                </td>
            </tr>
            <tr>
                <td>Kelas / No. HP</td>
                <td>
                    @if(!$isTemplate && $student)
                        {{ $student->schoolClass?->name ?? '-' }} / {{ $student->no_hp ?? '-' }}
                    @else
                        &nbsp;
                    @endif
                </td>
            </tr>
            <tr>
                <td>Alamat / Tempat Tinggal</td>
                <td style="height:26pt;">&nbsp;</td>
            </tr>
            <tr>
                <td>Nama Ibu &amp; No. HP</td>
                <td>&nbsp;</td>
            </tr>
            <tr>
                <td>Nama Ayah &amp; No. HP</td>
                <td>
                    @if(!$isTemplate && filled($student?->parent_name))
                        {{ $student->parent_name }} / {{ $student->parent_phone ?? '-' }}
                    @elseif(!$isTemplate && filled($student?->parent_phone))
                        - / {{ $student->parent_phone }}
                    @else
                        &nbsp;
                    @endif
                </td>
            </tr>
            <tr>
                <td>Riwayat Penyakit</td>
                <td>&nbsp;</td>
            </tr>
            <tr>
                <td>Prestasi Sebelumnya</td>
                <td>&nbsp;</td>
            </tr>
            <tr>
                <td>Media Sosial yang Digunakan</td>
                <td>&nbsp;</td>
            </tr>
        </tbody>
    </table>

    <div class="sec-title">III. Profil Awal Pendampingan</div>
    <table class="bio">
        <tr>
            <td style="width:32%; font-weight:bold;">A. Kondisi Awal Peserta Didik</td>
            <td style="height:40pt;">
                @if(!$isTemplate && filled($profile?->kondisi_awal))
                    {!! nl2br(e($profile->kondisi_awal)) !!}
                @else
                    &nbsp;
                @endif
            </td>
        </tr>
        <tr>
            <td style="font-weight:bold;">B. Minat, Bakat &amp; Potensi</td>
            <td style="height:34pt;">
                @if(!$isTemplate && filled($profile?->minat_bakat))
                    {!! nl2br(e($profile->minat_bakat)) !!}
                @else
                    &nbsp;
                @endif
            </td>
        </tr>
        <tr>
            <td style="font-weight:bold;">C. Harapan &amp; Target Pendampingan</td>
            <td style="height:34pt;">
                @if(!$isTemplate && filled($profile?->harapan))
                    {!! nl2br(e($profile->harapan)) !!}
                @else
                    &nbsp;
                @endif
            </td>
        </tr>
        <tr>
            <td style="font-weight:bold;">D. Catatan Penting Lainnya</td>
            <td style="height:30pt;">
                @if(!$isTemplate && filled($profile?->catatan_penting))
                    {!! nl2br(e($profile->catatan_penting)) !!}
                @else
                    &nbsp;
                @endif
            </td>
        </tr>
    </table>

    <table class="ttd">
        <tr>
            <td>
                Mengetahui,<br>
                Kepala {{ $schoolName }}<br><br><br>
                <strong><u>{{ $principalName ?: '........................................' }}</u></strong><br>
                NIY. {{ $principalNiy ?: '........................' }}
            </td>
            <td>
                {{ $signatureCity }}, {{ $isTemplate ? '............................ 20...' : now()->locale('id')->isoFormat('D MMMM YYYY') }}<br>
                Guru Wali,<br><br><br>
                <strong><u>{{ $teacher?->name ?? '-' }}</u></strong><br>
                NIP/NUPTK. {{ $teacher?->nip_nuptk ?? '-' }}
            </td>
        </tr>
    </table>

    @if($isTemplate)
        <br clear="all" style="page-break-before:always; mso-break-type:section-break;">
        <div class="title" style="margin-top:6pt;">
            <h1 style="font-size:12pt;">Panduan &amp; Contoh Pengisian Faktual</h1>
            <p>Biodata &amp; Profil Awal Peserta Didik Binaan — <em>(Tidak perlu dicetak jika hanya membutuhkan formulir kosong pada Halaman 1)</em></p>
        </div>

        <table class="box" style="background-color:#f8fafc;">
            <tr>
                <td>
                    <strong>Penjelasan Singkat:</strong><br>
                    Formulir <strong>Biodata &amp; Profil Awal</strong> diisi <strong>1 kali di awal periode</strong> untuk setiap Peserta Didik Binaan. Tujuannya agar Guru Wali mengenal identitas personal, latar belakang keluarga, riwayat kesehatan, potensi, dan kebutuhan pendampingan siswa secara utuh.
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

        <table class="bio" style="font-size:9.8pt;">
            <thead>
                <tr>
                    <th style="width:32%;">Bagian</th>
                    <th>Contoh Isi</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>Riwayat Penyakit</strong></td>
                    <td>Tidak ada riwayat penyakit berat (pernah alergi debu ringan).</td>
                </tr>
                <tr>
                    <td><strong>Prestasi Sebelumnya</strong></td>
                    <td>Juara 2 lomba desain poster tingkat SMP tahun 2025.</td>
                </tr>
                <tr>
                    <td><strong>Media Sosial yang Digunakan</strong></td>
                    <td>Instagram: @ahmadbagus_ (aktif), WhatsApp.</td>
                </tr>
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
