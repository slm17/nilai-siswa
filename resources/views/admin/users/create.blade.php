<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Tambah User
        </h2>
    </x-slot>

    <div class="py-6 max-w-3xl mx-auto">
        <form method="POST" action="{{ route('admin.users.store') }}"
            class="space-y-4 bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
            @csrf

            <div>
                <x-input-label value="Nama" />
                <x-text-input name="name" value="{{ old('name') }}" class="w-full" required />
            </div>

            <div>
                <x-input-label value="Email" />
                <x-text-input name="email" type="email" value="{{ old('email') }}" class="w-full" required />
            </div>

            <div>
                <x-input-label value="Role" />
                <select name="role" class="w-full rounded-md">
                    <option value="siswa">Siswa</option>
                    <option value="guru">Guru</option>
                    <option value="admin">Admin</option>
                </select>
            </div>

            <div>
                <x-input-label value="Password (opsional)" />
                <x-text-input name="password" type="password" placeholder="Kosongkan untuk auto-generate"
                    class="w-full" />
            </div>

            <label class="inline-flex items-center gap-2">
                <input type="checkbox" name="force_change" value="1" checked class="rounded">
                <span>Wajib ganti password saat login pertama</span>
            </label>

            <x-primary-button>Simpan</x-primary-button>
        </form>
    </div>
</x-app-layout>
