<?php

namespace Database\Factories;

use App\Models\NotificationCampaign;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<NotificationCampaign>
 */
class NotificationCampaignFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(4),
            'message' => fake()->paragraph(),
            'audience' => 'education_subscribers',
            'channel' => 'in_app',
            'scheduled_at' => now()->addDay(),
            'status' => 'scheduled',
            'recipients_count' => 0,
            'sent_at' => null,
            'created_by' => null,
        ];
    }

    public function draft(): static
    {
        return $this->state(fn (array $attributes): array => [
            'scheduled_at' => null,
            'status' => 'draft',
        ]);
    }
}
