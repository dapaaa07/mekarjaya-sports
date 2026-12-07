<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Mekar Jaya Football Academy (MJFA) - New Era & Mini Soccer Subang')</title>
    <meta name="description" content="Website Resmi Mekar Jaya Football Academy (MJFA) New Era & Mekar Jaya Mini Soccer Subang. Good Character, Good Footballer.">

    <!-- Favicon -->
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo-mekarjaya.jpg') }}">
    <link rel="shortcut icon" href="{{ asset('images/logo-mekarjaya.jpg') }}">

    <!-- Typography: Helvetica + JetBrains Mono per De Stijl Abstrato -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;700&display=swap" rel="stylesheet">

    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#FFFFFF] text-[#111111] font-sans antialiased flex flex-col min-h-[100dvh]">

    <!-- Top Announcement Bar (Mondrian Dark Strip) -->
    <div class="bg-[#111111] text-[#FFFFFF] py-2.5 text-xs border-b-2 border-[#111111] dark-surface">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 flex flex-col sm:flex-row justify-between items-center gap-2">
            <div class="flex items-center gap-2.5 flex-wrap justify-center sm:justify-start">
                <span class="bg-[#FFD700] text-[#111111] px-2.5 py-0.5 border border-[#FFFFFF] text-xs font-mono font-bold tracking-tight uppercase">NEW ERA</span>
                <span class="text-[#FFFFFF] text-xs font-normal">Mekar Jaya Football Academy — Pendaftaran Siswa Baru Angkatan {{ date('Y') }} Dibuka</span>
            </div>
            <div class="flex flex-wrap items-center justify-center sm:justify-end gap-x-4 gap-y-1 text-xs text-[#D4D4D4]">
                <span class="whitespace-nowrap"><i class="fa-solid fa-location-dot text-[#FFD700] mr-1" aria-hidden="true"></i> Mini Soccer MJ &amp; Lapang Veteran Dangdeur Subang</span>
                <span class="hidden md:inline text-[#525252]" aria-hidden="true">|</span>
                <a href="https://wa.me/6285133463626" target="_blank" class="whitespace-nowrap hover:text-[#FFD700] font-mono font-medium underline underline-offset-2 transition-colors">
                    <i class="fa-brands fa-whatsapp text-[#FFD700] mr-1" aria-hidden="true"></i> 0851-3346-3626
                </a>
            </div>
        </div>
    </div>

    <!-- Main Navigation Bar (De Stijl Structural Canvas, z-index 100) -->
    <header class="sticky top-0 z-[100] bg-[#FFFFFF] border-b-2 border-[#111111]">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6">
            <div class="flex justify-between items-center min-h-[4.5rem] gap-4">

                <!-- Brand Logo (With Preserved Secret Admin Multi-Click Trigger) -->
                <a href="{{ route('home') }}" id="secret-logo-trigger" class="flex items-center gap-3 group select-none min-h-[44px]">
                    <img src="{{ asset('images/logo-mekarjaya.jpg') }}" alt="Mekar Jaya Sports Logo" class="h-11 w-11 object-cover border-2 border-[#111111]">
                    <div class="hidden sm:block">
                        <span class="font-bold text-base text-[#111111] tracking-tight block leading-tight">MEKARJAYA<span class="text-[#C83600]">.SPORTS</span></span>
                        <span class="text-[11px] font-mono font-bold text-[#525252] tracking-wider uppercase block">SUBANG ACADEMY</span>
                    </div>
                </a>

                <!-- Desktop Navigation Links -->
                <nav aria-label="Navigasi Utama" id="desktop-navbar" class="hidden lg:flex items-center gap-5 xl:gap-6 text-sm font-medium text-[#111111]">
                    <a href="{{ route('home') }}" data-nav="beranda" class="nav-link py-2 px-1 border-b-2 transition-colors {{ request()->routeIs('home') ? 'border-[#FF4500] font-bold text-[#111111]' : 'border-transparent font-medium text-[#111111] hover:border-[#111111]' }}">Beranda</a>
                    <a href="{{ route('home') }}#program" data-nav="program" class="nav-link py-2 px-1 border-b-2 border-transparent font-medium text-[#111111] hover:border-[#111111] transition-colors">Program KU</a>
                    <a href="{{ route('home') }}#mini-soccer" data-nav="mini-soccer" class="nav-link py-2 px-1 border-b-2 border-transparent font-medium text-[#111111] hover:border-[#111111] transition-colors">Mini Soccer</a>
                    <a href="{{ route('home') }}#pelatih" data-nav="pelatih" class="nav-link py-2 px-1 border-b-2 border-transparent font-medium text-[#111111] hover:border-[#111111] transition-colors">Tim Pelatih</a>
                    <a href="{{ route('home') }}#faq" data-nav="faq" class="nav-link py-2 px-1 border-b-2 border-transparent font-medium text-[#111111] hover:border-[#111111] transition-colors">FAQ</a>
                    <a href="{{ route('parent.portal') }}" data-nav="portal" class="nav-link min-h-[40px] px-3.5 py-1.5 border-2 {{ request()->routeIs('parent.portal') ? 'bg-[#FF8C00] text-[#111111] border-[#111111] font-bold shadow-[2px_2px_0px_#111111]' : 'border-[#111111] bg-[#FFFACD] text-[#111111] hover:bg-[#FFD700] font-bold shadow-[2px_2px_0px_#111111]' }} transition-all inline-flex items-center gap-2 text-xs uppercase tracking-wider">
                        <i class="fa-solid fa-id-card text-xs {{ request()->routeIs('parent.portal') ? 'text-[#FFD700]' : 'text-[#C83600]' }}" aria-hidden="true"></i>
                        <span>Portal Orang Tua</span>
                    </a>
                </nav>

                <!-- Action CTA & Mobile Toggle -->
                <div class="flex items-center gap-2.5">
                    <a href="{{ route('home') }}#pendaftaran" id="nav-cta-pendaftaran" class="hidden sm:inline-flex btn-yellow text-xs sm:text-sm py-2.5 px-4">
                        <i class="fa-solid fa-user-plus text-xs" aria-hidden="true"></i> Daftar Siswa
                    </a>

                    <button type="button" id="mobile-menu-btn" aria-expanded="false" aria-controls="mobile-menu"
                            class="lg:hidden min-w-[44px] min-h-[44px] px-3 border-2 border-[#111111] bg-white hover:bg-[#FFD700] text-[#111111] font-bold text-xs uppercase tracking-wider inline-flex items-center justify-center gap-2 transition-colors cursor-pointer">
                        <i class="fa-solid fa-bars text-base" aria-hidden="true"></i>
                        <span>Menu</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Drawer Menu -->
        <nav id="mobile-menu" aria-label="Menu Mobile" class="hidden lg:hidden border-t-2 border-[#111111] bg-white px-4 pt-3 pb-6 space-y-2">
            <a href="{{ route('home') }}" data-nav="beranda" class="mobile-nav-link flex items-center min-h-[44px] px-3 py-2 {{ request()->routeIs('home') ? 'border-2 border-[#111111] bg-[#111111] text-[#FFD700] font-bold' : 'border border-[#111111] bg-white hover:bg-[#FFFACD] text-[#111111] font-medium' }} text-sm transition-colors">Beranda</a>
            <a href="{{ route('home') }}#program" data-nav="program" class="mobile-nav-link flex items-center min-h-[44px] px-3 py-2 border border-[#111111] bg-white hover:bg-[#FFFACD] text-[#111111] font-medium text-sm transition-colors">Program Kelompok Umur</a>
            <a href="{{ route('home') }}#mini-soccer" data-nav="mini-soccer" class="mobile-nav-link flex items-center min-h-[44px] px-3 py-2 border border-[#111111] bg-white hover:bg-[#FFFACD] text-[#111111] font-medium text-sm transition-colors">Tarif Mini Soccer</a>
            <a href="{{ route('home') }}#pelatih" data-nav="pelatih" class="mobile-nav-link flex items-center min-h-[44px] px-3 py-2 border border-[#111111] bg-white hover:bg-[#FFFACD] text-[#111111] font-medium text-sm transition-colors">Tim Pelatih</a>
            <a href="{{ route('home') }}#pendaftaran" data-nav="pendaftaran" class="mobile-nav-link flex items-center min-h-[44px] px-3 py-2 border border-[#111111] bg-white hover:bg-[#FFFACD] text-[#111111] font-medium text-sm transition-colors">Pendaftaran Online</a>
            <a href="{{ route('home') }}#faq" data-nav="faq" class="mobile-nav-link flex items-center min-h-[44px] px-3 py-2 border border-[#111111] bg-white hover:bg-[#FFFACD] text-[#111111] font-medium text-sm transition-colors">FAQ (Tanya Jawab)</a>
            <a href="{{ route('parent.portal') }}" data-nav="portal" class="mobile-nav-link flex items-center min-h-[44px] px-3 py-2 {{ request()->routeIs('parent.portal') ? 'border-2 border-[#111111] bg-[#FF8C00] text-[#111111] font-bold' : 'border-2 border-[#111111] bg-[#FFFACD] hover:bg-[#FFD700] text-[#111111] font-bold' }} text-sm transition-colors">
                <i class="fa-solid fa-id-card text-xs mr-2 {{ request()->routeIs('parent.portal') ? 'text-[#FFD700]' : 'text-[#C83600]' }}" aria-hidden="true"></i> Portal Orang Tua & Rapor
            </a>
            <div class="pt-2">
                <a href="{{ route('home') }}#pendaftaran" id="mobile-cta-pendaftaran" class="w-full btn-yellow text-sm">
                    Daftar Siswa Baru
                </a>
            </div>
        </nav>
    </header>

    <!-- Main Content Area -->
    <main class="flex-grow bg-[#FFFFFF]">
        @yield('content')
    </main>

    <!-- Footer Section (Asymmetric Mondrian Architecture) -->
    <footer class="bg-[#111111] text-[#D4D4D4] border-t-4 border-[#111111] dark-surface">
        <!-- Mondrian Horizontal Divider Ribbon -->
        <div class="grid grid-cols-12 h-3 border-b-2 border-[#FFFFFF]" aria-hidden="true">
            <div class="col-span-4 bg-[#FF4500] border-r-2 border-[#111111]"></div>
            <div class="col-span-5 bg-[#FFD700] border-r-2 border-[#111111]"></div>
            <div class="col-span-3 bg-[#FF8C00]"></div>
        </div>

        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 pt-14 pb-10">
            <!-- Asymmetric 12-Col Split (5 / 3 / 4 instead of uniform 4 columns) -->
            <div class="grid grid-cols-1 md:grid-cols-12 gap-8 pb-10 border-b-2 border-[#333333]">

                <!-- Brand Manifesto Block (5 cols) -->
                <div class="md:col-span-5 space-y-4">
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('images/logo-mekarjaya.jpg') }}" alt="Mekar Jaya Sports Logo" class="h-11 w-11 object-cover border-2 border-[#FFFFFF]">
                        <div>
                            <span class="font-bold text-lg text-white tracking-tight block leading-none">MEKARJAYA<span class="text-[#FFD700]">.SPORTS</span></span>
                            <span class="text-xs font-mono text-[#D4D4D4] uppercase tracking-wider">MEKAR JAYA FOOTBALL ACADEMY</span>
                        </div>
                    </div>
                    <p class="text-sm text-[#D4D4D4] leading-relaxed max-w-md">
                        Mekar Jaya Football Academy (MJFA) — Good Character, Good Footballer. Discipline, Achievement, Respect, &amp; Development bersama Mekar Jaya Mini Soccer Subang.
                    </p>
                    <div class="flex items-center gap-2 pt-2">
                        <a href="https://facebook.com" target="_blank" aria-label="Facebook Mekar Jaya Subang"
                           class="w-11 h-11 bg-[#1C1C1C] border-2 border-[#FFFFFF] hover:bg-[#FF8C00] hover:text-[#111111] text-white flex items-center justify-center transition-colors text-sm">
                            <i class="fa-brands fa-facebook-f" aria-hidden="true"></i>
                        </a>
                        <a href="https://instagram.com" target="_blank" aria-label="Instagram Mekar Jaya Subang"
                           class="w-11 h-11 bg-[#1C1C1C] border-2 border-[#FFFFFF] hover:bg-[#FF4500] hover:text-[#000000] text-white flex items-center justify-center transition-colors text-sm">
                            <i class="fa-brands fa-instagram" aria-hidden="true"></i>
                        </a>
                        <a href="https://wa.me/6285133463626" target="_blank" aria-label="WhatsApp Sekretariat SSB"
                           class="w-11 h-11 bg-[#FFD700] border-2 border-[#FFFFFF] hover:bg-[#FFA500] text-[#111111] flex items-center justify-center transition-colors text-base">
                            <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>

                <!-- Navigation Directory (3 cols) -->
                <div class="md:col-span-3">
                    <h4 class="text-white font-bold text-xs font-mono uppercase tracking-wider mb-4 border-l-4 border-[#FF4500] pl-2.5">Navigasi Halaman</h4>
                    <ul class="space-y-0.5 text-sm text-[#D4D4D4]">
                        <li><a href="{{ route('home') }}" class="inline-flex items-center min-h-[44px] hover:text-[#FFD700] transition-colors">Beranda</a></li>
                        <li><a href="{{ route('parent.portal') }}" class="inline-flex items-center min-h-[44px] hover:text-[#FFD700] transition-colors">Portal Orang Tua & Rapor</a></li>
                        <li><a href="{{ route('public.registration.status') }}" class="inline-flex items-center min-h-[44px] hover:text-[#FFD700] transition-colors">Cek Status / Revisi Pendaftaran</a></li>
                        <li><a href="{{ route('home') }}#program" class="inline-flex items-center min-h-[44px] hover:text-[#FFD700] transition-colors">Program Kelompok Umur</a></li>
                        <li><a href="{{ route('home') }}#pelatih" class="inline-flex items-center min-h-[44px] hover:text-[#FFD700] transition-colors">Profil Tim Pelatih</a></li>
                        <li><a href="{{ route('home') }}#mini-soccer" class="inline-flex items-center min-h-[44px] hover:text-[#FFD700] transition-colors">Tarif Sewa Mini Soccer</a></li>
                        <li><a href="{{ route('home') }}#faq" class="inline-flex items-center min-h-[44px] hover:text-[#FFD700] transition-colors">FAQ & Tanya Jawab</a></li>
                        <li>
                            <button type="button" onclick="openPrivacyModal()" class="inline-flex items-center min-h-[44px] text-left underline underline-offset-2 text-white hover:text-[#FFD700] transition-colors cursor-pointer">
                                Syarat & Ketentuan Privasi KK
                            </button>
                        </li>
                    </ul>
                </div>

                <!-- Location & Cohort Quick Reference (4 cols) -->
                <div class="md:col-span-4 space-y-5">
                    <div class="border-2 border-[#333333] p-4 bg-[#181818] space-y-3 text-sm">
                        <h4 class="text-white font-bold text-xs font-mono uppercase tracking-wider border-l-4 border-[#FF8C00] pl-2.5">Lokasi & Kontak Resmi</h4>
                        <div class="flex gap-2.5 text-[#D4D4D4]">
                            <i class="fa-solid fa-map-pin text-[#FFD700] mt-1 shrink-0" aria-hidden="true"></i>
                            <span><strong class="text-white">Mini Soccer:</strong> Jl. Arief Rahman Hakim No.18, Cigadung, Subang.</span>
                        </div>
                        <div class="flex gap-2.5 text-[#D4D4D4]">
                            <i class="fa-solid fa-futbol text-[#FFD700] mt-1 shrink-0" aria-hidden="true"></i>
                            <span><strong class="text-white">Latihan SSB:</strong> Lapangan Veteran Dangdeur, Subang.</span>
                        </div>
                        <div class="flex gap-2.5 text-[#D4D4D4]">
                            <i class="fa-solid fa-phone text-[#FFD700] mt-1 shrink-0" aria-hidden="true"></i>
                            <span class="font-mono text-white">0851-3346-3626 (Sekretariat / WA)</span>
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-1.5 text-[11px] font-mono">
                        <span class="px-2 py-1 bg-[#FFFFFF] text-[#111111] font-bold">KU-4 s/d KU-8</span>
                        <span class="px-2 py-1 bg-[#FFD700] text-[#111111] font-bold">KU-10 &amp; KU-12</span>
                        <span class="px-2 py-1 bg-[#FF8C00] text-[#111111] font-bold">KU-14 &amp; KU-16</span>
                        <span class="px-2 py-1 bg-[#FF4500] text-[#000000] font-bold">KU-17 (2009)</span>
                    </div>
                </div>

            </div>

            <!-- Bottom Copyright (Preserved Secret Triple-Click Trigger & Legal Link) -->
            <div class="pt-8 flex flex-col sm:flex-row justify-between items-center text-xs text-[#D4D4D4] gap-4">
                <p><span id="secret-footer-trigger" class="cursor-default select-none font-mono" title="Mekar Jaya Sports">&copy;</span> {{ date('Y') }} Mekar Jaya Sport Subang. Seluruh hak cipta dilindungi.</p>
                <div>
                    <button type="button" onclick="openPrivacyModal()" class="min-h-[44px] px-2 text-white hover:text-[#FFD700] transition-colors underline underline-offset-2 cursor-pointer">
                        Syarat & Ketentuan serta Kebijakan Privasi Dokumen KK
                    </button>
                </div>
            </div>
        </div>
    </footer>

    <!-- Floating Quick-Help Widget (WhatsApp Direct + Back-to-Top) -->
    <div id="floating-quick-help" class="fixed bottom-4 right-4 z-[200] flex flex-col items-end gap-2 no-print">
        <button type="button" id="btn-back-to-top" onclick="window.scrollTo({ top: 0, behavior: 'smooth' })"
                aria-label="Kembali ke atas halaman"
                class="hidden min-w-[44px] min-h-[44px] px-3.5 bg-[#FFFFFF] text-[#111111] border-2 border-[#111111] hover:bg-[#FFD700] font-mono font-bold text-xs items-center justify-center gap-1.5 shadow-[0_2px_8px_rgba(0,0,0,0.08)] transition-colors cursor-pointer">
            <i class="fa-solid fa-arrow-up" aria-hidden="true"></i>
            <span class="hidden sm:inline">Atas</span>
        </button>

        <a id="btn-wa-help"
           href="https://wa.me/6285133463626?text={{ rawurlencode('Halo Pengurus SSB Mekar Jaya Subang, saya ingin bertanya mengenai pendaftaran siswa atau layanan.') }}"
           target="_blank"
           aria-label="Chat Pengurus SSB via WhatsApp"
           class="min-w-[44px] min-h-[44px] px-3.5 sm:px-4 bg-[#FFD700] text-[#111111] border-2 border-[#111111] hover:bg-[#FFA500] font-bold text-xs inline-flex items-center justify-center gap-2 shadow-[0_2px_8px_rgba(0,0,0,0.08)] transition-colors">
            <i class="fa-brands fa-whatsapp text-base" aria-hidden="true"></i>
            <span class="hidden sm:inline">Butuh Bantuan? Chat WA</span>
        </a>
    </div>

    @include('components.privacy-modal')
    @include('components.jersey-size-modal')

    <!-- Core UI Interactions, Validation ARIA Sync & Preserved Secret Admin Access -->
    <script>
        (function() {
            const btn = document.getElementById('mobile-menu-btn');
            const menu = document.getElementById('mobile-menu');
            if (btn && menu) {
                btn.addEventListener('click', function() {
                    const isHidden = menu.classList.toggle('hidden');
                    btn.setAttribute('aria-expanded', isHidden ? 'false' : 'true');
                });

                menu.querySelectorAll('a').forEach(link => {
                    link.addEventListener('click', () => {
                        menu.classList.add('hidden');
                        btn.setAttribute('aria-expanded', 'false');
                    });
                });
            }

            function setActiveNav(activeId) {
                document.querySelectorAll('#desktop-navbar [data-nav]').forEach(link => {
                    const navId = link.getAttribute('data-nav');
                    if (navId === 'portal') {
                        if (activeId === 'portal') {
                            link.className = 'nav-link min-h-[40px] px-3.5 py-1.5 border-2 bg-[#FF8C00] text-[#111111] border-[#111111] font-bold shadow-[2px_2px_0px_#111111] transition-all inline-flex items-center gap-2 text-xs uppercase tracking-wider';
                            link.setAttribute('aria-current', 'page');
                        } else {
                            link.className = 'nav-link min-h-[40px] px-3.5 py-1.5 border-2 border-[#111111] bg-[#FFFACD] text-[#111111] hover:bg-[#FFD700] font-bold shadow-[2px_2px_0px_#111111] transition-all inline-flex items-center gap-2 text-xs uppercase tracking-wider';
                            link.removeAttribute('aria-current');
                        }
                    } else {
                        if (navId === activeId) {
                            link.classList.remove('border-transparent', 'font-medium');
                            link.classList.add('border-[#FF4500]', 'font-bold');
                            link.setAttribute('aria-current', 'page');
                        } else {
                            link.classList.remove('border-[#FF4500]', 'font-bold');
                            link.classList.add('border-transparent', 'font-medium');
                            link.removeAttribute('aria-current');
                        }
                    }
                });

                document.querySelectorAll('#mobile-menu [data-nav]').forEach(link => {
                    const navId = link.getAttribute('data-nav');
                    if (navId === 'portal') {
                        if (activeId === 'portal') {
                            link.className = 'mobile-nav-link flex items-center min-h-[44px] px-3 py-2 border-2 border-[#111111] bg-[#FF8C00] text-[#111111] font-bold text-sm transition-colors';
                            link.setAttribute('aria-current', 'page');
                        } else {
                            link.className = 'mobile-nav-link flex items-center min-h-[44px] px-3 py-2 border-2 border-[#111111] bg-[#FFFACD] hover:bg-[#FFD700] text-[#111111] font-bold text-sm transition-colors';
                            link.removeAttribute('aria-current');
                        }
                    } else {
                        if (navId === activeId) {
                            link.className = 'mobile-nav-link flex items-center min-h-[44px] px-3 py-2 border-2 border-[#111111] bg-[#111111] text-[#FFD700] font-bold text-sm transition-colors';
                            link.setAttribute('aria-current', 'page');
                        } else {
                            link.className = 'mobile-nav-link flex items-center min-h-[44px] px-3 py-2 border border-[#111111] bg-white hover:bg-[#FFFACD] text-[#111111] font-medium text-sm transition-colors';
                            link.removeAttribute('aria-current');
                        }
                    }
                });
                const isRegSection = (activeId === 'pendaftaran');
                const ctaBtn = document.getElementById('nav-cta-pendaftaran');
                if (ctaBtn) {
                    if (isRegSection) {
                        ctaBtn.classList.remove('btn-yellow');
                        ctaBtn.classList.add('btn-primary');
                    } else {
                        ctaBtn.classList.remove('btn-primary');
                        ctaBtn.classList.add('btn-yellow');
                    }
                }
                const mobileCtaBtn = document.getElementById('mobile-cta-pendaftaran');
                if (mobileCtaBtn) {
                    if (isRegSection) {
                        mobileCtaBtn.classList.remove('btn-yellow');
                        mobileCtaBtn.classList.add('btn-primary');
                    } else {
                        mobileCtaBtn.classList.remove('btn-primary');
                        mobileCtaBtn.classList.add('btn-yellow');
                    }
                }
            }

            document.querySelectorAll('#desktop-navbar a, #mobile-menu a, #nav-cta-pendaftaran, #mobile-cta-pendaftaran').forEach(link => {
                link.addEventListener('click', function(e) {
                    const href = this.getAttribute('href') || '';
                    if ((href === '{{ route("home") }}' || href.endsWith('#beranda')) && (window.location.pathname === '/' || window.location.pathname === '')) {
                        e.preventDefault();
                        window.scrollTo({ top: 0, behavior: 'smooth' });
                        if (window.location.hash) {
                            history.pushState(null, '', '{{ route("home") }}');
                        }
                        setActiveNav('beranda');
                        return;
                    }
                    if (href.includes('#')) {
                        const hash = href.split('#')[1];
                        if (hash && document.getElementById(hash)) {
                            setActiveNav(hash);
                        }
                    }
                });
            });

            const sectionIds = ['beranda', 'program', 'mini-soccer', 'pelatih', 'pendaftaran', 'faq'];
            const trackedSections = sectionIds
                .map(id => ({ id, el: document.getElementById(id) }))
                .filter(item => item.el !== null);

            if (trackedSections.length > 0) {
                const updateActiveSection = () => {
                    const scrollBottom = window.innerHeight + window.scrollY;
                    const docHeight = document.documentElement.scrollHeight;
                    if (scrollBottom >= docHeight - 80) {
                        setActiveNav('faq');
                        return;
                    }

                    if (window.scrollY < 120) {
                        setActiveNav('beranda');
                        return;
                    }

                    const scrollPosition = window.scrollY + 160;
                    let active = 'beranda';
                    for (let i = 0; i < trackedSections.length; i++) {
                        const section = trackedSections[i];
                        if (scrollPosition >= section.el.offsetTop) {
                            active = section.id;
                        }
                    }
                    setActiveNav(active);
                };

                let ticking = false;
                window.addEventListener('scroll', () => {
                    if (!ticking) {
                        window.requestAnimationFrame(() => {
                            updateActiveSection();
                            ticking = false;
                        });
                        ticking = true;
                    }
                }, { passive: true });

                window.addEventListener('hashchange', () => {
                    const hash = window.location.hash.replace('#', '');
                    if (hash && document.getElementById(hash)) {
                        setActiveNav(hash);
                    } else {
                        updateActiveSection();
                    }
                });

                if (window.location.hash) {
                    const initialHash = window.location.hash.replace('#', '');
                    if (document.getElementById(initialHash)) {
                        setActiveNav(initialHash);
                    } else {
                        updateActiveSection();
                    }
                } else {
                    updateActiveSection();
                }
            }
        })();

        // Show/Hide Back-to-Top Button on Scroll >= 400px
        (function() {
            const backToTopBtn = document.getElementById('btn-back-to-top');
            if (!backToTopBtn) return;

            const toggleTopBtn = () => {
                if (window.scrollY > 400) {
                    backToTopBtn.classList.remove('hidden');
                    backToTopBtn.classList.add('inline-flex');
                } else {
                    backToTopBtn.classList.add('hidden');
                    backToTopBtn.classList.remove('inline-flex');
                }
            };

            window.addEventListener('scroll', toggleTopBtn, { passive: true });
            toggleTopBtn();
        })();

        // Sync aria-invalid with native :user-invalid state (Modern Web Guidance)
        (function() {
            const syncAria = (el) => {
                if (el && typeof el.matches === 'function' && el.classList.contains('ds-input')) {
                    el.setAttribute('aria-invalid', el.matches(':user-invalid') ? 'true' : 'false');
                }
            };
            document.addEventListener('blur', (e) => syncAria(e.target), true);
            document.addEventListener('input', (e) => {
                if (e.target && e.target.hasAttribute && e.target.hasAttribute('aria-invalid')) {
                    syncAria(e.target);
                }
            });
        })();

        // 1. Keyboard Shortcut: Ctrl + Shift + A or Ctrl + Alt + A
        window.addEventListener('keydown', function(e) {
            const isModifier = e.ctrlKey || e.metaKey;
            const isSecondary = e.shiftKey || e.altKey;
            if (isModifier && isSecondary && (e.key === 'a' || e.key === 'A')) {
                e.preventDefault();
                window.location.href = "{{ route('login') }}";
            }
        });

        // 2. Secret Triple-Click on Brand Logo
        let logoClicks = 0;
        let logoTimer = null;
        const logoTrigger = document.getElementById('secret-logo-trigger');
        if (logoTrigger) {
            logoTrigger.addEventListener('click', function(e) {
                logoClicks++;
                if (logoClicks >= 3) {
                    e.preventDefault();
                    e.stopPropagation();
                    clearTimeout(logoTimer);
                    logoClicks = 0;
                    window.location.href = "{{ route('login') }}";
                    return;
                }
                if (logoClicks === 1) {
                    e.preventDefault();
                    logoTimer = setTimeout(() => {
                        logoClicks = 0;
                        window.location.href = "{{ route('home') }}";
                    }, 350);
                } else {
                    e.preventDefault();
                }
            });
        }

        // 3. Secret Triple-Click on Footer Copyright Symbol
        let footerClicks = 0;
        let footerTimer = null;
        const footerTrigger = document.getElementById('secret-footer-trigger');
        if (footerTrigger) {
            footerTrigger.addEventListener('click', function(e) {
                e.preventDefault();
                footerClicks++;
                clearTimeout(footerTimer);
                if (footerClicks >= 3) {
                    footerClicks = 0;
                    window.location.href = "{{ route('login') }}";
                } else {
                    footerTimer = setTimeout(() => {
                        footerClicks = 0;
                    }, 800);
                }
            });
        }
    </script>
</body>
</html>
