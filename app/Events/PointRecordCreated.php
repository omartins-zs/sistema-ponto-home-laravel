<?php

namespace App\Events;

use App\Models\PointRecord;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PointRecordCreated
{
    use Dispatchable, SerializesModels;

    public function __construct(public PointRecord $pointRecord) {}
}
