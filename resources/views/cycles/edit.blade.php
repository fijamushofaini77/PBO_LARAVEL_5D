@extends('layouts.app')

@section('header_title', 'Ubah Siklus')

@section('content')
    <div class="max-w-xl">
        <div class="bg-white rounded-xl border border-[#f3e3e6] shadow-xs overflow-hidden">
            <div class="p-5 border-b border-[#f3e3e6] flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-semibold text-zinc-900">Form Ubah Siklus</h3>
                </div>
                <a href="{{ route('cycles.index') }}" class="btn-pink-outline">
                    <i data-lucide="circle-arrow-left" class="size-3.5"></i>
                    <span>Kembali</span>
                </a>
            </div>

            <div class="p-6">
                <form action="{{ route('cycles.update', $cycle) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="start_date" class="block text-sm font-medium text-zinc-800 mb-1.5">
                            Tanggal Mulai Haid <span class="text-rose-500">*</span>
                        </label>
                        <input type="date"
                               id="start_date"
                               name="start_date"
                               value="{{ old('start_date', $cycle->start_date->format('Y-m-d')) }}"
                               class="w-full shadcn-input @error('start_date') border-red-500 @enderror" />
                        @error('start_date')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="end_date" class="block text-sm font-medium text-zinc-800 mb-1.5">
                            Tanggal Selesai Siklus (Opsional)
                        </label>
                        <input type="date"
                               id="end_date"
                               name="end_date"
                               value="{{ old('end_date', $cycle->end_date ? $cycle->end_date->format('Y-m-d') : '') }}"
                               class="w-full shadcn-input @error('end_date') border-red-500 @enderror" />
                        @error('end_date')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-xs text-zinc-500">Kosongkan jika siklus ini masih berjalan aktif.</p>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="cycle_length" class="block text-sm font-medium text-zinc-800 mb-1.5">
                                Panjang Siklus (Hari)
                            </label>
                            <input type="number"
                                   id="cycle_length"
                                   name="cycle_length"
                                   value="{{ old('cycle_length', $cycle->cycle_length) }}"
                                   min="15" max="60"
                                   class="w-full shadcn-input" />
                        </div>
                        <div>
                            <label for="period_length" class="block text-sm font-medium text-zinc-800 mb-1.5">
                                Durasi Haid (Hari)
                            </label>
                            <input type="number"
                                   id="period_length"
                                   name="period_length"
                                   value="{{ old('period_length', $cycle->period_length) }}"
                                   min="1" max="15"
                                   class="w-full shadcn-input" />
                        </div>
                    </div>

                    <div class="pt-4 border-t border-zinc-100 flex items-center justify-end gap-2.5">
                        <a href="{{ route('cycles.index') }}" class="btn-ghost">Batal</a>
                        <button type="submit" class="btn-pink-primary">
                            <i data-lucide="save" class="size-3.5 lu-anim lu-pop"></i>
                            <span>Simpan Perubahan</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

