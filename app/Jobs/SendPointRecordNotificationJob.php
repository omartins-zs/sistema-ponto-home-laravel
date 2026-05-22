<?php

namespace App\Jobs;

use App\Models\PointRecord;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SendPointRecordNotificationJob implements ShouldQueue
{
    use Queueable;

    public function __construct(public PointRecord $pointRecord) {}

    public function handle(): void
    {
        $webhookUrl = config('services.google_chat.webhook_url');

        if (blank($webhookUrl)) {
            return;
        }

        $message = sprintf(
            '(%s) %s%s',
            $this->pointRecord->employee_code,
            $this->pointRecord->employee_name,
            $this->pointRecord->status->notificationMessage()
        );

        $response = Http::withHeaders(['Content-Type' => 'application/json'])
            ->post($webhookUrl, ['text' => $message]);

        if ($response->failed()) {
            Log::warning('Falha ao enviar notificação Google Chat.', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);
        }
    }
}
