<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use OpenApi\Attributes as OA;

#[OA\Info(
    version: '1.0.0',
    title: 'Notification Service API',
    description: 'Микросервис массовых SMS/Email-уведомлений с приоритетными очередями.',
)]
#[OA\Server(url: L5_SWAGGER_CONST_HOST, description: 'Локальный сервер')]
abstract class Controller
{
    //
}
