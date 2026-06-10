<?php

declare(strict_types=1);

namespace App\Enums;

enum Priority: string
{
    case Transactional = 'transactional';
    case Marketing = 'marketing';

    public function queue(): string
    {
        return match ($this) {
            self::Transactional => 'notifications-transactional',
            self::Marketing     => 'notifications-marketing',
        };
    }
}
