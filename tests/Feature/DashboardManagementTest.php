<?php

namespace Tests\Feature;

use App\Models\ConsultationBooking;
use App\Models\Expert;
use App\Models\KbHistory;
use App\Models\KbMethod;
use App\Models\KbSchedule;
use App\Models\QuizQuestion;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class DashboardManagementTest extends TestCase
{
    use DatabaseTransactions;

    public function test_member_can_manage_profile_and_open_real_feature_pages(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)
            ->get(route('profile.edit'))
            ->assertOk()
            ->assertSee('Data diri dan preferensi kesehatan');

        $this->patch(route('profile.update'), [
            'name' => 'Pasien FemCare',
            'email' => $user->email,
            'phone' => '08'.fake()->unique()->numerify('##########'),
            'age' => 28,
            'current_kb' => 'Pil KB',
            'is_breastfeeding' => '1',
            'education_notifications_enabled' => '1',
        ])->assertRedirect(route('profile.edit'));

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Pasien FemCare',
            'current_kb' => 'Pil KB',
            'is_breastfeeding' => true,
            'education_notifications_enabled' => true,
        ]);

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertDontSee('window.app', false)
            ->assertSee('Beranda FemCare')
            ->assertSee('Fitur Utama')
            ->assertSee('Jadwal Terdekat')
            ->assertDontSee('Skor kuis terbaik')
            ->assertDontSee('Rekomendasi Smart KB');

        $this->get(route('methods.index'))->assertOk();
        $this->get(route('consultation.index'))->assertOk();
    }

    public function test_admin_menu_matches_figma_and_admin_sections_are_restricted(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk()
            ->assertSee('Pengguna aktif')
            ->assertSee('Booking bulan ini')
            ->assertSee('Artikel aktif')
            ->assertSee('Bidan terverifikasi')
            ->assertSee('Tren konsultasi')
            ->assertSee('Minggu ini:')
            ->assertSee('Hari ini')
            ->assertSee('Menunggu peninjauan')
            ->assertSee('Aktivitas terbaru');

        preg_match('/<nav\b[^>]*>(.*?)<\/nav>/s', $response->getContent(), $navigation);
        preg_match_all('/<a\b[^>]*>(.*?)<\/a>/s', $navigation[1] ?? '', $menuLinks);
        $menuItems = array_map(
            fn (string $menuLink): string => trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($menuLink), ENT_QUOTES | ENT_HTML5)) ?? ''),
            $menuLinks[1],
        );

        $this->assertSame([
            'Beranda',
            'Manajemen Pengguna',
            'Konten Edukasi',
            'Smart KB',
            'Perbandingan Metode KB',
            'Kuis Edukasi',
            'Jadwal Konsultasi',
            'Data Bidan',
            'Notifikasi',
            'Laporan',
            'Statistik',
            'Pengaturan Sistem',
        ], $menuItems);

        foreach ([
            'admin.users',
            'admin.methods',
            'admin.smart-kb',
            'admin.comparison',
            'admin.quizzes',
            'admin.bookings',
            'admin.experts',
            'admin.schedules',
            'admin.reports',
            'admin.statistics',
            'admin.settings',
        ] as $routeName) {
            $this->get(route($routeName))->assertOk();
        }

        auth()->logout();

        $this->get(route('admin.smart-kb'))->assertRedirect(route('login'));

        $this->actingAs(User::factory()->create(['role' => 'user']))
            ->get(route('admin.settings'))
            ->assertForbidden();
    }

    public function test_expert_can_update_practice_profile_and_filter_their_bookings(): void
    {
        $expertUser = User::factory()->create(['role' => 'expert']);
        $expert = Expert::create([
            'user_id' => $expertUser->id,
            'name' => $expertUser->name,
            'title' => 'Bidan',
            'role_type' => 'Bidan Delima',
            'clinic_name' => 'Klinik Lama',
            'location' => 'Bandung',
        ]);
        $booking = ConsultationBooking::create([
            'expert_id' => $expert->id,
            'booking_code' => 'FMC-'.strtoupper(fake()->unique()->bothify('??????')),
            'patient_name' => 'Pasien Terjadwal',
            'patient_phone' => '08123456789',
            'booking_date' => now()->addDay()->toDateString(),
            'booking_time' => '09:00 - 09:45 WIB',
            'consultation_type' => 'online',
            'status' => 'pending',
        ]);

        $this->actingAs($expertUser)
            ->patch(route('expert.profile.update'), [
                'name' => 'Bidan FemCare',
                'title' => 'Bidan Praktik Mandiri',
                'role_type' => 'Bidan Delima',
                'clinic_name' => 'Klinik Sehat',
                'location' => 'Jakarta',
                'experience_years' => 8,
                'consultation_fee' => 95000,
                'schedule_days' => 'Senin - Jumat',
                'available_hours' => '08:00 - 16:00 WIB',
            ])
            ->assertRedirect(route('expert.dashboard').'#practice-profile');

        $this->assertDatabaseHas('experts', [
            'id' => $expert->id,
            'clinic_name' => 'Klinik Sehat',
        ]);
        $this->assertDatabaseHas('users', [
            'id' => $expertUser->id,
            'name' => 'Bidan FemCare',
        ]);

        $this->get(route('expert.dashboard', ['period' => 'upcoming', 'status' => 'pending']))
            ->assertOk()
            ->assertSee($booking->booking_code)
            ->assertSee('Simpan Profil Praktik');
    }

    public function test_expert_dashboard_summarizes_their_patients_and_todays_bookings(): void
    {
        $expertUser = User::factory()->create(['role' => 'expert']);
        $expert = Expert::create([
            'user_id' => $expertUser->id,
            'name' => $expertUser->name,
            'title' => 'Bidan',
            'role_type' => 'Bidan Delima',
            'clinic_name' => 'Klinik FemCare',
            'location' => 'Bandung',
        ]);
        $patient = User::factory()->create([
            'role' => 'user',
            'phone' => '08123456789',
        ]);
        ConsultationBooking::create([
            'user_id' => $patient->id,
            'expert_id' => $expert->id,
            'booking_code' => 'FMC-'.strtoupper(fake()->unique()->bothify('??????')),
            'patient_name' => 'Pasien Hari Ini',
            'patient_phone' => $patient->phone,
            'booking_date' => today()->toDateString(),
            'booking_time' => '09:00 - 09:45 WIB',
            'consultation_type' => 'online',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($expertUser)->get(route('expert.dashboard'));

        $response->assertOk()
            ->assertSee('Beranda Bidan')
            ->assertSee('Jadwal hari ini')
            ->assertSee('Booking ditugaskan')
            ->assertSee('Pasien Hari Ini');

        preg_match('/<nav\b[^>]*>(.*?)<\/nav>/s', $response->getContent(), $navigation);
        preg_match_all('/<a\b[^>]*>(.*?)<\/a>/s', $navigation[1] ?? '', $menuLinks);
        $menuItems = array_map(
            fn (string $menuLink): string => trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($menuLink), ENT_QUOTES | ENT_HTML5)) ?? ''),
            $menuLinks[1],
        );

        $this->assertSame([
            'Beranda',
            'Jadwal Praktik',
            'Booking Konsultasi',
            'Konsultasi & Detail Pasien',
            'Pasien Saya',
            'Validasi Informasi Medis',
        ], $menuItems);
    }

    public function test_expert_can_view_calendar_and_update_practice_hours(): void
    {
        $expertUser = User::factory()->create(['role' => 'expert']);
        $expert = Expert::create([
            'user_id' => $expertUser->id,
            'name' => $expertUser->name,
            'title' => 'Bidan',
            'role_type' => 'Bidan Delima',
            'clinic_name' => 'Klinik FemCare',
            'location' => 'Bandung',
            'schedule_days' => 'Senin - Jumat',
            'available_hours' => '08:00 - 16:00 WIB',
        ]);
        $booking = ConsultationBooking::create([
            'expert_id' => $expert->id,
            'booking_code' => 'FMC-'.strtoupper(fake()->unique()->bothify('??????')),
            'patient_name' => 'Pasien Kalender',
            'patient_phone' => '08123456789',
            'booking_date' => today()->toDateString(),
            'booking_time' => '10:00 - 10:45 WIB',
            'consultation_type' => 'online',
            'status' => 'confirmed',
        ]);

        $this->actingAs($expertUser)
            ->get(route('expert.schedule', [
                'month' => today()->format('Y-m'),
                'date' => today()->toDateString(),
            ]))
            ->assertOk()
            ->assertSee('Jadwal Praktik')
            ->assertSee($booking->patient_name)
            ->assertSee('Pengaturan ketersediaan')
            ->assertSee('10:00 WIB');

        $this->patch(route('expert.availability.update'), [
            'schedule_days' => 'Senin - Sabtu',
            'schedule_start_time' => '09:00',
            'schedule_end_time' => '17:00',
            'slot_duration_minutes' => 30,
            'add_unavailable_date' => today()->addDays(3)->toDateString(),
            'month' => today()->format('Y-m'),
            'date' => today()->toDateString(),
        ])->assertRedirect(route('expert.schedule', [
            'month' => today()->format('Y-m'),
            'date' => today()->toDateString(),
        ]).'#availability');

        $this->assertDatabaseHas('experts', [
            'id' => $expert->id,
            'schedule_days' => 'Senin - Sabtu',
            'available_hours' => '09:00 - 17:00 WIB',
            'schedule_start_time' => '09:00:00',
            'schedule_end_time' => '17:00:00',
            'slot_duration_minutes' => 30,
        ]);
        $this->assertSame([today()->addDays(3)->toDateString()], $expert->fresh()->unavailable_dates);
        $this->assertDatabaseHas('consultation_bookings', [
            'id' => $booking->id,
            'status' => 'confirmed',
        ]);
    }

    public function test_expert_can_filter_only_their_assigned_bookings(): void
    {
        $expertUser = User::factory()->create(['role' => 'expert']);
        $otherExpertUser = User::factory()->create(['role' => 'expert']);
        $expert = Expert::create([
            'user_id' => $expertUser->id,
            'name' => $expertUser->name,
            'title' => 'Bidan',
            'role_type' => 'Bidan Delima',
            'clinic_name' => 'Klinik FemCare',
            'location' => 'Bandung',
        ]);
        $otherExpert = Expert::create([
            'user_id' => $otherExpertUser->id,
            'name' => $otherExpertUser->name,
            'title' => 'Dokter',
            'role_type' => 'Dokter Sp.OG',
            'clinic_name' => 'Klinik Lain',
            'location' => 'Jakarta',
        ]);
        $ownBooking = ConsultationBooking::create([
            'expert_id' => $expert->id,
            'booking_code' => 'FMC-'.strtoupper(fake()->unique()->bothify('??????')),
            'patient_name' => 'Pasien Bidan Saya',
            'patient_phone' => '08123456789',
            'booking_date' => today()->addDay()->toDateString(),
            'booking_time' => '10:00 - 10:45 WIB',
            'consultation_type' => 'online',
            'status' => 'pending',
        ]);
        $otherBooking = ConsultationBooking::create([
            'expert_id' => $otherExpert->id,
            'booking_code' => 'FMC-'.strtoupper(fake()->unique()->bothify('??????')),
            'patient_name' => 'Pasien Dokter Lain',
            'patient_phone' => '08123456780',
            'booking_date' => today()->addDay()->toDateString(),
            'booking_time' => '11:00 - 11:45 WIB',
            'consultation_type' => 'online',
            'status' => 'pending',
        ]);

        $this->actingAs($expertUser)
            ->get(route('expert.bookings', ['status' => 'pending', 'search' => 'Pasien']))
            ->assertOk()
            ->assertSee($ownBooking->booking_code)
            ->assertDontSee($otherBooking->booking_code);
    }

    public function test_expert_can_view_patient_list_and_update_owned_consultation_notes(): void
    {
        $expertUser = User::factory()->create(['role' => 'expert']);
        $otherExpertUser = User::factory()->create(['role' => 'expert']);
        $expert = Expert::create([
            'user_id' => $expertUser->id,
            'name' => $expertUser->name,
            'title' => 'Bidan',
            'role_type' => 'Bidan Delima',
            'clinic_name' => 'Klinik FemCare',
            'location' => 'Bandung',
        ]);
        $otherExpert = Expert::create([
            'user_id' => $otherExpertUser->id,
            'name' => $otherExpertUser->name,
            'title' => 'Dokter',
            'role_type' => 'Dokter Sp.OG',
            'clinic_name' => 'Klinik Lain',
            'location' => 'Jakarta',
        ]);
        $booking = ConsultationBooking::create([
            'expert_id' => $expert->id,
            'booking_code' => 'FMC-'.strtoupper(fake()->unique()->bothify('??????')),
            'patient_name' => 'Pasien Detail Bidan',
            'patient_phone' => '08123456789',
            'booking_date' => today()->toDateString(),
            'booking_time' => '10:00 - 10:45 WIB',
            'consultation_type' => 'online',
            'status' => 'confirmed',
        ]);
        $otherBooking = ConsultationBooking::create([
            'expert_id' => $otherExpert->id,
            'booking_code' => 'FMC-'.strtoupper(fake()->unique()->bothify('??????')),
            'patient_name' => 'Pasien Rahasia Dokter',
            'patient_phone' => '08123456780',
            'booking_date' => today()->toDateString(),
            'booking_time' => '11:00 - 11:45 WIB',
            'consultation_type' => 'online',
            'status' => 'confirmed',
        ]);

        $this->actingAs($expertUser)
            ->get(route('expert.patients', ['selected' => $booking->id]))
            ->assertOk()
            ->assertSee('Pasien Detail Bidan')
            ->assertSee('Riwayat layanan terpilih')
            ->assertDontSee('Pasien Rahasia Dokter');

        $this->get(route('expert.consultations'))
            ->assertRedirect(route('expert.bookings.show', $booking));

        $this->get(route('expert.bookings.show', $booking))
            ->assertOk()
            ->assertSee('Konsultasi & Detail Pasien');

        $this->get(route('expert.bookings.show', $otherBooking))
            ->assertNotFound();

        $this->patch(route('expert.bookings.update', $booking), [
            'status' => 'completed',
            'doctor_diagnosis' => 'Evaluasi konsultasi tersimpan',
            'doctor_prescription' => 'Kontrol kembali sesuai jadwal',
            'return_to' => 'detail',
        ])->assertRedirect(route('expert.bookings.show', $booking));

        $this->assertDatabaseHas('consultation_bookings', [
            'id' => $booking->id,
            'status' => 'completed',
            'doctor_diagnosis' => 'Evaluasi konsultasi tersimpan',
            'doctor_prescription' => 'Kontrol kembali sesuai jadwal',
        ]);

        $cancelledBooking = ConsultationBooking::create([
            'expert_id' => $expert->id,
            'booking_code' => 'FMC-'.strtoupper(fake()->unique()->bothify('??????')),
            'patient_name' => 'Pasien Batal',
            'patient_phone' => '08123456781',
            'booking_date' => today()->toDateString(),
            'booking_time' => '12:00 - 12:45 WIB',
            'consultation_type' => 'online',
            'status' => 'cancelled',
        ]);

        $this->patch(route('expert.bookings.update', $cancelledBooking), [
            'status' => 'cancelled',
            'doctor_diagnosis' => 'Catatan pembatalan',
            'return_to' => 'detail',
        ])->assertRedirect(route('expert.bookings.show', $cancelledBooking));

        $this->assertDatabaseHas('consultation_bookings', [
            'id' => $cancelledBooking->id,
            'doctor_diagnosis' => 'Catatan pembatalan',
        ]);
    }

    public function test_expert_with_no_bookings_can_still_open_consultations_and_save_draft_notes(): void
    {
        $expertUser = User::factory()->create(['role' => 'expert']);
        $expert = Expert::create([
            'user_id' => $expertUser->id,
            'name' => 'Bdn. Ayu Rahma',
            'title' => 'Bidan Konselor KB',
            'role_type' => 'Bidan Delima',
            'clinic_name' => 'Klinik FemCare',
            'location' => 'Bandung',
        ]);

        $this->actingAs($expertUser)
            ->get(route('expert.consultations'))
            ->assertOk()
            ->assertSee('Konsultasi & Detail Pasien')
            ->assertSee('Belum ada sesi konsultasi aktif');

        $pendingBooking = ConsultationBooking::create([
            'expert_id' => $expert->id,
            'booking_code' => 'BK-'.strtoupper(fake()->unique()->numerify('######')),
            'patient_name' => 'Rani Dewi',
            'patient_phone' => '081288990036',
            'patient_age' => 29,
            'booking_date' => today()->toDateString(),
            'booking_time' => '10.00 - 10.30 WIB',
            'consultation_type' => 'online',
            'status' => 'pending',
            'patient_notes' => 'Memahami pilihan dan menyiapkan pertanyaan KB',
        ]);

        $this->get(route('expert.consultations'))
            ->assertRedirect(route('expert.bookings.show', $pendingBooking));

        $this->get(route('expert.bookings.show', $pendingBooking))
            ->assertOk()
            ->assertSee('Data Pasien & Jadwal')
            ->assertSee('Hasil & Catatan Konsultasi')
            ->assertSee('Simpan Sementara')
            ->assertSee('Selesaikan Konsultasi');

        $this->patch(route('expert.bookings.update', $pendingBooking), [
            'status' => 'pending',
            'test_result_summary' => 'Kebutuhan informasi pasien tersimpan',
            'doctor_diagnosis' => 'Draf catatan pendampingan',
            'doctor_prescription' => 'Daftar pertanyaan lanjutan',
            'return_to' => 'detail',
        ])->assertRedirect(route('expert.bookings.show', $pendingBooking));

        $this->assertDatabaseHas('consultation_bookings', [
            'id' => $pendingBooking->id,
            'status' => 'pending',
            'test_result_summary' => 'Kebutuhan informasi pasien tersimpan',
            'doctor_diagnosis' => 'Draf catatan pendampingan',
            'doctor_prescription' => 'Daftar pertanyaan lanjutan',
        ]);
    }

    public function test_expert_can_review_only_medical_histories_of_assigned_patients(): void
    {
        $expertUser = User::factory()->create(['role' => 'expert']);
        $otherExpertUser = User::factory()->create(['role' => 'expert']);
        $patient = User::factory()->create(['role' => 'user']);
        $otherPatient = User::factory()->create(['role' => 'user']);
        $expert = Expert::create([
            'user_id' => $expertUser->id,
            'name' => $expertUser->name,
            'title' => 'Bidan',
            'role_type' => 'Bidan Delima',
            'clinic_name' => 'Klinik FemCare',
            'location' => 'Bandung',
        ]);
        $otherExpert = Expert::create([
            'user_id' => $otherExpertUser->id,
            'name' => $otherExpertUser->name,
            'title' => 'Dokter',
            'role_type' => 'Dokter Sp.OG',
            'clinic_name' => 'Klinik Lain',
            'location' => 'Jakarta',
        ]);
        $history = KbHistory::create([
            'user_id' => $patient->id,
            'method_name' => 'Riwayat Pil KB',
            'start_date' => today()->subMonth()->toDateString(),
            'is_current' => true,
            'side_effects_experienced' => 'Pasien mencatat mual ringan',
        ]);
        $reviewedHistory = KbHistory::create([
            'user_id' => $patient->id,
            'method_name' => 'Riwayat Kondom',
            'start_date' => today()->subYear()->toDateString(),
            'end_date' => today()->subMonths(6)->toDateString(),
            'is_current' => false,
        ]);
        $otherHistory = KbHistory::create([
            'user_id' => $otherPatient->id,
            'method_name' => 'Riwayat Suntik KB Rahasia',
            'start_date' => today()->subMonth()->toDateString(),
            'is_current' => true,
        ]);
        ConsultationBooking::create([
            'user_id' => $patient->id,
            'expert_id' => $expert->id,
            'booking_code' => 'FMC-'.strtoupper(fake()->unique()->bothify('??????')),
            'patient_name' => $patient->name,
            'patient_phone' => '08123456789',
            'booking_date' => today()->toDateString(),
            'booking_time' => '09:00 - 09:45 WIB',
            'consultation_type' => 'online',
            'status' => 'completed',
        ]);
        ConsultationBooking::create([
            'user_id' => $otherPatient->id,
            'expert_id' => $otherExpert->id,
            'booking_code' => 'FMC-'.strtoupper(fake()->unique()->bothify('??????')),
            'patient_name' => $otherPatient->name,
            'patient_phone' => '08123456780',
            'booking_date' => today()->toDateString(),
            'booking_time' => '10:00 - 10:45 WIB',
            'consultation_type' => 'online',
            'status' => 'completed',
        ]);

        $this->actingAs($expertUser)
            ->get(route('expert.medical-records'))
            ->assertOk()
            ->assertSee($patient->name)
            ->assertSee('Riwayat Pil KB')
            ->assertSee('Riwayat Kondom')
            ->assertDontSee('Riwayat Suntik KB Rahasia');

        $this->patch(route('expert.medical-records.update', $history), [
            'review_status' => 'not-a-review-status',
        ])->assertSessionHasErrors('review_status');

        $this->assertDatabaseHas('kb_histories', [
            'id' => $history->id,
            'review_status' => 'pending',
        ]);

        $this->patch(route('expert.medical-records.update', $history), [
            'review_status' => 'follow_up',
            'review_notes' => 'Mohon bahas keluhan ini saat konsultasi.',
        ])->assertRedirect(route('expert.medical-records', ['status' => 'follow_up']));

        $this->assertDatabaseHas('kb_histories', [
            'id' => $history->id,
            'review_status' => 'follow_up',
            'review_notes' => 'Mohon bahas keluhan ini saat konsultasi.',
            'reviewed_by' => $expertUser->id,
        ]);
        $this->assertNotNull($history->fresh()->reviewed_at);

        $this->patch(route('expert.medical-records.update', $reviewedHistory), [
            'review_status' => 'reviewed',
            'review_notes' => 'Informasi akan dibahas saat kontrol berikutnya.',
        ])->assertRedirect(route('expert.medical-records', ['status' => 'reviewed']));

        $this->assertDatabaseHas('kb_histories', [
            'id' => $reviewedHistory->id,
            'review_status' => 'reviewed',
        ]);

        $this->patch(route('expert.medical-records.update', $otherHistory), [
            'review_status' => 'reviewed',
            'review_notes' => 'Tidak berwenang meninjau.',
        ])->assertNotFound();

        $this->actingAs($patient)
            ->get(route('history.index'))
            ->assertOk()
            ->assertSee('Perlu tindak lanjut')
            ->assertSee('Mohon bahas keluhan ini saat konsultasi.');
    }

    public function test_admin_can_update_patient_profile_and_cannot_edit_other_roles_as_patients(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $patient = User::factory()->create(['role' => 'user']);

        $this->actingAs($admin)
            ->put(route('admin.users.update', $patient), [
                'name' => 'Nama Pasien Baru',
                'email' => $patient->email,
                'phone' => '08'.fake()->unique()->numerify('##########'),
                'age' => 31,
                'current_kb' => 'IUD',
                'is_breastfeeding' => '1',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('users', [
            'id' => $patient->id,
            'name' => 'Nama Pasien Baru',
            'current_kb' => 'IUD',
            'is_breastfeeding' => true,
        ]);

        $this->put(route('admin.users.update', $admin), [
            'name' => 'Tidak boleh diubah dari pengelolaan pasien',
            'email' => $admin->email,
        ])->assertNotFound();
    }

    public function test_admin_can_edit_educational_methods_and_quiz_questions(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $slugSuffix = fake()->unique()->numerify('######');
        $method = KbMethod::create([
            'name' => 'Metode Uji Lama '.$slugSuffix,
            'slug' => 'metode-uji-lama-'.$slugSuffix,
            'category' => 'IUD / AKDR',
            'duration_label' => '5 tahun',
            'effectiveness_rate' => '99%',
            'short_summary' => 'Ringkasan lama',
            'how_it_works' => 'Cara lama',
        ]);
        $quiz = QuizQuestion::create([
            'category' => 'Jenis KB',
            'question' => 'Pertanyaan lama?',
            'options' => ['A', 'B', 'C', 'D'],
            'correct_index' => 0,
            'explanation' => 'Penjelasan lama',
        ]);

        $this->actingAs($admin)
            ->put(route('admin.methods.update', $method), [
                'name' => 'Metode Uji Baru '.$slugSuffix,
                'category' => 'IUD / AKDR',
                'duration_label' => '10 tahun',
                'effectiveness_rate' => '99.2%',
                'short_summary' => 'Ringkasan terbaru',
                'how_it_works' => 'Cara terbaru',
                'breastfeeding_safe' => '1',
                'is_active' => '1',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('kb_methods', [
            'id' => $method->id,
            'name' => 'Metode Uji Baru '.$slugSuffix,
            'slug' => 'metode-uji-baru-'.$slugSuffix,
            'short_summary' => 'Ringkasan terbaru',
        ]);

        $this->put(route('admin.quizzes.update', $quiz), [
            'category' => 'Mitos & Fakta',
            'question' => 'Pertanyaan baru?',
            'opt_0' => 'Jawaban benar',
            'opt_1' => 'Jawaban B',
            'opt_2' => 'Jawaban C',
            'opt_3' => 'Jawaban D',
            'correct_index' => 0,
            'explanation' => 'Penjelasan baru',
            'is_active' => '1',
        ])->assertRedirect();

        $this->assertDatabaseHas('quiz_questions', [
            'id' => $quiz->id,
            'question' => 'Pertanyaan baru?',
            'explanation' => 'Penjelasan baru',
        ]);
        $this->assertSame(['Jawaban benar', 'Jawaban B', 'Jawaban C', 'Jawaban D'], $quiz->fresh()->options);
    }

    public function test_admin_can_create_and_delete_quiz_questions(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->post(route('admin.quizzes.store'), [
                'category' => 'Mitos & Fakta',
                'question' => 'Apakah kuis ini dapat dikelola admin?',
                'opt_0' => 'Ya',
                'opt_1' => 'Tidak',
                'opt_2' => 'Belum tentu',
                'opt_3' => 'Tidak tahu',
                'correct_index' => 0,
                'explanation' => 'Admin dapat mengelola materi kuis.',
                'is_active' => '1',
            ])
            ->assertRedirect();

        $quiz = QuizQuestion::query()
            ->where('question', 'Apakah kuis ini dapat dikelola admin?')
            ->firstOrFail();

        $this->assertSame(['Ya', 'Tidak', 'Belum tentu', 'Tidak tahu'], $quiz->options);
        $this->assertTrue($quiz->is_active);

        $this->delete(route('admin.quizzes.delete', $quiz))
            ->assertRedirect();

        $this->assertDatabaseMissing('quiz_questions', ['id' => $quiz->id]);
    }

    public function test_admin_can_deactivate_a_quiz_question(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $quiz = QuizQuestion::create([
            'category' => 'Edukasi',
            'question' => 'Soal yang perlu disembunyikan?',
            'options' => ['A', 'B', 'C', 'D'],
            'correct_index' => 0,
            'explanation' => 'Pembahasan soal.',
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->put(route('admin.quizzes.update', $quiz), [
                'category' => $quiz->category,
                'question' => $quiz->question,
                'opt_0' => 'A',
                'opt_1' => 'B',
                'opt_2' => 'C',
                'opt_3' => 'D',
                'correct_index' => 0,
                'explanation' => $quiz->explanation,
            ])
            ->assertRedirect();

        $this->assertFalse($quiz->fresh()->is_active);
    }

    public function test_admin_can_filter_quiz_questions_by_search_category_and_status(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        QuizQuestion::create([
            'category' => 'Efek Samping',
            'question' => 'Soal aktif untuk filter FemCare',
            'options' => ['A', 'B', 'C', 'D'],
            'correct_index' => 0,
            'explanation' => 'Pembahasan soal aktif.',
            'is_active' => true,
        ]);
        QuizQuestion::create([
            'category' => 'Efek Samping',
            'question' => 'Soal nonaktif untuk filter FemCare',
            'options' => ['A', 'B', 'C', 'D'],
            'correct_index' => 0,
            'explanation' => 'Pembahasan soal nonaktif.',
            'is_active' => false,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.quizzes', [
                'search' => 'filter FemCare',
                'category' => 'Efek Samping',
                'status' => 'active',
            ]))
            ->assertOk()
            ->assertSee('Soal aktif untuk filter FemCare')
            ->assertDontSee('Soal nonaktif untuk filter FemCare');
    }

    public function test_admin_quiz_creation_shows_validation_errors_in_the_add_form(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->from(route('admin.quizzes'))
            ->post(route('admin.quizzes.store'), [
                'category' => 'Mitos & Fakta',
                'question' => 'Soal yang belum lengkap',
                'opt_0' => 'Pilihan A',
                'opt_1' => 'Pilihan B',
                'opt_2' => 'Pilihan C',
                'correct_index' => 0,
                'explanation' => 'Penjelasan',
            ])
            ->assertRedirect(route('admin.quizzes'))
            ->assertSessionHasErrorsIn('createQuiz', ['opt_3']);

        $this->get(route('admin.quizzes'))
            ->assertSee('Soal yang belum lengkap')
            ->assertSee('addQuizModal')
            ->assertDontSee('class="hidden fixed inset-0 z-50 flex items-center justify-center overflow-y-auto');
    }

    public function test_admin_can_search_patient_reminders(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $patient = User::factory()->create(['role' => 'user']);
        $schedule = KbSchedule::create([
            'user_id' => $patient->id,
            'title' => 'Kontrol KB Bulanan',
            'reminder_type' => 'control',
            'schedule_date' => now()->addWeek()->toDateString(),
            'frequency' => 'monthly',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.schedules', ['search' => 'Kontrol KB Bulanan', 'status' => 'active']))
            ->assertOk()
            ->assertSee($schedule->title)
            ->assertSee($patient->name);
    }

    public function test_member_routes_require_a_patient_account_and_only_allow_own_records(): void
    {
        $this->get(route('schedules.index'))->assertRedirect(route('login'));
        $this->get(route('history.index'))->assertRedirect(route('login'));
        $this->get(route('consultation.my-bookings'))->assertRedirect(route('login'));

        $owner = User::factory()->create(['role' => 'user']);
        $otherPatient = User::factory()->create(['role' => 'user']);
        $schedule = KbSchedule::create([
            'user_id' => $owner->id,
            'title' => 'Pengingat privat',
            'reminder_type' => 'control',
            'schedule_date' => now()->addWeek()->toDateString(),
            'frequency' => 'once',
        ]);
        $history = KbHistory::create([
            'user_id' => $owner->id,
            'method_name' => 'Metode privat',
            'start_date' => now()->subMonth()->toDateString(),
            'is_current' => true,
        ]);

        $this->actingAs($otherPatient)
            ->post(route('schedules.toggle', $schedule))
            ->assertNotFound();

        $this->delete(route('history.destroy', $history))
            ->assertNotFound();

        $this->assertDatabaseHas('kb_schedules', [
            'id' => $schedule->id,
            'is_completed' => false,
        ]);
        $this->assertDatabaseHas('kb_histories', ['id' => $history->id]);
    }

    public function test_guest_booking_does_not_attach_to_a_demo_user_or_expose_other_bookings(): void
    {
        $expert = Expert::create([
            'name' => 'Bidan FemCare',
            'title' => 'Bidan',
            'role_type' => 'Bidan Delima',
            'clinic_name' => 'Klinik Sehat',
            'location' => 'Bandung',
        ]);

        $this->post(route('consultation.book'), [
            'expert_id' => $expert->id,
            'patient_name' => 'Pasien Tamu',
            'patient_phone' => '08123456789',
            'booking_date' => now()->addDay()->toDateString(),
            'booking_time' => '09:00 - 09:45 WIB',
            'consultation_type' => 'online',
        ])->assertRedirect();

        $booking = ConsultationBooking::where('patient_name', 'Pasien Tamu')->latest()->firstOrFail();
        $this->assertNull($booking->user_id);
        $this->get(route('consultation.success', $booking))->assertOk();

        $this->withSession(['latest_consultation_booking_id' => null])
            ->get(route('consultation.success', $booking))
            ->assertNotFound();
    }

    public function test_expert_can_confirm_and_complete_consultation_into_both_histories(): void
    {
        $expertUser = User::factory()->create(['role' => 'expert']);
        $expert = Expert::create([
            'user_id' => $expertUser->id,
            'name' => 'Bdn. Ayu Rahma',
            'title' => 'Bidan Konselor KB',
            'role_type' => 'Bidan Delima',
            'clinic_name' => 'Klinik FemCare',
            'location' => 'Bandung',
        ]);
        $patient = User::factory()->create(['role' => 'user', 'name' => 'Pasien Riwayat']);
        $booking = ConsultationBooking::create([
            'booking_code' => 'BK-HIST-001',
            'user_id' => $patient->id,
            'expert_id' => $expert->id,
            'patient_name' => 'Pasien Riwayat',
            'patient_phone' => '081234009988',
            'patient_age' => 27,
            'booking_date' => now()->addDays(2)->toDateString(),
            'booking_time' => '10:00 - 10:30 WIB',
            'consultation_type' => 'online',
            'status' => 'pending',
            'patient_notes' => 'Diskusi pilihan KB suntik dan implan.',
        ]);

        $this->actingAs($expertUser)
            ->get(route('expert.bookings'))
            ->assertOk()
            ->assertSee('Konfirmasi')
            ->assertSee('Selesai');

        $this->actingAs($expertUser)
            ->patch(route('expert.bookings.update', $booking), [
                'status' => 'confirmed',
                'return_to' => 'bookings',
            ])
            ->assertRedirectContains(route('expert.bookings'));

        $this->assertDatabaseHas('consultation_bookings', [
            'id' => $booking->id,
            'status' => 'confirmed',
        ]);

        $this->actingAs($patient)
            ->get(route('history.index'))
            ->assertOk()
            ->assertSee('Dikonfirmasi Bidan');

        $this->actingAs($expertUser)
            ->patch(route('expert.bookings.update', $booking), [
                'status' => 'completed',
                'doctor_diagnosis' => 'Evaluasi KB aman dan sesuai kebutuhan pasien.',
                'doctor_prescription' => 'Kontrol ulang 3 bulan atau hubungi bidan bila ada keluhan.',
                'return_to' => 'patients',
                'selected' => $booking->id,
            ])
            ->assertRedirectContains(route('expert.patients'));

        $this->assertDatabaseHas('consultation_bookings', [
            'id' => $booking->id,
            'status' => 'completed',
            'doctor_diagnosis' => 'Evaluasi KB aman dan sesuai kebutuhan pasien.',
        ]);

        $this->actingAs($expertUser)
            ->get(route('expert.bookings', ['status' => 'completed']))
            ->assertOk()
            ->assertSee('BK-HIST-001')
            ->assertSee('Selesai ditangani');

        $this->actingAs($expertUser)
            ->get(route('expert.patients'))
            ->assertOk()
            ->assertSee('Selesai ditangani')
            ->assertSee('Evaluasi KB aman dan sesuai kebutuhan pasien.');

        $this->actingAs($patient)
            ->get(route('history.index'))
            ->assertOk()
            ->assertSee('Selesai ditangani')
            ->assertSee('Evaluasi KB aman dan sesuai kebutuhan pasien.')
            ->assertSee('Kontrol ulang 3 bulan atau hubungi bidan bila ada keluhan.');

        $this->actingAs($patient)
            ->get(route('consultation.chat', $booking))
            ->assertOk()
            ->assertSee('Selesai ditangani')
            ->assertSee('Evaluasi KB aman dan sesuai kebutuhan pasien.')
            ->assertSee('Kontrol ulang 3 bulan atau hubungi bidan bila ada keluhan.');

        $this->actingAs($patient)
            ->get(route('consultation.my-bookings'))
            ->assertOk()
            ->assertSee('Selesai')
            ->assertSee('Evaluasi KB aman dan sesuai kebutuhan pasien.');
    }
}
