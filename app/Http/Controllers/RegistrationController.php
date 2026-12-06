<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use App\Models\Player;
use App\Models\Evaluation;
use App\Models\SppPayment;
use App\Models\User;
use App\Notifications\RegistrationStatusUpdatedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;

class RegistrationController extends Controller
{
    public function index()
    {
        $registrations = Registration::orderBy('created_at', 'desc')->paginate(15);
        return view('admin.registrations.index', compact('registrations'));
    }

    public function show(Registration $registration)
    {
        $matchedPlayer = $registration->matched_player;
        $waPayload = null;
        if ($registration->status === 'approved') {
            $waPayload = RegistrationStatusUpdatedNotification::buildWaPayload($registration, 'approved', $matchedPlayer);
        } elseif ($registration->status === 'revision') {
            $waPayload = RegistrationStatusUpdatedNotification::buildWaPayload($registration, 'revision');
        } elseif ($registration->status === 'rejected') {
            $waPayload = RegistrationStatusUpdatedNotification::buildWaPayload($registration, 'rejected');
        }

        return view('admin.registrations.show', compact('registration', 'matchedPlayer', 'waPayload'));
    }

    public function approve(Registration $registration)
    {
        if ($registration->status === 'approved') {
            return back()->with('info', 'Pendaftaran ini sudah disetujui sebelumnya.');
        }

        $nis = 'SSB-MJ-' . date('y') . rand(1000, 9999);
        $player = Player::create([
            'nis' => $nis,
            'full_name' => $registration->full_name,
            'nickname' => explode(' ', trim($registration->full_name))[0],
            'birth_place' => $registration->birth_place,
            'birth_date' => $registration->birth_date,
            'birth_year' => $registration->birth_year,
            'position' => $registration->position_preference,
            'height_cm' => $registration->height_cm,
            'weight_kg' => $registration->weight_kg,
            'jersey_size' => $registration->jersey_size ?? 'M',
            'school_name' => $registration->school_name,
            'parent_name' => $registration->parent_name,
            'parent_phone' => $registration->parent_phone,
            'kk_document' => $registration->kk_document,
            'status' => 'aktif',
            'spp_status' => 'Belum Bayar',
            'joined_year' => (int) date('Y'),
        ]);

        Evaluation::create([
            'player_id' => $player->id,
            'evaluation_date' => now(),
            'passing_score' => 75,
            'dribbling_score' => 75,
            'shooting_score' => 75,
            'physical_score' => 75,
            'discipline_score' => 80,
            'tactical_score' => 70,
            'coach_notes' => 'Pendaftaran online disetujui. Pemain resmi bergabung.',
        ]);

        if ($registration->payment_proof) {
            SppPayment::create([
                'player_id' => $player->id,
                'session_date' => now()->toDateString(),
                'periode_tahun' => (int) now()->year,
                'periode_bulan' => (int) now()->month,
                'jumlah' => SppPayment::DEFAULT_SESSION_FEE,
                'tanggal_bayar' => now()->toDateString(),
                'metode' => 'qris',
                'keterangan' => 'Iuran pertemuan perdana via pendaftaran online (' . $registration->registration_code . ')',
            ]);
            $player->syncCurrentSppStatus();
        }

        $registration->update([
            'status' => 'approved',
            'revision_notes' => null,
            'rejection_notes' => null,
        ]);

        $admins = User::where('role', 'admin')->get();
        if ($admins->isNotEmpty()) {
            Notification::send($admins, new RegistrationStatusUpdatedNotification($registration, 'approved', $player));
        }

        $waPayload = RegistrationStatusUpdatedNotification::buildWaPayload($registration, 'approved', $player);

        return back()
            ->with('success', "Pendaftaran {$registration->full_name} berhasil disetujui dan telah resmi ditambahkan sebagai pemain (NIS: {$nis})!")
            ->with('wa_notify', array_merge($waPayload, [
                'title' => "Pesan Konfirmasi WhatsApp ({$registration->parent_name})",
                'status' => 'approved',
            ]));
    }

    public function requestRevision(Request $request, Registration $registration)
    {
        if ($registration->status === 'approved') {
            return back()->with('info', 'Pendaftaran yang sudah disetujui tidak dapat direvisi.');
        }

        $validated = $request->validate([
            'revision_notes' => 'required|string|max:500',
        ], [
            'revision_notes.required' => 'Catatan revisi wajib diisi agar orang tua mengetahui bagian yang perlu diperbaiki.',
        ]);

        $registration->update([
            'status' => 'revision',
            'revision_notes' => $validated['revision_notes'],
            'rejection_notes' => null,
        ]);

        $admins = User::where('role', 'admin')->get();
        if ($admins->isNotEmpty()) {
            Notification::send($admins, new RegistrationStatusUpdatedNotification($registration, 'revision'));
        }

        $waPayload = RegistrationStatusUpdatedNotification::buildWaPayload($registration, 'revision');

        return back()
            ->with('success', "Permintaan revisi untuk {$registration->full_name} telah disimpan.")
            ->with('wa_notify', array_merge($waPayload, [
                'title' => "Pesan Permintaan Revisi WhatsApp ({$registration->parent_name})",
                'status' => 'revision',
            ]));
    }

    public function reject(Request $request, Registration $registration)
    {
        $validated = $request->validate([
            'rejection_notes' => 'nullable|string|max:500',
        ]);

        $registration->update([
            'status' => 'rejected',
            'rejection_notes' => $validated['rejection_notes'] ?? null,
            'revision_notes' => null,
        ]);

        $admins = User::where('role', 'admin')->get();
        if ($admins->isNotEmpty()) {
            Notification::send($admins, new RegistrationStatusUpdatedNotification($registration, 'rejected'));
        }

        $waPayload = RegistrationStatusUpdatedNotification::buildWaPayload($registration, 'rejected');

        return back()
            ->with('success', "Pendaftaran {$registration->full_name} telah ditolak.")
            ->with('wa_notify', array_merge($waPayload, [
                'title' => "Pesan Pemberitahuan Penolakan WhatsApp ({$registration->parent_name})",
                'status' => 'rejected',
            ]));
    }
}
