<?php

namespace App\Jobs;

use App\Mail\OrderCancelledMail;
use App\Models\Order;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class SendCancellationEmail
{
    use Queueable;

    public function __construct(public Order $order)
    {
    }

    public function handle(): void
    {
        Mail::to($this->order->user)->send(new OrderCancelledMail($this->order));
    }
}
