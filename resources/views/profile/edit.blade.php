{{-- <x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout> --}}

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Profil Saya</h2>
    </x-slot>

    {{-- Alerts --}}
    @if (session('status') === 'profile-updated')
        <div class="mb-4 rounded-xl bg-green-50 text-green-800 px-4 py-3">Profil berhasil diperbarui.</div>
    @endif
    @if (session('status') === 'password-updated')
        <div class="mb-4 rounded-xl bg-green-50 text-green-800 px-4 py-3">Password berhasil diganti.</div>
    @endif

    <div class="grid md:grid-cols-2 gap-6">
        {{-- Info akun & role (opsional tampilkan nis/kelas untuk siswa) --}}
        <div class="rounded-2xl border bg-white p-6">
            <h3 class="font-semibold mb-4">Informasi Akun</h3>
            <div class="space-y-2 text-sm">
                <div><span class="text-gray-500">Nama</span>: <span class="font-medium">{{ $user->name }}</span></div>
                <div><span class="text-gray-500">Email</span>: <span class="font-medium">{{ $user->email }}</span>
                </div>
                <div><span class="text-gray-500">Role</span>: <span
                        class="font-medium uppercase">{{ $user->role }}</span></div>

                @if ($user->role === 'siswa' && $user->siswa)
                    <div class="pt-2">
                        <div class="text-gray-500">Info Siswa</div>
                        <div>NIS: <span class="font-medium">{{ $user->siswa->nis }}</span></div>
                        <div>Kelas: <span class="font-medium">{{ $user->siswa->kelas->nama ?? '-' }}</span></div>
                    </div>
                @endif
            </div>
        </div>

        {{-- Form update profil --}}
        <div class="rounded-2xl border bg-white p-6">
            <h3 class="font-semibold mb-4">Ubah Profil</h3>
            <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
                @csrf @method('PATCH')

                <div>
                    <label class="block text-sm mb-1">Nama</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}"
                        class="w-full rounded-xl border px-3 py-2">
                    @error('name')
                        <div class="text-sm text-red-600">{{ $message }}</div>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}"
                        class="w-full rounded-xl border px-3 py-2">
                    @error('email')
                        <div class="text-sm text-red-600">{{ $message }}</div>
                    @enderror
                </div>

                <button class="rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2">Simpan
                    Perubahan</button>
            </form>
        </div>

        {{-- Form ganti password --}}
        <div class="rounded-2xl border bg-white p-6 md:col-span-2">
            <h3 class="font-semibold mb-4">Ganti Password</h3>
            <form method="POST" action="{{ route('profile.password') }}" class="grid md:grid-cols-3 gap-4">
                @csrf @method('PUT')

                <div>
                    <label class="block text-sm mb-1">Password Saat Ini</label>
                    <input type="password" name="current_password" class="w-full rounded-xl border px-3 py-2">
                    @error('current_password')
                        <div class="text-sm text-red-600">{{ $message }}</div>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm mb-1">Password Baru</label>
                    <input type="password" name="password" class="w-full rounded-xl border px-3 py-2">
                    @error('password')
                        <div class="text-sm text-red-600">{{ $message }}</div>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm mb-1">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" class="w-full rounded-xl border px-3 py-2">
                </div>

                <div class="md:col-span-3">
                    <button class="rounded-xl bg-gray-900 text-white px-4 py-2">Update Password</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
