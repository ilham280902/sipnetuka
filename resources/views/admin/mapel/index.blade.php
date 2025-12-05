@extends('layouts.app')

@section('content')
<div class="p-6 bg-gray-50 min-h-screen">
    
    {{-- Header Section --}}
    <div class="mb-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Data Mata Pelajaran</h1>
                <p class="text-gray-600 mt-1">Kelola mata pelajaran yang diajarkan di SMP Negeri 1 Tukdana</p>
            </div>
            <a href="{{ route('mapel.create') }}"
               class="inline-flex items-center px-4 py-2.5 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition-all duration-200 shadow-lg hover:shadow-xl">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
                Tambah Mapel
            </a>
        </div>
    </div>

    {{-- Success Alert --}}
    @if (session('success'))
        <div class="mb-6 bg-green-50 border-l-4 border-green-400 p-4 rounded-lg">
            <div class="flex items-center">
                <svg class="w-6 h-6 text-green-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div>
                    <h3 class="text-sm font-medium text-green-800">Berhasil!</h3>
                    <p class="text-sm text-green-700 mt-1">{{ session('success') }}</p>
                </div>
            </div>
        </div>
    @endif

    {{-- Table Section --}}
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        {{-- Table Header --}}
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-semibold text-gray-800">Daftar Mata Pelajaran</h2>
                <span class="text-sm text-gray-600">
                    Total: <span class="font-semibold text-gray-800">{{ $mapel->total() }}</span> mata pelajaran
                </span>
            </div>
        </div>

        {{-- Table Content --}}
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gradient-to-r from-blue-600 to-blue-700 text-white">
                        <th class="px-6 py-4 text-left text-sm font-semibold">No</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold">Nama Mata Pelajaran</th>
                        <th class="px-6 py-4 text-center text-sm font-semibold">Kategori</th>
                        <th class="px-6 py-4 text-center text-sm font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse ($mapel as $index => $row)
                        @php
                            // Deteksi kategori mapel berdasarkan nama
                            $kategori = 'Umum';
                            $iconColor = 'text-gray-600';
                            $badgeColor = 'bg-gray-100 text-gray-800';
                            
                            $namaLower = strtolower($row->Nama_Mapel);
                            
                            if (str_contains($namaLower, 'matematika') || str_contains($namaLower, 'ipa') || str_contains($namaLower, 'fisika') || str_contains($namaLower, 'kimia') || str_contains($namaLower, 'biologi')) {
                                $kategori = 'Sains';
                                $iconColor = 'text-blue-600';
                                $badgeColor = 'bg-blue-100 text-blue-800';
                            } elseif (str_contains($namaLower, 'bahasa') || str_contains($namaLower, 'indonesia') || str_contains($namaLower, 'inggris') || str_contains($namaLower, 'indramayu')) {
                                $kategori = 'Bahasa';
                                $iconColor = 'text-green-600';
                                $badgeColor = 'bg-green-100 text-green-800';
                            } elseif (str_contains($namaLower, 'ips') || str_contains($namaLower, 'sejarah') || str_contains($namaLower, 'geografi') || str_contains($namaLower, 'ekonomi')) {
                                $kategori = 'Sosial';
                                $iconColor = 'text-yellow-600';
                                $badgeColor = 'bg-yellow-100 text-yellow-800';
                            } elseif (str_contains($namaLower, 'pai') || str_contains($namaLower, 'pendidikan pancasila') || str_contains($namaLower, 'ppkn')) {
                                $kategori = 'Karakter';
                                $iconColor = 'text-purple-600';
                                $badgeColor = 'bg-purple-100 text-purple-800';
                            } elseif (str_contains($namaLower, 'seni') || str_contains($namaLower, 'sbk') || str_contains($namaLower, 'olahraga') || str_contains($namaLower, 'pjok') || str_contains($namaLower, 'penjas')) {
                                $kategori = 'Seni & Olahraga';
                                $iconColor = 'text-pink-600';
                                $badgeColor = 'bg-pink-100 text-pink-800';
                            } elseif (str_contains($namaLower, 'prakarya') || str_contains($namaLower, 'informatika') || str_contains($namaLower, 'tik')) {
                                $kategori = 'Keterampilan';
                                $iconColor = 'text-orange-600';
                                $badgeColor = 'bg-orange-100 text-orange-800';
                            }
                        @endphp
                        
                        <tr class="hover:bg-blue-50 transition-colors duration-150">
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-gray-100 text-gray-700 font-semibold text-sm">
                                    {{ $mapel->firstItem() + $index }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-lg flex items-center justify-center shadow-md">
                                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-sm font-semibold text-gray-900">{{ $row->Nama_Mapel }}</p>
                                        <p class="text-xs text-gray-500">Mata Pelajaran</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium {{ $badgeColor }}">
                                    <svg class="w-3 h-3 mr-1.5 {{ $iconColor }}" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd" />
                                    </svg>
                                    {{ $kategori }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center space-x-2">
                                    {{-- Tombol Edit --}}
                                    <a href="{{ route('mapel.edit', $row->Id_Mapel) }}"
                                       class="inline-flex items-center px-3 py-2 bg-yellow-500 text-white text-sm font-medium rounded-lg hover:bg-yellow-600 transition-all duration-200 shadow-md hover:shadow-lg group">
                                        <svg class="w-4 h-4 mr-1.5 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                        Edit
                                    </a>

                                    {{-- Tombol Hapus --}}
                                    <form action="{{ route('mapel.destroy', $row->Id_Mapel) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus mata pelajaran {{ $row->Nama_Mapel }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center px-3 py-2 bg-red-600 text-white text-sm font-medium rounded-lg hover:bg-red-700 transition-all duration-200 shadow-md hover:shadow-lg group">
                                            <svg class="w-4 h-4 mr-1.5 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center">
                                <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                </svg>
                                <p class="text-gray-500 font-medium text-lg">Data mata pelajaran tidak ditemukan</p>
                                <p class="text-gray-400 text-sm mt-1">Belum ada data mata pelajaran yang terdaftar</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($mapel->hasPages())
            <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                {{ $mapel->links() }}
            </div>
        @endif
    </div>

    {{-- Info Cards --}}
    <div class="mt-6 grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
        <div class="bg-white rounded-lg shadow p-4 border-l-4 border-blue-500">
            <div class="flex items-center space-x-2">
                <div class="w-2 h-2 bg-blue-500 rounded-full"></div>
                <p class="text-xs text-gray-600 font-medium">Sains</p>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow p-4 border-l-4 border-green-500">
            <div class="flex items-center space-x-2">
                <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                <p class="text-xs text-gray-600 font-medium">Bahasa</p>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow p-4 border-l-4 border-yellow-500">
            <div class="flex items-center space-x-2">
                <div class="w-2 h-2 bg-yellow-500 rounded-full"></div>
                <p class="text-xs text-gray-600 font-medium">Sosial</p>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow p-4 border-l-4 border-purple-500">
            <div class="flex items-center space-x-2">
                <div class="w-2 h-2 bg-purple-500 rounded-full"></div>
                <p class="text-xs text-gray-600 font-medium">Karakter</p>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow p-4 border-l-4 border-pink-500">
            <div class="flex items-center space-x-2">
                <div class="w-2 h-2 bg-pink-500 rounded-full"></div>
                <p class="text-xs text-gray-600 font-medium">Seni & Olahraga</p>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow p-4 border-l-4 border-orange-500">
            <div class="flex items-center space-x-2">
                <div class="w-2 h-2 bg-orange-500 rounded-full"></div>
                <p class="text-xs text-gray-600 font-medium">Keterampilan</p>
            </div>
        </div>
    </div>

</div>
@endsection