<nav x-data="{ open: false }" class="bg-white shadow-md border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            {{-- Left: Logo & Navigation --}}
            <div class="flex items-center">
                <!-- Logo -->
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
                    <span class="font-bold text-gray-800 hidden sm:inline">SIAKAD</span>
                </a>

                <!-- Desktop Navigation -->
                <div class="hidden sm:flex sm:space-x-1 sm:ml-10">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="px-3 py-2 rounded-md hover:bg-gray-100">
                        {{ __('Dashboard') }}
                    </x-nav-link>

                    {{-- ADMIN MENUS --}}
                    @if (Auth::user()->role === 'admin')
                        <x-nav-link :href="route('siswa.index')" :active="request()->routeIs('siswa.*')" class="px-3 py-2 rounded-md hover:bg-gray-100">
                            {{ __('Siswa') }}
                        </x-nav-link>
                        <x-nav-link :href="route('guru.index')" :active="request()->routeIs('guru.*')" class="px-3 py-2 rounded-md hover:bg-gray-100">
                            {{ __('Guru') }}
                        </x-nav-link>
                        <x-nav-link :href="route('mapel.index')" :active="request()->routeIs('mapel.*')" class="px-3 py-2 rounded-md hover:bg-gray-100">
                            {{ __('Mapel') }}
                        </x-nav-link>
                        <x-nav-link :href="route('tahun-ajaran.index')" :active="request()->routeIs('tahun-ajaran.*')" class="px-3 py-2 rounded-md hover:bg-gray-100">
                            {{ __('Tahun Ajaran') }}
                        </x-nav-link>
                        <x-nav-link :href="route('kelas.index')" :active="request()->routeIs('kelas.*')"
                            class="px-3 py-2 rounded-md hover:bg-gray-100">
                            {{ __('Kelas') }}
                        </x-nav-link>
                        <x-nav-link :href="route('pengajar.index')" :active="request()->routeIs('pengajar.*')"
                            class="px-3 py-2 rounded-md hover:bg-gray-100">
                            {{ __('Pengajar') }}
                        </x-nav-link>
                        <x-nav-link :href="route('bobot.index')" :active="request()->routeIs('bobot.*')"
                            class="px-3 py-2 rounded-md hover:bg-gray-100">
                            {{ __('Bobot Nilai') }}
                        </x-nav-link>
                        <x-nav-link :href="route('nilai.index')" :active="request()->routeIs('nilai.*')"
                            class="px-3 py-2 rounded-md hover:bg-gray-100">
                            {{ __('Nilai') }}
                        </x-nav-link>
                        <x-nav-link :href="route('laporan.index')" :active="request()->routeIs('laporan.*')"
                            class="px-3 py-2 rounded-md hover:bg-gray-100">
                            {{ __('Laporan') }}
                        </x-nav-link>
                    @endif

                    {{-- GURU MENUS --}}
                    @if (Auth::user()->role === 'guru')
                        <x-nav-link :href="route('nilai.index')" :active="request()->routeIs('nilai.*')"
                            class="px-3 py-2 rounded-md hover:bg-gray-100">
                            {{ __('Nilai') }}
                        </x-nav-link>
                        <x-nav-link :href="route('laporan.index')" :active="request()->routeIs('laporan.*')"
                            class="px-3 py-2 rounded-md hover:bg-gray-100">
                            {{ __('Laporan') }}
                        </x-nav-link>
                    @endif

                    {{-- SISWA MENUS --}}
                    @if (Auth::user()->role === 'siswa')
                        <x-nav-link :href="route('rapor.self.form')" :active="request()->routeIs('rapor.self.*')"
                            class="px-3 py-2 rounded-md hover:bg-gray-100">
                            {{ __('Rapor Saya') }}
                        </x-nav-link>
                    @endif
                </div>
            </div>

            {{-- Right: User Dropdown --}}
            <div class="hidden sm:flex sm:items-center">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button
                            class="flex items-center gap-2 px-3 py-2 rounded-md text-sm font-medium text-gray-600 hover:bg-gray-100 focus:outline-none transition">
                            <span>{{ Auth::user()->name }}</span>
                            <svg class="h-4 w-4 text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Mobile Hamburger -->
            <div class="flex items-center sm:hidden">
                <button @click="open = !open"
                    class="p-2 rounded-md text-gray-500 hover:text-gray-700 hover:bg-gray-100 focus:outline-none transition">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{ 'hidden': open, 'block': !open }" class="block" stroke-linecap="round"
                            stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{ 'block': open, 'hidden': !open }" class="hidden" stroke-linecap="round"
                            stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div :class="{ 'block': open, 'hidden': !open }" class="hidden sm:hidden border-t border-gray-200 bg-white">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>

            {{-- ROLE-BASED MENUS --}}
            @if (Auth::user()->role === 'admin')
                <x-responsive-nav-link :href="route('siswa.index')" :active="request()->routeIs('siswa.*')">
                    {{ __('Siswa') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('guru.index')" :active="request()->routeIs('guru.*')">
                    {{ __('Guru') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('mapel.index')" :active="request()->routeIs('mapel.*')">
                    {{ __('Mapel') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('tahun-ajaran.index')" :active="request()->routeIs('tahun-ajaran.*')">
                    {{ __('Tahun Ajaran') }}
                    <x-responsive-nav-link :href="route('kelas.index')" :active="request()->routeIs('kelas.*')">
                        {{ __('Kelas') }}
                    </x-responsive-nav-link>
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('pengajar.index')" :active="request()->routeIs('pengajar.*')">
                    {{ __('Pengajar') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('bobot.index')" :active="request()->routeIs('bobot.*')">
                    {{ __('Bobot Nilai') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('nilai.index')" :active="request()->routeIs('nilai.*')">
                    {{ __('Nilai') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('laporan.index')" :active="request()->routeIs('laporan.*')">
                    {{ __('Laporan') }}
                </x-responsive-nav-link>
            @endif

            @if (Auth::user()->role === 'guru')
                <x-responsive-nav-link :href="route('nilai.index')" :active="request()->routeIs('nilai.*')">
                    {{ __('Nilai') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('laporan.index')" :active="request()->routeIs('laporan.*')">
                    {{ __('Laporan') }}
                </x-responsive-nav-link>
            @endif

            @if (Auth::user()->role === 'siswa')
                <x-responsive-nav-link :href="route('rapor.self.form')" :active="request()->routeIs('rapor.self.*')">
                    {{ __('Rapor Saya') }}
                </x-responsive-nav-link>
            @endif
        </div>

        <!-- User Info -->
        <div class="border-t border-gray-200 px-4 py-3">
            <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
            <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
        </div>
        <div class="space-y-1 px-4 pb-3">
            <x-responsive-nav-link :href="route('profile.edit')">
                {{ __('Profile') }}
            </x-responsive-nav-link>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <x-responsive-nav-link :href="route('logout')"
                    onclick="event.preventDefault(); this.closest('form').submit();">
                    {{ __('Log Out') }}
                </x-responsive-nav-link>
            </form>
        </div>
    </div>
</nav>
