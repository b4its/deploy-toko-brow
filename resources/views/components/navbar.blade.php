{{-- Mobile FAB --}}
<button id="mobile-menu-trigger" class="size-12 bg-white dark:bg-primary-900 border border-neutral-300 dark:border-primary-700 rounded-full grid place-content-center fixed bottom-6 right-6 z-50 shadow-[0px_0px_24px_0px_rgba(0,_0,_0,_0.3)] lg:hidden transition-transform active:scale-95 cursor-pointer">
    <img src="/assets/svg/menu-icon.svg" alt="Menu Icon" class="size-6">
</button>

{{-- Floating Dark Mode Toggle (mobile) --}}
<button id="theme-toggle-mobile"
    class="size-12 bg-white dark:bg-primary-900 border border-neutral-300 dark:border-primary-700 rounded-full grid place-content-center fixed bottom-6 left-6 z-50 shadow-[0px_0px_24px_0px_rgba(0,_0,_0,_0.3)] lg:hidden transition-transform active:scale-95 cursor-pointer">
    <svg id="icon-sun-mobile" class="hidden size-6 text-amber-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3v2m0 14v2m-9-9H3m18 0h-2m-3.5-5.5l1.4-1.4M7 16.5l-1.4 1.4m10.4-1.4l1.4 1.4m-10.4-10.4l-1.4-1.4M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
    <svg id="icon-moon-mobile" class="size-6 text-amber-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"/></svg>
</button>

