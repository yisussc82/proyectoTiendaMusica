<?php

use App\Enums\OrderStatus;
use App\Jobs\SendCancellationEmail;
use App\Jobs\SendDiscountAlerts;
use App\Jobs\SendLowStockAlert;
use App\Jobs\SendOrderConfirmationEmail;
use App\Jobs\SendShipmentEmail;
use App\Mail\LowStockAlertMail;
use App\Mail\OrderCancelledMail;
use App\Mail\OrderConfirmedMail;
use App\Mail\ProductDiscountedMail;
use App\Models\Order;
use App\Models\Product;
use App\Models\Role;
use App\Services\OrderStatusService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;

it('los tres trabajos en segundo plano van a la cola', function () {
    Queue::fake();
    $service = app(OrderStatusService::class);
    $order = Order::factory()->pending()->create();
    $order->addProduct(Product::factory()->create(['stock' => 20]));

    $service->change($order, OrderStatus::Confirmed);
    $service->change($order, OrderStatus::Paid);
    $service->change($order, OrderStatus::Preparing);
    $service->change($order, OrderStatus::Shipped);
    Product::factory()->create(['price' => 100, 'discount_price' => null])->update(['discount_price' => 70]);

    Queue::assertPushed(SendOrderConfirmationEmail::class);
    Queue::assertPushed(SendShipmentEmail::class);
    Queue::assertPushed(SendDiscountAlerts::class);
});

it('la cancelación y el aviso de stock se hacen al momento, sin pasar por la cola', function () {
    Queue::fake();
    Mail::fake();
    $warehouse = userWithRole(Role::WAREHOUSE);
    $service = app(OrderStatusService::class);
    $order = Order::factory()->pending()->create();
    $order->addProduct(Product::factory()->create(['stock' => 6]), 2);

    $service->change($order, OrderStatus::Confirmed);
    $service->change($order, OrderStatus::Cancelled);

    Queue::assertNotPushed(SendCancellationEmail::class);
    Queue::assertNotPushed(SendLowStockAlert::class);
    Mail::assertSent(LowStockAlertMail::class, fn ($mail) => $mail->hasTo($warehouse->email));
    Mail::assertSent(OrderCancelledMail::class, fn ($mail) => $mail->hasTo($order->user->email));
});

it('SendDiscountAlerts solo escribe a quien activó el aviso', function () {
    Mail::fake();
    $product = Product::factory()->create(['price' => 100, 'discount_price' => 80]);
    $wantsNotice = customer();
    $doesNot = customer();
    $wantsNotice->wishlist()->attach($product->id, ['notify_on_discount' => true]);
    $doesNot->wishlist()->attach($product->id, ['notify_on_discount' => false]);

    (new SendDiscountAlerts($product))->handle();

    Mail::assertSent(ProductDiscountedMail::class, 1);
    Mail::assertSent(ProductDiscountedMail::class, fn ($mail) => $mail->hasTo($wantsNotice->email));
});

it('un trabajo en la cola se procesa con queue:work y envía su correo', function () {
    config(['queue.default' => 'database']);
    Mail::fake();
    $order = Order::factory()->pending()->create();
    $order->addProduct(Product::factory()->create(['stock' => 20]));

    app(OrderStatusService::class)->change($order, OrderStatus::Confirmed);

    expect(DB::table('jobs')->count())->toBe(1);
    Mail::assertNothingSent();

    $this->artisan('queue:work', ['--once' => true])->assertSuccessful();

    expect(DB::table('jobs')->count())->toBe(0);
    Mail::assertSent(OrderConfirmedMail::class, fn ($mail) => $mail->hasTo($order->user->email));
});
