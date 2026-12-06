<?php

namespace App\Http\Controllers;

use App\Models\TrainingSchedule;
use App\Models\AgeCategory;
use App\Models\Coach;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        $query = TrainingSchedule::query()->orderBy('schedule_date', 'desc')->orderBy('start_time', 'asc');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('ku')) {
            $query->where(function($q) use ($request) {
                $q->where('target_ku', $request->ku)->orWhere('target_ku', 'Semua KU');
            });
        }

        $schedules = $query->paginate(15)->withQueryString();
        $ageCategories = AgeCategory::all();

        return view('admin.schedules.index', compact('schedules', 'ageCategories'));
    }

    public function create()
    {
        $ageCategories = AgeCategory::all();
        $coaches = Coach::all();
        return view('admin.schedules.create', compact('ageCategories', 'coaches'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'schedule_date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'required',
            'location' => 'required|string|max:255',
            'target_ku' => 'required|string',
            'status' => 'required|in:scheduled,completed,cancelled',
        ]);

        TrainingSchedule::create([
            'title' => $request->title,
            'schedule_date' => $request->schedule_date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'location' => $request->location,
            'target_ku' => $request->target_ku,
            'coach_in_charge' => $request->coach_in_charge,
            'notes' => $request->notes,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.schedules.index')->with('success', 'Jadwal latihan berhasil ditambahkan!');
    }

    public function edit(TrainingSchedule $schedule)
    {
        $ageCategories = AgeCategory::all();
        $coaches = Coach::all();
        return view('admin.schedules.edit', compact('schedule', 'ageCategories', 'coaches'));
    }

    public function update(Request $request, TrainingSchedule $schedule)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'schedule_date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'required',
            'location' => 'required|string|max:255',
            'target_ku' => 'required|string',
            'status' => 'required|in:scheduled,completed,cancelled',
        ]);

        $schedule->update([
            'title' => $request->title,
            'schedule_date' => $request->schedule_date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'location' => $request->location,
            'target_ku' => $request->target_ku,
            'coach_in_charge' => $request->coach_in_charge,
            'notes' => $request->notes,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.schedules.index')->with('success', 'Jadwal latihan berhasil diperbarui!');
    }

    public function destroy(TrainingSchedule $schedule)
    {
        $schedule->delete();
        return redirect()->route('admin.schedules.index')->with('success', 'Jadwal latihan berhasil dihapus!');
    }

    public function generateRoutine()
    {
        $headCoach = Coach::where('role_title', 'Head Coach')->value('name') ?? 'Rangga Kusumah, S.Or.';
        $createdCount = 0;

        for ($d = 0; $d < 28; $d++) {
            $dt = now()->startOfDay()->addDays($d);
            $dow = $dt->dayOfWeek; // 2=Selasa, 4=Kamis, 6=Sabtu
            if (!in_array($dow, [2, 4, 6], true)) {
                continue;
            }

            $dateStr = $dt->toDateString();
            if (TrainingSchedule::whereDate('schedule_date', $dateStr)->exists()) {
                continue;
            }

            if ($dow === 6) {
                TrainingSchedule::create([
                    'title' => 'Latihan Rutin Sabtu Pagi',
                    'schedule_date' => $dateStr,
                    'start_time' => '07:30:00',
                    'end_time' => '09:30:00',
                    'location' => 'Mekar Jaya Mini Soccer',
                    'target_ku' => 'Semua KU',
                    'coach_in_charge' => $headCoach,
                    'notes' => 'Jadwal tetap setiap Sabtu pukul 07.30 WIB s.d. selesai.',
                    'status' => 'scheduled',
                ]);
            } else {
                $dayLabel = $dow === 2 ? 'Selasa' : 'Kamis';
                TrainingSchedule::create([
                    'title' => "Latihan Rutin {$dayLabel} Sore",
                    'schedule_date' => $dateStr,
                    'start_time' => '15:30:00',
                    'end_time' => '17:30:00',
                    'location' => 'Lapang Veteran Dangdeur Subang',
                    'target_ku' => 'Semua KU',
                    'coach_in_charge' => $headCoach,
                    'notes' => "Jadwal tetap setiap {$dayLabel} pukul 15.30 WIB s.d. selesai.",
                    'status' => 'scheduled',
                ]);
            }

            $createdCount++;
        }

        $msg = $createdCount > 0
            ? "Berhasil membuat {$createdCount} sesi jadwal latihan rutin untuk 4 minggu ke depan."
            : 'Seluruh jadwal latihan rutin untuk 4 minggu ke depan sudah tersedia.';

        return redirect()->route('admin.schedules.index')->with('success', $msg);
    }
}
