<?php

use App\Enums\OrderStatus;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Role;
use App\Services\SalesReportService;
use Illuminate\Support\Carbon;

it('el informe suma las ventas del periodo y deja fuera las canceladas y las de fuera de fechas', function () {
    $guitars = Category::factory()->create(['name' => 'Guitarras']);
    $guitar = Product::factory()->for($guitars)->create(['name' => 'Guitarra Strat', 'price' => 500, 'discount_price' => null]);
    $pick = Product::factory()->create(['name' => 'Púas', 'price' => 10, 'discount_price' => null]);

    $paid = Order::factory()->create(['status' => OrderStatus::Paid, 'shipping_cost' => 0, 'created_at' => '2026-11-10 10:00:00']);
    $paid->addProduct($guitar, 2);
    $paid->addProduct($pick, 5);
    $paid->recalculateTotal();

    $cancelled = Order::factory()->create(['status' => OrderStatus::Cancelled, 'shipping_cost' => 0, 'created_at' => '2026-11-12 10:00:00']);
    $cancelled->addProduct($pick, 100);
    $cancelled->recalculateTotal();

    $outside = Order::factory()->create(['status' => OrderStatus::Paid, 'shipping_cost' => 0, 'created_at' => '2026-10-01 10:00:00']);
    $outside->addProduct($guitar, 9);
    $outside->recalculateTotal();

    $report = app(SalesReportService::class)->build(Carbon::parse('2026-11-01'), Carbon::parse('2026-11-30'));

    expect($report['summary']['orders'])->toBe(1)
        ->and($report['summary']['revenue'])->toBe(1050.0)
        ->and($report['summary']['cancelled'])->toBe(1)
        ->and($report['topProducts']->pluck('name')->all())->toBe(['Púas', 'Guitarra Strat'])
        ->and((int) $report['topProducts']->first()->units)->toBe(5)
        ->and($report['byCategory']->firstWhere('name', 'Guitarras')->amount)->toEqual(1000);
});

it('el administrador descarga el informe de ventas en PDF', function () {
    $response = $this->actingAs(userWithRole(Role::ADMIN))
        ->get(route('panel.reports.sales', ['from' => '2026-11-01', 'to' => '2026-11-30']));

    $response->assertOk()->assertHeader('Content-Type', 'application/pdf');

    expect(substr($response->getContent(), 0, 4))->toBe('%PDF');
});

it('solo el administrador puede sacar el informe y las fechas se validan', function () {
    $this->actingAs(userWithRole(Role::WAREHOUSE))
        ->get(route('panel.reports.sales', ['from' => '2026-11-01', 'to' => '2026-11-30']))
        ->assertForbidden();

    $this->actingAs(userWithRole(Role::ADMIN))
        ->from(route('panel.dashboard'))
        ->get(route('panel.reports.sales', ['from' => '2026-11-30', 'to' => '2026-11-01']))
        ->assertRedirect(route('panel.dashboard'))
        ->assertSessionHasErrors('to');

    $this->actingAs(userWithRole(Role::ADMIN))
        ->withSession(['locale' => 'es'])
        ->get(route('panel.reports.sales', ['from' => now()->addDays(3)->format('Y-m-d'), 'to' => now()->addDays(5)->format('Y-m-d')]))
        ->assertSessionHasErrors(['from' => 'La fecha «desde» no puede ser posterior a hoy.']);
});
