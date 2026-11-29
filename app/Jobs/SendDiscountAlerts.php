<?php

namespace App\Jobs;

use App\Mail\ProductDiscountedMail;
use App\Models\Product;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class SendDiscountAlerts implements ShouldQueue
{
    use Queueable;

    public function __construct(public Product $product)
    {
    }

    public function handle(): void
    {
        $users = $this->product->wishlistedBy()
            ->wherePivot('notify_on_discount', true)
            ->get();

        foreach ($users as $user) {
            Mail::to($user)->send(new ProductDiscountedMail($this->product));
        }
    }
}
