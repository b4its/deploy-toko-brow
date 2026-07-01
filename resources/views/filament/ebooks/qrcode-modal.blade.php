<div class="flex flex-col items-center gap-5 py-4">
    <div class="rounded-xl border border-gray-200 bg-white p-3 shadow-sm dark:border-gray-600">
        <div class="size-44 flex items-center justify-center overflow-hidden">
            {!! $qrSvg !!}
        </div>
    </div>

    <p class="max-w-xs text-center text-sm font-semibold text-gray-800 dark:text-gray-100 leading-snug">
        {{ $title }}
    </p>

    <div class="w-full max-w-sm space-y-1.5">
        <label class="block text-xs font-medium text-gray-500 dark:text-gray-400 text-center">
            Link Baca E-Book
        </label>
        <input type="text" value="{{ $url }}" readonly
            onclick="this.select()"
            class="w-full px-3 py-2 text-xs font-mono bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-lg text-gray-700 dark:text-gray-200 outline-none cursor-text select-all text-center">
    </div>

    <div class="flex flex-col w-full max-w-sm gap-2.5">
        <button type="button" id="copy-link-btn" data-url="{{ $url }}"
            class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 border-0 cursor-pointer transition-all shadow-sm">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-4 shrink-0">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.666 3.888A2.25 2.25 0 0 0 13.5 2.25h-3c-1.03 0-1.9.693-2.166 1.638m7.332 0c.055.194.084.4.084.612v0a.75.75 0 0 1-.75.75H9a.75.75 0 0 1-.75-.75v0c0-.212.03-.418.084-.612m7.332 0c.646.049 1.288.11 1.927.184 1.1.128 1.907 1.077 1.907 2.185V19.5a2.25 2.25 0 0 1-2.25 2.25H6.75A2.25 2.25 0 0 1 4.5 19.5V6.257c0-1.108.806-2.057 1.907-2.185a48.208 48.208 0 0 1 1.927-.184"/>
            </svg>
            Salin Link Baca
        </button>

        <a href="{{ $downloadUrl }}"
            class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg text-sm font-medium text-white bg-violet-600 hover:bg-violet-700 no-underline cursor-pointer transition-all shadow-sm">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-4 shrink-0">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3"/>
            </svg>
            Unduh QR Code
        </a>
    </div>
</div>

<script>
(function () {
    var btn = document.getElementById('copy-link-btn');
    if (!btn) return;
    btn.addEventListener('click', function () {
        var url = this.getAttribute('data-url');
        var origHTML = this.innerHTML;
        var origBg = window.getComputedStyle(this).background;

        function done() {
            btn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-4 shrink-0"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>Link disalin!';
            btn.style.setProperty('background', '#16a34a', 'important');
            btn.classList.remove('hover:bg-blue-700');
            setTimeout(function () {
                btn.innerHTML = origHTML;
                btn.style.background = '';
                btn.classList.add('hover:bg-blue-700');
            }, 2500);
        }

        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(url).then(done).catch(function () { fallback(done); });
        } else {
            fallback(done);
        }

        function fallback(onSuccess) {
            var inp = document.querySelector('input[type="text"][readonly]');
            inp.select();
            inp.setSelectionRange(0, 99999);
            try { document.execCommand('copy'); onSuccess(); }
            catch (e) { alert('Gunakan Ctrl+C / Cmd+C untuk menyalin link di atas.'); }
        }
    });
})();
</script>