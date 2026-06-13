<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\DTO\NotificationDispatchDTO;
use App\Enums\MessageStatus;
use App\Services\NotificationService;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

final class NotificationController extends Controller
{
    public function __construct(
        private readonly NotificationService $notificationService,
    ) { }

    #[OA\Post(
        path: '/api/notifications',
        summary: 'Создать рассылку уведомлений',
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['channel', 'priority', 'body', 'subscriber_ids'],
                properties: [
                    new OA\Property(property: 'channel',        type: 'string', enum: ['sms', 'email'],               example: 'sms'),
                    new OA\Property(property: 'priority',       type: 'string', enum: ['transactional', 'marketing'], example: 'transactional'),
                    new OA\Property(property: 'body',           type: 'string', maxLength: 1000,                      example: 'Ваш заказ доставлен.'),
                    new OA\Property(property: 'subscriber_ids', type: 'array',  items: new OA\Items(type: 'integer'), example: [1, 2, 3]),
                ]
            )
        ),
        tags: ['Notifications'],
        parameters: [
            new OA\Parameter(
                name: 'Idempotency-Key',
                in: 'header',
                required: true,
                description: 'UUID для идемпотентности запроса',
                schema: new OA\Schema(type: 'string', format: 'uuid'),
            ),
        ],
        responses: [
            new OA\Response(
                response: 202,
                description: 'Рассылка принята в очередь',
                content: new OA\JsonContent(properties: [
                    new OA\Property(property: 'request_id', type: 'integer', example: 1),
                    new OA\Property(property: 'status',     type: 'string',  example: 'queued'),
                    new OA\Property(property: 'messages',   type: 'integer', example: 3),
                ])
            ),
            new OA\Response(response: 400, description: 'Отсутствует заголовок Idempotency-Key'),
            new OA\Response(response: 422, description: 'Ошибка валидации'),
        ]
    )]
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
