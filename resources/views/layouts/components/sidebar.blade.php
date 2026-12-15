{{-- Sidebar (shadcn dashboard-01: variant="inset", collapsible="offcanvas", pink theme) --}}
@php
    $navMain = [
        ['title' => 'Dashboard', 'icon' => 'layout-dashboard', 'url' => route('dashboard'), 'active' => request()->routeIs('dashboard')],
        ['title' => 'Siklus & Log Haid', 'icon' => 'refresh-cw', 'url' => route('cycles.index'), 'active' => request()->routeIs('cycles.*')],
        ['title' => 'Jadwal Pengingat', 'icon' => 'alarm-clock', 'url' => route('reminders.index'), 'active' => request()->routeIs('reminders.*')],
    ];

    $navMaster = [
        ['title' => 'Periode', 'icon' => 'calendar', 'url' => route('periode.index'), 'active' => request()->routeIs('periode.*')],
        ['title' => 'Master Gejala', 'icon' => 'activity', 'url' => route('symptoms.index'), 'active' => request()->routeIs('symptoms.*')],
        ['title' => 'Obat & Suplemen', 'icon' => 'pill', 'url' => route('medications.index'), 'active' => request()->routeIs('medications.*')],
    ];

    $navAdmin = [
        ['title' => 'Pengguna', 'icon' => 'users', 'url' => route('user.index'), 'active' => request()->routeIs('user.*')],
    ];

    $navLaporan = [
        ['title' => 'Laporan periode', 'url' => route('laporan.periode')],
        ['title' => 'Laporan gejala', 'url' => route('laporan.gejala')],
    ];

    $itemBase = 'flex h-8 w-full items-center gap-2 rounded-md px-2 text-sm outline-none transition-colors';
    $itemActive = 'bg-rose-100/80 font-medium text-rose-700';
    $itemIdle = 'text-zinc-700 hover:bg-rose-50 hover:text-rose-700';
@endphp

<aside id="app-sidebar"
       class="fixed inset-y-0 left-0 z-50 flex w-(--sidebar-width) -translate-x-full flex-col bg-[#fbf4f5] text-zinc-800 transition-transform duration-200 ease-linear select-none max-md:border-r max-md:border-[#f3e3e6]"
       :class="[mobileSidebarOpen ? 'translate-x-0' : '', sidebarExpanded ? 'md:translate-x-0' : '']">

    {{-- SidebarHeader --}}
    <div class="flex flex-col gap-2 p-2">
        <a href="{{ route('dashboard') }}" class="flex h-12 items-center gap-2 rounded-md p-1.5 hover:bg-rose-50">
            <img src="{{ asset('logo.svg') }}" alt="" class="size-8 rounded-lg">
            <span class="truncate text-base font-semibold">Red Menstruasi</span>
        </a>
    </div>

    {{-- SidebarContent --}}
    <div class="flex min-h-0 flex-1 flex-col gap-2 overflow-y-auto">
        {{-- NavMain: Quick Create + menu utama --}}
        <div class="flex flex-col gap-2 p-2">
            <div class="flex items-center gap-2">
                <a href="{{ route('cycles.create') }}"
                   class="flex h-8 min-w-8 flex-1 items-center gap-2 rounded-md bg-[#f43f5e] px-2 text-sm font-medium text-white transition-colors hover:bg-[#e11d48]">
                    <i data-lucide="circle-plus" class="size-4 lu-anim lu-pop"></i>
                    <span>Catat Siklus</span>
                </a>
            </div>

            <nav class="flex flex-col gap-1">
                @foreach ($navMain as $item)
                    <a href="{{ $item['url'] }}" class="{{ $itemBase }} {{ $item['active'] ? $itemActive : $itemIdle }}">
                        <i data-lucide="{{ $item['icon'] }}" class="size-4"></i>
                        <span class="truncate">{{ $item['title'] }}</span>
                    </a>
                @endforeach
            </nav>
        </div>

        {{-- NavDocuments: Data Master --}}
        <div class="flex flex-col p-2">
            <div class="flex h-8 items-center px-2 text-xs font-medium text-zinc-500">Data Master</div>
            <nav class="flex flex-col gap-1">
                @foreach ($navMaster as $item)
                    <a href="{{ $item['url'] }}" class="{{ $itemBase }} {{ $item['active'] ? $itemActive : $itemIdle }}">
                        <i data-lucide="{{ $item['icon'] }}" class="size-4"></i>
                        <span class="truncate">{{ $item['title'] }}</span>
                    </a>
                @endforeach
            </nav>
        </div>


        <div class="flex flex-col p-2">
            <div class="flex h-8 items-center px-2 text-xs font-medium text-zinc-500">Laporan</div>
            <nav class="flex flex-col gap-1">
                @foreach ($navLaporan as $item)
                    <a href="{{ $item['url'] }}" target="_blank" rel="noopener" class="{{ $itemBase }} {{ $itemIdle }}">
                        <i data-lucide="file-text" class="size-4"></i>
                        <span class="truncate">{{ $item['title'] }}</span>
                    </a>
                @endforeach
            </nav>
        </div>

        @if (auth()->user()->isAdmin())
            <div class="flex flex-col p-2">
                <div class="flex h-8 items-center px-2 text-xs font-medium text-zinc-500">Pengaturan</div>
                <nav class="flex flex-col gap-1">
                    @foreach ($navAdmin as $item)
                        <a href="{{ $item['url'] }}" class="{{ $itemBase }} {{ $item['active'] ? $itemActive : $itemIdle }}">
                            <i data-lucide="{{ $item['icon'] }}" class="size-4"></i>
                            <span class="truncate">{{ $item['title'] }}</span>
                        </a>
                    @endforeach
                </nav>
            </div>
        @endif
    </div>

    {{-- SidebarFooter: identitas pengguna dan tombol keluar --}}
    <div class="p-2">
        <div class="flex h-12 items-center gap-2 p-2">
            <span class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-rose-200 text-xs font-semibold text-rose-800">
                {{ \Illuminate\Support\Str::of(auth()->user()->name)->explode(' ')->take(2)->map(fn ($k) => \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($k, 0, 1)))->implode('') }}
            </span>
            <span class="grid min-w-0 flex-1 text-left text-sm leading-tight">
                <span class="truncate font-medium">{{ auth()->user()->name }}</span>
                <span class="truncate text-xs text-zinc-500">{{ ucfirst(auth()->user()->level) }}</span>
            </span>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="flex size-8 items-center justify-center rounded-md text-zinc-600 transition-colors hover:bg-rose-50 hover:text-rose-700" title="Keluar">
                    <i data-lucide="log-out" class="size-4"></i>
                    <span class="sr-only">Keluar</span>
                </button>
            </form>
        </div>
    </div>
</aside>
