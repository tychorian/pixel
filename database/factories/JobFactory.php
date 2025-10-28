<?php

namespace Database\Factories;

use App\Models\Employer;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Job>
 */
class JobFactory extends Factory
{
    /**
     * Define the model's default state.
     * 
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            //
            'employer_id'=>Employer::factory(),
            'title'=>fake()->jobTitle(),
            'salary'=>fake()->randomElement(['SGD 50,000','SGD 15,000','SGD 45,000']),
            'location'=>fake()->randomElement(['remote','onsite']),
            'schedule'=>'Full Time',
            'url'=>fake()->url(),
            'featured'=>false,
        ];
    }
}