{{-- Mobile Drawer --}}
<div id="mobile-drawer" class="fixed inset-0 z-[100] invisible pointer-events-none transition-all duration-300">
    <div id="mobile-drawer-backdrop" class="absolute inset-0 bg-primary-950/40 backdrop-blur-sm opacity-0 transition-opacity duration-300"></div>
    <div id="mobile-drawer-content" class="absolute right-0 top-0 bottom-0 w-full max-w-[320px] bg-primary-50 dark:bg-primary-950 p-8 flex flex-col justify-between shadow-2xl translate-x-full transition-transform duration-300">
        <div>
            <div class="flex justify-between items-start mb-8">
                <img src="/assets/svg/logo.svg" alt="Toko Brow Logo" class="h-16">
                <div class="flex items-center gap-2">
                    <button id="theme-toggle-drawer"
                        class="size-10 text-primary-950 dark:text-primary-50 hover:bg-primary-900/10 rounded-full grid place-content-center transition-colors cursor-pointer">
                        <svg id="icon-sun-drawer" class="hidden size-6 text-amber-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3v2m0 14v2m-9-9H3m18 0h-2m-3.5-5.5l1.4-1.4M7 16.5l-1.4 1.4m10.4-1.4l1.4 1.4m-10.4-10.4l-1.4-1.4M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                        <svg id="icon-moon-drawer" class="size-6 text-amber-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"/></svg>
                    </button>
                    <button id="mobile-menu-close" class="size-10 text-primary-950 dark:text-primary-50 hover:bg-primary-900/10 rounded-full grid place-content-center transition-colors cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-6"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>
            </div>
            <nav class="flex flex-col gap-5 text-left">
                <a href="{{ url('/') }}" class="mobile-nav-link text-xl font-heading text-primary-950 dark:text-primary-100 border-b border-neutral-300 dark:border-primary-700 pb-2">Beranda</a>
                <a href="{{ url('/gallery') }}" class="mobile-nav-link text-xl font-heading text-primary-950 dark:text-primary-100 border-b border-neutral-300 dark:border-primary-700 pb-2">Gallery</a>
                <a href="{{ url('/e-book') }}" class="mobile-nav-link text-xl font-heading text-primary-950 dark:text-primary-100 border-b border-neutral-300 dark:border-primary-700 pb-2">E-Book</a>
                <a href="{{ url('/#tentang-kami') }}" class="mobile-nav-link text-xl font-heading text-primary-950 dark:text-primary-100 border-b border-neutral-300 dark:border-primary-700 pb-2">Tentang Kami</a>
                <a href="{{ url('/#merchandise') }}" class="mobile-nav-link text-xl font-heading text-primary-950 dark:text-primary-100 border-b border-neutral-300 dark:border-primary-700 pb-2">Merchandise</a>
                <a href="{{ url('/#tim-kami') }}" class="mobile-nav-link text-xl font-heading text-primary-950 dark:text-primary-100 border-b border-neutral-300 dark:border-primary-700 pb-2">Tim Kami</a>
                <a href="{{ url('/#testimoni-pelanggan') }}" class="mobile-nav-link text-xl font-heading text-primary-950 dark:text-primary-100 border-b border-neutral-300 dark:border-primary-700 pb-2">Testimoni Pelanggan</a>
            </nav>
            <div class="mt-6 pt-6 border-t border-neutral-300 dark:border-primary-700">
                @auth
                    <div class="flex items-center gap-3 mb-4">
                        <div class="size-10 rounded-full bg-primary-800 grid place-content-center shrink-0">
                            <span class="text-sm font-bold text-white">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                        </div>
                        <div class="min-w-0">
                            <p class="text-sm font-bold text-primary-950 dark:text-primary-100 truncate">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-neutral-500 dark:text-primary-400 capitalize">{{ auth()->user()->role }}</p>
                        </div>
                    </div>
                    @if(auth()->user()->isAdmin())
                        <a href="/admin" class="mobile-nav-link flex items-center gap-2 text-base font-heading text-primary-950 dark:text-primary-100 border-b border-neutral-300 dark:border-primary-700 pb-3 mb-3">
                            <svg class="size-4 shrink-0 text-primary-600 dark:text-primary-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/></svg> Panel Admin
                        </a>
                    @endif
                    <a href="{{ route('profile.edit') }}" class="mobile-nav-link flex items-center gap-2 text-base font-heading text-primary-950 dark:text-primary-100 border-b border-neutral-300 dark:border-primary-700 pb-3 mb-3">
                        <svg class="size-4 shrink-0 text-primary-600 dark:text-primary-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg> Edit Profil
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="flex items-center gap-2 text-base font-heading text-red-600 dark:text-red-400 cursor-pointer">
                            <svg class="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4M16 17l5-5-5-5M21 12H9"/></svg> Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="mobile-nav-link block text-base font-heading text-primary-950 dark:text-primary-100 border-b border-neutral-300 dark:border-primary-700 pb-3 mb-3">Masuk</a>
                    <a href="{{ route('register') }}" class="mobile-nav-link block text-base font-heading text-primary-950 dark:text-primary-100">Daftar</a>
                @endauth
            </div>
        </div>
        <div class="space-y-4">
            <div class="flex gap-2 justify-center">
                <a href="https://share.google/IrjZ87WYlHWj9ZWxj" target="_blank" class="size-12 grid place-content-center bg-primary-800 rounded-full">
                    <img src="/assets/svg/google-icon.svg" alt="Google Toko Brow">
                </a>
                <a href="https://www.instagram.com/toko.brow/" target="_blank" class="size-12 grid place-content-center bg-primary-800 rounded-full">
                    <img src="/assets/svg/instagram-icon.svg" alt="Instagram Toko Brow">
                </a>
                <a href="https://wa.me/628128328317" target="_blank" class="size-12 grid place-content-center bg-primary-800 rounded-full">
                    <img src="/assets/svg/whatsapp-icon.svg" alt="Whatsapp Toko Brow">
                </a>
            </div>
            <p class="text-sm font-body text-neutral-600 dark:text-primary-400 text-center">&copy; Copyright {{ date('Y') }} Toko Brow. <br> All rights reserved.</p>
        </div>
    </div>
</div>

