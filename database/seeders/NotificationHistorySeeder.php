<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\MessageStatus;
use App\Models\NotificationMessage;
use App\Models\NotificationRequest;
use App\Models\Subscriber;
use Illuminate\Database\Seeder;

final class NotificationHistorySeeder extends Seeder
{
    public function run(): void
    {
        $target = Subscriber::first();
        $samples = [
            [NotificationRequest::factory()->sms()->transactional()->create(),   MessageStatus::Queued],
            [NotificationRequest::factory()->sms()->marketing()->create(),       MessageStatus::Sent],
            [NotificationRequest::factory()->email()->transactional()->create(), MessageStatus::Delivered],
            [NotificationRequest::factory()->email()->marketing()->create(),     MessageStatus::Failed],
        ];

        foreach ($samples as [$request, $status]) {
            NotificationMessage::factory()->create([
                'notification_request_id' => $request->id,
                'subscriber_id'           => $target->id,
                'status'                  => $status,
            ]);
        }

        $other = Subscriber::where('id', '!=', $target->id)->first();
        if ($other) {
            NotificationMessage::factory()->count(2)->create([
                'subscriber_id' => $other->id,
            ]);
        }
    }
}
