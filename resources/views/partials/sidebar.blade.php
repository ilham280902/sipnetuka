@auth
    @php
        $role = strtolower(str_replace(' ', '', auth()->user()->role));
    @endphp

    <aside
        class="w-64 min-h-screen bg-gradient-to-b from-blue-600 via-blue-700 to-blue-800 text-white shadow-2xl flex flex-col">

        <!-- Logo -->
        <div class="flex flex-col items-center p-6 border-b border-blue-500/30">
            <img src="{{ asset('images/logo-sekolah.png') }}" alt="Logo Sekolah" class="w-16 h-16 object-contain mb-3">
            <h3 class="text-sm font-bold text-white text-center">SMP Negeri 1 Tukdana</h3>
        </div>

        <!-- User Info Click to Profile -->
        <a href="{{ route('profile.index') }}"
            class="group relative p-6 border-b border-blue-500/30 hover:bg-blue-500/30 active:bg-blue-500/40 transition-all duration-200 block overflow-hidden">
            
            <!-- Hover Effect Background -->
            <div class="absolute inset-0 bg-gradient-to-r from-blue-400/0 via-blue-400/10 to-blue-400/0 transform -translate-x-full group-hover:translate-x-full transition-transform duration-700 ease-in-out"></div>
            
            <div class="relative flex items-center space-x-3">
                <!-- Avatar with Ring -->
                <div class="relative">
                    <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center backdrop-blur-sm group-hover:bg-white/30 group-hover:scale-105 group-active:scale-95 transition-all duration-200 ring-2 ring-white/20 group-hover:ring-white/40">
                        <svg class="w-7 h-7 text-white group-hover:scale-110 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                    <!-- Online Indicator -->
                    <div class="absolute -bottom-0.5 -right-0.5 w-3.5 h-3.5 bg-green-400 rounded-full border-2 border-blue-700 group-hover:scale-110 transition-transform duration-200"></div>
                </div>
                
                <!-- User Info -->
                <div class="flex-1 min-w-0">
                    <h2 class="text-base font-bold text-white truncate group-hover:text-blue-50 transition-colors duration-200">
                        {{ auth()->user()->guru->Nama ?? auth()->user()->nama ?? 'User' }}
                    </h2>
                    <div class="flex items-center space-x-1.5 mt-0.5">
                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-medium bg-blue-500/30 text-blue-100 group-hover:bg-blue-500/50 transition-colors duration-200">
                            {{ ucfirst(auth()->user()->role) }}
                        </span>
                    </div>
                </div>
                
                <!-- Arrow Icon -->
                <div class="flex-shrink-0">
                    <svg class="w-5 h-5 text-blue-200 group-hover:text-white group-hover:translate-x-1 transition-all duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </div>
            </div>
            
            <!-- Bottom Hint Text -->
            <div class="relative mt-2 text-xs text-blue-200/70 group-hover:text-blue-100/90 transition-colors duration-200 flex items-center space-x-1">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>Klik untuk lihat profil</span>
            </div>
        </a>

        <nav class="flex-1 p-4 space-y-1 overflow-y-auto z-0">

            {{-- ================= ADMIN ================= --}}
            @if($role === 'admin')
                <div class="mb-3 px-3 text-xs font-semibold text-blue-200 uppercase">Menu Admin</div>

                <x-sidebar-item route="admin.dashboard" label="Dashboard" icon="home" />
                <x-sidebar-item route="guru.index" label="Data Guru" icon="users" />
                <x-sidebar-item route="siswa.index" label="Data Siswa" icon="user-group" />
                <x-sidebar-item route="kelas.index" label="Data Kelas" icon="folder" />
                <x-sidebar-item route="mapel.index" label="Data Mapel" icon="book" />
                <x-sidebar-item route="tahunajaran.index" label="Data Tahun Ajaran" icon="calendar" />
                <x-sidebar-item route="jadwal.index" label="Data Jadwal" icon="clock" />
                <x-sidebar-item route="user.index" label="Data Pengguna" icon="user" />
            @endif

            {{-- ================= GURU ================= --}}
            @if($role === 'guru')
                <div class="mb-3 px-3 text-xs font-semibold text-blue-200 uppercase">Menu Guru</div>

                <x-sidebar-item route="guru.dashboard" label="Dashboard" icon="home" />
                <x-sidebar-item route="guru.cp.index" label="CP Mapel" icon="folder" />

                @php
                    $penilaianActive = request()->routeIs('nilai-harian.*') || request()->routeIs('nilai.*');
                @endphp

                @include('components.sidebar-penilaian')
            @endif

            {{-- ================= WALI KELAS ================= --}}
            @if($role === 'walikelas')
                <div class="mb-3 px-3 text-xs font-semibold text-blue-200 uppercase">Menu Wali Kelas</div>

                <x-sidebar-item route="walikelas.dashboard" label="Dashboard" icon="home" />
                <x-sidebar-item route="walikelas.cp.index" label="CP Mapel" icon="folder" />

                @php
                    $penilaianActive = request()->routeIs('nilai-harian.*') || request()->routeIs('nilai.*');
                @endphp

                @include('components.sidebar-penilaian')

                <x-sidebar-item route="walikelas.rekap.nilai" label="Rekap Nilai" icon="chart" />
            @endif

            {{-- ================= KEPALA SEKOLAH ================= --}}
            @if($role === 'kepalasekolah')
                <div class="mb-3 px-3 text-xs font-semibold text-blue-200 uppercase">Menu Kepala Sekolah</div>

                <x-sidebar-item route="kepsek.dashboard" label="Dashboard" icon="home" />
                <x-sidebar-item route="kepsek.laporan.nilai" label="Laporan Nilai Per Mapel" icon="document" />
                <x-sidebar-item route="kepsek.laporan.kelas.index" label="Laporan Nilai Per Kelas" icon="document" />
            @endif

        </nav>

    </aside>

    @push('scripts')
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @endpush
@endauth