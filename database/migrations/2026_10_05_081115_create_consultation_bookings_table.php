<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('consultation_bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('expert_id')->constrained('experts')->cascadeOnDelete();
            $table->string('booking_code')->unique();
            $table->string('patient_name');
            $table->string('patient_phone');
            $table->string('patient_email')->nullable();
            $table->integer('patient_age')->nullable();
            $table->date('booking_date');
            $table->string('booking_time'); // '09:00 - 09:45'
            $table->string('consultation_type')->default('online'); // 'online', 'offline'
            $table->string('status')->default('pending'); // 'pending', 'confirmed', 'completed', 'cancelled'
            $table->text('patient_notes')->nullable();
            $table->text('test_result_summary')->nullable(); // Ringkasan hasil tes KB cocok
            $table->text('doctor_diagnosis')->nullable();
            $table->text('doctor_prescription')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('consultation_bookings');
    }
};
