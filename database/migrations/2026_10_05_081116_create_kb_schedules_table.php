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
        Schema::create('kb_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('kb_method_id')->nullable()->constrained('kb_methods')->nullOnDelete();
            $table->string('title'); // e.g. 'Suntik KB 3 Bulan', 'Minum Pil KB Harian', 'Kontrol IUD Tahun Ke-1'
            $table->string('reminder_type'); // 'injection', 'pill', 'control', 'replacement', 'consultation'
            $table->date('schedule_date');
            $table->time('schedule_time')->nullable();
            $table->string('frequency')->default('once'); // 'once', 'daily', 'monthly', 'quarterly', 'yearly'
            $table->text('notes')->nullable();
            $table->boolean('is_completed')->default(false);
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kb_schedules');
    }
};
