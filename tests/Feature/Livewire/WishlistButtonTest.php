<?php

use App\Livewire\WishlistButton;
use App\Models\Product;
use Livewire\Livewire;

it('un cliente añade un producto a su lista de deseos y activa el aviso', function () {
    $user = customer();
    $product = Product::factory()->create();

    Livewire::actingAs($user)
        ->test(WishlistButton::class, ['product' => $product])
        ->assertSet('inWishlist', false)
        ->call('toggle')
        ->assertSet('inWishlist', true)
        ->set('notifyOnDiscount', true);

    expect((bool) $user->wishlist()->find($product->id)->pivot->notify_on_discount)->toBeTrue();
});

it('al volver a pulsar el producto sale de la lista', function () {
    $user = customer();
    $product = Product::factory()->create();
    $user->wishlist()->attach($product->id, ['notify_on_discount' => true]);

    Livewire::actingAs($user)
        ->test(WishlistButton::class, ['product' => $product])
        ->assertSet('inWishlist', true)
        ->assertSet('notifyOnDiscount', true)
        ->call('toggle')
        ->assertSet('inWishlist', false);

    expect($user->wishlist()->count())->toBe(0);
});

it('el botón aparece en la ficha a quien ha iniciado sesión y no a los invitados', function () {
    $product = Product::factory()->create();

    $this->get(route('products.show', $product))
        ->assertDontSeeLivewire(WishlistButton::class)
        ->assertSee('to save this product to your wishlist.');

    $this->actingAs(customer())
        ->get(route('products.show', $product))
        ->assertSeeLivewire(WishlistButton::class);
});
