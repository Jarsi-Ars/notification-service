<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Enums\IdempotencyState;
use App\Services\IdempotencyService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

final class EnsureIdempotency
{
    public function __construct(
        private readonly IdempotencyService $idempotency,
    ) { }

    public function handle(Request $request, Closure $next): Response
    {
        $key = $request->header('Idempotency-Key');
        if (!is_string($key) || $key === '') {
            return response()->json(['message' => 'Idempotency-Key header is required'], 400);
        }

        $fingerprint = hash('sha256', $request->getContent());
        $result = $this->idempotency->reserve($key, $fingerprint);

        switch ($result->state) {
            case IdempotencyState::InProgress:
                return response()->json(['message' => 'Request with this Idempotency-Key is in progress'], 409);

            case IdempotencyState::Mismatch:
                return response()->json(['message' => 'Idempotency-Key reused with a different payload'], 422);

            case IdempotencyState::Completed:
                return response($result->body, $result->status)
                    ->header('Content-Type', 'application/json')
                    ->header('Idempotency-Replayed', 'true');

            case IdempotencyState::Acquired:
                break;
        }

        try {
            $response = $next($request);
        } catch (Throwable $e) {
            $this->idempotency->release($key);
            throw $e;
        }

        $status = $response->getStatusCode();
        if ($status >= 200 && $status < 300) {
            $this->idempotency->complete($key, $fingerprint, $status, (string) $response->getContent());
        } else {
            $this->idempotency->release($key);
        }

        return $response;
    }
}
