<?php

namespace App\Listeners;

use App\Events\StockRunningLow;
use App\Jobs\SendLowStockAlert;

class AlertWarehouse
{
    public function handle(StockRunningLow $event): void
    {
        SendLowStockAlert::dispatchSync($event->products);
    }
}
