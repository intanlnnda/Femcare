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
        Schema::create('quiz_questions', function (Blueprint $table) {
            $table->id();
            $table->string('category')->default('Umum'); // 'Mitos & Fakta', 'Jenis KB', 'Efek Samping', 'Ibu Menyusui'
            $table->text('question');
            $table->json('options'); // ['Pilihan A', 'Pilihan B', 'Pilihan C', 'Pilihan D']
            $table->integer('correct_index'); // 0, 1, 2, 3
            $table->text('explanation'); // Penjelasan edukatif dari dokter/bidan
            $table->integer('points')->default(10);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quiz_questions');
    }
};
