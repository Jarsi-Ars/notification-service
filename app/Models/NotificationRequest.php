<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\Channel;
use App\Enums\Priority;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

final class NotificationRequest extends Model
{
    use HasFactory;

    protected $fillable = ['channel', 'priority', 'body', 'idempotency_key'];

    protected function casts(): array
    {
        return [
            'channel'  => Channel::class,
            'priority' => Priority::class,
        ];
    }

    public function messages(): HasMany
    {
        return $this->hasMany(NotificationMessage::class);
    }
}