{{-- Desktop Header --}}
{{-- PENTING: overflow TIDAK boleh ada di level header agar dropdown bisa keluar --}}
<header id="main-header" class="w-full sticky top-0 z-50 px-8 pt-6 pb-4 bg-primary-100/90 dark:bg-primary-950/90 backdrop-blur-md max-lg:hidden transition-all duration-300">
    <div class="w-full max-w-7xl mx-auto flex items-center gap-6">

        <img id="header-logo" src="/assets/svg/logo.svg" alt="Toko Brow Logo" class="h-[128px] transition-all duration-300 shrink-0">

        <div class="grow min-w-0 space-y-3">

            {{-- Baris atas: nama + sosmed + auth (dikecilkan saat scroll via JS, bukan overflow:hidden) --}}
            <div id="header-top" class="flex justify-between items-end transition-all duration-300">
                <h3 class="text-h3 text-primary-950 dark:text-primary-50">Toko Brow</h3>

                <div class="flex items-center gap-3">
                    {{-- Sosial Media --}}
                    <div class="flex gap-2">
                        <a href="https://share.google/IrjZ87WYlHWj9ZWxj" target="_blank" class="size-10 grid place-content-center bg-primary-800 rounded-full">
                            <img src="/assets/svg/google-icon.svg" alt="Google" class="size-5">
                        </a>
                        <a href="https://www.instagram.com/toko.brow/" target="_blank" class="size-10 grid place-content-center bg-primary-800 rounded-full">
                            <img src="/assets/svg/instagram-icon.svg" alt="Instagram" class="size-5">
                        </a>
                        <a href="https://wa.me/628128328317" target="_blank" class="size-10 grid place-content-center bg-primary-800 rounded-full">
                            <img src="/assets/svg/whatsapp-icon.svg" alt="WhatsApp" class="size-5">
                        </a>
                    </div>

                    {{-- Dark Mode Toggle --}}
                    <button id="theme-toggle" aria-label="Toggle dark mode"
                        class="size-10 rounded-full border border-neutral-300 dark:border-primary-700 bg-white dark:bg-primary-900 grid place-content-center transition-colors cursor-pointer hover:bg-primary-100 dark:hover:bg-primary-800">
                        <svg id="icon-sun" class="hidden size-5 text-amber-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3v2m0 14v2m-9-9H3m18 0h-2m-3.5-5.5l1.4-1.4M7 16.5l-1.4 1.4m10.4-1.4l1.4 1.4m-10.4-10.4l-1.4-1.4M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                        <svg id="icon-moon" class="size-5 text-amber-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"/></svg>
                    </button>

                    {{-- Auth --}}
                    @auth
                        {{-- User dropdown — TIDAK di dalam overflow:hidden --}}
                        <div class="relative" id="user-menu-wrapper">
                            <button id="user-menu-btn"
                                class="flex items-center gap-2 pl-3 pr-2 py-1.5 rounded-full border border-neutral-300 dark:border-primary-700 bg-white dark:bg-primary-900 hover:bg-primary-50 dark:hover:bg-primary-800 transition-colors cursor-pointer">
                                <div class="size-7 rounded-full bg-primary-800 grid place-content-center shrink-0">
                                    <span class="text-xs font-bold text-white leading-none">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                                </div>
                                <span class="text-sm font-body font-medium text-primary-950 dark:text-primary-100 max-w-[120px] truncate">{{ auth()->user()->name }}</span>
                                <svg id="user-chevron" class="size-3 text-neutral-500 dark:text-primary-400 transition-transform duration-200" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                            </button>

                            {{-- Dropdown — z-[999] agar selalu di atas apapun --}}
                            <div id="user-menu-dropdown"
                                class="absolute right-0 top-[calc(100%+8px)] w-56 bg-white dark:bg-primary-900 border border-neutral-200 dark:border-primary-700 rounded-2xl shadow-xl z-[999] opacity-0 invisible translate-y-2 transition-all duration-200">

                                <div class="px-4 py-3 border-b border-neutral-100 dark:border-primary-700">
                                    <p class="text-xs font-semibold text-primary-950 dark:text-primary-100 truncate">{{ auth()->user()->name }}</p>
                                    <p class="text-xs text-neutral-500 dark:text-primary-400 truncate mt-0.5">{{ auth()->user()->email }}</p>
                                    <span class="inline-block mt-1.5 text-[10px] font-bold px-2 py-0.5 rounded-full
                                        {{ auth()->user()->isAdmin() ? 'bg-red-100 text-red-600 dark:bg-red-900/40 dark:text-red-400' : 'bg-green-100 text-green-600 dark:bg-green-900/40 dark:text-green-400' }}">
                                        {{ ucfirst(auth()->user()->role) }}
                                    </span>
                                </div>

                                <div class="py-1.5">
                                    @if(auth()->user()->isAdmin())
                                        <a href="/admin"
                                            class="flex items-center gap-3 px-4 py-2.5 text-sm font-body text-primary-950 dark:text-primary-100 hover:bg-primary-50 dark:hover:bg-primary-800 transition-colors">
                                            <svg class="size-4 shrink-0 text-primary-600 dark:text-primary-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/></svg>
                                            Panel Admin
                                        </a>
                                    @endif
                                    <a href="{{ route('profile.edit') }}"
                                        class="flex items-center gap-3 px-4 py-2.5 text-sm font-body text-primary-950 dark:text-primary-100 hover:bg-primary-50 dark:hover:bg-primary-800 transition-colors">
                                        <svg class="size-4 shrink-0 text-primary-600 dark:text-primary-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                        Edit Profil
                                    </a>
                                    <div class="border-t border-neutral-100 dark:border-primary-700 mt-1 pt-1">
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit"
                                                class="w-full flex items-center gap-3 px-4 py-2.5 text-sm font-body text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors cursor-pointer">
                                                <svg class="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4M16 17l5-5-5-5M21 12H9"/></svg>
                                                Keluar
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="flex items-center gap-2">
                            <a href="{{ route('login') }}"
                                class="text-sm font-body font-medium text-primary-900 dark:text-primary-200 hover:text-primary-700 dark:hover:text-white transition-colors px-3 py-1.5">
                                Masuk
                            </a>
                            <a href="{{ route('register') }}"
                                class="text-sm font-body font-semibold bg-primary-800 hover:bg-primary-900 text-white rounded-full px-4 py-1.5 transition-colors">
                                Daftar
                            </a>
                        </div>
                    @endauth
                </div>
            </div>

            {{-- Divider --}}
            <div id="header-divider" class="w-full border border-primary-900 dark:border-primary-700 rounded-full transition-all duration-300"></div>

            {{-- Nav --}}
            <nav class="flex gap-6">
                <a href="{{ url('/') }}" class="text-body {{ Request::is('/') ? 'text-primary-600 font-bold' : 'text-primary-900 dark:text-primary-200' }}">Beranda</a>
                <a href="{{ url('/gallery') }}" class="text-body {{ Request::is('gallery') ? 'text-primary-600 font-bold' : 'text-primary-900 dark:text-primary-200' }} hover:text-primary-600 dark:hover:text-primary-100 transition-colors">Galeri</a>
                <a href="{{ url('/e-book') }}" class="text-body {{ Request::is('e-book*') ? 'text-primary-600 font-bold' : 'text-primary-900 dark:text-primary-200' }} hover:text-primary-600 dark:hover:text-primary-100 transition-colors">E-Book</a>
                <a href="{{ url('/#tentang-kami') }}" class="text-body text-primary-900 dark:text-primary-200 hover:text-primary-600 dark:hover:text-primary-100 transition-colors">Tentang Kami</a>
                <a href="{{ url('/#merchandise') }}" class="text-body text-primary-900 dark:text-primary-200 hover:text-primary-600 dark:hover:text-primary-100 transition-colors">Merchandise</a>
                <a href="{{ url('/#tim-kami') }}" class="text-body text-primary-900 dark:text-primary-200 hover:text-primary-600 dark:hover:text-primary-100 transition-colors">Tim Kami</a>
                <a href="{{ url('/#testimoni-pelanggan') }}" class="text-body text-primary-900 dark:text-primary-200 hover:text-primary-600 dark:hover:text-primary-100 transition-colors">Testimoni Pelanggan</a>
            </nav>
        </div>
    </div>
