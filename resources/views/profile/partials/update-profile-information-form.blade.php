<section>
    <header>
        <h2 class="text-xl font-bold text-gray-900">Informasi Profil</h2>
        <p class="mt-1 text-sm text-gray-600">Perbarui nama, email, dan nomor WhatsApp akun Anda.</p>
    </header>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div>
            <x-input-label for="name" value="Nama Lengkap" />
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full rounded-2xl border-gray-200" :value="old('name', $user->name)" required autofocus />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full rounded-2xl border-gray-200" :value="old('email', $user->email)" required />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />
        </div>

        <div>
            <x-input-label for="whatsapp" value="Nomor WhatsApp" />
            <x-text-input id="whatsapp" name="whatsapp" type="text" class="mt-1 block w-full rounded-2xl border-gray-200" :value="old('whatsapp', $user->whatsapp)" placeholder="Contoh: 08123456789" />
            <x-input-error class="mt-2" :messages="$errors->get('whatsapp')" />
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button class="bg-yellow-400 hover:bg-yellow-500 text-gray-900 font-bold rounded-xl px-10 py-3 text-lg transition duration-300 border-none">
            {{ __('Simpan Semua Perubahan') }}
            </x-primary-button>

            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)" class="text-sm text-green-600 font-semibold">
                    {{ __('Berhasil disimpan.') }}
                </p>
            @endif
        </div>
    </form>
</section>
