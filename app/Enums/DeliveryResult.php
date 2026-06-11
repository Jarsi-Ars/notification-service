<?php

declare(strict_types=1);

namespace App\Enums;

enum DeliveryResult: string
{
    case Delivered = 'delivered';
    case Failed    = 'failed';
}
