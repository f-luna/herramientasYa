<?php

namespace Database\Factories;

use App\Enums\ToolStatus;
use App\Models\Category;
use App\Models\Tool;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Tool>
 */
class ToolFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = Str::title(fake()->unique()->words(3, true));

        return [
            'category_id' => Category::factory(),
            'name' => $name,
            'slug' => Str::slug($name),
            'short_description' => fake()->sentence(10),
            'description' => collect(fake()->paragraphs(2))->implode("\n\n"),
            'how_to_use' => collect(fake()->sentences(3))->implode(' '),
            'component_key' => 'percentage-calculator',
            'status' => ToolStatus::Draft,
            'is_featured' => false,
            'sort_order' => fake()->numberBetween(0, 50),
            'published_at' => null,
            'search_keywords' => fake()->words(4, true),
            'meta_title' => null,
            'meta_description' => null,
        ];
    }

    public function published(): static
    {
        return $this->state(fn () => [
            'status' => ToolStatus::Published,
            'published_at' => now(),
        ]);
    }

    public function featured(): static
    {
        return $this->state(fn () => [
            'is_featured' => true,
        ]);
    }
}
