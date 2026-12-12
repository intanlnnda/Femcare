<?php

namespace Database\Seeders;

use App\Models\AssessmentQuestion;
use App\Models\ConsultationBooking;
use App\Models\Expert;
use App\Models\KbHistory;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoAccountsSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password');

        // Update any old names
        User::where('name', 'like', '%Lynkhan%')
            ->orWhere('name', 'like', '%lyngling%')
            ->update(['name' => 'Michel']);

        // 1. Admin Accounts
        foreach (['admin@com', 'admin@femcare.id', 'admin@femcare.com'] as $email) {
            User::updateOrCreate(
                ['email' => $email],
                [
                    'name' => 'Admin FemCare',
                    'role' => 'admin',
                    'password' => $password,
                    'phone' => '081299887766',
                    'age' => 32,
                ]
            );
        }

        // 2. Pasien / User Accounts (Name: Michel & Rani Dewi)
        $michelUser = null;
        foreach (['user@com', 'user@femcare.id', 'user@femcare.com', 'michel@femcare.id', 'michel@com'] as $email) {
            $createdUser = User::updateOrCreate(
                ['email' => $email],
                [
                    'name' => 'Michel',
                    'role' => 'user',
                    'password' => $password,
                    'phone' => '085712345678',
                    'age' => 25,
                ]
            );
            $michelUser ??= $createdUser;
        }

        $raniUser = User::updateOrCreate(
            ['email' => 'rani@com'],
            [
                'name' => 'Rani Dewi',
                'role' => 'user',
                'password' => $password,
                'phone' => '081288990036',
                'age' => 29,
                'current_kb' => 'Belum memilih metode KB',
            ]
        );

        KbHistory::firstOrCreate(
            [
                'user_id' => $raniUser->id,
                'method_name' => 'Pil KB Kombinasi',
            ],
            [
                'start_date' => now()->subMonths(6)->toDateString(),
                'end_date' => null,
                'is_current' => true,
                'doctor_bidan_name' => 'Dr. Anisa Putri, Sp.OG',
                'side_effects_experienced' => 'Sedikit mual pada minggu pertama pemakaian.',
                'reason_stopped' => null,
                'notes' => 'Ingin berkonsultasi mengenai opsi KB jangka panjang yang lebih praktis.',
                'review_status' => 'pending',
            ]
        );

        // 3. Dokter (Expert) Accounts & Demo Consultations
        $demoDoctors = [
            'dokter@com' => [
                'primary_code' => 'BK-261012-02',
                'secondary_code' => 'BK-261112-01',
                'history_code' => 'BK-261105-01',
                'photo_url' => '/images/experts/dr-anisa.jpg',
            ],
            'dokter@femcare.id' => [
                'primary_code' => 'BK-261012-03',
                'secondary_code' => 'BK-261112-02',
                'history_code' => 'BK-261105-02',
                'photo_url' => '/images/experts/dr-citra.jpg',
            ],
            'dokter@femcare.com' => [
                'primary_code' => 'BK-261012-04',
                'secondary_code' => 'BK-261112-03',
                'history_code' => 'BK-261105-03',
                'photo_url' => '/images/experts/bidan-ratna.jpg',
            ],
        ];

        foreach ($demoDoctors as $email => $codes) {
            $doc = User::updateOrCreate(
                ['email' => $email],
                [
                    'name' => 'Dr. Anisa Putri, Sp.OG',
                    'role' => 'expert',
                    'password' => $password,
                    'phone' => '081311223344',
                    'age' => 36,
                ]
            );

            $expert = Expert::updateOrCreate(
                ['user_id' => $doc->id],
                [
                    'name' => 'Dr. Anisa Putri, Sp.OG',
                    'title' => 'Spesialis Kebidanan & Kandungan',
                    'role_type' => 'Dokter Sp.OG',
                    'sip_number' => 'SIP.503/442.1/095/Dinkes/2023',
                    'clinic_name' => 'RS Sehat Bersama',
                    'location' => 'Jakarta Selatan / Online Telekonsultasi',
                    'experience_years' => 10,
                    'consultation_fee' => 125000,
                    'rating' => 4.80,
                    'reviews_count' => 120,
                    'bio' => 'Konsultasi dengan spesialis kandungan untuk membahas kebutuhan kesehatan reproduksi dan pilihan KB. Siapkan pertanyaan, riwayat kesehatan, serta obat yang sedang digunakan.',
                    'photo_url' => $codes['photo_url'],
                    'schedule_days' => 'Senin - Jumat',
                    'available_hours' => '09:00 - 15:00 WIB',
                    'is_active' => true,
                ]
            );

            ConsultationBooking::updateOrCreate(
                ['booking_code' => $codes['primary_code']],
                [
                    'user_id' => $raniUser->id,
                    'expert_id' => $expert->id,
                    'patient_name' => 'Rani Dewi',
                    'patient_phone' => '081288990036',
                    'patient_email' => 'rani@com',
                    'patient_age' => 29,
                    'booking_date' => today()->toDateString(),
                    'booking_time' => '10.00 - 10.30 WIB',
                    'consultation_type' => 'online',
                    'status' => 'confirmed',
                    'patient_notes' => 'Ingin ganti dari Pil KB ke KB jangka panjang yang lebih praktis dan aman',
                    'test_result_summary' => 'Pasien berusia 29 tahun saat ini memakai Pil KB selama 6 bulan, namun sering lupa minum tepat waktu dan sempat mengalami mual ringan di awal. Ingin berkonsultasi mengenai pilihan IUD atau Implan.',
                    'doctor_diagnosis' => 'Sudah dijelaskan perbedaan KB Implan (3 tahun, dipasang di lengan) dan IUD Tembaga/Hormonal (5–10 tahun, tanpa hormon atau hormon rendah). Kondisi pasien saat ini stabil dan layak mempertimbangkan keduanya.',
                    'doctor_prescription' => 'Lakukan pemeriksaan tekanan darah & konsultasi lanjutan untuk pemasangan IUD/Implan setelah masa haid berikutnya.',
                ]
            );

            ConsultationBooking::firstOrCreate(
                ['booking_code' => $codes['secondary_code']],
                [
                    'user_id' => $michelUser->id,
                    'expert_id' => $expert->id,
                    'patient_name' => 'Michel',
                    'patient_phone' => '085712345678',
                    'patient_email' => 'user@com',
                    'patient_age' => 25,
                    'booking_date' => today()->addDay()->toDateString(),
                    'booking_time' => '13.00 - 13.30 WIB',
                    'consultation_type' => 'online',
                    'status' => 'pending',
                    'patient_notes' => 'Konsultasi pemilihan metode KB jangka panjang yang nyaman',
                    'test_result_summary' => 'Hasil Smart KB merekomendasikan Implan dan IUD sebagai pertimbangan awal untuk dibahas bersama dokter.',
                ]
            );

            ConsultationBooking::firstOrCreate(
                ['booking_code' => $codes['history_code']],
                [
                    'user_id' => $michelUser->id,
                    'expert_id' => $expert->id,
                    'patient_name' => 'Michel',
                    'patient_phone' => '085712345678',
                    'patient_email' => 'user@com',
                    'patient_age' => 25,
                    'booking_date' => today()->subDays(5)->toDateString(),
                    'booking_time' => '09.00 - 09.30 WIB',
                    'consultation_type' => 'online',
                    'status' => 'completed',
                    'patient_notes' => 'Evaluasi awal kecocokan KB hormonal dan pertanyaan efek samping ringan.',
                    'test_result_summary' => 'Skor kesiapan KB baik dan tidak ada kontraindikasi yang dilaporkan pada asesmen.',
                    'doctor_diagnosis' => 'Konsultasi awal telah selesai. Penjelasan manfaat dan efek samping KB hormonal sudah disampaikan dengan baik.',
                    'doctor_prescription' => 'Lanjutkan pemantauan siklus 1 bulan dan jadwalkan konsultasi lanjutan bila ada keluhan.',
                ]
            );
        }

        // Ensure all existing doctors & midwives have local portrait photos stored in public/images/experts
        Expert::all()->each(function (Expert $expert): void {
            $raw = (string) $expert->getRawOriginal('photo_url');
            if ($raw === '' || str_contains($raw, 'images.unsplash.com') || ! file_exists(public_path(ltrim($raw, '/')))) {
                $resolvedPath = parse_url($expert->photo_url, PHP_URL_PATH);
                if (is_string($resolvedPath) && $resolvedPath !== '') {
                    $expert->update(['photo_url' => $resolvedPath]);
                }
            }
        });

        if (AssessmentQuestion::count() === 0) {
            $this->call(SmartKbRulesSeeder::class);
        }
    }
}
