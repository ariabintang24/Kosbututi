<section>
    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        {{-- Nama --}}
        <div>
            <x-input-label for="name" value="Nama" />
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full"
                :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        {{-- Email --}}
        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full"
                :value="old('email', $user->email)" required autocomplete="email" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />
        </div>

        {{-- Nomor Telepon --}}
        <div>
            <x-input-label for="phone_number" value="Nomor Telepon" />
            <x-text-input id="phone_number" name="phone_number" type="text" class="mt-1 block w-full"
                :value="old('phone_number', $user->phone_number)" autocomplete="tel" />
            <x-input-error class="mt-2" :messages="$errors->get('phone_number')" />
        </div>

        {{-- Alamat --}}
        <div>
            <x-input-label for="address" value="Alamat" />
            <textarea id="address" name="address" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">{{ old('address', $user->address) }}</textarea>
            <x-input-error class="mt-2" :messages="$errors->get('address')" />
        </div>

        {{-- Jenis Kelamin --}}
        <div>
            <x-input-label for="gender" value="Jenis Kelamin" />
            <select id="gender" name="gender" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                <option value="">Pilih</option>
                <option value="male" @selected(old('gender', $user->gender) === 'male')>Laki-laki</option>
                <option value="female" @selected(old('gender', $user->gender) === 'female')>Perempuan</option>
            </select>
            <x-input-error class="mt-2" :messages="$errors->get('gender')" />
        </div>

        {{-- Status Pernikahan --}}
        <div>
            <x-input-label for="marital_status" value="Status Pernikahan" />
            <select id="marital_status" name="marital_status" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                <option value="">Pilih</option>
                <option value="single" @selected(old('marital_status', $user->marital_status) === 'single')>Belum Menikah</option>
                <option value="married" @selected(old('marital_status', $user->marital_status) === 'married')>Menikah</option>
                <option value="divorced" @selected(old('marital_status', $user->marital_status) === 'divorced')>Cerai</option>
            </select>
            <x-input-error class="mt-2" :messages="$errors->get('marital_status')" />
        </div>

        {{-- Tombol Simpan --}}
        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Simpan') }}</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600">{{ __('Tersimpan.') }}</p>
            @endif
        </div>
    </form>
</section>
