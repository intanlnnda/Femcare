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
        Schema::create('assessment_questions', function (Blueprint $table) {
            $table->id();
            $table->string('code')->index();
            $table->unsignedInteger('step_order')->default(1)->index();
            $table->string('question');
            $table->text('description')->nullable();
            $table->string('input_type', 20)->default('radio'); // radio, checkbox
            $table->boolean('is_required')->default(true);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('assessment_options', function (Blueprint $table) {
            $table->id();
            $table->foreignId('question_id')->constrained('assessment_questions')->cascadeOnDelete();
            $table->string('label');
            $table->string('value');
            $table->text('hint')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('assessment_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('option_id')->constrained('assessment_options')->cascadeOnDelete();
            $table->string('target_type', 40)->default('category'); // category, method, breastfeeding_safe, hormonal, non_hormonal, all
            $table->string('target_value', 100)->nullable();
            $table->foreignId('kb_method_id')->nullable()->constrained('kb_methods')->nullOnDelete();
            $table->integer('score_impact')->default(0);
            $table->text('explanation')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assessment_rules');
        Schema::dropIfExists('assessment_options');
        Schema::dropIfExists('assessment_questions');
    }
};
