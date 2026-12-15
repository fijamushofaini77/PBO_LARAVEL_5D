<!DOCTYPE html>
<html lang="id" class="h-full bg-[#fbf4f5]">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="{{ asset('logo.svg') }}" type="image/svg+xml">
    <title>Masuk - {{ config('app.name', 'Red Menstruasi') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { font-family: 'Inter', ui-sans-serif, system-ui, sans-serif; color: #14140f; }
    </style>
</head>
<body class="h-full antialiased">
    <main class="flex min-h-full items-center justify-center px-4 py-10">
        <div class="w-full max-w-sm">
            <div class="mb-6 flex items-center justify-center gap-2">
                <img src="{{ asset('logo.svg') }}" alt="" class="size-9 rounded-lg">
                <span class="text-xl font-semibold">Red Menstruasi</span>
            </div>

            <div class="rounded-xl border border-[#f3e3e6] bg-white p-6 shadow-xs">
                <form action="{{ route('login') }}" method="POST" class="space-y-4" novalidate>
                    @csrf

                    <div>
                        <label for="email" class="mb-1.5 block text-sm font-medium text-zinc-800">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                               autocomplete="email" autofocus
                               class="shadcn-input @error('email') border-red-500 @enderror" />
                        @error('email')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="mb-1.5 block text-sm font-medium text-zinc-800">Password</label>
                        <input type="password" id="password" name="password"
                               autocomplete="current-password"
                               class="shadcn-input @error('password') border-red-500 @enderror" />
                        @error('password')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <label class="flex items-center gap-2 text-sm text-zinc-700">
                        <input type="checkbox" name="remember" value="1" class="size-4 rounded border-zinc-300 accent-[#f43f5e]">
                        Ingat saya
                    </label>

                    <button type="submit" class="btn-pink-primary w-full">Masuk</button>
                </form>
            </div>
        </div>
    </main>

    <script src="https://unpkg.com/lucide@1.91.0/dist/umd/lucide.min.js"></script>
    <script>document.addEventListener('DOMContentLoaded', () => lucide.createIcons());</script>
</body>
</html>
