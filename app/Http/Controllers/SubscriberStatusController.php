<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Resources\NotificationMessageResource;
use App\Models\Subscriber;
use App\Services\StatusService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use OpenApi\Attributes as OA;

final class SubscriberStatusController extends Controller
{
    public function __construct(private readonly StatusService $statusService) { }

    #[OA\Get(
        path: '/api/subscribers/{subscriber}/notifications',
        summary: 'История уведомлений подписчика',
        tags: ['Notifications'],
        parameters: [
            new OA\Parameter(
                name: 'subscriber',
                in: 'path',
                required: true,
                description: 'ID подписчика',
                schema: new OA\Schema(type: 'integer', example: 1),
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Список уведомлений подписчика',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(
                                schema: 'NotificationMessageItem',
                                properties: [
                                    new OA\Property(property: 'id',         type: 'integer', example: 1),
                                    new OA\Property(property: 'request_id', type: 'integer', example: 3),
                                    new OA\Property(property: 'channel',    type: 'string',  enum: ['sms', 'email'], example: 'sms'),
                                    new OA\Property(property: 'body',       type: 'string',  example: 'Ваш заказ доставлен.'),
                                    new OA\Property(property: 'priority',   type: 'string',  enum: ['transactional', 'marketing'], example: 'transactional'),
                                    new OA\Property(property: 'status',     type: 'string',  enum: ['queued', 'sent', 'delivered', 'failed'], example: 'delivered'),
                                    new OA\Property(property: 'created_at', type: 'string',  format: 'date-time'),
                                    new OA\Property(property: 'updated_at', type: 'string',  format: 'date-time'),
                                ]),
                        ),
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Подписчик не найден'),
        ]
    )]
    public function index(Subscriber $subscriber): AnonymousResourceCollection
    {
        $messages = $this->statusService->getHistory($subscriber);

        return NotificationMessageResource::collection($messages);
    }
}
