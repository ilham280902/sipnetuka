<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Nilai Siswa</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 12px;
            line-height: 1.6;
            padding: 30px;
            color: #000;
        }

        /* Header dengan Logo */
        .school-header {
            display: table;
            width: 100%;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 3px solid #000;
        }

        .header-left {
            display: table-cell;
            width: 80px;
            vertical-align: middle;
            text-align: center;
        }

        .header-center {
            display: table-cell;
            vertical-align: middle;
            text-align: center;
            padding: 0 15px;
        }

        .header-right {
            display: table-cell;
            width: 80px;
            vertical-align: middle;
            text-align: center;
        }

        .logo {
            width: 70px;
            height: 70px;
        }

        .school-header h1 {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 2px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .school-header h2 {
            font-size: 14px;
            font-weight: normal;
            margin-bottom: 3px;
        }

        .school-header .address {
            font-size: 11px;
            font-style: italic;
            margin-bottom: 8px;
        }

        .report-title {
            text-align: center;
            margin: 25px 0 20px 0;
            padding: 10px;
            background: #f5f5f5;
            border: 1px solid #000;
        }

        .report-title h3 {
            font-size: 16px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 5px;
        }

        .report-title .periode {
            font-size: 12px;
            font-weight: normal;
        }

        /* Info Section */
        .info-section {
            margin-bottom: 20px;
            padding: 0;
        }

        .info-table {
            width: 100%;
            border: none;
        }

        .info-table td {
            padding: 4px 0;
            border: none;
            font-size: 12px;
        }

        .info-table td.label {
            width: 150px;
            font-weight: normal;
        }

        .info-table td.separator {
            width: 20px;
            text-align: center;
        }

        .info-table td.value {
            font-weight: normal;
        }

        /* Table Styles */
        .table-wrapper {
            margin-top: 20px;
        }

        table.data-table {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid #000;
        }

        table.data-table th,
        table.data-table td {
            border: 1px solid #000;
            padding: 8px 6px;
        }

        table.data-table thead th {
            background: #e0e0e0;
            font-weight: bold;
            text-align: center;
            font-size: 11px;
            text-transform: uppercase;
        }

        table.data-table tbody td {
            font-size: 11px;
        }

        table.data-table tbody td.no {
            text-align: center;
            width: 40px;
        }

        table.data-table tbody td.nama {
            text-align: left;
            padding-left: 10px;
        }

        table.data-table tbody td.nilai {
            text-align: center;
            width: 80px;
        }

        table.data-table tbody td.nilai-akhir {
            text-align: center;
            width: 80px;
            font-weight: bold;
        }

        /* Summary Section */
        .summary {
            margin-top: 20px;
            border: 1px solid #000;
            padding: 12px;
        }

        .summary-title {
            font-weight: bold;
            margin-bottom: 10px;
            font-size: 12px;
            text-transform: uppercase;
        }

        .summary-table {
            width: 100%;
            border: none;
        }

        .summary-table td {
            padding: 3px 0;
            border: none;
            font-size: 11px;
        }

        .summary-table td.label {
            width: 250px;
        }

        .summary-table td.value {
            font-weight: bold;
            text-align: left;
        }

        /* Signature Section */
        .signature-section {
            margin-top: 40px;
            width: 100%;
        }

        .signature-wrapper {
            float: right;
            width: 250px;
            text-align: center;
        }

        .signature-location {
            text-align: left;
            margin-bottom: 5px;
            font-size: 12px;
        }

        .signature-title {
            text-align: center;
            font-size: 12px;
            margin-bottom: 70px;
        }

        .signature-name {
            font-size: 12px;
            font-weight: bold;
            text-decoration: underline;
            margin-bottom: 2px;
        }

        .signature-nip {
            font-size: 11px;
        }

        /* Footer */
        .footer {
            margin-top: 50px;
            padding-top: 10px;
            border-top: 1px solid #000;
            text-align: center;
            font-size: 10px;
            font-style: italic;
        }

        .clear {
            clear: both;
        }
    </style>
</head>

<body>

    <!-- Header Sekolah -->
    <div class="school-header">
        <div class="header-left">
            @if(file_exists(public_path('images/logo-indramayu.png')))
                <img src="{{ public_path('images/logo-indramayu.png') }}" class="logo" alt="Logo Indramayu">
            @endif
        </div>
        <div class="header-center">
            <h1>PEMERINTAH KABUPATEN INDRAMAYU</h1>
            <h1>DINAS PENDIDIKAN</h1>
            <h1>SMP NEGERI 1 TUKDANA</h1>
            <div class="address">
                Jalan Raya Tukdana No. 123, Tukdana, Indramayu 45252<br>
                Telepon: (0234) 123456 | Email: smpn1tukdana@gmail.com
            </div>
        </div>
        <div class="header-right">
            @if(file_exists($logo))
                <img src="{{ $logo }}" class="logo" alt="Logo Sekolah">
            @endif
        </div>
    </div>

    <!-- Report Title -->
    <div class="report-title">
        <h3>Laporan Nilai Siswa</h3>
        <div class="periode">Tahun Ajaran {{ $taAktif->Tahun }} - Semester {{ $taAktif->Semester }}</div>
    </div>

    <!-- Info Section -->
    <div class="info-section">
        <table class="info-table">
            <tr>
                <td class="label">Kelas</td>
                <td class="separator">:</td>
                <td class="value">{{ $kelas->Nama_Kelas }}</td>
            </tr>
            <tr>
                <td class="label">Mata Pelajaran</td>
                <td class="separator">:</td>
                <td class="value">{{ $mapel->Nama_Mapel }}</td>
            </tr>
            <tr>
                <td class="label">Jumlah Siswa</td>
                <td class="separator">:</td>
                <td class="value">{{ count($nilai) }} Siswa</td>
            </tr>
        </table>
    </div>

    <!-- Table Data Nilai -->
    <div class="table-wrapper">
        <table class="data-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Siswa</th>
                    <th>Rata-rata Harian</th>
                    <th>UTS</th>
                    <th>UAS</th>
                    <th>Nilai Akhir</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $totalRataHarian = 0;
                    $totalUTS = 0;
                    $totalUAS = 0;
                    $totalNilaiAkhir = 0;
                    $jumlahSiswa = count($nilai);
                @endphp

                @foreach ($nilai as $i => $n)
                    @php
                        $totalRataHarian += $n->rata_harian;
                        $totalUTS += $n->Nilai_UTS;
                        $totalUAS += $n->Nilai_UAS;
                        $totalNilaiAkhir += $n->nilai_akhir;
                    @endphp
                    <tr>
                        <td class="no">{{ $i + 1 }}</td>
                        <td class="nama">{{ $n->siswa->Nama }}</td>
                        <td class="nilai">{{ number_format($n->rata_harian, 2) }}</td>
                        <td class="nilai">{{ number_format($n->Nilai_UTS, 2) }}</td>
                        <td class="nilai">{{ number_format($n->Nilai_UAS, 2) }}</td>
                        <td class="nilai-akhir">{{ number_format($n->nilai_akhir, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Summary Statistics -->
    @if($jumlahSiswa > 0)
        <div class="summary">
            <div class="summary-title">Statistik Nilai Kelas</div>
            <table class="summary-table">
                <tr>
                    <td class="label">Rata-rata Nilai Harian Kelas</td>
                    <td class="value">: {{ number_format($totalRataHarian / $jumlahSiswa, 2) }}</td>
                </tr>
                <tr>
                    <td class="label">Rata-rata UTS Kelas</td>
                    <td class="value">: {{ number_format($totalUTS / $jumlahSiswa, 2) }}</td>
                </tr>
                <tr>
                    <td class="label">Rata-rata UAS Kelas</td>
                    <td class="value">: {{ number_format($totalUAS / $jumlahSiswa, 2) }}</td>
                </tr>
                <tr>
                    <td class="label">Rata-rata Nilai Akhir Kelas</td>
                    <td class="value">: {{ number_format($totalNilaiAkhir / $jumlahSiswa, 2) }}</td>
                </tr>
                <tr>
                    <td class="label">Nilai Tertinggi</td>
                    <td class="value">: {{ number_format($nilai->max('nilai_akhir'), 2) }}</td>
                </tr>
                <tr>
                    <td class="label">Nilai Terendah</td>
                    <td class="value">: {{ number_format($nilai->min('nilai_akhir'), 2) }}</td>
                </tr>
            </table>
        </div>
    @endif

    <!-- Signature Section -->
    <div class="signature-section">
        <div class="signature-wrapper">
            <div class="signature-location">
                Tukdana, {{ \Carbon\Carbon::now()->locale('id')->isoFormat('D MMMM Y') }}
            </div>
            <div class="signature-title">
                Guru Mata Pelajaran,
            </div>
            <div class="signature-name">
                ( .............................................. )
            </div>
            <div class="signature-nip">
                NIP. ..........................................
            </div>
        </div>
    </div>

    <div class="clear"></div>

    <!-- Footer -->
    <div class="footer">
        Dicetak pada: {{ \Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM Y - HH:mm') }} WIB
    </div>

</body>

</html>