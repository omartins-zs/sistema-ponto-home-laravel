<?php

namespace App\Listeners;

use App\Events\PointRecordCreated;
use App\Jobs\SendPointRecordNotificationJob;

class NotifyGoogleChatListener
{
    public function handle(PointRecordCreated $event): void
    {
        SendPointRecordNotificationJob::dispatch($event->pointRecord);
    }
}
