<?php

namespace App\Http\Controllers;

use App\Models\Player;
use App\Models\Attendance;
use App\Models\AgeCategory;
use App\Models\TrainingSchedule;
use App\Models\SppPayment;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        if (!$request->filled('schedule_id')) {
            return redirect()->route('admin.schedules.index')
                ->with('info', 'Silakan pilih jadwal sesi latihan terlebih dahulu lalu klik tombol "Presensi" pada sesi yang diinginkan.');
        }

        $selectedSchedule = TrainingSchedule::find($request->schedule_id);
        if (!$selectedSchedule) {
            return redirect()->route('admin.schedules.index')
                ->with('error', 'Sesi jadwal latihan tidak ditemukan. Silakan pilih dari daftar jadwal.');
        }

        $date = $request->input('date', $selectedSchedule->schedule_date->toDateString());
        
        $query = Player::where('status', 'aktif');

        if ($request->filled('year')) {
            $query->where('birth_year', $request->year);
        }

        if ($request->filled('ku')) {
            $cat = AgeCategory::where('code', $request->ku)->first();
            if ($cat) {
                $query->whereBetween('birth_year', [$cat->min_birth_year, $cat->max_birth_year]);
            }
        } elseif ($selectedSchedule && $selectedSchedule->target_ku !== 'Semua KU') {
            $cat = AgeCategory::where('code', $selectedSchedule->target_ku)->first();
            if ($cat) {
                $query->whereBetween('birth_year', [$cat->min_birth_year, $cat->max_birth_year]);
            }
        }

        $players = $query->orderBy('birth_year', 'desc')->orderBy('full_name', 'asc')->get();

        // Existing attendances for this date or schedule
        $attQuery = Attendance::whereDate('date', $date);
        if ($selectedSchedule) {
            $attQuery->where(function($q) use ($selectedSchedule) {
                $q->where('training_schedule_id', $selectedSchedule->id)->orWhereNull('training_schedule_id');
            });
        }

        $attendances = $attQuery->get()->keyBy('player_id');

        $sessionPayments = SppPayment::where(function ($q) use ($selectedSchedule, $date) {
            $q->where('training_schedule_id', $selectedSchedule->id)
              ->orWhereDate('session_date', $date);
        })->get()->keyBy('player_id');
        $defaultSessionFee = SppPayment::DEFAULT_SESSION_FEE;

        // Fetch schedules for selector / dropdown
        $todaySchedules = TrainingSchedule::whereDate('schedule_date', $date)->get();

        $availableYears = Player::select('birth_year')
            ->distinct()
            ->orderBy('birth_year', 'desc')
            ->pluck('birth_year');

        $ageCategories = AgeCategory::all();

        return view('admin.attendances.index', compact(
            'players', 
            'date', 
            'attendances', 
            'sessionPayments',
            'defaultSessionFee',
            'availableYears', 
            'ageCategories', 
            'selectedSchedule', 
            'todaySchedules'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'attendance' => 'required|array',
        ]);

        $date = $request->date;
        $scheduleId = $request->input('schedule_id');

        foreach ($request->attendance as $playerId => $status) {
            Attendance::updateOrCreate(
                ['player_id' => $playerId, 'date' => $date],
                [
                    'status' => $status,
                    'training_schedule_id' => $scheduleId ?: null
                ]
            );
        }

        $paymentRecordedCount = 0;
        if (Auth::user()?->isAdmin() && $request->has('paid_players')) {
            $parsedDate = Carbon::parse($date);
            $paidPlayers = (array) $request->input('paid_players', []);
            foreach ($paidPlayers as $playerId => $checked) {
                if (!$checked) {
                    continue;
                }
                $alreadyPaid = SppPayment::where('player_id', $playerId)
                    ->where(function ($q) use ($scheduleId, $date) {
                        if ($scheduleId) {
                            $q->where('training_schedule_id', $scheduleId)
                              ->orWhereDate('session_date', $date);
                        } else {
                            $q->whereDate('session_date', $date);
                        }
                    })
                    ->exists();
                if ($alreadyPaid) {
                    continue;
                }
                $amount = max(1000, (int) $request->input("payment_amounts.{$playerId}", SppPayment::DEFAULT_SESSION_FEE));
                $method = $request->input("payment_methods.{$playerId}", 'tunai');
                if (!in_array($method, ['tunai', 'qris', 'transfer'], true)) {
                    $method = 'tunai';
                }

                SppPayment::create([
                    'player_id' => $playerId,
                    'training_schedule_id' => $scheduleId ?: null,
                    'session_date' => $date,
                    'periode_tahun' => (int) $parsedDate->year,
                    'periode_bulan' => (int) $parsedDate->month,
                    'jumlah' => $amount,
                    'tanggal_bayar' => $date,
                    'metode' => $method,
                    'keterangan' => 'Iuran pertemuan via Presensi (' . $parsedDate->format('d M Y') . ')',
                ]);
                $paymentRecordedCount++;
            }
        }

        if ($scheduleId) {
            $sched = TrainingSchedule::find($scheduleId);
            if ($sched && $sched->status === 'scheduled') {
                $sched->update(['status' => 'completed']);
            }
        }

        $payInfo = $paymentRecordedCount > 0 ? " & {$paymentRecordedCount} pembayaran pertemuan dicatat" : '';

        return redirect()->route('admin.attendances.index', [
            'date' => $date,
            'schedule_id' => $scheduleId
        ])->with('success', "Presensi sesi latihan tanggal " . date('d M Y', strtotime($date)) . "{$payInfo} berhasil disimpan!");
    }
}
