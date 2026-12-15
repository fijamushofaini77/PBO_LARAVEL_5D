@extends('layouts.app')

@section('header_title', 'Tambah Periode')

@section('content')
    <div class="max-w-2xl">
        <div class="bg-white rounded-xl border border-[#f3e3e6] shadow-xs overflow-hidden">
            {{-- Header --}}
            <div class="p-5 border-b border-[#f3e3e6] flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-semibold text-zinc-900">Form Tambah Periode</h3>
                </div>
                <a href="{{ route('periode.index') }}" class="btn-pink-outline">
                    <i data-lucide="circle-arrow-left" class="size-3.5" aria-hidden="true"></i>
                    <span>Kembali</span>
                </a>
            </div>

            {{-- Form Body --}}
            <div class="p-6">
                <form action="{{ route('periode.store') }}" method="POST" class="space-y-5">
                    @csrf

                    {{-- Nama Periode --}}
                    <div>
                        <label for="periode" class="block text-sm font-medium text-zinc-800 mb-1.5">
                            Nama Periode <span class="text-rose-500">*</span>
                        </label>
                        <input type="text"
                               id="periode"
                               name="periode"
                               value="{{ old('periode') }}"
                               placeholder="contoh: GANJIL 2027/2028"
                               class="w-full shadcn-input @error('periode') border-red-500 focus:border-red-500 focus:ring-red-200 @enderror" />
                        @error('periode')
                            <p class="mt-1.5 text-xs text-red-600 flex items-center gap-1">
                                <i data-lucide="circle-alert" class="size-4"></i>
                                <span>{{ $message }}</span>
                            </p>
                        @enderror
                        <p class="mt-1 text-xs text-zinc-500">Gunakan format semester dan tahun akademik yang jelas.</p>
                    </div>

                    {{-- Singkatan --}}
                    <div>
                        <label for="singkatan" class="block text-sm font-medium text-zinc-800 mb-1.5">
                            Singkatan <span class="text-rose-500">*</span>
                        </label>
                        <input type="text"
                               id="singkatan"
                               name="singkatan"
                               value="{{ old('singkatan') }}"
                               placeholder="contoh: 271"
                               class="w-full shadcn-input @error('singkatan') border-red-500 focus:border-red-500 focus:ring-red-200 @enderror" />
                        @error('singkatan')
                            <p class="mt-1.5 text-xs text-red-600 flex items-center gap-1">
                                <i data-lucide="circle-alert" class="size-4"></i>
                                <span>{{ $message }}</span>
                            </p>
                        @enderror
                        <p class="mt-1 text-xs text-zinc-500">Kode unik singkatan periode (maks 10 karakter, harus unik)</p>
                    </div>

                    {{-- Status Switch --}}
                    <div class="pt-2">
                        <label class="flex items-center gap-3 cursor-pointer select-none">
                            <input type="checkbox"
                                   id="status"
                                   name="status"
                                   value="1"
                                   class="w-4 h-4 rounded text-rose-600 focus:ring-rose-500 border-zinc-300"
                                   @checked(old('status', true)) />
                            <div class="flex flex-col">
                                <span class="text-xs font-semibold text-zinc-800">Status Periode Aktif</span>
                                <span class="text-xs text-zinc-500">Centang untuk menjadikan periode ini sebagai periode berjalan.</span>
                            </div>
                        </label>
                    </div>

                    {{-- Buttons --}}
                    <div class="pt-4 border-t border-zinc-100 flex items-center justify-end gap-2.5">
                        <a href="{{ route('periode.index') }}" class="btn-ghost">
                            <i data-lucide="circle-x" class="size-3.5" aria-hidden="true"></i>
                            <span>Batal</span>
                        </a>
                        <button type="submit" class="btn-pink-primary">
                            <i data-lucide="save" class="size-3.5 lu-anim lu-pop" aria-hidden="true"></i>
                            <span>Simpan</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

