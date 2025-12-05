<table>
    {{-- Header Sekolah --}}
    <tr>
        <td colspan="5" style="font-weight: bold; font-size: 16px; text-align: center; color: #1F4788;">
            SMP NEGERI 1 TUKDANA
        </td>
    </tr>
    
    {{-- Tahun Ajaran --}}
    <tr>
        <td colspan="5" style="font-weight: bold; font-size: 12px; text-align: center; color: #1F4788;">
            TAHUN AJARAN 2025/2026
        </td>
    </tr>
    
    <tr></tr> {{-- Spacing --}}
    
    {{-- Judul Laporan --}}
    <tr>
        <td colspan="5" style="font-weight: bold; font-size: 14px; text-align: center;">
            LAPORAN DATA SISWA - {{ strtoupper($kelas->Nama_Kelas) }}
        </td>
    </tr>
    
    <tr></tr> {{-- Spacing --}}

    {{-- Header Tabel --}}
    <tr style="background: #2563EB; color: #FFFFFF; text-align: center; font-weight: bold;">
        <th>NO</th>
        <th>NIS</th>
        <th>NAMA</th>
        <th>GENDER</th>
        <th>AGAMA</th>
    </tr>

    {{-- Data Siswa --}}
    @foreach ($siswa as $index => $row)
    <tr style="{{ $index % 2 == 1 ? 'background: #EFF6FF;' : '' }}">
        <td style="text-align: center;">{{ $index + 1 }}</td>
        <td style="text-align: center;">{{ $row->NIS }}</td>
        <td>{{ $row->Nama }}</td>
        <td style="text-align: center;">{{ $row->Gender }}</td>
        <td style="text-align: center;">{{ $row->Agama }}</td>
    </tr>
    @endforeach
    
    <tr></tr> {{-- Spacing --}}
    
    {{-- Footer Info --}}
    <tr>
        <td colspan="5" style="font-size: 10px; text-align: left; font-style: italic;">
            Dicetak pada: {{ date('d F Y H:i:s') }}
        </td>
    </tr>
    
    <tr>
        <td colspan="5" style="font-size: 10px; text-align: left; font-style: italic;">
            Total Siswa: {{ $siswa->count() }} orang
        </td>
    </tr>
</table>