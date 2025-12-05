@extends('layouts.app')

@section('content')

    <div class="p-6 bg-gray-50 min-h-screen">

        {{-- Header Section --}}
        <div class="mb-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800">Rekap Nilai</h1>
                    <p class="text-gray-600 mt-1">Kelas {{ $kelas->Nama_Kelas }} - SMP Negeri 1 Tukdana</p>
                </div>
                <div class="flex items-center space-x-2">
                    {{-- Tombol Input Nilai Harian --}}
                    <a href="{{ route('nilai_harian.index') }}"
                        class="inline-flex items-center px-4 py-2.5 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition-all duration-200 shadow-lg hover:shadow-xl">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        Input Harian
                    </a>

                    {{-- Tombol Input Nilai Akhir --}}
                    <a href="{{ route('walikelas.nilai.index') }}"
                        class="inline-flex items-center px-4 py-2.5 bg-indigo-600 text-white font-semibold rounded-lg hover:bg-indigo-700 transition-all duration-200 shadow-lg hover:shadow-xl">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                        </svg>
                        Input Akhir
                    </a>

                    {{-- Tombol Cetak --}}
                    <a href="{{ route('walikelas.rekap.exportpdf') }}"
                        class="inline-flex items-center px-4 py-2.5 bg-red-600 text-white font-semibold rounded-lg hover:bg-red-700 transition-all duration-200 shadow-lg hover:shadow-xl">

                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        Export PDF
                    </a>
                </div>
            </div>
        </div>

        {{-- Info Cards --}}
        <div class="mb-4 grid grid-cols-2 md:grid-cols-4 gap-3">
            <div class="bg-white rounded-lg shadow p-3 border-l-4 border-blue-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs text-gray-600 font-medium">Total Siswa</p>
                        <p class="text-xl font-bold text-gray-900 mt-0.5">{{ count($rekap) }}</p>
                    </div>
                    <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                        <svg class="w-5 h-5 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                            <path
                                d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-3 border-l-4 border-green-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs text-gray-600 font-medium">Mata Pelajaran</p>
                        <p class="text-xl font-bold text-gray-900 mt-0.5">{{ count($mapelList) }}</p>
                    </div>
                    <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                        <svg class="w-5 h-5 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                            <path
                                d="M9 4.804A7.968 7.968 0 005.5 4c-1.255 0-2.443.29-3.5.804v10A7.969 7.969 0 015.5 14c1.669 0 3.218.51 4.5 1.385A7.962 7.962 0 0114.5 14c1.255 0 2.443.29 3.5.804v-10A7.968 7.968 0 0014.5 4c-1.255 0-2.443.29-3.5.804V12a1 1 0 11-2 0V4.804z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-3 border-l-4 border-purple-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs text-gray-600 font-medium">Rata-rata Kelas</p>
                        <p class="text-xl font-bold text-gray-900 mt-0.5">
                            {{ count($rekap) > 0 ? number_format(collect($rekap)->avg('rata'), 1) : '0' }}
                        </p>
                    </div>
                    <div class="w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center">
                        <svg class="w-5 h-5 text-purple-600" fill="currentColor" viewBox="0 0 20 20">
                            <path
                                d="M2 11a1 1 0 011-1h2a1 1 0 011 1v5a1 1 0 01-1 1H3a1 1 0 01-1-1v-5zM8 7a1 1 0 011-1h2a1 1 0 011 1v9a1 1 0 01-1 1H9a1 1 0 01-1-1V7zM14 4a1 1 0 011-1h2a1 1 0 011 1v12a1 1 0 01-1 1h-2a1 1 0 01-1-1V4z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-3 border-l-4 border-orange-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs text-gray-600 font-medium">Nilai Tertinggi</p>
                        <p class="text-xl font-bold text-gray-900 mt-0.5">
                            {{ count($rekap) > 0 ? number_format(collect($rekap)->max('rata'), 1) : '0' }}
                        </p>
                    </div>
                    <div class="w-8 h-8 bg-orange-100 rounded-full flex items-center justify-center">
                        <svg class="w-5 h-5 text-orange-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M5 2a1 1 0 011 1v1h1a1 1 0 010 2H6v1a1 1 0 01-2 0V6H3a1 1 0 010-2h1V3a1 1 0 011-1zm0 10a1 1 0 011 1v1h1a1 1 0 110 2H6v1a1 1 0 11-2 0v-1H3a1 1 0 110-2h1v-1a1 1 0 011-1zM12 2a1 1 0 01.967.744L14.146 7.2 17.5 9.134a1 1 0 010 1.732l-3.354 1.935-1.18 4.455a1 1 0 01-1.933 0L9.854 12.8 6.5 10.866a1 1 0 010-1.732l3.354-1.935 1.18-4.455A1 1 0 0112 2z"
                                clip-rule="evenodd" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        {{-- Table Section --}}
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            {{-- Table Header --}}
            <div class="px-4 py-3 border-b border-gray-200 bg-gray-50">
                <div class="flex items-center justify-between">
                    <h2 class="text-base font-semibold text-gray-800">Rekap Nilai Siswa</h2>
                    <span class="text-xs text-gray-600">
                        Kelas: <span class="font-semibold text-gray-800">{{ $kelas->Nama_Kelas }}</span>
                    </span>
                </div>
            </div>

            {{-- Table Content --}}
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-gradient-to-r from-blue-600 to-blue-700 text-white">
                            <th class="px-3 py-3 text-center text-xs font-semibold w-12">No</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold min-w-[160px]">Nama Siswa</th>
                            @foreach($mapelList as $m)
                                <th class="px-2 py-3 text-center text-xs font-semibold min-w-[70px]">
                                    <div class="flex flex-col items-center">
                                        <span class="text-[10px] leading-tight">{{ $m['nama_mapel'] }}</span>
                                    </div>
                                </th>
                            @endforeach
                            <th class="px-2 py-3 text-center text-xs font-semibold bg-blue-700 min-w-[70px]">
                                <div class="flex flex-col items-center">
                                    <svg class="w-4 h-4 mb-0.5" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z" />
                                        <path fill-rule="evenodd"
                                            d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    <span class="text-[10px]">Total</span>
                                </div>
                            </th>
                            <th class="px-2 py-3 text-center text-xs font-semibold bg-green-600 min-w-[70px]">
                                <div class="flex flex-col items-center">
                                    <svg class="w-4 h-4 mb-0.5" fill="currentColor" viewBox="0 0 20 20">
                                        <path
                                            d="M2 11a1 1 0 011-1h2a1 1 0 011 1v5a1 1 0 01-1 1H3a1 1 0 01-1-1v-5zM8 7a1 1 0 011-1h2a1 1 0 011 1v9a1 1 0 01-1 1H9a1 1 0 01-1-1V7zM14 4a1 1 0 011-1h2a1 1 0 011 1v12a1 1 0 01-1 1h-2a1 1 0 01-1-1V4z" />
                                    </svg>
                                    <span class="text-[10px]">Rata-rata</span>
                                </div>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($rekap as $index => $r)
                            <tr class="hover:bg-blue-50 transition-colors duration-150">
                                <td class="px-3 py-3 text-center text-xs font-medium text-gray-700">
                                    {{ $index + 1 }}
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center space-x-2">
                                        <div
                                            class="w-8 h-8 bg-gradient-to-br from-purple-500 to-pink-600 rounded-full flex items-center justify-center text-white font-semibold text-xs shadow-md">
                                            {{ strtoupper(substr($r['nama'], 0, 1)) }}
                                        </div>
                                        <span class="text-xs font-semibold text-gray-900">{{ $r['nama'] }}</span>
                                    </div>
                                </td>
                                @foreach($mapelList as $m)
                                    @php
                                        $nilai = $r['nilai'][$m['nama_mapel']] ?? null;
                                    @endphp
                                    <td class="px-2 py-3 text-center">
                                        @if($nilai)
                                            <span class="inline-flex items-center justify-center w-9 h-9 rounded-full text-xs font-bold
                                                                                                @if($nilai >= 80) bg-green-100 text-green-700
                                                                                                @elseif($nilai >= 70) bg-blue-100 text-blue-700
                                                                                                @elseif($nilai >= 60) bg-yellow-100 text-yellow-700
                                                                                                @else bg-red-100 text-red-700
                                                                                                @endif">
                                                {{ $nilai }}
                                            </span>
                                        @else
                                            <span class="text-gray-400 text-xs font-medium">-</span>
                                        @endif
                                    </td>
                                @endforeach
                                {{-- TOTAL --}}
                                <td class="px-2 py-3 text-center bg-blue-50">
                                    <div class="flex flex-col items-center">
                                        <span
                                            class="inline-flex items-center justify-center w-11 h-11 rounded-full text-sm font-bold bg-gradient-to-br from-blue-400 to-blue-600 text-white shadow-md">
                                            {{ $r['total'] }}
                                        </span>
                                    </div>
                                </td>
                                {{-- RATA-RATA --}}
                                <td class="px-2 py-3 text-center bg-green-50">
                                    <div class="flex flex-col items-center">
                                        <span class="inline-flex items-center justify-center w-11 h-11 rounded-full text-sm font-bold shadow-md
                                                                    @if($r['rata'] >= 80) bg-gradient-to-br from-green-400 to-green-600 text-white
                                                                    @elseif($r['rata'] >= 70) bg-gradient-to-br from-blue-400 to-blue-600 text-white
                                                                    @elseif($r['rata'] >= 60) bg-gradient-to-br from-yellow-400 to-yellow-600 text-white
                                                                    @else bg-gradient-to-br from-red-400 to-red-600 text-white
                                                                    @endif">
                                            {{ number_format($r['rata'], 1) }}
                                        </span>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ count($mapelList) + 4 }}" class="px-6 py-12 text-center">
                                    <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                    <p class="text-gray-500 font-medium text-lg">Data rekap nilai tidak ditemukan</p>
                                    <p class="text-gray-400 text-sm mt-1">Belum ada data nilai yang terdaftar untuk kelas ini
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Legend --}}
        <div class="mt-4 bg-white rounded-lg shadow p-3">
            <h3 class="text-xs font-semibold text-gray-700 mb-2">Keterangan Warna Nilai:</h3>
            <div class="flex flex-wrap gap-3">
                <div class="flex items-center space-x-1.5">
                    <div class="w-6 h-6 rounded-full bg-green-100 flex items-center justify-center">
                        <span class="text-[10px] font-bold text-green-700">80</span>
                    </div>
                    <span class="text-xs text-gray-600">Sangat Baik (≥ 80)</span>
                </div>
                <div class="flex items-center space-x-1.5">
                    <div class="w-6 h-6 rounded-full bg-blue-100 flex items-center justify-center">
                        <span class="text-[10px] font-bold text-blue-700">70</span>
                    </div>
                    <span class="text-xs text-gray-600">Baik (70-79)</span>
                </div>
                <div class="flex items-center space-x-1.5">
                    <div class="w-6 h-6 rounded-full bg-yellow-100 flex items-center justify-center">
                        <span class="text-[10px] font-bold text-yellow-700">60</span>
                    </div>
                    <span class="text-xs text-gray-600">Cukup (60-69)</span>
                </div>
                <div class="flex items-center space-x-1.5">
                    <div class="w-6 h-6 rounded-full bg-red-100 flex items-center justify-center">
                        <span class="text-[10px] font-bold text-red-700">50</span>
                    </div>
                    <span class="text-xs text-gray-600">Kurang (< 60)</span>
                </div>
            </div>
        </div>

    </div>

    {{-- Print Styles --}}
    <style>
        @media print {
            body * {
                visibility: hidden;
            }

            .overflow-x-auto,
            .overflow-x-auto * {
                visibility: visible;
            }

            .overflow-x-auto {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
            }

            button,
            .shadow-lg,
            .shadow-xl {
                display: none !important;
            }
        }
    </style>

@endsection