<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <link rel="icon" type="image/svg+xml" href="/assets/svg/logo.svg">
    <title>{{ $ebook->title }} — Toko Brow</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script>
        (function(){
            var s = localStorage.getItem('theme');
            var p = window.matchMedia('(prefers-color-scheme: dark)').matches;
            if (s === 'dark' || (s === null && p)) document.documentElement.classList.add('dark');
        })();
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/4.4.168/pdf.min.mjs" type="module"></script>
    <style>
        .dark img[src*="/assets/svg/menu-icon"] { filter: brightness(0) invert(1); }
        .dark img[src*="/assets/svg/check-icon"] { filter: brightness(0) invert(1); }
        img[src*="/assets/svg/clock-icon"] { filter: brightness(10) saturate(0); }
    </style>
    <style>
        :root {
            --rd-bg: #e8ddd0;
            --rd-text-muted: #7a6050;
            --rd-toolbar-bg: #e8ddd0;
            --rd-toolbar-border: rgba(92,64,50,0.15);
            --rd-btn-bg: #d4c9b8;
            --rd-btn-border: rgba(92,64,50,0.2);
            --rd-btn-text: #5c4032;
            --rd-btn-hover: #c8b8a0;
            --rd-book-bg: #c8b8a0;
            --rd-book-shadow: rgba(92,64,50,0.3) 0 8px 40px, rgba(92,64,50,0.2) 0 2px 10px, inset 0 1px 0 rgba(255,255,255,0.3);
            --rd-divider: rgba(92,64,50,0.15);
            --rd-hint-bg: rgba(92,64,50,0.12);
            --rd-hint-color: #5c4032;
            --rd-overlay: rgba(232,221,208,0.98);
            --rd-watermark: rgba(0,0,0,0.07);
        }
        .dark {
            --rd-bg: #110d0a;
            --rd-text-muted: #7a6050;
            --rd-toolbar-bg: #1e1510;
            --rd-toolbar-border: rgba(255,255,255,0.06);
            --rd-btn-bg: #2e1f14;
            --rd-btn-border: rgba(255,255,255,0.1);
            --rd-btn-text: #c8a882;
            --rd-btn-hover: #3e2a1a;
            --rd-book-bg: #1e1510;
            --rd-book-shadow: rgba(0,0,0,0.7) 0 8px 40px, rgba(0,0,0,0.5) 0 2px 10px, inset 0 1px 0 rgba(255,255,255,0.05);
            --rd-divider: rgba(255,255,255,0.1);
            --rd-hint-bg: rgba(0,0,0,0.15);
            --rd-hint-color: #fff;
            --rd-overlay: #110d0a;
            --rd-watermark: rgba(255,255,255,0.09);
        }
        *, *::before, *::after {
            -webkit-user-select: none !important; -moz-user-select: none !important; -ms-user-select: none !important;
            user-select: none !important; -webkit-touch-callout: none !important; -webkit-user-drag: none !important;
        }
        body { background: var(--rd-bg); touch-action: pan-y; -webkit-tap-highlight-color: transparent; overflow-x: hidden; }
        @media print { html, body { display: none !important; visibility: hidden !important; opacity: 0 !important; } }

        #viewer-root { width: 100%; overflow: auto; position: relative; display: flex; justify-content: center; padding-bottom: 40px; }
        #book-container { perspective: 3000px; position: relative; width: 100%; max-width: 1000px; margin: 0 auto; transform-origin: top center; transition: transform 0.2s cubic-bezier(0.25, 0.46, 0.45, 0.94); }

        .watermark-layer { position: absolute; inset: 0; pointer-events: none; z-index: 50; border-radius: 8px; }

        #blackout { display: none; position: fixed; inset: 0; z-index: 2147483647; background: var(--rd-overlay); flex-direction: column; align-items: center; justify-content: center; gap: 16px; }
        #blackout.active { display: flex; }
        #blackout img { opacity: 0.3; height: 56px; }
        #blackout p { color: var(--rd-text-muted); font-size: 13px; text-align: center; max-width: 320px; line-height: 1.6; padding: 0 24px; }
        #pdf-loading { color: var(--rd-text-muted); font-size: 14px; padding: 60px 0; text-align: center; }

        /* ── BUKU ── */
        .book { position: relative; width: 100%; aspect-ratio: 1.414 / 1; border-radius: 6px; background: var(--rd-book-bg); box-shadow: var(--rd-book-shadow); display: flex; align-items: center; justify-content: center; padding: 0; }
        .book-inner { position: relative; width: 100%; height: 100%; background: #f5efe6; border-radius: 3px; display: flex; overflow: hidden; box-shadow: inset 0 0 30px rgba(0,0,0,0.15); }
        .book-inner::before, .book-inner::after { content: ''; position: absolute; left: 4px; right: 4px; height: 3px; z-index: 5; }
        .book-inner::before { top: -1px; background: linear-gradient(to bottom, #d4c9b8, transparent); border-radius: 2px 2px 0 0; }
        .book-inner::after { bottom: -1px; background: linear-gradient(to top, #d4c9b8, transparent); border-radius: 0 0 2px 2px; }

        .book-spread { position: relative; width: 100%; height: 100%; display: flex; transform-style: preserve-3d; }
        .book-page { position: relative; width: 50%; height: 100%; display: flex; align-items: center; justify-content: center; overflow: hidden; background: #f8f2e7; }
        .book-page-inner { width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; padding: 0; }
        .book-page canvas, .flip-front canvas, .flip-back canvas { width: 100%; height: 100%; object-fit: contain; display: block; }
        .book-page-left::after { content: ''; position: absolute; right: 0; top: 0; bottom: 0; width: 30px; background: linear-gradient(to left, rgba(0,0,0,0.08), transparent); pointer-events: none; z-index: 2; }
        .book-page-right::before { content: ''; position: absolute; left: 0; top: 0; bottom: 0; width: 30px; background: linear-gradient(to right, rgba(0,0,0,0.08), transparent); pointer-events: none; z-index: 2; }
        .book-page-left { border-right: 1px solid #d4c9b8; }
        .book-page-right { border-left: 1px solid #d4c9b8; }

        .book-spine { position: absolute; left: 50%; top: 0; bottom: 0; width: 2px; transform: translateX(-50%); background: linear-gradient(to right, transparent 0%, rgba(0,0,0,0.06) 30%, rgba(0,0,0,0.1) 50%, rgba(0,0,0,0.06) 70%, transparent 100%); z-index: 3; pointer-events: none; }
        .book-spine-shadow { position: absolute; left: 50%; top: 0; bottom: 0; width: 40px; transform: translateX(-50%); background: linear-gradient(to right, transparent 0%, rgba(0,0,0,0.03) 30%, rgba(0,0,0,0.06) 50%, rgba(0,0,0,0.03) 70%, transparent 100%); z-index: 2; pointer-events: none; }
        .book-edge-left, .book-edge-right { position: absolute; top: 3px; bottom: 3px; width: 4px; z-index: 4; pointer-events: none; }
        .book-edge-left { left: -3px; background: linear-gradient(to right, rgba(180,165,140,0.5), transparent); border-radius: 2px 0 0 2px; }
        .book-edge-right { right: -3px; background: linear-gradient(to left, rgba(180,165,140,0.5), transparent); border-radius: 0 2px 2px 0; }

        /* ── CLICK ZONES ── */
        .click-zone { position: absolute; top: 0; bottom: 0; width: 50%; z-index: 20; cursor: pointer; display: flex; align-items: center; }
        .click-zone-left { left: 0; justify-content: flex-start; padding-left: 8px; }
        .click-zone-right { right: 0; justify-content: flex-end; padding-right: 8px; }
        .click-zone .nav-hint { width: 36px; height: 36px; border-radius: 50%; background: var(--rd-hint-bg); backdrop-filter: blur(4px); display: flex; align-items: center; justify-content: center; opacity: 0; transition: opacity 0.3s; color: var(--rd-hint-color); }
        .click-zone:hover .nav-hint { opacity: 1; }
        .click-zone .nav-hint svg { width: 20px; height: 20px; }
        .click-zone-left .nav-hint svg { transform: rotate(180deg); }
        .click-zone.disabled { cursor: default; }
        .click-zone.disabled .nav-hint { opacity: 0 !important; }

        /* ── FLIP ANIMASI REALISTIS SEPERTI KERTAS ASLI ── */
        .flip-layer {
            position: absolute; top: 0; height: 100%; width: 50%;
            z-index: 30; perspective: 4000px; pointer-events: none;
            display: none; will-change: transform;
        }

        .flip-layer.right-flip {
            left: 50%; transform-origin: left bottom;
        }

        .flip-layer.left-flip {
            left: 0; transform-origin: right bottom;
        }

        .flip-card {
            position: relative; width: 100%; height: 100%;
            transform-style: preserve-3d; will-change: transform;
        }

        @keyframes pageCurlForward {
            0%   { transform: rotateY(0deg) skewY(0deg) scale(1, 1); }
            20%  { transform: rotateY(-30deg) skewY(6deg) scale(0.97, 1.06); }
            40%  { transform: rotateY(-70deg) skewY(10deg) scale(0.93, 1.1); }
            60%  { transform: rotateY(-110deg) skewY(6deg) scale(0.95, 1.03); }
            80%  { transform: rotateY(-150deg) skewY(2deg) scale(0.98, 0.98); }
            100% { transform: rotateY(-180deg) skewY(0deg) scale(1, 1); }
        }

        @keyframes pageCurlBackward {
            0%   { transform: rotateY(0deg) skewY(0deg) scale(1, 1); }
            20%  { transform: rotateY(30deg) skewY(-6deg) scale(0.97, 1.06); }
            40%  { transform: rotateY(70deg) skewY(-10deg) scale(0.93, 1.1); }
            60%  { transform: rotateY(110deg) skewY(-6deg) scale(0.95, 1.03); }
            80%  { transform: rotateY(150deg) skewY(-2deg) scale(0.98, 0.98); }
            100% { transform: rotateY(180deg) skewY(0deg) scale(1, 1); }
        }

        .flip-card.flipping-forward {
            animation: pageCurlForward 0.7s cubic-bezier(0.25, 0.3, 0.4, 1) forwards;
        }
        .flip-card.flipping-backward {
            animation: pageCurlBackward 0.7s cubic-bezier(0.25, 0.3, 0.4, 1) forwards;
        }

        .flip-front, .flip-back {
            position: absolute; inset: 0;
            backface-visibility: hidden; -webkit-backface-visibility: hidden;
            overflow: hidden; display: flex; align-items: center; justify-content: center;
            background: #f8f2e7;
        }
        .flip-front canvas, .flip-back canvas { width: 100%; height: 100%; object-fit: contain; display: block; }
        .flip-layer.right-flip .flip-back { transform: rotateY(180deg); }
        .flip-layer.left-flip .flip-back { transform: rotateY(-180deg); }

        .flip-curl-shadow {
            position: absolute; inset: 0; pointer-events: none; z-index: 5;
            background: linear-gradient(135deg, transparent 40%, rgba(0,0,0,0.15) 70%, rgba(0,0,0,0.3) 100%);
            mix-blend-mode: multiply;
        }

        /* ── TOOLBAR ── */
        #pdf-toolbar {
            display: flex; align-items: center; justify-content: center; gap: 8px;
            padding: 8px 16px; background: var(--rd-toolbar-bg); border-radius: 12px; margin-bottom: 16px;
            border: 1px solid var(--rd-toolbar-border); flex-wrap: wrap;
        }
        #pdf-toolbar button {
            background: var(--rd-btn-bg); border: 1px solid var(--rd-btn-border);
            color: var(--rd-btn-text); border-radius: 8px; padding: 6px 12px; cursor: pointer;
            font-size: 13px; transition: background 0.15s; display: flex; align-items: center; gap: 4px;
        }
        #pdf-toolbar button:hover:not(:disabled) { background: var(--rd-btn-hover); }
        #pdf-toolbar button:disabled { opacity: 0.35; cursor: default; }
        #pdf-toolbar .icon-btn { padding: 6px 8px; }
        #pdf-page-info { color: var(--rd-text-muted); font-size: 13px; min-width: 80px; text-align: center; }
        .divider-y { width: 1px; height: 20px; background: var(--rd-divider); margin: 0 4px; }
        #zoom-level { color: var(--rd-text-muted); font-size: 11px; min-width: 32px; text-align: center; }

        /* ── MOBILE ── */
        @media (max-width: 768px) {
            .book { aspect-ratio: 1 / 1.414; padding: 0; }
            .book-page { width: 100%; }
            .book-page-right { display: none; }
            .click-zone { width: 40%; }
            .click-zone .nav-hint { width: 28px; height: 28px; }
            .click-zone .nav-hint svg { width: 16px; height: 16px; }
            .book-spine, .book-spine-shadow { display: none; }
            .flip-layer { width: 100%; }
            .flip-layer.right-flip, .flip-layer.left-flip { left: 0; transform-origin: left bottom; }
        }
    </style>
</head>
<body class="min-h-screen flex flex-col">

    <div id="blackout" role="alert">
        <img src="/assets/svg/logo.svg" alt="Toko Brow">
        <p>Demi keamanan hak cipta, konten tidak dapat ditampilkan saat layar kehilangan fokus, direkam, atau menggunakan pintasan terlarang.</p>
    </div>

    <header class="w-full px-6 py-4 flex items-center justify-between border-b border-primary-300/60 dark:border-primary-800/40 max-sm:px-4 shrink-0">
        <a href="{{ route('welcome') }}" class="flex items-center gap-2 text-primary-800 dark:text-primary-300 hover:text-primary-900 dark:hover:text-primary-100 transition-colors text-sm">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/>
            </svg>
            Kembali
        </a>
        <div class="flex items-center gap-3">
            <img src="/assets/svg/logo.svg" alt="Toko Brow Logo" class="h-8 opacity-80">
            <span class="text-primary-800 dark:text-primary-300 text-sm max-sm:hidden">{{ $ebook->title }}</span>
            <button id="theme-toggle-reader" aria-label="Toggle dark mode"
                class="size-8 rounded-full border border-primary-700 bg-primary-900 grid place-content-center cursor-pointer hover:bg-primary-800 transition-colors ml-2">
                <svg id="reader-icon-sun" class="hidden size-4 text-amber-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3v2m0 14v2m-9-9H3m18 0h-2m-3.5-5.5l1.4-1.4M7 16.5l-1.4 1.4m10.4-1.4l1.4 1.4m-10.4-10.4l-1.4-1.4M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                <svg id="reader-icon-moon" class="size-4 text-amber-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"/></svg>
            </button>
        </div>
    </header>

    <main class="flex-1 flex flex-col items-center justify-start py-6 px-4 max-sm:px-2 max-sm:py-3 overflow-hidden">
        <div class="w-full max-w-4xl mb-4 flex items-start justify-between gap-4 max-sm:flex-col">
            <div>
                <h1 class="text-h4 text-primary-800 dark:text-primary-100">{{ $ebook->title }}</h1>
                @if($ebook->author)
                    <p class="text-body text-primary-600 dark:text-primary-400 text-sm mt-0.5">Oleh {{ $ebook->author }}</p>
                @endif
            </div>
            <div class="flex items-center gap-2 shrink-0">
                @if($ebook->category)
                    <span class="text-xs px-3 py-1.5 bg-primary-800 text-primary-200 dark:bg-primary-700 dark:text-primary-100 rounded-full">{{ $ebook->category }}</span>
                @endif
                @if($ebook->pages)
                    <span class="text-xs text-primary-600 dark:text-primary-400">{{ $ebook->pages }} halaman</span>
                @endif
            </div>
        </div>

        <div class="w-full max-w-4xl flex flex-col h-full">
            <div id="pdf-toolbar">
                <button id="btn-prev" disabled>←</button>
                <span id="pdf-page-info">Memuat...</span>
                <button id="btn-next" disabled>→</button>
                <div class="divider-y"></div>
                <button id="btn-zoom-out" class="icon-btn" title="Perkecil">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:16px;height:16px"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM8 11h8"/></svg>
                </button>
                <span id="zoom-level">100%</span>
                <button id="btn-zoom-in" class="icon-btn" title="Perbesar">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:16px;height:16px"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM11 8v6m-3-3h6"/></svg>
                </button>
                <div class="divider-y"></div>
                <button id="btn-fullscreen" class="icon-btn" title="Layar Penuh">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:16px;height:16px"><path d="M8 3H5a2 2 0 0 0-2 2v3m18 0V5a2 2 0 0 0-2-2h-3m0 18h3a2 2 0 0 0 2-2v-3M3 16v3a2 2 0 0 0 2 2h3"></path></svg>
                </button>
            </div>

            <div id="viewer-root">
                <div id="book-container">
                    <div id="pdf-loading">Memuat e-book...</div>
                    <div class="book" id="book" style="display:none">
                        <div class="book-edge-left"></div>
                        <div class="book-edge-right"></div>
                        <div class="book-inner">
                            <div class="book-spread" id="book-spread">
                                <div class="book-page book-page-left" id="page-left">
                                    <div class="book-page-inner"><canvas id="left-canvas"></canvas></div>
                                </div>
                                <div class="book-spine-shadow"></div>
                                <div class="book-spine"></div>
                                <div class="book-page book-page-right" id="page-right">
                                    <div class="book-page-inner"><canvas id="right-canvas"></canvas></div>
                                </div>
                            </div>
                            <div class="flip-layer right-flip" id="flip-layer">
                                <div class="flip-card" id="flip-card">
                                    <div class="flip-front"><canvas id="flip-front-canvas"></canvas></div>
                                    <div class="flip-back"><canvas id="flip-back-canvas"></canvas></div>
                                    <div class="flip-curl-shadow"></div>
                                </div>
                            </div>
                            <div class="click-zone click-zone-left disabled" id="zone-prev">
                                <div class="nav-hint"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M15 18L9 12L15 6"/></svg></div>
                            </div>
                            <div class="click-zone click-zone-right disabled" id="zone-next">
                                <div class="nav-hint"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 18L15 12L9 6"/></svg></div>
                            </div>
                        </div>
                    </div>
                </div>
                <canvas id="watermark-canvas" class="watermark-layer" aria-hidden="true"></canvas>
            </div>
        </div>
    </main>

    <script type="module">
    (function () {
        'use strict';

        const WM_IP    = {{ Js::from($watermark['ip']) }};
        const WM_TIME  = {{ Js::from($watermark['time']) }};
        const WM_TITLE = {{ Js::from($watermark['title']) }};
        const PDF_URL  = {{ Js::from(route('ebook.stream', ['token' => $ebook->read_token])) }};

        /* ══════════════════════════════════════════
         *  SECURITY & BLACKOUT
         * ══════════════════════════════════════════ */
        const blackout = document.getElementById('blackout');
        let guardTimer = null;
        function showBlackout() { clearTimeout(guardTimer); blackout.classList.add('active'); }
        function hideBlackout() { clearTimeout(guardTimer); guardTimer = setTimeout(() => { if (document.hasFocus() && !document.hidden) blackout.classList.remove('active'); }, 800); }
        document.addEventListener('visibilitychange', () => document.hidden ? showBlackout() : hideBlackout());
        window.addEventListener('blur', showBlackout);
        window.addEventListener('focus', hideBlackout);

        if (navigator.mediaDevices) {
            const orig = navigator.mediaDevices.getDisplayMedia?.bind(navigator.mediaDevices);
            if (orig) {
                navigator.mediaDevices.getDisplayMedia = (opts) => { showBlackout(); return orig(opts).then(stream => { stream.getTracks().forEach(t => t.addEventListener('ended', hideBlackout)); return stream; }).catch(e => { hideBlackout(); throw e; }); };
            }
            navigator.mediaDevices.addEventListener('devicechange', () => { showBlackout(); setTimeout(hideBlackout, 3000); });
        }

        document.addEventListener('keydown', (e) => {
            const allowed = ['ArrowLeft', 'ArrowRight', 'ArrowUp', 'ArrowDown', 'Escape'];
            if (allowed.includes(e.key)) return;
            const bad = e.key === 'PrintScreen' || e.code === 'PrintScreen' || e.key === 'F12' || (e.ctrlKey && ['p','s','u','c','v','x','i','j','+','-','='].includes(e.key.toLowerCase())) || (e.metaKey && e.shiftKey) || (e.metaKey && ['p','s','c'].includes(e.key.toLowerCase()));
            if (bad) { e.preventDefault(); e.stopImmediatePropagation(); showBlackout(); setTimeout(hideBlackout, 3000); return false; }
        }, true);

        document.addEventListener('touchstart', (e) => { if (e.touches.length > 1) { e.preventDefault(); showBlackout(); setTimeout(hideBlackout, 1500); } }, { passive: false, capture: true });
        document.addEventListener('contextmenu', e => e.preventDefault(), true);
        document.addEventListener('copy', e => e.preventDefault(), true);
        document.addEventListener('selectstart', e => e.preventDefault(), true);

        setInterval(() => { const hd = window.outerHeight - window.innerHeight, wd = window.outerWidth - window.innerWidth; if ((hd > 200 || wd > 200) && !document.fullscreenElement) showBlackout(); }, 2000);

        /* ══════════════════════════════════════════
         *  FULLSCREEN & ZOOM
         * ══════════════════════════════════════════ */
        const btnFullscreen = document.getElementById('btn-fullscreen');
        const btnZoomIn = document.getElementById('btn-zoom-in');
        const btnZoomOut = document.getElementById('btn-zoom-out');
        const zoomLevel = document.getElementById('zoom-level');
        const bookContainer = document.getElementById('book-container');
        let currentZoom = 1;

        btnFullscreen.addEventListener('click', () => {
            if (!document.fullscreenElement) document.documentElement.requestFullscreen().catch(() => {});
            else document.exitFullscreen();
        });

        function applyZoom() {
            bookContainer.style.transform = `scale(${currentZoom})`;
            zoomLevel.textContent = Math.round(currentZoom * 100) + '%';
        }

        btnZoomIn.addEventListener('click', () => { if (currentZoom < 2.5) { currentZoom += 0.25; applyZoom(); } });
        btnZoomOut.addEventListener('click', () => { if (currentZoom > 0.5) { currentZoom -= 0.25; applyZoom(); } });

        /* ══════════════════════════════════════════
         *  FLIP BOOK ENGINE
         * ══════════════════════════════════════════ */
        const { pdfjsLib } = globalThis;
        pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/4.4.168/pdf.worker.min.mjs';

        const loading  = document.getElementById('pdf-loading');
        const book     = document.getElementById('book');
        const pageInfo = document.getElementById('pdf-page-info');
        const btnPrev  = document.getElementById('btn-prev');
        const btnNext  = document.getElementById('btn-next');
        const zonePrev = document.getElementById('zone-prev');
        const zoneNext = document.getElementById('zone-next');
        const leftCanvas  = document.getElementById('left-canvas');
        const rightCanvas = document.getElementById('right-canvas');
        const flipFront   = document.getElementById('flip-front-canvas');
        const flipBack    = document.getElementById('flip-back-canvas');
        const flipLayer   = document.getElementById('flip-layer');
        const flipCard    = document.getElementById('flip-card');

        let pdfDoc, totalPages, currentPage = 1, isFlipping = false;
        let isMobile = window.innerWidth <= 768;
        window.addEventListener('resize', () => { isMobile = window.innerWidth <= 768; });

        function getScale(vp) {
            const pw = (book.querySelector('.book-page')?.clientWidth || 400) - 4;
            const ph = (book.querySelector('.book-inner')?.clientHeight || 600) - 4;
            return Math.min(pw / vp.width, ph / vp.height, 3);
        }

        async function renderPageToCanvas(num, canvas) {
            if (!pdfDoc || num < 1 || num > totalPages) return;
            const p = await pdfDoc.getPage(num);
            const v = p.getViewport({ scale: 1 });
            const s = getScale(v);
            const sv = p.getViewport({ scale: s });
            const ctx = canvas.getContext('2d');
            canvas.width = sv.width; canvas.height = sv.height;
            await p.render({ canvasContext: ctx, viewport: sv }).promise;
        }

        async function renderSpread(pageNum) {
            currentPage = Math.max(1, Math.min(pageNum, totalPages));
            const r = isMobile || currentPage === totalPages ? currentPage : Math.min(currentPage + 1, totalPages);
            await renderPageToCanvas(currentPage, leftCanvas);
            if (!isMobile && r !== currentPage) await renderPageToCanvas(r, rightCanvas);
            updateUI();
        }

        function updateUI() {
            const r = isMobile || currentPage === totalPages ? currentPage : Math.min(currentPage + 1, totalPages);
            pageInfo.textContent = totalPages <= 1 || isMobile ? `Hal ${currentPage}/${totalPages}` : `${currentPage}-${r}/${totalPages}`;
            const hp = currentPage > 1, hn = isMobile ? currentPage < totalPages : currentPage + 1 < totalPages;
            btnPrev.disabled = !hp; btnNext.disabled = !hn;
            zonePrev.classList.toggle('disabled', !hp); zoneNext.classList.toggle('disabled', !hn);
        }

        async function flipForward() {
            if (isFlipping) return;
            const np = isMobile ? currentPage + 1 : currentPage + 2;
            if (np > totalPages) return;
            isFlipping = true;

            const ff = isMobile ? currentPage : currentPage + 1;
            const ft = np;

            flipLayer.className = 'flip-layer right-flip';
            flipCard.className = 'flip-card';
            flipCard.innerHTML = '<div class="flip-front"></div><div class="flip-back"></div><div class="flip-curl-shadow"></div>';

            const frontDiv = flipCard.children[0];
            const backDiv = flipCard.children[1];
            const shadow = flipCard.children[2];
            frontDiv.append(flipFront);
            backDiv.append(flipBack);

            await renderPageToCanvas(ff, flipFront);
            await renderPageToCanvas(ft, flipBack);

            flipLayer.style.display = 'block';
            requestAnimationFrame(() => { flipCard.classList.add('flipping-forward'); });

            await new Promise(r => setTimeout(r, 750));

            currentPage = np;
            await renderPageToCanvas(currentPage, leftCanvas);
            if (!isMobile && currentPage + 1 <= totalPages) await renderPageToCanvas(currentPage + 1, rightCanvas);

            flipCard.classList.remove('flipping-forward');
            flipLayer.style.display = 'none';
            isFlipping = false;
            updateUI();
        }

        async function flipBackward() {
            if (isFlipping) return;
            const pp = isMobile ? currentPage - 1 : currentPage - 2;
            if (pp < 1) return;
            isFlipping = true;

            const ff = isMobile ? currentPage : currentPage;
            const ft = pp;

            flipLayer.className = 'flip-layer left-flip';
            flipCard.className = 'flip-card';
            flipCard.innerHTML = '<div class="flip-front"></div><div class="flip-back"></div><div class="flip-curl-shadow"></div>';

            const frontDiv = flipCard.children[0];
            const backDiv = flipCard.children[1];
            frontDiv.append(flipFront);
            backDiv.append(flipBack);

            await renderPageToCanvas(ff, flipFront);
            await renderPageToCanvas(ft, flipBack);

            flipLayer.style.display = 'block';
            requestAnimationFrame(() => { flipCard.classList.add('flipping-backward'); });

            await new Promise(r => setTimeout(r, 750));

            currentPage = pp;
            await renderPageToCanvas(currentPage, leftCanvas);
            if (!isMobile && currentPage + 1 <= totalPages) await renderPageToCanvas(currentPage + 1, rightCanvas);

            flipCard.classList.remove('flipping-backward');
            flipLayer.style.display = 'none';
            isFlipping = false;
            updateUI();
        }

        async function loadPDF() {
            try {
                const task = pdfjsLib.getDocument({ url: PDF_URL, disableRange: false, disableStream: false, isEvalSupported: false });
                pdfDoc = await task.promise;
                totalPages = pdfDoc.numPages;
                loading.remove();
                book.style.display = 'block';
                flipLayer.style.display = 'none';
                await renderSpread(1);
            } catch (err) {
                loading.textContent = 'Gagal memuat e-book. Silakan coba lagi.';
                console.error(err);
            }
        }

        btnPrev.addEventListener('click', flipBackward);
        btnNext.addEventListener('click', flipForward);
        zonePrev.addEventListener('click', flipBackward);
        zoneNext.addEventListener('click', flipForward);
        document.addEventListener('keydown', (e) => { if (e.key === 'ArrowLeft') { e.preventDefault(); flipBackward(); } else if (e.key === 'ArrowRight') { e.preventDefault(); flipForward(); } });

        let touchStartX = 0;
        document.addEventListener('touchstart', (e) => { if (e.touches.length === 1) touchStartX = e.touches[0].clientX; }, { passive: true });
        document.addEventListener('touchend', (e) => {
            if (e.changedTouches.length === 1) {
                const d = e.changedTouches[0].clientX - touchStartX;
                if (Math.abs(d) > 50) d > 0 ? flipBackward() : flipForward();
            }
        }, { passive: true });

        /* ══════════════════════════════════════════
         *  WATERMARK
         * ══════════════════════════════════════════ */
        let watermarkRAF = null;
        function renderWatermark() {
            const canvas = document.getElementById('watermark-canvas');
            const root = document.getElementById('viewer-root');
            if (!canvas || !root) return;
            const W = root.offsetWidth || 800, H = root.offsetHeight || 600;
            if (canvas.width === W && canvas.height === H) return;
            canvas.width = W; canvas.height = H;
            const ctx = canvas.getContext('2d');
            ctx.clearRect(0, 0, W, H);
            const l1 = 'Toko Brow · ' + WM_TITLE, l2 = WM_IP + '  ·  ' + WM_TIME, A = -28 * Math.PI / 180;
            var wm = getComputedStyle(document.documentElement).getPropertyValue('--rd-watermark').trim();
            ctx.save(); ctx.font = 'bold 11px system-ui,sans-serif'; ctx.fillStyle = wm;
            for (let x = -250; x < W + 250; x += 250) for (let y = 0; y < H + 100; y += 100) { ctx.save(); ctx.translate(x, y); ctx.rotate(A); ctx.fillText(l1, 0, 0); ctx.fillText(l2, 0, 16); ctx.restore(); }
            ctx.restore();
            ctx.save(); ctx.font = 'bold 22px system-ui,sans-serif'; ctx.fillStyle = wm; ctx.translate(W / 2, H / 2); ctx.rotate(A); ctx.textAlign = 'center'; ctx.fillText(l1, 0, -16); ctx.fillText(l2, 0, 14); ctx.restore();
        }

        let watermarkTimer = null;
        window.addEventListener('resize', () => {
            cancelAnimationFrame(watermarkRAF);
            clearTimeout(watermarkTimer);
            watermarkTimer = setTimeout(() => { watermarkRAF = requestAnimationFrame(renderWatermark); }, 200);
        });
        loadPDF();
        setTimeout(renderWatermark, 500);
    })();
    </script>

    <script>
        (function(){
            var html = document.documentElement;
            var sun = document.getElementById('reader-icon-sun');
            var moon = document.getElementById('reader-icon-moon');
            var stored = localStorage.getItem('theme');
            var prefers = window.matchMedia('(prefers-color-scheme: dark)').matches;
            function apply(dark) {
                html.classList.toggle('dark', dark);
                if (sun) sun.classList.toggle('hidden', !dark);
                if (moon) moon.classList.toggle('hidden', dark);
            }
            apply(stored === 'dark' || (stored === null && prefers));
            document.getElementById('theme-toggle-reader')?.addEventListener('click', function(){
                var isDark = html.classList.contains('dark');
                localStorage.setItem('theme', isDark ? 'light' : 'dark');
                apply(!isDark);
                setTimeout(function(){
                    var c = document.getElementById('watermark-canvas');
                    if (c) { c.width = 0; c.height = 0; }
                    if (typeof renderWatermark === 'function') renderWatermark();
                }, 50);
            });
        })();
    </script>
</body>
</html>