<div x-data="{ open: {{ $penilaianActive ? 'true' : 'false' }} }" class="relative">

    <button @click="open = !open" class="w-full flex items-center justify-between px-4 py-3 rounded-lg transition-all duration-200
        {{ $penilaianActive ? 'bg-white text-blue-700 font-semibold' : 'text-blue-100 hover:bg-white/10' }}">

        <div class="flex items-center space-x-3">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2" />
            </svg>
            <span class="text-sm">Penilaian</span>
        </div>

        <svg :class="{ 'rotate-90': open }" class="w-4 h-4 transform transition-transform duration-200" fill="none"
            stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
        </svg>
    </button>

    <div x-show="open" x-collapse class="ml-8 mt-1 space-y-1 border-l-2 border-blue-400/30 pl-2">

        <!-- NILAI HARIAN (SUDAH BENAR) -->
        <a href="{{ route('nilai-harian.index') }}"
            class="flex items-center px-4 py-2 text-sm rounded-lg
               {{ request()->routeIs('nilai-harian.*') ? 'bg-white/20 text-white' : 'text-blue-100 hover:bg-white/10' }}">
            Nilai Harian
        </a>

        <!-- NILAI AKHIR -->
        <a href="{{ route(auth()->user()->role == 'walikelas' ? 'walikelas.nilai.index' : 'guru.nilai.index') }}" class="flex items-center px-4 py-2 text-sm rounded-lg
        {{ request()->routeIs('guru.nilai.*') || request()->routeIs('walikelas.nilai.*')
    ? 'bg-white/20 text-white'
    : 'text-blue-100 hover:bg-white/10' }}">
            Nilai Akhir
        </a>


    </div>
</div>