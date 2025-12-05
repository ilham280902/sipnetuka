<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: sans-serif; }
        .header {
            text-align: center;
            border-bottom: 2px solid #000;
            margin-bottom: 10px;
            padding-bottom: 10px;
        }
        .logo {
            width: 70px;
            position: absolute;
            left: 20px;
            top: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            font-size: 12px;
        }
        th, td {
            border: 1px solid #444;
            padding: 6px;
            text-align: center;
        }
        th { background: #f2f2f2; font-weight: bold; }
        .footer {
            margin-top: 20px;
            font-size: 11px;
            text-align: right;
        }
    </style>
</head>
<body>

<img class="logo" src="{{ public_path('images/logo.png') }}">

<div class="header">
    <h3>LAPORAN NILAI SISWA</h3>
    @if($jadwal)
        <p>
            Kelas: <strong>{{ $jadwal->kelas->Nama_Kelas }}</strong> |
            Mapel: <strong>{{ $jadwal->mapel->Nama_Mapel }}</strong><br>
            Tahun Ajaran: <strong>{{ $jadwal->tahunAjaran->Tahun }}</strong>
            ({{ $jadwal->tahunAjaran->Semester }})
        </p>
    @endif
</div>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Siswa</th>
            <th>Rata Nilai Harian</th>
            <th>UTS</th>
            <th>UAS</th>
            <th>Nilai Akhir</th>
        </tr>
    </thead>
    <tbody>
        @foreach($nilai as $i => $n)
        <tr>
            <td>{{ $i+1 }}</td>
            <td style="text-align: left">{{ $n->siswa->Nama }}</td>
            <td>{{ number_format($n->rata_harian, 2) }}</td>
            <td>{{ $n->Nilai_UTS }}</td>
            <td>{{ $n->Nilai_UAS }}</td>
            <td>{{ number_format($n->nilai_akhir, 2) }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<div class="footer">
    Dicetak pada: {{ date('d-m-Y') }}
</div>

</body>
</html>
