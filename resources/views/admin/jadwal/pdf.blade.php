<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Jadwal Pelajaran - UPTD SMP Negeri 1 Tukdana</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body { 
            font-family: 'Arial', sans-serif; 
            font-size: 10px;
            padding: 20px;
        }
        
        /* Header Section */
        .header-container {
            display: table;
            width: 100%;
            margin-bottom: 20px;
            border-bottom: 3px solid #000;
            padding-bottom: 15px;
        }
        
        .header-logo-left {
            display: table-cell;
            width: 80px;
            vertical-align: middle;
            text-align: center;
        }
        
        .header-logo-left img {
            width: 70px;
            height: 70px;
        }
        
        .header-content {
            display: table-cell;
            vertical-align: middle;
            text-align: center;
            padding: 0 10px;
        }
        
        .header-logo-right {
            display: table-cell;
            width: 80px;
            vertical-align: middle;
            text-align: center;
        }
        
        .header-logo-right img {
            width: 70px;
            height: 70px;
        }
        
        .header-title {
            font-size: 16px;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 3px;
            color: #1a1a1a;
        }
        
        .header-subtitle {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 5px;
            color: #333;
        }
        
        .header-address {
            font-size: 9px;
            color: #555;
            font-style: italic;
        }
        
        /* Document Title */
        .doc-title {
            text-align: center;
            font-size: 14px;
            font-weight: bold;
            margin: 15px 0 5px 0;
            text-transform: uppercase;
            color: #1a1a1a;
        }
        
        .doc-subtitle {
            text-align: center;
            font-size: 11px;
            margin-bottom: 15px;
            color: #555;
        }
        
        /* Table Styles */
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 10px;
        }
        
        th, td { 
            border: 1px solid #333; 
            padding: 5px; 
            text-align: center;
            vertical-align: middle;
        }
        
        .hari-row th { 
            background: #f0a45f; 
            font-weight: bold; 
            font-size: 11px;
            color: #000;
            padding: 6px;
            text-transform: uppercase;
        }
        
        .kelas-header { 
            background: #d9d9d9; 
            font-weight: bold;
            font-size: 10px;
            padding: 6px;
        }
        
        .jam-col { 
            background: #e8e8e8; 
            font-weight: bold; 
            width: 85px;
            font-size: 9px;
        }
        
        .jadwal-cell {
            font-weight: bold;
            color: #0066cc;
            font-size: 11px;
        }
        
        /* Legend Section */
        .legend-section {
            margin-top: 20px;
            page-break-inside: avoid;
        }
        
        .legend-title { 
            font-weight: bold; 
            font-size: 12px;
            margin-bottom: 8px;
            padding: 5px;
            background: #f0f0f0;
            border-left: 4px solid #0066cc;
            text-transform: uppercase;
        }
        
        .legend-table th {
            background: #0066cc;
            color: white;
            font-weight: bold;
            padding: 6px;
            font-size: 10px;
        }
        
        .legend-table td {
            padding: 5px;
            font-size: 9px;
        }
        
        .legend-table tbody tr:nth-child(even) {
            background: #f9f9f9;
        }
        
        /* Footer */
        .footer {
            margin-top: 30px;
            display: table;
            width: 100%;
        }
        
        .footer-left {
            display: table-cell;
            width: 50%;
            text-align: left;
            font-size: 9px;
            color: #555;
        }
        
        .footer-right {
            display: table-cell;
            width: 50%;
            text-align: right;
            font-size: 9px;
            color: #555;
        }
        
        @media print {
            body {
                padding: 10px;
            }
            
            .header-container {
                page-break-inside: avoid;
            }
            
            .legend-section {
                page-break-before: auto;
            }
        }
    </style>
</head>
<body>

    {{-- Header with Logos --}}
    <div class="header-container">
        {{-- Logo Indramayu (Kiri) --}}
        <div class="header-logo-left">
            <img src="{{ public_path('images/logo-indramayu.png') }}" alt="Logo Indramayu">
        </div>
        
        {{-- School Info (Tengah) --}}
        <div class="header-content">
            <div class="header-title">UPTD SMP NEGERI 1 TUKDANA</div>
            <div class="header-subtitle">DINAS PENDIDIKAN KABUPATEN INDRAMAYU</div>
            <div class="header-address">
                Jl. Raya Tukdana No. 123, Kec. Tukdana, Kab. Indramayu, Jawa Barat 45285
            </div>
        </div>
        
        {{-- Logo Sekolah (Kanan) --}}
        <div class="header-logo-right">
            <img src="{{ public_path('images/logo-sekolah.png') }}" alt="Logo Sekolah">
        </div>
    </div>

    {{-- Document Title --}}
    <div class="doc-title">Jadwal Pembelajaran</div>
    <div class="doc-subtitle">
        Tahun Ajaran {{ $tahun_ajaran->Tahun }} - Semester {{ $tahun_ajaran->Semester }}
    </div>

    {{-- Jadwal Table --}}
    <table>
        <thead>
            <tr>
                <th class="jam-col">Waktu</th>
                @foreach($kelas as $k)
                    <th class="kelas-header">{{ $k->Nama_Kelas }}</th>
                @endforeach
            </tr>
        </thead>

        <tbody>
        @foreach($hariList as $hari)
            <tr class="hari-row">
                <th colspan="{{ count($kelas) + 1 }}">{{ strtoupper($hari) }}</th>
            </tr>

            @foreach($jam as $slot)
                <tr>
                    <td class="jam-col">
                        {{ substr($slot->Jam_Mulai, 0, 5) }} - {{ substr($slot->Jam_Selesai, 0, 5) }}
                    </td>

                    @foreach($kelas as $k)
                        @php
                            $item = $jadwal->first(function($j) use ($k, $hari, $slot) {
                                return $j->Id_Kelas == $k->Id_Kelas &&
                                       $j->Hari == $hari &&
                                       $j->Jam_Mulai == $slot->Jam_Mulai;
                            });
                        @endphp

                        <td class="{{ $item ? 'jadwal-cell' : '' }}">
                            {{ $item->Id_Jadwal ?? '-' }}
                        </td>
                    @endforeach
                </tr>
            @endforeach
        @endforeach
        </tbody>
    </table>

    {{-- Legend Section --}}
    <div class="legend-section">
        <div class="legend-title">Daftar Kode Jadwal</div>
        <table class="legend-table">
            <thead>
                <tr>
                    <th style="width: 50px;">Kode</th>
                    <th style="width: 35%;">Guru Pengajar</th>
                    <th style="width: 35%;">Mata Pelajaran</th>
                    <th style="width: 15%;">Kelas</th>
                </tr>
            </thead>
            <tbody>
                @foreach($legend as $l)
                <tr>
                    <td style="font-weight: bold; color: #0066cc;">{{ $l->Id_Jadwal }}</td>
                    <td style="text-align: left;">{{ $l->guru->Nama ?? '-' }}</td>
                    <td style="text-align: left;">{{ $l->mapel->Nama_Mapel ?? '-' }}</td>
                    <td>{{ $l->kelas->Nama_Kelas ?? '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Footer --}}
    <div class="footer">
        <div class="footer-left">
            Dicetak pada: {{ date('d F Y H:i:s') }}
        </div>
        <div class="footer-right">
            Total Jadwal: {{ $legend->count() }}
        </div>
    </div>

</body>
</html>