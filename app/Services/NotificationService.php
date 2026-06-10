<?php

declare(strict_types=1);

namespace App\Services;

use App\DTO\NotificationDispatchDTO;
use App\Enums\MessageStatus;
use App\Jobs\SendNotificationJob;
use App\Models\NotificationRequest;
use Illuminate\Support\Facades\DB;

final class NotificationService
{
    public function dispatch(NotificationDispatchDTO $data): NotificationRequest
    {
        $notificationRequest = DB::transaction(function () use ($data) {
            $notificationRequest = NotificationRequest::create([
                'channel'  => $data->channel,
                'priority' => $data->priority,
                'body'     => $data->body,
            ]);

            $rows = array_map(fn (int $subscriberId) => [
                'subscriber_id' => $subscriberId,
                'status'        => MessageStatus::Queued->value,
            ], $data->subscriberIds);

            $notificationRequest->messages()->createMany($rows);

            return $notificationRequest;
        });

        foreach ($notificationRequest->messages as $message) {
            SendNotificationJob::dispatch($message->id)->onQueue($data->priority->queue());
        }

        return $notificationRequest;
    }
}
