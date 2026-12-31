<?php

namespace Database\Factories;

use App\Enums\ContentStatus;
use App\Models\Mda;
use App\Models\ServiceCategory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class PublicationFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->sentence(5);

        return [
            'title' => $title,
            'slug' => Str::slug($title).'-'.Str::random(4),
            'description' => fake()->paragraph(),
            'service_category_id' => ServiceCategory::factory(),
            'document_type' => 'Guide',
            'mda_id' => Mda::factory(),
            'publication_date' => now()->toDateString(),
            'status' => ContentStatus::Published->value,
            'is_demo_record' => true,
        ];
    }
}
