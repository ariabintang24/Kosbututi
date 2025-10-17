<x-guest-layout>
    {{-- Status Sesi --}}
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="mb-6 text-center">
        <h2 class="text-xl font-semibold text-gray-800">Selamat Datang di Kos Bu Tuti</h2>
        <p class="text-sm text-gray-600">Silakan masuk untuk melihat informasi dan pemesanan kos!</p>
    </div>


    <form method="POST" action="{{ route('login') }}">
        @csrf

        {{-- Alamat Email --}}
        <div>
            <x-input-label for="email" :value="__('Alamat Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email"
                :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        {{-- Kata Sandi --}}
        <div class="mt-4">
            <x-input-label for="password" :value="__('Kata Sandi')" />
            <x-text-input id="password" class="block mt-1 w-full"
                type="password" name="password"
                required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        {{-- Ingat Saya --}}
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox"
                    class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                    name="remember">
                <span class="ms-2 text-sm text-gray-600">Ingat saya</span>
            </label>
        </div>

        {{-- Aksi --}}
        <div class="flex items-center justify-between mt-6">
            @if (Route::has('password.request'))
            <a class="underline text-sm text-gray-600 hover:text-gray-900"
                href="{{ route('password.request') }}">
                Lupa kata sandi?
            </a>
            @endif

            <x-primary-button class="ms-3">
                Masuk
            </x-primary-button>
        </div>
    </form>

    {{-- Link ke Register --}}
    <div class="mt-6 text-center">
        <p class="text-sm text-gray-600">
            Belum punya akun?
            <a href="{{ route('register') }}" class="underline text-indigo-600 hover:text-indigo-800">
                Daftar
            </a>
        </p>
    </div>
</x-guest-layout>