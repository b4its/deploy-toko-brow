<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="/assets/svg/logo.svg">
    <title>E-Book - Toko Brow</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script>
        (function(){
            var s = localStorage.getItem('theme');
            var p = window.matchMedia('(prefers-color-scheme: dark)').matches;
            if (s === 'dark' || (s === null && p)) document.documentElement.classList.add('dark');
        })();
    </script>
    <style>
        .modal-open { overflow: hidden; }
        #ebook-modal.active { opacity: 1; visibility: visible; }
        #ebook-modal.active .modal-panel { opacity: 1; transform: scale(1); }
        .search-clear { display: none; }
        .search-clear.show { display: flex; }
        .dark img[src*="/assets/svg/menu-icon"] { filter: brightness(0) invert(1); }
        .dark img[src*="/assets/svg/check-icon"] { filter: brightness(0) invert(1); }
        img[src*="/assets/svg/clock-icon"] { filter: brightness(10) saturate(0); }
    </style>
</head>
<body class="bg-primary-100 dark:bg-primary-950 overflow-x-hidden transition-colors duration-300">

    <x-navbar/>

    <main>

        <section class="px-8 py-16 max-sm:px-4">
            <div class="w-full max-w-7xl mx-auto text-center">

                <img src="/assets/svg/logo.svg" alt="Toko Brow Logo" class="h-[86px] md:h-[96px] mx-auto mb-6 lg:hidden">

                <span class="inline-block text-badge px-4 py-2.5 mb-3 text-primary-900 dark:text-primary-200 bg-primary-200 dark:bg-primary-700 rounded-full">Katalog E-Book</span>
                <h1 class="text-h1 text-primary-950 dark:text-primary-50 mb-3">Telusuri Lembaran Cerita dan Kreasi <br> Orisinal dari Toko Brow</h1>
                <p class="text-body text-neutral-600 dark:text-primary-300 mb-8 max-sm:mb-6">
                    Lebih dari sekadar rasa, kami membagikan cerita dan ide lewat lembaran digital. Disini, kami mempersembahkan kumpulan rilisan karya e-book orisinal yang lahir langsung dari balik dapur dan pemikiran kreatif kami
                </p>

                {{-- Search & Filter --}}
                <form method="GET" action="{{ route('ebook.index') }}" class="max-w-2xl mx-auto mb-12">
                    <div class="flex gap-3 max-sm:flex-col">
                        <div class="relative flex-1">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5 absolute left-4 top-1/2 -translate-y-1/2 text-neutral-400">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/>
                            </svg>
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul, penulis, atau kategori..." class="w-full pl-12 pr-12 py-3.5 rounded-2xl border border-neutral-300 dark:border-primary-700 bg-white dark:bg-primary-900 text-primary-950 dark:text-primary-100 text-sm font-body outline-none focus:ring-2 focus:ring-primary-500/40 focus:border-primary-500 transition-all">
                            @if(request('search'))
                                <a href="{{ route('ebook.index', request()->except('search')) }}" class="search-clear show absolute right-4 top-1/2 -translate-y-1/2 size-6 rounded-full bg-neutral-200 hover:bg-neutral-300 items-center justify-center transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-4 text-neutral-600"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                                </a>
                            @endif
                        </div>
                        @if($categories->isNotEmpty())
                            <select name="category" onchange="this.form.submit()" class="py-3.5 px-4 rounded-2xl border border-neutral-300 dark:border-primary-700 bg-white dark:bg-primary-900 text-primary-950 dark:text-primary-100 text-sm font-body outline-none focus:ring-2 focus:ring-primary-500/40 focus:border-primary-500 transition-all appearance-none cursor-pointer min-w-[160px]">
                                <option value="">Semua Kategori</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->slug }}" @selected(request('category') === $cat->slug)>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        @endif
                    </div>
                </form>

                {{-- E-Book Catalogue --}}
                @if($ebooks->isEmpty())
                    <div class="py-24 text-center">
                        <p class="text-body text-neutral-500">
                            @if(request('search') || request('category'))
                                Tidak ditemukan e-book yang sesuai dengan filter.
                                <a href="{{ route('ebook.index') }}" class="text-primary-800 underline font-medium">Reset filter</a>
                            @else
                                Belum ada e-book yang tersedia saat ini.
                            @endif
                        </p>
                    </div>
                @else
                    <div class="flex flex-wrap justify-center gap-8">
                        @foreach($ebooks as $ebook)
                            <div class="ebook-card group flex flex-col gap-3 cursor-pointer w-[clamp(160px,20vw,280px)]" data-route="{{ route('ebook.read', ['token' => $ebook->read_token]) }}" data-title="{{ $ebook->title }}" data-author="{{ $ebook->author ?? '-' }}" data-category="{{ $ebook->category ?? '-' }}" data-year="{{ $ebook->published_year ?? '-' }}" data-synopsis="{{ $ebook->synopsis ?? $ebook->description ?? 'Tidak ada sinopsis.' }}" data-cover="{{ $ebook->cover_url }}" data-pages="{{ $ebook->pages ?? '-' }}">

                                <div class="relative rounded-[32px] aspect-[12/16] overflow-hidden bg-neutral-200 shadow-md transition-shadow duration-300 group-hover:shadow-xl">
                                    <img src="{{ $ebook->cover_url }}" alt="Sampul {{ $ebook->title }}" loading="lazy" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                                    <div class="absolute inset-0 bg-primary-950/0 group-hover:bg-primary-950/50 transition-all duration-300 flex items-center justify-center">
                                        <span class="text-white text-btn-lg font-medium opacity-0 group-hover:opacity-100 transition-opacity duration-300 bg-primary-800 px-5 py-3 rounded-xl flex items-center gap-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25"/>
                                            </svg>
                                            Detail
                                        </span>
                                    </div>
                                </div>

                                <div class="text-left px-1">
                                    <h3 class="text-h5 text-primary-950 dark:text-primary-50 mb-0.5 line-clamp-2">{{ $ebook->title }}</h3>
                                    @if($ebook->author)
                                        <p class="text-body text-neutral-500 dark:text-primary-300 text-sm">{{ $ebook->author }}</p>
                                    @endif
                                    <div class="flex items-center gap-3 mt-1">
                                        @if($ebook->category)
                                            <span class="text-xs px-2.5 py-1 bg-primary-200 dark:bg-primary-700 text-primary-800 dark:text-primary-200 rounded-full font-medium">{{ $ebook->category }}</span>
                                        @endif
                                        @if($ebook->pages)
                                            <span class="text-xs text-neutral-500 dark:text-primary-400">{{ $ebook->pages }} hal</span>
                                        @endif
                                    </div>
                                </div>

                            </div>
                        @endforeach
                    </div>

                    {{-- Pagination --}}
                    @if($ebooks->hasPages())
                        <div class="mt-12 flex justify-center">
                            {{ $ebooks->links() }}
                        </div>
                    @endif
                @endif

            </div>
        </section>

    </main>

    <x-footer/>

    {{-- Detail Modal --}}
    <div id="ebook-modal" class="fixed inset-0 z-[200] opacity-0 invisible transition-all duration-300 flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-primary-950/60 backdrop-blur-sm" id="modal-overlay"></div>
        <div class="modal-panel relative bg-primary-50 dark:bg-primary-900 rounded-3xl max-w-lg w-full max-h-[90vh] overflow-y-auto shadow-2xl opacity-0 scale-95 transition-all duration-300 p-0">
            <button id="modal-close" class="absolute top-4 right-4 size-10 rounded-full bg-primary-950/10 hover:bg-primary-950/20 flex items-center justify-center transition-colors z-10 cursor-pointer">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-5 text-primary-950 dark:text-primary-50"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
            </button>
            <div class="p-6 sm:p-8">
                <div class="flex gap-6 max-sm:flex-col">
                    <div class="w-40 shrink-0 max-sm:w-full max-sm:max-w-[160px] max-sm:mx-auto">
                        <img id="modal-cover" src="" alt="" class="w-full aspect-[12/16] object-cover rounded-2xl shadow-md">
                    </div>
                    <div class="flex-1 min-w-0 text-left">
                        <h2 id="modal-title" class="text-h4 text-primary-950 dark:text-primary-50 mb-3"></h2>
                        <div class="space-y-2.5 text-sm font-body">
                            <div class="flex items-center gap-2">
                                <span class="text-neutral-400 dark:text-primary-400 w-20 shrink-0">Penulis</span>
                                <span id="modal-author" class="text-primary-800 dark:text-primary-200 font-medium"></span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="text-neutral-400 dark:text-primary-400 w-20 shrink-0">Kategori</span>
                                <span id="modal-category" class="text-xs px-2.5 py-1 bg-primary-200 dark:bg-primary-700 text-primary-800 dark:text-primary-200 rounded-full font-medium"></span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="text-neutral-400 dark:text-primary-400 w-20 shrink-0">Tahun</span>
                                <span id="modal-year" class="text-primary-950 dark:text-primary-50"></span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="text-neutral-400 dark:text-primary-400 w-20 shrink-0">Halaman</span>
                                <span id="modal-pages" class="text-primary-950 dark:text-primary-50"></span>
                            </div>
                        </div>
                        <hr class="border-neutral-300 dark:border-primary-700 my-4">
                        <h4 class="text-sm font-bold text-primary-950 dark:text-primary-50 mb-2">Sinopsis</h4>
                        <p id="modal-synopsis" class="text-body text-neutral-600 dark:text-primary-300 leading-relaxed"></p>
                    </div>
                </div>
                <a id="modal-read-btn" href="" class="mt-6 w-full bg-primary-800 hover:bg-primary-900 text-white rounded-xl text-btn-lg py-4 flex items-center justify-center gap-2 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25"/>
                    </svg>
                    Baca E-Book
                </a>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const modal = document.getElementById('ebook-modal');
        const overlay = document.getElementById('modal-overlay');
        const closeBtn = document.getElementById('modal-close');

        const mCover = document.getElementById('modal-cover');
        const mTitle = document.getElementById('modal-title');
        const mAuthor = document.getElementById('modal-author');
        const mCategory = document.getElementById('modal-category');
        const mYear = document.getElementById('modal-year');
        const mPages = document.getElementById('modal-pages');
        const mSynopsis = document.getElementById('modal-synopsis');
        const mReadBtn = document.getElementById('modal-read-btn');

        function openModal(card) {
            mCover.src = card.dataset.cover;
            mCover.alt = card.dataset.title;
            mTitle.textContent = card.dataset.title;
            mAuthor.textContent = card.dataset.author;
            mCategory.textContent = card.dataset.category;
            mYear.textContent = card.dataset.year;
            mPages.textContent = card.dataset.pages + ' halaman';
            mSynopsis.textContent = card.dataset.synopsis;
            mReadBtn.href = card.dataset.route;

            modal.classList.remove('opacity-0', 'invisible');
            modal.classList.add('active');
            document.body.classList.add('modal-open');
        }

        function closeModal() {
            modal.classList.remove('active');
            modal.classList.add('opacity-0', 'invisible');
            document.body.classList.remove('modal-open');
        }

        document.querySelectorAll('.ebook-card').forEach(card => {
            card.addEventListener('click', () => openModal(card));
        });

        closeBtn.addEventListener('click', closeModal);
        overlay.addEventListener('click', closeModal);
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && modal.classList.contains('active')) closeModal();
        });
    });
    </script>

</body>
</html>
