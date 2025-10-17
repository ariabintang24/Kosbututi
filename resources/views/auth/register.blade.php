<x-guest-layout>

    {{-- Pembuka --}}
    <div class="mb-6 text-center">
        <h2 class="text-xl font-semibold text-gray-800">Daftar Akun Kosbututi</h2>
        <p class="text-sm text-gray-600">Isi data diri kamu dengan lengkap untuk mulai sewa kamar kos!</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        {{-- Nama Lengkap --}}
        <div>
            <x-input-label for="name" :value="__('Nama Lengkap')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text"
                          name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        {{-- Email --}}
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email"
                          name="email" :value="old('email')" required autocomplete="email" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        {{-- Nomor HP --}}
        <div class="mt-4">
            <x-input-label for="phone_number" :value="__('Nomor HP')" />
            <x-text-input id="phone_number" class="block mt-1 w-full" type="text"
                          name="phone_number" :value="old('phone_number')" required autocomplete="tel" />
            <x-input-error :messages="$errors->get('phone_number')" class="mt-2" />
        </div>

        {{-- Alamat --}}
        <div class="mt-4">
            <x-input-label for="address" :value="__('Alamat Lengkap')" />
            <textarea id="address" name="address" required
                      class="block mt-1 w-full rounded-md border-gray-300 shadow-sm">{{ old('address') }}</textarea>
            <x-input-error :messages="$errors->get('address')" class="mt-2" />
        </div>

        {{-- Jenis Kelamin --}}
        <div class="mt-4">
            <x-input-label for="gender" :value="__('Jenis Kelamin')" />
            <select id="gender" name="gender" required
                    class="block mt-1 w-full rounded-md border-gray-300 shadow-sm">
                <option value="">-- Pilih Jenis Kelamin --</option>
                <option value="male" {{ old('gender') === 'male' ? 'selected' : '' }}>Laki-laki</option>
                <option value="female" {{ old('gender') === 'female' ? 'selected' : '' }}>Perempuan</option>
            </select>
            <x-input-error :messages="$errors->get('gender')" class="mt-2" />
        </div>

        {{-- Status Pernikahan --}}
        <div class="mt-4">
            <x-input-label for="marital_status" :value="__('Status Pernikahan')" />
            <select id="marital_status" name="marital_status" required
                    class="block mt-1 w-full rounded-md border-gray-300 shadow-sm">
                <option value="">-- Pilih Status --</option>
                <option value="single" {{ old('marital_status') === 'single' ? 'selected' : '' }}>Belum Menikah</option>
                <option value="married" {{ old('marital_status') === 'married' ? 'selected' : '' }}>Menikah</option>
            </select>
            <x-input-error :messages="$errors->get('marital_status')" class="mt-2" />
        </div>

        {{-- Kata Sandi --}}
        <div class="mt-4">
            <x-input-label for="password" :value="__('Kata Sandi')" />
            <x-text-input id="password" class="block mt-1 w-full"
                          type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        {{-- Konfirmasi Sandi --}}
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Konfirmasi Kata Sandi')" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full"
                          type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        {{-- Aksi --}}
        <div class="flex items-center justify-between mt-6">
            <a class="underline text-sm text-gray-600 hover:text-gray-900"
               href="{{ route('login') }}">
                Sudah punya akun?
            </a>

            <x-primary-button class="ms-4">
                Daftar
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
