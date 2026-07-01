<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Toko Brow</title>
    @vite('resources/css/app.css')
    <script>
        (function(){
            var s = localStorage.getItem('theme');
            var p = window.matchMedia('(prefers-color-scheme: dark)').matches;
            if (s === 'dark' || (s === null && p)) document.documentElement.classList.add('dark');
        })();
    </script>
</head>
<body class="bg-primary-50 dark:bg-primary-950 min-h-screen flex items-center justify-center px-4 py-12 select-none transition-colors duration-300">

    {{-- Tombol Kembali --}}
    <a href="{{ url('/') }}"
        class="fixed top-5 left-5 flex items-center gap-2 text-sm font-body font-medium text-primary-800 dark:text-primary-300 hover:text-primary-950 dark:hover:text-white bg-white dark:bg-primary-900 border border-neutral-200 dark:border-primary-700 rounded-full px-4 py-2 shadow-sm transition-all hover:-translate-x-0.5">
        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
        Beranda
    </a>

    <div class="w-full max-w-[520px] flex flex-col items-center text-center">

        <a href="{{ url('/') }}" class="mb-8 block transition-transform active:scale-95">
            <img src="/assets/svg/logo.svg" alt="Toko Brow Logo" class="h-24 mx-auto">
        </a>

        <h2 class="text-h2 text-primary-950 dark:text-primary-50 mb-0.5">Buat Akun Baru</h2>
        <p class="text-body text-neutral-600 dark:text-primary-300 mb-8">Silakan masukkan data diri dan informasi akun anda</p>

        <form method="POST" action="{{ route('register.post') }}" class="w-full space-y-5 text-left">
            @csrf

            <div class="flex flex-col">
                <label for="name" class="text-base font-heading font-bold text-primary-950 dark:text-primary-100 mb-2">Nama Lengkap</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required
                    placeholder="Masukkan nama lengkap disini..."
                    class="w-full px-4 py-3 bg-white dark:bg-primary-900 border rounded-lg text-body text-primary-950 dark:text-primary-100 placeholder-neutral-400 focus:outline-none focus:ring-1 transition-all
                        {{ $errors->has('name') ? 'border-red-400 focus:border-red-400 focus:ring-red-400' : 'border-neutral-300 dark:border-primary-700 focus:border-primary-800 focus:ring-primary-800' }}">
                @error('name') <p class="mt-1.5 text-sm text-red-500">{{ $message }}</p> @enderror
            </div>

            <div class="flex flex-col">
                <label for="email" class="text-base font-heading font-bold text-primary-950 dark:text-primary-100 mb-2">Alamat Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required
                    placeholder="Masukkan alamat email disini..."
                    class="w-full px-4 py-3 bg-white dark:bg-primary-900 border rounded-lg text-body text-primary-950 dark:text-primary-100 placeholder-neutral-400 focus:outline-none focus:ring-1 transition-all
                        {{ $errors->has('email') ? 'border-red-400 focus:border-red-400 focus:ring-red-400' : 'border-neutral-300 dark:border-primary-700 focus:border-primary-800 focus:ring-primary-800' }}">
                @error('email') <p class="mt-1.5 text-sm text-red-500">{{ $message }}</p> @enderror
            </div>

            {{-- Password + Toggle Mata --}}
            <div class="flex flex-col">
                <label for="password" class="text-base font-heading font-bold text-primary-950 dark:text-primary-100 mb-2">Password</label>
                <div class="relative">
                    <input type="password" id="password" name="password" required
                        placeholder="Minimal 8 karakter..."
                        class="w-full px-4 py-3 pr-11 bg-white dark:bg-primary-900 border rounded-lg text-body text-primary-950 dark:text-primary-100 placeholder-neutral-400 focus:outline-none focus:ring-1 transition-all
                            {{ $errors->has('password') ? 'border-red-400 focus:border-red-400 focus:ring-red-400' : 'border-neutral-300 dark:border-primary-700 focus:border-primary-800 focus:ring-primary-800' }}">
                    <button type="button" onclick="togglePassword('password', 'eye-pass')"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-neutral-400 hover:text-primary-800 dark:hover:text-primary-300 transition-colors cursor-pointer">
                        <svg id="eye-pass" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                        <svg id="eye-pass-slash" class="size-5 hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17.94 17.94A10.07 10.07 0 0112 20c-7 0-11-8-11-8a18.45 18.45 0 015.06-5.94M9.9 4.24A9.12 9.12 0 0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
                    </button>
                </div>
                @error('password') <p class="mt-1.5 text-sm text-red-500">{{ $message }}</p> @enderror
            </div>

            {{-- Konfirmasi Password + Toggle Mata --}}
            <div class="flex flex-col">
                <label for="password_confirmation" class="text-base font-heading font-bold text-primary-950 dark:text-primary-100 mb-2">Konfirmasi Password</label>
                <div class="relative">
                    <input type="password" id="password_confirmation" name="password_confirmation" required
                        placeholder="Ulangi password anda..."
                        class="w-full px-4 py-3 pr-11 bg-white dark:bg-primary-900 border border-neutral-300 dark:border-primary-700 rounded-lg text-body text-primary-950 dark:text-primary-100 placeholder-neutral-400 focus:outline-none focus:border-primary-800 focus:ring-1 focus:ring-primary-800 transition-all">
                    <button type="button" onclick="togglePassword('password_confirmation', 'eye-confirm')"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-neutral-400 hover:text-primary-800 dark:hover:text-primary-300 transition-colors cursor-pointer">
                        <svg id="eye-confirm" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                        <svg id="eye-confirm-slash" class="size-5 hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17.94 17.94A10.07 10.07 0 0112 20c-7 0-11-8-11-8a18.45 18.45 0 015.06-5.94M9.9 4.24A9.12 9.12 0 0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
                    </button>
                </div>
            </div>

            <button type="submit"
                class="w-full bg-primary-800 hover:bg-primary-900 text-white rounded-lg py-3.5 mt-2 font-medium transition-all duration-300 active:scale-[0.98] cursor-pointer shadow-sm text-btn">
                Daftar Sekarang
            </button>
        </form>

        <p class="font-body text-base text-neutral-600 dark:text-primary-300 mt-8">
            Sudah memiliki akun?
            <a href="{{ route('login') }}" class="font-semibold text-primary-800 dark:text-primary-400 hover:underline">Masuk di sini</a>
        </p>
    </div>

    <script>
        function togglePassword(fieldId, iconId) {
            const field = document.getElementById(fieldId);
            const icon  = document.getElementById(iconId);
            const iconSlash = document.getElementById(iconId + '-slash');
            if (field.type === 'password') {
                field.type = 'text';
                icon.classList.add('hidden');
                iconSlash?.classList.remove('hidden');
            } else {
                field.type = 'password';
                icon.classList.remove('hidden');
                iconSlash?.classList.add('hidden');
            }
        }
    </script>

    <button id="theme-toggle-auth" aria-label="Toggle dark mode"
        class="fixed bottom-6 right-6 size-12 bg-white dark:bg-primary-900 border border-neutral-300 dark:border-primary-700 rounded-full grid place-content-center z-50 shadow-lg transition-transform active:scale-95 cursor-pointer">
        <svg id="auth-icon-sun" class="hidden size-6 text-amber-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3v2m0 14v2m-9-9H3m18 0h-2m-3.5-5.5l1.4-1.4M7 16.5l-1.4 1.4m10.4-1.4l1.4 1.4m-10.4-10.4l-1.4-1.4M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
        <svg id="auth-icon-moon" class="size-6 text-amber-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"/></svg>
    </button>

    <script>
        (function(){
            var html = document.documentElement;
            var sun = document.getElementById('auth-icon-sun');
            var moon = document.getElementById('auth-icon-moon');
            function apply(dark) {
                html.classList.toggle('dark', dark);
                if (sun) sun.classList.toggle('hidden', !dark);
                if (moon) moon.classList.toggle('hidden', dark);
            }
            var stored = localStorage.getItem('theme');
            var prefers = window.matchMedia('(prefers-color-scheme: dark)').matches;
            apply(stored === 'dark' || (stored === null && prefers));
            document.getElementById('theme-toggle-auth')?.addEventListener('click', function(){
                var isDark = html.classList.contains('dark');
                localStorage.setItem('theme', isDark ? 'light' : 'dark');
                apply(!isDark);
            });
        })();
    </script>
</body>
</html>
