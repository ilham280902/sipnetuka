<nav class="bg-gradient-to-r from-blue-600 via-blue-700 to-indigo-700 shadow-xl relative overflow-hidden">
    <!-- Decorative Background Pattern -->
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-0 left-0 w-64 h-64 bg-white rounded-full -translate-x-32 -translate-y-32"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-white rounded-full translate-x-48 translate-y-48"></div>
    </div>
    
    <!-- Content -->
    <div class="relative px-6 py-4">
        <div class="flex items-center justify-between">
            <!-- Left: Title & Welcome -->
            <div class="flex items-center space-x-4">
                <!-- Icon/Logo -->
                <div class="w-12 h-12 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center shadow-lg">
                    <svg class="w-7 h-7 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3zM3.31 9.397L5 10.12v4.102a8.969 8.969 0 00-1.05-.174 1 1 0 01-.89-.89 11.115 11.115 0 01.25-3.762zM9.3 16.573A9.026 9.026 0 007 14.935v-3.957l1.818.78a3 3 0 002.364 0l5.508-2.361a11.026 11.026 0 01.25 3.762 1 1 0 01-.89.89 8.968 8.968 0 00-5.35 2.524 1 1 0 01-1.4 0zM6 18a1 1 0 001-1v-2.065a8.935 8.935 0 00-2-.712V17a1 1 0 001 1z" />
                    </svg>
                </div>
                
                <!-- Text -->
                <div>
                    <h1 class="text-xl font-bold text-white flex items-center space-x-2">
                        <span>Sistem Informasi Nilai SMP</span>
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-white/20 text-white backdrop-blur-sm">
                            v1.0
                        </span>
                    </h1>
                    <p class="text-sm text-blue-100 mt-0.5 flex items-center space-x-1.5">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                        </svg>
                        <span>Selamat datang, <span class="font-semibold text-white">{{ auth()->user()->nama }}</span></span>
                    </p>
                </div>
            </div>
            
            <!-- Right: User Info & Logout -->
            <div class="flex items-center space-x-4">
                <!-- User Badge -->
                <div class="hidden md:flex items-center space-x-3 bg-white/10 backdrop-blur-sm px-4 py-2 rounded-xl border border-white/20">
                    <div class="w-9 h-9 bg-gradient-to-br from-yellow-400 to-orange-500 rounded-lg flex items-center justify-center text-white font-bold text-sm shadow-lg">
                        {{ strtoupper(substr(auth()->user()->nama, 0, 1)) }}
                    </div>
                    <div class="text-left">
                        <p class="text-xs font-medium text-blue-100">Role</p>
                        <p class="text-sm font-bold text-white capitalize">{{ auth()->user()->role }}</p>
                    </div>
                </div>
                
                <!-- Logout Button -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="group flex items-center space-x-2 px-4 py-2 bg-white/10 hover:bg-red-500 backdrop-blur-sm text-white rounded-xl transition-all duration-300 border border-white/20 hover:border-red-400 shadow-lg hover:shadow-xl hover:scale-105">
                        <svg class="w-5 h-5 group-hover:rotate-12 transition-transform duration-300" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        <span class="font-semibold text-sm">Logout</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Bottom Decorative Line -->
    <div class="h-1 bg-gradient-to-r from-blue-400 via-indigo-400 to-purple-400"></div>
</nav>