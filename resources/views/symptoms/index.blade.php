@extends('layouts.app')

@section('header_title', 'Master Gejala')

@section('content')
    <div class="space-y-4">
        <div class="bg-white rounded-xl border border-[#f3e3e6] shadow-xs overflow-hidden">
            <div class="p-5 border-b border-[#f3e3e6] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div class="flex items-center gap-2.5">
                    <div>
                        <h3 class="text-sm font-semibold text-zinc-900">Daftar Gejala ({{ $symptoms->count() }})</h3>
                    </div>
                </div>

                <a href="{{ route('laporan.gejala') }}" target="_blank" rel="noopener" class="btn-pink-outline">
                    <i data-lucide="printer" class="size-4 lu-anim lu-pop" aria-hidden="true"></i>
                    <span>Cetak PDF</span>
                </a>
                <a href="{{ route('symptoms.create') }}" class="btn-pink-primary">
                    <i data-lucide="circle-plus" class="size-3.5 lu-anim lu-pop"></i>
                    <span>Tambah Gejala</span>
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="bg-rose-50/40 border-b border-[#fed7dc]/60 text-zinc-600  text-xs">
                            <th class="py-3 px-4 font-semibold text-center w-12">#</th>
                            <th class="py-3 px-4 font-semibold">Nama Gejala</th>
                            <th class="py-3 px-4 font-semibold">Slug Unik</th>
                            <th class="py-3 px-4 font-semibold">Kategori</th>
                            <th class="py-3 px-4 font-semibold">Total Dicatat</th>
                            <th class="py-3 px-4 text-end font-semibold">Opsi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#f0e6e8]">
                        @forelse ($symptoms as $symptom)
                            <tr class="hover:bg-rose-50/20 transition-colors">
                                <td class="py-3.5 px-4 text-center font-mono text-zinc-500 text-xs">
                                    {{ $loop->iteration }}
                                </td>
                                <td class="py-3.5 px-4 font-medium text-zinc-900">{{ $symptom->name }}</td>
                                <td class="py-3.5 px-4 font-mono text-zinc-500 text-xs">
                                    {{ $symptom->slug }}
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                                        {{ ucfirst($symptom->category) }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="font-mono font-medium text-zinc-800">{{ $symptom->symptom_logs_count }} kali</span>
                                </td>
                                <td class="py-3.5 px-4 text-end">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="{{ route('symptoms.edit', $symptom) }}" class="p-1.5 text-zinc-500 hover:text-rose-600 hover:bg-rose-50 rounded-lg border border-zinc-200 transition-colors" aria-label="Ubah">
                                            <i data-lucide="pencil" class="size-4 lu-anim lu-wiggle"></i>
                                        </a>
                                        <form action="{{ route('symptoms.destroy', $symptom) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus gejala ini?')" class="inline">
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
                                <td colspan="6" class="py-8 text-center text-zinc-500">Belum ada gejala terdaftar.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

