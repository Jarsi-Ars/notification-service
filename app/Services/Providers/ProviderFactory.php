<?php

declare(strict_types=1);

namespace App\Services\Providers;

use App\Enums\Channel;

final class ProviderFactory
{
    public function getProviderByChannel(Channel $channel): NotificationProviderInterface
    {
        return match ($channel) {
            Channel::Sms   => app(SmsProviderMock::class),
            Channel::Email => app(EmailProviderMock::class),
        };
    }
}
