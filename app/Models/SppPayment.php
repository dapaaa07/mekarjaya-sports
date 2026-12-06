<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SppPayment extends Model
{
    protected $guarded = [];

    public const DEFAULT_SESSION_FEE = 15000;

    protected $casts = [
        'training_schedule_id' => 'integer',
        'session_date' => 'date',
        'tanggal_bayar' => 'date',
        'periode_bulan' => 'integer',
        'periode_tahun' => 'integer',
        'jumlah' => 'integer',
    ];

    public const MONTHS_ID = [
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember',
    ];

    public function player()
    {
        return $this->belongsTo(Player::class);
    }

    public function trainingSchedule()
    {
        return $this->belongsTo(TrainingSchedule::class);
    }

    public function getPeriodLabelAttribute(): string
    {
        if ($this->session_date) {
            return $this->session_date->format('d M Y');
        }
        if ($this->tanggal_bayar) {
            return $this->tanggal_bayar->format('d M Y');
        }
        $monthName = self::MONTHS_ID[$this->periode_bulan] ?? (string) $this->periode_bulan;
        return "{$monthName} {$this->periode_tahun}";
    }

    public function getFormattedJumlahAttribute(): string
    {
        return 'Rp ' . number_format($this->jumlah, 0, ',', '.');
    }
}
