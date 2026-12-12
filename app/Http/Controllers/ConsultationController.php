<?php

namespace App\Http\Controllers;

use App\Models\AssessmentResult;
use App\Models\ConsultationBooking;
use App\Models\Expert;
use App\Models\KbHistory;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ConsultationController extends Controller
{
    // =========================================================================
    // 1. PORTAL DOKTER / BIDAN (DASHBOARD, JADWAL, BOOKING, PASIEN & VALIDASI)
    // =========================================================================

    /**
     * Display the medical expert dashboard overview.
     */
    public function expertDashboard(Request $request): View
    {
        $expert = Auth::user()->expert;
        $filters = $request->validate([
            'status' => ['nullable', Rule::in(['all', 'pending', 'confirmed', 'completed', 'cancelled'])],
            'period' => ['nullable', Rule::in(['today', 'upcoming', 'history', 'all'])],
        ]);

        if ($expert) {
            $period = $filters['period'] ?? 'today';
            $status = $filters['status'] ?? 'all';
            $bookingQuery = $this->applyExpertBookingFilters(
                $expert->consultationBookings()->getQuery()->with('user'),
                $period,
                $status,
            );
            $bookings = $bookingQuery
                ->orderBy('booking_date')
                ->orderBy('booking_time')
                ->paginate(10)
                ->withQueryString();

            $stats = [
                'today' => $expert->consultationBookings()
                    ->whereDate('booking_date', today())
                    ->where('status', '!=', 'cancelled')
                    ->count(),
                'assigned' => $expert->consultationBookings()
                    ->whereBetween('booking_date', [today(), today()->addDays(7)])
                    ->whereIn('status', ['pending', 'confirmed'])
                    ->count(),
                'patients' => $expert->consultationBookings()
                    ->distinct('patient_phone')
                    ->count('patient_phone'),
                'reviews' => KbHistory::whereIn('user_id', $this->expertPatientUserIds($expert))
                    ->where('review_status', 'pending')
                    ->count(),
            ];
            $pendingBookings = $expert->consultationBookings()
                ->with('user')
                ->whereIn('status', ['pending', 'confirmed'])
                ->whereDate('booking_date', '>=', today())
                ->orderBy('booking_date')
                ->orderBy('booking_time')
                ->take(4)
                ->get();
        } else {
            $bookings = ConsultationBooking::query()->whereKey([])->paginate(10);
            $stats = [
                'today' => 0,
                'assigned' => 0,
                'patients' => 0,
                'reviews' => 0,
            ];
            $pendingBookings = collect();
        }

        return view('expert.dashboard', compact('expert', 'bookings', 'pendingBookings', 'stats'));
    }

    /**
     * Display the expert practice schedule calendar and daily time slots.
     */
    public function expertSchedule(Request $request): View
    {
        $expert = $request->user()->expert;
        abort_unless($expert, 404);

        $filters = $request->validate([
            'month' => ['nullable', 'date_format:Y-m'],
            'date' => ['nullable', 'date_format:Y-m-d'],
        ]);
        $monthStart = CarbonImmutable::parse(($filters['month'] ?? today()->format('Y-m')).'-01')->startOfMonth();
        $gridStart = $monthStart->startOfWeek(CarbonImmutable::MONDAY);
        $gridEnd = $monthStart->endOfMonth()->endOfWeek(CarbonImmutable::SUNDAY);
        $selectedDate = isset($filters['date'])
            ? CarbonImmutable::parse($filters['date'])
            : ($monthStart->isSameMonth(today()) ? today() : $monthStart);
        $calendarBookings = $expert->consultationBookings()
            ->with('user')
            ->whereBetween('booking_date', [$gridStart->toDateString(), $gridEnd->toDateString()])
            ->where('status', '!=', 'cancelled')
            ->orderBy('booking_date')
            ->orderBy('booking_time')
            ->get()
            ->groupBy(fn (ConsultationBooking $booking): string => $booking->booking_date->toDateString());
        $unavailableDates = $expert->unavailable_dates ?? [];
        $practiceWeekdays = $this->practiceWeekdays($expert->schedule_days);
        $days = [];

        for ($date = $gridStart; $date->lte($gridEnd); $date = $date->addDay()) {
            $dayBookings = $calendarBookings->get($date->toDateString(), collect());
            $days[] = [
                'date' => $date,
                'isCurrentMonth' => $date->month === $monthStart->month,
                'isSelected' => $date->isSameDay($selectedDate),
                'bookingCount' => $dayBookings->count(),
                'isPracticeDay' => in_array($date->dayOfWeekIso, $practiceWeekdays, true),
                'isUnavailable' => in_array($date->toDateString(), $unavailableDates, true),
            ];
        }

        $selectedBookings = $calendarBookings->get($selectedDate->toDateString(), collect());
        $bookingsByStartTime = $selectedBookings->keyBy(function (ConsultationBooking $booking): string {
            preg_match('/^(\d{1,2}:\d{2})/', $booking->booking_time, $matches);

            return isset($matches[1]) ? str_pad($matches[1], 5, '0', STR_PAD_LEFT) : $booking->booking_time;
        });
        $slotDuration = max(1, (int) $expert->slot_duration_minutes);
        $slotStart = CarbonImmutable::parse($selectedDate->toDateString().' '.$expert->schedule_start_time);
        $scheduleEnd = CarbonImmutable::parse($selectedDate->toDateString().' '.$expert->schedule_end_time);
        $slots = [];

        while ($slotStart->addMinutes($slotDuration)->lte($scheduleEnd)) {
            $slotEnd = $slotStart->addMinutes($slotDuration);
            $booking = $bookingsByStartTime->get($slotStart->format('H:i'));
            $isPast = $slotStart->lt(now());
            $isUnavailable = in_array($selectedDate->toDateString(), $unavailableDates, true)
                || ! in_array($selectedDate->dayOfWeekIso, $practiceWeekdays, true);
            $slots[] = [
                'start' => $slotStart,
                'end' => $slotEnd,
                'booking' => $booking,
                'status' => $booking?->status
                    ?? ($isUnavailable || $isPast ? 'unavailable' : 'available'),
            ];
            $slotStart = $slotEnd;
        }

        return view('expert.schedule', compact(
            'expert',
            'monthStart',
            'selectedDate',
            'days',
            'selectedBookings',
            'slots',
        ));
    }

    public function updateExpertAvailability(Request $request): RedirectResponse
    {
        $expert = $request->user()->expert;
        abort_unless($expert, 404);

        $validated = $request->validate([
            'schedule_days' => ['required', 'string', 'max:150'],
            'schedule_start_time' => ['required', 'date_format:H:i'],
            'schedule_end_time' => ['required', 'date_format:H:i', 'after:schedule_start_time'],
            'slot_duration_minutes' => ['required', 'integer', Rule::in([15, 20, 30, 45, 60])],
            'unavailable_dates' => ['nullable', 'array'],
            'unavailable_dates.*' => ['date_format:Y-m-d'],
            'add_unavailable_date' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:today'],
            'month' => ['nullable', 'date_format:Y-m'],
            'date' => ['nullable', 'date_format:Y-m-d'],
        ]);

        $unavailableDates = array_values(array_unique([
            ...($validated['unavailable_dates'] ?? []),
            ...(! empty($validated['add_unavailable_date']) ? [$validated['add_unavailable_date']] : []),
        ]));
        sort($unavailableDates);

        $expert->update([
            'schedule_days' => $validated['schedule_days'],
            'schedule_start_time' => $validated['schedule_start_time'],
            'schedule_end_time' => $validated['schedule_end_time'],
            'slot_duration_minutes' => $validated['slot_duration_minutes'],
            'available_hours' => $validated['schedule_start_time'].' - '.$validated['schedule_end_time'].' WIB',
            'unavailable_dates' => $unavailableDates,
        ]);

        $scheduleUrl = route('expert.schedule', array_filter([
            'month' => $validated['month'] ?? null,
            'date' => $validated['date'] ?? null,
        ]));

        return redirect()->to($scheduleUrl.'#availability')
            ->with('success', 'Jadwal praktik berhasil diperbarui.');
    }

    /**
     * List and filter assigned consultation bookings for the current expert.
     */
    public function expertBookings(Request $request): View
    {
        $expert = $request->user()->expert;
        abort_unless($expert, 404);

        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(['all', 'pending', 'confirmed', 'completed', 'cancelled'])],
            'period' => ['nullable', Rule::in(['upcoming', 'history', 'all'])],
            'selected' => ['nullable', 'integer', 'min:1'],
            'date' => ['nullable', 'date_format:Y-m-d'],
        ]);
        $status = $filters['status'] ?? 'all';
        $period = $filters['period'] ?? (in_array($status, ['completed', 'cancelled'], true) ? 'history' : 'upcoming');
        if ($period === 'upcoming' && in_array($status, ['completed', 'cancelled'], true)) {
            $period = 'history';
        }

        $bookingsQuery = $this->applyExpertBookingFilters(
            $expert->consultationBookings()->getQuery()->with('user'),
            $period,
            $status,
        );

        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $bookingsQuery->where(function (Builder $query) use ($search): void {
                $query->where('booking_code', 'like', "%{$search}%")
                    ->orWhere('patient_name', 'like', "%{$search}%")
                    ->orWhere('patient_phone', 'like', "%{$search}%");
            });
        }

        $bookings = $bookingsQuery
            ->orderByDesc('booking_date')
            ->orderBy('booking_time')
            ->paginate(12)
            ->withQueryString();

        $statusCounts = [
            'all' => $expert->consultationBookings()->count(),
            'pending' => $expert->consultationBookings()->where('status', 'pending')->count(),
            'confirmed' => $expert->consultationBookings()->where('status', 'confirmed')->count(),
            'completed' => $expert->consultationBookings()->where('status', 'completed')->count(),
            'cancelled' => $expert->consultationBookings()->where('status', 'cancelled')->count(),
        ];
        $selectedBooking = null;
        if (isset($filters['selected'])) {
            $selectedBooking = $expert->consultationBookings()
                ->with('user')
                ->find($filters['selected']);
        }
        $selectedBooking ??= $bookings->first();
        $weekStart = CarbonImmutable::parse($filters['date'] ?? $selectedBooking?->booking_date?->toDateString() ?? today()->toDateString())
            ->startOfWeek(CarbonImmutable::MONDAY);
        $weekEnd = $weekStart->endOfWeek(CarbonImmutable::SUNDAY);
        $weekBookings = $expert->consultationBookings()
            ->whereBetween('booking_date', [$weekStart->toDateString(), $weekEnd->toDateString()])
            ->where('status', '!=', 'cancelled')
            ->orderBy('booking_date')
            ->orderBy('booking_time')
            ->get()
            ->groupBy(fn (ConsultationBooking $booking): string => $booking->booking_date->toDateString());
        $weekDays = [];

        for ($date = $weekStart; $date->lte($weekEnd); $date = $date->addDay()) {
            $weekDays[] = [
                'date' => $date,
                'bookings' => $weekBookings->get($date->toDateString(), collect()),
            ];
        }

        return view('expert.bookings.index', compact('expert', 'bookings', 'statusCounts', 'selectedBooking', 'weekDays', 'period', 'status'));
    }

    public function expertConsultations(Request $request): View|RedirectResponse
    {
        $expert = $request->user()->expert;
        abort_unless($expert, 404);

        $booking = $expert->consultationBookings()
            ->whereIn('status', ['pending', 'confirmed'])
            ->whereDate('booking_date', '>=', today())
            ->orderBy('booking_date')
            ->orderBy('booking_time')
            ->first()
            ?? $expert->consultationBookings()
                ->orderByDesc('booking_date')
                ->orderByDesc('id')
                ->first();

        if (! $booking) {
            return view('expert.bookings.show', [
                'expert' => $expert,
                'booking' => null,
            ]);
        }

        return redirect()->route('expert.bookings.show', $booking);
    }

    public function expertBooking(Request $request, ConsultationBooking $booking): View
    {
        $expert = $request->user()->expert;
        abort_unless($expert && $booking->expert_id === $expert->id, 404);

        $booking->load('user');

        return view('expert.bookings.show', compact('expert', 'booking'));
    }

    /**
     * List active patients assigned to the medical expert along with consultation history.
     */
    public function expertPatients(Request $request): View
    {
        $expert = $request->user()->expert;
        abort_unless($expert, 404);

        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'selected' => ['nullable', 'integer', 'min:1'],
        ]);
        $latestBookingIds = $expert->consultationBookings()
            ->selectRaw('MAX(id)')
            ->groupBy('patient_phone');
        $consultationCount = DB::table('consultation_bookings as patient_bookings')
            ->selectRaw('COUNT(*)')
            ->where('patient_bookings.expert_id', $expert->id)
            ->whereColumn('patient_bookings.patient_phone', 'consultation_bookings.patient_phone');
        $completedCount = DB::table('consultation_bookings as patient_completed')
            ->selectRaw('COUNT(*)')
            ->where('patient_completed.expert_id', $expert->id)
            ->where('patient_completed.status', 'completed')
            ->whereColumn('patient_completed.patient_phone', 'consultation_bookings.patient_phone');
        $lastBookingDate = $expert->consultationBookings()
            ->select('booking_date')
            ->whereColumn('patient_phone', 'consultation_bookings.patient_phone')
            ->orderByDesc('booking_date')
            ->orderByDesc('id')
            ->limit(1);
        $nextBookingDate = $expert->consultationBookings()
            ->select('booking_date')
            ->whereColumn('patient_phone', 'consultation_bookings.patient_phone')
            ->whereDate('booking_date', '>=', today())
            ->whereIn('status', ['pending', 'confirmed'])
            ->orderBy('booking_date')
            ->orderBy('booking_time')
            ->limit(1);
        $nextBookingTime = $expert->consultationBookings()
            ->select('booking_time')
            ->whereColumn('patient_phone', 'consultation_bookings.patient_phone')
            ->whereDate('booking_date', '>=', today())
            ->whereIn('status', ['pending', 'confirmed'])
            ->orderBy('booking_date')
            ->orderBy('booking_time')
            ->limit(1);
        $patientsQuery = $expert->consultationBookings()
            ->whereIn('id', $latestBookingIds)
            ->select(['id', 'booking_code', 'patient_phone', 'patient_name', 'consultation_type', 'status', 'doctor_diagnosis', 'doctor_prescription'])
            ->selectSub($lastBookingDate, 'last_booking_date')
            ->selectSub($consultationCount, 'consultation_count')
            ->selectSub($completedCount, 'completed_count')
            ->selectSub($nextBookingDate, 'next_booking_date')
            ->selectSub($nextBookingTime, 'next_booking_time');

        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $patientsQuery->where(function (Builder $query) use ($search): void {
                $query->where('patient_name', 'like', "%{$search}%")
                    ->orWhere('patient_phone', 'like', "%{$search}%");
            });
        }

        $patients = $patientsQuery
            ->orderByDesc('last_booking_date')
            ->paginate(15)
            ->withQueryString();
        $selectedBooking = null;
        $patientHistory = collect();

        if (isset($filters['selected'])) {
            $selectedBooking = $expert->consultationBookings()
                ->find($filters['selected']);
        }
        $selectedBooking ??= $patients->first()
            ? $expert->consultationBookings()->find($patients->first()->id)
            : null;

        if ($selectedBooking) {
            $patientHistory = $expert->consultationBookings()
                ->where('patient_phone', $selectedBooking->patient_phone)
                ->orderByDesc('booking_date')
                ->orderByDesc('id')
                ->take(10)
                ->get();
        }

        $completedConsultations = $expert->consultationBookings()
            ->where('status', 'completed')
            ->orderByDesc('booking_date')
            ->orderByDesc('updated_at')
            ->take(10)
            ->get();

        return view('expert.patients.index', compact('expert', 'patients', 'selectedBooking', 'patientHistory', 'completedConsultations'));
    }

    /**
     * Display patient medical KB records awaiting clinical review.
     */
    public function expertMedicalRecordReviews(Request $request): View
    {
        $expert = $request->user()->expert;
        abort_unless($expert, 404);

        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(['all', 'pending', 'reviewed', 'follow_up'])],
        ]);
        $recordsQuery = KbHistory::query()
            ->with(['user', 'reviewer'])
            ->whereIn('user_id', $this->expertPatientUserIds($expert));

        if (($filters['status'] ?? 'pending') !== 'all') {
            $recordsQuery->where('review_status', $filters['status'] ?? 'pending');
        }

        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $recordsQuery->where(function (Builder $query) use ($search): void {
                $query->where('method_name', 'like', "%{$search}%")
                    ->orWhereHas('user', function (Builder $patientQuery) use ($search): void {
                        $patientQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%");
                    });
            });
        }

        $records = $recordsQuery
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();
        $pendingCount = KbHistory::whereIn('user_id', $this->expertPatientUserIds($expert))
            ->where('review_status', 'pending')
            ->count();

        return view('expert.medical-records.index', compact('expert', 'records', 'pendingCount'));
    }

    public function updateExpertMedicalRecordReview(Request $request, KbHistory $history): RedirectResponse
    {
        $expert = $request->user()->expert;
        abort_unless(
            $expert
                && $history->user_id
                && $expert->consultationBookings()->where('user_id', $history->user_id)->exists(),
            404,
        );

        $validated = $request->validate([
            'review_status' => ['required', Rule::in(['reviewed', 'follow_up'])],
            'review_notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $history->update([
            ...$validated,
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ]);

        return redirect()->route('expert.medical-records', ['status' => $validated['review_status']])
            ->with('success', 'Tinjauan riwayat pasien berhasil disimpan.');
    }

    public function updateExpertProfile(Request $request): RedirectResponse
    {
        $expert = $request->user()->expert;
        abort_unless($expert, 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'title' => ['required', 'string', 'max:150'],
            'role_type' => ['required', 'string', 'max:100'],
            'sip_number' => ['nullable', 'string', 'max:100'],
            'clinic_name' => ['required', 'string', 'max:150'],
            'location' => ['required', 'string', 'max:150'],
            'experience_years' => ['required', 'integer', 'min:0', 'max:80'],
            'consultation_fee' => ['required', 'integer', 'min:0'],
            'bio' => ['nullable', 'string'],
            'schedule_days' => ['required', 'string', 'max:150'],
            'available_hours' => ['required', 'string', 'max:100'],
        ]);

        DB::transaction(function () use ($expert, $validated): void {
            $expert->update($validated);
            $expert->user?->update(['name' => $validated['name']]);
        });

        return redirect()->to(route('expert.dashboard').'#practice-profile')
            ->with('success', 'Profil praktik berhasil diperbarui.');
    }

    public function updateExpertBooking(Request $request, ConsultationBooking $booking): RedirectResponse
    {
        $expert = $request->user()->expert;
        abort_unless($expert && $booking->expert_id === $expert->id, 404);

        $validated = $request->validate([
            'status' => ['required', Rule::in(['pending', 'confirmed', 'completed', 'cancelled'])],
            'test_result_summary' => ['sometimes', 'nullable', 'string', 'max:5000'],
            'doctor_diagnosis' => ['sometimes', 'nullable', 'string', 'max:5000'],
            'doctor_prescription' => ['sometimes', 'nullable', 'string', 'max:5000'],
            'return_to' => ['nullable', Rule::in(['dashboard', 'detail', 'bookings', 'patients'])],
            'period' => ['nullable', Rule::in(['upcoming', 'history', 'all'])],
            'filter_status' => ['nullable', Rule::in(['all', 'pending', 'confirmed', 'completed', 'cancelled'])],
            'search' => ['nullable', 'string', 'max:100'],
            'selected' => ['nullable', 'integer', 'min:1'],
        ]);

        $allowedStatuses = $booking->status === $validated['status']
            ? ['pending', 'confirmed', 'completed', 'cancelled']
            : match ($booking->status) {
                'pending' => ['confirmed', 'completed', 'cancelled'],
                'confirmed' => ['completed', 'cancelled'],
                default => [],
            };

        if (! in_array($validated['status'], $allowedStatuses, true)) {
            return back()->withErrors(['status' => 'Status konsultasi tidak dapat diubah ke pilihan tersebut.']);
        }

        $updates = [];
        if ($booking->status !== $validated['status']) {
            $updates['status'] = $validated['status'];
        }
        foreach (['test_result_summary', 'doctor_diagnosis', 'doctor_prescription'] as $field) {
            if ($request->exists($field)) {
                $updates[$field] = $validated[$field] ?? null;
            }
        }

        if ($updates !== []) {
            $booking->update($updates);
        }

        $returnTo = $validated['return_to'] ?? 'dashboard';
        $statusMessage = match ($updates['status'] ?? null) {
            'confirmed' => 'Jadwal konsultasi '.$booking->patient_name.' berhasil dikonfirmasi.',
            'completed' => 'Konsultasi '.$booking->patient_name.' ditandai selesai ditangani dan masuk ke riwayat.',
            'cancelled' => 'Konsultasi '.$booking->patient_name.' telah dibatalkan.',
            default => 'Status konsultasi berhasil diperbarui.',
        };

        if ($returnTo === 'detail') {
            $message = match ($updates['status'] ?? null) {
                'confirmed' => 'Jadwal konsultasi berhasil dikonfirmasi.',
                'completed' => 'Catatan konsultasi berhasil difinalisasi.',
                default => 'Catatan konsultasi berhasil disimpan.',
            };

            return redirect()->route('expert.bookings.show', $booking)
                ->with('success', $message);
        }

        if ($returnTo === 'bookings') {
            $query = array_filter([
                'period' => $validated['period'] ?? null,
                'status' => $validated['filter_status'] ?? null,
                'search' => $validated['search'] ?? null,
                'selected' => $validated['selected'] ?? null,
            ]);

            return redirect()->route('expert.bookings', $query)
                ->with('success', $statusMessage);
        }

        if ($returnTo === 'patients') {
            $query = array_filter([
                'search' => $validated['search'] ?? null,
                'selected' => $validated['selected'] ?? $booking->id,
            ]);

            return redirect()->to(route('expert.patients', $query).'#patient-history')
                ->with('success', $statusMessage);
        }

        return redirect()->route('expert.dashboard')->with('success', 'Status konsultasi berhasil diperbarui.');
    }

    // =========================================================================
    // 2. PRIVATE HELPERS PORTAL TENAGA MEDIS
    // =========================================================================

    private function applyExpertBookingFilters(Builder $query, string $period, string $status): Builder
    {
        if ($period === 'today') {
            $query->whereDate('booking_date', today())
                ->where('status', '!=', 'cancelled');
        } elseif ($period === 'upcoming') {
            $query->whereDate('booking_date', '>=', today())
                ->whereIn('status', ['pending', 'confirmed']);
        } elseif ($period === 'history') {
            $query->where(function (Builder $bookingQuery): void {
                $bookingQuery->whereDate('booking_date', '<', today())
                    ->orWhereIn('status', ['completed', 'cancelled']);
            });
        }

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        return $query;
    }

    private function expertPatientUserIds(Expert $expert): HasMany
    {
        return $expert->consultationBookings()
            ->whereNotNull('user_id')
            ->select('user_id')
            ->distinct();
    }

    /**
     * @return array<int, int>
     */
    private function practiceWeekdays(string $scheduleDays): array
    {
        $weekdayNumbers = [
            'senin' => 1,
            'selasa' => 2,
            'rabu' => 3,
            'kamis' => 4,
            'jumat' => 5,
            'sabtu' => 6,
            'minggu' => 7,
        ];
        $weekdays = [];

        foreach (explode(',', mb_strtolower($scheduleDays)) as $dayGroup) {
            $range = preg_split('/\s*-\s*/u', trim($dayGroup));
            $start = $weekdayNumbers[trim($range[0] ?? '')] ?? null;
            $end = $weekdayNumbers[trim($range[1] ?? '')] ?? null;

            if ($start !== null && $end !== null) {
                for ($day = $start; $day <= $end; $day++) {
                    $weekdays[] = $day;
                }

                continue;
            }

            if ($start !== null) {
                $weekdays[] = $start;
            }
        }

        return array_values(array_unique($weekdays));
    }

    // =========================================================================
    // 3. KONSULTASI & BOOKING PASIEN (PUBLIK & MEMBER)
    // =========================================================================

    /**
     * List active doctors and midwives for patient consultation booking.
     */
    public function index(Request $request)
    {
        $query = Expert::where('is_active', true);

        if ($request->filled('role_type') && $request->role_type !== 'all') {
            $query->where('role_type', $request->role_type);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('title', 'like', "%{$search}%")
                    ->orWhere('clinic_name', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%");
            });
        }

        $experts = $query->orderBy('rating', 'desc')->get();

        $latestAssessment = null;
        if (Auth::check()) {
            $latestAssessment = AssessmentResult::where('user_id', Auth::id())
                ->latest()
                ->first();
        }

        return view('consultation.index', compact('experts', 'latestAssessment'));
    }

    public function show(int $id)
    {
        $expert = Expert::where('is_active', true)->findOrFail($id);
        $latestAssessment = null;

        if (Auth::check()) {
            $latestAssessment = AssessmentResult::where('user_id', Auth::id())
                ->latest()
                ->first();
        }

        return view('consultation.show', compact('expert', 'latestAssessment'));
    }

    public function book(Request $request)
    {
        $validated = $request->validate([
            'expert_id' => 'required|exists:experts,id',
            'patient_name' => 'required|string|max:100',
            'patient_phone' => 'required|string|max:20',
            'patient_email' => 'nullable|email|max:100',
            'patient_age' => 'nullable|integer|min:15|max:65',
            'booking_date' => 'required|date|after_or_equal:today',
            'booking_time' => 'required|string',
            'consultation_type' => 'required|string|in:online,offline',
            'patient_notes' => 'nullable|string',
            'test_result_summary' => 'nullable|string',
        ]);

        $bookingCode = 'FMC-'.strtoupper(substr(uniqid(), -6));

        $booking = ConsultationBooking::create([
            'user_id' => Auth::check() && Auth::user()->role === 'user' ? Auth::id() : null,
            'expert_id' => $validated['expert_id'],
            'booking_code' => $bookingCode,
            'patient_name' => $validated['patient_name'],
            'patient_phone' => $validated['patient_phone'],
            'patient_email' => $validated['patient_email'] ?? (Auth::user()?->email ?? null),
            'patient_age' => $validated['patient_age'] ?? null,
            'booking_date' => $validated['booking_date'],
            'booking_time' => $validated['booking_time'],
            'consultation_type' => $validated['consultation_type'],
            'status' => 'confirmed', // Auto-confirm in demo mode
            'patient_notes' => $validated['patient_notes'] ?? null,
            'test_result_summary' => $validated['test_result_summary'] ?? null,
        ]);
        $request->session()->put('latest_consultation_booking_id', $booking->id);

        return redirect()->route('consultation.success', $booking->id)
            ->with('success', 'Pendaftaran konsultasi berhasil dikonfirmasi!');
    }

    public function success(Request $request, int $id)
    {
        $booking = ConsultationBooking::with(['expert', 'user'])->findOrFail($id);
        $isBookingOwner = $booking->user_id !== null && $request->user()?->id === $booking->user_id;
        $isLatestGuestBooking = $request->session()->get('latest_consultation_booking_id') === $booking->id;
        abort_unless($isBookingOwner || $isLatestGuestBooking || Auth::check(), 404);

        return view('consultation.success', compact('booking'));
    }

    public function chat(Request $request, ?int $id = null): View
    {
        $userId = Auth::id();
        $booking = null;

        if ($id) {
            $booking = ConsultationBooking::with(['expert', 'user'])->find($id);
        }

        if (! $booking && $userId) {
            $booking = ConsultationBooking::with(['expert', 'user'])
                ->where('user_id', $userId)
                ->latest()
                ->first();
        }

        if (! $booking) {
            $expert = Expert::where('is_active', true)->first();
            $booking = new ConsultationBooking([
                'booking_code' => 'FC-140425-001',
                'booking_date' => '2025-04-14',
                'booking_time' => '09.00 WIB',
                'consultation_type' => 'online',
                'patient_name' => Auth::user()?->name ?? 'Michel',
                'patient_notes' => 'Pilihan Implan & IUD',
                'status' => 'confirmed',
            ]);
            $booking->expert = $expert;
        }

        return view('consultation.chat', compact('booking'));
    }

    public function myBookings()
    {
        $userId = Auth::id();

        $bookings = ConsultationBooking::where('user_id', $userId)
            ->with('expert')
            ->orderBy('booking_date', 'desc')
            ->get();

        return view('consultation.my-bookings', compact('bookings'));
    }
}
