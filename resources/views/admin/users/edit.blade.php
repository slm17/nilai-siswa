<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Edit User
        </h2>
    </x-slot>

    <div class="py-6 max-w-3xl mx-auto">
        <form method="POST" action="{{ route('admin.users.update', $user) }}"
            class="space-y-4 bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
            @csrf
            @method('PUT')

            <div>
                <x-input-label value="Nama" />
                <x-text-input name="name" value="{{ old('name', $user->name) }}" class="w-full" required />
            </div>

            <div>
                <x-input-label value="Email" />
                <x-text-input name="email" type="email" value="{{ old('email', $user->email) }}" class="w-full"
                    required />
            </div>

            <div>
                <x-input-label value="Role" />
                <select name="role" class="w-full rounded-md">
                    <option value="siswa" @selected($user->role === 'siswa')>Siswa</option>
                    <option value="guru" @selected($user->role === 'guru')>Guru</option>
                    <option value="admin" @selected($user->role === 'admin')>Admin</option>
                </select>
            </div>

            <x-primary-button>Update</x-primary-button>
        </form>

        {{-- Reset Password --}}
        <div class="mt-6">
            <form method="POST" action="{{ route('admin.users.reset_password', $user) }}"
                onsubmit="return confirm('Reset password pengguna ini?');">
                @csrf
                <x-secondary-button>Reset Password & Paksa Ganti</x-secondary-button>
            </form>
        </div>
    </div>
</x-app-layout>
