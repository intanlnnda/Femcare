<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('experts', function (Blueprint $table) {
            $table->time('schedule_start_time')->default('09:00:00')->after('available_hours');
            $table->time('schedule_end_time')->default('15:30:00')->after('schedule_start_time');
            $table->unsignedSmallInteger('slot_duration_minutes')->default(30)->after('schedule_end_time');
            $table->json('unavailable_dates')->nullable()->after('slot_duration_minutes');
        });

        foreach (DB::table('experts')->select(['id', 'available_hours'])->orderBy('id')->get() as $expert) {
            preg_match('/(\d{1,2}:\d{2})\s*-\s*(\d{1,2}:\d{2})/', (string) $expert->available_hours, $matches);

            DB::table('experts')
                ->where('id', $expert->id)
                ->update([
                    'schedule_start_time' => isset($matches[1]) ? sprintf('%02d:%s:00', (int) substr($matches[1], 0, 2), substr($matches[1], 3, 2)) : '09:00:00',
                    'schedule_end_time' => isset($matches[2]) ? sprintf('%02d:%s:00', (int) substr($matches[2], 0, 2), substr($matches[2], 3, 2)) : '15:30:00',
                ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('experts', function (Blueprint $table) {
            $table->dropColumn([
                'schedule_start_time',
                'schedule_end_time',
                'slot_duration_minutes',
                'unavailable_dates',
            ]);
        });
    }
};
