<?php

declare(strict_types=1);

namespace App\Enums;

enum IdempotencyState
{
    case Acquired;    // ключ занят впервые значит выполняем запрос
    case InProgress;  // запрос с этим ключом обрабатывается
    case Completed;   // результат уже есть в Redis
    case Mismatch;    // тот же ключ, но другое тело запроса
}
