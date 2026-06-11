<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Enums\DeliveryResult;
use App\Enums\MessageStatus;
use App\Models\NotificationMessage;
use App\Services\Providers\ProviderFactory;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Throwable;

final class SendNotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public function __construct(public readonly int $messageId) { }

    public function handle(ProviderFactory $providers): void
    {
        $message = NotificationMessage::with('request', 'subscriber')->find($this->messageId);

        if ($message->status->isTerminal()) {
            return;
        }

        $request   = $message->request;
        $provider  = $providers->getProviderByChannel($request->channel);
        $recipient = $request->channel->recipient($message->subscriber);

        $this->transition($message, MessageStatus::Sent);

        $result = $provider->send($recipient, $request->body);

        $this->transition($message, $result === DeliveryResult::Delivered
            ? MessageStatus::Delivered
            : MessageStatus::Failed);
    }

    public function failed(Throwable $e): void
    {
        // закончились retry попытки, поэтому failed
        $updated = NotificationMessage::where('id', $this->messageId)
            ->whereNotIn('status', [MessageStatus::Delivered->value, MessageStatus::Failed->value])
            ->update(['status' => MessageStatus::Failed->value]);

        if ($updated) {
            Log::channel('notifications')->warning('retries exhausted → failed', [
                'message_id' => $this->messageId,
                'error'      => $e->getMessage(),
            ]);
        }
    }

    private function transition(NotificationMessage $message, MessageStatus $to): void
    {
        Log::channel('notifications')->info('status changed', [
            'message_id' => $message->id,
            'channel'    => $message->request->channel->value,
            'recipient'  => $message->request->channel->recipient($message->subscriber),
            'from'       => $message->status->value,
            'to'         => $to->value,
        ]);

        $message->update(['status' => $to]);
    }
}
