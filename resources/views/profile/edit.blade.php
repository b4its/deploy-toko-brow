<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/svg/logo.svg') }}">
    <title>Edit Profil - Toko Brow</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script>
        (function(){
            var s = localStorage.getItem('theme');
            var p = window.matchMedia('(prefers-color-scheme: dark)').matches;
            if (s === 'dark' || (s === null && p)) document.documentElement.classList.add('dark');
        })();
    </script>
    <style>
        .dark img[src*="/assets/svg/menu-icon"] { filter: brightness(0) invert(1); }
        .dark img[src*="/assets/svg/check-icon"] { filter: brightness(0) invert(1); }
        img[src*="/assets/svg/clock-icon"] { filter: brightness(10) saturate(0); }
    </style>
</head>
<body class="bg-primary-100 dark:bg-primary-950 transition-colors duration-300 min-h-screen">

    <x-navbar />

    <main class="px-8 py-12 max-sm:px-4">
        <div class="w-full max-w-3xl mx-auto">

            {{-- Page Header --}}
            <div class="mb-8">
                <a href="{{ url('/') }}" class="inline-flex items-center gap-1.5 text-sm font-body text-primary-700 dark:text-primary-300 hover:text-primary-950 dark:hover:text-white mb-4 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                    </svg>
                    Kembali ke Beranda
                </a>
                <h1 class="text-h2 text-primary-950 dark:text-primary-50">Edit Profil</h1>
                <p class="text-body text-neutral-600 dark:text-primary-300 mt-1">Kelola informasi akun dan data diri anda</p>
            </div>

            {{-- Flash Success --}}
            @if(session('success'))
                <div class="mb-6 px-4 py-3 bg-green-50 dark:bg-green-900/30 border border-green-300 dark:border-green-700 rounded-xl text-sm text-green-700 dark:text-green-300">
                    {{ session('success') }}
                </div>
            @endif

            {{-- ── Form Profil ── --}}
            <div class="bg-white dark:bg-primary-900 rounded-3xl border border-neutral-200 dark:border-primary-700 p-8 max-sm:p-5 mb-6">
                <h2 class="text-h4 text-primary-950 dark:text-primary-50 mb-6">Informasi Akun & Profil</h2>

                <form method="POST" action="{{ route('profile.update') }}" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-2 gap-5 max-sm:grid-cols-1">

                        {{-- Nama Lengkap --}}
                        <div class="flex flex-col">
                            <label for="name" class="text-sm font-heading font-bold text-primary-950 dark:text-primary-100 mb-2">Nama Lengkap</label>
                            <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required
                                class="w-full px-4 py-3 bg-primary-50 dark:bg-primary-800 border rounded-xl text-body text-primary-950 dark:text-primary-100 placeholder-neutral-400 focus:outline-none focus:ring-1 transition-all
                                    {{ $errors->has('name') ? 'border-red-400 focus:border-red-400 focus:ring-red-400' : 'border-neutral-300 dark:border-primary-600 focus:border-primary-800 focus:ring-primary-800' }}">
                            @error('name') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                        </div>

                        {{-- Email --}}
                        <div class="flex flex-col">
                            <label for="email" class="text-sm font-heading font-bold text-primary-950 dark:text-primary-100 mb-2">Alamat Email</label>
                            <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required
                                class="w-full px-4 py-3 bg-primary-50 dark:bg-primary-800 border rounded-xl text-body text-primary-950 dark:text-primary-100 placeholder-neutral-400 focus:outline-none focus:ring-1 transition-all
                                    {{ $errors->has('email') ? 'border-red-400 focus:border-red-400 focus:ring-red-400' : 'border-neutral-300 dark:border-primary-600 focus:border-primary-800 focus:ring-primary-800' }}">
                            @error('email') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                        </div>

                        {{-- Telepon --}}
                        <div class="flex flex-col">
                            <label for="phone" class="text-sm font-heading font-bold text-primary-950 dark:text-primary-100 mb-2">Nomor Telepon <span class="font-normal text-neutral-400">(opsional)</span></label>
                            <input type="tel" id="phone" name="phone" value="{{ old('phone', $user->profile?->phone) }}"
                                placeholder="Contoh: 08123456789"
                                class="w-full px-4 py-3 bg-primary-50 dark:bg-primary-800 border border-neutral-300 dark:border-primary-600 rounded-xl text-body text-primary-950 dark:text-primary-100 placeholder-neutral-400 focus:outline-none focus:border-primary-800 focus:ring-1 focus:ring-primary-800 transition-all">
                            @error('phone') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                        </div>

                        {{-- Tanggal Lahir --}}
                        <div class="flex flex-col">
                            <label for="birth_date" class="text-sm font-heading font-bold text-primary-950 dark:text-primary-100 mb-2">Tanggal Lahir <span class="font-normal text-neutral-400">(opsional)</span></label>
                            <input type="date" id="birth_date" name="birth_date"
                                value="{{ old('birth_date', $user->profile?->birth_date?->format('Y-m-d')) }}"
                                class="w-full px-4 py-3 bg-primary-50 dark:bg-primary-800 border border-neutral-300 dark:border-primary-600 rounded-xl text-body text-primary-950 dark:text-primary-100 focus:outline-none focus:border-primary-800 focus:ring-1 focus:ring-primary-800 transition-all">
                            @error('birth_date') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                        </div>

                        {{-- Alamat --}}
                        <div class="flex flex-col col-span-2 max-sm:col-span-1">
                            <label for="address" class="text-sm font-heading font-bold text-primary-950 dark:text-primary-100 mb-2">Alamat <span class="font-normal text-neutral-400">(opsional)</span></label>
                            <input type="text" id="address" name="address" value="{{ old('address', $user->profile?->address) }}"
                                placeholder="Masukkan alamat lengkap..."
                                class="w-full px-4 py-3 bg-primary-50 dark:bg-primary-800 border border-neutral-300 dark:border-primary-600 rounded-xl text-body text-primary-950 dark:text-primary-100 placeholder-neutral-400 focus:outline-none focus:border-primary-800 focus:ring-1 focus:ring-primary-800 transition-all">
                            @error('address') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                        </div>

                        {{-- Bio --}}
                        <div class="flex flex-col col-span-2 max-sm:col-span-1">
                            <label for="bio" class="text-sm font-heading font-bold text-primary-950 dark:text-primary-100 mb-2">Bio <span class="font-normal text-neutral-400">(opsional)</span></label>
                            <textarea id="bio" name="bio" rows="3" maxlength="500"
                                placeholder="Ceritakan sedikit tentang diri anda..."
                                class="w-full px-4 py-3 bg-primary-50 dark:bg-primary-800 border border-neutral-300 dark:border-primary-600 rounded-xl text-body text-primary-950 dark:text-primary-100 placeholder-neutral-400 focus:outline-none focus:border-primary-800 focus:ring-1 focus:ring-primary-800 transition-all resize-none">{{ old('bio', $user->profile?->bio) }}</textarea>
                            @error('bio') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="flex justify-end pt-2">
                        <button type="submit"
                            class="bg-primary-800 hover:bg-primary-900 text-white rounded-xl px-6 py-3 text-btn font-semibold transition-all duration-300 active:scale-[0.98] cursor-pointer shadow-sm">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>

            {{-- ── Form Ubah Password ── --}}
            <div class="bg-white dark:bg-primary-900 rounded-3xl border border-neutral-200 dark:border-primary-700 p-8 max-sm:p-5">
                <h2 class="text-h4 text-primary-950 dark:text-primary-50 mb-1">Ubah Password</h2>
                <p class="text-body text-neutral-500 dark:text-primary-400 mb-6 text-sm">Kosongkan jika tidak ingin mengubah password.</p>

                @if(session('success_password'))
                    <div class="mb-5 px-4 py-3 bg-green-50 dark:bg-green-900/30 border border-green-300 dark:border-green-700 rounded-xl text-sm text-green-700 dark:text-green-300">
                        {{ session('success_password') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('profile.password') }}" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <div class="flex flex-col">
                        <label for="current_password" class="text-sm font-heading font-bold text-primary-950 dark:text-primary-100 mb-2">Password Saat Ini</label>
                        <div class="relative">
                            <input type="password" id="current_password" name="current_password"
                                placeholder="Masukkan password saat ini..."
                                class="w-full px-4 py-3 pr-11 bg-primary-50 dark:bg-primary-800 border rounded-xl text-body text-primary-950 dark:text-primary-100 placeholder-neutral-400 focus:outline-none focus:ring-1 transition-all
                                    {{ $errors->has('current_password') ? 'border-red-400 focus:border-red-400 focus:ring-red-400' : 'border-neutral-300 dark:border-primary-600 focus:border-primary-800 focus:ring-primary-800' }}">
                            <button type="button" onclick="togglePassword('current_password', 'eye-current')"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-neutral-400 hover:text-primary-800 dark:hover:text-primary-300 transition-colors cursor-pointer">
                                <svg id="eye-current" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                <svg id="eye-current-slash" class="size-5 hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17.94 17.94A10.07 10.07 0 0112 20c-7 0-11-8-11-8a18.45 18.45 0 015.06-5.94M9.9 4.24A9.12 9.12 0 0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
                            </button>
                        </div>
                        @error('current_password') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-5 max-sm:grid-cols-1">
                        <div class="flex flex-col">
                            <label for="password" class="text-sm font-heading font-bold text-primary-950 dark:text-primary-100 mb-2">Password Baru</label>
                            <div class="relative">
                                <input type="password" id="password" name="password"
                                    placeholder="Minimal 8 karakter..."
                                    class="w-full px-4 py-3 pr-11 bg-primary-50 dark:bg-primary-800 border rounded-xl text-body text-primary-950 dark:text-primary-100 placeholder-neutral-400 focus:outline-none focus:ring-1 transition-all
                                        {{ $errors->has('password') ? 'border-red-400 focus:border-red-400 focus:ring-red-400' : 'border-neutral-300 dark:border-primary-600 focus:border-primary-800 focus:ring-primary-800' }}">
                                <button type="button" onclick="togglePassword('password', 'eye-new')"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-neutral-400 hover:text-primary-800 dark:hover:text-primary-300 transition-colors cursor-pointer">
                                    <svg id="eye-new" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                    <svg id="eye-new-slash" class="size-5 hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17.94 17.94A10.07 10.07 0 0112 20c-7 0-11-8-11-8a18.45 18.45 0 015.06-5.94M9.9 4.24A9.12 9.12 0 0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
                                </button>
                            </div>
                            @error('password') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                        </div>
                        <div class="flex flex-col">
                            <label for="password_confirmation" class="text-sm font-heading font-bold text-primary-950 dark:text-primary-100 mb-2">Konfirmasi Password Baru</label>
                            <div class="relative">
                                <input type="password" id="password_confirmation" name="password_confirmation"
                                    placeholder="Ulangi password baru..."
                                    class="w-full px-4 py-3 pr-11 bg-primary-50 dark:bg-primary-800 border border-neutral-300 dark:border-primary-600 rounded-xl text-body text-primary-950 dark:text-primary-100 placeholder-neutral-400 focus:outline-none focus:border-primary-800 focus:ring-1 focus:ring-primary-800 transition-all">
                                <button type="button" onclick="togglePassword('password_confirmation', 'eye-confirm')"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-neutral-400 hover:text-primary-800 dark:hover:text-primary-300 transition-colors cursor-pointer">
                                    <svg id="eye-confirm" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                    <svg id="eye-confirm-slash" class="size-5 hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17.94 17.94A10.07 10.07 0 0112 20c-7 0-11-8-11-8a18.45 18.45 0 015.06-5.94M9.9 4.24A9.12 9.12 0 0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end pt-2">
                        <button type="submit"
                            class="bg-primary-800 hover:bg-primary-900 text-white rounded-xl px-6 py-3 text-btn font-semibold transition-all duration-300 active:scale-[0.98] cursor-pointer shadow-sm">
                            Ubah Password
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </main>

    <x-footer />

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
</body>
</html>
