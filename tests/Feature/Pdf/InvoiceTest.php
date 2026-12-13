<?php

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Product;

it('el cliente descarga la factura en PDF de un pedido pagado', function () {
    $user = customer();
    $user->update(['locale' => 'es']);
    $order = Order::factory()->for($user)->create(['status' => OrderStatus::Paid]);
    $order->addProduct(Product::factory()->create(['name' => 'Bajo Fender Jazz']), 2);
    $order->recalculateTotal();

    $response = $this->actingAs($user)->get(route('account.orders.invoice', $order));

    $response->assertOk()
        ->assertHeader('Content-Type', 'application/pdf')
        ->assertDownload("factura-{$order->order_number}.pdf");

    expect(substr($response->getContent(), 0, 4))->toBe('%PDF');
});

it('no hay factura de un pedido pendiente ni de un pedido de otro cliente', function () {
    $user = customer();
    $pending = Order::factory()->for($user)->create(['status' => OrderStatus::Pending]);
    $otherPaid = Order::factory()->create(['status' => OrderStatus::Paid]);

    $this->actingAs($user);

    $this->get(route('account.orders.invoice', $pending))->assertForbidden();
    $this->get(route('account.orders.invoice', $otherPaid))->assertForbidden();
});

it('la factura muestra las líneas, el total y el IVA incluido', function () {
    $user = customer();
    $order = Order::factory()->for($user)->create(['status' => OrderStatus::Paid, 'shipping_cost' => 0]);
    $order->addProduct(Product::factory()->create(['name' => 'Teclado Nord', 'price' => 1210, 'discount_price' => null]));
    $order->recalculateTotal();

    $html = view('pdf.invoice', ['order' => $order->fresh(['items', 'user.client']), 'vatRate' => 21])->render();

    expect($html)->toContain('Teclado Nord')
        ->toContain('1.210,00 €')
        ->toContain('1.000,00 €')
        ->toContain('210,00 €');
});
