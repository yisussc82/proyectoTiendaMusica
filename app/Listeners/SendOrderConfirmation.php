<?php

namespace App\Listeners;

use App\Events\OrderConfirmed;
use App\Jobs\SendOrderConfirmationEmail;

class SendOrderConfirmation
{
    public function handle(OrderConfirmed $event): void
    {
        SendOrderConfirmationEmail::dispatch($event->order);
    }
}
