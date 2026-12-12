<?php

namespace Tests\Feature;

use App\Models\ConsultationBooking;
use App\Models\Expert;
use App\Models\User;
use Database\Seeders\DemoAccountsSeeder;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class AuthFlowTest extends TestCase
{
    use DatabaseTransactions;

    public function test_login_page_renders_with_figma_elements(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertSee('Selamat Datang');
        $response->assertSee('Email atau No. HP');
        $response->assertSee('Password');
        $response->assertSee('Ingat saya');
        $response->assertSee('Lupa password?');
        $response->assertSee('Masuk');
        $response->assertSee('Pengguna');
        $response->assertSee('Dokter/Bidan');
        $response->assertSee('Admin');
        $response->assertSee('Daftar di sini');
        $response->assertSee('Sehat Hari Ini, Pilihan Lebih Baik Nanti');
        $response->assertSee('Temukan informasi, pilih KB yang tepat, dan rawat kesehatan bersama FemCare.');
    }

    public function test_register_page_renders_with_figma_elements(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
        $response->assertSee('Buat Akun Baru');
        $response->assertSee('Nama lengkap');
        $response->assertSee('Email');
        $response->assertSee('Password');
        $response->assertSee('Konfirmasi Password');
        $response->assertSee('Saya menyetujui');
        $response->assertSee('Daftar');
    }

    public function test_otp_page_renders_correctly(): void
    {
        $response = $this->get('/verifikasi-otp');

        $response->assertStatus(200);
        $response->assertSee('Verifikasi Akun');
        $response->assertSee('Masukkan kode 6 digit yang dikirim ke email kamu.');
        $response->assertSee('Verifikasi Akun');
        $response->assertSee('Kirim ulang kode');
    }

    public function test_forgot_password_page_renders_correctly(): void
    {
        $response = $this->get('/lupa-password');

        $response->assertStatus(200);
        $response->assertSee('Lupa Password?');
        $response->assertSee('Email terdaftar');
        $response->assertSee('Kirim Tautan Reset');
    }

    public function test_reset_password_page_renders_correctly(): void
    {
        $response = $this->get('/reset-password');

        $response->assertStatus(200);
        $response->assertSee('Buat Password Baru');
        $response->assertSee('Password Baru');
        $response->assertSee('Konfirmasi Password Baru');
        $response->assertSee('Kekuatan password: Kuat');
        $response->assertSee('Simpan Password Baru');
    }

    public function test_password_success_page_renders_correctly(): void
    {
        $response = $this->get('/password-berhasil');

        $response->assertStatus(200);
        $response->assertSee('Password Berhasil');
        $response->assertSee('Diperbarui');
        $response->assertSee('Kembali ke Login');
    }

    public function test_user_can_login_with_email_or_phone(): void
    {
        $email = fake()->unique()->safeEmail();
        $phone = fake()->unique()->numerify('08##########');
        $user = User::factory()->create([
            'email' => $email,
            'phone' => $phone,
            'password' => bcrypt('password123'),
            'role' => 'user',
        ]);

        // Login with email
        $emailLogin = $this->post('/login', [
            'login' => $email,
            'password' => 'password123',
            'role' => 'user',
        ]);
        $emailLogin->assertRedirect();
        $this->assertAuthenticatedAs($user);

        auth()->logout();

        // Login with phone
        $phoneLogin = $this->post('/login', [
            'login' => $phone,
            'password' => 'password123',
            'role' => 'user',
        ]);
        $phoneLogin->assertRedirect();
        $this->assertAuthenticatedAs($user);
    }

    public function test_login_selector_authenticates_and_redirects_each_role(): void
    {
        $patientEmail = fake()->unique()->safeEmail();
        $adminEmail = fake()->unique()->safeEmail();
        $expertEmail = fake()->unique()->safeEmail();
        $user = User::factory()->create([
            'email' => $patientEmail,
            'password' => bcrypt('password123'),
            'role' => 'user',
        ]);
        $admin = User::factory()->create([
            'email' => $adminEmail,
            'password' => bcrypt('password123'),
            'role' => 'admin',
        ]);
        $expertUser = User::factory()->create([
            'email' => $expertEmail,
            'password' => bcrypt('password123'),
            'role' => 'expert',
        ]);
        $expert = Expert::create([
            'user_id' => $expertUser->id,
            'name' => $expertUser->name,
            'title' => 'Bidan',
            'role_type' => 'Bidan Delima',
            'clinic_name' => 'Klinik FemCare',
            'location' => 'Bandung',
        ]);

        $this->post('/login', [
            'login' => $user->email,
            'password' => 'password123',
            'role' => 'user',
        ])->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);

        $this->post('/logout');
        $this->post('/login', [
            'login' => $admin->email,
            'password' => 'password123',
            'role' => 'admin',
        ])->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);

        $this->post('/logout');
        $this->post('/login', [
            'login' => $expertUser->email,
            'password' => 'password123',
            'role' => 'expert',
        ])->assertRedirect(route('expert.dashboard'));
        $this->assertAuthenticatedAs($expertUser);
        $this->get(route('expert.dashboard'))
            ->assertOk()
            ->assertSee($expert->clinic_name);
    }

    public function test_selected_role_must_match_account_role(): void
    {
        $email = fake()->unique()->safeEmail();
        $user = User::factory()->create([
            'email' => $email,
            'password' => bcrypt('password123'),
            'role' => 'user',
        ]);

        $this->from('/login')->post('/login', [
            'login' => $email,
            'password' => 'password123',
            'role' => 'admin',
        ])->assertRedirect('/login')
            ->assertSessionHasErrors('login');

        $this->assertGuest();
    }

    public function test_admin_and_expert_pages_reject_other_roles_and_guests(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('admin.schedules'))->assertRedirect(route('login'));
        $this->get(route('expert.dashboard'))->assertRedirect(route('login'));
        $this->get(route('expert.schedule'))->assertRedirect(route('login'));
        $this->get(route('expert.bookings'))->assertRedirect(route('login'));
        $this->get(route('expert.patients'))->assertRedirect(route('login'));
        $this->get(route('expert.medical-records'))->assertRedirect(route('login'));

        $user = User::factory()->create(['role' => 'user']);
        $admin = User::factory()->create(['role' => 'admin']);
        $expert = User::factory()->create(['role' => 'expert']);

        $this->actingAs($user)->get(route('admin.dashboard'))->assertForbidden();
        $this->get(route('admin.schedules'))->assertForbidden();
        $this->actingAs($user)->get(route('expert.dashboard'))->assertForbidden();
        $this->get(route('expert.schedule'))->assertForbidden();
        $this->get(route('expert.bookings'))->assertForbidden();
        $this->get(route('expert.patients'))->assertForbidden();
        $this->get(route('expert.medical-records'))->assertForbidden();
        $this->actingAs($admin)->get(route('expert.dashboard'))->assertForbidden();
        $this->actingAs($expert)->get(route('admin.dashboard'))->assertForbidden();
    }

    public function test_expert_can_update_only_owned_consultation_bookings(): void
    {
        $expertUser = User::factory()->create(['role' => 'expert']);
        $otherExpertUser = User::factory()->create(['role' => 'expert']);
        $expert = Expert::create([
            'user_id' => $expertUser->id,
            'name' => 'Bidan FemCare',
            'title' => 'Bidan',
            'role_type' => 'Bidan Delima',
            'clinic_name' => 'Klinik FemCare',
            'location' => 'Bandung',
        ]);
        $otherExpert = Expert::create([
            'user_id' => $otherExpertUser->id,
            'name' => 'Dokter FemCare',
            'title' => 'Dokter',
            'role_type' => 'Dokter Sp.OG',
            'clinic_name' => 'RS FemCare',
            'location' => 'Jakarta',
        ]);
        $booking = ConsultationBooking::create([
            'expert_id' => $expert->id,
            'booking_code' => 'FMC-'.strtoupper(fake()->unique()->bothify('??????')),
            'patient_name' => 'Pasien FemCare',
            'patient_phone' => '08123456789',
            'booking_date' => now()->addDay()->toDateString(),
            'booking_time' => '09:00 - 09:45 WIB',
            'consultation_type' => 'online',
            'status' => 'pending',
        ]);
        $otherBooking = ConsultationBooking::create([
            'expert_id' => $otherExpert->id,
            'booking_code' => 'FMC-'.strtoupper(fake()->unique()->bothify('??????')),
            'patient_name' => 'Pasien Lain',
            'patient_phone' => '08123456780',
            'booking_date' => now()->addDay()->toDateString(),
            'booking_time' => '10:00 - 10:45 WIB',
            'consultation_type' => 'online',
            'status' => 'pending',
        ]);

        $this->actingAs($expertUser)
            ->patch(route('expert.bookings.update', $booking), ['status' => 'confirmed'])
            ->assertRedirect(route('expert.dashboard'));
        $this->assertDatabaseHas('consultation_bookings', [
            'id' => $booking->id,
            'status' => 'confirmed',
        ]);

        $this->patch(route('expert.bookings.update', $otherBooking), ['status' => 'confirmed'])
            ->assertNotFound();
    }

    public function test_admin_can_create_a_medical_profile_with_a_login_account(): void
    {
        $email = fake()->unique()->safeEmail();
        $phone = fake()->unique()->numerify('08##########');
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->post(route('admin.experts.store'), [
            'name' => 'Bidan Baru FemCare',
            'title' => 'Bidan Praktik Mandiri',
            'role_type' => 'Bidan Delima',
            'email' => $email,
            'phone' => $phone,
            'password' => 'password123',
            'clinic_name' => 'Klinik Ibu Sehat',
            'location' => 'Bandung',
            'experience_years' => 5,
            'consultation_fee' => 75000,
            'schedule_days' => 'Senin - Jumat',
            'available_hours' => '09:00 - 17:00 WIB',
        ])->assertRedirect();

        $medicalUser = User::where('email', $email)->firstOrFail();
        $this->assertSame('expert', $medicalUser->role);
        $this->assertDatabaseHas('experts', [
            'user_id' => $medicalUser->id,
            'name' => 'Bidan Baru FemCare',
        ]);

        $this->post('/logout');
        $this->post('/login', [
            'login' => $medicalUser->email,
            'password' => 'password123',
            'role' => 'expert',
        ])->assertRedirect(route('expert.dashboard'));
        $this->assertAuthenticatedAs($medicalUser);
    }

    public function test_logout_ends_the_authenticated_session(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)
            ->post(route('logout'))
            ->assertRedirect(route('home'));

        $this->assertGuest();
    }

    public function test_simplified_emails_login_successfully(): void
    {
        $this->seed(DemoAccountsSeeder::class);

        // 1. user@com
        $this->post('/login', [
            'login' => 'user@com',
            'password' => 'password',
            'role' => 'user',
        ])->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();
        $this->post('/logout');

        // 2. dokter@com
        $this->post('/login', [
            'login' => 'dokter@com',
            'password' => 'password',
            'role' => 'expert',
        ])->assertRedirect(route('expert.dashboard'));
        $this->assertAuthenticated();
        $this->post('/logout');

        // 3. admin@com
        $this->post('/login', [
            'login' => 'admin@com',
            'password' => 'password',
            'role' => 'admin',
        ])->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticated();
        $this->post('/logout');
    }
}
