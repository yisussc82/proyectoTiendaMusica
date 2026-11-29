<?php

use App\Enums\OrderStatus;
use App\Mail\LowStockAlertMail;
use App\Mail\OrderCancelledMail;
use App\Mail\OrderConfirmedMail;
use App\Mail\OrderShippedMail;
use App\Mail\ProductDiscountedMail;
use App\Models\Order;
use App\Models\Product;

it('el correo de pedido confirmado muestra el número, las líneas y el total', function () {
    $order = Order::factory()->create(['shipping_cost' => 0]);
    $order->addProduct(Product::factory()->create(['name' => 'Teclado Nord', 'price' => 500, 'discount_price' => null]), 2);
    $order->recalculateTotal();

    (new OrderConfirmedMail($order->fresh()))
        ->assertHasSubject(__('Order :number confirmed', ['number' => $order->order_number]))
        ->assertSeeInHtml($order->order_number)
        ->assertSeeInHtml('Teclado Nord')
        ->assertSeeInHtml('1.000,00 €');
});

it('el correo de envío muestra la dirección', function () {
    $order = Order::factory()->create(['shipping_city' => 'Sevilla']);

    (new OrderShippedMail($order))
        ->assertSeeInHtml($order->order_number)
        ->assertSeeInHtml('Sevilla');
});

it('el correo de cancelación solo habla de reembolso si el pedido estaba pagado', function () {
    $paid = Order::factory()->create(['status' => OrderStatus::Paid]);
    $pending = Order::factory()->pending()->create();

    (new OrderCancelledMail($paid))->assertSeeInHtml('refund');
    (new OrderCancelledMail($pending))->assertDontSeeInHtml('refund');
});

it('el correo de rebaja muestra el producto y el nuevo precio', function () {
    $product = Product::factory()->create(['name' => 'Bajo Fender Jazz', 'price' => 900, 'discount_price' => 750]);

    (new ProductDiscountedMail($product))
        ->assertSeeInHtml('Bajo Fender Jazz')
        ->assertSeeInHtml('750,00 €');
});

it('el correo de stock bajo lista los productos', function () {
    $products = Product::factory(2)->create(['stock' => 1]);

    (new LowStockAlertMail($products))
        ->assertSeeInHtml($products[0]->sku)
        ->assertSeeInHtml($products[1]->sku);
});
