<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panduan') - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>

<body class="bg-background font-poppins antialiased h-screen flex flex-col" x-data="{ sidebarOpen: false }">

    <!-- NAVBAR -->
    <nav class="h-16 bg-surface border-b border-gray-200 flex items-center justify-between px-4 lg:px-6 fixed top-0 left-0 right-0 z-20">
        <a href="{{ route('admin.guide.overview') }}" class="text-xl font-bold text-secondary">
            Admin<span class="font-nunito">Wisata</span>
        </a>
        <div class="flex items-center gap-3">
            <!-- floating button (visible below lg) -->
            <button @click="sidebarOpen = true"
                class="lg:hidden text-gray-500 hover:text-gray-700 focus:outline-none">
                <x-heroicon-o-bars-3 class="w-6 h-6" />
            </button>
            <a href="{{ url('/admin') }}"
                class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-gray-900 bg-gray-100 hover:bg-gray-200 rounded-md px-3 py-2 transition">
                <x-heroicon-o-arrow-left class="w-4 h-4 mr-1.5" />
                <span class="hidden md:inline">Kembali ke Admin</span>
            </a>
        </div>
    </nav>

    <!-- MAIN CONTENT -->
    <div class="flex flex-1 pt-20 max-w-7xl mx-auto w-full px-4">
        <!-- overlay backdrop (mobile/tablet) -->
        <div x-show="sidebarOpen"
            x-transition:enter="transition-opacity ease-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition-opacity ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-30 bg-black/50 lg:hidden"
            @click="sidebarOpen = false">
        </div>

        <!-- LEFT SIDEBAR -->
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
            class="fixed inset-y-0 left-0 z-40 lg:z-10 w-80 bg-background border-r border-gray-200 shadow-lg transform transition-transform duration-300 ease-in-out lg:translate-x-0 lg:inset-0 lg:shadow-none lg:border-0 lg:flex-shrink-0 overflow-y-auto lg:sticky lg:top-20 lg:self-start lg:h-[calc(100vh-4rem)]">
            <div class="p-4 flex items-center justify-between lg:hidden">
                <span class="text-sm font-semibold text-gray-500 uppercase tracking-wider font-jakarta">Daftar Panduan</span>
                <button @click="sidebarOpen = false" class="text-gray-500 hover:text-gray-700">
                    <x-heroicon-o-x-mark class="w-5 h-5" />
                </button>
            </div>
            <div class="p-4 lg:p-0">
                <h2 class="hidden lg:block text-sm font-semibold text-gray-500 uppercase tracking-wider mb-4 font-jakarta">Daftar Panduan</h2>
                <nav class="space-y-1">
                    <!-- overview -->
                    <a href="{{ route('admin.guide.overview') }}"
                        class="block px-3 py-2 text-sm rounded-md transition
                              {{ request()->routeIs('admin.guide.overview') ? 'text-secondary font-medium' : 'text-gray-800 hover:text-secondary' }}">
                        Ikhtisar
                    </a>

                    <!-- destination -->
                    <a href="{{ route('admin.guide.destination') }}"
                        class="block px-3 py-2 text-sm rounded-md transition
                              {{ request()->routeIs('admin.guide.destination') ? 'text-secondary font-medium' : 'text-gray-800 hover:text-secondary' }}">
                        Destinasi Wisata
                    </a>
                    @if(request()->routeIs('admin.guide.destination'))
                    <div class="ml-4 space-y-1 mt-1">
                        <a href="#attributes" class="block px-3 py-1.5 text-sm text-gray-700 hover:text-secondary rounded-md transition">Atribut Destinasi Wisata</a>
                        <a href="#page" class="block px-3 py-1.5 text-sm text-gray-700 hover:text-secondary rounded-md transition">Halaman Destinasi Wisata</a>
                        <a href="#create" class="block px-3 py-1.5 text-sm text-gray-700 hover:text-secondary rounded-md transition">Menambahkan Destinasi Wisata</a>
                        <a href="#detail" class="block px-3 py-1.5 text-sm text-gray-700 hover:text-secondary rounded-md transition">Melihat Detail Destinasi Wisata</a>
                        <a href="#edit" class="block px-3 py-1.5 text-sm text-gray-700 hover:text-secondary rounded-md transition">Mengubah Data Destinasi Wisata</a>
                        <a href="#delete" class="block px-3 py-1.5 text-sm text-gray-700 hover:text-secondary rounded-md transition">Menghapus Destinasi Wisata</a>
                    </div>
                    @endif

                    <!-- tiket -->
                    <a href="{{ route('admin.guide.ticket') }}"
                        class="block px-3 py-2 text-sm rounded-md transition
                              {{ request()->routeIs('admin.guide.ticket') ? 'text-secondary font-medium' : 'text-gray-800 hover:text-secondary' }}">
                        Tiket
                    </a>
                    @if(request()->routeIs('admin.guide.ticket'))
                    <div class="ml-4 space-y-1 mt-1">
                        <a href="#ticket-attributes" class="block px-3 py-1.5 text-sm text-gray-700 hover:text-secondary rounded-md transition">Atribut Tiket</a>
                        <a href="#ticket-status-cycle" class="block px-3 py-1.5 text-sm text-gray-700 hover:text-secondary rounded-md transition">Status Tiket</a>
                        <a href="#ticket-table" class="block px-3 py-1.5 text-sm text-gray-700 hover:text-secondary rounded-md transition">Halaman Tiket</a>
                        <a href="#ticket-detail" class="block px-3 py-1.5 text-sm text-gray-700 hover:text-secondary rounded-md transition">Melihat Detail Tiket</a>
                        <a href="#ticket-status" class="block px-3 py-1.5 text-sm text-gray-700 hover:text-secondary rounded-md transition">Mengubah Status Tiket</a>
                    </div>
                    @endif

                    <!-- afiliasi -->
                    <a href="{{ route('admin.guide.affiliate') }}"
                        class="block px-3 py-2 text-sm rounded-md transition
                              {{ request()->routeIs('admin.guide.affiliate') ? 'text-secondary font-medium' : 'text-gray-800 hover:text-secondary' }}">
                        Afiliasi
                    </a>
                    @if(request()->routeIs('admin.guide.affiliate'))
                    <div class="ml-4 space-y-1 mt-1">
                        <a href="#affiliate-attributes" class="block px-3 py-1.5 text-sm text-gray-700 hover:text-secondary rounded-md transition">Atribut Afiliasi</a>
                        <a href="#affiliate-table" class="block px-3 py-1.5 text-sm text-gray-700 hover:text-secondary rounded-md transition">Tabel Afiliasi</a>
                        <a href="#affiliate-detail" class="block px-3 py-1.5 text-sm text-gray-700 hover:text-secondary rounded-md transition">Melihat Detail Afiliasi</a>
                    </div>
                    @endif

                    <!-- pengaturan -->
                    <a href="{{ route('admin.guide.setting') }}"
                        class="block px-3 py-2 text-sm rounded-md transition
                              {{ request()->routeIs('admin.guide.setting') ? 'text-secondary font-medium' : 'text-gray-800 hover:text-secondary' }}">
                        Pengaturan
                    </a>
                    @if(request()->routeIs('admin.guide.setting'))
                    <div class="ml-4 space-y-1 mt-1">
                        <a href="#pengaturan-access" class="block px-3 py-1.5 text-sm text-gray-700 hover:text-secondary rounded-md transition">Mengakses Halaman</a>
                        <a href="#pengaturan-api" class="block px-3 py-1.5 text-sm text-gray-700 hover:text-secondary rounded-md transition">API Key Global</a>
                        <a href="#pengaturan-wa" class="block px-3 py-1.5 text-sm text-gray-700 hover:text-secondary rounded-md transition">Nomor WhatsApp</a>
                        <a href="#pengaturan-profil" class="block px-3 py-1.5 text-sm text-gray-700 hover:text-secondary rounded-md transition">Informasi Profil</a>
                        <a href="#pengaturan-logout" class="block px-3 py-1.5 text-sm text-gray-700 hover:text-secondary rounded-md transition">Logout</a>
                    </div>
                    @endif
                </nav>
            </div>
        </aside>

        <!-- RIGHT CONTENT -->
        <main class="overflow-y-auto p-3 md:p-6 lg:p-8 min-h-0 w-full">
            @yield('content')
        </main>
    </div>

    <!-- Footer line -->
    <p class="mt-10 pb-4 text-center text-xs text-gray-600">
        &copy; {{ date('Y') }} AdminWisata – Pusat Panduan
    </p>

    @stack('scripts')
</body>

</html>