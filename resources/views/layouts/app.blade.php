<!DOCTYPE html>
<html lang="id" class="h-full bg-[#fbf4f5]">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="icon" href="{{ asset('logo.svg') }}" type="image/svg+xml">
    <title>@hasSection('header_title')@yield('header_title') - @endif{{ config('app.name', 'Red Menstruasi') }}</title>

    {{-- Fonts per docs/design --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">


    {{-- AlpineJS for Snappy UI Interactivity --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>

    {{-- Vite CSS & JS --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Inter', ui-sans-serif, system-ui, -apple-system, sans-serif;
            color: #14140f;
            background-color: #fbf4f5;
        }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="h-full antialiased selection:bg-rose-100 selection:text-rose-900"
      x-data="{
          sidebarExpanded: localStorage.getItem('sidebar_expanded') !== 'false',
          mobileSidebarOpen: false,
          searchOpen: false,
          toggleSidebar() {
              this.sidebarExpanded = !this.sidebarExpanded;
              localStorage.setItem('sidebar_expanded', this.sidebarExpanded);
          }
      }"
      @keydown.window.ctrl.b.prevent="toggleSidebar()"
      @keydown.window.cmd.b.prevent="toggleSidebar()"
      @keydown.window.ctrl.k.prevent="searchOpen = !searchOpen"
      @keydown.window.cmd.k.prevent="searchOpen = !searchOpen"
      @keydown.escape.window="searchOpen = false; mobileSidebarOpen = false">

    <div class="min-h-full flex flex-col" style="--sidebar-width: 18rem; --header-height: 3rem;">
        {{-- Sidebar Component (shadcn dashboard-01: inset variant, offcanvas collapse) --}}
        @include('layouts.components.sidebar')

        {{-- Mobile Overlay Backdrop --}}
        <div x-show="mobileSidebarOpen"
             x-cloak
             x-transition:enter="transition-opacity ease-linear duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition-opacity ease-linear duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click="mobileSidebarOpen = false"
             class="fixed inset-0 z-40 bg-zinc-900/40 backdrop-blur-xs md:hidden"></div>

        {{-- Main Page Shell --}}
        <div class="flex-1 flex flex-col min-w-0 transition-[padding] duration-200 ease-linear md:p-2"
             :class="sidebarExpanded ? 'md:pl-(--sidebar-width)' : ''">

          {{-- SidebarInset: kartu putih membulat di atas latar sidebar --}}
          <div class="flex flex-1 flex-col bg-white md:rounded-xl md:border md:border-[#f3e3e6] md:shadow-xs">

            {{-- Top Header (shadcn dashboard-01 SiteHeader) --}}
            @include('layouts.components.header')

            {{-- Main Content Canvas --}}
            <main class="flex-1 w-full space-y-6 px-4 py-4 lg:px-6 md:py-6">
                {{-- Breadcrumb Area --}}
                @hasSection('breadcrumb')
                    <div class="mb-2">
                        @yield('breadcrumb')
                    </div>
                @endif

                {{-- Global Flash Alerts per docs/design --}}
                @if (session('success'))
                    <div class="p-4 md:hidden rounded-lg bg-emerald-50/90 border border-emerald-200 text-emerald-900 flex items-center justify-between" role="alert">
                        <p class="text-sm text-emerald-800">{{ session('success') }}</p>
                        <button type="button" onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900 p-1.5 rounded-lg" aria-label="Tutup">
                            <i data-lucide="x" class="size-3.5"></i>
                        </button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="p-4 md:hidden rounded-lg bg-rose-50/90 border border-rose-200 text-rose-900 flex items-center justify-between" role="alert">
                        <p class="text-sm text-rose-800">{{ session('error') }}</p>
                        <button type="button" onclick="this.parentElement.remove()" class="text-rose-600 hover:text-rose-900 p-1.5 rounded-lg" aria-label="Tutup">
                            <i data-lucide="x" class="size-3.5"></i>
                        </button>
                    </div>
                @endif

                {{-- Yield View Content --}}
                @yield('content')
            </main>
          </div>
        </div>
    </div>

    {{-- Interactive Command Palette / Search Dialog (Ctrl+K / Cmd+K) --}}
    <div x-show="searchOpen"
         x-cloak
         class="fixed inset-0 z-50 overflow-y-auto p-4 sm:p-6 md:p-20 flex items-start justify-center"
         role="dialog" aria-modal="true">

        {{-- Backdrop --}}
        <div x-show="searchOpen"
             x-transition:enter="ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 bg-zinc-900/40 backdrop-blur-sm"
             @click="searchOpen = false"></div>

        {{-- Modal Dialog --}}
        <div x-show="searchOpen"
             x-transition:enter="ease-out duration-200"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="ease-in duration-150"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             class="relative w-full max-w-lg bg-white rounded-xl border border-[#f3e3e6] shadow-lg overflow-hidden"
             x-data="{
                 searchQuery: '',
                 items: [
                     { title: 'Dashboard', url: '{{ route('dashboard') }}' },
                     { title: 'Periode', url: '{{ route('periode.index') }}' },
                     { title: 'Tambah periode', url: '{{ route('periode.create') }}' },
                     { title: 'Siklus & log haid', url: '{{ route('cycles.index') }}' },
                     { title: 'Catat siklus baru', url: '{{ route('cycles.create') }}' },
                     { title: 'Master gejala', url: '{{ route('symptoms.index') }}' },
                     { title: 'Obat & suplemen', url: '{{ route('medications.index') }}' },
                     { title: 'Jadwal pengingat', url: '{{ route('reminders.index') }}' },
                     { title: 'phpMyAdmin', url: 'http://localhost:8081' }
                 ],
                 get filteredItems() {
                     if (!this.searchQuery) return this.items;
                     return this.items.filter(item =>
                         item.title.toLowerCase().includes(this.searchQuery.toLowerCase())
                     );
                 }
             }">

            {{-- Input Bar --}}
            <div class="flex items-center px-4 border-b border-[#fed7dc]/80">
                <i data-lucide="search" class="size-4 text-zinc-400 lu-anim lu-pop"></i>
                <input type="text"
                       x-model="searchQuery"
                       placeholder="Cari menu"
                       class="w-full px-3 py-3.5 text-xs text-[#14140f] placeholder-zinc-400 focus:outline-none"
                       autofocus>
                <span class="px-2 py-0.5 rounded bg-zinc-100 text-zinc-500 text-[10px] font-mono">ESC</span>
            </div>

            {{-- Results List --}}
            <div class="max-h-80 overflow-y-auto p-2 divide-y divide-zinc-50">
                <template x-for="item in filteredItems" :key="item.url">
                    <a :href="item.url"
                       class="block rounded-lg px-3 py-2 text-sm text-zinc-900 transition-colors hover:bg-rose-50 hover:text-rose-700"
                       x-text="item.title"></a>
                </template>
                <div x-show="filteredItems.length === 0" class="py-8 text-center text-xs text-zinc-500">
                    Tidak ditemukan hasil untuk "<span x-text="searchQuery"></span>"
                </div>
            </div>

        </div>
    </div>
    {{-- Toast desktop: pesan dari session dan galat validasi --}}
    <div id="toast-root" aria-live="polite"></div>
    <div id="flash-data" hidden
         data-success="{{ session('success') }}"
         data-error="{{ session('error') }}"
         data-validation="{{ $errors->any() ? 'Periksa kembali isian formulir.' : '' }}"></div>

    {{-- Lucide Icons (lucide.dev): semua <i data-lucide="..."> diubah menjadi SVG --}}
    <script src="https://unpkg.com/lucide@1.91.0/dist/umd/lucide.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => lucide.createIcons());
    </script>
</body>
</html>
