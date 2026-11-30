@extends('layouts.admin')

@section('title', 'Manajemen Pemain Per Tahun - Mekar Jaya Sport Subang')
@section('page-header', 'Manajemen Data Pemain SSB')

@section('content')

<div class="space-y-6">

    <!-- Header Control Bar -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 editorial-card p-6 border-l-[6px] border-l-[#FF8C00]">
        <div>
            <h2 class="font-bold text-[#111111] text-base sm:text-lg flex items-center gap-2">
                <i class="fa-solid fa-users text-[#C83600]" aria-hidden="true"></i> Master Data Siswa SSB Mekar Jaya
            </h2>
            <p class="text-xs text-[#525252] mt-0.5">Total <strong class="font-mono text-[#111111]">{{ $players->total() }}</strong> pemain terdaftar (berdasarkan filter aktif).</p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('admin.players.print', request()->all()) }}" target="_blank"
               class="btn-secondary text-xs py-2.5 px-4">
                <i class="fa-solid fa-print" aria-hidden="true"></i> Cetak Roster Filter Ini
            </a>
            @if(Auth::user()?->isAdmin())
            <a href="{{ route('admin.players.create') }}"
               class="btn-primary text-xs py-2.5 px-4">
                <i class="fa-solid fa-plus text-xs" aria-hidden="true"></i> Tambah Pemain Baru
            </a>
            @endif
        </div>
    </div>

    <!-- FILTER SYSTEM -->
    <div class="editorial-card p-6">
        <form action="{{ route('admin.players.index') }}" method="GET" class="space-y-4">

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-12 gap-4 items-end text-xs">

                <!-- Search Input -->
                <div class="md:col-span-4">
                    <label for="search" class="block font-bold text-[#111111] uppercase tracking-wider text-xs mb-1.5">Cari Nama / NIS / Panggilan</label>
                    <input type="text" id="search" name="search" value="{{ request('search') }}"
                           autocorrect="off" autocapitalize="off" spellcheck="false"
                           placeholder="Contoh: Fatih, SSB-MJ..."
                           class="ds-input text-sm py-2.5">
                </div>

                <!-- Filter by Birth Year -->
                <div class="md:col-span-3">
                    <label for="year" class="block font-bold text-[#111111] uppercase tracking-wider text-xs mb-1.5">
                        <i class="fa-solid fa-calendar text-[#C83600] mr-1" aria-hidden="true"></i> Filter Tahun Lahir
                    </label>
                    <select id="year" name="year" class="ds-input text-sm py-2.5 font-medium">
                        <option value="">-- Semua Tahun Lahir --</option>
                        @foreach($availableYears as $yr)
                            <option value="{{ $yr }}" {{ request('year') == $yr ? 'selected' : '' }}>
                                Kelahiran {{ $yr }} (Usia {{ date('Y') - $yr }} Thn)
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Filter by Kelompok Umur -->
                <div class="md:col-span-2">
                    <label for="ku" class="block font-bold text-[#111111] uppercase tracking-wider text-xs mb-1.5">Kelompok Umur</label>
                    <select id="ku" name="ku" class="ds-input text-sm py-2.5">
                        <option value="">-- Semua KU --</option>
                        @foreach($ageCategories as $cat)
                            <option value="{{ $cat->code }}" {{ request('ku') == $cat->code ? 'selected' : '' }}>
                                {{ $cat->code }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Filter by SPP Status -->
                <div class="md:col-span-2">
                    <label for="spp_status" class="block font-bold text-[#111111] uppercase tracking-wider text-xs mb-1.5">Status SPP</label>
                    <select id="spp_status" name="spp_status" class="ds-input text-sm py-2.5">
                        <option value="">-- Semua SPP --</option>
                        <option value="Lunas" {{ request('spp_status') == 'Lunas' ? 'selected' : '' }}>Lunas</option>
                        <option value="Belum Bayar" {{ request('spp_status') == 'Belum Bayar' ? 'selected' : '' }}>Belum Bayar</option>
                    </select>
                </div>

                <!-- Submit & Reset Button -->
                <div class="md:col-span-1 flex gap-1.5">
                    <button type="submit" aria-label="Terapkan filter pemain" title="Terapkan Filter"
                            class="w-full btn-primary text-xs py-2.5 px-3">
                        <i class="fa-solid fa-filter" aria-hidden="true"></i>
                    </button>
                    @if(request()->hasAny(['year', 'ku', 'search', 'spp_status']))
                        <a href="{{ route('admin.players.index') }}" aria-label="Reset filter" title="Reset Filter"
                           class="btn-secondary text-xs py-2.5 px-3">
                            <i class="fa-solid fa-rotate-left" aria-hidden="true"></i>
                        </a>
                    @endif
                </div>

            </div>

            <!-- Quick Year Filter Chips Bar -->
            <div class="pt-4 border-t-2 border-[#111111] flex flex-wrap items-center gap-2">
                <span class="text-xs font-mono font-bold text-[#525252] uppercase tracking-wider mr-1">Filter Instan Tahun:</span>
                <a href="{{ route('admin.players.index') }}"
                   class="min-h-[40px] px-3 py-1.5 text-xs font-mono font-bold border-2 border-[#111111] inline-flex items-center transition-colors {{ !request('year') ? 'bg-[#111111] text-[#FFD700]' : 'bg-[#FFFACD] text-[#111111] hover:bg-[#FFD700]' }}">
                    Semua
                </a>
                @foreach($availableYears as $yr)
                    <a href="{{ route('admin.players.index', ['year' => $yr]) }}"
                       class="min-h-[40px] px-3 py-1.5 text-xs font-mono font-bold border-2 border-[#111111] inline-flex items-center transition-colors {{ request('year') == $yr ? 'bg-[#FF8C00] text-[#111111]' : 'bg-[#FFFACD] text-[#111111] hover:bg-[#FFD700]' }}">
                        {{ $yr }}
                    </a>
                @endforeach
            </div>

        </form>
    </div>

    <!-- Player Data Table -->
    <div class="editorial-card p-0 overflow-hidden">

        <div class="overflow-x-auto">
            <table class="w-full min-w-[960px] text-left text-xs text-[#111111]">
                <thead class="bg-[#111111] text-white font-mono font-bold uppercase text-[11px]">
                    <tr>
                        <th class="p-4 whitespace-nowrap">NIS &amp; Pemain</th>
                        <th class="p-4 whitespace-nowrap">Tahun Lahir &amp; Usia</th>
                        <th class="p-4 whitespace-nowrap">Kelompok Umur</th>
                        <th class="p-4 whitespace-nowrap">Posisi</th>
                        <th class="p-4 whitespace-nowrap">Orang Tua / WA</th>
                        <th class="p-4 whitespace-nowrap">Status SPP</th>
                        <th class="p-4 text-right whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y-2 divide-[#111111] bg-white">
                    @forelse($players as $player)
                        <tr class="hover:bg-[#FFFACD] transition-colors">

                            <!-- NIS & Player Name -->
                            <td class="p-4 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-[#FF8C00] text-[#111111] border-2 border-[#111111] font-mono font-bold flex items-center justify-center text-sm flex-shrink-0">
                                        {{ strtoupper(substr($player->full_name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <a href="{{ route('admin.players.show', $player->id) }}" class="font-bold text-[#111111] hover:text-[#C83600] hover:underline text-sm block leading-tight transition-colors">
                                            {{ $player->full_name }}
                                        </a>
                                        <span class="text-xs text-[#525252] font-mono">{{ $player->nis }}</span>
                                    </div>
                                </div>
                            </td>

                            <!-- Birth Year & Age -->
                            <td class="p-4 whitespace-nowrap">
                                <span class="px-2.5 py-1 bg-[#111111] text-[#FFD700] font-mono font-bold text-xs inline-block whitespace-nowrap">
                                    {{ $player->birth_year }}
                                </span>
                                <span class="text-xs font-bold text-[#111111] ml-1">({{ $player->age }} Thn)</span>
                                <span class="block text-[11px] font-mono text-[#525252] mt-0.5">{{ date('d M Y', strtotime($player->birth_date)) }}</span>
                            </td>

                            <!-- Kelompok Umur Badge -->
                            <td class="p-4 whitespace-nowrap">
                                <span class="badge-secondary font-mono whitespace-nowrap inline-block">{{ $player->age_category_badge }}</span>
                            </td>

                            <!-- Position -->
                            <td class="p-4 whitespace-nowrap">
                                <span class="inline-block whitespace-nowrap px-2.5 py-1 border border-[#111111] bg-white text-[#111111] text-xs font-semibold">
                                    {{ $player->position }}
                                </span>
                            </td>

                            <!-- Parent Info -->
                            <td class="p-4 whitespace-nowrap">
                                <span class="block font-bold text-[#111111]">{{ $player->parent_name }}</span>
                                <span class="text-xs font-mono text-[#525252] block whitespace-nowrap"><i class="fa-brands fa-whatsapp text-[#166534] mr-1" aria-hidden="true"></i> {{ $player->parent_phone }}</span>
                            </td>

                            <!-- SPP Status (Derived from Current Month SppPayment Ledger) -->
                            <td class="p-4 whitespace-nowrap">
                                <div class="flex flex-wrap items-center gap-2">
                                    @php
                                        $curPaid = $player->getTotalSppPaidForMonth();
                                        $curShortage = $player->getSppShortageForMonth();
                                        $arrearsCount = $player->spp_arrears_count;
                                        $totalArrears = $player->total_spp_arrears;
                                    @endphp
                                    @if($arrearsCount > 1)
                                        <div>
                                            <span class="badge-danger text-xs font-mono inline-block bg-[#DC2626] text-white border border-[#111111]">
                                                <i class="fa-solid fa-triangle-exclamation mr-1" aria-hidden="true"></i> Menunggak {{ $arrearsCount }} Bln
                                            </span>
                                            <span class="block text-[10px] font-mono text-[#B91C1C] font-bold mt-0.5">Total: Rp {{ number_format($totalArrears, 0, ',', '.') }}</span>
                                        </div>
                                        @if(Auth::user()?->isAdmin())
                                            <a href="{{ route('admin.players.show', $player->id) }}#spp-section"
                                               class="min-h-[40px] px-2.5 py-1 bg-[#FFD700] hover:bg-[#FFA500] text-[#111111] border-2 border-[#111111] text-[11px] font-bold inline-flex items-center gap-1 transition-colors">
                                                <i class="fa-solid fa-receipt text-[10px]" aria-hidden="true"></i> Lunasi SPP
                                            </a>
                                        @else
                                            <a href="{{ route('admin.players.show', $player->id) }}#spp-section"
                                               title="Lihat Riwayat SPP {{ $player->full_name }}"
                                               class="min-h-[40px] px-2.5 py-1 bg-white hover:bg-[#FFD700] text-[#111111] border border-[#111111] text-[11px] font-mono font-bold inline-flex items-center transition-colors">
                                                Riwayat
                                            </a>
                                        @endif
                                    @elseif($player->hasPaidSppForMonth())
                                        <span class="badge-success text-xs font-mono">
                                            <i class="fa-solid fa-check mr-1" aria-hidden="true"></i> Lunas
                                        </span>
                                        <a href="{{ route('admin.players.show', $player->id) }}#spp-section"
                                           title="Lihat &amp; Catat Riwayat SPP {{ $player->full_name }}"
                                           class="min-h-[40px] px-2.5 py-1 bg-white hover:bg-[#FFD700] text-[#111111] border border-[#111111] text-[11px] font-mono font-bold inline-flex items-center transition-colors">
                                            Riwayat
                                        </a>
                                    @elseif($curPaid > 0)
                                        <div>
                                            <span class="badge-secondary text-xs font-mono inline-block">
                                                <i class="fa-solid fa-clock mr-1" aria-hidden="true"></i> Belum Lunas
                                            </span>
                                            <span class="block text-[10px] font-mono text-[#B91C1C] font-bold mt-0.5">Kurang Rp {{ number_format($curShortage, 0, ',', '.') }}</span>
                                        </div>
                                        @if(Auth::user()?->isAdmin())
                                            <a href="{{ route('admin.players.show', $player->id) }}#spp-section"
                                               class="min-h-[40px] px-2.5 py-1 bg-[#FFD700] hover:bg-[#FFA500] text-[#111111] border-2 border-[#111111] text-[11px] font-bold inline-flex items-center gap-1 transition-colors">
                                                <i class="fa-solid fa-receipt text-[10px]" aria-hidden="true"></i> Lunasi SPP
                                            </a>
                                        @else
                                            <a href="{{ route('admin.players.show', $player->id) }}#spp-section"
                                               title="Lihat Riwayat SPP {{ $player->full_name }}"
                                               class="min-h-[40px] px-2.5 py-1 bg-white hover:bg-[#FFD700] text-[#111111] border border-[#111111] text-[11px] font-mono font-bold inline-flex items-center transition-colors">
                                                Riwayat
                                            </a>
                                        @endif
                                    @else
                                        <span class="badge-danger text-xs font-mono">
                                            <i class="fa-solid fa-circle-exclamation mr-1" aria-hidden="true"></i> Belum Bayar
                                        </span>
                                        @if(Auth::user()?->isAdmin())
                                            <a href="{{ route('admin.players.show', $player->id) }}#spp-section"
                                               class="min-h-[40px] px-2.5 py-1 bg-[#FFD700] hover:bg-[#FFA500] text-[#111111] border-2 border-[#111111] text-[11px] font-bold inline-flex items-center gap-1 transition-colors">
                                                <i class="fa-solid fa-receipt text-[10px]" aria-hidden="true"></i> Bayar SPP
                                            </a>
                                        @else
                                            <a href="{{ route('admin.players.show', $player->id) }}#spp-section"
                                               title="Lihat Riwayat SPP {{ $player->full_name }}"
                                               class="min-h-[40px] px-2.5 py-1 bg-white hover:bg-[#FFD700] text-[#111111] border border-[#111111] text-[11px] font-mono font-bold inline-flex items-center transition-colors">
                                                Riwayat
                                            </a>
                                        @endif
                                    @endif
                                </div>
                            </td>

                            <!-- Action Buttons -->
                            <td class="p-4 text-right whitespace-nowrap">
                                <div class="flex items-center justify-end gap-1.5">
                                    <a href="{{ route('admin.players.show', $player->id) }}"
                                       title="Lihat Rapor Radar"
                                       aria-label="Lihat rapor {{ $player->full_name }}"
                                       class="w-10 h-10 bg-white text-[#111111] hover:bg-[#FF8C00] hover:text-[#111111] border-2 border-[#111111] flex items-center justify-center transition-colors">
                                        <i class="fa-solid fa-eye text-xs" aria-hidden="true"></i>
                                    </a>
                                    @if(Auth::user()?->isAdmin())
                                    <a href="{{ route('admin.players.edit', $player->id) }}"
                                       title="Edit Data"
                                       aria-label="Edit data {{ $player->full_name }}"
                                       class="w-10 h-10 bg-white text-[#111111] hover:bg-[#FFD700] hover:text-[#111111] border-2 border-[#111111] flex items-center justify-center transition-colors">
                                        <i class="fa-solid fa-pen-to-square text-xs" aria-hidden="true"></i>
                                    </a>
                                    <form action="{{ route('admin.players.destroy', $player->id) }}" method="POST" onsubmit="return confirm('Hapus data pemain {{ $player->full_name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                title="Hapus Pemain"
                                                aria-label="Hapus {{ $player->full_name }}"
                                                class="w-10 h-10 bg-white text-[#991B1B] hover:bg-[#FF4500] hover:text-[#000000] border-2 border-[#111111] flex items-center justify-center transition-colors cursor-pointer">
                                            <i class="fa-solid fa-trash text-xs" aria-hidden="true"></i>
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-12 text-center text-[#525252]">
                                Tidak ada data pemain yang cocok dengan kriteria filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="p-4 border-t-2 border-[#111111] bg-white">
            {{ $players->links() }}
        </div>

    </div>

</div>

@endsection
