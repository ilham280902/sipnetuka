@extends('layouts.app')

@section('content')
    <div class="p-6 bg-gray-50 min-h-screen">

        {{-- Header Dashboard --}}
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-800">Dashboard Admin</h1>
            <p class="text-gray-600 mt-1">Selamat datang di sistem informasi nilai SMP Negeri 1 Tukdana</p>
        </div>

        {{-- Statistik Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8 items-stretch">

            {{-- Card Siswa --}}
            <div class="group flex flex-col h-full">
                <div
                    class="bg-gradient-to-br from-blue-500 to-blue-600 text-white rounded-t-xl shadow-lg p-6 transform group-hover:scale-105 transition-transform duration-200 flex-1 flex flex-col justify-between">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <p class="text-blue-100 text-sm font-medium uppercase tracking-wider mb-1">Total Siswa</p>
                            <h2 class="text-4xl font-bold">{{ $totalSiswa }}</h2>
                        </div>
                        <div class="bg-white/20 p-4 rounded-lg backdrop-blur-sm">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                        </div>
                    </div>
                    <div class="flex items-center text-sm text-blue-100 mt-auto">
                        <svg class="w-4 h-4 mr-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                        </svg>
                        <span>Siswa aktif tahun ajaran 2025/2026</span>
                    </div>
                </div>
                <a href="{{ route('siswa.index') }}"
                    class="block w-full text-center bg-white hover:bg-blue-50 text-blue-600 font-semibold py-3 px-4 rounded-b-xl border-2 border-t-0 border-blue-500 shadow-lg transition-all duration-200 text-sm group-hover:scale-105 flex-shrink-0">
                    Lihat Detail →
                </a>
            </div>

            {{-- Card Guru --}}
            <div class="group flex flex-col h-full">
                <div
                    class="bg-gradient-to-br from-green-500 to-green-600 text-white rounded-t-xl shadow-lg p-6 transform group-hover:scale-105 transition-transform duration-200 flex-1 flex flex-col justify-between">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <p class="text-green-100 text-sm font-medium uppercase tracking-wider mb-1">Total Guru</p>
                            <h2 class="text-4xl font-bold">{{ $totalGuru }}</h2>
                        </div>
                        <div class="bg-white/20 p-4 rounded-lg backdrop-blur-sm">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </div>
                    </div>
                    <div class="flex items-center text-sm text-green-100 mt-auto">
                        <svg class="w-4 h-4 mr-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Tenaga pengajar aktif</span>
                    </div>
                </div>
                <a href="{{ route('guru.index') }}"
                    class="block w-full text-center bg-white hover:bg-green-50 text-green-600 font-semibold py-3 px-4 rounded-b-xl border-2 border-t-0 border-green-500 shadow-lg transition-all duration-200 text-sm group-hover:scale-105 flex-shrink-0">
                    Lihat Detail →
                </a>
            </div>


            {{-- Card Kelas --}}
            <div class="group flex flex-col h-full">
                <div
                    class="bg-gradient-to-br from-purple-500 to-purple-600 text-white rounded-t-xl shadow-lg p-6 transform group-hover:scale-105 transition-transform duration-200 flex-1 flex flex-col justify-between">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <p class="text-purple-100 text-sm font-medium uppercase tracking-wider mb-1">Total Kelas</p>
                            <h2 class="text-4xl font-bold">{{ $totalKelas }}</h2>
                        </div>
                        <div class="bg-white/20 p-4 rounded-lg backdrop-blur-sm">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                            </svg>
                        </div>
                    </div>
                    <div class="flex items-center text-sm text-purple-100 mt-auto">
                        <svg class="w-4 h-4 mr-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                        <span>Ruang kelas tersedia</span>
                    </div>
                </div>
                <a href="{{ route('kelas.index') }}"
                    class="block w-full text-center bg-white hover:bg-purple-50 text-purple-600 font-semibold py-3 px-4 rounded-b-xl border-2 border-t-0 border-purple-500 shadow-lg transition-all duration-200 text-sm group-hover:scale-105 flex-shrink-0">
                    Lihat Detail →
                </a>
            </div>

            {{-- Card Mapel --}}
            <div class="group flex flex-col h-full">
                <div
                    class="bg-gradient-to-br from-orange-500 to-orange-600 text-white rounded-t-xl shadow-lg p-6 transform group-hover:scale-105 transition-transform duration-200 flex-1 flex flex-col justify-between">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <p class="text-orange-100 text-sm font-medium uppercase tracking-wider mb-1">Total Mapel</p>
                            <h2 class="text-4xl font-bold">{{ $totalMapel }}</h2>
                        </div>
                        <div class="bg-white/20 p-4 rounded-lg backdrop-blur-sm">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                        </div>
                    </div>
                    <div class="flex items-center text-sm text-orange-100 mt-auto">
                        <svg class="w-4 h-4 mr-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                        <span>Mata pelajaran aktif</span>
                    </div>
                </div>
                <a href="{{ route('mapel.index') }}"
                    class="block w-full text-center bg-white hover:bg-orange-50 text-orange-600 font-semibold py-3 px-4 rounded-b-xl border-2 border-t-0 border-orange-500 shadow-lg transition-all duration-200 text-sm group-hover:scale-105 flex-shrink-0">
                    Lihat Detail →
                </a>
            </div>

        </div>

        {{-- Chart & Tabel Container --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- Grafik Jumlah Siswa per Kelas --}}
            <div class="lg:col-span-2 bg-white rounded-xl shadow-lg p-6">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h2 class="text-xl font-bold text-gray-800">Jumlah Siswa per Kelas</h2>
                        <p class="text-sm text-gray-500 mt-1">Distribusi siswa berdasarkan kelas</p>
                    </div>
                    <div class="bg-blue-50 p-2 rounded-lg">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                    </div>
                </div>
                <div class="relative" style="height: 300px;">
                    <canvas id="chartSiswaKelas"></canvas>
                </div>
            </div>

            {{-- Quick Stats --}}
            <div class="bg-white rounded-xl shadow-lg p-6">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-bold text-gray-800">Statistik Cepat</h2>
                    <div class="bg-purple-50 p-2 rounded-lg">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                        </svg>
                    </div>
                </div>

                <div class="space-y-4">
                    <div class="flex items-center justify-between p-4 bg-blue-50 rounded-lg">
                        <div class="flex items-center space-x-3">
                            <div class="bg-blue-600 p-2 rounded-lg">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs text-gray-600 font-medium">Rata-rata per Kelas</p>
                                <p class="text-lg font-bold text-gray-800">
                                    {{ $totalKelas > 0 ? round($totalSiswa / $totalKelas) : 0 }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-between p-4 bg-green-50 rounded-lg">
                        <div class="flex items-center space-x-3">
                            <div class="bg-green-600 p-2 rounded-lg">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs text-gray-600 font-medium">Mapel per Guru</p>
                                <p class="text-lg font-bold text-gray-800">
                                    {{ $totalGuru > 0 ? round($totalMapel / $totalGuru, 1) : 0 }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-between p-4 bg-purple-50 rounded-lg">
                        <div class="flex items-center space-x-3">
                            <div class="bg-purple-600 p-2 rounded-lg">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs text-gray-600 font-medium">Tahun Ajaran</p>
                                <p class="text-lg font-bold text-gray-800">2025/2026</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- Nilai Terbaru --}}
        <div class="mt-6 bg-white rounded-xl shadow-lg p-6">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="text-xl font-bold text-gray-800">Nilai Terbaru</h2>
                    <p class="text-sm text-gray-500 mt-1">5 input nilai terakhir dari guru</p>
                </div>
                <div class="bg-green-50 p-2 rounded-lg">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8c-1.105 0-2 .672-2 1.5S10.895 11 12 11s2 .672 2 1.5S13.105 14 12 14m0-6v.01M6.938 16A8.003 8.003 0 0112 4a8 8 0 015.062 12" />
                    </svg>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b-2 border-gray-200">
                            <th class="text-left py-3 px-4 text-sm font-semibold text-gray-700 bg-gray-50">Nama Siswa</th>
                            <th class="text-left py-3 px-4 text-sm font-semibold text-gray-700 bg-gray-50">Mapel</th>
                            <th class="text-left py-3 px-4 text-sm font-semibold text-gray-700 bg-gray-50">Kelas</th>
                            <th class="text-center py-3 px-4 text-sm font-semibold text-gray-700 bg-gray-50">Jenis Nilai
                            </th>
                            <th class="text-center py-3 px-4 text-sm font-semibold text-gray-700 bg-gray-50">Tanggal Input
                            </th>
                            <th class="text-left py-3 px-4 text-sm font-semibold text-gray-700 bg-gray-50">
                                Guru Input
                            </th>

                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($latestNilai as $n)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="py-3 px-4 text-sm font-medium text-gray-900">{{ $n->siswa->Nama ?? '-' }}</td>
                                <td class="py-3 px-4 text-sm text-gray-800">{{ $n->jadwal->mapel->Nama_Mapel ?? '-' }}</td>
                                <td class="py-3 px-4 text-sm text-gray-800">{{ $n->siswa->kelas->Nama_Kelas ?? '-' }}</td>
                                <td class="py-3 px-4 text-center">
                                    <span
                                        class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold 
                                                                                                            {{ $n->jenis == 'Harian' ? 'bg-blue-100 text-blue-700' : 'bg-green-100 text-green-700' }}">
                                        {{ $n->jenis }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-center text-sm text-gray-700">
                                    {{ $n->created_at->format('d M Y H:i') }}
                                </td>
                                <td class="py-3 px-4 text-sm text-gray-800">
                                    {{ $n->jadwal->guru->Nama ?? '-' }}
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-6 text-center text-gray-500">Belum ada data nilai</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- ChartJS --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('chartSiswaKelas');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: @json($namaKelas),
                datasets: [{
                    label: 'Jumlah Siswa',
                    data: @json($jumlahSiswa),
                    backgroundColor: 'rgba(37, 99, 235, 0.8)',
                    borderColor: 'rgba(37, 99, 235, 1)',
                    borderWidth: 2,
                    borderRadius: 8,
                    hoverBackgroundColor: 'rgba(29, 78, 216, 0.9)',
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1,
                            font: {
                                size: 12
                            }
                        },
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        }
                    },
                    x: {
                        ticks: {
                            font: {
                                size: 12
                            }
                        },
                        grid: {
                            display: false
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        padding: 12,
                        titleFont: {
                            size: 14
                        },
                        bodyFont: {
                            size: 13
                        },
                        cornerRadius: 8
                    }
                }
            }
        });
    </script>
@endsection