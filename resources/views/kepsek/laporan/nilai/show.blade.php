@extends('layouts.app')

@section('content')
<div class="p-6 bg-gray-50 min-h-screen">

    {{-- Header Section --}}
    <div class="mb-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Laporan Nilai Siswa</h1>
                <div class="flex items-center mt-2 space-x-3">
                    <span class="inline-flex items-center px-3 py-1 rounded-lg text-sm font-semibold bg-blue-100 text-blue-800">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                        {{ $mapel->Nama_Mapel }}
                    </span>
                    <span class="inline-flex items-center px-3 py-1 rounded-lg text-sm font-semibold bg-purple-100 text-purple-800">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                        {{ $kelas->Nama_Kelas }}
                    </span>
                </div>
            </div>
            <div class="flex items-center space-x-3">
                <a href="{{ route('kepsek.laporan.nilai') }}"
                   class="inline-flex items-center px-4 py-2.5 bg-gray-600 text-white font-semibold rounded-lg hover:bg-gray-700 transition-all duration-200 shadow-lg hover:shadow-xl">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Kembali
                </a>
                <a href="{{ route('kepsek.laporan.nilai.exportPdf', [
                    'kelas_id' => $kelas->Id_Kelas,
                    'mapel_id' => $mapel->Id_Mapel
                ]) }}"
                   class="inline-flex items-center px-4 py-2.5 bg-red-600 text-white font-semibold rounded-lg hover:bg-red-700 transition-all duration-200 shadow-lg hover:shadow-xl">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Export PDF
                </a>
            </div>
        </div>
    </div>

    {{-- Statistics Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-6">
        {{-- Total Siswa --}}
        <div class="bg-white rounded-lg shadow-lg p-4 border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-600 font-medium">Total Siswa</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1">{{ $nilai->count() }}</p>
                </div>
                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z" />
                    </svg>
                </div>
            </div>
        </div>

        {{-- Rata-rata Kelas --}}
        <div class="bg-white rounded-lg shadow-lg p-4 border-l-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-600 font-medium">Rata-rata</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1">
                        {{ $nilai->count() > 0 ? number_format($nilai->avg('nilai_akhir'), 1) : '0' }}
                    </p>
                </div>
                <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                    <svg class="w-6 h-6 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                </div>
            </div>
        </div>

        {{-- Nilai Tertinggi --}}
        <div class="bg-white rounded-lg shadow-lg p-4 border-l-4 border-purple-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-600 font-medium">Tertinggi</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1">
                        {{ $nilai->count() > 0 ? number_format($nilai->max('nilai_akhir'), 0) : '0' }}
                    </p>
                </div>
                <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center">
                    <svg class="w-6 h-6 text-purple-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M12 7a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0V8.414l-4.293 4.293a1 1 0 01-1.414 0L8 10.414l-4.293 4.293a1 1 0 01-1.414-1.414l5-5a1 1 0 011.414 0L11 10.586 14.586 7H12z" clip-rule="evenodd" />
                    </svg>
                </div>
            </div>
        </div>

        {{-- Nilai Terendah --}}
        <div class="bg-white rounded-lg shadow-lg p-4 border-l-4 border-orange-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-600 font-medium">Terendah</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1">
                        {{ $nilai->count() > 0 ? number_format($nilai->min('nilai_akhir'), 0) : '0' }}
                    </p>
                </div>
                <div class="w-10 h-10 bg-orange-100 rounded-full flex items-center justify-center">
                    <svg class="w-6 h-6 text-orange-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M12 13a1 1 0 100 2h5a1 1 0 001-1V9a1 1 0 10-2 0v2.586l-4.293-4.293a1 1 0 00-1.414 0L8 9.586 3.707 5.293a1 1 0 00-1.414 1.414l5 5a1 1 0 001.414 0L11 9.414 14.586 13H12z" clip-rule="evenodd" />
                    </svg>
                </div>
            </div>
        </div>

        {{-- Siswa Tuntas --}}
        <div class="bg-white rounded-lg shadow-lg p-4 border-l-4 border-teal-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-600 font-medium">Tuntas</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1">
                        {{ $nilai->where('nilai_akhir', '>=', 75)->count() }}
                    </p>
                </div>
                <div class="w-10 h-10 bg-teal-100 rounded-full flex items-center justify-center">
                    <svg class="w-6 h-6 text-teal-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                </div>
            </div>
        </div>
    </div>

    {{-- Table Section --}}
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        {{-- Table Header --}}
        <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-gray-50 to-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-semibold text-gray-800">Daftar Nilai Siswa</h2>
                    <p class="text-sm text-gray-600 mt-1">
                        {{ $kelas->Nama_Kelas }} - {{ $mapel->Nama_Mapel }}
                    </p>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="text-right">
                        <p class="text-xs text-gray-500">KKM</p>
                        <p class="text-xl font-bold text-blue-600">75</p>
                    </div>
                    <div class="h-12 w-px bg-gray-300"></div>
                    <div class="text-right">
                        <p class="text-xs text-gray-500">Total Siswa</p>
                        <p class="text-xl font-bold text-gray-800">{{ $nilai->count() }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Table Content --}}
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gradient-to-r from-blue-600 to-blue-700 text-white">
                        <th class="px-6 py-4 text-left text-sm font-semibold">No</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold">Nama Siswa</th>
                        <th class="px-6 py-4 text-center text-sm font-semibold">Rata-rata Harian</th>
                        <th class="px-6 py-4 text-center text-sm font-semibold">UTS</th>
                        <th class="px-6 py-4 text-center text-sm font-semibold">UAS</th>
                        <th class="px-6 py-4 text-center text-sm font-semibold">Nilai Akhir</th>
                        <th class="px-6 py-4 text-center text-sm font-semibold">Status</th>
                        <th class="px-6 py-4 text-center text-sm font-semibold">Keterangan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($nilai as $n)
                        @php
                            $kkm = 75;
                            $isTuntas = $n->nilai_akhir >= $kkm;
                        @endphp
                        <tr class="hover:bg-blue-50 transition-colors duration-150 {{ $isTuntas ? '' : 'bg-red-50' }}">
                            <td class="px-6 py-4 text-sm text-gray-700">
                                <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-gray-200 font-semibold text-gray-700">
                                    {{ $loop->iteration }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-gradient-to-br from-purple-500 to-pink-600 rounded-full flex items-center justify-center text-white font-semibold shadow-md">
                                        {{ strtoupper(substr($n->siswa->Nama ?? 'N', 0, 1)) }}
                                    </div>
                                    <div>
                                        <p class="text-sm font-semibold text-gray-900">{{ $n->siswa->Nama ?? '-' }}</p>
                                        <p class="text-xs text-gray-500">{{ $n->siswa->NIS ?? '-' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="text-sm font-semibold text-gray-900">{{ number_format($n->rata_harian, 1) }}</span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex items-center justify-center w-12 h-12 rounded-full text-base font-bold
                                    @if($n->Nilai_UTS >= 80) bg-green-100 text-green-700
                                    @elseif($n->Nilai_UTS >= 70) bg-blue-100 text-blue-700
                                    @elseif($n->Nilai_UTS >= 60) bg-yellow-100 text-yellow-700
                                    @else bg-red-100 text-red-700
                                    @endif">
                                    {{ $n->Nilai_UTS }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex items-center justify-center w-12 h-12 rounded-full text-base font-bold
                                    @if($n->Nilai_UAS >= 80) bg-green-100 text-green-700
                                    @elseif($n->Nilai_UAS >= 70) bg-blue-100 text-blue-700
                                    @elseif($n->Nilai_UAS >= 60) bg-yellow-100 text-yellow-700
                                    @else bg-red-100 text-red-700
                                    @endif">
                                    {{ $n->Nilai_UAS }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex items-center justify-center w-16 h-16 rounded-full text-xl font-bold shadow-lg
                                    @if($n->nilai_akhir >= 80) bg-gradient-to-br from-green-400 to-green-600 text-white
                                    @elseif($n->nilai_akhir >= 70) bg-gradient-to-br from-blue-400 to-blue-600 text-white
                                    @elseif($n->nilai_akhir >= 60) bg-gradient-to-br from-yellow-400 to-yellow-600 text-white
                                    @else bg-gradient-to-br from-red-400 to-red-600 text-white
                                    @endif">
                                    {{ number_format($n->nilai_akhir, 0) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($isTuntas)
                                    <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-bold bg-green-100 text-green-800 border border-green-300">
                                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                        </svg>
                                        TUNTAS
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-bold bg-red-100 text-red-800 border border-red-300">
                                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                        </svg>
                                        BELUM TUNTAS
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                @php
                                    $selisih = $n->nilai_akhir - $kkm;
                                @endphp
                                @if($isTuntas)
                                    <span class="text-xs text-green-700 font-medium">
                                        {{ $selisih > 0 ? '+' . number_format($selisih, 1) : '' }} dari KKM
                                    </span>
                                @else
                                    <span class="text-xs text-red-700 font-medium">
                                        {{ number_format(abs($selisih), 1) }} di bawah KKM
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center">
                                <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                <p class="text-gray-500 font-medium text-lg">Data nilai tidak ditemukan</p>
                                <p class="text-gray-400 text-sm mt-1">Belum ada data nilai untuk kelas dan mata pelajaran ini</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Table Footer Summary --}}
        <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-center">
                <div class="p-3 bg-white rounded-lg shadow-sm">
                    <p class="text-xs text-gray-600 font-medium mb-1">Total Siswa</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $nilai->count() }}</p>
                </div>
                <div class="p-3 bg-white rounded-lg shadow-sm">
                    <p class="text-xs text-gray-600 font-medium mb-1">Tuntas</p>
                    <p class="text-2xl font-bold text-green-600">{{ $nilai->where('nilai_akhir', '>=', 75)->count() }}</p>
                </div>
                <div class="p-3 bg-white rounded-lg shadow-sm">
                    <p class="text-xs text-gray-600 font-medium mb-1">Belum Tuntas</p>
                    <p class="text-2xl font-bold text-red-600">{{ $nilai->where('nilai_akhir', '<', 75)->count() }}</p>
                </div>
                <div class="p-3 bg-white rounded-lg shadow-sm">
                    <p class="text-xs text-gray-600 font-medium mb-1">% Ketuntasan</p>
                    <p class="text-2xl font-bold text-blue-600">
                        {{ $nilai->count() > 0 ? number_format(($nilai->where('nilai_akhir', '>=', 75)->count() / $nilai->count()) * 100, 1) : '0' }}%
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- Info Note --}}
    <div class="mt-6 bg-blue-50 border-l-4 border-blue-500 p-4 rounded-lg">
        <div class="flex items-start">
            <svg class="w-6 h-6 text-blue-600 mr-3 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
            </svg>
            <div>
                <h3 class="text-sm font-semibold text-blue-800 mb-1">Keterangan</h3>
                <ul class="text-sm text-blue-700 space-y-1">
                    <li>• Baris berwarna merah muda menandakan siswa yang belum tuntas (nilai di bawah KKM)</li>
                    <li>• Nilai Akhir dihitung dari: (Rata-rata Harian × 40%) + (UTS × 30%) + (UAS × 30%)</li>
                    <li>• KKM (Kriteria Ketuntasan Minimal) untuk mata pelajaran ini adalah <strong>75</strong></li>
                </ul>
            </div>
        </div>
    </div>

</div>
@endsection