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
        Schema::create('kb_methods', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('category'); // 'IUD / AKDR', 'Implan / Susuk', 'Suntik KB', 'Pil KB', 'Kondom', 'Kontrasepsi Mantap', 'Metode Alami'
            $table->boolean('is_hormonal')->default(false);
            $table->string('duration_label'); // e.g. '3 - 8 Tahun', '3 Bulan', 'Setiap Hari'
            $table->string('effectiveness_rate'); // e.g. '99.5%'
            $table->boolean('breastfeeding_safe')->default(true);
            $table->text('short_summary');
            $table->text('how_it_works');
            $table->json('pros')->nullable();
            $table->json('cons')->nullable();
            $table->json('side_effects')->nullable();
            $table->json('suitability')->nullable(); // Siapa yang cocok & tidak cocok
            $table->json('myth_fact')->nullable(); // Mitos vs Fakta
            $table->string('icon_name')->default('shield-check');
            $table->string('image_url')->nullable();
            $table->boolean('is_popular')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kb_methods');
    }
};
