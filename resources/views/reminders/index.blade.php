@extends('layouts.app')

@section('header_title', 'Pengingat')

@section('content')
    <div class="space-y-4">
        <div class="bg-white rounded-xl border border-[#f3e3e6] shadow-xs overflow-hidden">
            <div class="p-5 border-b border-[#f3e3e6] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div class="flex items-center gap-2.5">
                    <div>
                        <h3 class="text-sm font-semibold text-zinc-900">Daftar Pengingat ({{ $reminders->count() }})</h3>
                    </div>
                </div>

                <a href="{{ route('reminders.create') }}" class="btn-pink-primary">
                    <i data-lucide="circle-plus" class="size-3.5 lu-anim lu-pop"></i>
                    <span>Tambah Pengingat</span>
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="bg-rose-50/40 border-b border-[#fed7dc]/60 text-zinc-600  text-xs">
                            <th class="py-3 px-4 font-semibold text-center w-12">#</th>
                            <th class="py-3 px-4 font-semibold">Tipe Pengingat</th>
                            <th class="py-3 px-4 font-semibold">Terkait Obat</th>
                            <th class="py-3 px-4 font-semibold">Waktu Alarm</th>
                            <th class="py-3 px-4 font-semibold">Hari Sebelumnya</th>
                            <th class="py-3 px-4 font-semibold">Status</th>
                            <th class="py-3 px-4 text-end font-semibold">Opsi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#f0e6e8]">
                        @forelse ($reminders as $reminder)
                            <tr class="hover:bg-rose-50/20 transition-colors">
                                <td class="py-3.5 px-4 text-center font-mono text-zinc-500 text-xs">
                                    {{ $loop->iteration }}
                                </td>
                                <td class="py-3.5 px-4 font-semibold text-zinc-900">
                                    {{ $reminder->type->label() }}
                                </td>
                                <td class="py-3.5 px-4 text-zinc-600">
                                    {{ $reminder->medication ? $reminder->medication->name : '-' }}
                                </td>
                                <td class="py-3.5 px-4 font-mono font-semibold text-zinc-800">
                                    {{ \Carbon\Carbon::parse($reminder->remind_at)->format('H:i') }}
                                </td>
                                <td class="py-3.5 px-4 text-zinc-600">
                                    {{ $reminder->days_before ? $reminder->days_before . ' hari sebelumnya' : 'Tepat pada hari H' }}
                                </td>
                                <td class="py-3.5 px-4">
                                    @if ($reminder->is_enabled)
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            Aktif
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-zinc-100 text-zinc-600 border border-zinc-200">
                                            Nonaktif
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 text-end">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="{{ route('reminders.edit', $reminder) }}" class="p-1.5 text-zinc-500 hover:text-rose-600 hover:bg-rose-50 rounded-lg border border-zinc-200 transition-colors" aria-label="Ubah">
                                            <i data-lucide="pencil" class="size-4 lu-anim lu-wiggle"></i>
                                        </a>
                                        <form action="{{ route('reminders.destroy', $reminder) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus pengingat ini?')" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 text-zinc-500 hover:text-red-600 hover:bg-red-50 rounded-lg border border-zinc-200 transition-colors" aria-label="Hapus">
                                                <i data-lucide="trash-2" class="size-4 lu-anim lu-shake"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-8 text-center text-zinc-500">Belum ada pengingat terjadwal.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

