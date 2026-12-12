<?php

namespace App\Http\Controllers;

use App\Models\QuizAttempt;
use App\Models\QuizQuestion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuizController extends Controller
{
    public function index()
    {
        $categories = QuizQuestion::where('is_active', true)
            ->select('category')
            ->distinct()
            ->pluck('category');

        $totalQuestions = QuizQuestion::where('is_active', true)->count();

        $userAttempts = null;
        if (Auth::check()) {
            $userAttempts = QuizAttempt::where('user_id', Auth::id())
                ->orderBy('created_at', 'desc')
                ->take(5)
                ->get();
        }

        $leaderboard = QuizAttempt::orderBy('score', 'desc')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('quiz.index', compact('categories', 'totalQuestions', 'userAttempts', 'leaderboard'));
    }

    public function play(Request $request)
    {
        $category = $request->query('category', 'all');

        $query = QuizQuestion::where('is_active', true);
        if ($category !== 'all') {
            $query->where('category', $category);
        }

        $questions = $query->inRandomOrder()->take(8)->get();

        if ($questions->isEmpty()) {
            $questions = QuizQuestion::where('is_active', true)->take(8)->get();
        }

        return view('quiz.play', compact('questions', 'category'));
    }

    public function submit(Request $request)
    {
        $answers = $request->input('answers', []);
        $participantName = $request->input('participant_name', Auth::user()?->name ?? 'Pengguna FemCare');

        $questions = QuizQuestion::whereIn('id', array_keys($answers))->get();

        $correctCount = 0;
        $totalQuestions = count($questions);
        $reviewDetails = [];

        foreach ($questions as $q) {
            $userChoice = isset($answers[$q->id]) ? (int) $answers[$q->id] : null;
            $isCorrect = $userChoice === $q->correct_index;

            if ($isCorrect) {
                $correctCount++;
            }

            $reviewDetails[] = [
                'id' => $q->id,
                'question' => $q->question,
                'category' => $q->category,
                'options' => $q->options,
                'user_choice' => $userChoice,
                'correct_index' => $q->correct_index,
                'is_correct' => $isCorrect,
                'explanation' => $q->explanation,
            ];
        }

        $score = $totalQuestions > 0 ? (int) round(($correctCount / $totalQuestions) * 100) : 0;

        $badge = match (true) {
            $score >= 90 => 'Pakar Edukasi KB FemCare',
            $score >= 70 => 'Sahabat FemCare Pintar',
            default => 'Pejuang Sehat FemCare',
        };

        $attempt = QuizAttempt::create([
            'user_id' => Auth::id(),
            'participant_name' => $participantName,
            'score' => $score,
            'total_questions' => $totalQuestions,
            'correct_count' => $correctCount,
            'badge_earned' => $badge,
            'details' => $reviewDetails,
        ]);

        return view('quiz.result', compact('attempt', 'reviewDetails', 'score', 'correctCount', 'totalQuestions', 'badge'));
    }
}
