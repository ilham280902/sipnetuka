<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Rekap Nilai</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: center; }
        th { background: #eee; }
        h2, h3 { text-align: center; }
    </style>
</head>
<body>

<h2>Rekap Nilai Siswa</h2>
<h3>Kelas: {{ $kelas->Nama_Kelas }}</h3>

<table>
    <thead>
        <tr>
            <th>Nama Siswa</th>
            @foreach ($mapelList as $m)
                <th>{{ $m['nama_mapel'] }}</th>
            @endforeach
            <th>Total</th>
            <th>Rata-rata</th>
        </tr>
    </thead>

    <tbody>
        @foreach ($rekap as $r)
            <tr>
                <td>{{ $r['nama'] }}</td>
                @foreach ($mapelList as $m)
                    <td>{{ $r['nilai'][$m['nama_mapel']] ?? 0 }}</td>
                @endforeach
                <td>{{ $r['total'] }}</td>
                <td>{{ $r['rata'] }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>
