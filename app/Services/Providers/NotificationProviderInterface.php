<?php

declare(strict_types=1);

namespace App\Services\Providers;

use App\Enums\DeliveryResult;

interface NotificationProviderInterface
{
    public function send(string $recipient, string $body): DeliveryResult;
}
