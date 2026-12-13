<?php

use App\Livewire\Panel\CategoryManager;
use App\Models\Category;
use App\Models\Role;

it('catálogo ve la pantalla de categorías y almacén no', function () {
    $category = Category::factory()->create(['name' => 'Guitarras']);

    $this->actingAs(userWithRole(Role::CATALOG))
        ->get(route('panel.categories.index'))
        ->assertOk()
        ->assertSeeLivewire(CategoryManager::class)
        ->assertSee($category->name);

    $this->actingAs(userWithRole(Role::WAREHOUSE))
        ->get(route('panel.categories.index'))
        ->assertForbidden();
});
