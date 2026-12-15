@php
    $levels = ['pengguna' => 'Pengguna', 'admin' => 'Admin'];
@endphp

<div>
    <label for="name" class="mb-1.5 block text-sm font-medium text-zinc-800">Nama <span class="text-rose-500">*</span></label>
    <input type="text" id="name" name="name" value="{{ old('name', $user->name ?? '') }}"
           class="shadcn-input @error('name') border-red-500 @enderror" />
    @error('name') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
</div>

<div>
    <label for="email" class="mb-1.5 block text-sm font-medium text-zinc-800">Email <span class="text-rose-500">*</span></label>
    <input type="email" id="email" name="email" value="{{ old('email', $user->email ?? '') }}"
           class="shadcn-input @error('email') border-red-500 @enderror" />
    @error('email') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
</div>

<div>
    <label for="level" class="mb-1.5 block text-sm font-medium text-zinc-800">Level <span class="text-rose-500">*</span></label>
    <select id="level" name="level" class="shadcn-input @error('level') border-red-500 @enderror">
        @foreach ($levels as $nilai => $label)
            <option value="{{ $nilai }}" @selected(old('level', $user->level ?? 'pengguna') === $nilai)>{{ $label }}</option>
        @endforeach
    </select>
    @error('level') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
</div>

<div>
    <label for="password" class="mb-1.5 block text-sm font-medium text-zinc-800">
        Password @empty($user) <span class="text-rose-500">*</span> @endempty
    </label>
    <input type="password" id="password" name="password" autocomplete="new-password"
           class="shadcn-input @error('password') border-red-500 @enderror" />
    @isset($user)
        <p class="mt-1 text-xs text-zinc-500">Kosongkan jika tidak ingin mengganti password.</p>
    @endisset
    @error('password') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
</div>

<div>
    <label for="password_confirmation" class="mb-1.5 block text-sm font-medium text-zinc-800">Ulangi password</label>
    <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password" class="shadcn-input" />
</div>
