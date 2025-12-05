<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi Nilai SMP</title>

    {{-- Load Tailwind via Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">

    <div class="flex min-h-screen">

        {{-- ✅ SIDEBAR (kiri) --}}
        @include('partials.sidebar')

        {{-- ✅ BAGIAN KANAN --}}
        <div class="flex-1 flex flex-col">

            {{-- ✅ NAVBAR (atas) --}}
            @include('partials.navbar')

            {{-- ✅ KONTEN HALAMAN --}}
            <main class="p-6">
                @yield('content')
                @yield('scripts')
            </main>

        </div>

    </div>
@stack('scripts')


</body>
</html>
