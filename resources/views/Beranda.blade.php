<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
         @include('partials.tabicon')
    <title>Amma Science Kids</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased text-gray-700 relative">

    <header class="sticky top-0 z-50 border-b border-white/20 shadow-md"
            style="background: rgba(12,65,133,0.95); backdrop-filter: blur(6px);">
        <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-10 py-2.5 sm:py-3 flex items-center justify-between">
            <a href="/" class="flex items-center gap-3 shrink-0">
                <img src="{{ asset('img/Logo.png') }}"
                     alt="Amma Science Kids Logo"
                     class="h-11 w-11 sm:h-[56px] sm:w-[56px] object-contain rounded" />
            </a>

            <nav class="hidden lg:flex items-center gap-1 text-sm font-medium">
                <a href="/" class="px-3 py-2 rounded-lg text-[#fc6c29] tracking-[0.05em] transition">Beranda</a>
                <a href="/tentang" class="px-3 py-2 rounded-lg text-white tracking-[0.05em] hover:text-[#fc6c29] transition leading-tight">Tentang</a>
                <a href="/program" class="px-3 py-2 rounded-lg text-white tracking-[0.05em] hover:text-[#fc6c29] transition">Program</a>
                <a href="/artikel" class="px-3 py-2 rounded-lg text-white tracking-[0.05em] hover:text-[#fc6c29] transition">Artikel</a>
                <a href="/galeri" class="px-3 py-2 rounded-lg text-white tracking-[0.05em] hover:text-[#fc6c29] transition">Galeri</a>
                <a href="/kontak" class="px-3 py-2 rounded-lg text-white tracking-[0.05em] hover:text-[#fc6c29] transition">Kontak</a>
            </nav>

            <div class="flex items-center gap-1.5 sm:gap-4">
                <button type="button" class="lg:hidden flex h-11 w-11 items-center justify-center rounded-lg text-white transition hover:bg-white/10" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="mobile-navigation" data-mobile-menu-toggle>
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
                @auth
                    <a href="{{ route('purchase-history.index') }}" class="hidden lg:inline-flex items-center rounded-full border border-white/50 px-3 py-2 text-xs sm:text-sm font-semibold text-white tracking-wide hover:bg-white/10 hover:text-[#fc6c29] transition">Riwayat Pembelian</a>
                @endauth
                <button class="hidden sm:flex items-center justify-center w-9 h-9 rounded-full text-white hover:text-[#fc6c29] transition" aria-label="Keranjang">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </button>
                @auth
                    <form method="POST" action="{{ route('logout') }}" class="flex">
                        @csrf
                        <button type="submit" class="px-2 sm:px-4 py-2 text-xs sm:text-sm whitespace-nowrap text-white tracking-[0.05em] transition hover:text-[#fc6c29]">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="flex items-center justify-center px-2 sm:px-4 py-2 text-xs sm:text-sm whitespace-nowrap text-white tracking-[0.05em] hover:text-[#fc6c29] transition">Masuk</a>
                @endauth
                <a href="{{ route('cart.index') }}" class="bg-[#e95605] hover:bg-[#cc4a0f] text-white text-xs sm:text-sm tracking-[0.05em] px-3 sm:px-6 py-2.5 rounded-full font-medium transition shadow-sm leading-tight text-center whitespace-nowrap">
                    <span class="sm:hidden">Pesan</span><span class="hidden sm:inline">Pesan<br>Sekarang</span>
                </a>
            </div>
        </div>
        <nav id="mobile-navigation" class="hidden lg:hidden border-t border-white/10 px-6 py-3" aria-label="Navigasi mobile" data-mobile-menu>
            <div class="mx-auto flex max-w-7xl flex-col gap-1 text-sm font-medium">
                <a href="/" class="rounded-lg px-3 py-2 text-[#fc6c29]">Beranda</a>
                <a href="/tentang" class="rounded-lg px-3 py-2 text-white hover:text-[#fc6c29]">Tentang</a>
                <a href="/program" class="rounded-lg px-3 py-2 text-white hover:text-[#fc6c29]">Program</a>
                <a href="/artikel" class="rounded-lg px-3 py-2 text-white hover:text-[#fc6c29]">Artikel</a>
                <a href="/galeri" class="rounded-lg px-3 py-2 text-white hover:text-[#fc6c29]">Galeri</a>
                <a href="/kontak" class="rounded-lg px-3 py-2 text-white hover:text-[#fc6c29]">Kontak</a>
                @auth
                    <a href="{{ route('purchase-history.index') }}" class="rounded-lg px-3 py-2 text-white hover:text-[#fc6c29]">Riwayat Pembelian</a>
                @endauth
            </div>
        </nav>
    </header>

    <main class="home-doodle w-full pt-12 pb-24">
        <div class="max-w-7xl mx-auto px-6 md:px-12">
        
        <section class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center min-h-[80vh]">
            <div class="flex flex-col items-start gap-6">
                <div class="bg-mint-light text-teal-800 px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider border border-mint flex items-center gap-2 shadow-sm">
                    🧪 Sains Seasyik Bermain
                </div>
                
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-black font-display text-navy leading-[1.1]">
                    Belajar Menjelajahi Ciptaan Allah bersama 
                    <span class="block mt-2">
                        <span class="text-outline text-4xl sm:text-5xl md:text-7xl tracking-wide">Amma Science</span>
                        <span class="text-4xl sm:text-5xl md:text-7xl"><span class="text-orange">K</span><span class="text-blue-500">i</span><span class="text-yellow">D</span><span class="text-mint">S</span></span>
                    </span>
                </h1>

                <p class="text-lg md:text-xl text-gray-600 max-w-lg leading-relaxed">
                    Amma Science Kids menghadirkan pengalaman belajar berbasis permainan, petualangan, dan eksperimen otentik untuk menumbuhkan rasa ingin tahu alamiah anak.
                </p>

                <div class="flex flex-wrap items-center gap-4 mt-2">
                    <a href="{{ route('program') }}" class="bg-orange hover:bg-orange-dark text-white px-8 py-3.5 rounded-full font-bold transition shadow-lg shadow-orange/30 flex items-center gap-2">
                        Jelajahi Program <span class="text-xl">→</span>
                    </a>
                    <a href="{{ route('tentang') }}" class="border-2 border-navy text-navy hover:bg-navy hover:text-white px-8 py-3.5 rounded-full font-bold transition">
                        Kenali AMMA
                    </a>
                </div>
            </div>

            <div class="relative mx-auto mt-10 w-full max-w-[337.5px] lg:ml-auto lg:mt-0" style="width: min(337.5px, calc(100vw - 3rem));">
                <div class="absolute inset-0 bg-mint-light rounded-[3rem] transform translate-x-4 translate-y-4 shadow-xl border border-mint/20"></div>
                
                @php
                    /** @var \Illuminate\Filesystem\FilesystemAdapter $publicStorage */
                    $publicStorage = Storage::disk('public');
                    $homepageVideoUrl = $homepageVideo && $publicStorage->exists($homepageVideo->video_path)
                        ? $publicStorage->url($homepageVideo->video_path)
                        : (file_exists(public_path('videos/homepage.mp4')) ? asset('videos/homepage.mp4') : null);
                @endphp

                @if ($homepageVideoUrl)
                    <video class="relative z-10 block aspect-[9/16] h-[600px] w-full rounded-[3rem] border-4 border-white bg-black object-contain shadow-md" style="height: min(600px, calc((100vw - 3rem) * 16 / 9));" controls playsinline preload="metadata" poster="{{ asset('img/Kids1.png') }}" aria-label="Video Amma Science Kids">
                        <source src="{{ $homepageVideoUrl }}">
                        Browser Anda tidak mendukung pemutaran video.
                    </video>
                @else
                    <img src="{{ asset('img/Kids1.png') }}"
                         alt="Anak belajar sains"
                         class="relative z-10 w-full h-[500px] object-cover rounded-[3rem] shadow-md border-4 border-white" />
                @endif
                
                <div class="absolute -bottom-6 -left-6 md:-left-12 z-20 bg-white rounded-2xl p-4 shadow-xl border border-gray-100 flex items-center gap-4 hover:-translate-y-1 transition duration-300">
        </section>

        <section class="mt-32 bg-white rounded-[2rem] p-6 md:p-8 shadow-sm" id="program">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10">
                <div class="max-w-xl">
                    <div class="text-mint font-bold flex items-center gap-2 mb-3">
                        <span class="bg-mint-light p-1.5 rounded-md">🌱</span> Program Unggulan
                    </div>
                    <p class="text-gray-600 text-lg">
                        Kurikulum yang dirancang khusus sesuai dengan fitrah dan tahapan usia anak, menghadirkan pembelajaran yang membumi dan nyata.
                    </p>
                </div>
                <a href="{{ route('program') }}" class="text-mint font-bold hover:underline whitespace-nowrap">Lihat Semua Program →</a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                @if ($featuredArticle)
                    <a href="{{ route('artikel.detail', $featuredArticle->slug) }}" class="lg:col-span-7 bg-purple-soft border-[4px] border-[#FBCFB6] rounded-[2rem] overflow-hidden flex flex-col hover:shadow-2xl transition duration-300">
                        <div class="relative h-64 md:h-80 bg-gray-200 p-4">
                            <div class="absolute top-6 left-6 z-10 bg-cyan-200 text-cyan-900 text-xs font-black px-3 py-1 uppercase rounded-md tracking-wider border-2 border-cyan-800">
                                {{ $featuredArticle->category?->name ?? 'Artikel Pilihan' }}
                            </div>
                            <img src="{{ $featuredArticle->image ? asset('storage/' . $featuredArticle->image) : asset('img/Kids1.png') }}"
                                 alt="{{ $featuredArticle->title }}"
                                 class="w-full h-full object-cover rounded-2xl border-[3px] border-navy" />
                        </div>
                        <div class="p-8 flex-1 flex flex-col justify-between">
                            <div>
                                <h3 class="text-2xl md:text-3xl font-display font-black text-navy mb-4 break-words">{{ $featuredArticle->title }}</h3>
                                <p class="text-gray-700 leading-relaxed mb-6">
                                    {{ \Illuminate\Support\Str::limit(strip_tags((string) $featuredArticle->content), 180) }}
                                </p>
                            </div>
                            <div class="flex items-center justify-between pt-6 border-t border-purple-300">
                                <span class="text-sm font-bold text-gray-600">
                                    {{ optional($featuredArticle->published_at ?? $featuredArticle->created_at)->translatedFormat('d M Y') }}
                                </span>
                                <span class="text-mint font-bold">Baca Artikel →</span>
                            </div>
                        </div>
                    </a>
                @else
                    <div class="lg:col-span-7 bg-purple-soft border-[4px] border-[#FBCFB6] rounded-[2rem] p-8 flex items-center">
                        <p class="text-gray-700">Artikel pilihan akan segera hadir.</p>
                    </div>
                @endif

                <div class="lg:col-span-5 flex flex-col gap-6">
                    @php
                        $programCardColors = ['bg-orange', 'bg-yellow'];
                    @endphp
                    @forelse ($featuredPrograms as $index => $program)
                        <a href="{{ route('program.detail', $program->slug) }}" class="{{ $programCardColors[$index % count($programCardColors)] }} border-[3px] border-navy rounded-[1.5rem] p-5 flex gap-5 items-center shadow-[4px_4px_0px_#0F1C35] hover:translate-x-1 hover:-translate-y-1 transition duration-300">
                            <img src="{{ $program->image ? asset('storage/' . $program->image) : asset('img/Kids1.png') }}"
                                 class="w-24 h-24 object-cover rounded-xl border-2 border-navy bg-white shrink-0" alt="{{ $program->title }}">
                            <div class="text-navy min-w-0 break-words">
                                <h4 class="font-black font-display text-xl mb-1">{{ $program->title }}</h4>
                                <p class="text-sm font-medium leading-tight mb-2 opacity-90">{{ \Illuminate\Support\Str::limit($program->description ?: 'Temukan pengalaman belajar sains seru untuk anak.', 100) }}</p>
                                <span class="text-xs font-bold bg-white/30 px-2 py-1 rounded">📅 {{ $program->target_age ?: 'Program Sains' }}</span>
                                @if ($program->start_date && $program->end_date)
                                    <span class="block text-xs font-bold mt-2">Periode {{ $program->start_date->format('d/m/Y') }} - {{ $program->end_date->format('d/m/Y') }}</span>
                                @endif
                            </div>
                        </a>
                    @empty
                        <div class="bg-orange border-[3px] border-navy rounded-[1.5rem] p-5 text-navy">
                            Program unggulan akan segera hadir.
                        </div>
                    @endforelse

                    <div class="bg-green-neon border-[3px] border-dashed border-navy rounded-[1.5rem] p-8 flex flex-col items-center text-center mt-2 flex-1 justify-center">
                        <div class="bg-mint p-3 rounded-full text-white text-xl border-2 border-navy mb-4">
                            💬
                        </div>
                        <h4 class="font-bold text-navy mb-2">Punya minat khusus?</h4>
                        <p class="text-sm font-medium text-navy/80 mb-6">Konsultasikan kurikulum yang tepat untuk anak Anda.</p>
                        <a href="{{ route('kontak') }}" class="bg-yellow border-2 border-navy px-6 py-2 rounded-full font-bold text-navy hover:bg-orange transition shadow-[2px_2px_0px_#0F1C35]">
                            Hubungi Fasilitator
                        </a>
                    </div>

                </div>
            </div>
        </section>

        </div>
    </main>

    @include('partials.footer')
</body>
</html>
