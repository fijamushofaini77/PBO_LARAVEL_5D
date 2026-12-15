@extends('layouts.app')

@section('header_title', 'Master Data Periode')

@section('content')
    <div class="space-y-4"
         x-data="{
             search: '',
             statusFilter: 'all',
             matches(name, code, status) {
                 const q = this.search.toLowerCase();
                 const matchesQuery = !q || name.toLowerCase().includes(q) || code.toLowerCase().includes(q);
                 const matchesStatus = this.statusFilter === 'all' || (this.statusFilter === 'active' && status === '1') || (this.statusFilter === 'inactive' && status === '0');
                 return matchesQuery && matchesStatus;
             }
         }">

        {{-- Card Container (rounded-[28px], tonal contrast per docs/design) --}}
        <div class="perk-card bg-white overflow-hidden">
            {{-- Header Toolbar with Search & Filter Pills --}}
            <div class="p-6 border-b border-[#f3e3e6] flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div class="flex items-center gap-3">
                    <div>
                        {{-- Sesuai Latihan Modul: Periode (Jumlah) --}}
                        <h3 class="text-base font-semibold text-[#14140f]">
                            Periode ({{ $semua_periode->count() }})
                        </h3>
                    </div>
                </div>

                {{-- Interactive Search & Filter Controls --}}
                <div class="flex flex-wrap items-center gap-3">
                    {{-- Search Box --}}
                    <div class="relative w-full sm:w-auto">
                        <i data-lucide="search" class="size-3.5 text-zinc-400 absolute left-3.5 top-2.5 lu-anim lu-pop"></i>
                        <input type="text"
                               x-model="search"
                               placeholder="Cari periode atau singkatan..."
                               class="pl-9 pr-3 py-1.5 text-xs rounded-full border border-[#fed7dc] bg-[#fdfafb] focus:bg-white focus:outline-none focus:border-[#f43f5e] w-full sm:w-56 transition-colors" />
                    </div>

                    {{-- Status Filter Tabs --}}
                    <div class="inline-flex p-1 rounded-full bg-[#fdfafb] border border-[#fed7dc] text-xs">
                        <button type="button"
                                @click="statusFilter = 'all'"
                                class="px-3 py-1 rounded-full transition-all"
                                :class="statusFilter === 'all' ? 'bg-[#f43f5e] text-white font-medium' : 'text-[#6e6e64] hover:text-[#14140f]'">
                            Semua
                        </button>
                        <button type="button"
                                @click="statusFilter = 'active'"
                                class="px-3 py-1 rounded-full transition-all"
                                :class="statusFilter === 'active' ? 'bg-[#f43f5e] text-white font-medium' : 'text-[#6e6e64] hover:text-[#14140f]'">
                            Aktif
                        </button>
                        <button type="button"
                                @click="statusFilter = 'inactive'"
                                class="px-3 py-1 rounded-full transition-all"
                                :class="statusFilter === 'inactive' ? 'bg-[#f43f5e] text-white font-medium' : 'text-[#6e6e64] hover:text-[#14140f]'">
                            Nonaktif
                        </button>
                    </div>

                    <a href="{{ route('laporan.periode') }}" target="_blank" rel="noopener" class="btn-pink-outline">
                        <i data-lucide="printer" class="size-4 lu-anim lu-pop" aria-hidden="true"></i>
                        <span>Cetak PDF</span>
                    </a>

                    {{-- Tambah Data Button per Modul --}}
                    <a href="{{ route('periode.create') }}" class="btn-pink-primary">
                        <i data-lucide="plus" class="size-3.5 lu-anim lu-pop" aria-hidden="true"></i>
                        <span>Tambah Data</span>
                    </a>
                </div>
            </div>

            {{-- Table View --}}
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="bg-[#fcf6f7] border-b border-[#fed7dc] text-[#6e6e64]  text-xs">
                            <th scope="col" class="py-3.5 px-5 w-14 text-center font-medium">#</th>
                            <th scope="col" class="py-3.5 px-5 font-medium">Nama Periode</th>
                            <th scope="col" class="py-3.5 px-5 font-medium">Singkatan</th>
                            <th scope="col" class="py-3.5 px-5 font-medium">Status</th>
                            <th scope="col" class="py-3.5 px-5 w-32 text-end font-medium">Opsi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#fed7dc]/60">
                        @forelse ($semua_periode as $periode)
                            <tr class="hover:bg-rose-50/20 transition-colors"
                                x-show="matches('{{ $periode->periode }}', '{{ $periode->singkatan }}', '{{ $periode->status ? '1' : '0' }}')">
                                <td class="py-4 px-5 text-center font-mono text-[#6e6e64] text-xs">
                                    {{ $loop->iteration }}
                                </td>
                                <td class="py-4 px-5 font-medium text-[#14140f]">
                                    {{ $periode->periode }}
                                </td>
                                <td class="py-4 px-5">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full font-mono text-xs font-medium bg-[#fcf6f7] text-[#14140f] border border-[#fed7dc]">
                                        {{ $periode->singkatan }}
                                    </span>
                                </td>
                                <td class="py-4 px-5">
                                    @if ($periode->status)
                                        <span class="inline-flex items-center gap-1.5 px-3 py-0.5 rounded-full text-xs font-medium bg-emerald-50 text-emerald-800 border border-emerald-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            Aktif
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-3 py-0.5 rounded-full text-xs font-medium bg-zinc-100 text-zinc-600 border border-zinc-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-zinc-400"></span>
                                            Tidak aktif
                                        </span>
                                    @endif
                                </td>
                                <td class="py-4 px-5 text-end">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="{{ route('periode.edit', $periode) }}"
                                           class="p-2 text-[#6e6e64] hover:text-[#f43f5e] hover:bg-rose-50 rounded-xl border border-[#fed7dc] transition-colors"
                                           aria-label="Ubah {{ $periode->periode }}" title="Ubah Periode">
                                            <i data-lucide="pencil" class="size-4 lu-anim lu-wiggle" aria-hidden="true"></i>
                                        </a>
                                        <button type="button"
                                                onclick="document.getElementById('modal-hapus-{{ $periode->id }}').classList.remove('hidden')"
                                                class="p-2 text-[#6e6e64] hover:text-red-600 hover:bg-red-50 rounded-xl border border-[#fed7dc] transition-colors"
                                                aria-label="Hapus {{ $periode->periode }}" title="Hapus Periode">
                                            <i data-lucide="trash-2" class="size-4 lu-anim lu-shake" aria-hidden="true"></i>
                                        </button>
                                    </div>
                                    @include('periode.modal-hapus')
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-12 text-center text-[#6e6e64] text-xs">
                                    <div class="flex flex-col items-center justify-center gap-2">
                                        <span class="font-medium">Belum ada data periode.</span>
                                        <a href="{{ route('periode.create') }}" class="text-[#f43f5e] hover:underline text-xs">Tambah data pertama</a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
