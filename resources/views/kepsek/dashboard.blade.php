@extends('layouts.app')

@section('content')
    <div class="p-6 bg-gray-50 min-h-screen">

        {{-- Header Dashboard --}}
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-800">Dashboard Kepala Sekolah</h1>
            <p class="text-gray-600 mt-1">Monitoring dan analisis akademik SMP Negeri 1 Tukdana</p>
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
                <div
                    class="block w-full text-center bg-white text-blue-600 font-semibold py-3 px-4 rounded-b-xl border-2 border-t-0 border-blue-500 shadow-lg text-sm flex-shrink-0">
                    Total Peserta Didik
                </div>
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
                <div
                    class="block w-full text-center bg-white text-green-600 font-semibold py-3 px-4 rounded-b-xl border-2 border-t-0 border-green-500 shadow-lg text-sm flex-shrink-0">
                    Total Tenaga Pengajar
                </div>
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
                <div
                    class="block w-full text-center bg-white text-purple-600 font-semibold py-3 px-4 rounded-b-xl border-2 border-t-0 border-purple-500 shadow-lg text-sm flex-shrink-0">
                    Total Rombongan Belajar
                </div>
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
                <div
                    class="block w-full text-center bg-white text-orange-600 font-semibold py-3 px-4 rounded-b-xl border-2 border-t-0 border-orange-500 shadow-lg text-sm flex-shrink-0">
                    Total Mata Pelajaran
                </div>
            </div>

        </div>

        {{-- CHARTS --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
            {{-- Chart Nilai per Mapel --}}
            <div class="bg-white rounded-xl shadow-lg p-6">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h2 class="text-xl font-bold text-gray-800">Rata-Rata Nilai per Mapel</h2>
                        <p class="text-sm text-gray-500 mt-1">Performa akademik berdasarkan mata pelajaran</p>
                    </div>
                    <div class="bg-blue-50 p-2 rounded-lg">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                    </div>
                </div>
                <div class="relative" style="height: 300px;">
                    <canvas id="chartMapel"></canvas>
                </div>
            </div>

            {{-- Chart Nilai per Kelas --}}
            <div class="bg-white rounded-xl shadow-lg p-6">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h2 class="text-xl font-bold text-gray-800">Rata-Rata Nilai per Kelas</h2>
                        <p class="text-sm text-gray-500 mt-1">Tren performa siswa per rombongan belajar</p>
                    </div>
                    <div class="bg-purple-50 p-2 rounded-lg">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z" />
                        </svg>
                    </div>
                </div>
                <div class="relative" style="height: 300px;">
                    <canvas id="chartKelas"></canvas>
                </div>
            </div>
        </div>

        {{-- MONITORING AKADEMIK --}}
        <div class="bg-white rounded-xl shadow-lg p-6">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="text-xl font-bold text-gray-800">Monitoring Akademik</h2>
                    <p class="text-sm text-gray-500 mt-1">Pantauan kinerja dan capaian pembelajaran</p>
                </div>
                <div class="bg-red-50 p-2 rounded-lg">
                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                    </svg>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="flex items-center p-4 bg-red-50 rounded-lg border-l-4 border-red-500">
                    <div class="bg-red-500 p-3 rounded-lg mr-4">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs text-gray-600 font-medium uppercase mb-1">Siswa di Bawah KKM</p>
                        <p class="text-2xl font-bold text-gray-800">{{ $jumlahDiBawahKKM }}</p>
                    </div>
                </div>

                <div class="flex items-center p-4 bg-yellow-50 rounded-lg border-l-4 border-yellow-500">
                    <div class="bg-yellow-500 p-3 rounded-lg mr-4">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs text-gray-600 font-medium uppercase mb-1">Guru Belum Input Nilai</p>
                        <p class="text-2xl font-bold text-gray-800">{{ $guruBelumInput }}</p>
                    </div>
                </div>

                <div class="flex items-center p-4 bg-orange-50 rounded-lg border-l-4 border-orange-500">
                    <div class="bg-orange-500 p-3 rounded-lg mr-4">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs text-gray-600 font-medium uppercase mb-1">Mapel Rata-rata Rendah</p>
                        <p class="text-2xl font-bold text-gray-800">{{ $mapelRendah }}</p>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        // Chart Nilai per Mapel
        const ctxMapel = document.getElementById('chartMapel');
        new Chart(ctxMapel, {
            type: 'bar',
            data: {
                labels: {!! json_encode($labelMapel) !!},
                datasets: [{
                    label: 'Rata-rata Nilai',
                    data: {!! json_encode($nilaiMapel) !!},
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
                        max: 100,
                        ticks: {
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
                                size: 11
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

        // Chart Nilai per Kelas
        const ctxKelas = document.getElementById('chartKelas');
        new Chart(ctxKelas, {
            type: 'line',
            data: {
                labels: {!! json_encode($labelKelas) !!},
                datasets: [{
                    label: 'Rata-rata Nilai',
                    data: {!! json_encode($nilaiKelas) !!},
                    backgroundColor: 'rgba(168, 85, 247, 0.1)',
                    borderColor: 'rgba(168, 85, 247, 1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: 'rgba(168, 85, 247, 1)',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 5,
                    pointHoverRadius: 7,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100,
                        ticks: {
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