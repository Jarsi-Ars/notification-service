<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\MessageStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class NotificationMessage extends Model
{
    use HasFactory;

    protected $fillable = ['notification_request_id', 'subscriber_id', 'status'];

    protected function casts(): array
    {
        return [
            'status' => MessageStatus::class,
        ];
    }

    public function request(): BelongsTo
    {
        return $this->belongsTo(NotificationRequest::class, 'notification_request_id');
    }

    public function subscriber(): BelongsTo
    {
        return $this->belongsTo(Subscriber::class);
    }
}
