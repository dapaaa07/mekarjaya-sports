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

    public function dashboard()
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

        $monthlySppIncomeHistory = collect();
        for ($i = 5; $i >= 0; $i--) {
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
            'playersByYear',
            'recentRegs'
        ));
    }
}
