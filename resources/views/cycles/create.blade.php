@extends('layouts.app')

@section('header_title', 'Catat Siklus Baru')

@section('content')
    <div class="max-w-xl">
        <div class="bg-white rounded-xl border border-[#f3e3e6] shadow-xs overflow-hidden">
            <div class="p-5 border-b border-[#f3e3e6] flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-semibold text-zinc-900">Form Catat Siklus Baru</h3>
                    <p class="text-xs text-zinc-500">Siklus sebelumnya akan ditutup dan dihitung panjang harinya.</p>
                </div>
                <a href="{{ route('cycles.index') }}" class="btn-pink-outline">
                    <i data-lucide="circle-arrow-left" class="size-3.5"></i>
                    <span>Kembali</span>
                </a>
            </div>

            <div class="p-6">
                <form action="{{ route('cycles.store') }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label for="start_date" class="block text-sm font-medium text-zinc-800 mb-1.5">
                            Tanggal Hari Pertama Haid <span class="text-rose-500">*</span>
                        </label>
                        <input type="date"
                               id="start_date"
                               name="start_date"
                               value="{{ old('start_date', now()->format('Y-m-d')) }}"
                               class="w-full shadcn-input @error('start_date') border-red-500 @enderror" />
                        @error('start_date')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="period_length" class="block text-sm font-medium text-zinc-800 mb-1.5">
                            Perkiraan Durasi Pendarahan (Hari)
                        </label>
                        <input type="number"
                               id="period_length"
                               name="period_length"
                               value="{{ old('period_length', 5) }}"
                               min="1" max="15"
                               class="w-full shadcn-input" />
                        <p class="mt-1 text-xs text-zinc-500">Standar durasi haid rata-rata 5 hari.</p>
                    </div>

                    <div class="pt-4 border-t border-zinc-100 flex items-center justify-end gap-2.5">
                        <a href="{{ route('cycles.index') }}" class="btn-ghost">Batal</a>
                        <button type="submit" class="btn-pink-primary">
                            <i data-lucide="circle-check" class="size-3.5"></i>
                            <span>Simpan Siklus</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

