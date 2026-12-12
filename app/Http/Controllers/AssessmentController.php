<?php

namespace App\Http\Controllers;

use App\Models\AssessmentOption;
use App\Models\AssessmentQuestion;
use App\Models\AssessmentResult;
use App\Models\Expert;
use App\Models\KbMethod;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AssessmentController extends Controller
{
    /**
     * Display the Smart KB expert-system assessment wizard.
     */
    public function index(): View
    {
        $methods = KbMethod::where('is_active', true)->get();
        $questions = AssessmentQuestion::with(['activeOptions.rules'])
            ->where('is_active', true)
            ->orderBy('step_order')
            ->orderBy('id')
            ->get();

        return view('assessment.index', compact('methods', 'questions'));
    }

    /**
     * Validate mandatory participant name + all questionnaire items and evaluate rule-based recommendations.
     */
    public function submit(Request $request): RedirectResponse
    {
        $questions = AssessmentQuestion::with(['activeOptions.rules'])
            ->where('is_active', true)
            ->orderBy('step_order')
            ->orderBy('id')
            ->get();

        $isLegacyPayload = $request->hasAny(['pregnancy_plan', 'breastfeeding', 'lifestyle'])
            && ! $request->boolean('from_wizard');

        $validated = $this->validateSubmission($request, $questions, $isLegacyPayload);

        $methods = KbMethod::where('is_active', true)->get();
        $recommendations = $this->evaluateMethods(
            $methods,
            $questions,
            $request,
            $isLegacyPayload
        );

        $topRecommendations = array_slice($recommendations, 0, 3);
        $participantName = trim((string) $validated['participant_name']);

        $summaryItems = $this->buildAnswerSummary($questions, $request, $isLegacyPayload);
        $answersPayload = array_merge($request->except(['_token', 'from_wizard']), [
            'participant_name' => $participantName,
            'summary_items' => $summaryItems,
        ]);

        $topName = $topRecommendations[0]['name'] ?? 'Metode KB';
        $topScore = $topRecommendations[0]['match_percentage'] ?? 0;

        $assessment = AssessmentResult::create([
            'user_id' => Auth::id(),
            'session_id' => session()->getId(),
            'participant_name' => $participantName,
            'answers' => $answersPayload,
            'top_recommendations' => $topRecommendations,
            'notes_for_consultation' => "Hasil untuk {$participantName} — Rekomendasi teratas: {$topName} ({$topScore}% kecocokan).",
        ]);

        return redirect()->route('assessment.result', $assessment->id);
    }

    /**
     * Display personalized Smart KB assessment results for the participant.
     */
    public function result(int $id): View
    {
        $assessment = AssessmentResult::findOrFail($id);
        $experts = Expert::where('is_active', true)->take(3)->get();

        return view('assessment.result', compact('assessment', 'experts'));
    }

    // =========================================================================
    // PRIVATE RULE ENGINE HELPERS
    // =========================================================================

    /**
     * Validate that participant name and every active questionnaire item are filled.
     *
     * @param  Collection<int, AssessmentQuestion>  $questions
     * @return array<string, mixed>
     */
    private function validateSubmission(Request $request, $questions, bool $isLegacyPayload): array
    {
        $rules = [
            'participant_name' => ['required', 'string', 'min:2', 'max:100'],
        ];

        $messages = [
            'participant_name.required' => 'Nama lengkap wajib diisi sebelum memulai tes kecocokan KB.',
            'participant_name.min' => 'Nama lengkap minimal terdiri dari 2 karakter.',
        ];

        if ($isLegacyPayload) {
            $rules['pregnancy_plan'] = ['required', 'string'];
            $rules['breastfeeding'] = ['required', 'string'];
            $rules['lifestyle'] = ['required', 'string'];
            $rules['medical_history'] = ['required', 'array', 'min:1'];

            return $request->validate($rules, $messages);
        }

        if ($questions->isNotEmpty()) {
            foreach ($questions as $question) {
                if ($question->input_type === 'checkbox') {
                    $rules[$question->code] = ['required', 'array', 'min:1'];
                    $rules[$question->code.'.*'] = ['required', 'string'];
                } else {
                    $rules[$question->code] = ['required', 'string'];
                }

                $messages["{$question->code}.required"] = "Pertanyaan nomor {$question->step_order} wajib diisi sebelum melanjutkan.";
                $messages["{$question->code}.min"] = "Pilih minimal satu jawaban pada pertanyaan nomor {$question->step_order}.";
            }
        } else {
            $rules['purpose'] = ['required', 'string'];
            $rules['duration'] = ['required', 'string'];
            $rules['preference'] = ['required', 'string'];
            $rules['hormonal'] = ['required', 'string'];
            $rules['health_conditions'] = ['required', 'array', 'min:1'];
        }

        return $request->validate($rules, $messages);
    }

    /**
     * Evaluate compatibility score and clinical reasoning for every active KB method.
     *
     * @param  Collection<int, KbMethod>  $methods
     * @param  Collection<int, AssessmentQuestion>  $questions
     * @return array<int, array<string, mixed>>
     */
    private function evaluateMethods($methods, $questions, Request $request, bool $isLegacyPayload): array
    {
        $legacyPlan = $request->input('pregnancy_plan');
        $legacyNursing = $request->input('breastfeeding');
        $legacyLifestyle = $request->input('lifestyle');
        $legacyHistory = (array) $request->input('medical_history', []);

        $recommendations = [];

        foreach ($methods as $method) {
            $score = 65;
            $reasons = [];
            $warnings = [];

            if ($questions->isNotEmpty()) {
                foreach ($questions as $question) {
                    $userAnswer = $this->resolveAnswerForQuestion(
                        $question,
                        $request,
                        $isLegacyPayload,
                        $legacyPlan,
                        $legacyNursing,
                        $legacyLifestyle,
                        $legacyHistory
                    );

                    if ($userAnswer === null) {
                        continue;
                    }

                    $selectedAnswers = is_array($userAnswer) ? $userAnswer : [$userAnswer];

                    foreach ($selectedAnswers as $answerValue) {
                        $matchedOption = $question->activeOptions->first(function (AssessmentOption $opt) use ($answerValue): bool {
                            return strcasecmp($opt->value, (string) $answerValue) === 0
                                || strcasecmp($opt->label, (string) $answerValue) === 0;
                        });

                        if (! $matchedOption) {
                            continue;
                        }

                        foreach ($matchedOption->rules as $rule) {
                            if (! $this->ruleAppliesToMethod($rule, $method)) {
                                continue;
                            }

                            $score += $rule->score_impact;

                            if (! empty($rule->explanation)) {
                                if ($rule->score_impact < 0) {
                                    $warnings[] = $rule->explanation;
                                } else {
                                    $reasons[] = $rule->explanation;
                                }
                            }
                        }
                    }
                }
            }

            if ($isLegacyPayload) {
                $this->applyLegacyClinicalRules($method, $score, $reasons, $warnings, $questions->isEmpty(), $legacyPlan, $legacyNursing, $legacyHistory);
            }

            $finalScore = max(20, min(98, $score));

            $recommendations[] = [
                'id' => $method->id,
                'name' => $method->name,
                'slug' => $method->slug,
                'category' => $method->category,
                'duration' => $method->duration_label,
                'effectiveness' => $method->effectiveness_rate,
                'is_hormonal' => $method->is_hormonal,
                'breastfeeding_safe' => $method->breastfeeding_safe,
                'match_percentage' => $finalScore,
                'summary' => $method->short_summary,
                'reasons' => array_values(array_slice(array_unique($reasons), 0, 4)),
                'warnings' => array_values(array_slice(array_unique($warnings), 0, 2)),
            ];
        }

        usort($recommendations, fn (array $a, array $b): int => $b['match_percentage'] <=> $a['match_percentage']);

        return $recommendations;
    }

    /**
     * Resolve submitted answer for a given question (supporting legacy keys if applicable).
     *
     * @param  array<int, string>  $legacyHistory
     * @return string|array<int, string>|null
     */
    private function resolveAnswerForQuestion(
        AssessmentQuestion $question,
        Request $request,
        bool $isLegacyPayload,
        ?string $legacyPlan,
        ?string $legacyNursing,
        ?string $legacyLifestyle,
        array $legacyHistory
    ): string|array|null {
        $userAnswer = $request->input($question->code);

        if ($userAnswer !== null || ! $isLegacyPayload) {
            return $userAnswer;
        }

        if ($question->code === 'purpose' && $legacyPlan !== null) {
            return match ($legacyPlan) {
                'delay_long' => 'Mengatur jarak kehamilan (minimal 2–3 tahun antar anak)',
                'delay_short' => 'Menunda kehamilan pertama',
                'no_more' => 'Mengakhiri kehamilan / Sudah merasa cukup jumlah anak',
                default => 'Masih belum yakin / Ingin konsultasi perencanaan keluarga',
            };
        }

        if ($question->code === 'duration' && $legacyPlan !== null) {
            return match ($legacyPlan) {
                'delay_long' => 'Jangka panjang (3 – 5 tahun)',
                'delay_short' => 'Jangka sangat pendek (kurang dari 1 tahun)',
                'no_more' => 'Jangka sangat panjang (> 5 tahun atau Permanen)',
                default => 'Jangka menengah (1 – 2 tahun)',
            };
        }

        if ($question->code === 'breastfeeding_status' && $legacyNursing !== null) {
            return match ($legacyNursing) {
                'exclusive_under_6m' => 'Menyusui eksklusif bayi usia di bawah 6 bulan',
                'nursing_over_6m' => 'Menyusui bayi usia 6 bulan ke atas (sudah MPASI)',
                default => 'Tidak sedang hamil dan tidak sedang menyusui',
            };
        }

        if ($question->code === 'preference' && $legacyLifestyle !== null) {
            return match ($legacyLifestyle) {
                'forgetful', 'practical_long' => 'Sering lupa jadwal / tidak ingin mengingat pemakaian setiap hari',
                default => null,
            };
        }

        if ($question->code === 'medical_risks') {
            $risks = [];
            if (in_array('hypertension', $legacyHistory, true)) {
                $risks[] = 'Hipertensi (tekanan darah tinggi ≥ 140/90 mmHg)';
            }

            return $risks !== [] ? $risks : ['Tidak memiliki riwayat penyakit maupun faktor risiko di atas'];
        }

        return null;
    }

    /**
     * Determine whether a rule matches the evaluated KB method.
     */
    private function ruleAppliesToMethod($rule, KbMethod $method): bool
    {
        return match ($rule->target_type) {
            'category' => strcasecmp(trim((string) $rule->target_value), trim($method->category)) === 0,
            'method' => ($rule->kb_method_id !== null && $rule->kb_method_id === $method->id)
                || ($rule->target_value !== null && strcasecmp($rule->target_value, $method->slug) === 0),
            'hormonal' => (bool) $method->is_hormonal,
            'non_hormonal' => ! (bool) $method->is_hormonal,
            'breastfeeding_safe' => ($rule->target_value == '1' && $method->breastfeeding_safe)
                || ($rule->target_value == '0' && ! $method->breastfeeding_safe),
            'all' => true,
            default => false,
        };
    }

    /**
     * Apply supplementary scoring rules for legacy test payloads.
     *
     * @param  array<int, string>  $reasons
     * @param  array<int, string>  $warnings
     * @param  array<int, string>  $legacyHistory
     */
    private function applyLegacyClinicalRules(
        KbMethod $method,
        int &$score,
        array &$reasons,
        array &$warnings,
        bool $questionsEmpty,
        ?string $legacyPlan,
        ?string $legacyNursing,
        array $legacyHistory
    ): void {
        if ($questionsEmpty && ($legacyNursing === 'exclusive_under_6m' || $legacyNursing === 'nursing_over_6m')) {
            if ($method->breastfeeding_safe) {
                $score += 15;
                $reasons[] = 'Sangat aman untuk ibu menyusui tanpa mengganggu kuantitas ASI.';
            } else {
                $score -= 40;
                $warnings[] = 'Kurang direkomendasikan saat menyusui bayi < 6 bulan karena kandungan estrogen dapat menurunkan suplai ASI.';
            }
        }

        if ($questionsEmpty && $legacyPlan === 'no_more') {
            if ($method->category === 'Kontrasepsi Mantap') {
                $score += 25;
                $reasons[] = 'Pilihan ideal jika sudah mantap tidak ingin menambah keturunan lagi.';
            } elseif ($method->category === 'IUD / AKDR' || $method->category === 'Implan / Susuk') {
                $score += 15;
                $reasons[] = 'Solusi jangka panjang efektif sebelum mempertimbangkan kontrasepsi permanen.';
            } else {
                $score -= 10;
            }
        }

        if (in_array('heavy_cramps', $legacyHistory, true)) {
            if ($method->slug === 'iud-hormonal' || $method->category === 'Implan / Susuk') {
                $score += 15;
                $reasons[] = 'Membantu mengurangi nyeri kram menstruasi dan volume darah haid.';
            } elseif ($method->slug === 'iud-tembaga') {
                $score -= 15;
                $warnings[] = 'Bisa sedikit meningkatkan volume darah haid di awal pemakaian.';
            }
        }

        if (in_array('no_hormone_pref', $legacyHistory, true)) {
            if (! $method->is_hormonal) {
                $score += 25;
                $reasons[] = '100% bebas hormon sesuai preferensi kenyamanan Anda.';
            } else {
                $score -= 20;
            }
        }
    }

    /**
     * Build a structured list of questions and submitted answers for the result summary card.
     *
     * @param  Collection<int, AssessmentQuestion>  $questions
     * @return array<int, array{code: string, question: string, answer: string}>
     */
    private function buildAnswerSummary($questions, Request $request, bool $isLegacyPayload): array
    {
        if ($isLegacyPayload || $questions->isEmpty()) {
            return [];
        }

        $items = [];
        foreach ($questions as $question) {
            $raw = $request->input($question->code);
            if ($raw === null) {
                continue;
            }
            $answerText = is_array($raw) ? implode(', ', $raw) : (string) $raw;
            $items[] = [
                'code' => $question->code,
                'question' => $question->question,
                'answer' => $answerText,
            ];
        }

        return $items;
    }
}
