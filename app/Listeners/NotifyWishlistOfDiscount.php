<?php

namespace App\Listeners;

use App\Events\ProductDiscounted;
use App\Jobs\SendDiscountAlerts;

class NotifyWishlistOfDiscount
{
    public function handle(ProductDiscounted $event): void
    {
        SendDiscountAlerts::dispatch($event->product);
    }
}
