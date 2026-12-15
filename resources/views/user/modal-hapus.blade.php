<div id="modal-hapus-user-{{ $user->id }}" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-zinc-900/60 hidden text-left" role="dialog" aria-modal="true" aria-labelledby="modal-hapus-user-label-{{ $user->id }}">
    <div class="w-full max-w-md bg-white rounded-xl shadow-lg border border-rose-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-zinc-100 flex items-center justify-between">
            <h5 class="text-sm font-semibold text-zinc-900" id="modal-hapus-user-label-{{ $user->id }}">Hapus pengguna</h5>
            <button type="button" onclick="document.getElementById('modal-hapus-user-{{ $user->id }}').classList.add('hidden')" class="text-zinc-400 hover:text-zinc-700 p-1 rounded-md" aria-label="Tutup">
                <i data-lucide="x" class="size-4"></i>
            </button>
        </div>

        <div class="p-6 text-sm text-zinc-600">
            Hapus pengguna <strong class="text-zinc-900 font-semibold">{{ $user->name }}</strong>? Data yang sudah dihapus tidak dapat dikembalikan.
        </div>

        <div class="px-6 py-3.5 bg-zinc-50 border-t border-zinc-100 flex items-center justify-end gap-2">
            <button type="button" onclick="document.getElementById('modal-hapus-user-{{ $user->id }}').classList.add('hidden')" class="btn-pink-outline">Batal</button>
            <form action="{{ route('user.destroy', $user) }}" method="POST" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="inline-flex h-9 items-center gap-2 rounded-md bg-rose-600 px-4 text-sm font-medium text-white transition-colors hover:bg-rose-700">
                    <i data-lucide="trash-2" class="size-4" aria-hidden="true"></i> Hapus
                </button>
            </form>
        </div>
    </div>
</div>
