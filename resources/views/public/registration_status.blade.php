@extends('layouts.app')

@section('title', 'Cek Status & Revisi Pendaftaran - Mekar Jaya Sport Subang')

@section('content')
<section class="py-12 sm:py-16 bg-[#FFFFFF] min-h-[75vh]">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 space-y-8">

        <!-- Header -->
        <div class="border-b-2 border-[#111111] pb-6 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <span class="text-xs font-mono font-bold text-[#C83600] uppercase tracking-wider block">Verifikasi Pendaftaran Online</span>
                <h1 class="text-2xl sm:text-4xl font-bold text-[#111111] tracking-tight mt-1">
                    Cek Status &amp; Revisi Pendaftaran
                </h1>
                <p class="text-[#525252] text-sm sm:text-base mt-2 max-w-[65ch]">
                    Masukkan Kode Pendaftaran Anda untuk memantau hasil seleksi atau memperbaiki data dan dokumen yang diminta pengurus.
                </p>
            </div>
            <a href="{{ route('home') }}#pendaftaran" class="btn-secondary text-xs py-2.5 px-4 shrink-0 self-start sm:self-end">
                <i class="fa-solid fa-arrow-left text-xs" aria-hidden="true"></i> Kembali ke Form Daftar
            </a>
        </div>

        <!-- Search Form -->
        <div class="bg-[#FFFACD] border-2 border-[#111111] p-5 sm:p-6 shadow-[0_2px_8px_rgba(0,0,0,0.08)]">
            <form action="{{ route('public.registration.status') }}" method="GET" class="flex flex-col sm:flex-row gap-3 items-stretch sm:items-end">
                <div class="flex-grow">
                    <label for="code" class="block text-xs font-bold text-[#111111] uppercase tracking-wider mb-1.5">
                        Kode Pendaftaran *
                    </label>
                    <input type="text" id="code" name="code" value="{{ $code }}" required
                           placeholder="Contoh: REG-MJ-202612123"
                           class="ds-input font-mono font-bold uppercase">
                </div>
                <button type="submit" class="btn-primary text-xs py-3 px-6 shrink-0">
                    <i class="fa-solid fa-magnifying-glass text-xs" aria-hidden="true"></i> Cek Status
                </button>
            </form>
        </div>

        @if(session('success'))
            <x-alert type="success" title="Revisi Berhasil Dikirim" :dismissible="false">
                <p>{{ session('success') }}</p>
            </x-alert>
        @endif

        @if(session('error'))
            <x-alert type="error" title="Perhatian" :dismissible="false">
                <p>{{ session('error') }}</p>
            </x-alert>
        @endif

        @if($errors->any())
            <x-alert type="error" title="Mohon Periksa Isian Anda" :dismissible="false">
                <ul class="list-disc list-inside space-y-1 text-xs text-[#111111]">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </x-alert>
        @endif

        @if($code !== '' && !$registration)
            <div class="bg-[#FFFFFF] border-2 border-[#111111] border-l-[6px] border-l-[#DC2626] p-6 space-y-2">
                <h2 class="font-bold text-base text-[#111111]">Kode Pendaftaran Tidak Ditemukan</h2>
                <p class="text-xs sm:text-sm text-[#525252]">
                    Tidak ada pendaftaran dengan kode <strong class="font-mono text-[#111111]">{{ $code }}</strong>. Periksa kembali penulisan kode dari pesan konfirmasi Anda.
                </p>
            </div>
        @endif

        @if($registration)
            @php
                $statusConfig = match($registration->status) {
                    'approved' => ['label' => 'DISETUJUI', 'class' => 'bg-[#166534] text-white', 'border' => 'border-t-[#166534]'],
                    'revision' => ['label' => 'PERLU REVISI', 'class' => 'bg-[#FF8C00] text-[#111111]', 'border' => 'border-t-[#FF8C00]'],
                    'rejected' => ['label' => 'DITOLAK', 'class' => 'bg-[#DC2626] text-white', 'border' => 'border-t-[#DC2626]'],
                    default => ['label' => 'MENUNGGU VERIFIKASI', 'class' => 'bg-[#FFD700] text-[#111111]', 'border' => 'border-t-[#FFD700]'],
                };
                $matchedPlayer = $registration->matched_player;
                $regAgeCategory = $registration->age_category;
                $expectedSpp = $regAgeCategory ? (int) $regAgeCategory->monthly_fee : null;
            @endphp

            <div class="bg-[#FFFFFF] border-2 border-[#111111] border-t-[6px] {{ $statusConfig['border'] }} shadow-[0_2px_8px_rgba(0,0,0,0.08)] p-6 space-y-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b-2 border-[#111111] pb-4">
                    <div>
                        <span class="font-mono text-xs font-bold text-[#525252] block">{{ $registration->registration_code }}</span>
                        <h2 class="text-xl sm:text-2xl font-bold text-[#111111] mt-0.5">{{ $registration->full_name }}</h2>
                        <p class="text-xs text-[#525252] mt-1">
                            {{ $registration->age_category_badge }}
                            @if($expectedSpp !== null)
                                &bull; SPP Bulan Pertama: <strong class="font-mono text-[#111111]">Rp {{ number_format($expectedSpp, 0, ',', '.') }}</strong>
                            @endif
                            &bull; Orang Tua: <strong class="text-[#111111]">{{ $registration->parent_name }}</strong>
                        </p>
                    </div>
                    <span class="px-3.5 py-1.5 border-2 border-[#111111] font-mono font-bold text-xs uppercase self-start {{ $statusConfig['class'] }}">
                        {{ $statusConfig['label'] }}
                    </span>
                </div>

                @if($registration->status === 'pending')
                    <div class="bg-[#FFFACD] border-2 border-[#111111] border-l-[6px] border-l-[#FFD700] p-4 text-xs sm:text-sm text-[#111111] space-y-1">
                        <p class="font-bold">Berkas Anda sedang dalam antrean verifikasi pengurus SSB.</p>
                        <p class="text-[#525252]">Pengurus memeriksa data siswa, kejelasan foto KK, dan bukti transfer SPP. Proses maksimal 1x24 jam kerja.</p>
                    </div>
                @elseif($registration->status === 'approved')
                    <div class="bg-[#DCFCE7] border-2 border-[#166534] p-5 space-y-3 text-xs sm:text-sm text-[#14532D]">
                        <p class="font-bold text-base">Pendaftaran Disetujui! Siswa telah aktif terdaftar.</p>
                        @if($matchedPlayer)
                            <p>Nomor Induk Siswa (NIS): <strong class="font-mono text-[#111111] bg-white px-2 py-0.5 border border-[#111111]">{{ $matchedPlayer->nis }}</strong></p>
                            <div class="pt-1">
                                <a href="{{ route('parent.portal', ['nis' => $matchedPlayer->nis]) }}" class="btn-green text-xs py-2.5 px-4">
                                    <i class="fa-solid fa-id-card text-xs" aria-hidden="true"></i> Buka Portal Orang Tua &amp; Kartu Digital
                                </a>
                            </div>
                        @endif
                    </div>
                @elseif($registration->status === 'rejected')
                    <div class="bg-[#FEF2F2] border-2 border-[#DC2626] p-5 space-y-2 text-xs sm:text-sm text-[#991B1B]">
                        <p class="font-bold text-base">Permohonan Pendaftaran Ditolak</p>
                        @if($registration->rejection_notes)
                            <p class="text-[#111111]"><strong>Alasan Penolakan:</strong> {{ $registration->rejection_notes }}</p>
                        @endif
                        <p class="text-xs text-[#525252]">Hubungi sekretariat SSB melalui WhatsApp 0851-3346-3626 jika membutuhkan klarifikasi.</p>
                    </div>
                @elseif($registration->status === 'revision')
                    <div class="bg-[#FFFACD] border-2 border-[#111111] border-l-[6px] border-l-[#FF8C00] p-5 space-y-2">
                        <span class="font-mono font-bold text-xs uppercase text-[#C83600] block">Catatan Revisi dari Pengurus SSB</span>
                        <p class="text-sm font-bold text-[#111111] leading-relaxed">{{ $registration->revision_notes }}</p>
                        <p class="text-xs text-[#525252]">Perbaiki data atau unggah ulang foto berkas di bawah ini, lalu kirim ulang untuk diverifikasi kembali.</p>
                    </div>

                    <form action="{{ route('public.registration.revision', $registration->registration_code) }}" method="POST" enctype="multipart/form-data" class="space-y-6 pt-2">
                        @csrf
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="rev_full_name" class="block text-xs font-bold text-[#111111] uppercase tracking-wider mb-1.5">Nama Lengkap Siswa *</label>
                                <input type="text" id="rev_full_name" name="full_name" required value="{{ old('full_name', $registration->full_name) }}" class="ds-input">
                            </div>
                            <div>
                                <label for="rev_position" class="block text-xs font-bold text-[#111111] uppercase tracking-wider mb-1.5">Posisi Yang Diminati *</label>
                                <select id="rev_position" name="position_preference" required class="ds-input">
                                    @foreach(['Gelandang', 'Striker', 'Penyerang Sayap', 'Bek Tengah', 'Bek Sayap', 'Kiper'] as $pos)
                                        <option value="{{ $pos }}" {{ old('position_preference', $registration->position_preference) == $pos ? 'selected' : '' }}>{{ $pos }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="rev_birth_place" class="block text-xs font-bold text-[#111111] uppercase tracking-wider mb-1.5">Tempat Lahir *</label>
                                <input type="text" id="rev_birth_place" name="birth_place" required value="{{ old('birth_place', $registration->birth_place) }}" class="ds-input">
                            </div>
                            <div>
                                <label for="rev_birth_date" class="block text-xs font-bold text-[#111111] uppercase tracking-wider mb-1.5">Tanggal Lahir *</label>
                                <input type="date" id="rev_birth_date" name="birth_date" required value="{{ old('birth_date', $registration->birth_date?->format('Y-m-d')) }}" class="ds-input font-mono">
                            </div>
                            <div>
                                <label for="rev_jersey" class="block text-xs font-bold text-[#111111] uppercase tracking-wider mb-1.5">Ukuran Jersey</label>
                                <select id="rev_jersey" name="jersey_size" class="ds-input">
                                    @foreach(['S', 'M', 'L', 'XL', 'XXL'] as $sz)
                                        <option value="{{ $sz }}" {{ old('jersey_size', $registration->jersey_size ?? 'M') == $sz ? 'selected' : '' }}>{{ $sz }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="rev_school" class="block text-xs font-bold text-[#111111] uppercase tracking-wider mb-1.5">Nama Sekolah Asal</label>
                                <input type="text" id="rev_school" name="school_name" value="{{ old('school_name', $registration->school_name) }}" class="ds-input">
                            </div>
                            <div>
                                <label for="rev_height" class="block text-xs font-bold text-[#111111] uppercase tracking-wider mb-1.5">Tinggi Badan (cm)</label>
                                <input type="number" id="rev_height" name="height_cm" min="30" max="250" value="{{ old('height_cm', $registration->height_cm) }}" class="ds-input font-mono">
                            </div>
                            <div>
                                <label for="rev_weight" class="block text-xs font-bold text-[#111111] uppercase tracking-wider mb-1.5">Berat Badan (kg)</label>
                                <input type="number" id="rev_weight" name="weight_kg" min="10" max="200" value="{{ old('weight_kg', $registration->weight_kg) }}" class="ds-input font-mono">
                            </div>
                            <div>
                                <label for="rev_parent_name" class="block text-xs font-bold text-[#111111] uppercase tracking-wider mb-1.5">Nama Orang Tua / Wali *</label>
                                <input type="text" id="rev_parent_name" name="parent_name" required value="{{ old('parent_name', $registration->parent_name) }}" class="ds-input">
                            </div>
                            <div>
                                <label for="rev_parent_phone" class="block text-xs font-bold text-[#111111] uppercase tracking-wider mb-1.5">No. WhatsApp Orang Tua *</label>
                                <input type="tel" id="rev_parent_phone" name="parent_phone" required value="{{ old('parent_phone', $registration->parent_phone) }}" class="ds-input font-mono">
                            </div>
                            <div class="sm:col-span-2">
                                <label for="rev_address" class="block text-xs font-bold text-[#111111] uppercase tracking-wider mb-1.5">Alamat Lengkap</label>
                                <textarea id="rev_address" name="address" rows="2" class="ds-input min-h-[76px]">{{ old('address', $registration->address) }}</textarea>
                            </div>
                            <div class="sm:col-span-2">
                                <label for="rev_health" class="block text-xs font-bold text-[#111111] uppercase tracking-wider mb-1.5">Catatan Kesehatan</label>
                                <input type="text" id="rev_health" name="health_notes" value="{{ old('health_notes', $registration->health_notes) }}" class="ds-input">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 border-t-2 border-[#111111]">
                            <div class="space-y-2">
                                <label for="rev_kk" class="block text-xs font-bold text-[#111111] uppercase tracking-wider">
                                    Upload Ulang Foto KK (Opsional)
                                </label>
                                @if($registration->kk_document)
                                    <a href="{{ asset('storage/' . $registration->kk_document) }}" target="_blank" class="text-xs font-mono text-[#C83600] underline block">
                                        Lihat Foto KK Saat Ini
                                    </a>
                                @endif
                                <input type="file" id="rev_kk" name="kk_document" accept="image/jpeg,image/png,image/webp,image/jpg"
                                       class="w-full p-2 border-2 border-[#111111] bg-[#F4F4F4] text-xs file:mr-3 file:py-2 file:px-3 file:border-2 file:border-[#111111] file:text-xs file:font-bold file:bg-[#FFD700] file:text-[#111111] cursor-pointer">
                            </div>
                            <div class="space-y-2">
                                <label for="rev_payment" class="block text-xs font-bold text-[#111111] uppercase tracking-wider">
                                    Upload Ulang Bukti Transfer (Opsional)
                                </label>
                                <div class="bg-[#FFFACD] border-2 border-[#111111] p-2.5 flex items-center justify-between gap-2 text-xs">
                                    <span class="font-bold text-[#111111]">SPP Bulan Pertama (<span id="rev-ku-code">{{ $regAgeCategory?->code ?? 'Sesuai KU' }}</span>):</span>
                                    <span id="rev-spp-fee" class="font-mono font-bold text-[#111111]">
                                        {{ $expectedSpp !== null ? 'Rp ' . number_format($expectedSpp, 0, ',', '.') : 'Dikonfirmasi Admin' }}
                                    </span>
                                </div>
                                @if($registration->payment_proof)
                                    <a href="{{ asset('storage/' . $registration->payment_proof) }}" target="_blank" class="text-xs font-mono text-[#C83600] underline block">
                                        Lihat Bukti Transfer Saat Ini
                                    </a>
                                @endif
                                <input type="file" id="rev_payment" name="payment_proof" accept="image/jpeg,image/png,image/webp,image/jpg"
                                       class="w-full p-2 border-2 border-[#111111] bg-[#F4F4F4] text-xs file:mr-3 file:py-2 file:px-3 file:border-2 file:border-[#111111] file:text-xs file:font-bold file:bg-[#FFD700] file:text-[#111111] cursor-pointer">
                            </div>
                        </div>

                        <button type="submit" class="w-full btn-green py-3.5 text-sm font-bold">
                            <i class="fa-solid fa-paper-plane text-xs" aria-hidden="true"></i> Kirim Perbaikan Pendaftaran
                        </button>
                    </form>
                @endif
            </div>
        @endif

    </div>
</section>

@if($registration && $registration->status === 'revision')
@php
    $revKuJson = $ageCategories->map(fn($c) => [
        'code' => $c->code,
        'min_year' => (int) $c->min_birth_year,
        'max_year' => (int) $c->max_birth_year,
        'monthly_fee' => (int) $c->monthly_fee,
    ])->values();
@endphp
<script>
    (function() {
        const categories = @json($revKuJson);
        const birthInput = document.getElementById('rev_birth_date');
        const kuEl = document.getElementById('rev-ku-code');
        const feeEl = document.getElementById('rev-spp-fee');
        if (!birthInput || !kuEl || !feeEl) return;

        const updateRevSpp = () => {
            if (!birthInput.value) return;
            const yr = parseInt(birthInput.value.split('-')[0], 10);
            if (!yr || isNaN(yr)) return;
            const match = categories.find(c => yr >= c.min_year && yr <= c.max_year);
            if (match) {
                kuEl.textContent = match.code;
                feeEl.textContent = 'Rp ' + Number(match.monthly_fee).toLocaleString('id-ID');
            } else {
                kuEl.textContent = 'Sesuai KU';
                feeEl.textContent = 'Dikonfirmasi Admin';
            }
        };

        birthInput.addEventListener('change', updateRevSpp);
        birthInput.addEventListener('input', updateRevSpp);
    })();
</script>
@endif
@endsection
