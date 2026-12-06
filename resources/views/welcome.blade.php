@extends('layouts.app')

@section('title', 'Mekar Jaya Sport Subang - Akademi SSB & Mini Soccer')

@section('content')

@php
    $kuJson = $ageCategories->map(fn($c) => [
        'code' => $c->code,
        'name' => $c->category_name,
        'min_year' => (int) $c->min_birth_year,
        'max_year' => (int) $c->max_birth_year,
        'monthly_fee' => (int) $c->monthly_fee,
    ])->values();
    $sppMinFee = $ageCategories->min('monthly_fee');
    $sppMaxFee = $ageCategories->max('monthly_fee');
    $sppFallbackText = $ageCategories->isNotEmpty()
        ? ($sppMinFee === $sppMaxFee
            ? 'Rp ' . number_format($sppMinFee, 0, ',', '.')
            : 'Rp ' . number_format($sppMinFee, 0, ',', '.') . ' - Rp ' . number_format($sppMaxFee, 0, ',', '.'))
        : 'Rp 150.000 - Rp 200.000';
@endphp

<!-- HERO SECTION (De Stijl Abstrato Asymmetric Mondrian Composition) -->
<section id="beranda" class="relative bg-[#FFFFFF] py-12 sm:py-16 lg:py-20 border-b-2 border-[#111111]">
    <div class="max-w-[1280px] mx-auto px-4 sm:px-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-stretch">

            <!-- Left Hero Column (7 cols) -->
            <div class="lg:col-span-7 flex flex-col justify-between space-y-6 text-left destijl-enter">
                <div class="space-y-5">
                    <div class="inline-flex items-center border-2 border-[#111111] bg-[#FFD700] text-[#111111] px-3 py-1 font-mono text-xs font-bold uppercase tracking-wider">
                        Mekar Jaya Football Academy &bull; New Era
                    </div>

                    <h1 class="text-[clamp(2.35rem,5vw,3.85rem)] font-bold text-[#111111] tracking-tight leading-[1.06]">
                        Good Character, <span class="inline-block bg-[#FF4500] text-[#000000] px-2.5 border-2 border-[#111111]">Good Footballer</span>
                    </h1>

                    <div class="font-mono text-xs font-bold text-[#111111] uppercase tracking-widest border-l-4 border-[#FF8C00] pl-3">
                        DISCIPLINE &bull; ACHIEVEMENT &bull; RESPECT &bull; DEVELOPMENT
                    </div>

                    <p class="text-base sm:text-lg text-[#525252] max-w-[65ch] leading-relaxed font-normal">
                        <strong class="text-[#111111]">Karakter Baik, Pemain Sepak Bola Yang Baik.</strong> Pembinaan menyeluruh akhlak, teknik, taktik, fisik, dan mental melalui <strong class="text-[#111111]">Mekar Jaya Football Academy (MJFA)</strong> serta pengelolaan <strong class="text-[#111111]">Mekar Jaya Mini Soccer</strong> Subang.
                    </p>
                </div>

                <!-- Asymmetric Mondrian KPI Grid (5 / 3 / 4 split - NO 3 equal columns) -->
                <div class="grid grid-cols-12 border-2 border-[#111111] bg-[#111111] gap-[2px] max-w-xl">
                    <div class="col-span-6 sm:col-span-5 bg-[#FFD700] text-[#111111] p-4 sm:p-5">
                        <span class="block text-3xl sm:text-4xl font-bold font-mono leading-none" data-counter="{{ $totalPlayers }}">{{ $totalPlayers }}</span>
                        <span class="text-xs text-[#111111] font-bold uppercase tracking-wider mt-2 block">Siswa Terdaftar</span>
                    </div>
                    <div class="col-span-6 sm:col-span-3 bg-[#FFFFFF] text-[#111111] p-4 sm:p-5">
                        <span class="block text-3xl sm:text-4xl font-bold font-mono leading-none" data-counter="{{ $yearsCovered }}">{{ $yearsCovered }}</span>
                        <span class="text-xs text-[#525252] font-bold uppercase tracking-wider mt-2 block">Tahun Lahir</span>
                    </div>
                    <div class="col-span-12 sm:col-span-4 bg-[#FF8C00] text-[#111111] p-4 sm:p-5">
                        <span class="block text-2xl sm:text-3xl font-bold font-mono leading-none">PSSI D / C3</span>
                        <span class="text-xs text-[#FFFFFF] font-bold uppercase tracking-wider mt-2 block">Lisensi Pelatih</span>
                    </div>
                </div>

                <!-- Primary & Secondary CTAs -->
                <div class="pt-1 space-y-3">
                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3.5">
                        <a href="{{ route('parent.portal') }}" class="btn-primary text-sm">
                            <i class="fa-solid fa-id-card text-xs" aria-hidden="true"></i> Cek Data Siswa di Portal Ortu
                        </a>
                        <a href="#pendaftaran" class="btn-secondary text-sm">
                            Form Pendaftaran Siswa
                        </a>
                    </div>
                    <div>
                        <a href="#mini-soccer" class="inline-flex items-center gap-2 text-xs font-mono font-bold text-[#111111] hover:text-[#C83600] underline underline-offset-4 transition-colors">
                            <i class="fa-solid fa-futbol text-[#C83600]" aria-hidden="true"></i>
                            <span>Ingin sewa lapangan? Cek jadwal kosong &amp; tarif Mini Soccer &rarr;</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Right Hero Mondrian Live Schedule Block (5 cols) -->
            <div class="lg:col-span-5 flex flex-col destijl-enter destijl-enter-delay-1">
                <div class="w-full flex-grow bg-white border-2 border-[#111111] shadow-[0_2px_8px_rgba(0,0,0,0.08)] flex flex-col justify-between">
                    <!-- Asymmetric Dual Header Strip -->
                    <div>
                        <div class="grid grid-cols-12 border-b-2 border-[#111111]">
                            <div class="col-span-8 bg-[#FF8C00] text-[#111111] p-4 sm:p-5 flex items-center gap-3 border-r-2 border-[#111111]">
                                <img src="{{ asset('images/logo-mekarjaya.jpg') }}" alt="Mekar Jaya Football Academy" class="h-11 w-11 object-cover border-2 border-[#FFFFFF] shrink-0">
                                <div class="min-w-0">
                                    <h3 class="font-bold text-white text-sm sm:text-base leading-tight truncate">MEKARJAYA.SPORTS</h3>
                                    <p class="text-xs text-white/90 font-mono">MJFA New Era &bull; Subang</p>
                                </div>
                            </div>
                            <div class="col-span-4 bg-[#FFD700] text-[#111111] p-4 flex flex-col items-center justify-center text-center">
                                <span class="font-mono font-bold text-xs uppercase tracking-wider">SUBANG</span>
                                <span class="text-[11px] font-bold mt-0.5">MJFA 2027</span>
                            </div>
                        </div>

                        <div class="p-5 sm:p-6 space-y-4">
                            <div class="flex justify-between items-center border-b-2 border-[#111111] pb-3">
                                <span class="font-bold uppercase tracking-wider text-xs text-[#111111] flex items-center gap-2">
                                    <i class="fa-solid fa-calendar-days text-[#C83600]" aria-hidden="true"></i> Sesi Latihan Terdekat
                                </span>
                                <span class="text-xs font-mono font-bold bg-[#111111] text-white px-2.5 py-0.5 inline-flex items-center gap-1.5"><span class="destijl-pulse-dot" aria-hidden="true"></span> JADWAL</span>
                            </div>

                            @if(isset($upcomingSchedules) && $upcomingSchedules->count() > 0)
                                <div class="space-y-3">
                                    @foreach($upcomingSchedules as $sched)
                                        <div class="bg-[#FFFACD] p-3.5 border-2 border-[#111111] space-y-1.5 hover:bg-[#FFD700]/25 transition-colors">
                                            <div class="flex justify-between items-start gap-2">
                                                <span class="font-bold text-sm text-[#111111] leading-snug">{{ $sched->title }}</span>
                                                <span class="px-2 py-0.5 bg-[#FF4500] text-[#000000] border border-[#111111] font-mono text-[11px] font-bold shrink-0">{{ $sched->target_ku }}</span>
                                            </div>
                                            <div class="flex justify-between items-center text-xs text-[#525252] font-mono">
                                                <span><i class="fa-solid fa-clock text-[#111111] mr-1" aria-hidden="true"></i> {{ date('d M Y', strtotime($sched->schedule_date)) }} ({{ substr($sched->start_time, 0, 5) }})</span>
                                                <span><i class="fa-solid fa-location-dot mr-1 text-[#C83600]" aria-hidden="true"></i> Subang</span>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="bg-[#FFFACD] p-4 border-2 border-[#111111] text-xs text-[#111111] leading-relaxed">
                                    Jadwal Tetap: <strong>Selasa &amp; Kamis</strong> (15.30 s.d. selesai) di Lapang Veteran Dangdeur &bull; <strong>Sabtu</strong> (07.30 s.d. selesai) di Mekar Jaya Mini Soccer.
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Quick Portal Access Strip -->
                    <a href="{{ route('parent.portal') }}" class="border-t-2 border-[#111111] bg-[#111111] text-white hover:bg-[#FF8C00] hover:text-[#111111] p-4 flex items-center justify-between text-xs font-bold uppercase tracking-wider transition-colors">
                        <span><i class="fa-solid fa-id-card mr-2 text-[#FFD700]" aria-hidden="true"></i> Cek Kartu Siswa Digital & Rapor</span>
                        <i class="fa-solid fa-arrow-right text-sm" aria-hidden="true"></i>
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- SECTION 1B: THREE FOUNDATIONS MJFA 2027, ROADMAP & KONSEP 2027 -->
<section id="konsep" class="relative py-14 sm:py-16 lg:py-20 bg-[#F4F4F4] border-b-2 border-[#111111]">
    <div class="max-w-[1280px] mx-auto px-4 sm:px-6 space-y-12">

        <!-- Three Foundations MJFA 2027 -->
        <div>
            <div class="max-w-3xl mb-8 reveal-on-scroll">
                <span class="text-xs font-mono font-bold text-[#C83600] uppercase tracking-wider block">Three Foundations MJFA 2027</span>
                <h2 class="text-2xl sm:text-4xl font-bold text-[#111111] tracking-tight mt-1">
                    Tiga Pilar Pembinaan New Era
                </h2>
                <p class="text-[#525252] mt-2 text-sm sm:text-base max-w-[72ch] leading-relaxed">
                    Mekar Jaya Football Academy meyakini keberhasilan pemain tidak hanya ditentukan oleh kemampuan di lapangan, tetapi juga akhlak, etika, kedisiplinan, dan tanggung jawab.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 border-2 border-[#111111] bg-[#111111] gap-[2px] reveal-on-scroll">
                <div class="bg-[#FFFFFF] p-6 space-y-2.5 border-t-[6px] border-t-[#FF8C00]">
                    <span class="inline-block px-2 py-0.5 bg-[#FFD700] text-[#111111] border border-[#111111] font-mono text-[11px] font-bold uppercase">01 &bull; Fondasi Utama</span>
                    <h3 class="text-lg font-bold text-[#111111]">Character Development</h3>
                    <p class="text-xs sm:text-sm text-[#525252] leading-relaxed">
                        Membentuk anak-anak yang berakhlak, disiplin, percaya diri, bertanggung jawab, memiliki jiwa kepemimpinan, dan menghormati orang lain.
                    </p>
                </div>
                <div class="bg-[#FFFFFF] p-6 space-y-2.5 border-t-[6px] border-t-[#111111]">
                    <span class="inline-block px-2 py-0.5 bg-[#FF8C00] text-[#111111] border border-[#111111] font-mono text-[11px] font-bold uppercase">02 &bull; Teknik &amp; Taktik</span>
                    <h3 class="text-lg font-bold text-[#111111]">Football Development</h3>
                    <p class="text-xs sm:text-sm text-[#525252] leading-relaxed">
                        Mengembangkan kemampuan teknik, taktik, fisik, mental, dan kecerdasan bermain sepak bola secara bertahap berdasarkan usia.
                    </p>
                </div>
                <div class="bg-[#FFFFFF] p-6 space-y-2.5 border-t-[6px] border-t-[#166534]">
                    <span class="inline-block px-2 py-0.5 bg-[#166534] text-white border border-[#111111] font-mono text-[11px] font-bold uppercase">03 &bull; Jalur Karier</span>
                    <h3 class="text-lg font-bold text-[#111111]">Future Development</h3>
                    <p class="text-xs sm:text-sm text-[#525252] leading-relaxed">
                        Memberikan kesempatan mengikuti kompetisi dan seleksi klub di tingkat dalam kota, Regional, hingga Nasional.
                    </p>
                </div>
            </div>
        </div>

        <!-- Roadmap Development (4 Fase Usia) -->
        <div class="bg-[#111111] text-white border-2 border-[#111111] p-6 sm:p-8 space-y-6 reveal-on-scroll">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 border-b border-[#333333] pb-4">
                <div>
                    <span class="text-xs font-mono font-bold text-[#FFD700] uppercase tracking-wider block">Roadmap Development</span>
                    <h3 class="text-xl sm:text-2xl font-bold text-white mt-1">Kurikulum 4 Fase Usia Pemain</h3>
                </div>
                <span class="font-mono text-xs text-[#D4D4D4]">Usia 5 – 18 Tahun</span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="border-2 border-[#FFFFFF] bg-[#1A1A1A] p-4 space-y-2">
                    <span class="inline-block px-2 py-0.5 bg-[#FFD700] text-[#111111] font-mono text-[11px] font-bold uppercase">Usia 5–8 Tahun</span>
                    <h4 class="font-bold text-base text-white">Foundation Phase</h4>
                    <p class="text-xs text-[#D4D4D4] leading-relaxed">Pengenalan dan menumbuhkan kecintaan player terhadap sepak bola.</p>
                </div>
                <div class="border-2 border-[#FFFFFF] bg-[#1A1A1A] p-4 space-y-2">
                    <span class="inline-block px-2 py-0.5 bg-[#FF8C00] text-[#111111] font-mono text-[11px] font-bold uppercase">Usia 9–12 Tahun</span>
                    <h4 class="font-bold text-base text-white">Development Phase</h4>
                    <p class="text-xs text-[#D4D4D4] leading-relaxed">Pengembangan keterampilan dasar sepak bola, teknik kontrol, dan passing.</p>
                </div>
                <div class="border-2 border-[#FFFFFF] bg-[#1A1A1A] p-4 space-y-2">
                    <span class="inline-block px-2 py-0.5 bg-[#FF4500] text-[#000000] font-mono text-[11px] font-bold uppercase">Usia 13–15 Tahun</span>
                    <h4 class="font-bold text-base text-white">Performance Phase</h4>
                    <p class="text-xs text-[#D4D4D4] leading-relaxed">Pengembangan kemampuan kompetitif, taktik tim, dan mental bertanding.</p>
                </div>
                <div class="border-2 border-[#FFFFFF] bg-[#1A1A1A] p-4 space-y-2">
                    <span class="inline-block px-2 py-0.5 bg-[#166534] text-white font-mono text-[11px] font-bold uppercase">Usia 16–18 Tahun</span>
                    <h4 class="font-bold text-base text-white">Elite Phase</h4>
                    <p class="text-xs text-[#D4D4D4] leading-relaxed">Ajang persiapan menuju jenjang sepak bola kompetitif yang lebih tinggi.</p>
                </div>
            </div>
        </div>

        <!-- Konsep 2027: Fasilitas, Evaluasi & Liga Top Skor Subang -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 reveal-on-scroll">
            <div class="lg:col-span-4 bg-[#FFFFFF] border-2 border-[#111111] p-6 space-y-3">
                <span class="inline-block px-2.5 py-0.5 bg-[#FFD700] text-[#111111] border border-[#111111] font-mono text-[11px] font-bold uppercase">Fasilitas Academy</span>
                <h3 class="font-bold text-lg text-[#111111]">Sarana &amp; Jadwal Latihan</h3>
                <ul class="space-y-2 text-xs text-[#111111]">
                    <li class="flex items-start gap-2"><i class="fa-solid fa-location-dot text-[#C83600] mt-0.5" aria-hidden="true"></i><span><strong>Selasa &amp; Kamis (15.30 s.d. selesai):</strong> Lapang Veteran Dangdeur Subang</span></li>
                    <li class="flex items-start gap-2"><i class="fa-solid fa-calendar-week text-[#166534] mt-0.5" aria-hidden="true"></i><span><strong>Sabtu (07.30 s.d. selesai):</strong> Mekar Jaya Mini Soccer</span></li>
                    <li class="flex items-start gap-2"><i class="fa-solid fa-video text-[#C83600] mt-0.5" aria-hidden="true"></i><span>Peralatan latihan modern, sistem database pemain, edukasi &amp; video analysis</span></li>
                </ul>
            </div>

            <div class="lg:col-span-4 bg-[#FFFFFF] border-2 border-[#111111] p-6 space-y-3">
                <span class="inline-block px-2.5 py-0.5 bg-[#FF8C00] text-[#111111] border border-[#111111] font-mono text-[11px] font-bold uppercase">Sistem Evaluasi</span>
                <h3 class="font-bold text-lg text-[#111111]">Rapot Pemain &amp; Presensi</h3>
                <ul class="space-y-2 text-xs text-[#111111]">
                    <li class="flex items-start gap-2"><i class="fa-solid fa-file-lines text-[#166534] mt-0.5" aria-hidden="true"></i><span><strong>Individual Player Development Report:</strong> Rapot perkembangan pemain setiap <strong>3 bulan</strong></span></li>
                    <li class="flex items-start gap-2"><i class="fa-solid fa-clipboard-check text-[#166534] mt-0.5" aria-hidden="true"></i><span>Absensi kehadiran training tercatat digital di Portal Orang Tua</span></li>
                </ul>
                <p class="text-xs text-[#525252] leading-relaxed pt-1 border-t border-[#D4D4D4]">
                    Bertujuan agar setiap orang tua menerima laporan pembinaan anak secara objektif, bukan sekadar melihat hasil pertandingan.
                </p>
            </div>

            <div class="lg:col-span-4 bg-[#FFFACD] border-2 border-[#111111] p-6 space-y-3">
                <span class="inline-block px-2.5 py-0.5 bg-[#111111] text-[#FFD700] font-mono text-[11px] font-bold uppercase">Kompetisi Resmi</span>
                <h3 class="font-bold text-lg text-[#111111]">Liga Top Skor Subang &amp; Jalur Karier</h3>
                <p class="text-xs text-[#111111] leading-relaxed">
                    Jalur berjenjang dari <strong>Grassroot</strong> &rarr; <strong>Academy</strong> &rarr; <strong>Competitive Development</strong> (Liga Top Skor, MSL Academy, Piala Soeratin).
                </p>
                <div class="bg-white border border-[#111111] p-3 text-[11px] space-y-1 font-mono text-[#111111]">
                    <div><strong>Pendaftaran Tim LTS:</strong> Ditanggung Manajemen MJFA</div>
                    <div><strong>Biaya Pemain LTS:</strong> Rp 180.000 (BPJS TK &amp; ID Card)</div>
                    <div><strong>Match Fee:</strong> KU-10 35rb &bull; KU-12 40rb &bull; KU-14 45rb</div>
                </div>
            </div>
        </div>

    </div>
</section>

<!-- SECTION 1: PROGRAM KELOMPOK UMUR (Asymmetric Mondrian Span Grid) -->
<section id="program" class="relative py-14 sm:py-16 lg:py-20 bg-[#FFFFFF] border-b-2 border-[#111111]">
    <div class="max-w-[1280px] mx-auto px-4 sm:px-6">

        <div class="max-w-3xl mb-10 reveal-on-scroll">
            <span class="text-xs font-mono font-bold text-[#C83600] uppercase tracking-wider block">Kurikulum Pembinaan</span>
            <h2 class="text-2xl sm:text-4xl font-bold text-[#111111] tracking-tight mt-1">
                Program Kelompok Umur (KU)
            </h2>
            <p class="text-[#525252] mt-2 text-sm sm:text-base max-w-[72ch] leading-relaxed">
                Kurikulum bertahap sesuai kelompok usia untuk membentuk kedisiplinan, teknik dasar sepak bola, dan kesiapan kompetisi.
            </p>
        </div>

        <!-- Asymmetric 12-Col Mondrian Layout (7/5, 5/7, 12) - Zero 3-Equal-Columns -->
        <div class="grid grid-cols-1 md:grid-cols-12 gap-5">
            @foreach($ageCategories as $cat)
                @php
                    $idx = $loop->index;
                    $colClass = ($loop->last && ($idx % 5 === 0 || $idx % 5 === 2))
                        ? 'md:col-span-12'
                        : match($idx % 5) {
                            0 => 'md:col-span-7',
                            1 => 'md:col-span-5',
                            2 => 'md:col-span-5',
                            3 => 'md:col-span-7',
                            default => 'md:col-span-12',
                        };
                    $accentHeader = match($idx % 3) {
                        0 => 'bg-[#FFD700] text-[#111111]',
                        1 => 'bg-[#FF8C00] text-[#111111]',
                        default => 'bg-[#FF4500] text-[#000000]',
                    };
                @endphp
                <div class="{{ $colClass }} bg-[#FFFFFF] border-2 border-[#111111] shadow-[0_2px_8px_rgba(0,0,0,0.08)] flex flex-col justify-between destijl-hover-card reveal-on-scroll stagger-{{ ($idx % 5) + 1 }}">
                    <div>
                        <div class="{{ $accentHeader }} border-b-2 border-[#111111] px-5 py-3 flex justify-between items-center gap-3">
                            <span class="font-mono font-bold text-sm uppercase tracking-wider">
                                {{ $cat->code }}
                            </span>
                            <span class="text-xs font-mono font-bold bg-[#FFFFFF] text-[#111111] px-2.5 py-0.5 border border-[#111111]">
                                Lahir {{ $cat->min_birth_year }} - {{ $cat->max_birth_year }}
                            </span>
                        </div>

                        <div class="p-6 space-y-5">
                            <div>
                                <h3 class="font-bold text-[#111111] text-xl mb-1.5">{{ $cat->category_name }}</h3>
                                <p class="text-[#525252] text-sm leading-relaxed max-w-[72ch]">{{ $cat->description }}</p>
                            </div>

                            <div class="space-y-2 border-t-2 border-[#111111] pt-4 text-xs sm:text-sm">
                                <div class="flex justify-between gap-4">
                                    <span class="text-[#525252]">Jadwal Latihan:</span>
                                    <span class="font-bold text-[#111111] text-right">{{ $cat->schedule_days }}</span>
                                </div>
                                <div class="flex justify-between gap-4">
                                    <span class="text-[#525252]">Jam Latihan:</span>
                                    <span class="font-bold font-mono text-[#111111] text-right">{{ $cat->schedule_time }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="px-6 py-4 bg-[#FFFACD] border-t-2 border-[#111111] flex flex-wrap items-center justify-between gap-4">
                        <div>
                            <span class="text-[11px] font-mono text-[#525252] block uppercase tracking-wider font-bold">SPP Bulanan</span>
                            <span class="text-2xl font-bold text-[#111111] font-mono">
                                Rp {{ number_format($cat->monthly_fee, 0, ',', '.') }}
                            </span>
                        </div>
                        <a href="#pendaftaran" class="btn-primary text-xs py-2.5 px-5">
                            Daftar {{ $cat->code }}
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

    </div>
</section>


<!-- SECTION 3: MEKAR JAYA MINI SOCCER (Charcoal Dark Canvas with Primary Mondrian Headers) -->
<section id="mini-soccer" class="relative py-14 sm:py-16 lg:py-20 bg-[#111111] text-[#FFFFFF] border-b-2 border-[#111111] dark-surface">
    <div class="max-w-[1280px] mx-auto px-4 sm:px-6 space-y-10">

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-end pb-8 border-b-2 border-[#333333] reveal-on-scroll">
            <div class="lg:col-span-7">
                <span class="text-xs font-mono font-bold text-[#FFD700] uppercase tracking-wider block">Fasilitas Mini Soccer</span>
                <h2 class="text-2xl sm:text-4xl lg:text-5xl font-bold text-white tracking-tight mt-1">
                    Sewa Lapangan Mekar Jaya Mini Soccer
                </h2>
                <p class="text-[#D4D4D4] mt-2 text-sm sm:text-base max-w-[72ch] leading-relaxed">
                    Lapangan rumput sintetis seluas <strong class="text-white">2.100 m&sup2;</strong> berstandar <strong class="text-white">Dtex 10.000</strong> di Jl. Arief Rahman Hakim No.18, Cigadung, Subang. Buka setiap hari pukul 06.00 - 00.00 WIB.
                </p>
            </div>
            <div class="lg:col-span-5 flex flex-col sm:flex-row lg:flex-col xl:flex-row gap-3 lg:justify-end">
                <a href="https://docs.google.com/spreadsheets/d/1p2xO22A9bMoliMenX5JK3Vyh8ujR-D0sg2WB0KfyXV8/htmlview#gid=0"
                   target="_blank" rel="noopener noreferrer"
                   class="btn-yellow text-xs sm:text-sm py-3 px-5 border-2 border-[#FFFFFF]">
                    <i class="fa-solid fa-table-list text-sm" aria-hidden="true"></i> Cek Jadwal Kosong (Google Sheet)
                </a>
                <a href="#mini-soccer-booking"
                   class="btn-primary text-xs sm:text-sm py-3 px-5 border-2 border-[#FFFFFF]">
                    <i class="fa-solid fa-calculator text-sm" aria-hidden="true"></i> Hitung &amp; Booking Cepat
                </a>
            </div>
        </div>

        <!-- Mini Soccer Field Documentation Showcase + Real Specs -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 reveal-on-scroll">
            <div class="lg:col-span-8 border-2 border-[#FFFFFF] bg-[#1A1A1A] overflow-hidden destijl-hover-card-dark">
                <img src="{{ asset('images/mini-soccer-field.jpg') }}"
                     alt="Dokumentasi Lapangan Mekar Jaya Mini Soccer Subang"
                     class="w-full h-64 sm:h-80 lg:h-[360px] object-cover object-center block">
            </div>
            <div class="lg:col-span-4 border-2 border-[#FFFFFF] bg-[#1A1A1A] flex flex-col justify-between destijl-hover-card-dark">
                <div>
                    <div class="bg-[#FF4500] text-[#000000] border-b-2 border-[#FFFFFF] px-5 py-2.5 flex items-center justify-between text-xs font-mono font-bold uppercase tracking-wider">
                        <span>SPESIFIKASI LAPANGAN</span>
                        <span>2.100 M&sup2;</span>
                    </div>
                    <div class="p-5 sm:p-6 space-y-3 text-xs sm:text-sm text-[#D4D4D4]">
                        <h3 class="font-bold text-white text-lg leading-snug">Mekar Jaya Mini Soccer</h3>
                        <p class="leading-relaxed">
                            Lapangan berpagar jaring pengaman penuh dengan rumput sintetis padat untuk kenyamanan dan keamanan bermain pagi hingga malam.
                        </p>
                        <ul class="space-y-2.5 pt-2 border-t border-[#333333] text-xs">
                            <li class="flex items-center gap-2"><i class="fa-solid fa-ruler-combined text-[#FFD700] w-4 text-center" aria-hidden="true"></i> Total Area <strong class="text-white">2.100 Meter Persegi</strong></li>
                            <li class="flex items-center gap-2"><i class="fa-solid fa-layer-group text-[#FFD700] w-4 text-center" aria-hidden="true"></i> Rumput Sintetis <strong class="text-white">Tipe Dtex 10.000</strong></li>
                            <li class="flex items-center gap-2"><i class="fa-solid fa-lightbulb text-[#FFD700] w-4 text-center" aria-hidden="true"></i> Penerangan Lampu Sorot LED Malam</li>
                            <li class="flex items-center gap-2"><i class="fa-solid fa-clock text-[#FFD700] w-4 text-center" aria-hidden="true"></i> Buka Setiap Hari 06.00 - 00.00 WIB</li>
                            <li class="flex items-center gap-2"><i class="fa-solid fa-location-dot text-[#FFD700] w-4 text-center" aria-hidden="true"></i> Jl. Arief Rahman Hakim No.18, Cigadung</li>
                        </ul>
                    </div>
                </div>
                <div class="px-5 py-3.5 bg-[#111111] border-t-2 border-[#FFFFFF] flex items-center justify-between text-[11px] font-mono font-bold text-[#FFD700] uppercase tracking-wider">
                    <span>#MINSOCITUKEREN</span>
                    <span>WA: 0851-3346-3626</span>
                </div>
            </div>
        </div>

        <!-- Price Matrix + Membership Promo Card (7 / 5 Asymmetric Split) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
            <!-- Price Matrix (7 cols) -->
            <div class="lg:col-span-7 border-2 border-[#FFFFFF] bg-[#1A1A1A] flex flex-col justify-between reveal-on-scroll">
                <div>
                    <div class="bg-[#FFD700] text-[#111111] border-b-2 border-[#FFFFFF] px-5 py-3 flex items-center justify-between text-xs font-mono font-bold uppercase tracking-wider">
                        <span>PRICE LIST SEWA LAPANGAN</span>
                        <span>*HARGA PER JAM</span>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-xs sm:text-sm">
                            <thead>
                                <tr class="border-b-2 border-[#333333] bg-[#111111] font-mono text-[11px] uppercase text-[#FFD700]">
                                    <th class="p-4">Hari</th>
                                    <th class="p-4">06.00 - 16.00 WIB</th>
                                    <th class="p-4">16.00 - 00.00 WIB</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#333333]">
                                @php
                                    $groupedRates = $miniSoccerRates->groupBy('day_type');
                                @endphp
                                @foreach($groupedRates as $dayType => $slots)
                                    @php
                                        $daySlot = $slots->first(fn($s) => str_contains($s->time_slot, '06.00'));
                                        $nightSlot = $slots->first(fn($s) => str_contains($s->time_slot, '16.00'));
                                    @endphp
                                    <tr class="hover:bg-[#242424] transition-colors">
                                        <td class="p-4 font-bold text-white uppercase">{{ $dayType }}</td>
                                        <td class="p-4 font-mono font-bold text-[#FFD700] text-base">
                                            {{ $daySlot ? 'Rp ' . number_format($daySlot->price_per_hour, 0, ',', '.') : '-' }}
                                        </td>
                                        <td class="p-4 font-mono font-bold text-[#FF8C00] text-base">
                                            {{ $nightSlot ? 'Rp ' . number_format($nightSlot->price_per_hour, 0, ',', '.') : '-' }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="p-5 bg-[#111111] border-t-2 border-[#FFFFFF] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <span class="text-xs text-[#D4D4D4]">
                        Cek slot jam yang masih kosong secara langsung sebelum mengirim booking.
                    </span>
                    <a href="https://docs.google.com/spreadsheets/d/1p2xO22A9bMoliMenX5JK3Vyh8ujR-D0sg2WB0KfyXV8/htmlview#gid=0"
                       target="_blank" rel="noopener noreferrer"
                       class="btn-secondary text-xs py-2 px-4 shrink-0">
                        <i class="fa-solid fa-up-right-from-square text-xs" aria-hidden="true"></i> Buka Jadwal Google Sheet
                    </a>
                </div>
            </div>

            <!-- Membership Promo Card (5 cols) -->
            <div class="lg:col-span-5 border-2 border-[#FFFFFF] bg-[#1A1A1A] flex flex-col justify-between destijl-hover-card-dark reveal-on-scroll stagger-1">
                <div>
                    <div class="bg-[#FF4500] text-[#000000] border-b-2 border-[#FFFFFF] px-5 py-3 flex items-center justify-between text-xs font-mono font-bold uppercase tracking-wider">
                        <span>MEMBER MINI SOCCER</span>
                        <span class="bg-[#FFD700] text-[#111111] px-2 py-0.5 border border-[#111111]">CASHBACK 200K</span>
                    </div>

                    <div class="p-5 sm:p-6 space-y-4">
                        <div>
                            <span class="text-3xl sm:text-4xl font-bold font-mono text-[#FFD700] block">Cashback Rp 200.000</span>
                            <p class="text-xs sm:text-sm text-[#D4D4D4] mt-1">
                                Pembayaran full di awal untuk <strong class="text-white">4 jam main</strong> &mdash; langsung resmi jadi Member Mekar Jaya Mini Soccer.
                            </p>
                        </div>

                        <ul class="space-y-2.5 text-xs sm:text-sm text-white border-t border-[#333333] pt-4">
                            <li class="flex items-start gap-2.5">
                                <i class="fa-solid fa-square-check text-[#FFD700] mt-0.5 shrink-0" aria-hidden="true"></i>
                                <span><strong>Setiap main dapat 1 dus air mineral (200ml)</strong></span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <i class="fa-solid fa-square-check text-[#FFD700] mt-0.5 shrink-0" aria-hidden="true"></i>
                                <span><strong>Cashback Rp 200.000</strong> &amp; harga lebih hemat</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <i class="fa-solid fa-square-check text-[#FFD700] mt-0.5 shrink-0" aria-hidden="true"></i>
                                <span><strong>Prioritas booking jadwal</strong> untuk tim Anda</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <i class="fa-solid fa-square-check text-[#FFD700] mt-0.5 shrink-0" aria-hidden="true"></i>
                                <span><strong>Dapat slot turnamen antar member</strong></span>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="p-5 pt-0">
                    <a href="https://wa.me/6285133463626?text={{ rawurlencode('Halo Pengelola Mekar Jaya Mini Soccer, saya tertarik daftar MEMBER (bayar full 4 jam main di awal, cashback Rp 200.000, free 1 dus air mineral setiap main & prioritas booking). Mohon info jadwal yang tersedia.') }}"
                       target="_blank" rel="noopener noreferrer"
                       class="w-full btn-yellow text-sm">
                        <i class="fa-brands fa-whatsapp text-base" aria-hidden="true"></i> Daftar Member via WhatsApp
                    </a>
                </div>
            </div>
        </div>

        <!-- Interactive Quick Booking Calculator + Tata Cara Booking & DP Rp 50.000/jam -->
        <div id="mini-soccer-booking" class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch reveal-on-scroll">
            <!-- Quick Calculator (7 cols) -->
            <div class="lg:col-span-7 border-2 border-[#FFFFFF] bg-[#1A1A1A] p-5 sm:p-6 space-y-5">
                <div class="border-b border-[#333333] pb-4">
                    <span class="text-xs font-mono font-bold text-[#FFD700] uppercase tracking-wider block">Booking Cepat via WhatsApp</span>
                    <h3 class="text-xl sm:text-2xl font-bold text-white mt-1">Hitung Tarif &amp; Pesan Slot Main</h3>
                    <p class="text-xs text-[#D4D4D4] mt-1">
                        Pilih tanggal, jam mulai, dan durasi main. DP minimal <strong class="text-white">Rp 50.000/jam</strong> (siapa cepat dia dapat).
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label for="ms-date" class="block text-[11px] font-mono font-bold text-[#FFD700] uppercase tracking-wider mb-1.5">Tanggal Main</label>
                        <input type="date" id="ms-date" value="{{ date('Y-m-d') }}" min="{{ date('Y-m-d') }}"
                               class="w-full p-2.5 border-2 border-[#FFFFFF] bg-[#111111] text-white font-mono text-xs font-bold">
                    </div>
                    <div>
                        <label for="ms-start-hour" class="block text-[11px] font-mono font-bold text-[#FFD700] uppercase tracking-wider mb-1.5">Jam Mulai</label>
                        <select id="ms-start-hour" class="w-full p-2.5 border-2 border-[#FFFFFF] bg-[#111111] text-white font-mono text-xs font-bold">
                            @for($h = 6; $h <= 23; $h++)
                                <option value="{{ $h }}" {{ $h === 19 ? 'selected' : '' }}>{{ str_pad($h, 2, '0', STR_PAD_LEFT) }}.00 WIB</option>
                            @endfor
                        </select>
                    </div>
                    <div>
                        <label for="ms-duration" class="block text-[11px] font-mono font-bold text-[#FFD700] uppercase tracking-wider mb-1.5">Durasi Main</label>
                        <select id="ms-duration" class="w-full p-2.5 border-2 border-[#FFFFFF] bg-[#111111] text-white font-mono text-xs font-bold">
                            <option value="1">1 Jam</option>
                            <option value="2" selected>2 Jam</option>
                            <option value="3">3 Jam</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 bg-[#111111] border-2 border-[#FFFFFF] p-4 font-mono">
                    <div>
                        <span class="text-[10px] text-[#D4D4D4] uppercase block">Kategori Hari</span>
                        <span id="ms-calc-day" class="text-sm font-bold text-white mt-0.5 block">-</span>
                    </div>
                    <div>
                        <span class="text-[10px] text-[#D4D4D4] uppercase block">Estimasi Total</span>
                        <span id="ms-calc-total" class="text-lg font-bold text-[#FFD700] mt-0.5 block">-</span>
                    </div>
                    <div>
                        <span class="text-[10px] text-[#D4D4D4] uppercase block">Minimal DP (50rb/jam)</span>
                        <span id="ms-calc-dp" class="text-lg font-bold text-[#FF8C00] mt-0.5 block">Rp 100.000</span>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row gap-3">
                    <a id="ms-wa-booking-btn" href="https://wa.me/6285133463626" target="_blank" rel="noopener noreferrer"
                       class="flex-1 btn-primary text-sm py-3.5 px-5 border-2 border-[#FFFFFF]">
                        <i class="fa-brands fa-whatsapp text-base" aria-hidden="true"></i>
                        <span>Booking Slot Ini via WhatsApp</span>
                    </a>
                    <a href="https://docs.google.com/spreadsheets/d/1p2xO22A9bMoliMenX5JK3Vyh8ujR-D0sg2WB0KfyXV8/htmlview#gid=0"
                       target="_blank" rel="noopener noreferrer"
                       class="btn-secondary text-xs py-3.5 px-4 shrink-0">
                        <i class="fa-solid fa-calendar-check text-xs" aria-hidden="true"></i> Cek Sheet Jadwal
                    </a>
                </div>
            </div>

            <!-- QRIS & Tata Cara Booking Lapang (5 cols) -->
            <div class="lg:col-span-5 border-2 border-[#FFFFFF] bg-[#1A1A1A] p-5 sm:p-6 flex flex-col justify-between gap-4">
                <div class="flex flex-col sm:flex-row lg:flex-row items-start gap-4">
                    <img src="{{ asset('images/qris-mekarjaya.jpg') }}" alt="QRIS Mini Soccer MJ Subang" class="w-28 shrink-0 border-2 border-[#FFFFFF] bg-white">
                    <div class="space-y-2 text-xs">
                        <span class="inline-block px-2 py-0.5 bg-[#FFD700] text-[#111111] font-mono font-bold uppercase">Tata Cara Booking</span>
                        <h4 class="font-bold text-white text-sm">DP Minimal Rp 50.000/Jam via QRIS</h4>
                        <ol class="space-y-1 text-[#D4D4D4] list-decimal list-inside leading-relaxed">
                            <li>Cek jadwal kosong di link Google Sheet.</li>
                            <li>Pilih jadwal &rarr; infokan ke admin via WhatsApp.</li>
                            <li>Transfer <strong class="text-white">DP min. Rp 50.000/jam</strong> ke QRIS <strong class="text-[#FFD700]">MINI SOCCER MJ SUBANG</strong> (siapa cepat dia dapat).</li>
                            <li>Jadwal fix setelah DP terkonfirmasi.</li>
                        </ol>
                    </div>
                </div>
                <div class="border-t border-[#333333] pt-3 space-y-1.5 text-[11px] font-mono">
                    <p class="text-[#FFD700] font-bold">
                        <i class="fa-solid fa-triangle-exclamation mr-1" aria-hidden="true"></i> Reschedule maksimal H-2. Lewat dari itu = cancel &amp; DP hangus.
                    </p>
                    <div class="text-[#D4D4D4] flex items-center justify-between gap-2">
                        <span>NMID: ID1024355164350</span>
                        <span class="text-white font-bold">0851-3346-3626</span>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>


<!-- SECTION 4: TIM PELATIH (Asymmetric Featured Head Coach + Horizontal Staff Stack) -->
<section id="pelatih" class="relative py-14 sm:py-16 lg:py-20 bg-[#FFFFFF] border-b-2 border-[#111111]">
    <div class="max-w-[1280px] mx-auto px-4 sm:px-6">

        <div class="max-w-3xl mb-10 reveal-on-scroll">
            <span class="text-xs font-mono font-bold text-[#C83600] uppercase tracking-wider block">Tim Profesional MJFA</span>
            <h2 class="text-2xl sm:text-4xl font-bold text-[#111111] tracking-tight mt-1">
                Coaching Staff &amp; Struktur Organisasi
            </h2>
            <p class="text-[#525252] mt-2 text-sm sm:text-base max-w-[72ch] leading-relaxed">
                Jajaran pelatih berlisensi PSSI, tim analisis performa, serta manajemen Mekar Jaya Football Academy yang mendampingi tumbuh kembang pemain.
            </p>
        </div>

        <!-- Asymmetric [6 cols Featured] + [6 cols Stacked Horizontals] (NO 3 Equal Columns!) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            @foreach($coaches as $coach)
                @if($loop->first)
                    <div class="lg:col-span-6 lg:row-span-2 bg-[#FFFFFF] border-2 border-[#111111] shadow-[0_2px_8px_rgba(0,0,0,0.08)] flex flex-col justify-between destijl-hover-card reveal-on-scroll stagger-1">
                        <div>
                            <div class="bg-[#FF4500] text-[#000000] border-b-2 border-[#111111] px-5 py-3 flex items-center justify-between text-xs font-mono font-bold uppercase tracking-wider">
                                <span><i class="fa-solid fa-certificate mr-1.5" aria-hidden="true"></i> {{ $coach->license }}</span>
                                <span>HEAD COACH</span>
                            </div>

                            <div class="p-6 sm:p-8 flex flex-col sm:flex-row gap-6 items-start">
                                <div class="w-40 h-44 shrink-0 border-2 border-[#111111] bg-[#FFFACD] overflow-hidden">
                                    @if($coach->photo && file_exists(public_path($coach->photo)))
                                        <img src="{{ asset($coach->photo) }}" alt="{{ $coach->name }}" class="w-full h-full object-cover object-top">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center bg-[#FFD700] text-[#111111] text-4xl font-mono font-bold">
                                            {{ strtoupper(substr($coach->name, 0, 1)) }}
                                        </div>
                                    @endif
                                </div>

                                <div class="space-y-3 min-w-0">
                                    <h3 class="font-bold text-[#111111] text-2xl leading-tight">{{ $coach->name }}</h3>
                                    <p class="text-sm font-bold text-[#C83600]">{{ $coach->role_title }}</p>
                                    <p class="text-xs sm:text-sm text-[#525252] leading-relaxed">
                                        Memimpin kurikulum latihan usia dini berdasarkan Roadmap 4 Fase MJFA, evaluasi rapot teknik per 3 bulan, serta persiapan kompetisi regional &amp; nasional.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="px-6 py-4 bg-[#FFFACD] border-t-2 border-[#111111] flex flex-wrap items-center justify-between gap-3 text-xs">
                            <span class="font-mono font-bold text-[#111111]">
                                <i class="fa-solid fa-clock-rotate-left text-[#C83600] mr-1.5" aria-hidden="true"></i> Pengalaman {{ $coach->experience_years }} Tahun
                            </span>
                            @if($coach->phone)
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $coach->phone) }}?text=Halo%20{{ urlencode($coach->name) }},%20saya%20ingin%20bertanya%20mengenai%20latihan%20di%20Mekar%20Jaya%20Football%20Academy"
                                   target="_blank"
                                   class="btn-blue text-xs py-2 px-4">
                                    <i class="fa-brands fa-whatsapp text-sm" aria-hidden="true"></i> Konsultasi Coach
                                </a>
                            @endif
                        </div>
                    </div>
                @else
                    <div class="lg:col-span-6 bg-[#FFFFFF] border-2 border-[#111111] shadow-[0_2px_8px_rgba(0,0,0,0.08)] flex flex-col sm:flex-row items-stretch destijl-hover-card reveal-on-scroll stagger-{{ ($loop->iteration % 3) + 1 }}">
                        <div class="sm:w-40 h-48 sm:h-auto shrink-0 border-b-2 sm:border-b-0 sm:border-r-2 border-[#111111] bg-[#FFFACD] overflow-hidden">
                            @if($coach->photo && file_exists(public_path($coach->photo)))
                                <img src="{{ asset($coach->photo) }}" alt="{{ $coach->name }}" class="w-full h-full object-cover object-top">
                            @else
                                <div class="w-full h-full flex items-center justify-center bg-[#FF8C00] text-[#111111] text-3xl font-mono font-bold">
                                    {{ strtoupper(substr($coach->name, 0, 1)) }}
                                </div>
                            @endif
                        </div>

                        <div class="p-5 flex-grow flex flex-col justify-between gap-4">
                            <div class="space-y-2">
                                <span class="inline-block px-2.5 py-0.5 border border-[#111111] bg-[#FFD700] text-[#111111] text-[11px] font-mono font-bold uppercase">
                                    {{ $coach->license }}
                                </span>
                                <h3 class="font-bold text-[#111111] text-lg leading-tight">{{ $coach->name }}</h3>
                                <p class="text-xs font-medium text-[#525252]">{{ $coach->role_title }}</p>
                            </div>

                            <div class="pt-3 border-t border-[#D4D4D4] flex items-center justify-between gap-3 text-xs">
                                <span class="font-mono font-bold text-[#111111]">
                                    <i class="fa-solid fa-clock-rotate-left text-[#C83600] mr-1" aria-hidden="true"></i> {{ $coach->experience_years }} Th Pengalaman
                                </span>
                                @if($coach->phone)
                                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $coach->phone) }}?text=Halo%20{{ urlencode($coach->name) }},%20saya%20ingin%20bertanya%20mengenai%20latihan%20di%20Mekar%20Jaya%20Football%20Academy"
                                       target="_blank"
                                       class="min-h-[44px] px-3.5 py-2 border-2 border-[#111111] bg-[#FFFFFF] hover:bg-[#FFD700] text-[#111111] font-bold inline-flex items-center gap-1.5 transition-colors">
                                        <i class="fa-brands fa-whatsapp text-sm text-[#166534]" aria-hidden="true"></i>
                                        <span>Konsultasi</span>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>

        <!-- Struktur Organisasi Manajemen Mekar Jaya -->
        <div class="mt-10 border-2 border-[#111111] bg-[#F4F4F4] p-6 space-y-4 reveal-on-scroll">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b-2 border-[#111111] pb-3">
                <h3 class="font-bold text-[#111111] text-base sm:text-lg">Struktur Organisasi Mekar Jaya</h3>
                <span class="font-mono text-xs font-bold bg-[#111111] text-[#FFD700] px-2.5 py-0.5 self-start sm:self-center">MANAJEMEN AKADEMI</span>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                @foreach([
                    ['name' => 'Lita Triana Novianti, S.A.P.', 'role' => 'Founder Mekar Jaya'],
                    ['name' => 'M. Virgi Haikal, S.E.', 'role' => 'Manager Mekar Jaya'],
                    ['name' => 'Khusnul Khansa, S.A.P.', 'role' => 'Bendahara Umum'],
                    ['name' => 'Noorul Hafiz, S.Ak.', 'role' => 'Sekretaris Umum'],
                    ['name' => 'H. Subayu Fadilla Akbar', 'role' => 'Media & Marketing'],
                ] as $org)
                    <div class="bg-[#FFFFFF] border-2 border-[#111111] p-3.5 space-y-1">
                        <span class="text-[10px] font-mono font-bold text-[#C83600] uppercase block">{{ $org['role'] }}</span>
                        <span class="font-bold text-xs sm:text-sm text-[#111111] block leading-snug">{{ $org['name'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>

    </div>
</section>

<!-- SECTION 4B: PERAN ORANG TUA, PEMBAGIAN TANGGUNG JAWAB & JANJI PEMAIN -->
<section class="relative py-14 sm:py-16 lg:py-20 bg-[#F4F4F4] border-b-2 border-[#111111]">
    <div class="max-w-[1280px] mx-auto px-4 sm:px-6 space-y-10">

        <!-- Peran Orang Tua (6 Poin) -->
        <div>
            <div class="max-w-3xl mb-8 reveal-on-scroll">
                <span class="text-xs font-mono font-bold text-[#C83600] uppercase tracking-wider block">Sinergi Pembinaan</span>
                <h2 class="text-2xl sm:text-3xl font-bold text-[#111111] tracking-tight mt-1">
                    Peran Orang Tua Mekar Jaya Football Academy
                </h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 reveal-on-scroll">
                @foreach([
                    ['no' => '01', 'title' => 'Memberikan Dukungan & Motivasi', 'desc' => 'Mendukung anak dalam proses latihan, memberi semangat saat kesulitan, dan tidak menjatuhkan mental anak ketika melakukan kesalahan.'],
                    ['no' => '02', 'title' => 'Menanamkan Kedisiplinan', 'desc' => 'Membiasakan anak datang tepat waktu, mempersiapkan perlengkapan latihan, menjaga kebersihan, dan bertanggung jawab atas kewajibannya.'],
                    ['no' => '03', 'title' => 'Tidak Memberikan Tekanan Berlebihan', 'desc' => 'Jangan menjadikan sepak bola sebagai beban. Hindari tuntutan harus selalu menang, mencetak gol, atau selalu menjadi pemain inti.'],
                    ['no' => '04', 'title' => 'Menghormati Keputusan Pelatih', 'desc' => 'Memberikan kepercayaan kepada pelatih dalam menentukan program latihan, posisi bermain, waktu bermain, dan evaluasi perkembangan anak.'],
                    ['no' => '05', 'title' => 'Menjadi Teladan Etika & Sportivitas', 'desc' => 'Menunjukkan sikap sopan kepada pelatih, wasit, pemain lawan, dan sesama orang tua. Anak akan meniru perilaku yang mereka lihat.'],
                    ['no' => '06', 'title' => 'Memperhatikan Kesehatan & Kebutuhan', 'desc' => 'Memastikan anak mendapat istirahat cukup, makanan bergizi, hidrasi, serta keseimbangan antara pendidikan, keluarga, dan sepak bola.'],
                ] as $role)
                    <div class="bg-[#FFFFFF] border-2 border-[#111111] p-5 space-y-2">
                        <span class="inline-block px-2 py-0.5 bg-[#FFD700] text-[#111111] border border-[#111111] font-mono text-xs font-bold">{{ $role['no'] }}</span>
                        <h3 class="font-bold text-sm sm:text-base text-[#111111]">{{ $role['title'] }}</h3>
                        <p class="text-xs text-[#525252] leading-relaxed">{{ $role['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Pembagian Tanggung Jawab + Janji Pemain -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 reveal-on-scroll">
            <div class="lg:col-span-5 bg-[#FFFFFF] border-2 border-[#111111] p-6 space-y-4">
                <span class="inline-block px-2.5 py-0.5 bg-[#FF8C00] text-[#111111] border border-[#111111] font-mono text-[11px] font-bold uppercase">Sinergi 3 Pihak</span>
                <h3 class="font-bold text-lg text-[#111111]">Pembagian Tanggung Jawab</h3>
                <div class="space-y-3 text-xs">
                    <div class="border-l-4 border-[#FFD700] pl-3">
                        <strong class="font-mono uppercase text-[#111111] block">Orang Tua</strong>
                        <span class="text-[#525252]">Pendidikan karakter di rumah, dukungan moral, kesehatan, dan kedisiplinan.</span>
                    </div>
                    <div class="border-l-4 border-[#FF8C00] pl-3">
                        <strong class="font-mono uppercase text-[#111111] block">Pelatih</strong>
                        <span class="text-[#525252]">Pendidikan teknik, taktik, fisik, mental, dan evaluasi kemampuan.</span>
                    </div>
                    <div class="border-l-4 border-[#111111] pl-3">
                        <strong class="font-mono uppercase text-[#111111] block">Akademi</strong>
                        <span class="text-[#525252]">Sistem pendidikan, kurikulum, kompetisi, fasilitas, dan pengawasan perkembangan.</span>
                    </div>
                </div>
                <p class="text-[11px] font-mono font-bold text-[#111111] bg-[#FFFACD] border border-[#111111] p-2.5">
                    Ketiganya harus berjalan beriringan demi kepentingan terbaik anak.
                </p>
            </div>

            <div class="lg:col-span-7 bg-[#111111] text-white border-2 border-[#111111] p-6 space-y-4 flex flex-col justify-between">
                <div class="space-y-3">
                    <span class="inline-block px-2.5 py-0.5 bg-[#FFD700] text-[#111111] font-mono text-[11px] font-bold uppercase">Komitmen Karakter</span>
                    <h3 class="font-bold text-lg text-white">Janji Pemain Mekar Jaya Football Academy</h3>
                    <ol class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-2 text-xs text-[#D4D4D4] list-decimal list-inside">
                        <li>Menjadi anak yang berbakti kepada orang tua.</li>
                        <li>Menghormati orang tua, pelatih, teman, dan sesama.</li>
                        <li>Menjunjung tinggi kejujuran dan sportivitas.</li>
                        <li>Menjaga disiplin dan bertanggung jawab.</li>
                        <li>Tidak sombong ketika menang dan tidak menyerah ketika kalah.</li>
                        <li>Menjaga nama baik keluarga dan Akademi.</li>
                        <li class="sm:col-span-2">Berusaha menjadi pribadi yang lebih baik setiap hari.</li>
                    </ol>
                </div>
                <div class="border-t border-[#333333] pt-3 text-xs font-mono">
                    <span class="text-[#D4D4D4]">Kami berlatih untuk menjadi pemain hebat, tetapi</span>
                    <strong class="text-[#FFD700] block mt-0.5 uppercase">Kami tumbuh untuk menjadi manusia yang bermanfaat.</strong>
                </div>
            </div>
        </div>

    </div>
</section>


<!-- SECTION 5: FORM PENDAFTARAN SISWA BARU (De Stijl Form + Auto-KU + Live KK Preview) -->
<section id="pendaftaran" class="relative py-14 sm:py-16 lg:py-20 bg-[#FFFFFF]">
    <div class="max-w-4xl mx-auto px-4 sm:px-6">

        <div class="mb-8 border-b-2 border-[#111111] pb-6 reveal-on-scroll">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                <div>
                    <span class="text-xs font-mono font-bold text-[#C83600] uppercase tracking-wider block">Formulir Pendaftaran</span>
                    <h2 class="text-2xl sm:text-4xl font-bold text-[#111111] tracking-tight mt-1">
                        Pendaftaran Siswa Baru SSB
                    </h2>
                    <p class="text-[#525252] text-sm sm:text-base mt-2 max-w-[68ch]">
                        Isi data calon siswa, unggah foto Kartu Keluarga (KK), dan lampirkan bukti transfer SPP bulan pertama.
                    </p>
                </div>
                <a href="{{ route('public.registration.status') }}" class="btn-secondary text-xs py-2.5 px-4 shrink-0 self-start sm:self-end">
                    <i class="fa-solid fa-magnifying-glass text-xs" aria-hidden="true"></i> Cek Status / Revisi Pendaftaran
                </a>
            </div>

            <!-- Interactive 3-Part Progress Indicator Strip -->
            <div class="grid grid-cols-3 border-2 border-[#111111] bg-[#111111] gap-[2px] mt-6 text-xs font-mono font-bold" id="reg-step-indicator">
                <div data-step="1" class="step-pill bg-[#FF4500] text-[#000000] p-3 text-center">1. Data Siswa</div>
                <div data-step="2" class="step-pill bg-[#FFFFFF] text-[#111111] p-3 text-center">2. Data Orang Tua</div>
                <div data-step="3" class="step-pill bg-[#FFFFFF] text-[#111111] p-3 text-center">3. KK &amp; Bukti Transfer</div>
            </div>
        </div>

        <!-- Alert Success Notification -->
        @if(session('success'))
            <x-alert type="success" title="Pendaftaran Berhasil!" class="mb-8">
                <p class="leading-relaxed">{{ session('success') }}</p>
                <div class="mt-3 pt-3 border-t border-[#166534]/30 flex flex-wrap items-center justify-between gap-3 text-[#14532D] text-xs font-bold">
                    <span class="inline-flex items-center gap-2">
                        <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
                        <span>Pengurus SSB akan memverifikasi data, KK, dan bukti transfer Anda.</span>
                    </span>
                    @if(session('registration_code'))
                        <a href="{{ route('public.registration.status', ['code' => session('registration_code')]) }}"
                           class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-[#166534] text-white border border-[#111111] hover:bg-[#14532D] transition-colors">
                            <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i> Pantau Status ({{ session('registration_code') }})
                        </a>
                    @endif
                </div>
            </x-alert>
        @endif

        <!-- Alert Error Notification -->
        @if($errors->any())
            <x-alert type="error" title="Mohon Periksa Kembali Formulir Anda" class="mb-8">
                <p class="mb-2 font-bold text-[#111111]">Terdapat beberapa kesalahan pengisian formulir:</p>
                <ul class="list-disc list-inside space-y-1 text-xs text-[#111111]">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </x-alert>
        @endif

        <div class="bg-[#FFFFFF] p-6 sm:p-10 border-2 border-[#111111] shadow-[0_2px_8px_rgba(0,0,0,0.08)] reveal-on-scroll">
            <form id="registration-form" action="{{ route('public.register') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                @csrf

                <!-- Step 1 -->
                <fieldset data-reg-step="1" class="space-y-5">
                    <legend class="w-full font-bold text-[#111111] text-base border-b-2 border-[#111111] pb-3 flex items-center gap-3">
                        <span class="w-7 h-7 bg-[#FF4500] text-[#000000] border-2 border-[#111111] flex items-center justify-center text-xs font-mono font-bold">1</span>
                        Data Calon Siswa
                    </legend>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="full_name" class="block text-xs font-bold text-[#111111] uppercase tracking-wider mb-1.5">Nama Lengkap Siswa *</label>
                            <input type="text" id="full_name" name="full_name" required value="{{ old('full_name') }}"
                                   autocomplete="name" placeholder="Contoh: Muhammad Fatih"
                                   class="ds-input">
                        </div>

                        <div>
                            <label for="position_preference" class="block text-xs font-bold text-[#111111] uppercase tracking-wider mb-1.5">Posisi Yang Diminati *</label>
                            <select id="position_preference" name="position_preference" required class="ds-input">
                                <option value="Gelandang" {{ old('position_preference') == 'Gelandang' ? 'selected' : '' }}>Gelandang (Midfielder)</option>
                                <option value="Striker" {{ old('position_preference') == 'Striker' ? 'selected' : '' }}>Striker (Forward)</option>
                                <option value="Penyerang Sayap" {{ old('position_preference') == 'Penyerang Sayap' ? 'selected' : '' }}>Penyerang Sayap (Winger)</option>
                                <option value="Bek Tengah" {{ old('position_preference') == 'Bek Tengah' ? 'selected' : '' }}>Bek Tengah (Center Back)</option>
                                <option value="Bek Sayap" {{ old('position_preference') == 'Bek Sayap' ? 'selected' : '' }}>Bek Sayap (Full Back)</option>
                                <option value="Kiper" {{ old('position_preference') == 'Kiper' ? 'selected' : '' }}>Kiper (Goalkeeper)</option>
                            </select>
                        </div>

                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <label for="jersey_size" class="block text-xs font-bold text-[#111111] uppercase tracking-wider">Ukuran Jersey Tim *</label>
                                <button type="button" onclick="openJerseyModal()"
                                        class="text-xs text-[#C83600] hover:underline font-mono font-bold inline-flex items-center gap-1 cursor-pointer">
                                    <i class="fa-solid fa-ruler-combined text-[11px]" aria-hidden="true"></i> Panduan Ukuran
                                </button>
                            </div>
                            <select id="jersey_size" name="jersey_size" required class="ds-input">
                                <option value="S" {{ old('jersey_size') == 'S' ? 'selected' : '' }}>S (Ukuran Anak / Kecil)</option>
                                <option value="M" {{ old('jersey_size', 'M') == 'M' ? 'selected' : '' }}>M (Ukuran Sedang)</option>
                                <option value="L" {{ old('jersey_size') == 'L' ? 'selected' : '' }}>L (Ukuran Besar)</option>
                                <option value="XL" {{ old('jersey_size') == 'XL' ? 'selected' : '' }}>XL (Ukuran Extra Large)</option>
                                <option value="XXL" {{ old('jersey_size') == 'XXL' ? 'selected' : '' }}>XXL</option>
                            </select>
                            <div id="jersey-size-suggestion" class="hidden"></div>
                        </div>

                        <div>
                            <label for="birth_place" class="block text-xs font-bold text-[#111111] uppercase tracking-wider mb-1.5">Tempat Lahir *</label>
                            <input type="text" id="birth_place" name="birth_place" required value="{{ old('birth_place', 'Subang') }}"
                                   class="ds-input">
                        </div>

                        <div>
                            <label for="height_cm" class="block text-xs font-bold text-[#111111] uppercase tracking-wider mb-1.5">Tinggi Badan (cm)</label>
                            <input type="number" id="height_cm" name="height_cm" value="{{ old('height_cm') }}" min="30" max="250"
                                   placeholder="Contoh: 145"
                                   class="ds-input font-mono">
                        </div>

                        <div>
                            <label for="weight_kg" class="block text-xs font-bold text-[#111111] uppercase tracking-wider mb-1.5">Berat Badan (kg)</label>
                            <input type="number" id="weight_kg" name="weight_kg" value="{{ old('weight_kg') }}" min="10" max="200"
                                   placeholder="Contoh: 38"
                                   class="ds-input font-mono">
                        </div>

                        <div class="sm:col-span-2">
                            <label for="birth_date" class="block text-xs font-bold text-[#111111] uppercase tracking-wider mb-1.5">Tanggal Lahir *</label>
                            <input type="date" id="birth_date" name="birth_date" required value="{{ old('birth_date') }}"
                                   aria-describedby="auto-ku-helper"
                                   class="ds-input font-mono font-bold">
                            <!-- Live Auto-KU Helper Output -->
                            <div id="auto-ku-helper" aria-live="polite" class="hidden mt-2.5 p-3 bg-[#FFD700] border-2 border-[#111111] text-xs text-[#111111] flex flex-wrap items-center justify-between gap-2">
                                <span id="auto-ku-text" class="font-bold"></span>
                                <span id="auto-ku-badge" class="bg-[#FF8C00] text-[#111111] px-2.5 py-0.5 font-mono font-bold border border-[#111111]"></span>
                            </div>
                        </div>

                        <div class="sm:col-span-2">
                            <label for="school_name" class="block text-xs font-bold text-[#111111] uppercase tracking-wider mb-1.5">Nama Sekolah Asal</label>
                            <input type="text" id="school_name" name="school_name" value="{{ old('school_name') }}"
                                   placeholder="Contoh: SDN Dangdeur 1 Subang"
                                   class="ds-input">
                        </div>
                    </div>
                </fieldset>

                <!-- Step 2 -->
                <fieldset data-reg-step="2" class="space-y-5">
                    <legend class="w-full font-bold text-[#111111] text-base border-b-2 border-[#111111] pb-3 flex items-center gap-3">
                        <span class="w-7 h-7 bg-[#FF8C00] text-[#111111] border-2 border-[#111111] flex items-center justify-center text-xs font-mono font-bold">2</span>
                        Data Orang Tua / Wali
                    </legend>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="parent_name" class="block text-xs font-bold text-[#111111] uppercase tracking-wider mb-1.5">Nama Orang Tua / Wali *</label>
                            <input type="text" id="parent_name" name="parent_name" required value="{{ old('parent_name') }}"
                                   autocomplete="name" placeholder="Nama Ibu / Bapak"
                                   class="ds-input">
                        </div>

                        <div>
                            <label for="parent_phone" class="block text-xs font-bold text-[#111111] uppercase tracking-wider mb-1.5">No. WhatsApp Orang Tua *</label>
                            <input type="tel" id="parent_phone" name="parent_phone" required value="{{ old('parent_phone') }}"
                                   inputmode="tel" autocomplete="tel" placeholder="0851-XXXX-XXXX"
                                   class="ds-input font-mono">
                        </div>

                        <div class="sm:col-span-2">
                            <label for="address" class="block text-xs font-bold text-[#111111] uppercase tracking-wider mb-1.5">Alamat Lengkap</label>
                            <textarea id="address" name="address" rows="2" autocomplete="street-address" placeholder="Desa / Kecamatan di Subang..."
                                      class="ds-input min-h-[80px]">{{ old('address') }}</textarea>
                        </div>

                        <div class="sm:col-span-2">
                            <label for="health_notes" class="block text-xs font-bold text-[#111111] uppercase tracking-wider mb-1.5">Catatan Kesehatan (Jika Ada)</label>
                            <input type="text" id="health_notes" name="health_notes" value="{{ old('health_notes') }}"
                                   placeholder="Contoh: Tidak ada alergi atau riwayat asma"
                                   class="ds-input">
                        </div>
                    </div>
                </fieldset>

                <!-- Step 3 -->
                <fieldset data-reg-step="3" class="space-y-5">
                    <legend class="w-full font-bold text-[#111111] text-base border-b-2 border-[#111111] pb-3 flex items-center gap-3">
                        <span class="w-7 h-7 bg-[#FFD700] text-[#111111] border-2 border-[#111111] flex items-center justify-center text-xs font-mono font-bold">3</span>
                        Dokumen Persyaratan &amp; Pembayaran SPP Bulan Pertama
                    </legend>

                    <div class="space-y-5">
                        <div>
                            <label for="kk_document" class="block text-xs font-bold text-[#111111] uppercase tracking-wider mb-1.5">
                                Upload Dokumen Kartu Keluarga (KK) *
                            </label>
                            <p id="kk-format-hint" class="text-xs text-[#525252] mb-2">
                                Pastikan tulisan nama dan tanggal lahir terbaca jelas. Format: JPG, JPEG, PNG, atau WEBP.
                            </p>
                            <input type="file" id="kk_document" name="kk_document" required
                                   accept="image/jpeg,image/png,image/webp,image/jpg"
                                   aria-describedby="kk-format-hint"
                                   class="w-full p-2.5 border-2 border-[#111111] bg-[#FFFACD] text-[#111111] text-xs file:mr-4 file:py-2.5 file:px-4 file:border-2 file:border-[#111111] file:text-xs file:font-bold file:bg-[#FF8C00] file:text-[#111111] hover:file:bg-[#FFA500] cursor-pointer">

                            <!-- Live KK Preview Box (Hidden until file selected) -->
                            <div id="kk-preview-card" class="hidden mt-3 border-2 border-[#111111] bg-[#FFFACD] p-4 space-y-3">
                                <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4">
                                    <img id="kk-preview-img" src="" alt="Preview dokumen Kartu Keluarga" class="w-32 h-24 object-contain bg-white border-2 border-[#111111] shrink-0">
                                    <div class="flex-grow min-w-0 space-y-1.5 text-xs">
                                        <p id="kk-file-name" class="font-bold text-[#111111] truncate"></p>
                                        <p id="kk-file-meta" class="font-mono text-[#525252]"></p>
                                        <span id="kk-file-status" class="inline-block px-2.5 py-0.5 text-[11px] font-bold border border-[#111111]"></span>
                                    </div>
                                    <button type="button" id="kk-clear-btn" class="btn-secondary text-xs py-2 px-3.5 shrink-0">
                                        Ganti / Hapus Foto
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- QRIS Payment Information Box -->
                        <div class="border-2 border-[#111111] bg-[#FFFFFF] grid grid-cols-1 sm:grid-cols-12">
                            <div class="sm:col-span-5 bg-[#FFFACD] border-b-2 sm:border-b-0 sm:border-r-2 border-[#111111] p-4 flex flex-col items-center justify-center text-center gap-2">
                                <img src="{{ asset('images/qris-mekarjaya.jpg') }}" alt="QRIS Mini Soccer MJ Subang" class="w-44 max-w-full border-2 border-[#111111] bg-white">
                                <span class="text-[11px] font-mono font-bold text-[#111111]">MINI SOCCER MJ SUBANG</span>
                                <span class="text-[10px] font-mono text-[#525252]">NMID: ID1024355164350</span>
                            </div>
                            <div class="sm:col-span-7 p-4 sm:p-5 flex flex-col justify-between gap-3">
                                <div class="space-y-2">
                                    <span class="inline-block px-2 py-0.5 bg-[#FFD700] text-[#111111] border border-[#111111] font-mono font-bold text-[11px] uppercase">
                                        Pembayaran SPP Bulan Pertama
                                    </span>
                                    <h4 class="font-bold text-sm sm:text-base text-[#111111]">
                                        Transfer via QRIS Sebelum Kirim Formulir
                                    </h4>
                                    <p class="text-xs text-[#525252] leading-relaxed">
                                        Saat mendaftar, siswa langsung membayar SPP bulan pertama sesuai kelompok umur (tanpa biaya pendaftaran tambahan).
                                    </p>
                                </div>

                                <div id="reg-spp-fee-box" class="bg-[#F4F4F4] border-2 border-[#111111] p-3 flex items-center justify-between gap-3 transition-colors">
                                    <span class="text-xs font-bold text-[#111111]">Nominal SPP:</span>
                                    <span id="reg-spp-fee" class="font-mono font-bold text-base sm:text-lg text-[#111111]">
                                        {{ $sppFallbackText }}
                                    </span>
                                </div>

                                <p class="text-[11px] text-[#525252]">
                                    Nominal otomatis menyesuaikan saat Anda mengisi tanggal lahir siswa pada Bagian 1.
                                </p>
                            </div>
                        </div>

                        <!-- Upload Bukti Transfer -->
                        <div>
                            <label for="payment_proof" class="block text-xs font-bold text-[#111111] uppercase tracking-wider mb-1.5">
                                Upload Bukti Transfer Pembayaran SPP *
                            </label>
                            <p id="payment-proof-hint" class="text-xs text-[#525252] mb-2">
                                Unggah screenshot atau foto bukti transfer QRIS yang menampilkan nominal dan tanggal transaksi.
                            </p>
                            <input type="file" id="payment_proof" name="payment_proof" required
                                   accept="image/jpeg,image/png,image/webp,image/jpg"
                                   aria-describedby="payment-proof-hint"
                                   class="w-full p-2.5 border-2 border-[#111111] bg-[#FFFACD] text-[#111111] text-xs file:mr-4 file:py-2.5 file:px-4 file:border-2 file:border-[#111111] file:text-xs file:font-bold file:bg-[#FF8C00] file:text-[#111111] hover:file:bg-[#FFA500] cursor-pointer">

                            <div id="payment-proof-preview-card" class="hidden mt-3 border-2 border-[#111111] bg-[#FFFACD] p-4 space-y-3">
                                <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4">
                                    <img id="payment-proof-preview-img" src="" alt="Preview bukti transfer SPP" class="w-32 h-24 object-contain bg-white border-2 border-[#111111] shrink-0">
                                    <div class="flex-grow min-w-0 space-y-1.5 text-xs">
                                        <p id="payment-proof-file-name" class="font-bold text-[#111111] truncate"></p>
                                        <p id="payment-proof-file-meta" class="font-mono text-[#525252]"></p>
                                        <span id="payment-proof-file-status" class="inline-block px-2.5 py-0.5 text-[11px] font-bold border border-[#111111]"></span>
                                    </div>
                                    <button type="button" id="payment-proof-clear-btn" class="btn-secondary text-xs py-2 px-3.5 shrink-0">
                                        Ganti / Hapus Foto
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Checkbox Persetujuan Syarat & Ketentuan -->
                        <div class="p-4 bg-[#FFFACD] border-2 border-[#111111] border-l-[6px] border-l-[#FF8C00]">
                            <label for="terms_agreement" class="flex items-start gap-3 text-xs sm:text-sm text-[#111111] cursor-pointer">
                                <input type="checkbox" id="terms_agreement" name="terms_agreement" value="1" required {{ old('terms_agreement') ? 'checked' : '' }}
                                       class="mt-1 h-5 w-5 shrink-0 border-2 border-[#111111] accent-[#FF8C00] cursor-pointer">
                                <span class="leading-relaxed">
                                    Saya menyatakan bahwa seluruh data yang diisi adalah benar, bukti transfer valid, dan saya menyetujui
                                    <button type="button" onclick="openPrivacyModal()" class="font-bold text-[#C83600] underline underline-offset-2 hover:bg-[#FFD700] hover:text-[#111111] px-0.5 cursor-pointer inline">
                                        Syarat &amp; Ketentuan serta Kebijakan Privasi Dokumen KK
                                    </button>
                                    SSB Mekar Jaya Subang. *
                                </span>
                            </label>
                        </div>
                    </div>
                </fieldset>

                <div class="pt-2 space-y-2">
                    <button type="submit" id="reg-submit-btn" class="w-full btn-green py-4 text-sm font-bold">
                        <i class="fa-solid fa-paper-plane text-xs" aria-hidden="true"></i>
                        <span id="reg-submit-label">Kirim Formulir Pendaftaran Online</span>
                    </button>
                    <!-- Geometric Horizontal Loader (Hidden until submit) -->
                    <div id="reg-loading-bar" class="hidden destijl-loading-track" aria-hidden="true">
                        <div class="destijl-loading-bar"></div>
                    </div>
                </div>

            </form>
        </div>

    </div>
</section>


<!-- SECTION 6: FAQ (Frequently Asked Questions & Keamanan Data) -->
<section id="faq" class="py-14 sm:py-16 lg:py-20 bg-[#FFFACD] border-t-2 border-[#111111]">
    <div class="max-w-4xl mx-auto px-4 sm:px-6">

        <div class="mb-10 reveal-on-scroll">
            <span class="text-xs font-mono font-bold text-[#C83600] uppercase tracking-wider block">Tanya Jawab Umum</span>
            <h2 class="text-2xl sm:text-4xl font-bold text-[#111111] tracking-tight mt-1">
                Pertanyaan yang Sering Diajukan
            </h2>
            <p class="text-[#525252] text-sm sm:text-base mt-2 max-w-[68ch] leading-relaxed">
                Informasi resmi mengenai pendaftaran siswa baru, keamanan dokumen Kartu Keluarga (KK), jadwal latihan, dan fasilitas SSB Mekar Jaya Subang.
            </p>
        </div>

        <!-- FAQ Accordion List (Preserves .faq-item, button, and .faq-content.hidden per TC-14) -->
        <div class="space-y-3" id="faq-accordion">

            <!-- FAQ 1 -->
            <div class="faq-item bg-[#FFFFFF] border-2 border-[#111111] overflow-hidden destijl-hover-card reveal-on-scroll stagger-1">
                <button type="button" onclick="toggleFaq(this)" aria-expanded="false"
                        class="w-full min-h-[54px] p-4 sm:p-5 text-left flex items-center justify-between gap-4 hover:bg-[#FFD700]/30 transition-colors cursor-pointer">
                    <span class="font-bold text-sm text-[#111111]">
                        1. Mengapa pendaftaran siswa SSB Mekar Jaya mewajibkan upload foto Kartu Keluarga (KK)?
                    </span>
                    <i class="fa-solid fa-chevron-down text-xs text-[#111111] faq-icon transition-transform duration-200 shrink-0" aria-hidden="true"></i>
                </button>
                <div class="faq-content hidden px-5 pb-5 text-xs sm:text-sm text-[#525252] leading-relaxed border-t-2 border-[#111111] pt-4 bg-[#FFFFFF]">
                    Dokumen Kartu Keluarga dibutuhkan untuk memverifikasi keabsahan tanggal dan tahun kelahiran anak. Dalam pembinaan sepak bola usia dini, keaslian data kelahiran sangat krusial agar anak ditempatkan pada Kelompok Umur (KU) yang tepat (mulai dari KU-4 sampai KU-17), serta memenuhi syarat pendaftaran atlet resmi pada turnamen Askab PSSI Subang.
                </div>
            </div>

            <!-- FAQ 2 -->
            <div class="faq-item bg-[#FFFFFF] border-2 border-[#111111] overflow-hidden destijl-hover-card reveal-on-scroll stagger-2">
                <button type="button" onclick="toggleFaq(this)" aria-expanded="false"
                        class="w-full min-h-[54px] p-4 sm:p-5 text-left flex items-center justify-between gap-4 hover:bg-[#FFD700]/30 transition-colors cursor-pointer">
                    <span class="font-bold text-sm text-[#111111]">
                        2. Bagaimana SSB Mekar Jaya menjaga keamanan dan privasi foto KK anak saya?
                    </span>
                    <i class="fa-solid fa-chevron-down text-xs text-[#111111] faq-icon transition-transform duration-200 shrink-0" aria-hidden="true"></i>
                </button>
                <div class="faq-content hidden px-5 pb-5 text-xs sm:text-sm text-[#525252] leading-relaxed border-t-2 border-[#111111] pt-4 bg-[#FFFFFF]">
                    Kami memperlakukan dokumen KK sebagai data sensitif sesuai Undang-Undang No. 27 Tahun 2022 tentang Perlindungan Data Pribadi (UU PDP). Dokumen hanya dapat dibuka oleh pengurus administrasi resmi SSB saat verifikasi data dan tidak pernah dipublikasikan atau dibagikan di luar registrasi kompetisi resmi sepak bola.
                </div>
            </div>

            <!-- FAQ 3 -->
            <div class="faq-item bg-[#FFFFFF] border-2 border-[#111111] overflow-hidden destijl-hover-card reveal-on-scroll stagger-3">
                <button type="button" onclick="toggleFaq(this)" aria-expanded="false"
                        class="w-full min-h-[54px] p-4 sm:p-5 text-left flex items-center justify-between gap-4 hover:bg-[#FFD700]/30 transition-colors cursor-pointer">
                    <span class="font-bold text-sm text-[#111111]">
                        3. Bagaimana jika ukuran foto KK saya lebih dari 2 MB?
                    </span>
                    <i class="fa-solid fa-chevron-down text-xs text-[#111111] faq-icon transition-transform duration-200 shrink-0" aria-hidden="true"></i>
                </button>
                <div class="faq-content hidden px-5 pb-5 text-xs sm:text-sm text-[#525252] leading-relaxed border-t-2 border-[#111111] pt-4 bg-[#FFFFFF]">
                    Sistem kami dilengkapi kompresi gambar otomatis. Apabila foto dokumen KK yang Anda pilih berukuran di atas 2 MB, server otomatis merampingkan ukuran file sebelum disimpan dengan tetap mempertahankan keterbacaan angka dan nama pada dokumen.
                </div>
            </div>

            <!-- FAQ 4 -->
            <div class="faq-item bg-[#FFFFFF] border-2 border-[#111111] overflow-hidden destijl-hover-card reveal-on-scroll stagger-4">
                <button type="button" onclick="toggleFaq(this)" aria-expanded="false"
                        class="w-full min-h-[54px] p-4 sm:p-5 text-left flex items-center justify-between gap-4 hover:bg-[#FFD700]/30 transition-colors cursor-pointer">
                    <span class="font-bold text-sm text-[#111111]">
                        4. Format file dokumen KK apa saja yang diterima pada form pendaftaran?
                    </span>
                    <i class="fa-solid fa-chevron-down text-xs text-[#111111] faq-icon transition-transform duration-200 shrink-0" aria-hidden="true"></i>
                </button>
                <div class="faq-content hidden px-5 pb-5 text-xs sm:text-sm text-[#525252] leading-relaxed border-t-2 border-[#111111] pt-4 bg-[#FFFFFF]">
                    Sistem menerima berkas gambar standar hasil foto ponsel atau pemindaian, yaitu format JPG, JPEG, PNG, dan WEBP dengan ukuran maksimal sebelum kompresi sebesar 10 MB.
                </div>
            </div>

            <!-- FAQ 5 -->
            <div class="faq-item bg-[#FFFFFF] border-2 border-[#111111] overflow-hidden destijl-hover-card reveal-on-scroll stagger-1">
                <button type="button" onclick="toggleFaq(this)" aria-expanded="false"
                        class="w-full min-h-[54px] p-4 sm:p-5 text-left flex items-center justify-between gap-4 hover:bg-[#FFD700]/30 transition-colors cursor-pointer">
                    <span class="font-bold text-sm text-[#111111]">
                        5. Kapan jadwal latihan rutin Mekar Jaya Football Academy dan di mana lokasinya?
                    </span>
                    <i class="fa-solid fa-chevron-down text-xs text-[#111111] faq-icon transition-transform duration-200 shrink-0" aria-hidden="true"></i>
                </button>
                <div class="faq-content hidden px-5 pb-5 text-xs sm:text-sm text-[#525252] leading-relaxed border-t-2 border-[#111111] pt-4 bg-[#FFFFFF]">
                    Sesi latihan rutin diadakan 3 kali seminggu dengan jadwal tetap: setiap hari <strong>Selasa &amp; Kamis</strong> (pukul 15.30 WIB s.d. selesai) di <strong>Lapang Veteran Dangdeur Subang</strong>, serta hari <strong>Sabtu</strong> (pukul 07.30 WIB s.d. selesai) di <strong>Mekar Jaya Mini Soccer</strong>.
                </div>
            </div>

            <!-- FAQ 6 -->
            <div class="faq-item bg-[#FFFFFF] border-2 border-[#111111] overflow-hidden destijl-hover-card reveal-on-scroll stagger-2">
                <button type="button" onclick="toggleFaq(this)" aria-expanded="false"
                        class="w-full min-h-[54px] p-4 sm:p-5 text-left flex items-center justify-between gap-4 hover:bg-[#FFD700]/30 transition-colors cursor-pointer">
                    <span class="font-bold text-sm text-[#111111]">
                        6. Bagaimana alur proses setelah mengirim formulir pendaftaran online?
                    </span>
                    <i class="fa-solid fa-chevron-down text-xs text-[#111111] faq-icon transition-transform duration-200 shrink-0" aria-hidden="true"></i>
                </button>
                <div class="faq-content hidden px-5 pb-5 text-xs sm:text-sm text-[#525252] leading-relaxed border-t-2 border-[#111111] pt-4 bg-[#FFFFFF]">
                    Setelah formulir dikirim, sistem menerbitkan Kode Pendaftaran unik. Pengurus SSB memeriksa kelengkapan data, foto KK, dan bukti transfer dalam 1x24 jam kerja. Jika ada foto yang buram atau salah ketik data, Anda dapat memperbaikinya lewat halaman Cek Status / Revisi Pendaftaran. Setelah disetujui, admin mengirimkan Nomor Induk Siswa (NIS) dan jadwal latihan perdana via WhatsApp.
                </div>
            </div>

            <!-- FAQ 7 -->
            <div class="faq-item bg-[#FFFFFF] border-2 border-[#111111] overflow-hidden destijl-hover-card reveal-on-scroll stagger-3">
                <button type="button" onclick="toggleFaq(this)" aria-expanded="false"
                        class="w-full min-h-[54px] p-4 sm:p-5 text-left flex items-center justify-between gap-4 hover:bg-[#FFD700]/30 transition-colors cursor-pointer">
                    <span class="font-bold text-sm text-[#111111]">
                        7. Bagaimana cara orang tua memantau nilai rapor perkembangan anak?
                    </span>
                    <i class="fa-solid fa-chevron-down text-xs text-[#111111] faq-icon transition-transform duration-200 shrink-0" aria-hidden="true"></i>
                </button>
                <div class="faq-content hidden px-5 pb-5 text-xs sm:text-sm text-[#525252] leading-relaxed border-t-2 border-[#111111] pt-4 bg-[#FFFFFF]">
                    Orang tua dapat membuka menu <strong class="text-[#111111]">Portal Orang Tua</strong> kapan saja. Masukkan Nomor Induk Siswa (NIS), nama lengkap siswa, atau nomor WhatsApp terdaftar untuk melihat kartu anggota digital beserta diagram radar penilaian teknik (passing, dribbling, shooting, fisik, disiplin, dan taktik).
                </div>
            </div>

            <!-- FAQ 8 -->
            <div class="faq-item bg-[#FFFFFF] border-2 border-[#111111] overflow-hidden destijl-hover-card reveal-on-scroll stagger-4">
                <button type="button" onclick="toggleFaq(this)" aria-expanded="false"
                        class="w-full min-h-[54px] p-4 sm:p-5 text-left flex items-center justify-between gap-4 hover:bg-[#FFD700]/30 transition-colors cursor-pointer">
                    <span class="font-bold text-sm text-[#111111]">
                        8. Apakah pemesanan lapangan Mini Soccer dapat dilakukan langsung melalui WhatsApp?
                    </span>
                    <i class="fa-solid fa-chevron-down text-xs text-[#111111] faq-icon transition-transform duration-200 shrink-0" aria-hidden="true"></i>
                </button>
                <div class="faq-content hidden px-5 pb-5 text-xs sm:text-sm text-[#525252] leading-relaxed border-t-2 border-[#111111] pt-4 bg-[#FFFFFF]">
                    Untuk menjaga akurasi ketersediaan slot lapangan rumput sintetis secara langsung, reservasi lapangan Mini Soccer dilayani langsung melalui WhatsApp pengelola resmi kami di <strong class="font-mono text-[#111111]">0851-3346-3626</strong>.
                </div>
            </div>

        </div>

        <!-- Help Banner (Asymmetric Mondrian Strip) -->
        <div class="mt-10 bg-[#FFFFFF] border-2 border-[#111111] grid grid-cols-1 sm:grid-cols-12 reveal-on-scroll">
            <div class="sm:col-span-8 p-6 border-b-2 sm:border-b-0 sm:border-r-2 border-[#111111]">
                <h4 class="font-bold text-base text-[#111111]">Masih Memiliki Pertanyaan Lain?</h4>
                <p class="text-xs sm:text-sm text-[#525252] mt-1">Pengurus SSB Mekar Jaya Subang siap membantu melalui layanan pesan WhatsApp resmi.</p>
            </div>
            <div class="sm:col-span-4 bg-[#FFD700] p-6 flex items-center justify-center">
                <a href="https://wa.me/6285133463626?text={{ rawurlencode('Halo Pengurus SSB Mekar Jaya, saya ingin bertanya seputar pendaftaran siswa...') }}" target="_blank"
                   class="w-full btn-blue text-xs py-3 px-4">
                    <i class="fa-brands fa-whatsapp text-sm" aria-hidden="true"></i> Chat Sekretariat WA
                </a>
            </div>
        </div>

    </div>
</section>


<!-- LANDING PAGE UX SCRIPTS (Auto-KU Calculator, Live KK Preview, Step Tracker, Submit State, FAQ) -->
<script>
    // 1. Auto-KU Calculator & SPP Nominal on Birth Date change
    (function() {
        const categories = @json($kuJson);
        const sppFallbackText = @json($sppFallbackText);
        const birthInput = document.getElementById('birth_date');
        const helperBox = document.getElementById('auto-ku-helper');
        const helperText = document.getElementById('auto-ku-text');
        const helperBadge = document.getElementById('auto-ku-badge');
        const sppFeeBox = document.getElementById('reg-spp-fee-box');
        const sppFeeEl = document.getElementById('reg-spp-fee');

        if (!birthInput || !helperBox) return;

        const formatRupiah = (amount) => 'Rp ' + Number(amount).toLocaleString('id-ID');

        const setFallbackSpp = () => {
            if (sppFeeEl) sppFeeEl.textContent = sppFallbackText;
            if (sppFeeBox) {
                sppFeeBox.classList.remove('bg-[#FFFACD]');
                sppFeeBox.classList.add('bg-[#F4F4F4]');
            }
        };

        const updateKuHelper = () => {
            if (!birthInput.value) {
                helperBox.classList.add('hidden');
                setFallbackSpp();
                return;
            }
            const parts = birthInput.value.split('-');
            const yr = parseInt(parts[0], 10);
            if (!yr || isNaN(yr)) return;

            const match = categories.find(c => yr >= c.min_year && yr <= c.max_year);
            helperBox.classList.remove('hidden');
            if (match) {
                helperText.textContent = 'Kelompok Umur (Kelahiran ' + yr + '): ' + match.name + ' — SPP ' + formatRupiah(match.monthly_fee) + '/bln';
                helperBadge.textContent = match.code;
                if (sppFeeEl) sppFeeEl.textContent = formatRupiah(match.monthly_fee) + ' (' + match.code + ')';
                if (sppFeeBox) {
                    sppFeeBox.classList.remove('bg-[#F4F4F4]');
                    sppFeeBox.classList.add('bg-[#FFFACD]');
                }
            } else {
                helperText.textContent = 'Tahun kelahiran ' + yr + ' terdeteksi. Pengurus SSB akan mengonfirmasi kategori usia yang sesuai.';
                helperBadge.textContent = 'Kelahiran ' + yr;
                setFallbackSpp();
            }
        };

        birthInput.addEventListener('change', updateKuHelper);
        birthInput.addEventListener('input', updateKuHelper);
        if (birthInput.value) updateKuHelper();
    })();

    // 3. Shared Live Image Preview & Size Check (KK & Bukti Transfer)
    (function() {
        const setupImagePreview = (prefix) => {
            const inputId = prefix === 'kk' ? 'kk_document' : 'payment_proof';
            const fileInput = document.getElementById(inputId);
            const previewCard = document.getElementById(prefix + '-preview-card');
            const previewImg = document.getElementById(prefix + '-preview-img');
            const fileNameEl = document.getElementById(prefix + '-file-name');
            const fileMetaEl = document.getElementById(prefix + '-file-meta');
            const fileStatusEl = document.getElementById(prefix + '-file-status');
            const clearBtn = document.getElementById(prefix + '-clear-btn');

            if (!fileInput || !previewCard) return;

            let currentObjUrl = null;

            const resetPreview = () => {
                if (currentObjUrl) {
                    URL.revokeObjectURL(currentObjUrl);
                    currentObjUrl = null;
                }
                fileInput.value = '';
                previewImg.src = '';
                previewCard.classList.add('hidden');
            };

            fileInput.addEventListener('change', function() {
                const file = this.files && this.files[0];
                if (!file) {
                    resetPreview();
                    return;
                }

                if (!file.type.startsWith('image/')) {
                    fileNameEl.textContent = file.name;
                    fileMetaEl.textContent = 'Tipe tidak didukung';
                    fileStatusEl.textContent = 'Pilih file gambar JPG, PNG, atau WEBP';
                    fileStatusEl.className = 'inline-block px-2.5 py-0.5 text-[11px] font-bold bg-[#FEE2E2] text-[#991B1B] border border-[#111111]';
                    previewImg.src = '';
                    previewCard.classList.remove('hidden');
                    return;
                }

                if (currentObjUrl) URL.revokeObjectURL(currentObjUrl);
                currentObjUrl = URL.createObjectURL(file);
                previewImg.src = currentObjUrl;
                fileNameEl.textContent = file.name;

                const sizeBytes = file.size;
                const sizeMb = sizeBytes / (1024 * 1024);
                const sizeLabel = sizeMb >= 1 ? sizeMb.toFixed(2) + ' MB' : Math.max(1, Math.round(sizeBytes / 1024)) + ' KB';
                fileMetaEl.textContent = 'Ukuran berkas: ' + sizeLabel;

                if (sizeMb > 2) {
                    fileStatusEl.textContent = 'Di atas 2 MB: otomatis dikompresi saat dikirim';
                    fileStatusEl.className = 'inline-block px-2.5 py-0.5 text-[11px] font-bold bg-[#FFD700] text-[#111111] border border-[#111111]';
                } else {
                    fileStatusEl.textContent = 'Berkas siap diunggah';
                    fileStatusEl.className = 'inline-block px-2.5 py-0.5 text-[11px] font-bold bg-[#DCFCE7] text-[#14532D] border border-[#111111]';
                }

                previewCard.classList.remove('hidden');
            });

            if (clearBtn) {
                clearBtn.addEventListener('click', resetPreview);
            }
        };

        setupImagePreview('kk');
        setupImagePreview('payment-proof');
    })();

    // 4. Interactive 3-Part Step Indicator Highlight + Safe Submit Loading State
    (function() {
        const form = document.getElementById('registration-form');
        const pills = document.querySelectorAll('#reg-step-indicator .step-pill');
        if (!form) return;

        const setStep = (stepNum) => {
            pills.forEach(p => {
                const s = p.getAttribute('data-step');
                if (s === String(stepNum)) {
                    p.className = 'step-pill bg-[#FF4500] text-[#000000] p-3 text-center';
                } else if (Number(s) < Number(stepNum)) {
                    p.className = 'step-pill bg-[#FF8C00] text-[#111111] p-3 text-center';
                } else {
                    p.className = 'step-pill bg-[#FFFFFF] text-[#111111] p-3 text-center';
                }
            });
        };

        form.addEventListener('focusin', (e) => {
            const fs = e.target.closest('fieldset[data-reg-step]');
            if (fs) setStep(fs.getAttribute('data-reg-step'));
        });

        const submitBtn = document.getElementById('reg-submit-btn');
        const submitLabel = document.getElementById('reg-submit-label');
        const loader = document.getElementById('reg-loading-bar');

        form.addEventListener('submit', function(e) {
            if (!form.checkValidity()) return;
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.classList.add('opacity-90', 'cursor-wait');
            }
            if (submitLabel) {
                submitLabel.textContent = 'Mengunggah & Memproses Dokumen...';
            }
            if (loader) {
                loader.classList.remove('hidden');
            }
        });
    })();

    // 5. Accordion FAQ Toggle (Preserves .faq-item and .hidden behavior for TC-14)
    function toggleFaq(btn) {
        const item = btn.closest('.faq-item');
        const content = item.querySelector('.faq-content');
        const icon = item.querySelector('.faq-icon');
        const isExpanded = btn.getAttribute('aria-expanded') === 'true';

        document.querySelectorAll('.faq-item').forEach(function(otherItem) {
            if (otherItem !== item) {
                const otherBtn = otherItem.querySelector('button');
                const otherContent = otherItem.querySelector('.faq-content');
                const otherIcon = otherItem.querySelector('.faq-icon');
                if (otherBtn) otherBtn.setAttribute('aria-expanded', 'false');
                if (otherContent) otherContent.classList.add('hidden');
                if (otherIcon) otherIcon.classList.remove('rotate-180');
            }
        });

        if (isExpanded) {
            btn.setAttribute('aria-expanded', 'false');
            content.classList.add('hidden');
            icon.classList.remove('rotate-180');
        } else {
            btn.setAttribute('aria-expanded', 'true');
            content.classList.remove('hidden');
            icon.classList.add('rotate-180');
        }
    }

    // 6. Number CountUp for Hero KPIs
    (function() {
        const counters = document.querySelectorAll('[data-counter]');
        if (!counters.length) return;

        const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (prefersReducedMotion) return;

        const animateCounter = (el) => {
            const target = parseInt(el.getAttribute('data-counter'), 10);
            if (isNaN(target)) return;

            const duration = 1200;
            const startTime = performance.now();

            const update = (now) => {
                const elapsed = now - startTime;
                const progress = Math.min(elapsed / duration, 1);
                const easeOut = 1 - Math.pow(1 - progress, 3);
                const current = Math.round(easeOut * target);
                el.textContent = current;

                if (progress < 1) {
                    requestAnimationFrame(update);
                } else {
                    el.textContent = target;
                }
            };
            requestAnimationFrame(update);
        };

        counters.forEach(animateCounter);
    })();

    // 7. Scroll Reveal via IntersectionObserver
    (function() {
        const elements = document.querySelectorAll('.reveal-on-scroll');
        if (!elements.length) return;

        const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (prefersReducedMotion || !('IntersectionObserver' in window)) {
            elements.forEach(el => el.classList.add('is-revealed'));
            return;
        }

        const observer = new IntersectionObserver((entries, obs) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-revealed');
                    obs.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '0px 0px -40px 0px'
        });

        elements.forEach(el => observer.observe(el));
    })();

    // 8. Mini Soccer Quick Booking Calculator & Dynamic WhatsApp Link
    (function() {
        const dateEl = document.getElementById('ms-date');
        const startEl = document.getElementById('ms-start-hour');
        const durEl = document.getElementById('ms-duration');
        const dayOut = document.getElementById('ms-calc-day');
        const totalOut = document.getElementById('ms-calc-total');
        const dpOut = document.getElementById('ms-calc-dp');
        const waBtn = document.getElementById('ms-wa-booking-btn');

        if (!dateEl || !startEl || !durEl || !waBtn) return;

        const dayNames = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        const formatRp = (n) => 'Rp ' + Number(n).toLocaleString('id-ID');

        const getHourlyRate = (dow, hour) => {
            const isNight = hour >= 16;
            if (dow === 5) return isNight ? 500000 : 350000;
            if (dow === 0 || dow === 6) return isNight ? 500000 : 400000;
            return isNight ? 450000 : 350000;
        };

        const getDayCategory = (dow) => {
            if (dow === 5) return 'Jumat';
            if (dow === 0 || dow === 6) return 'Sabtu - Minggu';
            return 'Senin - Kamis';
        };

        const updateCalc = () => {
            const val = dateEl.value;
            if (!val) return;
            const [y, m, d] = val.split('-').map(Number);
            const dt = new Date(y, m - 1, d);
            const dow = dt.getDay();
            const startHour = parseInt(startEl.value, 10);
            const duration = parseInt(durEl.value, 10);

            let total = 0;
            for (let i = 0; i < duration; i++) {
                total += getHourlyRate(dow, (startHour + i) % 24);
            }
            const dp = 50000 * duration;
            const endHour = startHour + duration;
            const pad = (h) => String(h % 24).padStart(2, '0') + '.00';
            const dateLabel = `${dayNames[dow]}, ${String(d).padStart(2, '0')}/${String(m).padStart(2, '0')}/${y}`;

            if (dayOut) dayOut.textContent = getDayCategory(dow);
            if (totalOut) totalOut.textContent = formatRp(total);
            if (dpOut) dpOut.textContent = formatRp(dp);

            const msg = `Halo Pengelola Mekar Jaya Mini Soccer, saya ingin booking lapangan:\n- Tanggal: ${dateLabel}\n- Jam: ${pad(startHour)} - ${pad(endHour)} WIB (${duration} Jam)\n- Estimasi Total: ${formatRp(total)}\n- Minimal DP (Rp 50.000/jam): ${formatRp(dp)}\n\nApakah slot ini tersedia?`;
            waBtn.href = 'https://wa.me/6285133463626?text=' + encodeURIComponent(msg);
        };

        dateEl.addEventListener('change', updateCalc);
        startEl.addEventListener('change', updateCalc);
        durEl.addEventListener('change', updateCalc);
        updateCalc();
    })();
</script>

@endsection
