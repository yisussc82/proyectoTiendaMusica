<?php

use App\Enums\OrderStatus;
use App\Events\OrderCancelled;
use App\Events\OrderConfirmed;
use App\Events\OrderShipped;
use App\Events\ProductDiscounted;
use App\Events\StockRunningLow;
use App\Listeners\AlertWarehouse;
use App\Listeners\NotifyCustomerOfShipment;
use App\Listeners\NotifyWishlistOfDiscount;
use App\Listeners\SendCancellationNotice;
use App\Listeners\SendOrderConfirmation;
use App\Models\Order;
use App\Models\Product;
use App\Services\OrderStatusService;
use Illuminate\Support\Facades\Event;

it('cada evento tiene su listener', function (string $event, string $listener) {
    Event::fake();

    Event::assertListening($event, $listener);
})->with([
    [OrderConfirmed::class, SendOrderConfirmation::class],
    [OrderShipped::class, NotifyCustomerOfShipment::class],
    [OrderCancelled::class, SendCancellationNotice::class],
    [ProductDiscounted::class, NotifyWishlistOfDiscount::class],
    [StockRunningLow::class, AlertWarehouse::class],
]);

it('confirmar, enviar y cancelar un pedido lanzan sus eventos', function () {
    Event::fake([OrderConfirmed::class, OrderShipped::class, OrderCancelled::class]);
    $service = app(OrderStatusService::class);
    $order = Order::factory()->pending()->create();
    $order->addProduct(Product::factory()->create(['stock' => 20]));

    $service->change($order, OrderStatus::Confirmed);
    $service->change($order, OrderStatus::Paid);
    $service->change($order, OrderStatus::Preparing);
    $service->change($order, OrderStatus::Shipped);

    Event::assertDispatched(OrderConfirmed::class, fn ($event) => $event->order->is($order));
    Event::assertDispatched(OrderShipped::class, fn ($event) => $event->order->is($order));
    Event::assertNotDispatched(OrderCancelled::class);

    $other = Order::factory()->pending()->create();
    $service->change($other, OrderStatus::Cancelled);

    Event::assertDispatched(OrderCancelled::class, fn ($event) => $event->order->is($other));
});

it('si al confirmar un producto se queda con poco stock se lanza StockRunningLow', function () {
    Event::fake([StockRunningLow::class]);
    $low = Product::factory()->create(['stock' => 6]);
    $plenty = Product::factory()->create(['stock' => 50]);
    $order = Order::factory()->pending()->create();
    $order->addProduct($low, 2);
    $order->addProduct($plenty, 1);

    app(OrderStatusService::class)->change($order, OrderStatus::Confirmed);

    Event::assertDispatched(StockRunningLow::class, fn ($event) => $event->products->pluck('id')->all() === [$low->id]);
});

it('rebajar un producto lanza ProductDiscounted, pero subir o quitar la rebaja no', function () {
    Event::fake([ProductDiscounted::class]);
    $product = Product::factory()->create(['price' => 100, 'discount_price' => null]);

    $product->update(['discount_price' => 90]);
    $product->update(['discount_price' => 80]);
    $product->update(['discount_price' => 85]);
    $product->update(['discount_price' => null]);

    Event::assertDispatchedTimes(ProductDiscounted::class, 2);
});
