<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Manajemen User
        </h2>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto">
        @if (session('temp_password'))
            <div class="mb-4 p-3 bg-yellow-100 border border-yellow-400 rounded">
                Password sementara: <b>{{ session('temp_password') }}</b>
            </div>
        @endif
        @if (session('status'))
            <div class="mb-4 p-3 bg-green-100 border border-green-400 rounded">
                {{ session('status') }}
            </div>
        @endif

        <a href="{{ route('admin.users.create') }}" class="mb-4 inline-block px-4 py-2 bg-blue-600 text-white rounded">
            Tambah User
        </a>

        <div class="bg-white dark:bg-gray-800 shadow rounded-lg">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300">
                    <tr>
                        <th class="px-4 py-2">Nama</th>
                        <th class="px-4 py-2">Email</th>
                        <th class="px-4 py-2">Role</th>
                        <th class="px-4 py-2">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr class="border-b">
                            <td class="px-4 py-2">{{ $user->name }}</td>
                            <td class="px-4 py-2">{{ $user->email }}</td>
                            <td class="px-4 py-2">{{ $user->role }}</td>
                            <td class="px-4 py-2 space-x-2">
                                <a href="{{ route('admin.users.edit', $user) }}" class="text-blue-600">Edit</a>
                                <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="inline">
                                    @csrf @method('DELETE')
                                    <button onclick="return confirm('Hapus user ini?')"
                                        class="text-red-600">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
