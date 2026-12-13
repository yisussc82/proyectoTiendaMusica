<?php

use App\Livewire\Panel\CategoryManager;
use App\Models\Category;
use App\Models\Product;
use App\Models\Role;
use Livewire\Livewire;

it('catálogo crea, edita y borra una categoría', function () {
    $parent = Category::factory()->create(['name' => 'Guitarras', 'slug' => 'guitarras']);

    $component = Livewire::actingAs(userWithRole(Role::CATALOG))
        ->test(CategoryManager::class)
        ->call('create')
        ->set('name', 'Guitarras eléctricas')
        ->set('parentId', (string) $parent->id)
        ->call('save')
        ->assertHasNoErrors()
        ->assertDispatched('banner-message')
        ->assertSet('showForm', false);

    $category = Category::where('slug', 'guitarras-electricas')->first();
    expect($category->parent_id)->toBe($parent->id);

    $component->call('edit', $category->id)
        ->assertSet('name', 'Guitarras eléctricas')
        ->set('name', 'Guitarras de cuerpo sólido')
        ->call('save')
        ->assertHasNoErrors();

    expect($category->fresh()->name)->toBe('Guitarras de cuerpo sólido');

    $component->call('delete', $category->id);

    expect($category->fresh()->trashed())->toBeTrue();
});

it('valida el nombre, que no se repita y que no se meta dentro de sí misma', function () {
    $root = Category::factory()->create(['name' => 'Teclados', 'slug' => 'teclados']);
    $child = Category::factory()->create(['parent_id' => $root->id]);

    Livewire::actingAs(userWithRole(Role::CATALOG))
        ->test(CategoryManager::class)
        ->call('create')
        ->set('name', '')
        ->call('save')
        ->assertHasErrors(['name' => 'required'])
        ->set('name', 'Teclados')
        ->call('save')
        ->assertHasErrors('name')
        ->call('edit', $root->id)
        ->set('parentId', (string) $child->id)
        ->call('save')
        ->assertHasErrors(['parentId' => 'not_in']);

    expect($root->fresh()->parent_id)->toBeNull();
});

it('almacén no puede entrar en el componente de categorías', function () {
    Livewire::actingAs(userWithRole(Role::WAREHOUSE))
        ->test(CategoryManager::class)
        ->assertForbidden();
});

it('no se puede borrar una categoría con subcategorías o productos', function () {
    $withChildren = Category::factory()->create();
    Category::factory()->create(['parent_id' => $withChildren->id]);
    $withProducts = Category::factory()->has(Product::factory())->create();

    $catalog = userWithRole(Role::CATALOG);

    Livewire::actingAs($catalog)->test(CategoryManager::class)
        ->call('delete', $withChildren->id)
        ->assertForbidden();

    Livewire::actingAs($catalog)->test(CategoryManager::class)
        ->call('delete', $withProducts->id)
        ->assertForbidden();

    expect($withChildren->fresh()->trashed())->toBeFalse()
        ->and($withProducts->fresh()->trashed())->toBeFalse();
});
