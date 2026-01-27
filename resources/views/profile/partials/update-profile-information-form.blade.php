<section>
    <header>
        <h2 class="text-lg font-bold text-gray-900">
            {{ __('Informasi Profil') }}
        </h2>
        <p class="mt-1 text-sm text-gray-600">
            {{ __("Perbarui nama lengkap dan informasi kontak Anda.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        {{-- NAMA --}}
        <div>
            <x-input-label for="name" :value="__('Nama Lengkap')" />
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full focus:ring-emerald-500 focus:border-emerald-500" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        {{-- EMAIL --}}
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full focus:ring-emerald-500 focus:border-emerald-500 bg-gray-100" :value="old('email', $user->email)" readonly />
            <p class="text-xs text-gray-500 mt-1">Email adalah identitas utama dan tidak dapat diubah.</p>
            <x-input-error class="mt-2" :messages="$errors->get('email')" />
        </div>

        {{-- NO HP (KHUSUS MAHASISWA) --}}
        @if($user->hasRole('mahasiswa') && $user->mahasiswa)
        <div>
            <x-input-label for="no_hp" :value="__('No. HP / WhatsApp')" />
            <x-text-input id="no_hp" name="no_hp" type="text" class="mt-1 block w-full focus:ring-emerald-500 focus:border-emerald-500" :value="old('no_hp', $user->mahasiswa->no_hp)" placeholder="0812xxxx" />
            <x-input-error class="mt-2" :messages="$errors->get('no_hp')" />
        </div>
        @endif

        <div class="flex items-center gap-4">
            <x-primary-button class="bg-emerald-600 hover:bg-emerald-700 focus:ring-emerald-500">{{ __('Simpan Perubahan') }}</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-emerald-600 font-bold"
                >{{ __('Berhasil Disimpan.') }}</p>
            @endif
        </div>
    </form>
</section>