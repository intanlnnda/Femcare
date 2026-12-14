<?php

namespace Tests\Feature;

use App\Models\Expert;
use App\Models\KbMethod;
use App\Models\QuizAttempt;
use App\Models\QuizQuestion;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class FemCareTest extends TestCase
{
    use DatabaseTransactions;

    public function test_home_page_loads_successfully(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('FemCare');
        $response->assertSee('Pilihan KB Anda');
    }

    public function test_kb_methods_catalog_and_detail_load(): void
    {
        $response = $this->get('/informasi-kb');
        $response->assertStatus(200);
        $response->assertSee('Ensiklopedia Kontrasepsi');

        $method = KbMethod::first();
        if ($method) {
            $detailResponse = $this->get('/informasi-kb/'.$method->slug);
            $detailResponse->assertStatus(200);
            $detailResponse->assertSee($method->name);
        }
    }

    public function test_assessment_wizard_and_submission(): void
    {
        $response = $this->get('/tes-kb-cocok');
        $response->assertStatus(200);
        $response->assertSee('Smart KB – Tes Kecocokan');
        $response->assertSee('Panduan Pemilihan KB Sesuai Kondisi Tubuhmu');

        $submitResponse = $this->post('/tes-kb-cocok', [
            'participant_name' => 'Test Patient',
            'breastfeeding' => 'exclusive_under_6m',
            'pregnancy_plan' => 'delay_long',
            'lifestyle' => 'practical_long',
            'medical_history' => ['healthy_none'],
        ]);

        $submitResponse->assertRedirect();
    }

    public function test_schedules_page_loads_and_creates_reminder(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $response = $this->actingAs($user)->get('/jadwal-kb');
        $response->assertStatus(200);
        $response->assertSee('Jadwal &');

        $createResponse = $this->post('/jadwal-kb', [
            'title' => 'Suntik Ulang 3 Bulan',
            'reminder_type' => 'injection',
            'schedule_date' => now()->addDays(14)->toDateString(),
            'schedule_time' => '09:00:00',
            'frequency' => 'quarterly',
            'notes' => 'Di klinik Bidan Ratna',
        ]);

        $createResponse->assertRedirect(route('schedules.index'));
    }

    public function test_consultation_directory_and_booking(): void
    {
        $response = $this->get('/konsultasi');
        $response->assertStatus(200);
        $response->assertSee('Cari nama dokter/bidan...');

        $expert = Expert::first();
        if ($expert) {
            $bookResponse = $this->post('/konsultasi/book', [
                'expert_id' => $expert->id,
                'patient_name' => 'Rina Test',
                'patient_phone' => '08123456789',
                'booking_date' => now()->addDays(2)->toDateString(),
                'booking_time' => '10:30 - 11:15 WIB',
                'consultation_type' => 'online',
                'patient_notes' => 'Konsultasi KB laktasi',
            ]);

            $bookResponse->assertRedirect();
        }
    }

    public function test_quiz_play_and_scoring(): void
    {
        $response = $this->get('/quiz-kb');
        $response->assertStatus(200);
        $response->assertSee('Yuk, uji pengetahuanmu tentang KB!');

        $playResponse = $this->get('/quiz-kb/play');
        $playResponse->assertStatus(200);

        $q = QuizQuestion::first();
        if ($q) {
            $submitResponse = $this->post('/quiz-kb/submit', [
                'participant_name' => 'Quiz Tester',
                'answers' => [
                    $q->id => $q->correct_index,
                ],
            ]);

            $submitResponse->assertStatus(200);
            $submitResponse->assertSee('Hasil Quiz');
        }
    }

    public function test_admin_dashboard_loads(): void
    {
        $admin = User::where('role', 'admin')->first() ?? User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get('/admin/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Ringkasan operasional platform');
        $response->assertSee('Pengguna aktif');
    }

    public function test_authenticated_user_accesses_member_dashboard_with_sidebar(): void
    {
        $user = User::where('role', 'user')->first() ?? User::factory()->create();

        $response = $this->actingAs($user)->get('/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Halo, '.$user->name);
        $response->assertSee('Fitur Utama');
        $response->assertSee('Mulai Tes Kecocokan KB');
        $response->assertSee('Jadwal Terdekat');
        $response->assertSee('Keluar Akun');
    }

    public function test_member_dashboard_renders_cleanly_with_quiz_history(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        QuizAttempt::create([
            'user_id' => $user->id,
            'participant_name' => $user->name,
            'score' => 80,
            'total_questions' => 8,
            'correct_count' => 7,
            'badge_earned' => 'Sahabat FemCare Pintar',
            'details' => [],
        ]);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk()
            ->assertSee('Beranda FemCare')
            ->assertSee('Fitur Utama')
            ->assertSee('Jadwal Terdekat');
    }

    public function test_authenticated_home_redirects_to_dashboard(): void
    {
        $user = User::where('role', 'user')->first() ?? User::factory()->create();

        // Direct visit redirects to dashboard
        $response = $this->actingAs($user)->get('/');
        $response->assertRedirect(route('dashboard'));

        // Visiting with ?view=landing renders public landing with return banner
        $landingResponse = $this->actingAs($user)->get('/?view=landing');
        $landingResponse->assertStatus(200);
        $landingResponse->assertSee('Beranda Publik FemCare');
        $landingResponse->assertSee('Kembali ke Dashboard Member');
    }
}
