@extends('layouts.app')

@section('content')
    <div class="p-6 bg-gray-50 min-h-screen">

        {{-- Header Dashboard --}}
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-800">Dashboard Guru</h1>

            {{-- Tahun Ajaran Aktif --}}
            @if($tahunAjaranAktif)
                <div class="flex items-center space-x-2 mt-2">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        Tahun Ajaran {{ $tahunAjaranAktif->Tahun }} - Semester {{ $tahunAjaranAktif->Semester }}
                    </span>
                </div>
            @endif
        </div>

        {{-- Alert Tidak Ada Jadwal --}}
        @if($jadwal->isEmpty())
            <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded-lg mb-6">
                <div class="flex items-center">
                    <svg class="w-6 h-6 text-yellow-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    <div>
                        <h3 class="text-sm font-medium text-yellow-800">Belum Ada Jadwal</h3>
                        <p class="text-sm text-yellow-700 mt-1">Anda belum memiliki jadwal mengajar. Silakan hubungi admin untuk
                            pengaturan jadwal.</p>
                    </div>
                </div>
            </div>
        @endif

        {{-- Statistik Cards --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

            {{-- Card Total Kelas --}}
            <div
                class="bg-gradient-to-br from-blue-500 to-blue-600 text-white rounded-xl shadow-lg p-6 transform hover:scale-105 transition-transform duration-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-blue-100 text-sm font-medium uppercase tracking-wider mb-1">Total Kelas Diampu</p>
                        <h2 class="text-4xl font-bold">{{ $totalKelas }}</h2>
                    </div>
                    <div class="bg-white/20 p-4 rounded-lg backdrop-blur-sm">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                        </svg>
                    </div>
                </div>
                <div class="mt-4 flex items-center text-sm text-blue-100">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>Kelas yang Anda ajar</span>
                </div>
            </div>

            {{-- Card Total Siswa --}}
            <div
                class="bg-gradient-to-br from-green-500 to-green-600 text-white rounded-xl shadow-lg p-6 transform hover:scale-105 transition-transform duration-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-green-100 text-sm font-medium uppercase tracking-wider mb-1">Total Peserta Didik</p>
                        <h2 class="text-4xl font-bold">{{ $totalSiswa }}</h2>
                    </div>
                    <div class="bg-white/20 p-4 rounded-lg backdrop-blur-sm">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                </div>
                <div class="mt-4 flex items-center text-sm text-green-100">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    <span>Siswa yang Anda bimbing</span>
                </div>
            </div>

            {{-- Card Total Mapel --}}
            <div
                class="bg-gradient-to-br from-purple-500 to-purple-600 text-white rounded-xl shadow-lg p-6 transform hover:scale-105 transition-transform duration-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-purple-100 text-sm font-medium uppercase tracking-wider mb-1">Total Mapel Diampu</p>
                        <h2 class="text-4xl font-bold">{{ $totalMapel }}</h2>
                    </div>
                    <div class="bg-white/20 p-4 rounded-lg backdrop-blur-sm">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                </div>
                <div class="mt-4 flex items-center text-sm text-purple-100">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                    <span>Mata pelajaran yang diajar</span>
                </div>
            </div>

        </div>

        {{-- Tabel Jadwal Mengajar --}}
        @if(!$jadwal->isEmpty())
            <div class="bg-white rounded-xl shadow-lg p-6">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h2 class="text-xl font-bold text-gray-800">Mata Pelajaran Yang Diampu</h2>
                        <p class="text-sm text-gray-500 mt-1">Daftar kelas dan mata pelajaran yang Anda ampu</p>
                    </div>
                    <div class="bg-blue-50 p-2 rounded-lg">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b-2 border-gray-200">
                                <th class="text-left py-3 px-4 text-sm font-semibold text-gray-700 bg-gray-50">No</th>
                                <th class="text-left py-3 px-4 text-sm font-semibold text-gray-700 bg-gray-50">Mata Pelajaran
                                </th>
                                <th class="text-left py-3 px-4 text-sm font-semibold text-gray-700 bg-gray-50">Kelas</th>
                                <th class="text-left py-3 px-4 text-sm font-semibold text-gray-700 bg-gray-50">Wali Kelas</th>
                                <th class="text-left py-3 px-4 text-sm font-semibold text-gray-700 bg-gray-50">Hari</th>
                                <th class="text-left py-3 px-4 text-sm font-semibold text-gray-700 bg-gray-50">Jam</th>
                                <th class="text-center py-3 px-4 text-sm font-semibold text-gray-700 bg-gray-50">Siswa</th>
                                <th class="text-center py-3 px-4 text-sm font-semibold text-gray-700 bg-gray-50">Dinilai</th>
                                <th class="text-center py-3 px-4 text-sm font-semibold text-gray-700 bg-gray-50">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($jadwal as $index => $j)
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="py-3 px-4 text-sm text-gray-600">{{ $index + 1 }}</td>

                                    <td class="py-3 px-4">
                                        <span
                                            class="inline-flex items-center px-2.5 py-1 rounded-lg text-sm font-semibold bg-blue-100 text-blue-800">
                                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                            </svg>
                                            {{ $j->mapel->Nama_Mapel }}
                                        </span>
                                    </td>

                                    <td class="py-3 px-4">
                                        <span
                                            class="inline-flex items-center px-2.5 py-1 rounded-lg text-sm font-medium bg-purple-100 text-purple-800">
                                            {{ $j->kelas->Nama_Kelas }}
                                        </span>
                                    </td>

                                    <td class="py-3 px-4 text-sm text-gray-600">
                                        {{ $j->kelas->guru->Nama ?? '-' }}
                                    </td>

                                    <td class="py-3 px-4">
                                        <span
                                            class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium bg-gray-100 text-gray-800">
                                            {{ $j->Hari }}
                                        </span>
                                    </td>

                                    <td class="py-3 px-4 text-sm text-gray-600">
                                        {{ $j->Jam_Mulai }} - {{ $j->Jam_Selesai }}
                                    </td>

                                    <td class="py-3 px-4 text-center">
                                        <span
                                            class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-green-100 text-green-800 font-bold text-sm">
                                            {{ $j->total_siswa }}
                                        </span>
                                    </td>

                                    <td class="py-3 px-4 text-center">
                                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-full 
                                                    {{ $j->total_dinilai == $j->total_siswa ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }} 
                                                    font-bold text-sm">
                                            {{ $j->total_dinilai }}
                                        </span>
                                    </td>

                                    <td class="py-3 px-4">
                                        <div class="flex items-center justify-center space-x-2">
                                            {{-- Tombol Nilai Harian --}}
                                            <a href="{{ route('nilai-harian.index', ['jadwal' => $j->Id_Jadwal]) }}"
                                                class="inline-flex items-center px-3 py-1.5 bg-blue-500 text-white text-xs font-medium rounded-lg hover:bg-blue-600 transition-colors shadow-sm">
                                                Harian
                                            </a>

                                            {{-- Tombol Nilai Akhir --}}
                                            <a href="{{ route('guru.nilai.index', ['jadwal' => $j->Id_Jadwal]) }}"
                                                class="inline-flex items-center px-3 py-1.5 bg-green-500 text-white text-xs font-medium rounded-lg hover:bg-green-600 transition-colors shadow-sm">
                                                Akhir
                                            </a>

                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

    </div>
@endsection