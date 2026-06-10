<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\DTO\NotificationDispatchDTO;
use App\Enums\MessageStatus;
use App\Services\NotificationService;
use Illuminate\Http\JsonResponse;

final class NotificationController extends Controller
{
    public function __construct(
        private readonly NotificationService $notificationService,
    ) { }

    public function store(NotificationDispatchDTO $dto): JsonResponse
    {
        $request = $this->notificationService->dispatch($dto);

        return response()->json([
            'request_id' => $request->id,
            'status'     => MessageStatus::Queued->value,
            'messages'   => count($dto->subscriberIds),
        ], 202);
    }
}
