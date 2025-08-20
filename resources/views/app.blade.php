<!doctype html>
<html lang="id" x-data="{ sidebarOpen: false }" class="h-full">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="h-full bg-gray-50 antialiased">
    @php
        $role = auth()->user()->role ?? null;
        $isRoute = fn($pat) => request()->routeIs($pat);
        $navClass = fn($active) => $active
            ? 'flex items-center gap-3 px-3 py-2 rounded-xl bg-gray-900 text-white'
            : 'flex items-center gap-3 px-3 py-2 rounded-xl text-gray-700 hover:bg-gray-100';
    @endphp

    <div class="min-h-screen flex">

        {{-- SIDEBAR - Desktop --}}
        <aside class="hidden md:flex md:w-64 md:flex-col md:gap-4 border-r bg-white">
            <div class="h-16 px-4 flex items-center border-b">
                <a href="{{ route('dashboard') }}" class="text-lg font-semibold tracking-tight">
                    {{ config('app.name', 'Laravel') }}
                </a>
            </div>

            <nav class="px-3 py-4 flex-1 space-y-6">
                {{-- MAIN --}}
                <div>
                    <div class="px-3 text-xs font-semibold uppercase tracking-wide text-gray-400 mb-2">Main</div>
                    <a href="{{ route('dashboard') }}" class="{{ $navClass($isRoute('dashboard')) }}">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 12l9-9 9 9M4 10v10a1 1 0 001 1h5m4 0h5a1 1 0 001-1V10" />
                        </svg>
                        <span>Dashboard</span>
                    </a>
                </div>

                {{-- ADMIN --}}
                @if ($role === 'admin')
                    <div>
                        <div class="px-3 text-xs font-semibold uppercase tracking-wide text-gray-400 mb-2">Data Master
                        </div>
                        <div class="space-y-1">
                            <a href="{{ route('siswa.index') }}" class="{{ $navClass($isRoute('siswa.*')) }}">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path
                                        d="M5.121 17.804A4 4 0 017 17h10a4 4 0 011.879.804M15 11a3 3 0 10-6 0 3 3 0 006 0z"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <span>Siswa</span>
                            </a>
                            <a href="{{ route('guru.index') }}" class="{{ $navClass($isRoute('guru.*')) }}">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path d="M8 7V3m8 4V3M4 11h16M5 19h14a2 2 0 002-2v-6H3v6a2 2 0 002 2z"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <span>Guru</span>
                            </a>
                            <a href="{{ route('mapel.index') }}" class="{{ $navClass($isRoute('mapel.*')) }}">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path d="M12 20l9-16H3l9 16z" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                                <span>Mapel</span>
                            </a>
                            <a href="{{ route('kelas.index') }}" class="{{ $navClass($isRoute('kelas.*')) }}">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path d="M3 7h18M3 12h18M3 17h18" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                                <span>Kelas</span>
                            </a>
                            <a href="{{ route('tahun-ajaran.index') }}"
                                class="{{ $navClass($isRoute('tahun-ajaran.*')) }}">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path d="M8 7h8M8 11h8M8 15h5M5 5h14v14H5z" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                                <span>Tahun Ajaran</span>
                            </a>
                            <a href="{{ route('pengajar.index') }}" class="{{ $navClass($isRoute('pengajar.*')) }}">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path d="M5 13l4 4L19 7" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                                <span>Pengajar</span>
                            </a>
                            <a href="{{ route('bobot.index') }}" class="{{ $navClass($isRoute('bobot.*')) }}">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path
                                        d="M12 8c-1.657 0-3 1.567-3 3.5S10.343 15 12 15s3-1.567 3-3.5S13.657 8 12 8zM5 20h14"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <span>Bobot Nilai</span>
                            </a>
                        </div>
                    </div>

                    <div>
                        <div class="px-3 text-xs font-semibold uppercase tracking-wide text-gray-400 mb-2">Penilaian &
                            Laporan</div>
                        <div class="space-y-1">
                            <a href="{{ route('nilai.index') }}" class="{{ $navClass($isRoute('nilai.*')) }}">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path d="M9 17v-6m6 6V7M3 3h18v18H3z" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                                <span>Input Nilai</span>
                            </a>
                            <a href="{{ route('rapor.form') }}"
                                class="{{ $navClass($isRoute('rapor.form') || $isRoute('rapor.show') || $isRoute('rapor.pdf')) }}">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path d="M12 6v12m6-6H6" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                                <span>Rapor Per Siswa</span>
                            </a>
                            <a href="{{ route('laporan.index') }}" class="{{ $navClass($isRoute('laporan.*')) }}">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path d="M9 17v-2a4 4 0 014-4h6" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                                <span>Laporan Rekap</span>
                            </a>
                        </div>
                    </div>
                @endif

                {{-- GURU --}}
                @if ($role === 'guru')
                    <div>
                        <div class="px-3 text-xs font-semibold uppercase tracking-wide text-gray-400 mb-2">Pengajaran
                            Saya</div>
                        <div class="space-y-1">
                            <a href="{{ route('nilai.index') }}" class="{{ $navClass($isRoute('nilai.*')) }}">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path d="M9 17v-6m6 6V7M3 3h18v18H3z" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                                <span>Input Nilai</span>
                            </a>
                            <a href="{{ route('laporan.index') }}" class="{{ $navClass($isRoute('laporan.*')) }}">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path d="M9 17v-2a4 4 0 014-4h6" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                                <span>Laporan</span>
                            </a>
                        </div>
                    </div>
                @endif

                {{-- SISWA --}}
                @if ($role === 'siswa')
                    <div>
                        <div class="px-3 text-xs font-semibold uppercase tracking-wide text-gray-400 mb-2">Akademik
                            Saya</div>
                        <div class="space-y-1">
                            <a href="{{ route('rapor.self.form') }}"
                                class="{{ $navClass($isRoute('rapor.self.*')) }}">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path d="M12 6v12m6-6H6" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                                <span>Rapor Saya</span>
                            </a>
                        </div>
                    </div>
                @endif
            </nav>

            <div class="mt-auto px-3 pb-4">
                <div class="px-3 text-xs font-semibold uppercase tracking-wide text-gray-400 mb-2">Akun</div>
                <div class="space-y-2">
                    <a href="{{ route('profile.edit') }}" class="{{ $navClass($isRoute('profile.edit')) }}">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path d="M15.232 5.232l3.536 3.536M4 13v7h7l9.536-9.536a2.5 2.5 0 00-3.536-3.536L7.5 16.5"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <span>Profil</span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="w-full {{ $navClass(false) }}">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path
                                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H6a2 2 0 01-2-2V7a2 2 0 012-2h5a2 2 0 012 2v1"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            <span>Logout</span>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        {{-- SIDEBAR - Mobile Drawer --}}
        <div class="md:hidden" x-cloak>
            <div x-show="sidebarOpen" class="fixed inset-0 z-40" aria-hidden="true">
                <div class="absolute inset-0 bg-black/40" @click="sidebarOpen = false"></div>
                <aside class="absolute inset-y-0 left-0 z-50 w-72 bg-white border-r p-4" x-show="sidebarOpen"
                    x-transition:enter="transition transform ease-out duration-200"
                    x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0"
                    x-transition:leave="transition transform ease-in duration-150"
                    x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full">
                    <div class="h-12 flex items-center justify-between mb-3">
                        <a href="{{ route('dashboard') }}"
                            class="text-base font-semibold">{{ config('app.name', 'Laravel') }}</a>
                        <button class="p-2 rounded-lg hover:bg-gray-100" @click="sidebarOpen=false">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" stroke="currentColor" fill="none">
                                <path d="M6 18L18 6M6 6l12 12" stroke-width="2" stroke-linecap="round" />
                            </svg>
                        </button>
                    </div>

                    <nav class="space-y-4 overflow-y-auto h-[calc(100vh-5rem)] pr-1">
                        <a href="{{ route('dashboard') }}"
                            class="{{ $navClass($isRoute('dashboard')) }}">Dashboard</a>

                        @if ($role === 'admin')
                            <div>
                                <div class="px-1 text-xs font-semibold uppercase tracking-wide text-gray-400 mb-2">Data
                                    Master</div>
                                <div class="space-y-1">
                                    <a href="{{ route('siswa.index') }}"
                                        class="{{ $navClass($isRoute('siswa.*')) }}">Siswa</a>
                                    <a href="{{ route('guru.index') }}"
                                        class="{{ $navClass($isRoute('guru.*')) }}">Guru</a>
                                    <a href="{{ route('mapel.index') }}"
                                        class="{{ $navClass($isRoute('mapel.*')) }}">Mapel</a>
                                    <a href="{{ route('kelas.index') }}"
                                        class="{{ $navClass($isRoute('kelas.*')) }}">Kelas</a>
                                    <a href="{{ route('tahun-ajaran.index') }}"
                                        class="{{ $navClass($isRoute('tahun-ajaran.*')) }}">Tahun Ajaran</a>
                                    <a href="{{ route('pengajar.index') }}"
                                        class="{{ $navClass($isRoute('pengajar.*')) }}">Pengajar</a>
                                    <a href="{{ route('bobot.index') }}"
                                        class="{{ $navClass($isRoute('bobot.*')) }}">Bobot Nilai</a>
                                </div>
                            </div>
                            <div>
                                <div class="px-1 text-xs font-semibold uppercase tracking-wide text-gray-400 mb-2">
                                    Penilaian & Laporan</div>
                                <div class="space-y-1">
                                    <a href="{{ route('nilai.index') }}"
                                        class="{{ $navClass($isRoute('nilai.*')) }}">Input Nilai</a>
                                    <a href="{{ route('rapor.form') }}"
                                        class="{{ $navClass($isRoute('rapor.form') || $isRoute('rapor.show') || $isRoute('rapor.pdf')) }}">Rapor
                                        Per Siswa</a>
                                    <a href="{{ route('laporan.index') }}"
                                        class="{{ $navClass($isRoute('laporan.*')) }}">Laporan Rekap</a>
                                </div>
                            </div>
                        @endif

                        @if ($role === 'guru')
                            <div>
                                <div class="px-1 text-xs font-semibold uppercase tracking-wide text-gray-400 mb-2">
                                    Pengajaran Saya</div>
                                <div class="space-y-1">
                                    <a href="{{ route('nilai.index') }}"
                                        class="{{ $navClass($isRoute('nilai.*')) }}">Input Nilai</a>
                                    <a href="{{ route('laporan.index') }}"
                                        class="{{ $navClass($isRoute('laporan.*')) }}">Laporan</a>
                                </div>
                            </div>
                        @endif

                        @if ($role === 'siswa')
                            <div>
                                <div class="px-1 text-xs font-semibold uppercase tracking-wide text-gray-400 mb-2">
                                    Akademik Saya</div>
                                <div class="space-y-1">
                                    <a href="{{ route('rapor.self.form') }}"
                                        class="{{ $navClass($isRoute('rapor.self.*')) }}">Rapor Saya</a>
                                </div>
                            </div>
                        @endif

                        <div>
                            <div class="px-1 text-xs font-semibold uppercase tracking-wide text-gray-400 mb-2">Akun
                            </div>
                            <a href="{{ route('profile.edit') }}"
                                class="{{ $navClass($isRoute('profile.edit')) }}">Profil</a>
                            <form method="POST" action="{{ route('logout') }}" class="mt-1">
                                @csrf
                                <button class="w-full {{ $navClass(false) }}">Logout</button>
                            </form>
                        </div>
                    </nav>
                </aside>
            </div>
        </div>

        {{-- TOP BAR --}}
        <header class="sticky top-0 z-30 md:ms-64 border-b bg-white/80 backdrop-blur">
            <div class="h-16 max-w-full mx-auto px-4 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <button class="md:hidden p-2 rounded-lg hover:bg-gray-100" @click="sidebarOpen = true"
                        aria-label="Toggle sidebar">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" stroke="currentColor" fill="none">
                            <path d="M4 6h16M4 12h16M4 18h16" stroke-width="2" stroke-linecap="round" />
                        </svg>
                    </button>
                    {{-- Slot header Breeze --}}
                    @isset($header)
                        <div class="text-base font-semibold">{{ $header }}</div>
                    @endisset
                </div>

                <div class="flex items-center gap-3">
                    <a href="{{ route('profile.edit') }}"
                        class="hidden sm:inline-flex items-center gap-2 px-3 py-1.5 rounded-xl hover:bg-gray-100 text-sm">
                        <span class="hidden sm:inline">Profil</span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button
                            class="px-3 py-1.5 rounded-xl bg-gray-900 text-white hover:opacity-90 text-sm">Logout</button>
                    </form>
                </div>
            </div>
        </header>

        {{-- MAIN CONTENT (slot) --}}
        <main class="flex-1 md:ms-64 p-6">
            {{ $slot }}
        </main>
    </div>
</body>

</html>
