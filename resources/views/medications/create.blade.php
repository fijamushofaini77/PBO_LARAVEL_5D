@extends('layouts.app')

@section('header_title', 'Tambah Obat')

@section('content')
    <div class="max-w-xl">
        <div class="bg-white rounded-xl border border-[#f3e3e6] shadow-xs overflow-hidden">
            <div class="p-5 border-b border-[#f3e3e6] flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-semibold text-zinc-900">Form Tambah Obat</h3>
                </div>
                <a href="{{ route('medications.index') }}" class="btn-pink-outline">
                    <i data-lucide="circle-arrow-left" class="size-3.5"></i>
                    <span>Kembali</span>
                </a>
            </div>

            <div class="p-6">
                <form action="{{ route('medications.store') }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label for="name" class="block text-sm font-medium text-zinc-800 mb-1.5">
                            Nama Obat / Suplemen <span class="text-rose-500">*</span>
                        </label>
                        <input type="text"
                               id="name"
                               name="name"
                               value="{{ old('name') }}"
                               placeholder="contoh: Sangobion (Zat Besi)"
                               class="w-full shadcn-input @error('name') border-red-500 @enderror" />
                        @error('name')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="type" class="block text-sm font-medium text-zinc-800 mb-1.5">
                            Jenis / Tipe Obat <span class="text-rose-500">*</span>
                        </label>
                        <select id="type" name="type" class="w-full shadcn-input @error('type') border-red-500 @enderror">
                            <option value="">-- Pilih Jenis Obat --</option>
                            <option value="supplement" @selected(old('type') === 'supplement')>Vitamin / Suplemen (Zat Besi, Asam Folat)</option>
                            <option value="painkiller" @selected(old('type') === 'painkiller')>Pereda Nyeri (Ibuprofen, Paracetamol)</option>
                            <option value="pill" @selected(old('type') === 'pill')>Pil KB / Hormonal</option>
                        </select>
                        @error('type')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="dosage" class="block text-sm font-medium text-zinc-800 mb-1.5">
                            Aturan Pakai / Dosis <span class="text-rose-500">*</span>
                        </label>
                        <input type="text"
                               id="dosage"
                               name="dosage"
                               value="{{ old('dosage') }}"
                               placeholder="contoh: 1 tablet sesudah makan"
                               class="w-full shadcn-input @error('dosage') border-red-500 @enderror" />
                        @error('dosage')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <fieldset class="pt-2">
                        <legend class="mb-1.5 block text-sm font-medium text-zinc-800">Status konsumsi</legend>
                        @php($statusAktif = (string) old('is_active', '1'))
                        <div class="flex items-center gap-6">
                            <label class="flex items-center gap-2 text-sm text-zinc-700 cursor-pointer">
                                <input type="radio" name="is_active" value="1" class="size-4 accent-[#f43f5e]" @checked($statusAktif === '1') />
                                Sedang dikonsumsi
                            </label>
                            <label class="flex items-center gap-2 text-sm text-zinc-700 cursor-pointer">
                                <input type="radio" name="is_active" value="0" class="size-4 accent-[#f43f5e]" @checked($statusAktif === '0') />
                                Dihentikan
                            </label>
                        </div>
                        @error('is_active')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </fieldset>

                    <div class="pt-4 border-t border-zinc-100 flex items-center justify-end gap-2.5">
                        <a href="{{ route('medications.index') }}" class="btn-ghost">Batal</a>
                        <button type="submit" class="btn-pink-primary">
                            <i data-lucide="save" class="size-3.5 lu-anim lu-pop"></i>
                            <span>Simpan Obat</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

