<?php

use App\Enums\OrderStatus;
use App\Jobs\SendDiscountAlerts;
use App\Jobs\SendOrderConfirmationEmail;
use App\Mail\OrderConfirmedMail;
use App\Mail\ProductDiscountedMail;
use App\Models\Order;
use App\Models\Product;
use App\Services\OrderStatusService;
use Illuminate\Mail\MailManager;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mailer\Exception\TransportException;

it('si falla el envío, el trabajo se reintenta, pasa a failed_jobs y se recupera con queue:retry', function () {
    config(['queue.default' => 'database']);
    Mail::shouldReceive('to')->andThrow(new TransportException('El servidor de correo no responde.'));
    $order = Order::factory()->pending()->create();
    $order->addProduct(Product::factory()->create(['stock' => 20]));

    app(OrderStatusService::class)->change($order, OrderStatus::Confirmed);

    foreach ([1, 2, 3] as $attempt) {
        $this->artisan('queue:work', ['--once' => true]);
        $this->travel(2)->minutes();
    }

    expect(DB::table('jobs')->count())->toBe(0)
        ->and(DB::table('failed_jobs')->count())->toBe(1)
        ->and(DB::table('failed_jobs')->value('exception'))->toContain('El servidor de correo no responde.');

    Mail::swap(new MailManager(app()));
    Mail::fake();

    $this->artisan('queue:retry', ['id' => ['all']])->assertSuccessful();
    $this->artisan('queue:work', ['--once' => true])->assertSuccessful();

    Mail::assertSent(OrderConfirmedMail::class, 1);
    expect(DB::table('jobs')->count())->toBe(0)
        ->and(DB::table('failed_jobs')->count())->toBe(0);
});

it('los trabajos en cola tienen reintentos limitados y espera entre intentos', function () {
    $job = new SendOrderConfirmationEmail(Order::factory()->create());

    expect($job->tries)->toBe(3)
        ->and($job->backoff)->toBe([10, 60]);
});

it('si un trabajo se ejecuta dos veces, el correo no se repite', function () {
    Mail::fake();
    $order = Order::factory()->create();
    $product = Product::factory()->create(['price' => 100, 'discount_price' => 80]);
    customer()->wishlist()->attach($product->id, ['notify_on_discount' => true]);

    (new SendOrderConfirmationEmail($order))->handle();
    (new SendOrderConfirmationEmail($order))->handle();
    (new SendDiscountAlerts($product))->handle();
    (new SendDiscountAlerts($product))->handle();

    Mail::assertSent(OrderConfirmedMail::class, 1);
    Mail::assertSent(ProductDiscountedMail::class, 1);
});
