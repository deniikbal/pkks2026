<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Document>
 */
class DocumentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $hasFile = fake()->boolean(70);

        return [
            'category_id' => \App\Models\Category::factory(),
            'name' => fake()->words(rand(2, 4), true),
            'title' => fake()->sentence(rand(3, 6)),
            'file' => $hasFile ? 'documents/sample-' . fake()->uuid() . '.pdf' : null,
            'link' => !$hasFile && fake()->boolean(80) ? fake()->url() : null,
            'description' => fake()->paragraph(),
            'order' => fake()->numberBetween(0, 100),
            'is_active' => true,
        ];
    }

    public function withFile(): static
    {
        return $this->state(fn (array $attributes) => [
            'file' => 'documents/sample-' . fake()->uuid() . '.pdf',
            'link' => null,
        ]);
    }

    public function withLink(): static
    {
        return $this->state(fn (array $attributes) => [
            'file' => null,
            'link' => 'https://www.w3.org/WAI/ER/tests/xhtml/testfiles/resources/pdf/dummy.pdf',
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
