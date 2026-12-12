<?php

namespace Database\Seeders;

use App\Models\NotificationCampaign;
use Illuminate\Database\Seeder;

class NotificationCampaignSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        NotificationCampaign::firstOrCreate(
            ['title' => 'Template informasi edukasi KB'],
            [
                'message' => 'Ada informasi edukasi KB terbaru di FemCare. Baca informasinya dan diskusikan pertanyaan Anda bersama tenaga kesehatan.',
                'audience' => 'education_subscribers',
                'channel' => 'in_app',
                'scheduled_at' => null,
            ],
        );
    }
}
