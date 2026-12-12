<?php

namespace Tests\Feature;

use App\Models\AssessmentOption;
use App\Models\AssessmentQuestion;
use App\Models\KbMethod;
use App\Models\User;
use Tests\TestCase;

class SmartKbRulesTest extends TestCase
{
    public function test_admin_can_view_smart_kb_rules_page(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get('/admin/smart-kb/rules');

        $response->assertStatus(200);
        $response->assertSee('Kelola Pertanyaan, Pilihan &amp; Aturan Smart KB', false);
        $response->assertSee('Mesin Sistem Pakar (Rule-Based Expert System)', false);
    }

    public function test_admin_can_create_update_and_delete_question(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        // Create
        $response = $this->actingAs($admin)->post('/admin/smart-kb/questions', [
            'step_order' => 6,
            'code' => 'budget_plan',
            'question' => 'Berapa anggaran yang kamu siapkan untuk KB?',
            'description' => 'Pilih perkiraan anggaran yang sesuai.',
            'input_type' => 'radio',
            'is_required' => 1,
            'is_active' => 1,
        ]);

        $response->assertSessionHas('success');
        $question = AssessmentQuestion::where('code', 'budget_plan')->first();
        $this->assertNotNull($question);
        $this->assertSame('Berapa anggaran yang kamu siapkan untuk KB?', $question->question);

        // Update
        $updateResponse = $this->actingAs($admin)->put('/admin/smart-kb/questions/'.$question->id, [
            'step_order' => 6,
            'code' => 'budget_plan_updated',
            'question' => 'Berapa estimasi biaya yang diinginkan?',
            'description' => 'Diperbarui',
            'input_type' => 'radio',
            'is_required' => 1,
            'is_active' => 1,
        ]);

        $updateResponse->assertSessionHas('success');
        $this->assertSame('Berapa estimasi biaya yang diinginkan?', $question->fresh()->question);

        // Delete
        $deleteResponse = $this->actingAs($admin)->delete('/admin/smart-kb/questions/'.$question->id);
        $deleteResponse->assertSessionHas('success');
        $this->assertNull(AssessmentQuestion::find($question->id));
    }

    public function test_admin_can_manage_options_and_rules(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $method = KbMethod::first() ?? KbMethod::create([
            'name' => 'IUD Tembaga',
            'slug' => 'iud-tembaga',
            'category' => 'IUD / AKDR',
            'duration_label' => '5-10 tahun',
            'effectiveness_rate' => '99%',
            'short_summary' => 'IUD non-hormon',
            'how_it_works' => 'Mencegah pembuahan',
            'is_hormonal' => false,
            'breastfeeding_safe' => true,
            'is_popular' => true,
            'is_active' => true,
        ]);

        $question = AssessmentQuestion::create([
            'step_order' => 10,
            'code' => 'test_feature',
            'question' => 'Pertanyaan Tes Fitur',
            'input_type' => 'radio',
            'is_active' => true,
        ]);

        // Create Option with initial rule
        $response = $this->actingAs($admin)->post('/admin/smart-kb/options', [
            'question_id' => $question->id,
            'label' => 'Opsi Pilihan Uji Coba',
            'value' => 'opsi_uji_coba',
            'target_type' => 'category',
            'target_value' => $method->category,
            'score_impact' => 25,
            'explanation' => 'Alasan skor uji coba bertambah 25 poin.',
        ]);

        $response->assertSessionHas('success');
        $option = AssessmentOption::where('question_id', $question->id)->where('value', 'opsi_uji_coba')->first();
        $this->assertNotNull($option);
        $this->assertCount(1, $option->rules);
        $this->assertSame(25, $option->rules->first()->score_impact);

        // Add another rule to this option
        $ruleResponse = $this->actingAs($admin)->post('/admin/smart-kb/rules', [
            'option_id' => $option->id,
            'target_type' => 'method',
            'kb_method_id' => $method->id,
            'score_impact' => 10,
            'explanation' => 'Tambahan 10 poin untuk metode spesifik.',
        ]);
        $ruleResponse->assertSessionHas('success');
        $this->assertCount(2, $option->fresh()->rules);

        // Update Option
        $optUpdate = $this->actingAs($admin)->put('/admin/smart-kb/options/'.$option->id, [
            'label' => 'Opsi Pilihan Uji Coba Diperbarui',
            'value' => 'opsi_uji_coba',
            'is_active' => 1,
        ]);
        $optUpdate->assertSessionHas('success');
        $this->assertSame('Opsi Pilihan Uji Coba Diperbarui', $option->fresh()->label);

        // Clean up
        $question->delete();
    }

    public function test_assessment_requires_participant_name_and_all_questions_answered(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $questions = AssessmentQuestion::with('activeOptions')
            ->where('is_active', true)
            ->orderBy('step_order')
            ->get();

        // Missing participant_name and missing answers
        $emptyResponse = $this->actingAs($user)->post('/tes-kb-cocok', [
            'from_wizard' => '1',
        ]);
        $emptyResponse->assertSessionHasErrors('participant_name');

        if ($questions->isNotEmpty()) {
            $emptyResponse->assertSessionHasErrors($questions->first()->code);
        }
    }

    public function test_user_can_submit_assessment_and_receive_personalized_rule_based_recommendations(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $questions = AssessmentQuestion::with('activeOptions')
            ->where('is_active', true)
            ->orderBy('step_order')
            ->get();

        $response = $this->actingAs($user)->get('/tes-kb-cocok');
        $response->assertStatus(200);
        $response->assertSee('Smart KB – Tes Kecocokan');
        $response->assertSee('masukkan nama lengkapmu');

        $payload = [
            'from_wizard' => '1',
            'participant_name' => 'Siti Rahmawati',
        ];

        foreach ($questions as $question) {
            $firstOption = $question->activeOptions->first();
            if (! $firstOption) {
                continue;
            }
            $payload[$question->code] = $question->input_type === 'checkbox'
                ? [$firstOption->value]
                : $firstOption->value;
        }

        if ($questions->isEmpty()) {
            $payload['purpose'] = 'Menunda kehamilan';
            $payload['duration'] = 'Jangka panjang (3 tahun atau lebih)';
            $payload['preference'] = 'Tidak ingin mengingat penggunaan setiap hari';
            $payload['hormonal'] = 'Lebih memilih metode non-hormonal';
            $payload['health_conditions'] = ['Tidak ada kondisi khusus yang saya ketahui'];
        }

        $submitResponse = $this->actingAs($user)->post('/tes-kb-cocok', $payload);

        $submitResponse->assertRedirect();
        $redirectUrl = $submitResponse->headers->get('Location');
        $this->assertStringContainsString('/tes-kb-cocok/hasil/', $redirectUrl);

        $resultResponse = $this->actingAs($user)->get($redirectUrl);
        $resultResponse->assertStatus(200);
        $resultResponse->assertSee('Siti Rahmawati');
        $resultResponse->assertSee('Hasil Tes Kecocokan KB untuk');
        $resultResponse->assertSee('Top 3 Rekomendasi Metode KB');
    }
}
