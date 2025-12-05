@extends('layouts.auth')

@section('content')
    <div class="w-full max-w-md bg-white shadow-xl rounded-3xl border-2 border-blue-600 p-8">
        <!-- Logo Section -->
        <div class="flex justify-center mb-6">
            <img src="{{ asset('images/logo-sekolah.png') }}" alt="Logo" class="w-32 h-32">
        </div>

        <!-- Title -->
        <h1 class="text-2xl font-bold text-center mb-8 text-blue-600">Login</h1>

        <!-- Alert Messages -->
        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-3 py-2 rounded-lg mb-4 text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-3 py-2 rounded-lg mb-4 text-sm">
                <ul class="list-disc ml-4">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Login Form -->
        <form method="POST" action="{{ route('login.process') }}" class="space-y-4">
            @csrf

            <!-- NIP/NIS Input -->
            <div>
                <input type="text" name="NIP" placeholder="NIP/NIS"
                    class="w-full border-2 border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:border-blue-600 transition-colors"
                    value="{{ old('NIP') }}">
            </div>

            <!-- Password Input -->
            <div>
                <input type="password" name="password" placeholder="Password"
                    class="w-full border-2 border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:border-blue-600 transition-colors">
            </div>

            <!-- Submit Button -->
            <button type="submit"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-full transition-colors shadow-lg uppercase tracking-wide">
                MASUK
            </button>

            <div class="text-center mt-3">
                <a href="{{ route('password.request') }}" class="text-blue-600 hover:underline text-sm">
                    Lupa Password?
                </a>
            </div>

        </form>
    </div>
@endsection