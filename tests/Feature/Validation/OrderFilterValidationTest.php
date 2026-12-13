<?php

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Role;

it('la fecha hasta no puede ser anterior a la fecha desde', function () {
    $this->actingAs(userWithRole(Role::ADMIN))
        ->get(route('panel.orders.index', ['from' => '2026-10-20', 'to' => '2026-10-01']))
        ->assertSessionHasErrors(['to']);
});

it('se puede filtrar solo con la fecha hasta', function () {
    $old = Order::factory()->create(['created_at' => '2026-09-15']);
    $new = Order::factory()->create(['created_at' => '2026-10-20']);

    $this->actingAs(userWithRole(Role::ADMIN))
        ->get(route('panel.orders.index', ['to' => '2026-09-30']))
        ->assertOk()
        ->assertSessionHasNoErrors()
        ->assertSee($old->order_number)
        ->assertDontSee($new->order_number);
});

it('tras un error en el filtro se conservan los datos escritos y sale el mensaje', function () {
    $filters = ['status' => 'paid', 'from' => '2026-10-20', 'to' => '2026-10-01'];

    $this->actingAs(userWithRole(Role::ADMIN))
        ->withSession(['locale' => 'es'])
        ->from(route('panel.orders.index'))
        ->get(route('panel.orders.index', $filters))
        ->assertRedirect(route('panel.orders.index'))
        ->assertSessionHasErrors(['to' => 'La fecha «hasta» no puede ser anterior a la fecha «desde».'])
        ->assertSessionHasInput($filters);
});

it('el filtro por estado solo muestra los pedidos de ese estado', function () {
    $paid = Order::factory()->create(['status' => OrderStatus::Paid]);
    $cancelled = Order::factory()->create(['status' => OrderStatus::Cancelled]);

    $this->actingAs(userWithRole(Role::ADMIN))
        ->get(route('panel.orders.index', ['status' => 'paid']))
        ->assertOk()
        ->assertSee($paid->order_number)
        ->assertDontSee($cancelled->order_number);
});