</header>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // ── Dark Mode ─────────────────────────────────────────────────────
    const html     = document.documentElement;
    const iconSun  = document.getElementById('icon-sun');
    const iconMoon = document.getElementById('icon-moon');
    const iconSunMobile  = document.getElementById('icon-sun-mobile');
    const iconMoonMobile = document.getElementById('icon-moon-mobile');
    const iconSunDrawer  = document.getElementById('icon-sun-drawer');
    const iconMoonDrawer = document.getElementById('icon-moon-drawer');

    function applyTheme(dark) {
        html.classList.toggle('dark', dark);
        iconSun?.classList.toggle('hidden', !dark);
        iconMoon?.classList.toggle('hidden', dark);
        if (iconSunMobile) { iconSunMobile.classList.toggle('hidden', !dark); iconMoonMobile.classList.toggle('hidden', dark); }
        if (iconSunDrawer) { iconSunDrawer.classList.toggle('hidden', !dark); iconMoonDrawer.classList.toggle('hidden', dark); }
    }

    const stored      = localStorage.getItem('theme');
    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
    applyTheme(stored === 'dark' || (stored === null && prefersDark));

    window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
        if (!localStorage.getItem('theme')) applyTheme(e.matches);
    });

    function toggleTheme() {
        const isDark = html.classList.contains('dark');
        localStorage.setItem('theme', isDark ? 'light' : 'dark');
        applyTheme(!isDark);
    }

    document.getElementById('theme-toggle')?.addEventListener('click', toggleTheme);
    document.getElementById('theme-toggle-mobile')?.addEventListener('click', toggleTheme);
    document.getElementById('theme-toggle-drawer')?.addEventListener('click', toggleTheme);

    // ── Mobile Drawer ─────────────────────────────────────────────────
    const drawer        = document.getElementById('mobile-drawer');
    const backdrop      = document.getElementById('mobile-drawer-backdrop');
    const drawerContent = document.getElementById('mobile-drawer-content');
    const mobileLinks   = document.querySelectorAll('.mobile-nav-link');

    function openDrawer() {
        drawer.classList.remove('invisible', 'pointer-events-none');
        backdrop.classList.replace('opacity-0', 'opacity-100');
        drawerContent.classList.replace('translate-x-full', 'translate-x-0');
        document.body.classList.add('overflow-hidden');
    }
    function closeDrawer() {
        backdrop.classList.replace('opacity-100', 'opacity-0');
        drawerContent.classList.replace('translate-x-0', 'translate-x-full');
        document.body.classList.remove('overflow-hidden');
        setTimeout(() => drawer.classList.add('invisible', 'pointer-events-none'), 300);
    }

    document.getElementById('mobile-menu-trigger')?.addEventListener('click', openDrawer);
    document.getElementById('mobile-menu-close')?.addEventListener('click', closeDrawer);
    backdrop?.addEventListener('click', closeDrawer);
    mobileLinks.forEach(l => l.addEventListener('click', closeDrawer));

    // ── User Dropdown ─────────────────────────────────────────────────
    const menuWrapper  = document.getElementById('user-menu-wrapper');
    const menuBtn      = document.getElementById('user-menu-btn');
    const menuDropdown = document.getElementById('user-menu-dropdown');
    const menuChevron  = document.getElementById('user-chevron');

    function openMenu() {
        menuDropdown.classList.remove('opacity-0', 'invisible', 'translate-y-2');
        menuDropdown.classList.add('opacity-100', 'visible', 'translate-y-0');
        menuChevron?.classList.add('rotate-180');
    }
    function closeMenu() {
        menuDropdown.classList.add('opacity-0', 'invisible', 'translate-y-2');
        menuDropdown.classList.remove('opacity-100', 'visible', 'translate-y-0');
        menuChevron?.classList.remove('rotate-180');
    }

    menuBtn?.addEventListener('click', (e) => {
        e.stopPropagation();
        menuDropdown?.classList.contains('invisible') ? openMenu() : closeMenu();
    });
    document.addEventListener('click', (e) => {
        if (!menuWrapper?.contains(e.target)) closeMenu();
    });

    // ── Compact Header on Scroll ──────────────────────────────────────
    const header    = document.getElementById('main-header');
    const logo      = document.getElementById('header-logo');
    const headerTop = document.getElementById('header-top');
    const divider   = document.getElementById('header-divider');

    function onScroll() {
        const compact = window.scrollY > 60;

        header.classList.toggle('pt-6', !compact);
        header.classList.toggle('pb-4', !compact);
        header.classList.toggle('pt-2',  compact);
        header.classList.toggle('pb-2',  compact);

        logo.classList.toggle('h-[128px]', !compact);
        logo.classList.toggle('h-[48px]',   compact);

        // Sembunyikan baris atas via height + opacity (bukan overflow:hidden konstan)
        headerTop.style.maxHeight  = compact ? '0'   : '80px';
        headerTop.style.opacity    = compact ? '0'   : '1';
        headerTop.style.marginBottom = compact ? '0' : '';
        headerTop.style.overflow   = compact ? 'hidden' : 'visible';

        divider.style.opacity      = compact ? '0' : '1';
        divider.style.marginBottom = compact ? '0' : '';
    }

    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
});
</script>
