<?php

use App\Enums\OrderStatus;
use App\Mail\LowStockAlertMail;
use App\Models\Order;
use App\Models\Product;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

it('stock:check avisa a almacén cuando hay productos con poco stock', function () {
    Mail::fake();
    $warehouse = userWithRole(Role::WAREHOUSE);
    $low = Product::factory()->create(['stock' => 1]);
    Product::factory()->create(['stock' => 40]);

    $this->artisan('stock:check')
        ->expectsOutput('Aviso de stock bajo enviado: 1 productos.')
        ->assertSuccessful();

    Mail::assertSent(LowStockAlertMail::class, fn ($mail) => $mail->hasTo($warehouse->email) && $mail->products->contains($low));
});

it('stock:check no envía nada si el stock está bien', function () {
    Mail::fake();
    Product::factory()->create(['stock' => 40]);

    $this->artisan('stock:check')
        ->expectsOutput('Todo el stock está bien: no se ha enviado ningún aviso.')
        ->assertSuccessful();

    Mail::assertNothingSent();
});

it('stock:check falla si el umbral no es válido', function () {
    $this->artisan('stock:check', ['--threshold' => 'poco'])->assertFailed();
});

it('el administrador lanza stock:check desde el panel', function () {
    Mail::fake();
    Product::factory()->create(['stock' => 1]);

    $this->actingAs(userWithRole(Role::ADMIN))
        ->post(route('panel.maintenance.check-stock'))
        ->assertRedirect()
        ->assertSessionHas('flash.banner', 'Aviso de stock bajo enviado: 1 productos.');

    Mail::assertSent(LowStockAlertMail::class);
});

it('orders:summary resume solo los pedidos de los días indicados', function () {
    Order::factory()->create(['status' => OrderStatus::Paid, 'total' => 100]);
    Order::factory()->create(['status' => OrderStatus::Paid, 'total' => 100, 'created_at' => now()->subDays(60)]);

    $this->artisan('orders:summary', ['--days' => 30])
        ->expectsOutput('Pedidos de los últimos 30 días: 1')
        ->assertSuccessful();
});

it('orders:summary falla si los días no son válidos', function () {
    $this->artisan('orders:summary', ['--days' => 0])->assertFailed();
});

it('users:assign-role asigna un rol a un usuario', function () {
    $user = User::factory()->create();

    $this->artisan('users:assign-role', ['email' => $user->email, 'role' => Role::SUPPORT])
        ->assertSuccessful();

    expect($user->fresh()->hasRole(Role::SUPPORT))->toBeTrue();
});

it('users:assign-role falla con un rol o un email que no existen', function () {
    $user = User::factory()->create();

    $this->artisan('users:assign-role', ['email' => $user->email, 'role' => 'jefe'])->assertFailed();
    $this->artisan('users:assign-role', ['email' => 'nadie@example.com', 'role' => Role::ADMIN])->assertFailed();
});
