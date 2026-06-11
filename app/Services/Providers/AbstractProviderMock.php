<?php

declare(strict_types=1);

namespace App\Services\Providers;

use App\Enums\DeliveryResult;
use RuntimeException;

abstract class AbstractProviderMock implements NotificationProviderInterface
{
    public function send(string $recipient, string $body): DeliveryResult
    {
        $markers = config('notifications.markers');

        if (str_contains($body, $markers['retry'])) {
            throw new RuntimeException('Retry error');
        }

        if (str_contains($body, $markers['fail'])) {
            return DeliveryResult::Failed;
        }

        return DeliveryResult::Delivered;
    }
}
