<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\Channel;
use App\Enums\Priority;
use App\Models\NotificationRequest;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<NotificationRequest>
 */
final class NotificationRequestFactory extends Factory
{
    protected $model = NotificationRequest::class;

    public function definition(): array
    {
        return [
            'channel'         => fake()->randomElement(Channel::cases()),
            'priority'        => fake()->randomElement(Priority::cases()),
            'body'            => fake()->sentence(),
            'idempotency_key' => fake()->uuid(),
        ];
    }

    public function sms(): static
    {
        return $this->state(['channel' => Channel::Sms]);
    }

    public function email(): static
    {
        return $this->state(['channel' => Channel::Email]);
    }

    public function transactional(): static
    {
        return $this->state(['priority' => Priority::Transactional]);
    }

    public function marketing(): static
    {
        return $this->state(['priority' => Priority::Marketing]);
    }
}
