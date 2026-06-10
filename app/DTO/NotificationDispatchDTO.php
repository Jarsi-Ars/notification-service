<?php

declare(strict_types=1);

namespace App\DTO;

use App\Enums\Channel;
use App\Enums\Priority;
use Illuminate\Validation\Rule;
use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;

#[MapName(SnakeCaseMapper::class)]
final class NotificationDispatchDTO extends Data
{
    public function __construct(
        public readonly Channel $channel,
        public readonly Priority $priority,
        public readonly string $body,
        /** @var int[] */
        public readonly array $subscriberIds,
    ) {}

    public static function rules(): array
    {
        return [
            'channel'          => ['required', Rule::enum(Channel::class)],
            'priority'         => ['required', Rule::enum(Priority::class)],
            'body'             => ['required', 'string', 'max:1000'],
            'subscriber_ids'   => ['required', 'array', 'min:1'],
            'subscriber_ids.*' => ['integer', 'distinct', 'exists:subscribers,id'],
        ];
    }
}
