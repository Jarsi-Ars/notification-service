<?php

declare(strict_types=1);

namespace App\Enums;

use App\Models\Subscriber;

enum Channel: string
{
    case Sms = 'sms';
    case Email = 'email';

    public function recipient(Subscriber $subscriber): ?string
    {
        return match ($this) {
            self::Sms   => $subscriber->phone,
            self::Email => $subscriber->email,
        };
    }
}
