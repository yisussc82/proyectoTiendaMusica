<?php

namespace App\Events;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Events\Dispatchable;

class StockRunningLow
{
    use Dispatchable;

    public function __construct(public Collection $products)
    {
    }
}
