@extends('layouts.app')

@section('header_title', 'Ubah Pengguna')

@section('content')
    <div class="max-w-2xl">
        <div class="bg-white rounded-xl border border-[#f3e3e6] shadow-xs overflow-hidden">
            <div class="p-5 border-b border-[#f3e3e6] flex items-center justify-between">
                <h3 class="text-sm font-semibold text-zinc-900">Form ubah pengguna</h3>
                <a href="{{ route('user.index') }}" class="btn-pink-outline">
                    <i data-lucide="circle-arrow-left" class="size-4" aria-hidden="true"></i>
                    <span>Kembali</span>
                </a>
            </div>

            <div class="p-6">
                <form action="{{ route('user.update', $user) }}" method="POST" class="space-y-5">
                    @csrf
                    @method('PUT')

                    @include('user.form')

                    <div class="pt-4 border-t border-[#f3e3e6] flex items-center justify-end gap-2.5">
                        <a href="{{ route('user.index') }}" class="btn-ghost">Batal</a>
                        <button type="submit" class="btn-pink-primary">
                            <i data-lucide="save" class="size-4 lu-anim lu-pop" aria-hidden="true"></i>
                            <span>Simpan perubahan</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
