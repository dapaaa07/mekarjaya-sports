<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Player;
use App\Models\AgeCategory;
use App\Models\Attendance;
use App\Models\Evaluation;
use App\Models\Registration;
use App\Models\Coach;
use App\Models\MiniSoccerRate;
use App\Models\TrainingSchedule;
use App\Models\SppPayment;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Admin & Coach Users
        User::updateOrCreate(
            ['email' => 'admin@mekarjaya.com'],
            [
                'name' => 'Admin Mekar Jaya Subang',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'coach@mekarjaya.com'],
            [
                'name' => 'Coach Hendra Wijaya',
                'password' => Hash::make('password'),
                'role' => 'coach',
            ]
        );

        // 2. Age Categories (KU-4 s/d KU-17)
        $categories = [
            [
                'category_name' => 'Kelompok Umur KU-4 (Kelahiran 2022 - 2023)',
                'code' => 'KU-4',
                'min_birth_year' => 2022,
                'max_birth_year' => 2023,
                'monthly_fee' => 150000,
                'schedule_days' => 'Selasa, Kamis & Sabtu',
                'schedule_time' => 'Sel & Kam 15.30 • Sab 07.30 WIB',
                'description' => 'Pengenalan gerak dasar, koordinasi motorik, dan fun football usia dini.'
            ],
            [
                'category_name' => 'Kelompok Umur KU-6 (Kelahiran 2020 - 2021)',
                'code' => 'KU-6',
                'min_birth_year' => 2020,
                'max_birth_year' => 2021,
                'monthly_fee' => 150000,
                'schedule_days' => 'Selasa, Kamis & Sabtu',
                'schedule_time' => 'Sel & Kam 15.30 • Sab 07.30 WIB',
                'description' => 'Pengembangan kelincahan, penguasaan bola dasar, dan permainan tim kecil.'
            ],
            [
                'category_name' => 'Kelompok Umur KU-8 (Kelahiran 2018 - 2019)',
                'code' => 'KU-8',
                'min_birth_year' => 2018,
                'max_birth_year' => 2019,
                'monthly_fee' => 150000,
                'schedule_days' => 'Selasa, Kamis & Sabtu',
                'schedule_time' => 'Sel & Kam 15.30 • Sab 07.30 WIB',
                'description' => 'Fondasi teknik dasar passing, dribbling, dan pengenalan aturan permainan.'
            ],
            [
                'category_name' => 'Kelompok Umur KU-10 (Kelahiran 2016 - 2017)',
                'code' => 'KU-10',
                'min_birth_year' => 2016,
                'max_birth_year' => 2017,
                'monthly_fee' => 150000,
                'schedule_days' => 'Selasa, Kamis & Sabtu',
                'schedule_time' => 'Sel & Kam 15.30 • Sab 07.30 WIB',
                'description' => 'Pemantapan kontrol bola, passing akurat, dan pemahaman posisi 7v7.'
            ],
            [
                'category_name' => 'Kelompok Umur KU-12 (Kelahiran 2014 - 2015)',
                'code' => 'KU-12',
                'min_birth_year' => 2014,
                'max_birth_year' => 2015,
                'monthly_fee' => 150000,
                'schedule_days' => 'Selasa, Kamis & Sabtu',
                'schedule_time' => 'Sel & Kam 15.30 • Sab 07.30 WIB',
                'description' => 'Pengembangan passing, dribbling, serta transisi taktik 7v7 dan 9v9.'
            ],
            [
                'category_name' => 'Kelompok Umur KU-14 (Kelahiran 2012 - 2013)',
                'code' => 'KU-14',
                'min_birth_year' => 2012,
                'max_birth_year' => 2013,
                'monthly_fee' => 175000,
                'schedule_days' => 'Selasa, Kamis & Sabtu',
                'schedule_time' => 'Sel & Kam 15.30 • Sab 07.30 WIB',
                'description' => 'Persiapan turnamen usia muda, taktik 11v11, serta ketahanan fisik.'
            ],
            [
                'category_name' => 'Kelompok Umur KU-16 (Kelahiran 2010 - 2011)',
                'code' => 'KU-16',
                'min_birth_year' => 2010,
                'max_birth_year' => 2011,
                'monthly_fee' => 175000,
                'schedule_days' => 'Selasa, Kamis & Sabtu',
                'schedule_time' => 'Sel & Kam 15.30 • Sab 07.30 WIB',
                'description' => 'Taktik pertandingan lanjutan, penguatan fisik, dan kejuaraan daerah Subang.'
            ],
            [
                'category_name' => 'Kelompok Umur KU-17 (Kelahiran 2009)',
                'code' => 'KU-17',
                'min_birth_year' => 2009,
                'max_birth_year' => 2009,
                'monthly_fee' => 200000,
                'schedule_days' => 'Selasa, Kamis & Sabtu',
                'schedule_time' => 'Sel & Kam 15.30 • Sab 07.30 WIB',
                'description' => 'Pembinaan kompetitif menuju Soeratin U-17, Liga 3, dan jenjang senior.'
            ],
        ];

        AgeCategory::whereNotIn('code', collect($categories)->pluck('code'))->delete();
        foreach ($categories as $cat) {
            AgeCategory::updateOrCreate(['code' => $cat['code']], $cat);
        }

        // 3. Coaches (Sesuai Struktur Coaching Staff MJFA - New Era)
        $coaches = [
            [
                'name' => 'Rangga Kusumah, S.Or.',
                'role_title' => 'Head Coach',
                'license' => 'Lisensi D Nasional PSSI',
                'experience_years' => 8,
                'photo' => 'images/coaches/coach_1.jpg',
                'phone' => '0851-3346-3626',
            ],
            [
                'name' => 'Robby Abdul Korib',
                'role_title' => 'Asisten Coach',
                'license' => 'Lisensi D Nasional PSSI',
                'experience_years' => 6,
                'photo' => 'images/coaches/coach_2.jpg',
                'phone' => '0851-3346-3626',
            ],
            [
                'name' => 'Bagas Munggaran Erdian P',
                'role_title' => 'Staff Coach',
                'license' => 'Staff Kepelatihan MJFA',
                'experience_years' => 4,
                'photo' => 'images/coaches/coach_3.jpg',
                'phone' => null,
            ],
            [
                'name' => 'Naufal Febian Ariefin',
                'role_title' => 'Staff Coach',
                'license' => 'Lisensi Wasit C3 Diploma PSSI',
                'experience_years' => 4,
                'photo' => 'images/coaches/coach_4.jpg',
                'phone' => null,
            ],
            [
                'name' => 'Mohamad Reza N, S.E.',
                'role_title' => 'Analytical Team',
                'license' => 'Video & Performance Analysis',
                'experience_years' => 4,
                'photo' => 'images/coaches/coach_5.jpg',
                'phone' => null,
            ],
        ];

        Coach::whereNotIn('name', collect($coaches)->pluck('name'))->delete();
        foreach ($coaches as $c) {
            Coach::updateOrCreate(['name' => $c['name']], $c);
        }

        // 4. Sample Training Schedules (Jadwal Latihan Terhubung Dengan Presensi)
        $schedulesData = [
            [
                'title' => 'Sesi Latihan Rutin Teknik Dasar & Ball Control',
                'schedule_date' => '2026-09-01',
                'start_time' => '15:30:00',
                'end_time' => '17:30:00',
                'location' => 'Lapangan Veteran Dangdeur Subang',
                'target_ku' => 'Semua KU',
                'coach_in_charge' => 'Coach Hendra Wijaya',
                'notes' => 'Fokus penguatan passing pendek dan stamina pemain.',
                'status' => 'completed',
            ],
            [
                'title' => 'Sesi Simulasi Pertandingan & Taktik 7v7',
                'schedule_date' => '2026-09-03',
                'start_time' => '15:30:00',
                'end_time' => '17:30:00',
                'location' => 'Lapangan Veteran Dangdeur Subang',
                'target_ku' => 'U-12',
                'coach_in_charge' => 'Coach Asep Sunandar',
                'notes' => 'Simulasi pergerakan tanpa bola dan transisi bertahan ke menyerang.',
                'status' => 'completed',
            ],
            [
                'title' => 'Latihan Rutin Fisik & Endurance KU U-14',
                'schedule_date' => '2026-09-08',
                'start_time' => '15:30:00',
                'end_time' => '17:30:00',
                'location' => 'Lapangan Veteran Dangdeur Subang',
                'target_ku' => 'U-14',
                'coach_in_charge' => 'Coach Hendra Wijaya',
                'notes' => 'Tes fisik periodik dan kecepatan sprin 30 meter.',
                'status' => 'completed',
            ],
            [
                'title' => 'Latihan Khusus Kiper & Finishing Striker',
                'schedule_date' => '2026-09-10',
                'start_time' => '15:30:00',
                'end_time' => '17:30:00',
                'location' => 'Mekar Jaya Mini Soccer Subang',
                'target_ku' => 'Semua KU',
                'coach_in_charge' => 'Coach Rizky Permana',
                'notes' => 'Latihan menangkap bola udara dan tendangan jarak jauh.',
                'status' => 'completed',
            ],
            [
                'title' => 'Latihan Taktik Pertandingan U-16 & U-18',
                'schedule_date' => '2026-09-15',
                'start_time' => '16:00:00',
                'end_time' => '18:00:00',
                'location' => 'Lapangan Veteran Dangdeur Subang',
                'target_ku' => 'U-16',
                'coach_in_charge' => 'Coach Hendra Wijaya',
                'notes' => 'Persiapan turnamen antar SSB Kabupaten Subang.',
                'status' => 'completed',
            ],
            [
                'title' => 'Sesi Latihan Rutin & Skema Set-Piece',
                'schedule_date' => '2026-09-18',
                'start_time' => '15:30:00',
                'end_time' => '17:30:00',
                'location' => 'Lapangan Veteran Dangdeur Subang',
                'target_ku' => 'Semua KU',
                'coach_in_charge' => 'Coach Hendra Wijaya',
                'notes' => 'Latihan bola mati (corner kick & free kick) dan penyelesaian akhir.',
                'status' => 'scheduled',
            ],
            [
                'title' => 'Internal Game Match U-12 vs U-14',
                'schedule_date' => '2026-09-20',
                'start_time' => '15:30:00',
                'end_time' => '17:30:00',
                'location' => 'Lapangan Veteran Dangdeur Subang',
                'target_ku' => 'U-12',
                'coach_in_charge' => 'Coach Asep Sunandar',
                'notes' => 'Uji tanding internal untuk seleksi tim inti kejuaraan Subang.',
                'status' => 'scheduled',
            ],
        ];

        $createdSchedules = [];
        foreach ($schedulesData as $sData) {
            $createdSchedules[$sData['schedule_date']] = TrainingSchedule::updateOrCreate(
                ['schedule_date' => $sData['schedule_date'], 'title' => $sData['title']],
                $sData
            );
        }

        // 5. Players (30 Data Siswa SSB Mekar Jaya Subang across KU-4 s/d KU-17)
        $samplePlayers = [
            // KU-4 (2022)
            ['name' => 'Rayyan Alfarezi Subang', 'birth_year' => 2022, 'dob' => '2022-03-14', 'pos' => 'Penyerang Sayap', 'nis' => 'SSB-MJ-2201'],

            // KU-6 (2020 - 2021)
            ['name' => 'Arkana Putra Pratama', 'birth_year' => 2021, 'dob' => '2021-05-19', 'pos' => 'Gelandang', 'nis' => 'SSB-MJ-2101'],
            ['name' => 'Kenzo Alvaro Subang', 'birth_year' => 2020, 'dob' => '2020-08-07', 'pos' => 'Striker', 'nis' => 'SSB-MJ-2001'],

            // KU-8 (2018 - 2019)
            ['name' => 'Zidan Ramadhan Cigadung', 'birth_year' => 2019, 'dob' => '2019-02-22', 'pos' => 'Gelandang', 'nis' => 'SSB-MJ-1901'],
            ['name' => 'Gibran Maulana', 'birth_year' => 2018, 'dob' => '2018-06-11', 'pos' => 'Bek Tengah', 'nis' => 'SSB-MJ-1801'],
            ['name' => 'Azka Fauzan Subang', 'birth_year' => 2018, 'dob' => '2018-10-03', 'pos' => 'Kiper', 'nis' => 'SSB-MJ-1802'],

            // KU-10 (2016 - 2017)
            ['name' => 'Muhammad Fatih Subang', 'birth_year' => 2017, 'dob' => '2017-04-12', 'pos' => 'Penyerang Sayap', 'nis' => 'SSB-MJ-1701'],
            ['name' => 'Aditya Pratama', 'birth_year' => 2017, 'dob' => '2017-08-25', 'pos' => 'Gelandang', 'nis' => 'SSB-MJ-1702'],
            ['name' => 'Rafi Ahmad Ramadhan', 'birth_year' => 2016, 'dob' => '2016-01-15', 'pos' => 'Striker', 'nis' => 'SSB-MJ-1601'],
            ['name' => 'Daffi Alghifari', 'birth_year' => 2016, 'dob' => '2016-09-30', 'pos' => 'Bek Sayap', 'nis' => 'SSB-MJ-1602'],
            ['name' => 'Bintang Febrian', 'birth_year' => 2016, 'dob' => '2016-11-05', 'pos' => 'Kiper', 'nis' => 'SSB-MJ-1603'],

            // KU-12 (2014 - 2015)
            ['name' => 'Reza Pahlevi Dangdeur', 'birth_year' => 2015, 'dob' => '2015-03-18', 'pos' => 'Gelandang Serang', 'nis' => 'SSB-MJ-1501'],
            ['name' => 'Farhan Saputra', 'birth_year' => 2015, 'dob' => '2015-06-22', 'pos' => 'Bek Tengah', 'nis' => 'SSB-MJ-1502'],
            ['name' => 'Gilang Ramadhan', 'birth_year' => 2015, 'dob' => '2015-10-14', 'pos' => 'Bek Sayap', 'nis' => 'SSB-MJ-1503'],
            ['name' => 'Fathan Mubina Subang', 'birth_year' => 2014, 'dob' => '2014-02-10', 'pos' => 'Striker', 'nis' => 'SSB-MJ-1401'],
            ['name' => 'Naufal Rizqullah', 'birth_year' => 2014, 'dob' => '2014-07-19', 'pos' => 'Gelandang Bertahan', 'nis' => 'SSB-MJ-1402'],
            ['name' => 'Kevin Sanjaya', 'birth_year' => 2014, 'dob' => '2014-12-01', 'pos' => 'Kiper', 'nis' => 'SSB-MJ-1403'],

            // KU-14 (2012 - 2013)
            ['name' => 'Arya Wiguna Cigadung', 'birth_year' => 2013, 'dob' => '2013-04-05', 'pos' => 'Bek Tengah', 'nis' => 'SSB-MJ-1301'],
            ['name' => 'Dimas Anggara', 'birth_year' => 2013, 'dob' => '2013-08-11', 'pos' => 'Penyerang Sayap', 'nis' => 'SSB-MJ-1302'],
            ['name' => 'Zaky Mubarok', 'birth_year' => 2013, 'dob' => '2013-10-28', 'pos' => 'Gelandang Serang', 'nis' => 'SSB-MJ-1303'],
            ['name' => 'Rangga Putra Subang', 'birth_year' => 2012, 'dob' => '2012-01-20', 'pos' => 'Striker', 'nis' => 'SSB-MJ-1201'],
            ['name' => 'Iqbal Tawakal', 'birth_year' => 2012, 'dob' => '2012-05-14', 'pos' => 'Bek Sayap', 'nis' => 'SSB-MJ-1202'],
            ['name' => 'Haikal Kamil', 'birth_year' => 2012, 'dob' => '2012-09-09', 'pos' => 'Gelandang Bertahan', 'nis' => 'SSB-MJ-1203'],
            ['name' => 'Ilham Nurhakim', 'birth_year' => 2012, 'dob' => '2012-11-27', 'pos' => 'Kiper', 'nis' => 'SSB-MJ-1204'],

            // KU-16 (2010 - 2011)
            ['name' => 'Andra Alfarizi Subang', 'birth_year' => 2011, 'dob' => '2011-03-30', 'pos' => 'Penyerang Sayap', 'nis' => 'SSB-MJ-1101'],
            ['name' => 'Fikri Haikal', 'birth_year' => 2011, 'dob' => '2011-07-04', 'pos' => 'Bek Tengah', 'nis' => 'SSB-MJ-1102'],
            ['name' => 'Satria Utama Subang', 'birth_year' => 2010, 'dob' => '2010-02-14', 'pos' => 'Gelandang Serang', 'nis' => 'SSB-MJ-1001'],
            ['name' => 'Bagus Kahfi Subang', 'birth_year' => 2010, 'dob' => '2010-06-18', 'pos' => 'Striker', 'nis' => 'SSB-MJ-1002'],

            // KU-17 (2009)
            ['name' => 'Riyan Ardiansyah', 'birth_year' => 2009, 'dob' => '2009-04-11', 'pos' => 'Kiper', 'nis' => 'SSB-MJ-0901'],
            ['name' => 'Bayu Pradana Subang', 'birth_year' => 2009, 'dob' => '2009-11-20', 'pos' => 'Gelandang Bertahan', 'nis' => 'SSB-MJ-0902'],
        ];

        // Bersihkan riwayat pembayaran SPP bulanan lama & sinkronkan ulang data dummy pemain
        SppPayment::query()->delete();
        Player::where('nis', 'like', 'SSB-MJ-%')
            ->whereNotIn('nis', collect($samplePlayers)->pluck('nis'))
            ->delete();

        $sessionDates = ['2026-09-01', '2026-09-03', '2026-09-08', '2026-09-10', '2026-09-15'];

        foreach ($samplePlayers as $index => $pData) {
            $player = Player::updateOrCreate(
                ['nis' => $pData['nis']],
                [
                    'full_name' => $pData['name'],
                    'nickname' => explode(' ', $pData['name'])[0],
                    'birth_place' => 'Subang',
                    'birth_date' => $pData['dob'],
                    'birth_year' => $pData['birth_year'],
                    'position' => $pData['pos'],
                    'height_cm' => rand(115, 175),
                    'weight_kg' => rand(22, 68),
                    'school_name' => $pData['birth_year'] >= 2014 ? 'SDN Dangdeur Subang' : ($pData['birth_year'] >= 2011 ? 'SMPN 1 Subang' : 'SMAN 1 Subang'),
                    'parent_name' => 'Bapak ' . explode(' ', $pData['name'])[0],
                    'parent_phone' => '0851-3346-' . rand(1000, 9999),
                    'status' => 'aktif',
                    'spp_status' => 'Belum Bayar',
                    'joined_year' => max(2023, min(2026, $pData['birth_year'] + 4)),
                ]
            );

            // Create multi-period sample evaluations so line progression chart renders immediately
            if ($player->evaluations()->count() === 0) {
                $basePass = rand(66, 78);
                $baseDrib = rand(65, 80);
                $baseShoot = rand(62, 76);
                $basePhys = rand(68, 82);
                $baseDisc = rand(76, 88);
                $baseTact = rand(62, 76);

                Evaluation::create([
                    'player_id' => $player->id,
                    'evaluation_date' => Carbon::now()->subMonths(3)->toDateString(),
                    'passing_score' => $basePass,
                    'dribbling_score' => $baseDrib,
                    'shooting_score' => $baseShoot,
                    'physical_score' => $basePhys,
                    'discipline_score' => $baseDisc,
                    'tactical_score' => $baseTact,
                    'coach_notes' => 'Evaluasi awal semester. Teknik dasar sudah baik.',
                ]);

                Evaluation::create([
                    'player_id' => $player->id,
                    'evaluation_date' => Carbon::now()->subMonths(1)->toDateString(),
                    'passing_score' => min(98, $basePass + rand(4, 12)),
                    'dribbling_score' => min(98, $baseDrib + rand(4, 12)),
                    'shooting_score' => min(98, $baseShoot + rand(4, 12)),
                    'physical_score' => min(98, $basePhys + rand(4, 10)),
                    'discipline_score' => min(99, $baseDisc + rand(2, 8)),
                    'tactical_score' => min(96, $baseTact + rand(5, 12)),
                    'coach_notes' => 'Pemain mengalami peningkatan signifikan pada akurasi umpan dan stamina.',
                ]);
            }

            // Create sample attendances + per-session payment history (Rp 15.000 / pertemuan)
            $paidQuota = match ($index % 5) {
                0 => 4,
                1 => 3,
                2 => 2,
                3 => 1,
                default => 0,
            };
            $paidCount = 0;

            foreach ($sessionDates as $attDate) {
                $sched = $createdSchedules[$attDate] ?? null;
                $attStatus = $paidCount < $paidQuota ? 'hadir' : (rand(1, 10) > 4 ? 'hadir' : (rand(1, 2) === 1 ? 'izin' : 'sakit'));

                Attendance::updateOrCreate(
                    ['player_id' => $player->id, 'date' => $attDate],
                    [
                        'status' => $attStatus,
                        'training_schedule_id' => $sched ? $sched->id : null,
                    ]
                );

                if ($attStatus === 'hadir' && $paidCount < $paidQuota) {
                    $sessionCarbon = Carbon::parse($attDate);
                    SppPayment::create([
                        'player_id' => $player->id,
                        'training_schedule_id' => $sched ? $sched->id : null,
                        'session_date' => $attDate,
                        'periode_bulan' => (int) $sessionCarbon->month,
                        'periode_tahun' => (int) $sessionCarbon->year,
                        'jumlah' => SppPayment::DEFAULT_SESSION_FEE,
                        'tanggal_bayar' => $attDate,
                        'metode' => $paidCount % 2 === 0 ? 'tunai' : 'qris',
                        'keterangan' => $sched
                            ? 'Iuran pertemuan: ' . $sched->title
                            : 'Iuran pertemuan latihan',
                    ]);
                    $paidCount++;
                }
            }

            $player->syncCurrentSppStatus();
        }

        // 6. Mini Soccer Rates (Mekar Jaya Mini Soccer Subang - Price List Resmi)
        $rates = [
            [
                'day_type' => 'Senin - Kamis',
                'time_slot' => '06.00 - 16.00 WIB',
                'price_per_hour' => 350000,
                'facilities' => 'Rumput Sintetis Standar, Parkir Luas, Ruang Ganti & Toilet Bersih',
            ],
            [
                'day_type' => 'Senin - Kamis',
                'time_slot' => '16.00 - 00.00 WIB',
                'price_per_hour' => 450000,
                'facilities' => 'Lampu LED Stadion, Rumput Sintetis Standar, Ruang Ganti & Area Santai',
            ],
            [
                'day_type' => 'Jumat',
                'time_slot' => '06.00 - 16.00 WIB',
                'price_per_hour' => 350000,
                'facilities' => 'Rumput Sintetis Standar, Parkir Luas, Ruang Ganti & Toilet Bersih',
            ],
            [
                'day_type' => 'Jumat',
                'time_slot' => '16.00 - 00.00 WIB',
                'price_per_hour' => 500000,
                'facilities' => 'Lampu LED Stadion, Rumput Sintetis Standar, Ruang Ganti & Area Santai',
            ],
            [
                'day_type' => 'Sabtu - Minggu',
                'time_slot' => '06.00 - 16.00 WIB',
                'price_per_hour' => 400000,
                'facilities' => 'Rumput Sintetis Standar, Parkir Luas, Ruang Ganti & Area Santai',
            ],
            [
                'day_type' => 'Sabtu - Minggu',
                'time_slot' => '16.00 - 00.00 WIB',
                'price_per_hour' => 500000,
                'facilities' => 'Lampu LED Stadion, Rumput Sintetis Standar, Ruang Ganti & Area Santai',
            ],
        ];

        MiniSoccerRate::query()->delete();
        foreach ($rates as $r) {
            MiniSoccerRate::create($r);
        }

        // 7. Sample Registrations (Pending, Revisi, Ditolak)
        $pendingRegs = [
            [
                'registration_code' => 'REG-MJ-20260901',
                'full_name' => 'Faris Ardiansyah Subang',
                'birth_place' => 'Subang',
                'birth_date' => '2015-05-10',
                'birth_year' => 2015,
                'position_preference' => 'Striker',
                'height_cm' => 142,
                'weight_kg' => 36,
                'parent_name' => 'Budi Santoso',
                'parent_phone' => '0812-9988-7766',
                'school_name' => 'SDN Dangdeur Subang',
                'address' => 'Jl. Veteran Dangdeur No. 45, Subang',
                'health_notes' => 'Tidak ada riwayat penyakit berat.',
                'status' => 'pending',
            ],
            [
                'registration_code' => 'REG-MJ-20260902',
                'full_name' => 'Alvaro Maldonado',
                'birth_place' => 'Subang',
                'birth_date' => '2013-09-18',
                'birth_year' => 2013,
                'position_preference' => 'Gelandang',
                'height_cm' => 148,
                'weight_kg' => 40,
                'parent_name' => 'Deden Kurnia',
                'parent_phone' => '0852-4455-6677',
                'school_name' => 'SMPN 1 Subang',
                'address' => 'Jl. Otto Iskandardinata, Cigadung, Subang',
                'health_notes' => 'Kondisi fisik fit dan aktif olahraga.',
                'status' => 'pending',
            ],
            [
                'registration_code' => 'REG-MJ-20260903',
                'full_name' => 'Dafa Pratama Putra',
                'birth_place' => 'Subang',
                'birth_date' => '2017-02-14',
                'birth_year' => 2017,
                'position_preference' => 'Penyerang Sayap',
                'height_cm' => 128,
                'weight_kg' => 27,
                'parent_name' => 'Hendra Gunawan',
                'parent_phone' => '0813-2211-8899',
                'school_name' => 'SDN Sukamelang Subang',
                'address' => 'Perum Sukamelang Blok C3, Subang',
                'health_notes' => 'Sehat, tidak ada alergi.',
                'status' => 'pending',
            ],
            [
                'registration_code' => 'REG-MJ-20260904',
                'full_name' => 'Rizky Maulana Yusuf',
                'birth_place' => 'Bandung',
                'birth_date' => '2011-08-22',
                'birth_year' => 2011,
                'position_preference' => 'Bek Tengah',
                'height_cm' => 162,
                'weight_kg' => 52,
                'parent_name' => 'Asep Saepudin',
                'parent_phone' => '0857-7766-5544',
                'school_name' => 'SMPN 2 Subang',
                'address' => 'Jl. Arief Rahman Hakim No. 29, Cigadung, Subang',
                'health_notes' => 'Pernah ikut turnamen antar SMP.',
                'status' => 'pending',
            ],
            [
                'registration_code' => 'REG-MJ-20260905',
                'full_name' => 'Nizar Alfarizqi',
                'birth_place' => 'Subang',
                'birth_date' => '2019-11-03',
                'birth_year' => 2019,
                'position_preference' => 'Kiper',
                'height_cm' => 118,
                'weight_kg' => 23,
                'parent_name' => 'Rudi Hartono',
                'parent_phone' => '0821-3344-5566',
                'school_name' => 'TK/SDIT Al-Ukhuwah Subang',
                'address' => 'Jl. Darmodiharjo No. 12, Karanganyar, Subang',
                'health_notes' => 'Sehat.',
                'status' => 'revision',
                'revision_notes' => 'Foto Kartu Keluarga (KK) buram di bagian tanggal lahir. Mohon unggah ulang foto KK yang lebih jelas.',
            ],
            [
                'registration_code' => 'REG-MJ-20260906',
                'full_name' => 'Galih Permana',
                'birth_place' => 'Subang',
                'birth_date' => '2010-04-09',
                'birth_year' => 2010,
                'position_preference' => 'Gelandang Bertahan',
                'height_cm' => 165,
                'weight_kg' => 55,
                'parent_name' => 'Taufik Hidayat',
                'parent_phone' => '0858-9900-1122',
                'school_name' => 'SMAN 2 Subang',
                'address' => 'Pagaden, Kabupaten Subang',
                'health_notes' => 'Sehat.',
                'status' => 'rejected',
                'rejection_notes' => 'Data kelahiran calon siswa tidak sesuai dengan dokumen resmi Kartu Keluarga.',
            ],
        ];

        foreach ($pendingRegs as $reg) {
            Registration::updateOrCreate(['registration_code' => $reg['registration_code']], $reg);
        }

        // 8. Sample Inventories
        $sampleInventories = [
            ['item_name' => 'Bola Sepak Speeds Size 4 (KU-10 & U-12)', 'category' => 'Bola', 'quantity' => 15, 'condition' => 'Baik', 'location' => 'Gudang Utama', 'notes' => 'Pengadaan 2026'],
            ['item_name' => 'Bola Sepak Molten Size 5 (KU-14, U-16, U-18)', 'category' => 'Bola', 'quantity' => 12, 'condition' => 'Baik', 'location' => 'Gudang Utama', 'notes' => 'Pengadaan 2026'],
            ['item_name' => 'Rompi Latihan High-Vis (Oranye & Hijau)', 'category' => 'Rompi', 'quantity' => 40, 'condition' => 'Baik', 'location' => 'Loker Sekretariat', 'notes' => '20 Oranye, 20 Hijau'],
            ['item_name' => 'Cone Disc Latihan & Marker Field', 'category' => 'Cone', 'quantity' => 60, 'condition' => 'Baik', 'location' => 'Gudang Utama', 'notes' => 'Digunakan harian'],
            ['item_name' => 'Agility Ladder 6 Meter', 'category' => 'Cone', 'quantity' => 4, 'condition' => 'Baik', 'location' => 'Gudang Utama', 'notes' => 'Latihan kelincahan'],
            ['item_name' => 'Kotak P3K Lengkap & Semprotan Chloretil', 'category' => 'Medis', 'quantity' => 2, 'condition' => 'Baik', 'location' => 'Sekretariat', 'notes' => 'Perlengkapan medis emergency'],
        ];

        foreach ($sampleInventories as $inv) {
            \App\Models\Inventory::updateOrCreate(['item_name' => $inv['item_name']], $inv);
        }

        // 9. Sample Match Center Records (lengkap dengan formasi, 11 pemain inti, dan pemain cadangan)
        $seededPlayers = Player::where('status', 'aktif')->orderBy('id')->get();
        $buildSeedLineup = function (string $formation) use ($seededPlayers): ?array {
            if ($seededPlayers->count() < 11) {
                return null;
            }
            $templates = [
                '4-3-3' => ['Kiper', 'Bek', 'Bek', 'Bek', 'Bek', 'Gelandang', 'Gelandang', 'Gelandang', 'Penyerang', 'Penyerang', 'Penyerang'],
                '4-4-2' => ['Kiper', 'Bek', 'Bek', 'Bek', 'Bek', 'Gelandang', 'Gelandang', 'Gelandang', 'Gelandang', 'Penyerang', 'Penyerang'],
            ];
            $roles = $templates[$formation] ?? $templates['4-3-3'];
            $kiper = $seededPlayers->first(fn ($p) => str_contains(strtolower($p->position), 'kiper')) ?? $seededPlayers->first();
            $remaining = $seededPlayers->where('id', '!=', $kiper->id)->values();
            $outfield = $remaining->take(10);
            $starters = collect([$kiper])->merge($outfield)->values();

            $starterPayload = $starters->map(fn ($p, int $idx) => [
                'slot' => $idx + 1,
                'role' => 'starter',
                'player_id' => $p->id,
                'nis' => $p->nis,
                'player_name' => $p->full_name,
                'position' => $roles[$idx] ?? 'Gelandang',
            ]);

            $benchPlayers = $remaining->slice(10)->take(5)->values();
            $subPayload = $benchPlayers->map(function ($p, int $idx) {
                $orig = strtolower((string) $p->position);
                $mappedPos = match (true) {
                    str_contains($orig, 'kiper') => 'Kiper',
                    str_contains($orig, 'bek') => 'Bek',
                    str_contains($orig, 'striker'), str_contains($orig, 'penyerang') => 'Penyerang',
                    default => 'Gelandang',
                };

                return [
                    'slot' => 12 + $idx,
                    'role' => 'substitute',
                    'player_id' => $p->id,
                    'nis' => $p->nis,
                    'player_name' => $p->full_name,
                    'position' => $mappedPos,
                ];
            });

            return $starterPayload->merge($subPayload)->values()->all();
        };

        $sampleMatches = [
            [
                'match_title' => 'Internal Game Seleksi Tim Inti U-12 vs U-14',
                'match_date' => '2026-09-05',
                'target_ku' => 'U-12',
                'match_type' => 'Internal Game',
                'opponent_name' => 'Tim B U-14',
                'score_result' => '3 - 2',
                'formation' => '4-3-3',
                'lineup_json' => $buildSeedLineup('4-3-3'),
                'man_of_the_match' => 'Fathan Mubina Subang',
                'match_notes' => 'Pertandingan berjalan sengit. Pergerakan sayap sangat efektif.',
            ],
            [
                'match_title' => 'Uji Tanding Persahabatan SSB Mekar Jaya vs SSB Persikas Subang',
                'match_date' => '2026-09-12',
                'target_ku' => 'U-14',
                'match_type' => 'Uji Tanding',
                'opponent_name' => 'SSB Persikas Subang',
                'score_result' => '2 - 1',
                'formation' => '4-4-2',
                'lineup_json' => $buildSeedLineup('4-4-2'),
                'man_of_the_match' => 'Arya Wiguna Cigadung',
                'match_notes' => 'Kemenangan penting untuk mental tanding tim jelang turnamen daerah.',
            ],
        ];

        foreach ($sampleMatches as $m) {
            $createdMatch = \App\Models\MatchModel::updateOrCreate(['match_title' => $m['match_title']], $m);

            if (Evaluation::where('match_id', $createdMatch->id)->doesntExist()) {
                foreach ($createdMatch->squad_players as $slot) {
                    $pid = (int) ($slot['player_id'] ?? 0);
                    if ($pid <= 0) {
                        continue;
                    }

                    $pRole = $slot['role'] ?? 'starter';
                    $baseBonus = $pRole === 'starter' ? rand(75, 88) : rand(70, 82);

                    Evaluation::create([
                        'player_id' => $pid,
                        'match_id' => $createdMatch->id,
                        'evaluation_date' => $createdMatch->match_date,
                        'passing_score' => min(98, max(50, $baseBonus + rand(-5, 6))),
                        'dribbling_score' => min(98, max(50, $baseBonus + rand(-6, 6))),
                        'shooting_score' => min(98, max(50, $baseBonus + rand(-5, 5))),
                        'physical_score' => min(98, max(50, $baseBonus + rand(-4, 7))),
                        'discipline_score' => min(99, max(60, $baseBonus + rand(0, 10))),
                        'tactical_score' => min(96, max(50, $baseBonus + rand(-5, 5))),
                        'coach_notes' => "Performa {$pRole} pada laga {$createdMatch->match_title}.",
                    ]);
                }
            }
        }
    }
}
