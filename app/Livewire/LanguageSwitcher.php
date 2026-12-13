<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Livewire\Component;

class LanguageSwitcher extends Component
{
    public string $locale = '';

    public function mount(): void
    {
        $this->locale = app()->getLocale();
    }

    public function switchTo(string $locale): void
    {
        if (! array_key_exists($locale, config('shop.locales'))) {
            return;
        }

        session(['locale' => $locale]);

        Auth::user()?->update(['locale' => $locale]);

        $this->locale = $locale;

        $this->redirect(url()->previous());
    }

    public function render(): View
    {
        return view('livewire.language-switcher', [
            'locales' => config('shop.locales'),
        ]);
    }
}
