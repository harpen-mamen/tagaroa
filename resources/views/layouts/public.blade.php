<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="description" content="@yield('meta_description', 'Tagaroa adalah pers mahasiswa yang merawat fakta, gagasan, dan cerita dari kampus hingga Nusa Utara.')">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:site_name" content="Tagaroa">
    <meta property="og:title" content="@yield('title', 'Tagaroa')">
    <meta property="og:description" content="@yield('meta_description', 'Portal Pers Mahasiswa Tagaroa Politeknik Negeri Nusa Utara')">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    @stack('head')
    <title>@yield('title', 'Tagaroa') — Pers Mahasiswa</title>
    <style>
        :root{--navy:#0b2949;--blue:#17527f;--bright:#229fd0;--gold:#f4ba3a;--aqua:#72d3e4;--ink:#14202b;--muted:#637080;--paper:#f6f8fa}*{box-sizing:border-box}body{margin:0;color:var(--ink);font:16px/1.65 system-ui,-apple-system,sans-serif;background:#fff}a{color:inherit;text-decoration:none}a:focus-visible,button:focus-visible,input:focus-visible,textarea:focus-visible,select:focus-visible{outline:3px solid var(--aqua);outline-offset:3px}.wrap{width:min(1120px,calc(100% - 2rem));margin:auto}.top{background:#fffdf8;color:var(--navy);padding:.35rem 0;border-top:3px solid var(--gold)}.site-logo{display:inline-flex;align-items:center;max-width:100%;border-radius:.25rem}.site-logo img{display:block;width:clamp(180px,23vw,235px);max-width:100%;height:auto}.nav{background:var(--navy);border-bottom:3px solid var(--blue);color:#fff;position:sticky;top:0;z-index:5}.nav .wrap{display:flex;gap:1.5rem;overflow:auto}.nav a{position:relative;padding:.55rem .1rem;border-bottom:3px solid transparent;margin-bottom:-3px;font-weight:700;white-space:nowrap}.nav a:hover,.nav a[aria-current="page"]{color:#fff;border-bottom-color:var(--gold)}.nav a:focus-visible{outline-color:var(--gold)}main{min-height:65vh}.hero{background:linear-gradient(130deg,var(--navy),#125d83);color:#fff;padding:4rem 0}.hero h1{font:800 clamp(2.2rem,6vw,4.5rem)/1.05 Georgia,serif;max-width:850px;margin:.3rem 0 1rem}.eyebrow{text-transform:uppercase;letter-spacing:.14em;font-size:.75rem;font-weight:800;color:var(--aqua)}.hero .eyebrow{color:#8ee8ef}.section{padding:3rem 0}.section.alt{background:var(--paper)}.section-head{display:flex;justify-content:space-between;align-items:end;border-bottom:3px solid var(--accent,var(--navy));margin-bottom:1.25rem}.section h2{font:800 2rem Georgia,serif;margin:0 0 .6rem}.grid{display:grid;grid-template-columns:repeat(3,1fr);gap:1.25rem}.card{border-top:5px solid var(--accent,var(--blue));background:#fff;box-shadow:0 8px 28px #17324d12;padding:1.25rem}.card h3{font:750 1.3rem/1.3 Georgia,serif;margin:.4rem 0}.meta{color:var(--muted);font-size:.85rem}.empty{padding:2rem;background:#eef2f5;color:var(--muted);border-radius:.5rem}.article{width:min(760px,calc(100% - 2rem));margin:3rem auto}.article h1,.information-page h1{font:800 clamp(2.2rem,6vw,4rem)/1.1 Georgia,serif}.article .summary,.information-lead{font-size:1.23rem;color:#4c5b67}.article-body{font:18px/1.8 Georgia,serif}.media-item img{max-width:100%;height:auto}.media-item figcaption{font-size:.9rem;color:var(--muted)}.form{max-width:720px}.field{margin:1rem 0}.field label{display:block;font-weight:700;margin-bottom:.35rem}.field input,.field textarea,.field select{width:100%;padding:.8rem;border:1px solid #aab5bf;border-radius:.3rem;font:inherit}.btn{display:inline-block;background:var(--gold);color:#17202a;border:0;padding:.8rem 1.15rem;font-weight:800;border-radius:.25rem;cursor:pointer}.alert{padding:1rem;background:#d9f7e6;border-left:4px solid #198754}.errors{padding:1rem;background:#fde5e5;border-left:4px solid #b42318}.information-page{width:min(760px,calc(100% - 2rem));margin:4rem auto 5rem}.information-page h1{margin:.2rem 0 1rem}.information-page h2{font:800 1.45rem/1.2 Georgia,serif;margin:2.25rem 0 .55rem}.site-footer{background:#071d32;color:#d8e7f1;padding:0}.footer-main{display:grid;grid-template-columns:1.6fr repeat(3,1fr);gap:2rem;padding:3.5rem 0 2.5rem}.footer-brand{font:800 2rem/1 Georgia,serif;letter-spacing:.06em;color:#fff}.footer-description{max-width:28rem;margin:1rem 0 1.25rem;color:#b9cedd}.footer-main h2{margin:0 0 .8rem;color:#fff;font-size:.88rem;letter-spacing:.1em;text-transform:uppercase}.footer-main a{display:block;width:max-content;max-width:100%;margin:.45rem 0;color:#c7d9e7}.footer-main a:hover,.footer-main a:focus-visible{color:#fff;text-decoration:underline}.footer-pitch{font-weight:700;color:#fff}.footer-bottom{border-top:1px solid #ffffff25}.footer-bottom .wrap{display:flex;justify-content:space-between;gap:1rem;align-items:center;padding:1.1rem 0;font-size:.82rem;color:#a8c0d0}.footer-bottom nav{display:flex;flex-wrap:wrap;gap:.75rem 1.15rem}.footer-bottom a:hover{text-decoration:underline;color:#fff}@media(max-width:860px){.footer-main{grid-template-columns:repeat(2,1fr)}}@media(max-width:600px){.grid,.footer-main{grid-template-columns:1fr}.hero{padding:2.5rem 0}.footer-main{gap:1.5rem;padding:2.5rem 0 2rem}.footer-bottom .wrap{display:block}.footer-bottom nav{margin-top:.5rem}}
    </style>
    <link rel="stylesheet" href="/css/sections.css?v={{ filemtime(public_path('css/sections.css')) }}">
</head>
<body>
    <header class="top">
        <div class="wrap masthead">
            <div class="masthead-brand"><a class="site-logo" href="{{ route('home') }}" aria-label="Tagaroa — Beranda"><img src="/images/logo-tagaroa-horizontal.png" alt="Tagaroa, Pers Mahasiswa Polnustar" width="2000" height="604"></a><p class="masthead-tagline">UPDATE BERITA KAMPUS DAN NUSA UTARA</p></div>
            <div class="masthead-actions"><a class="masthead-action masthead-search" href="{{ route('search') }}" aria-label="Cari tulisan di Tagaroa"><span aria-hidden="true">⌕</span></a><a class="masthead-submit" href="{{ route('submissions.create') }}">KIRIM TULISAN</a></div>
        </div>
        <div class="topline"><div class="wrap top-line-inner"><span class="top-date">{{ now()->timezone('Asia/Makassar')->locale('id')->translatedFormat('l, d F Y') }}</span><span class="top-region">Nusa Utara · WITA</span><nav class="top-links" aria-label="Tautan informasi"><a href="{{ route('information', 'tentang') }}">Tentang</a><a href="{{ route('information', 'redaksi') }}">Redaksi</a><a href="{{ route('information', 'pedoman-media-siber') }}">Pedoman Media Siber</a><a href="{{ route('information', 'kontak') }}">Kontak</a></nav></div></div>
        <div class="bmkg-strip" data-device-weather data-weather-endpoint="{{ route('weather.local') }}">
            <div class="wrap">
                <span class="bmkg-weather-status">Izinkan lokasi untuk menampilkan cuaca setempat</span>
                <a class="bmkg-weather" data-weather-content href="https://data.bmkg.go.id/prakiraan-cuaca/" target="_blank" rel="noopener noreferrer" aria-label="Prakiraan cuaca BMKG" hidden>
                    <span class="bmkg-weather-city" data-weather-city></span>
                    <svg class="bmkg-weather-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M7.5 18h9.2a3.8 3.8 0 0 0 .5-7.6A5.7 5.7 0 0 0 6.3 9.2 4.4 4.4 0 0 0 7.5 18Z" /></svg>
                    <strong data-weather-temp></strong>
                    <span class="bmkg-weather-condition" data-weather-condition></span>
                    <small data-weather-source></small>
                </a>
            </div>
        </div>
    </header>
    <div class="utility-bar"><div class="wrap"><a href="{{ route('world') }}">Berita Dunia</a><span aria-hidden="true"> · </span><a href="{{ route('search') }}" aria-label="Cari tulisan di Tagaroa">Cari tulisan <span aria-hidden="true">⌕</span></a></div></div>
    <nav class="nav" aria-label="Rubrik utama">
        <div class="wrap">
            <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="primary-navigation"><span class="nav-toggle-bars" aria-hidden="true"><i></i><i></i><i></i></span><span class="nav-toggle-label">Menu</span></button>
            <div class="nav-menu" id="primary-navigation">
                <div class="mobile-nav-header">
                    <div><span class="mobile-nav-kicker">Navigasi Tagaroa</span><h2>Mau baca apa?</h2></div>
                    <button class="mobile-nav-close" type="button" aria-label="Tutup menu"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18" /></svg></button>
                </div>
                <a class="mobile-nav-search" href="{{ route('search') }}"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.5" /><path d="m16 16 4.5 4.5" /></svg><span>Cari berita dan topik</span><svg class="mobile-nav-search-arrow" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h13M13 6l6 6-6 6" /></svg></a>
                <div class="mobile-nav-grid">
                <a class="mobile-nav-card" href="{{ route('home') }}" @if (request()->routeIs('home')) aria-current="page" @endif><span class="mobile-nav-card-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m4 10 8-6 8 6v10H4V10Z" /><path d="M9 20v-6h6v6" /></svg></span><span>Beranda</span></a>
                @foreach ([['Kampus', 'kampus'], ['Nusa Utara', 'nusa-utara'], ['Suara', 'suara'], ['Sosok', 'sosok'], ['Lensa', 'lensa']] as [$name, $slug])
                    <div class="nav-item nav-dropdown" data-nav-dropdown>
                        <div class="nav-parent">
                            <a class="mobile-nav-card" href="{{ route('category', $slug) }}" @if (request()->is('rubrik/'.$slug) || request()->is('rubrik/'.$slug.'/*')) aria-current="page" @endif><span class="mobile-nav-card-icon">
                                @if ($slug === 'kampus')<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 20V8l8-4 8 4v12M8 20v-6h3v6m4 0v-6h3v6M3 20h18" /></svg>
                                @elseif ($slug === 'nusa-utara')<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="8.5" /><path d="M3.8 9h16.4M3.8 15h16.4M12 3.5c2 2.3 3 5.1 3 8.5s-1 6.2-3 8.5c-2-2.3-3-5.1-3-8.5s1-6.2 3-8.5Z" /></svg>
                                @elseif ($slug === 'suara')<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 5h14v10H9l-4 4V5Z" /><path d="M8 9h8M8 12h5" /></svg>
                                @elseif ($slug === 'sosok')<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="3.2" /><path d="M5.5 20c.4-3.5 2.5-5.3 6.5-5.3s6.1 1.8 6.5 5.3" /></svg>
                                @else<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="6" width="16" height="12" rx="2" /><circle cx="12" cy="12" r="3.2" /><path d="M7 6 8.2 4h3.1l1.2 2M17 9h.1" /></svg>@endif
                            </span><span>{{ $name }}</span></a>
                            <button class="nav-dropdown-toggle" type="button" aria-expanded="false" aria-controls="nav-submenu-{{ $slug }}" aria-label="Pilih subrubrik {{ $name }}"><svg class="nav-chevron" viewBox="0 0 16 16" aria-hidden="true" focusable="false"><path d="m4 6 4 4 4-4" /></svg></button>
                        </div>
                        <div class="nav-submenu" id="nav-submenu-{{ $slug }}" aria-label="Subrubrik {{ $name }}">
                            @foreach (config("editorial_sections.$slug", []) as $section)
                                <a href="{{ route('category.section', [$slug, $section['slug']]) }}" @if (request()->is('rubrik/'.$slug.'/'.$section['slug'])) aria-current="page" @endif>{{ $section['name'] }}</a>
                            @endforeach
                        </div>
                    </div>
                @endforeach
                <a class="mobile-nav-card" href="{{ route('world') }}" @if (request()->routeIs('world')) aria-current="page" @endif><span class="mobile-nav-card-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="8.5" /><path d="M3.8 12h16.4M12 3.5c2 2.3 3 5.1 3 8.5s-1 6.2-3 8.5c-2-2.3-3-5.1-3-8.5s1-6.2 3-8.5Z" /></svg></span><span>Berita Dunia</span></a>
                </div>
            </div>
        </div>
    </nav>
    <div class="news-ticker" role="region" aria-label="Berita terbaru">
        <div class="wrap news-ticker-inner">
            <span class="ticker-label">TERKINI</span>
            <div class="ticker-viewport">
                <div class="ticker-track">
                    @forelse($tickerArticles as $tickerArticle)
                        <a href="{{ route('article', $tickerArticle->slug) }}">{{ $tickerArticle->publishedRevision->title }} <small>{{ $tickerArticle->category->name }}</small></a><i aria-hidden="true">•</i>
                    @empty
                        <span>Berita, gagasan, dan cerita dari kampus hingga Nusa Utara</span><i aria-hidden="true">•</i>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
    <main>@yield('content') @if(isset($article) && $article->corrections->isNotEmpty())<section class="article article-corrections" aria-label="Koreksi artikel"><h2>Koreksi</h2>@foreach($article->corrections as $correction)<p><strong>{{ $correction->correction_type === 'major' ? 'Koreksi mayor' : 'Koreksi minor' }}</strong> · {{ $correction->published_at->timezone('Asia/Makassar')->translatedFormat('d F Y, H.i') }} WITA<br>{{ $correction->note }}</p>@endforeach</section>@endif</main>
    <footer class="site-footer">
        <div class="wrap footer-main">
            <nav class="footer-socials footer-socials-global" aria-label="Media sosial Tagaroa"><a class="footer-social footer-social-facebook" href="https://www.facebook.com/tagaroa" target="_blank" rel="noopener noreferrer" aria-label="Facebook Tagaroa"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M13.4 21v-7h2.4l.4-2.8h-2.8V9.4c0-.8.3-1.4 1.4-1.4h1.5V5.5c-.3 0-1.2-.1-2.2-.1-2.2 0-3.7 1.3-3.7 3.8v2H8v2.8h2.4v7h3Z" /></svg></a><a class="footer-social footer-social-whatsapp" href="https://wa.me/?text={{ urlencode('Halo Tagaroa') }}" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp Tagaroa"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3.5a8.5 8.5 0 0 0-7.3 12.9L3.5 20.5l4.3-1.1A8.5 8.5 0 1 0 12 3.5Z" /><path d="M9.1 8.4c.2-.3.4-.3.7-.3h.5c.2 0 .4.1.5.4l.7 1.7c.1.2.1.4-.1.6l-.5.6c.5 1 1.3 1.7 2.3 2.2l.6-.6c.2-.2.4-.2.6-.1l1.7.8c.3.1.4.3.3.6-.2.9-.9 1.5-1.8 1.5-1.1 0-2.9-.9-4.2-2.1-1.2-1.2-2.1-2.9-2.1-4.1 0-.5.2-.9.6-1.2Z" /></svg></a><a class="footer-social footer-social-instagram" href="https://www.instagram.com/tagaroa" target="_blank" rel="noopener noreferrer" aria-label="Instagram Tagaroa"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="4" width="16" height="16" rx="4" /><circle cx="12" cy="12" r="3.5" /><circle cx="17.4" cy="6.7" r=".8" class="social-dot" /></svg></a></nav>
            <section><a class="footer-brand" href="{{ route('home') }}" aria-label="Tagaroa — Beranda"><span class="footer-brand-t">T</span>AGAROA</a><p class="footer-description">Pers mahasiswa yang merawat fakta, gagasan, dan cerita dari Nusa Utara.</p><a class="footer-pitch" href="{{ route('submissions.create') }}">Kirim tulisan ke redaksi →</a></section>
            <section><h2>Rubrik</h2>@foreach ([['Kampus', 'kampus'], ['Nusa Utara', 'nusa-utara'], ['Suara', 'suara'], ['Sosok', 'sosok'], ['Lensa', 'lensa']] as [$name, $slug])<a href="{{ route('category', $slug) }}">{{ $name }}</a>@endforeach<a href="{{ route('world') }}">Berita Dunia</a></section>
            <section><h2>Redaksi</h2><a href="{{ route('information', 'tentang') }}">Tentang Kami</a><a href="{{ route('information', 'redaksi') }}">Redaksi</a><a href="{{ route('information', 'kontak') }}">Kontak</a><a href="{{ route('editions') }}">Edisi Khusus</a><a href="{{ route('submissions.create') }}">Kirim Tulisan</a></section>
            <section><h2>Standar Jurnalistik</h2><a href="{{ route('information', 'pedoman-media-siber') }}">Pedoman Media Siber</a><a href="{{ route('information', 'kode-etik-jurnalistik') }}">Kode Etik Jurnalistik</a><a href="{{ route('information', 'hak-jawab-koreksi') }}">Hak Jawab &amp; Koreksi</a><a href="{{ route('information', 'kebijakan-privasi') }}">Kebijakan Privasi</a></section>
        </div>
        <div class="footer-bottom"><div class="wrap"><span>© {{ now()->year }} Tagaroa. Seluruh hak cipta dilindungi.</span><nav aria-label="Tautan kebijakan"><a href="{{ route('information', 'syarat-ketentuan') }}">Syarat &amp; Ketentuan</a><a href="{{ route('information', 'disclaimer') }}">Disclaimer</a></nav></div></div>
    </footer>
    <script>
        (() => {
            const nav = document.querySelector('.nav');
            const toggle = document.querySelector('.nav-toggle');
            const closeButton = document.querySelector('.mobile-nav-close');
            if (!nav || !toggle) return;
            const closeMenu = () => {
                nav.classList.remove('is-open');
                toggle.setAttribute('aria-expanded', 'false');
            };
            toggle.addEventListener('click', () => {
                const isOpen = nav.classList.toggle('is-open');
                toggle.setAttribute('aria-expanded', String(isOpen));
            });
            closeButton?.addEventListener('click', closeMenu);
            nav.querySelectorAll('.nav-menu a').forEach((link) => link.addEventListener('click', closeMenu));
            document.addEventListener('click', (event) => {
                if (!nav.contains(event.target)) closeMenu();
            });
            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') closeMenu();
            });
            window.addEventListener('resize', () => {
                if (window.innerWidth > 760) closeMenu();
            });
        })();
    </script>
    <script>
        (() => {
            const dropdowns = Array.from(document.querySelectorAll('[data-nav-dropdown]'));
            const closeDropdowns = (except = null) => dropdowns.forEach((dropdown) => {
                if (dropdown !== except) {
                    dropdown.classList.remove('is-open');
                    dropdown.querySelector('.nav-dropdown-toggle')?.setAttribute('aria-expanded', 'false');
                }
            });
            dropdowns.forEach((dropdown) => {
                const toggle = dropdown.querySelector('.nav-dropdown-toggle');
                toggle?.addEventListener('click', (event) => {
                    event.stopPropagation();
                    const isOpen = dropdown.classList.toggle('is-open');
                    closeDropdowns(isOpen ? dropdown : null);
                    toggle.setAttribute('aria-expanded', String(isOpen));
                });
            });
            document.addEventListener('click', () => closeDropdowns());
            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') closeDropdowns();
            });
        })();
    </script>
    <script>
        (() => {
            const slider = document.querySelector('.mobile-news-carousel');
            if (!slider) return;
            const slides = Array.from(slider.children);
            const mobile = window.matchMedia('(max-width: 760px)');
            const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
            let index = 0;
            let timer;
            const stop = () => window.clearInterval(timer);
            const start = () => {
                stop();
                if (!mobile.matches || reducedMotion.matches || slides.length < 2) return;
                timer = window.setInterval(() => {
                    index = (index + 1) % slides.length;
                    slider.scrollTo({ left: slides[index].offsetLeft - slider.offsetLeft, behavior: 'smooth' });
                }, 4800);
            };
            slider.addEventListener('pointerenter', stop);
            slider.addEventListener('pointerleave', start);
            slider.addEventListener('touchstart', stop, { passive: true });
            slider.addEventListener('touchend', () => window.setTimeout(start, 1200), { passive: true });
            window.addEventListener('resize', start);
            start();
        })();
    </script>
    <script>
        (() => {
            const widget = document.querySelector('[data-device-weather]');
            if (!widget) return;

            const status = widget.querySelector('.bmkg-weather-status');
            const content = widget.querySelector('[data-weather-content]');
            const endpoint = widget.dataset.weatherEndpoint;

            const showWeather = (weather) => {
                widget.querySelector('[data-weather-city]').textContent = weather.place
                    ? `${weather.city} · ${weather.place}`
                    : weather.city;
                widget.querySelector('[data-weather-temp]').textContent = `${weather.min}° / ${weather.max}°`;
                widget.querySelector('[data-weather-condition]').textContent = weather.condition;
                widget.querySelector('[data-weather-source]').textContent = `Prakiraan BMKG ${weather.time} WIB`;
                content.hidden = false;
                status.hidden = true;
            };

            if (!navigator.geolocation) {
                status.textContent = 'Lokasi perangkat tidak didukung browser ini';
                return;
            }

            navigator.geolocation.getCurrentPosition(async ({ coords }) => {
                try {
                    const query = new URLSearchParams({ lat: coords.latitude, lon: coords.longitude });
                    const response = await fetch(`${endpoint}?${query}`, {
                        headers: { Accept: 'application/json' },
                    });
                    if (!response.ok) throw new Error('weather request failed');

                    const weather = await response.json();
                    if (!weather.city || weather.min === null || weather.max === null) {
                        throw new Error('weather data unavailable');
                    }
                    showWeather(weather);
                } catch {
                    status.textContent = 'Cuaca BMKG setempat belum tersedia';
                }
            }, () => {
                status.textContent = 'Izinkan lokasi untuk melihat cuaca BMKG setempat';
            }, {
                enableHighAccuracy: false,
                maximumAge: 1800000,
                timeout: 8000,
            });
        })();
    </script>
    @stack('scripts')
</body>
</html>
