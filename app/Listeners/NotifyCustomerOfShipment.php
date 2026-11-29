<?php

namespace App\Listeners;

use App\Events\OrderShipped;
use App\Jobs\SendShipmentEmail;

class NotifyCustomerOfShipment
{
    public function handle(OrderShipped $event): void
    {
        SendShipmentEmail::dispatch($event->order);
    }
}
