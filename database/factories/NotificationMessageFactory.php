<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\MessageStatus;
use App\Models\NotificationMessage;
use App\Models\NotificationRequest;
use App\Models\Subscriber;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<NotificationMessage>
 */
final class NotificationMessageFactory extends Factory
{
    protected $model = NotificationMessage::class;

    public function definition(): array
    {
        return [
            'notification_request_id' => NotificationRequest::factory(),
            'subscriber_id'           => Subscriber::factory(),
            'status'                  => fake()->randomElement(MessageStatus::cases()),
        ];
    }

    public function queued(): static
    {
        return $this->state(['status' => MessageStatus::Queued]);
    }

    public function sent(): static
    {
        return $this->state(['status' => MessageStatus::Sent]);
    }

    public function delivered(): static
    {
        return $this->state(['status' => MessageStatus::Delivered]);
    }

    public function failed(): static
    {
        return $this->state(['status' => MessageStatus::Failed]);
    }
}
