{{-- SiteHeader (shadcn dashboard-01): trigger + separator + title, actions on the right --}}
<header class="sticky top-0 z-30 flex h-(--header-height) shrink-0 items-center gap-2 border-b border-[#f3e3e6] bg-white/90 backdrop-blur md:rounded-t-xl">
    <div class="flex w-full items-center gap-1 px-4 lg:gap-2 lg:px-6">
        <button type="button"
                @click="window.innerWidth < 768 ? mobileSidebarOpen = !mobileSidebarOpen : toggleSidebar()"
                class="-ml-1 flex size-7 items-center justify-center rounded-md text-zinc-700 transition-colors hover:bg-rose-50 hover:text-rose-700"
                title="Toggle Sidebar (Ctrl+B / ⌘B)">
            <i data-lucide="panel-left" class="size-4"></i>
            <span class="sr-only">Toggle Sidebar</span>
        </button>
        <div class="mx-2 h-4 w-px bg-[#e9d5d9]"></div>
        <h1 class="text-base font-medium text-zinc-900">
            @hasSection('header_title')
                @yield('header_title')
            @else
                Dashboard
            @endif
        </h1>

        <div class="ml-auto flex items-center gap-2">
            <button type="button" @click="searchOpen = true"
                    class="inline-flex h-8 items-center gap-2 rounded-md border border-[#f3d5da] bg-white px-2 text-sm text-zinc-500 transition-colors hover:bg-rose-50 sm:px-3">
                <i data-lucide="search" class="size-4 lu-anim lu-pop"></i>
                <span class="hidden sm:inline">Cari</span>
                <kbd class="hidden rounded border border-[#f3d5da] px-1.5 font-mono text-xs sm:inline">⌘K</kbd>
                <span class="sr-only sm:hidden">Cari</span>
            </button>
        </div>
    </div>
</header>
