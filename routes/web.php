<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AssessmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ConsultationController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KbMethodController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\ScheduleController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| 1. Halaman Publik & Beranda Member (User)
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::middleware(['auth', 'role:user'])->group(function (): void {
    Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('dashboard');
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/notifikasi', [NotificationController::class, 'index'])->name('notifications.index');
    Route::patch('/notifikasi/{notificationId}/dibaca', [NotificationController::class, 'markAsRead'])->name('notifications.read');

    // Jadwal & Pengingat KB
    Route::get('/jadwal-kb', [ScheduleController::class, 'index'])->name('schedules.index');
    Route::post('/jadwal-kb', [ScheduleController::class, 'store'])->name('schedules.store');
    Route::post('/jadwal-kb/{id}/toggle', [ScheduleController::class, 'toggle'])->name('schedules.toggle');
    Route::post('/jadwal-kb/{id}/snooze', [ScheduleController::class, 'snooze'])->name('schedules.snooze');
    Route::delete('/jadwal-kb/{id}', [ScheduleController::class, 'destroy'])->name('schedules.destroy');

    // Riwayat KB & Konsultasi Saya
    Route::get('/riwayat-kb', [HistoryController::class, 'index'])->name('history.index');
    Route::post('/riwayat-kb', [HistoryController::class, 'store'])->name('history.store');
    Route::delete('/riwayat-kb/{id}', [HistoryController::class, 'destroy'])->name('history.destroy');
    Route::get('/konsultasi-saya', [ConsultationController::class, 'myBookings'])->name('consultation.my-bookings');
});

/*
|--------------------------------------------------------------------------
| 2. Autentikasi & Pemulihan Akun
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/verifikasi-otp', [AuthController::class, 'showOtpVerification'])->name('auth.otp');
Route::post('/verifikasi-otp', [AuthController::class, 'verifyOtp'])->name('auth.otp.verify');
Route::get('/lupa-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
Route::post('/lupa-password', [AuthController::class, 'forgotPassword'])->name('password.email');
Route::get('/reset-password', [AuthController::class, 'showResetPassword'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
Route::get('/password-berhasil', [AuthController::class, 'passwordSuccess'])->name('password.success');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| 3. Fitur Edukasi KB, Smart KB (Sistem Pakar), Kuis & Konsultasi Publik
|--------------------------------------------------------------------------
*/
Route::get('/informasi-kb', [KbMethodController::class, 'index'])->name('methods.index');
Route::get('/informasi-kb/artikel/{article:slug}', [KbMethodController::class, 'article'])->name('education.show');
Route::get('/informasi-kb/{slug}', [KbMethodController::class, 'show'])->name('methods.show');

Route::get('/tes-kb-cocok', [AssessmentController::class, 'index'])->name('assessment.index');
Route::post('/tes-kb-cocok', [AssessmentController::class, 'submit'])->name('assessment.submit');
Route::get('/tes-kb-cocok/hasil/{id}', [AssessmentController::class, 'result'])->name('assessment.result');

Route::get('/quiz-kb', [QuizController::class, 'index'])->name('quiz.index');
Route::get('/quiz-kb/play', [QuizController::class, 'play'])->name('quiz.play');
Route::post('/quiz-kb/submit', [QuizController::class, 'submit'])->name('quiz.submit');

Route::get('/konsultasi', [ConsultationController::class, 'index'])->name('consultation.index');
Route::get('/konsultasi/chat/{id?}', [ConsultationController::class, 'chat'])->name('consultation.chat');
Route::get('/konsultasi/{id}', [ConsultationController::class, 'show'])->name('consultation.show');
Route::post('/konsultasi/book', [ConsultationController::class, 'book'])->name('consultation.book');
Route::get('/konsultasi/sukses/{id}', [ConsultationController::class, 'success'])->name('consultation.success');

/*
|--------------------------------------------------------------------------
| 4. Portal Tenaga Medis (Dokter Sp.OG / Bidan)
|--------------------------------------------------------------------------
*/
Route::prefix('bidan')->name('expert.')->middleware(['auth', 'role:expert'])->group(function (): void {
    Route::get('/dashboard', [ConsultationController::class, 'expertDashboard'])->name('dashboard');
    Route::get('/jadwal', [ConsultationController::class, 'expertSchedule'])->name('schedule');
    Route::patch('/jadwal/ketersediaan', [ConsultationController::class, 'updateExpertAvailability'])->name('availability.update');
    Route::get('/booking', [ConsultationController::class, 'expertBookings'])->name('bookings');
    Route::get('/konsultasi-dan-detail-pasien', [ConsultationController::class, 'expertConsultations'])->name('consultations');
    Route::get('/booking/{booking}', [ConsultationController::class, 'expertBooking'])->name('bookings.show');
    Route::get('/pasien', [ConsultationController::class, 'expertPatients'])->name('patients');
    Route::get('/validasi-informasi-medis', [ConsultationController::class, 'expertMedicalRecordReviews'])->name('medical-records');
    Route::patch('/validasi-informasi-medis/{history}', [ConsultationController::class, 'updateExpertMedicalRecordReview'])->name('medical-records.update');
    Route::patch('/profil', [ConsultationController::class, 'updateExpertProfile'])->name('profile.update');
    Route::patch('/konsultasi/{booking}', [ConsultationController::class, 'updateExpertBooking'])->name('bookings.update');
});

