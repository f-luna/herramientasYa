<?php

namespace Database\Factories;

use App\Models\Tool;
use App\Models\ToolImage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ToolImage>
 */
class ToolImageFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tool_id' => Tool::factory(),
            'path' => 'tools/'.fake()->uuid().'.jpg',
            'alt_text' => fake()->sentence(6),
            'is_cover' => false,
            'sort_order' => 0,
        ];
    }

    public function cover(): static
    {
        return $this->state(fn () => [
            'is_cover' => true,
        ]);
    }
}
