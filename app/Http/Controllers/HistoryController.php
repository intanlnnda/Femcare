<?php

namespace App\Http\Controllers;

use App\Models\AssessmentResult;
use App\Models\ConsultationBooking;
use App\Models\KbHistory;
use App\Models\KbMethod;
use App\Models\KbSchedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HistoryController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $currentHistories = KbHistory::where('user_id', $userId)
            ->where('is_current', true)
            ->orderBy('start_date', 'desc')
            ->get();

        $pastHistories = KbHistory::where('user_id', $userId)
            ->where('is_current', false)
            ->orderBy('start_date', 'desc')
            ->get();

        $consultationHistories = ConsultationBooking::where('user_id', $userId)
            ->with('expert')
            ->orderBy('booking_date', 'desc')
            ->get();

        $latestAssessment = AssessmentResult::where('user_id', $userId)
            ->latest()
            ->first();

        $latestSchedule = KbSchedule::where('user_id', $userId)
            ->where('is_completed', false)
            ->orderBy('schedule_date', 'asc')
            ->first();

        $methods = KbMethod::where('is_active', true)->get();

        return view('history.index', compact(
            'currentHistories',
            'pastHistories',
            'consultationHistories',
            'latestAssessment',
            'latestSchedule',
            'methods'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'method_name' => 'required|string|max:150',
            'kb_method_id' => 'nullable|exists:kb_methods,id',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date',
            'is_current' => 'nullable|boolean',
            'doctor_bidan_name' => 'nullable|string|max:150',
            'side_effects_experienced' => 'nullable|string',
            'reason_stopped' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $isCurrent = $request->boolean('is_current');

        if ($isCurrent) {
            // Uncheck previous current methods
            KbHistory::where('user_id', Auth::id())
                ->where('is_current', true)
                ->update(['is_current' => false, 'end_date' => now()->toDateString()]);
        }

        KbHistory::create([
            'user_id' => Auth::id(),
            'kb_method_id' => $validated['kb_method_id'] ?? null,
            'method_name' => $validated['method_name'],
            'start_date' => $validated['start_date'],
            'end_date' => $isCurrent ? null : ($validated['end_date'] ?? null),
            'is_current' => $isCurrent,
            'doctor_bidan_name' => $validated['doctor_bidan_name'] ?? null,
            'side_effects_experienced' => $validated['side_effects_experienced'] ?? null,
            'reason_stopped' => $validated['reason_stopped'] ?? null,
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()->route('history.index')->with('success', 'Riwayat kontrasepsi berhasil dicatat.');
    }

    public function destroy(Request $request, int $id)
    {
        $history = $request->user()->kbHistories()->findOrFail($id);
        $history->delete();

        return back()->with('success', 'Riwayat kontrasepsi berhasil dihapus.');
    }
}