/*
|--------------------------------------------------------------------------
| 5. Panel Admin FemCare
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function (): void {
    // Beranda & Analitik
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/dashboard', [AdminController::class, 'dashboard']);
    Route::get('/laporan', [AdminController::class, 'reports'])->name('reports');
    Route::get('/statistik', [AdminController::class, 'statistics'])->name('statistics');
    Route::get('/pengaturan-sistem', [AdminController::class, 'settings'])->name('settings');

    // Manajemen Pengguna
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::put('/users/{id}', [AdminController::class, 'updateUser'])->name('users.update');
    Route::delete('/users/{id}', [AdminController::class, 'deleteUser'])->name('users.delete');

    // Manajemen Dokter & Bidan
    Route::get('/experts', [AdminController::class, 'experts'])->name('experts');
    Route::post('/experts', [AdminController::class, 'storeExpert'])->name('experts.store');
    Route::put('/experts/{id}', [AdminController::class, 'updateExpert'])->name('experts.update');
    Route::delete('/experts/{id}', [AdminController::class, 'deleteExpert'])->name('experts.delete');

    // Manajemen Metode KB & Perbandingan
    Route::get('/methods', [AdminController::class, 'methods'])->name('methods');
    Route::post('/methods', [AdminController::class, 'storeMethod'])->name('methods.store');
    Route::put('/methods/{id}', [AdminController::class, 'updateMethod'])->name('methods.update');
    Route::delete('/methods/{id}', [AdminController::class, 'deleteMethod'])->name('methods.delete');
    Route::get('/perbandingan-metode-kb', [AdminController::class, 'comparison'])->name('comparison');

    // Smart KB & Aturan Sistem Pakar (Rule-Based)
    Route::get('/smart-kb', [AdminController::class, 'smartKb'])->name('smart-kb');
    Route::get('/smart-kb/rules', [AdminController::class, 'smartKbRules'])->name('smart-kb.rules');
    Route::post('/smart-kb/questions', [AdminController::class, 'storeAssessmentQuestion'])->name('smart-kb.questions.store');
    Route::put('/smart-kb/questions/{id}', [AdminController::class, 'updateAssessmentQuestion'])->name('smart-kb.questions.update');
    Route::delete('/smart-kb/questions/{id}', [AdminController::class, 'deleteAssessmentQuestion'])->name('smart-kb.questions.delete');
    Route::post('/smart-kb/options', [AdminController::class, 'storeAssessmentOption'])->name('smart-kb.options.store');
    Route::put('/smart-kb/options/{id}', [AdminController::class, 'updateAssessmentOption'])->name('smart-kb.options.update');
    Route::delete('/smart-kb/options/{id}', [AdminController::class, 'deleteAssessmentOption'])->name('smart-kb.options.delete');
    Route::post('/smart-kb/rules', [AdminController::class, 'storeAssessmentRule'])->name('smart-kb.rules.store');
    Route::put('/smart-kb/rules/{id}', [AdminController::class, 'updateAssessmentRule'])->name('smart-kb.rules.update');
    Route::delete('/smart-kb/rules/{id}', [AdminController::class, 'deleteAssessmentRule'])->name('smart-kb.rules.delete');

    // Konten Edukasi & Notifikasi
    Route::get('/content', [AdminController::class, 'content'])->name('content');
    Route::post('/content', [AdminController::class, 'storeArticle'])->name('content.store');
    Route::put('/content/{article}', [AdminController::class, 'updateArticle'])->name('content.update');
    Route::patch('/content/{article}/review', [AdminController::class, 'advanceArticleReview'])->name('content.advance');
    Route::get('/notifications', [AdminController::class, 'notifications'])->name('notifications');
    Route::post('/notifications', [AdminController::class, 'storeNotificationCampaign'])->name('notifications.store');

    // Booking, Jadwal Pasien & Kuis Edukasi
    Route::get('/bookings', [AdminController::class, 'bookings'])->name('bookings');
    Route::put('/bookings/{id}', [AdminController::class, 'updateBooking'])->name('bookings.update');
    Route::get('/schedules', [AdminController::class, 'schedules'])->name('schedules');
    Route::get('/quizzes', [AdminController::class, 'quizzes'])->name('quizzes');
    Route::post('/quizzes', [AdminController::class, 'storeQuiz'])->name('quizzes.store');
    Route::put('/quizzes/{id}', [AdminController::class, 'updateQuiz'])->name('quizzes.update');
    Route::delete('/quizzes/{id}', [AdminController::class, 'deleteQuiz'])->name('quizzes.delete');
});
