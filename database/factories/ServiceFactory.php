<?php

namespace Database\Factories;

use App\Enums\ContentStatus;
use App\Models\Mda;
use App\Models\ServiceCategory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ServiceFactory extends Factory
{
    public function definition(): array
    {
        $title = 'How to '.fake()->words(4, true);

        return [
            'service_category_id' => ServiceCategory::factory(),
            'lead_mda_id' => Mda::factory(),
            'title' => $title,
            'slug' => Str::slug($title).'-'.Str::random(4),
            'summary' => fake()->paragraph(),
            'status' => ContentStatus::Published->value,
            'version' => 1,
            'published_at' => now(),
            'is_demo_record' => true,
        ];
    }
}
