<?php

use App\Models\Category;
use App\Models\Product;
use App\Models\Role;

it('catálogo ve el listado de categorías y almacén no', function () {
    $category = Category::factory()->create(['name' => 'Guitarras']);

    $this->actingAs(userWithRole(Role::CATALOG))
        ->get(route('panel.categories.index'))
        ->assertOk()
        ->assertSee($category->name);

    $this->actingAs(userWithRole(Role::WAREHOUSE))
        ->get(route('panel.categories.index'))
        ->assertForbidden();
});

it('catálogo borra una categoría vacía', function () {
    $empty = Category::factory()->create();

    $this->actingAs(userWithRole(Role::CATALOG))
        ->delete(route('panel.categories.destroy', $empty))
        ->assertRedirect(route('panel.categories.index'));

    expect($empty->fresh()->trashed())->toBeTrue();
});

it('no se puede borrar una categoría con subcategorías o productos', function () {
    $withChildren = Category::factory()->create();
    Category::factory()->create(['parent_id' => $withChildren->id]);
    $withProducts = Category::factory()->has(Product::factory())->create();

    $this->actingAs(userWithRole(Role::CATALOG));

    $this->delete(route('panel.categories.destroy', $withChildren))->assertForbidden();
    $this->delete(route('panel.categories.destroy', $withProducts))->assertForbidden();

    expect($withChildren->fresh()->trashed())->toBeFalse()
        ->and($withProducts->fresh()->trashed())->toBeFalse();
});

it('almacén no puede borrar categorías', function () {
    $empty = Category::factory()->create();

    $this->actingAs(userWithRole(Role::WAREHOUSE))
        ->delete(route('panel.categories.destroy', $empty))
        ->assertForbidden();

    expect($empty->fresh()->trashed())->toBeFalse();
});
