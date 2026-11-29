<?php

namespace App\Listeners;

use App\Events\OrderCancelled;
use App\Jobs\SendCancellationEmail;

class SendCancellationNotice
{
    public function handle(OrderCancelled $event): void
    {
        SendCancellationEmail::dispatchSync($event->order);
    }
}
