<?php

namespace App\Http\Controllers;

use App\Models\ConsultationBooking;
use App\Models\Expert;
use App\Models\KbMethod;
use App\Models\KbSchedule;
use App\Models\QuizQuestion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Render the public landing page or redirect authenticated users to their role dashboard.
     */
    public function index(Request $request): View|RedirectResponse
    {
        if (Auth::check() && ! $request->has('view')) {
            if (Auth::user()->isAdmin()) {
                return redirect()->route('admin.dashboard');
            }

            if (Auth::user()->isExpert()) {
                return redirect()->route('expert.dashboard');
            }

            return redirect()->route('dashboard');
        }

        $popularMethods = KbMethod::where('is_active', true)
            ->where('is_popular', true)
            ->take(4)
            ->get();

        $featuredExperts = Expert::where('is_active', true)
            ->orderByDesc('rating')
            ->take(3)
            ->get();

        $quizCount = QuizQuestion::where('is_active', true)->count();
        $totalMethods = KbMethod::where('is_active', true)->count();
        $totalExperts = Expert::where('is_active', true)->count();

        $upcomingReminder = null;
        $activeBooking = null;

        if (Auth::check()) {
            $upcomingReminder = KbSchedule::where('user_id', Auth::id())
                ->where('is_completed', false)
                ->where('schedule_date', '>=', now()->toDateString())
                ->orderBy('schedule_date')
                ->first();

            $activeBooking = ConsultationBooking::where('user_id', Auth::id())
                ->whereIn('status', ['pending', 'confirmed'])
                ->orderBy('booking_date')
                ->with('expert')
                ->first();
        }

        return view('home', compact(
            'popularMethods',
            'featuredExperts',
            'quizCount',
            'totalMethods',
            'totalExperts',
            'upcomingReminder',
            'activeBooking'
        ));
    }

    /**
     * Display the authenticated member (user) dashboard.
     */
    public function dashboard(): View
    {
        $user = Auth::user();
        $userId = Auth::id();

        $upcomingSchedules = KbSchedule::where('user_id', $userId)
            ->where('is_completed', false)
            ->whereDate('schedule_date', '>=', today())
            ->orderBy('schedule_date')
            ->take(5)
            ->get();

        $activeBooking = ConsultationBooking::where('user_id', $userId)
            ->whereIn('status', ['pending', 'confirmed'])
            ->orderBy('booking_date')
            ->with('expert')
            ->first();

        return view('dashboard', compact('user', 'upcomingSchedules', 'activeBooking'));
    }
}
