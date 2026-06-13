<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Subscriber;
use Illuminate\Database\Eloquent\Collection;

final class StatusService
{
    public function getHistory(Subscriber $subscriber): Collection
    {
        return $subscriber->messages()
            ->with('request')
            ->latest()
            ->get();
    }
}
