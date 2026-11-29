<?php

namespace App\Events;

use App\Models\Product;
use Illuminate\Foundation\Events\Dispatchable;

class ProductDiscounted
{
    use Dispatchable;

    public function __construct(public Product $product)
    {
    }
}
