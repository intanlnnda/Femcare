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
        Schema::create('experts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('title');
            $table->string('role_type'); // 'Dokter Sp.OG', 'Bidan Delima', 'Konselor KB'
            $table->string('sip_number')->nullable();
            $table->string('clinic_name');
            $table->string('location')->default('Konsultasi Online & RSIA');
            $table->integer('experience_years')->default(5);
            $table->integer('consultation_fee')->default(75000);
            $table->decimal('rating', 3, 2)->default(4.9);
            $table->integer('reviews_count')->default(48);
            $table->text('bio')->nullable();
            $table->string('photo_url')->nullable();
            $table->string('schedule_days')->default('Senin - Sabtu');
            $table->string('available_hours')->default('09:00 - 18:00 WIB');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('experts');
    }
};
