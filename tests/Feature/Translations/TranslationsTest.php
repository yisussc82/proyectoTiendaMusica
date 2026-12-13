<?php

use App\Models\Product;
use App\Models\User;

it('la tienda sale en español o en inglés según el idioma elegido', function () {
    $product = Product::factory()->create();

    $this->withSession(['locale' => 'es'])
        ->get(route('products.show', $product))
        ->assertSee('Productos')
        ->assertSee('para guardar este producto en tu lista de deseos.');

    $this->withSession(['locale' => 'en'])
        ->get(route('products.show', $product))
        ->assertSee('Products')
        ->assertSee('to save this product to your wishlist.');
});

it('el idioma guardado en la cuenta manda sobre el de la sesión', function () {
    $user = customer();
    $user->update(['locale' => 'es']);

    $this->actingAs($user)
        ->withSession(['locale' => 'en'])
        ->get(route('account.dashboard'))
        ->assertSee('Mis pedidos');
});

it('los errores de validación salen traducidos', function () {
    $this->actingAs(customer())
        ->withSession(['locale' => 'es'])
        ->post(route('account.addresses.store'), [])
        ->assertSessionHasErrors(['city' => 'El campo ciudad es obligatorio.']);
});

it('los correos se envían en el idioma del cliente', function () {
    $user = User::factory()->create(['locale' => 'es']);

    expect($user->preferredLocale())->toBe('es');
});

it('todos los textos de las pantallas propias están en el fichero de español', function () {
    $translations = json_decode(file_get_contents(lang_path('es.json')), true);
    $folders = ['account', 'panel', 'shop', 'livewire', 'pdf', 'mail', 'components/form'];
    $files = [resource_path('views/navigation-menu.blade.php'), resource_path('views/components/shop-layout.blade.php')];

    foreach ($folders as $folder) {
        foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator(resource_path("views/{$folder}"))) as $file) {
            if ($file->isFile()) {
                $files[] = $file->getPathname();
            }
        }
    }

    $missing = [];

    foreach ($files as $file) {
        preg_match_all("/__\('((?:[^'\\\\]|\\\\.)*)'/", file_get_contents($file), $matches);

        foreach ($matches[1] as $key) {
            $key = stripslashes($key);

            if (! array_key_exists($key, $translations)) {
                $missing[] = $key;
            }
        }
    }

    expect(array_unique($missing))->toBe([]);
});
