<?php

use App\Livewire\LanguageSwitcher;
use Livewire\Livewire;

it('un invitado cambia el idioma y se guarda en la sesión', function () {
    Livewire::test(LanguageSwitcher::class)
        ->call('switchTo', 'es')
        ->assertRedirect();

    expect(session('locale'))->toBe('es');
});

it('un usuario cambia el idioma y se guarda en su cuenta', function () {
    $user = customer();
    $user->update(['locale' => 'es']);

    Livewire::actingAs($user)
        ->test(LanguageSwitcher::class)
        ->call('switchTo', 'en')
        ->assertSet('locale', 'en');

    expect($user->fresh()->locale)->toBe('en');
});

it('un idioma que no existe no cambia nada', function () {
    Livewire::test(LanguageSwitcher::class)
        ->call('switchTo', 'fr')
        ->assertNoRedirect();

    expect(session('locale'))->toBeNull();
});
