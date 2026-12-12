<?php

namespace App\Http\Controllers;

use App\Models\KbMethod;
use App\Models\KbSchedule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    /**
     * Display the interactive KB schedule calendar, daily agenda, and reminders.
     */
    public function index(): View
    {
        $userId = Auth::id();

        $upcomingSchedules = KbSchedule::where('user_id', $userId)
            ->where('is_completed', false)
            ->orderBy('schedule_date')
            ->orderBy('schedule_time')
            ->with('kbMethod')
            ->get();

        $completedSchedules = KbSchedule::where('user_id', $userId)
            ->where('is_completed', true)
            ->orderByDesc('completed_at')
            ->with('kbMethod')
            ->take(10)
            ->get();

        $methods = KbMethod::where('is_active', true)->orderBy('name')->get();

        $dueSoonCount = $upcomingSchedules
            ->filter(fn (KbSchedule $schedule): bool => $schedule->schedule_date->toDateString() <= now()->addDays(7)->toDateString())
            ->count();

        $todaySchedules = $upcomingSchedules
            ->filter(fn (KbSchedule $schedule): bool => $schedule->schedule_date->isToday())
            ->values();

        $calendarEvents = $upcomingSchedules->map(fn (KbSchedule $schedule): array => [
            'id' => $schedule->id,
            'title' => $schedule->title,
            'reminder_type' => $schedule->reminder_type,
            'date' => $schedule->schedule_date->toDateString(),
            'time' => $schedule->schedule_time ? substr((string) $schedule->schedule_time, 0, 5) : '09:00',
            'frequency' => $schedule->frequency,
            'method_name' => $schedule->kbMethod?->name,
            'notes' => $schedule->notes,
        ])->values();

        return view('schedules.index', compact(
            'upcomingSchedules',
            'completedSchedules',
            'todaySchedules',
            'calendarEvents',
            'methods',
            'dueSoonCount'
        ));
    }

    /**
     * Store a new KB schedule / reminder for the authenticated user.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'kb_method_id' => ['nullable', 'exists:kb_methods,id'],
            'reminder_type' => ['required', 'string', 'max:50'],
            'schedule_date' => ['required', 'date', 'after_or_equal:today'],
            'schedule_time' => ['nullable', 'string', 'max:30'],
            'frequency' => ['required', 'string', 'max:30'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ], [
            'title.required' => 'Nama jadwal wajib diisi.',
            'schedule_date.required' => 'Tanggal jadwal wajib dipilih.',
            'schedule_date.after_or_equal' => 'Tanggal jadwal minimal hari ini atau ke depan.',
            'frequency.required' => 'Frekuensi pengulangan wajib dipilih.',
        ]);

        KbSchedule::create([
            'user_id' => Auth::id(),
            'kb_method_id' => $validated['kb_method_id'] ?? null,
            'title' => $validated['title'],
            'reminder_type' => $validated['reminder_type'],
            'schedule_date' => $validated['schedule_date'],
            'schedule_time' => $this->normalizeScheduleTime($validated['schedule_time'] ?? null),
            'frequency' => $validated['frequency'],
            'notes' => $validated['notes'] ?? null,
            'is_completed' => false,
        ]);

        return redirect()->route('schedules.index')->with('success', 'Jadwal pengingat KB berhasil ditambahkan!');
    }

    /**
     * Toggle completed/active status of a schedule item.
     */
    public function toggle(Request $request, int $id): RedirectResponse
    {
        $schedule = $request->user()->kbSchedules()->findOrFail($id);
        $schedule->is_completed = ! $schedule->is_completed;
        $schedule->completed_at = $schedule->is_completed ? now() : null;
        $schedule->save();

        $msg = $schedule->is_completed
            ? 'Jadwal ditandai telah selesai. Pengingat berikutnya dapat diatur kembali.'
            : 'Jadwal diaktifkan kembali.';

        return back()->with('success', $msg);
    }

    /**
     * Postpone a schedule item by a given number of days.
     */
    public function snooze(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'days' => ['nullable', 'integer', 'min:1', 'max:30'],
        ]);
        $days = $validated['days'] ?? 3;
        $schedule = $request->user()->kbSchedules()->findOrFail($id);
        $schedule->schedule_date = now()->addDays($days)->toDateString();
        $schedule->save();

        return back()->with('info', "Jadwal berhasil ditunda sebanyak {$days} hari ke depan.");
    }

    /**
     * Delete a user schedule item.
     */
    public function destroy(Request $request, int $id): RedirectResponse
    {
        $schedule = $request->user()->kbSchedules()->findOrFail($id);
        $schedule->delete();

        return back()->with('success', 'Jadwal pengingat berhasil dihapus.');
    }

    /**
     * Normalize user-supplied time strings (e.g. "09.00 WIB", "09:00", "09:00:00") into HH:MM:SS.
     */
    private function normalizeScheduleTime(?string $rawTime): string
    {
        if ($rawTime === null || trim($rawTime) === '') {
            return '09:00:00';
        }

        $cleaned = str_replace('.', ':', trim($rawTime));
        if (preg_match('/(\d{1,2}):(\d{2})(?::(\d{2}))?/', $cleaned, $matches) === 1) {
            $hour = min(23, max(0, (int) $matches[1]));
            $minute = min(59, max(0, (int) $matches[2]));
            $second = isset($matches[3]) ? min(59, max(0, (int) $matches[3])) : 0;

            return sprintf('%02d:%02d:%02d', $hour, $minute, $second);
        }

        return '09:00:00';
    }
}
