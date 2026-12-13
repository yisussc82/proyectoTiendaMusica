<?php

namespace App\Jobs;

use App\Mail\OrderShippedMail;
use App\Models\Order;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class SendShipmentEmail implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public array $backoff = [10, 60];

    public function __construct(public Order $order)
    {
    }

    public function handle(): void
    {
        $key = "mail:order-shipped:{$this->order->id}";

        if (Cache::has($key)) {
            return;
        }

        Mail::to($this->order->user)->send(new OrderShippedMail($this->order));

        Cache::forever($key, true);
    }

    public function failed(Throwable $exception): void
    {
        Log::error('No se pudo enviar el correo de pedido enviado.', [
            'order' => $this->order->order_number,
            'error' => $exception->getMessage(),
        ]);
    }
}
