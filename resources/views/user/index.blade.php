@extends('layouts.app')

@section('header_title', 'Pengguna')

@section('content')
    <div class="bg-white rounded-xl border border-[#f3e3e6] shadow-xs overflow-hidden">
        <div class="p-5 border-b border-[#f3e3e6] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <h3 class="text-sm font-semibold text-zinc-900">Pengguna ({{ $semua_user->count() }})</h3>
            <a href="{{ route('user.create') }}" class="btn-pink-primary">
                <i data-lucide="plus" class="size-4 lu-anim lu-pop" aria-hidden="true"></i>
                <span>Tambah pengguna</span>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="bg-rose-50/40 border-b border-[#f3e3e6] text-zinc-600 text-xs">
                        <th class="py-3 px-4 font-medium text-center w-12">#</th>
                        <th class="py-3 px-4 font-medium">Nama</th>
                        <th class="py-3 px-4 font-medium">Email</th>
                        <th class="py-3 px-4 font-medium">Level</th>
                        <th class="py-3 px-4 font-medium text-end">Opsi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#f3e3e6]">
                    @forelse ($semua_user as $user)
                        <tr class="hover:bg-rose-50/20 transition-colors">
                            <td class="py-3.5 px-4 text-center text-zinc-500">{{ $loop->iteration }}</td>
                            <td class="py-3.5 px-4 font-medium text-zinc-900">{{ $user->name }}</td>
                            <td class="py-3.5 px-4 text-zinc-600">{{ $user->email }}</td>
                            <td class="py-3.5 px-4">
                                @if ($user->isAdmin())
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-rose-100 text-rose-800 border border-rose-200">Admin</span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-zinc-100 text-zinc-600 border border-zinc-200">Pengguna</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-end">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('user.edit', $user) }}"
                                       class="p-1.5 text-zinc-500 hover:text-rose-600 hover:bg-rose-50 rounded-lg border border-zinc-200 transition-colors"
                                       aria-label="Ubah {{ $user->name }}" title="Ubah">
                                        <i data-lucide="pencil" class="size-4 lu-anim lu-wiggle" aria-hidden="true"></i>
                                    </a>
                                    @unless ($user->is(auth()->user()))
                                        <button type="button"
                                                onclick="document.getElementById('modal-hapus-user-{{ $user->id }}').classList.remove('hidden')"
                                                class="p-1.5 text-zinc-500 hover:text-red-600 hover:bg-red-50 rounded-lg border border-zinc-200 transition-colors"
                                                aria-label="Hapus {{ $user->name }}" title="Hapus">
                                            <i data-lucide="trash-2" class="size-4 lu-anim lu-shake" aria-hidden="true"></i>
                                        </button>
                                    @endunless
                                </div>
                                @unless ($user->is(auth()->user()))
                                    @include('user.modal-hapus')
                                @endunless
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-zinc-500">Belum ada pengguna.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
