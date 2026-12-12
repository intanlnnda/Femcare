<?php

namespace App\Http\Controllers;

use App\Models\AssessmentOption;
use App\Models\AssessmentQuestion;
use App\Models\AssessmentResult;
use App\Models\AssessmentRule;
use App\Models\ConsultationBooking;
use App\Models\EducationArticle;
use App\Models\Expert;
use App\Models\KbMethod;
use App\Models\KbSchedule;
use App\Models\NotificationCampaign;
use App\Models\QuizAttempt;
use App\Models\QuizQuestion;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminController extends Controller
{
    // =========================================================================
    // 1. DASHBOARD, LAPORAN, STATISTIK & PENGATURAN SISTEM
    // =========================================================================

    /**
     * Display the executive Admin dashboard overview.
     */
    public function dashboard()
    {
        $stats = [
            'active_users' => User::where('role', 'user')->count(),
            'monthly_bookings' => ConsultationBooking::whereMonth('booking_date', now()->month)
                ->whereYear('booking_date', now()->year)
                ->count(),
            'active_articles' => EducationArticle::where('status', 'published')->count(),
            'verified_experts' => Expert::where('is_active', true)->count(),
        ];

        $consultationTrend = $this->consultationTrend();
        $pendingReviews = ConsultationBooking::with('expert')
            ->where('status', 'pending')
            ->latest()
            ->take(4)
            ->get();
        $recentActivities = collect()
            ->concat(ConsultationBooking::latest()->take(3)->get()->map(fn (ConsultationBooking $booking): array => [
                'title' => 'Booking '.$booking->booking_code,
                'description' => $booking->patient_name.' · '.ucfirst($booking->status),
                'occurred_at' => $booking->created_at,
                'icon' => 'calendar-check',
            ]))
            ->concat(User::where('role', 'user')->latest()->take(3)->get()->map(fn (User $user): array => [
                'title' => 'Pengguna baru',
                'description' => $user->name.' · '.$user->email,
                'occurred_at' => $user->created_at,
                'icon' => 'user-round-plus',
            ]))
            ->concat(AssessmentResult::with('user')->latest()->take(3)->get()->map(fn (AssessmentResult $result): array => [
                'title' => 'Tes Smart KB',
                'description' => $result->participant_name ?: $result->user?->name ?: 'Peserta anonim',
                'occurred_at' => $result->created_at,
                'icon' => 'brain',
            ]))
            ->sortByDesc('occurred_at')
            ->take(5)
            ->values();

        $trendDateRange = $this->trendDateRange();
        $trendPaths = $this->calculateTrendPaths($consultationTrend);

        return view('admin.dashboard', compact('stats', 'consultationTrend', 'pendingReviews', 'recentActivities', 'trendDateRange', 'trendPaths'));
    }

    // =========================================================================
    // 2. SMART KB & PERBANDINGAN METODE
    // =========================================================================

    /**
     * Display Smart KB test history and statistics.
     */
    public function smartKb()
    {
        $results = AssessmentResult::with('user')->latest()->paginate(12);
        $stats = [
            'total' => AssessmentResult::count(),
            'this_month' => AssessmentResult::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count(),
            'registered_users' => AssessmentResult::whereNotNull('user_id')->count(),
        ];

        return view('admin.smart-kb', compact('results', 'stats'));
    }

    public function comparison()
    {
        $methods = KbMethod::latest()->paginate(15);

        return view('admin.comparison', compact('methods'));
    }

    public function reports()
    {
        $stats = [
            'total_users' => User::where('role', 'user')->count(),
            'total_bookings' => ConsultationBooking::count(),
            'completed_bookings' => ConsultationBooking::where('status', 'completed')->count(),
            'total_methods' => KbMethod::where('is_active', true)->count(),
        ];
        $recentBookings = ConsultationBooking::with('expert')->latest()->take(10)->get();

        return view('admin.reports', compact('stats', 'recentBookings'));
    }

    public function statistics()
    {
        $stats = [
            'quiz_attempts' => QuizAttempt::count(),
            'assessment_results' => AssessmentResult::count(),
            'total_bookings' => ConsultationBooking::count(),
            'active_experts' => Expert::where('is_active', true)->count(),
        ];
        $consultationTrend = $this->consultationTrend();
        $trendDateRange = $this->trendDateRange();
        $trendPaths = $this->calculateTrendPaths($consultationTrend);

        return view('admin.statistics', compact('stats', 'consultationTrend', 'trendDateRange', 'trendPaths'));
    }

    public function settings()
    {
        $settings = [
            'name' => config('app.name'),
            'locale' => config('app.locale'),
            'timezone' => config('app.timezone'),
        ];

        return view('admin.settings', compact('settings'));
    }

    // =========================================================================
    // 3. KONTEN EDUKASI & NOTIFIKASI SIARAN
    // =========================================================================

    /**
     * Manage education articles and editorial review pipeline.
     */
    public function content(Request $request): View
    {
        $validated = $request->validate([
            'article' => ['nullable', 'integer', Rule::exists('education_articles', 'id')],
        ]);
        $editingArticle = isset($validated['article'])
            ? EducationArticle::findOrFail($validated['article'])
            : null;
        $articles = EducationArticle::with('reviewer')->latest()->paginate(12)->withQueryString();

        return view('admin.content', compact('articles', 'editingArticle'));
    }

    public function storeArticle(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'category' => ['required', 'string', 'max:100'],
            'author_name' => ['required', 'string', 'max:150'],
            'summary' => ['required', 'string', 'max:2000'],
            'content' => ['required', 'string', 'max:20000'],
            'source_reference' => ['nullable', 'string', 'max:2000'],
        ]);
        $slug = $this->uniqueArticleSlug($validated['title']);

        if ($slug === '') {
            return back()->withErrors(['title' => 'Judul artikel tidak dapat dijadikan tautan.'])->withInput();
        }

        $article = EducationArticle::create([
            ...$validated,
            'slug' => $slug,
            'status' => 'draft',
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('admin.content', ['article' => $article->id])
            ->with('success', 'Draf artikel edukasi berhasil disimpan.');
    }

    public function updateArticle(Request $request, EducationArticle $article): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'category' => ['required', 'string', 'max:100'],
            'author_name' => ['required', 'string', 'max:150'],
            'summary' => ['required', 'string', 'max:2000'],
            'content' => ['required', 'string', 'max:20000'],
            'source_reference' => ['nullable', 'string', 'max:2000'],
        ]);
        $slug = $this->uniqueArticleSlug($validated['title'], $article->id);

        if ($slug === '') {
            return back()->withErrors(['title' => 'Judul artikel tidak dapat dijadikan tautan.'])->withInput();
        }

        $article->update([
            ...$validated,
            'slug' => $slug,
            'status' => 'draft',
            'reviewed_by' => null,
            'published_at' => null,
        ]);

        return redirect()->route('admin.content', ['article' => $article->id])
            ->with('success', 'Perubahan artikel disimpan sebagai draf untuk ditinjau kembali.');
    }

    public function advanceArticleReview(EducationArticle $article): RedirectResponse
    {
        $nextStatus = match ($article->status) {
            'draft' => 'editorial_review',
            'editorial_review' => 'medical_review',
            'medical_review' => 'published',
            default => null,
        };

        if ($nextStatus === null) {
            return back()->with('error', 'Artikel sudah dipublikasikan. Buat revisi untuk memulai peninjauan baru.');
        }

        $article->update([
            'status' => $nextStatus,
            'reviewed_by' => auth()->id(),
            'published_at' => $nextStatus === 'published' ? now() : null,
        ]);

        return redirect()->route('admin.content', ['article' => $article->id])
            ->with('success', 'Status peninjauan artikel diperbarui.');
    }

    public function notifications(Request $request): View
    {
        $validated = $request->validate([
            'campaign' => ['nullable', 'integer', Rule::exists('notification_campaigns', 'id')],
        ]);
        $editingCampaign = isset($validated['campaign'])
            ? NotificationCampaign::findOrFail($validated['campaign'])
            : null;
        $campaigns = NotificationCampaign::latest()->paginate(10)->withQueryString();
        $subscriberCount = User::where('role', 'user')
            ->where('education_notifications_enabled', true)
            ->count();

        return view('admin.notifications', compact('campaigns', 'editingCampaign', 'subscriberCount'));
    }

    public function storeNotificationCampaign(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'action' => ['required', Rule::in(['draft', 'schedule'])],
            'title' => ['required', 'string', 'max:160'],
            'message' => ['required', 'string', 'max:5000'],
            'scheduled_at' => ['nullable', 'required_if:action,schedule', 'date', 'after:now'],
        ]);

        $campaign = NotificationCampaign::create([
            'title' => $validated['title'],
            'message' => $validated['message'],
            'audience' => 'education_subscribers',
            'channel' => 'in_app',
            'scheduled_at' => $validated['action'] === 'schedule' ? $validated['scheduled_at'] : null,
            'status' => $validated['action'] === 'schedule' ? 'scheduled' : 'draft',
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('admin.notifications', ['campaign' => $campaign->id])
            ->with('success', $campaign->status === 'draft' ? 'Template siaran berhasil disimpan.' : 'Siaran notifikasi berhasil dijadwalkan.');
    }

    private function uniqueArticleSlug(string $title, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($title);

        if ($baseSlug === '') {
            return '';
        }

        $slug = $baseSlug;
        $suffix = 1;

        while (EducationArticle::query()
            ->where('slug', $slug)
            ->when($ignoreId !== null, fn ($query) => $query->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = $baseSlug.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }

    private function consultationTrend(): array
    {
        $dates = collect(range(6, 0))
            ->map(fn (int $daysAgo) => today()->subDays($daysAgo));
        $bookingsByDate = ConsultationBooking::query()
            ->whereBetween('booking_date', [$dates->first()->toDateString(), $dates->last()->toDateString()])
            ->get(['booking_date'])
            ->groupBy(fn (ConsultationBooking $booking): string => $booking->booking_date->toDateString());

        $counts = $dates->map(fn ($date): int => $bookingsByDate->get($date->toDateString(), collect())->count());
        $maxCount = max(1, (int) $counts->max());

        return $dates->values()->map(function ($date, int $index) use ($bookingsByDate, $maxCount): array {
            $count = $bookingsByDate->get($date->toDateString(), collect())->count();
            $x = 50 + ($index * 100);
            $y = 125 - (int) round(($count / $maxCount) * 95);

            return [
                'label' => $date->locale('id')->isoFormat('ddd'),
                'date' => $date->locale('id')->isoFormat('D MMM'),
                'date_short' => $date->format('d/m'),
                'day' => $date->format('j'),
                'full_date' => $date->locale('id')->isoFormat('dddd, D MMMM YYYY'),
                'is_today' => $date->isToday(),
                'count' => $count,
                'x' => $x,
                'y' => $y,
            ];
        })->all();
    }

    /**
     * @param  array<int, array{x: int, y: int}>  $points
     * @return array{line: string, area: string}
     */
    private function calculateTrendPaths(array $points): array
    {
        if (empty($points)) {
            return ['line' => '', 'area' => ''];
        }

        $firstX = $points[0]['x'];
        $firstY = $points[0]['y'];
        $linePath = "M {$firstX} {$firstY}";

        for ($i = 0; $i < count($points) - 1; $i++) {
            $current = $points[$i];
            $next = $points[$i + 1];
            $halfX = (int) round(($current['x'] + $next['x']) / 2);

            $linePath .= " C {$halfX} {$current['y']}, {$halfX} {$next['y']}, {$next['x']} {$next['y']}";
        }

        $lastX = $points[count($points) - 1]['x'];
        $baseY = 142;
        $areaPath = "M {$firstX} {$baseY} L {$firstX} {$firstY}".substr($linePath, strlen("M {$firstX} {$firstY}"))." L {$lastX} {$baseY} Z";

        return ['line' => $linePath, 'area' => $areaPath];
    }

    private function trendDateRange(): string
    {
        $startDate = today()->subDays(6)->locale('id')->isoFormat('D MMM');
        $endDate = today()->locale('id')->isoFormat('D MMM YYYY');

        return "{$startDate} – {$endDate}";
    }

    // =========================================================================
    // 4. MANAJEMEN PENGGUNA
    // =========================================================================

    /**
     * List and filter registered users.
     */
    public function users(Request $request)
    {
        $query = User::query();
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn ($q) => $q->where('name', 'like', "%{$s}%")->orWhere('email', 'like', "%{$s}%"));
        }
        $users = $query->latest()->paginate(15);

        return view('admin.users.index', compact('users'));
    }

    public function updateUser(Request $request, int $id)
    {
        $user = User::findOrFail($id);
        abort_unless($user->role === 'user', 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:20', Rule::unique('users', 'phone')->ignore($user->id)],
            'age' => ['nullable', 'integer', 'min:15', 'max:100'],
            'current_kb' => ['nullable', 'string', 'max:255'],
            'is_breastfeeding' => ['nullable', 'boolean'],
        ]);

        $user->update([
            ...$validated,
            'is_breastfeeding' => $request->boolean('is_breastfeeding'),
        ]);

        return back()->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function deleteUser(int $id)
    {
        $user = User::findOrFail($id);
        abort_unless($user->role === 'user' && $user->id !== auth()->id(), 404);
        $user->delete();

        return back()->with('success', 'Pengguna berhasil dihapus.');
    }

    // =========================================================================
    // 5. MANAJEMEN DOKTER & BIDAN
    // =========================================================================

    /**
     * List medical experts (OB-GYN doctors and midwives).
     */
    public function experts()
    {
        $experts = Expert::with('user')->latest()->paginate(15);

        return view('admin.experts.index', compact('experts'));
    }

    public function storeExpert(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'title' => 'required|string|max:150',
            'role_type' => 'required|string',
            'email' => 'required|email|max:255|unique:users,email',
            'phone' => 'nullable|string|max:20|unique:users,phone',
            'password' => 'required|string|min:8',
            'sip_number' => 'nullable|string|max:100',
            'clinic_name' => 'required|string|max:150',
            'location' => 'required|string|max:150',
            'experience_years' => 'required|integer',
            'consultation_fee' => 'required|integer',
            'bio' => 'nullable|string',
            'schedule_days' => 'required|string',
            'available_hours' => 'required|string',
        ]);

        $accountData = Arr::only($validated, ['name', 'email', 'phone', 'password']);
        $expertData = Arr::except($validated, ['email', 'phone', 'password']);

        DB::transaction(function () use ($accountData, $expertData): void {
            $user = User::create([
                ...$accountData,
                'role' => 'expert',
            ]);

            Expert::create([
                ...$expertData,
                'user_id' => $user->id,
                'rating' => 5.0,
                'reviews_count' => 0,
                'is_active' => true,
                'photo_url' => str_contains(mb_strtolower($expertData['role_type']), 'bidan')
                    ? '/images/experts/bidan-ratna.jpg'
                    : '/images/experts/dr-anisa.jpg',
            ]);
        });

        return back()->with('success', 'Data pakar medis (dokter/bidan) berhasil ditambahkan.');
    }

    public function updateExpert(Request $request, int $id)
    {
        $expert = Expert::findOrFail($id);
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'title' => 'required|string|max:150',
            'role_type' => 'required|string|max:100',
            'email' => [Rule::requiredIf($expert->user_id !== null), 'nullable', 'email', 'max:255', Rule::unique('users', 'email')->ignore($expert->user_id)],
            'phone' => ['nullable', 'string', 'max:20', Rule::unique('users', 'phone')->ignore($expert->user_id)],
            'sip_number' => 'nullable|string|max:100',
            'clinic_name' => 'required|string|max:150',
            'location' => 'required|string|max:150',
            'experience_years' => 'required|integer|min:0|max:80',
            'consultation_fee' => 'required|integer|min:0',
            'bio' => 'nullable|string',
            'schedule_days' => 'required|string|max:150',
            'available_hours' => 'required|string|max:100',
            'is_active' => 'nullable|boolean',
        ]);

        DB::transaction(function () use ($expert, $validated, $request): void {
            $expert->update([
                ...Arr::except($validated, ['email', 'phone']),
                'is_active' => $request->boolean('is_active'),
            ]);

            if ($expert->user) {
                $expert->user->update(Arr::only($validated, ['name', 'email', 'phone']));
            }
        });

        return back()->with('success', 'Data pakar medis berhasil diperbarui.');
    }

    public function deleteExpert(int $id)
    {
        $expert = Expert::findOrFail($id);
        if ($expert->consultationBookings()->exists()) {
            return back()->with('error', 'Profil tidak dapat dihapus karena memiliki riwayat konsultasi. Nonaktifkan profil jika tidak lagi menerima pasien.');
        }

        DB::transaction(function () use ($expert): void {
            $expert->user?->update(['role' => 'user']);
            $expert->delete();
        });

        return back()->with('success', 'Data pakar berhasil dihapus.');
    }

    // =========================================================================
    // 6. MANAJEMEN METODE KB
    // =========================================================================

    /**
     * List all contraception methods.
     */
    public function methods()
    {
        $methods = KbMethod::latest()->paginate(15);

        return view('admin.methods.index', compact('methods'));
    }

    public function storeMethod(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'category' => 'required|string',
            'duration_label' => 'required|string',
            'effectiveness_rate' => 'required|string',
            'short_summary' => 'required|string',
            'how_it_works' => 'required|string',
            'is_hormonal' => 'nullable|boolean',
            'breastfeeding_safe' => 'nullable|boolean',
            'is_popular' => 'nullable|boolean',
        ]);

        $slug = Str::slug($validated['name']);
        if ($slug === '' || KbMethod::where('slug', $slug)->exists()) {
            return back()->withErrors(['name' => 'Nama metode sudah digunakan atau tidak dapat dijadikan tautan.'])->withInput();
        }

        KbMethod::create([
            ...$validated,
            'slug' => $slug,
            'is_hormonal' => $request->boolean('is_hormonal'),
            'breastfeeding_safe' => $request->boolean('breastfeeding_safe'),
            'is_popular' => $request->boolean('is_popular'),
            'is_active' => true,
        ]);

        return back()->with('success', 'Metode KB baru berhasil ditambahkan.');
    }

    public function updateMethod(Request $request, int $id)
    {
        $method = KbMethod::findOrFail($id);
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'category' => ['required', 'string', 'max:100'],
            'duration_label' => ['required', 'string', 'max:100'],
            'effectiveness_rate' => ['required', 'string', 'max:50'],
            'short_summary' => ['required', 'string'],
            'how_it_works' => ['required', 'string'],
            'is_hormonal' => ['nullable', 'boolean'],
            'breastfeeding_safe' => ['nullable', 'boolean'],
            'is_popular' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);
        $slug = Str::slug($validated['name']);
        if ($slug === '' || KbMethod::where('slug', $slug)->where('id', '!=', $method->id)->exists()) {
            return back()->withErrors(['name' => 'Nama metode sudah digunakan atau tidak dapat dijadikan tautan.'])->withInput();
        }

        $method->update([
            ...$validated,
            'slug' => $slug,
            'is_hormonal' => $request->boolean('is_hormonal'),
            'breastfeeding_safe' => $request->boolean('breastfeeding_safe'),
            'is_popular' => $request->boolean('is_popular'),
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', 'Informasi metode KB berhasil diperbarui.');
    }

    public function deleteMethod(int $id)
    {
        $method = KbMethod::findOrFail($id);
        $method->delete();

        return back()->with('success', 'Metode KB berhasil dihapus.');
    }

    // =========================================================================
    // 7. MANAJEMEN BOOKING & JADWAL PASIEN
    // =========================================================================

    /**
     * List consultation bookings across all experts and patients.
     */
    public function bookings()
    {
        $bookings = ConsultationBooking::with(['expert', 'user'])->latest()->paginate(15);

        return view('admin.bookings.index', compact('bookings'));
    }

    public function schedules(Request $request)
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(['all', 'active', 'completed'])],
        ]);

        $query = KbSchedule::with(['user:id,name,email', 'kbMethod:id,name']);
        if (! empty($validated['search'])) {
            $search = $validated['search'];
            $query->where(function ($scheduleQuery) use ($search): void {
                $scheduleQuery->where('title', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search): void {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        if (($validated['status'] ?? 'all') !== 'all') {
            $query->where('is_completed', ($validated['status'] ?? 'active') === 'completed');
        }

        $schedules = $query->orderByDesc('schedule_date')->paginate(15)->withQueryString();

        return view('admin.schedules.index', compact('schedules'));
    }

    public function updateBooking(Request $request, int $id)
    {
        $booking = ConsultationBooking::findOrFail($id);
        $validated = $request->validate([
            'status' => 'required|in:pending,confirmed,completed,cancelled',
            'doctor_diagnosis' => 'nullable|string',
            'doctor_prescription' => 'nullable|string',
        ]);

        $booking->update($validated);

        return back()->with('success', 'Status dan catatan medis reservasi berhasil diperbarui.');
    }

    // =========================================================================
    // 8. MANAJEMEN KUIS EDUKASI KB
    // =========================================================================

    /**
     * List and filter KB quiz questions.
     */
    public function quizzes(Request $request)
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(['all', 'active', 'inactive'])],
        ]);

        $query = QuizQuestion::query();

        if (! empty($validated['search'])) {
            $search = $validated['search'];
            $query->where(function ($quizQuery) use ($search): void {
                $quizQuery->where('question', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%");
            });
        }

        if (! empty($validated['category'])) {
            $query->where('category', $validated['category']);
        }

        if (($validated['status'] ?? 'all') !== 'all') {
            $query->where('is_active', ($validated['status'] ?? 'active') === 'active');
        }

        $quizzes = $query->latest()->paginate(12)->withQueryString();
        $categories = QuizQuestion::query()
            ->whereNotNull('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');
        $stats = [
            'total' => QuizQuestion::count(),
            'active' => QuizQuestion::where('is_active', true)->count(),
            'inactive' => QuizQuestion::where('is_active', false)->count(),
            'categories' => $categories->count(),
        ];

        return view('admin.quizzes.index', compact('quizzes', 'categories', 'stats'));
    }

    public function storeQuiz(Request $request)
    {
        $validated = Validator::make($request->all(), [
            'category' => ['required', 'string', 'max:100'],
            'question' => ['required', 'string', 'max:2000'],
            'opt_0' => ['required', 'string', 'max:500'],
            'opt_1' => ['required', 'string', 'max:500'],
            'opt_2' => ['required', 'string', 'max:500'],
            'opt_3' => ['required', 'string', 'max:500'],
            'correct_index' => ['required', 'integer', 'in:0,1,2,3'],
            'explanation' => ['required', 'string', 'max:5000'],
            'is_active' => ['nullable', 'boolean'],
        ])->validateWithBag('createQuiz');

        QuizQuestion::create([
            'category' => $validated['category'],
            'question' => $validated['question'],
            'options' => [
                $validated['opt_0'],
                $validated['opt_1'],
                $validated['opt_2'],
                $validated['opt_3'],
            ],
            'correct_index' => (int) $validated['correct_index'],
            'explanation' => $validated['explanation'],
            'points' => 10,
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', 'Soal quiz baru berhasil ditambahkan.');
    }

    public function updateQuiz(Request $request, int $id)
    {
        $quiz = QuizQuestion::findOrFail($id);
        $validated = Validator::make($request->all(), [
            'category' => ['required', 'string', 'max:100'],
            'question' => ['required', 'string', 'max:2000'],
            'opt_0' => ['required', 'string', 'max:500'],
            'opt_1' => ['required', 'string', 'max:500'],
            'opt_2' => ['required', 'string', 'max:500'],
            'opt_3' => ['required', 'string', 'max:500'],
            'correct_index' => ['required', 'integer', 'in:0,1,2,3'],
            'explanation' => ['required', 'string', 'max:5000'],
            'is_active' => ['nullable', 'boolean'],
        ])->validateWithBag('updateQuiz'.$quiz->id);

        $quiz->update([
            'category' => $validated['category'],
            'question' => $validated['question'],
            'options' => [
                $validated['opt_0'],
                $validated['opt_1'],
                $validated['opt_2'],
                $validated['opt_3'],
            ],
            'correct_index' => (int) $validated['correct_index'],
            'explanation' => $validated['explanation'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', 'Soal quiz berhasil diperbarui.');
    }

    public function deleteQuiz(int $id)
    {
        $quiz = QuizQuestion::findOrFail($id);
        $quiz->delete();

        return back()->with('success', 'Soal quiz berhasil dihapus.');
    }

    // =========================================================================
    // 9. KONFIGURASI RULE-BASED SYSTEM PAKAR SMART KB
    // =========================================================================

    /**
     * Display the Smart KB Rule-Based Expert System configuration page.
     */
    public function smartKbRules(): View
    {
        $questions = AssessmentQuestion::with(['options.rules.method'])
            ->orderBy('step_order')
            ->orderBy('id')
            ->get();
        $methods = KbMethod::where('is_active', true)->orderBy('name')->get();
        $categories = KbMethod::select('category')->distinct()->pluck('category')->filter()->values();

        return view('admin.smart-kb-rules', compact('questions', 'methods', 'categories'));
    }

    /**
     * Store a new assessment question.
     */
    public function storeAssessmentQuestion(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'step_order' => ['required', 'integer', 'min:1'],
            'code' => ['required', 'string', 'max:50'],
            'question' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'input_type' => ['required', 'string', 'in:radio,checkbox'],
            'is_required' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        AssessmentQuestion::create([
            'step_order' => (int) $validated['step_order'],
            'code' => Str::slug($validated['code'], '_'),
            'question' => $validated['question'],
            'description' => $validated['description'] ?? null,
            'input_type' => $validated['input_type'],
            'is_required' => $request->boolean('is_required', true),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('success', 'Pertanyaan Smart KB berhasil ditambahkan.');
    }

    /**
     * Update an assessment question.
     */
    public function updateAssessmentQuestion(Request $request, int $id): RedirectResponse
    {
        $question = AssessmentQuestion::findOrFail($id);
        $validated = $request->validate([
            'step_order' => ['required', 'integer', 'min:1'],
            'code' => ['required', 'string', 'max:50'],
            'question' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'input_type' => ['required', 'string', 'in:radio,checkbox'],
            'is_required' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $question->update([
            'step_order' => (int) $validated['step_order'],
            'code' => Str::slug($validated['code'], '_'),
            'question' => $validated['question'],
            'description' => $validated['description'] ?? null,
            'input_type' => $validated['input_type'],
            'is_required' => $request->boolean('is_required'),
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', 'Pertanyaan Smart KB berhasil diperbarui.');
    }

    /**
     * Delete an assessment question.
     */
    public function deleteAssessmentQuestion(int $id): RedirectResponse
    {
        $question = AssessmentQuestion::findOrFail($id);
        $question->delete();

        return back()->with('success', 'Pertanyaan Smart KB beserta pilihan & aturan terkait berhasil dihapus.');
    }

    /**
     * Store a new assessment option with optional initial scoring rule.
     */
    public function storeAssessmentOption(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'question_id' => ['required', 'integer', 'exists:assessment_questions,id'],
            'label' => ['required', 'string', 'max:255'],
            'value' => ['nullable', 'string', 'max:255'],
            'hint' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['nullable', 'integer'],
            'is_active' => ['nullable', 'boolean'],
            'target_type' => ['nullable', 'string', 'max:50'],
            'target_value' => ['nullable', 'string', 'max:100'],
            'kb_method_id' => ['nullable', 'integer', 'exists:kb_methods,id'],
            'score_impact' => ['nullable', 'integer'],
            'explanation' => ['nullable', 'string', 'max:1000'],
        ]);

        $option = AssessmentOption::create([
            'question_id' => $validated['question_id'],
            'label' => $validated['label'],
            'value' => ! empty($validated['value']) ? $validated['value'] : $validated['label'],
            'hint' => $validated['hint'] ?? null,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active', true),
        ]);

        if (! empty($validated['target_type']) && isset($validated['score_impact'])) {
            AssessmentRule::create([
                'option_id' => $option->id,
                'target_type' => $validated['target_type'],
                'target_value' => $validated['target_value'] ?? null,
                'kb_method_id' => $validated['kb_method_id'] ?? null,
                'score_impact' => (int) $validated['score_impact'],
                'explanation' => $validated['explanation'] ?? null,
            ]);
        }

        return back()->with('success', 'Pilihan jawaban berhasil ditambahkan.');
    }

    /**
     * Update an assessment option.
     */
    public function updateAssessmentOption(Request $request, int $id): RedirectResponse
    {
        $option = AssessmentOption::findOrFail($id);
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:255'],
            'value' => ['nullable', 'string', 'max:255'],
            'hint' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['nullable', 'integer'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $option->update([
            'label' => $validated['label'],
            'value' => ! empty($validated['value']) ? $validated['value'] : $validated['label'],
            'hint' => $validated['hint'] ?? null,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', 'Pilihan jawaban berhasil diperbarui.');
    }

    /**
     * Delete an assessment option.
     */
    public function deleteAssessmentOption(int $id): RedirectResponse
    {
        $option = AssessmentOption::findOrFail($id);
        $option->delete();

        return back()->with('success', 'Pilihan jawaban berhasil dihapus.');
    }

    /**
     * Store a new scoring rule for an assessment option.
     */
    public function storeAssessmentRule(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'option_id' => ['required', 'integer', 'exists:assessment_options,id'],
            'target_type' => ['required', 'string', 'max:50'],
            'target_value' => ['nullable', 'string', 'max:100'],
            'kb_method_id' => ['nullable', 'integer', 'exists:kb_methods,id'],
            'score_impact' => ['required', 'integer'],
            'explanation' => ['nullable', 'string', 'max:1000'],
        ]);

        AssessmentRule::create([
            'option_id' => (int) $validated['option_id'],
            'target_type' => $validated['target_type'],
            'target_value' => $validated['target_value'] ?? null,
            'kb_method_id' => $validated['kb_method_id'] ?? null,
            'score_impact' => (int) $validated['score_impact'],
            'explanation' => $validated['explanation'] ?? null,
        ]);

        return back()->with('success', 'Aturan dampak skor berhasil ditambahkan.');
    }

    /**
     * Update a scoring rule.
     */
    public function updateAssessmentRule(Request $request, int $id): RedirectResponse
    {
        $rule = AssessmentRule::findOrFail($id);
        $validated = $request->validate([
            'target_type' => ['required', 'string', 'max:50'],
            'target_value' => ['nullable', 'string', 'max:100'],
            'kb_method_id' => ['nullable', 'integer', 'exists:kb_methods,id'],
            'score_impact' => ['required', 'integer'],
            'explanation' => ['nullable', 'string', 'max:1000'],
        ]);

        $rule->update([
            'target_type' => $validated['target_type'],
            'target_value' => $validated['target_value'] ?? null,
            'kb_method_id' => $validated['kb_method_id'] ?? null,
            'score_impact' => (int) $validated['score_impact'],
            'explanation' => $validated['explanation'] ?? null,
        ]);

        return back()->with('success', 'Aturan dampak skor berhasil diperbarui.');
    }

    /**
     * Delete a scoring rule.
     */
    public function deleteAssessmentRule(int $id): RedirectResponse
    {
        $rule = AssessmentRule::findOrFail($id);
        $rule->delete();

        return back()->with('success', 'Aturan berhasil dihapus.');
    }
}
