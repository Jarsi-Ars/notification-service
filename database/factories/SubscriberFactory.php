<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Subscriber;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Subscriber>
 */
final class SubscriberFactory extends Factory
{
    protected $model = Subscriber::class;

    public function definition(): array
    {
        return [
            'name'  => fake()->name(),
            'phone' => fake()->unique()->numerify('+7##########'),
            'email' => fake()->unique()->safeEmail(),
        ];
    }

    public function smsOnly(): static
    {
        return $this->state(['email' => null]);
    }

    public function emailOnly(): static
    {
        return $this->state(['phone' => null]);
    }
}
