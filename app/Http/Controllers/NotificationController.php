<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\DTO\NotificationDispatchDTO;
use App\Services\NotificationService;
use Illuminate\Http\JsonResponse;

final class NotificationController extends Controller
{
    public function __construct(
        private readonly NotificationService $notificationService,
    ) { }

    public function store(NotificationDispatchDTO $dto): JsonResponse
    {
        $this->notificationService->dispatch($dto);

        return response()->json($dto);
    }
}
