<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Nilai Kelas {{ $kelas->Nama_Kelas }}</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 15px;
        }
        th, td {
            border: 1px solid #444;
            padding: 5px 4px;
            text-align: center;
        }
        th {
            background: #e5e7eb;
            font-weight: bold;
        }
        .title {
            text-align: center;
            margin-bottom: 5px;
        }
        .subtitle {
            text-align: center;
            margin-bottom: 15px;
            font-size: 12px;
        }
    </style>
</head>
<body>

    <h2 class="title">LAPORAN NILAI PER KELAS</h2>
    <p class="subtitle">
        SMP Negeri 1 Tukdana <br>
        Kelas {{ $kelas->Nama_Kelas }}
    </p>

    <table>
        <thead>
            <tr>
                <th style="width: 30px">No</th>
                <th style="text-align:left; padding-left:6px;">Nama Siswa</th>

                @foreach ($mapelList as $m)
                    <th>{{ $m['nama_mapel'] }}</th>
                @endforeach

                <th>Total</th>
                <th>Rata-rata</th>
            </tr>
        </thead>

        <tbody>
        @foreach ($rekap as $i => $r)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td style="text-align:left; padding-left:6px;">{{ $r['nama'] }}</td>

                @foreach ($mapelList as $m)
                    @php
                        $nilai = $r['nilai'][$m['nama_mapel']] ?? '-';
                    @endphp
                    <td>{{ $nilai }}</td>
                @endforeach

                <td>{{ number_format($r['total'], 0) }}</td>
                <td>{{ number_format($r['rata'], 1) }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <br><br>

    <p style="font-size:10px;">
        <strong>KKM:</strong> {{ $kkm }}
    </p>

</body>
</html>
