<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

final class Subscriber extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'phone', 'email'];

    public function messages(): HasMany
    {
        return $this->hasMany(NotificationMessage::class);
    }
}
