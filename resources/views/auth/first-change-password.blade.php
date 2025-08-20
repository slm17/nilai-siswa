<x-guest-layout>
    <div class="max-w-md mx-auto bg-white dark:bg-gray-900 rounded-xl p-6 shadow">
        <h1 class="text-xl font-semibold mb-4">Ganti Password Pertama</h1>

        @if (session('status'))
            <div class="mb-4 text-green-600">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('password.change.update') }}" class="space-y-4">
            @csrf
            <div>
                <x-input-label for="current_password" value="Password Lama" />
                <x-text-input id="current_password" name="current_password" type="password" class="mt-1 block w-full"
                    required />
                <x-input-error :messages="$errors->get('current_password')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="password" value="Password Baru" />
                <x-text-input id="password" name="password" type="password" class="mt-1 block w-full" required />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="password_confirmation" value="Konfirmasi Password Baru" />
                <x-text-input id="password_confirmation" name="password_confirmation" type="password"
                    class="mt-1 block w-full" required />
            </div>

            <x-primary-button class="w-full justify-center">
                Simpan Password
            </x-primary-button>
        </form>
    </div>
</x-guest-layout>
