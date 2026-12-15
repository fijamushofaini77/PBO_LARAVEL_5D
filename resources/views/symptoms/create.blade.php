@extends('layouts.app')

@section('header_title', 'Tambah Gejala')

@section('content')
    <div class="max-w-xl">
        <div class="bg-white rounded-xl border border-[#f3e3e6] shadow-xs overflow-hidden">
            <div class="p-5 border-b border-[#f3e3e6] flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-semibold text-zinc-900">Form Tambah Gejala</h3>
                </div>
                <a href="{{ route('symptoms.index') }}" class="btn-pink-outline">
                    <i data-lucide="circle-arrow-left" class="size-3.5"></i>
                    <span>Kembali</span>
                </a>
            </div>

            <div class="p-6">
                <form action="{{ route('symptoms.store') }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label for="name" class="block text-sm font-medium text-zinc-800 mb-1.5">
                            Nama Gejala <span class="text-rose-500">*</span>
                        </label>
                        <input type="text"
                               id="name"
                               name="name"
                               value="{{ old('name') }}"
                               placeholder="contoh: Kram Perut Bawah"
                               class="w-full shadcn-input @error('name') border-red-500 @enderror" />
                        @error('name')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="category" class="block text-sm font-medium text-zinc-800 mb-1.5">
                            Kategori Gejala <span class="text-rose-500">*</span>
                        </label>
                        <select id="category" name="category" class="w-full shadcn-input @error('category') border-red-500 @enderror">
                            <option value="">-- Pilih Kategori --</option>
                            <option value="physical" @selected(old('category') === 'physical')>Fisik & Nyeri (Physical)</option>
                            <option value="digestive" @selected(old('category') === 'digestive')>Pencernaan (Digestive)</option>
                            <option value="skin" @selected(old('category') === 'skin')>Kulit & Rambut (Skin)</option>
                            <option value="emotional" @selected(old('category') === 'emotional')>Emosi & Mood (Emotional)</option>
                            <option value="energy" @selected(old('category') === 'energy')>Energi & Tidur (Energy)</option>
                        </select>
                        @error('category')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="pt-4 border-t border-zinc-100 flex items-center justify-end gap-2.5">
                        <a href="{{ route('symptoms.index') }}" class="btn-ghost">Batal</a>
                        <button type="submit" class="btn-pink-primary">
                            <i data-lucide="save" class="size-3.5 lu-anim lu-pop"></i>
                            <span>Simpan Gejala</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

