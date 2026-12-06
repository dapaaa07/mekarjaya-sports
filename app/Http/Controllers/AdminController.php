<?php

namespace App\Http\Controllers;

use App\Models\Player;
use App\Models\Registration;
use App\Models\Attendance;
use App\Models\AgeCategory;
use App\Models\SppPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function loginForm()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('admin.dashboard'));
        }

        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan tidak cocok.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    public function dashboard(Request $request)
    {
        $totalPlayers = Player::where('status', 'aktif')->count();
        $pendingRegistrations = Registration::where('status', 'pending')->count();
        
        // Attendance today
        $todayAtt = Attendance::whereDate('date', now()->toDateString())->count();
        $todayHadir = Attendance::whereDate('date', now()->toDateString())->where('status', 'hadir')->count();

        // SPP Summary (berbasis riwayat pembayaran bulan & tahun berjalan)
        $currentMonth = (int) now()->month;
        $currentYear = (int) now()->year;
        $sppSubquery = "(
            SELECT COALESCE(SUM(spp_payments.jumlah), 0)
            FROM spp_payments
            WHERE spp_payments.player_id = players.id
              AND spp_payments.periode_bulan = {$currentMonth}
              AND spp_payments.periode_tahun = {$currentYear}
        )";
        $feeSubquery = "COALESCE((
            SELECT monthly_fee
            FROM age_categories
            WHERE players.birth_year >= age_categories.min_birth_year
              AND players.birth_year <= age_categories.max_birth_year
            LIMIT 1
        ), 150000)";

        $sppLunas = Player::where('status', 'aktif')
            ->whereRaw("{$sppSubquery} >= {$feeSubquery}")
            ->count();
        $sppMenunggak = Player::where('status', 'aktif')
            ->whereRaw("{$sppSubquery} < {$feeSubquery}")
            ->count();

        $sppIncomeThisMonth = (int) SppPayment::where('periode_bulan', $currentMonth)
            ->where('periode_tahun', $currentYear)
            ->sum('jumlah');

        $monthlyTotals = SppPayment::select(
            'periode_tahun',
            'periode_bulan',
            DB::raw('SUM(jumlah) as total_income'),
            DB::raw('COUNT(*) as tx_count')
        )
            ->groupBy('periode_tahun', 'periode_bulan')
            ->get()
            ->keyBy(fn ($row) => $row->periode_tahun . '-' . $row->periode_bulan);

        $sppAvailableYears = $monthlyTotals->pluck('periode_tahun')
            ->map(fn ($y) => (int) $y)
            ->push($currentYear)
            ->unique()
            ->sortDesc()
            ->values();

        $sppPeriod = (string) $request->query('spp_period', '6m');
        $monthlySppIncomeHistory = collect();

        if ($sppPeriod === 'all_years') {
            $sppPeriodLabel = 'Semua Tahun';
            $sppPeriodDescription = 'Rekap total pemasukan iuran SPP siswa per tahun sepanjang riwayat.';
            $yearlyGroups = $monthlyTotals->groupBy(fn ($row) => (int) $row->periode_tahun);
            foreach ($sppAvailableYears->sort()->values() as $yr) {
                $rows = $yearlyGroups->get($yr, collect());
                $monthlySppIncomeHistory->push((object) [
                    'month' => null,
                    'year' => $yr,
                    'label' => "Tahun {$yr}",
                    'total_income' => (int) $rows->sum('total_income'),
                    'tx_count' => (int) $rows->sum('tx_count'),
                ]);
            }
        } elseif (preg_match('/^year_(\d{4})$/', $sppPeriod, $matches)) {
            $selectedYear = (int) $matches[1];
            $sppPeriodLabel = "Tahun {$selectedYear}";
            $sppPeriodDescription = "Rekap pemasukan iuran SPP siswa sepanjang tahun {$selectedYear} (Januari–Desember).";
            for ($m = 1; $m <= 12; $m++) {
                $row = $monthlyTotals->get("{$selectedYear}-{$m}");
                $monthName = SppPayment::MONTHS_ID[$m] ?? (string) $m;
                $monthlySppIncomeHistory->push((object) [
                    'month' => $m,
                    'year' => $selectedYear,
                    'label' => "{$monthName} {$selectedYear}",
                    'total_income' => $row ? (int) $row->total_income : 0,
                    'tx_count' => $row ? (int) $row->tx_count : 0,
                ]);
            }
        } else {
            $monthsBack = $sppPeriod === '12m' ? 12 : 6;
            $sppPeriod = $monthsBack === 12 ? '12m' : '6m';
            $sppPeriodLabel = "{$monthsBack} Bulan Terakhir";
            $sppPeriodDescription = "Akumulasi pemasukan iuran SPP siswa dalam {$monthsBack} bulan terakhir.";
            for ($i = $monthsBack - 1; $i >= 0; $i--) {
                $dt = now()->startOfMonth()->subMonths($i);
                $key = $dt->year . '-' . $dt->month;
                $row = $monthlyTotals->get($key);
                $monthName = SppPayment::MONTHS_ID[$dt->month] ?? (string) $dt->month;
                $monthlySppIncomeHistory->push((object) [
                    'month' => $dt->month,
                    'year' => $dt->year,
                    'label' => "{$monthName} {$dt->year}",
                    'total_income' => $row ? (int) $row->total_income : 0,
                    'tx_count' => $row ? (int) $row->tx_count : 0,
                ]);
            }
        }

        // Distribution by Birth Year (Core Pain Point Visualizer!)
        $playersByYear = Player::select('birth_year', DB::raw('count(*) as total'))
            ->where('status', 'aktif')
            ->groupBy('birth_year')
            ->orderBy('birth_year', 'desc')
            ->get();

        // Recent registrations
        $recentRegs = Registration::orderBy('created_at', 'desc')->take(5)->get();

        return view('admin.dashboard', compact(
            'totalPlayers',
            'pendingRegistrations',
            'todayAtt',
            'todayHadir',
            'sppLunas',
            'sppMenunggak',
            'sppIncomeThisMonth',
            'monthlySppIncomeHistory',
            'sppAvailableYears',
            'sppPeriod',
            'sppPeriodLabel',
            'sppPeriodDescription',
            'playersByYear',
            'recentRegs'
        ));
    }
}
