<?php

declare(strict_types=1);

use App\Http\Controllers\NotificationController;
use App\Http\Controllers\SubscriberStatusController;
use Illuminate\Support\Facades\Route;

Route::post('/notifications', [NotificationController::class, 'store'])
    ->middleware('idempotency');

Route::get('/subscribers/{subscriber}/notifications', [SubscriberStatusController::class, 'index']);
