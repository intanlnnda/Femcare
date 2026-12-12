<?php

namespace Database\Factories;

use App\Models\EducationArticle;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EducationArticle>
 */
class EducationArticleFactory extends Factory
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
            'slug' => fake()->unique()->slug(),
            'category' => 'Dasar KB',
            'author_name' => 'Tim Edukasi FemCare',
            'summary' => fake()->paragraph(),
            'content' => fake()->paragraphs(3, true),
            'source_reference' => fake()->sentence(),
            'status' => 'draft',
            'created_by' => null,
            'reviewed_by' => null,
            'published_at' => null,
        ];
    }

    public function published(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => 'published',
            'published_at' => now(),
        ]);
    }
}
