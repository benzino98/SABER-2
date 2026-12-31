<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class MdaFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->unique()->company().' Agency';

        return [
            'name' => $name,
            'acronym' => strtoupper(Str::random(4)),
            'slug' => Str::slug($name).'-'.Str::random(4),
            'description' => fake()->sentence(),
            'address' => fake()->address(),
            'phone' => '+234-800-'.fake()->numerify('###-####'),
            'email' => fake()->safeEmail(),
            'office_hours' => 'Mon-Fri, 08:00-16:00',
            'is_active' => true,
            'is_grm_operational' => true,
            'is_demo_record' => true,
        ];
    }
}
