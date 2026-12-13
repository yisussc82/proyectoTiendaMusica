<?php

namespace App\Jobs;

use App\Mail\ProductDiscountedMail;
use App\Models\Product;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class SendDiscountAlerts implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public array $backoff = [10, 60];

    public function __construct(public Product $product)
    {
    }

    public function handle(): void
    {
        $users = $this->product->wishlistedBy()
            ->wherePivot('notify_on_discount', true)
            ->get();

        foreach ($users as $user) {
            $key = "mail:product-discounted:{$this->product->id}:{$this->product->discount_price}:{$user->id}";

            if (Cache::has($key)) {
                continue;
            }

            Mail::to($user)->send(new ProductDiscountedMail($this->product));

            Cache::forever($key, true);
        }
    }

    public function failed(Throwable $exception): void
    {
        Log::error('No se pudieron enviar los avisos de rebaja.', [
            'product' => $this->product->sku,
            'error' => $exception->getMessage(),
        ]);
    }
}
