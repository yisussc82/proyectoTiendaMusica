<?php

use App\Events\ProductDiscounted;
use App\Livewire\Panel\ProductManager;
use App\Models\Category;
use App\Models\Product;
use App\Models\Role;
use Illuminate\Support\Facades\Event;
use Livewire\Livewire;

it('catálogo crea un producto desde el panel', function () {
    $category = Category::factory()->create();

    Livewire::actingAs(userWithRole(Role::CATALOG))
        ->test(ProductManager::class)
        ->call('create')
        ->set('name', 'Guitarra Telecaster')
        ->set('brand', 'Fender')
        ->set('sku', 'FEN-TELE-01')
        ->set('categoryId', (string) $category->id)
        ->set('price', '899.90')
        ->set('stock', '4')
        ->call('save')
        ->assertHasNoErrors()
        ->assertDispatched('banner-message');

    $product = Product::where('sku', 'FEN-TELE-01')->first();

    expect($product->name)->toBe('Guitarra Telecaster')
        ->and($product->slug)->toBe('guitarra-telecaster-fen-tele-01')
        ->and((float) $product->price)->toBe(899.9)
        ->and($product->stock)->toBe(4);
});

it('al editar y bajar el precio de oferta se lanza el aviso de rebaja', function () {
    Event::fake([ProductDiscounted::class]);
    $product = Product::factory()->create(['price' => 300, 'discount_price' => null]);

    Livewire::actingAs(userWithRole(Role::CATALOG))
        ->test(ProductManager::class)
        ->call('edit', $product->id)
        ->assertSet('sku', $product->sku)
        ->set('discountPrice', '240')
        ->call('save')
        ->assertHasNoErrors();

    expect((float) $product->fresh()->discount_price)->toBe(240.0);
    Event::assertDispatched(ProductDiscounted::class);
});

it('valida los campos del producto', function () {
    $existing = Product::factory()->create(['sku' => 'REPETIDO-1']);

    Livewire::actingAs(userWithRole(Role::CATALOG))
        ->test(ProductManager::class)
        ->call('create')
        ->set('sku', $existing->sku)
        ->set('price', '100')
        ->set('discountPrice', '150')
        ->set('stock', '-2')
        ->call('save')
        ->assertHasErrors([
            'name' => 'required',
            'brand' => 'required',
            'sku' => 'unique',
            'categoryId' => 'required',
            'discountPrice' => 'lt',
            'stock' => 'min',
        ]);

    expect(Product::count())->toBe(1);
});

it('catálogo borra un producto y la búsqueda filtra la lista', function () {
    $guitar = Product::factory()->create(['name' => 'Guitarra Stratocaster']);
    $drum = Product::factory()->create(['name' => 'Caja Ludwig']);

    Livewire::actingAs(userWithRole(Role::CATALOG))
        ->test(ProductManager::class)
        ->set('search', 'Strato')
        ->assertSee('Guitarra Stratocaster')
        ->assertDontSee('Caja Ludwig')
        ->call('delete', $guitar->id)
        ->assertDispatched('banner-message');

    expect($guitar->fresh()->trashed())->toBeTrue()
        ->and($drum->fresh()->trashed())->toBeFalse();
});

it('solo administración y catálogo gestionan productos', function () {
    $this->actingAs(userWithRole(Role::WAREHOUSE))
        ->get(route('panel.products.index'))
        ->assertForbidden();

    $this->actingAs(userWithRole(Role::ADMIN))
        ->get(route('panel.products.index'))
        ->assertOk()
        ->assertSeeLivewire(ProductManager::class);

    Livewire::actingAs(userWithRole(Role::SUPPORT))
        ->test(ProductManager::class)
        ->assertForbidden();
});
