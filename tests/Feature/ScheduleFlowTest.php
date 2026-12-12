<?php

namespace Tests\Feature;

use App\Models\KbSchedule;
use App\Models\User;
use Tests\TestCase;

class ScheduleFlowTest extends TestCase
{
    public function test_user_can_view_and_create_kb_schedule_with_formatted_time(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $page = $this->actingAs($user)->get('/jadwal-kb');
        $page->assertStatus(200);
        $page->assertSee('Tambah Jadwal');
        $page->assertSee('openScheduleForm');

        $targetDate = now()->addDays(5)->toDateString();

        $store = $this->actingAs($user)->post('/jadwal-kb', [
            'title' => 'Kontrol IUD Rutin',
            'reminder_type' => 'control',
            'schedule_date' => $targetDate,
            'schedule_time' => '09.30 WIB',
            'frequency' => 'once',
            'notes' => 'Bawa kartu kontrol klinik',
        ]);

        $store->assertRedirect(route('schedules.index'));
        $store->assertSessionHas('success');

        $schedule = KbSchedule::where('user_id', $user->id)
            ->where('title', 'Kontrol IUD Rutin')
            ->first();

        $this->assertNotNull($schedule);
        $this->assertSame('09:30:00', $schedule->schedule_time);

        $afterPage = $this->actingAs($user)->get('/jadwal-kb');
        $afterPage->assertStatus(200);
        $afterPage->assertSee('Kontrol IUD Rutin');
        $afterPage->assertSee('Bawa kartu kontrol klinik');

        // Clean up
        $schedule->delete();
    }

    public function test_user_can_toggle_snooze_and_delete_schedule(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $schedule = KbSchedule::create([
            'user_id' => $user->id,
            'title' => 'Suntik KB 3 Bulan Test',
            'reminder_type' => 'injection',
            'schedule_date' => now()->addDays(2)->toDateString(),
            'schedule_time' => '10:00:00',
            'frequency' => 'quarterly',
            'is_completed' => false,
        ]);

        // Snooze +3 days
        $snooze = $this->actingAs($user)->post(route('schedules.snooze', $schedule->id), ['days' => 3]);
        $snooze->assertRedirect();
        $this->assertSame(now()->addDays(3)->toDateString(), $schedule->fresh()->schedule_date->toDateString());

        // Toggle completed
        $toggle = $this->actingAs($user)->post(route('schedules.toggle', $schedule->id));
        $toggle->assertRedirect();
        $this->assertTrue($schedule->fresh()->is_completed);

        // Delete
        $delete = $this->actingAs($user)->delete(route('schedules.destroy', $schedule->id));
        $delete->assertRedirect();
        $this->assertNull(KbSchedule::find($schedule->id));
    }
}
