<?php

namespace App\Livewire;

use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Livewire\Component;

class WishlistButton extends Component
{
    public Product $product;

    public bool $inWishlist = false;

    public bool $notifyOnDiscount = false;

    public function mount(Product $product): void
    {
        $this->product = $product;

        $saved = Auth::user()->wishlist()->find($product->id);

        $this->inWishlist = $saved !== null;
        $this->notifyOnDiscount = (bool) $saved?->pivot->notify_on_discount;
    }

    public function toggle(): void
    {
        $wishlist = Auth::user()->wishlist();

        if ($this->inWishlist) {
            $wishlist->detach($this->product->id);
            $this->inWishlist = false;
            $this->notifyOnDiscount = false;

            return;
        }

        $wishlist->attach($this->product->id, ['notify_on_discount' => $this->notifyOnDiscount]);
        $this->inWishlist = true;
    }

    public function updatedNotifyOnDiscount(bool $value): void
    {
        if (! $this->inWishlist) {
            return;
        }

        Auth::user()->wishlist()->updateExistingPivot($this->product->id, ['notify_on_discount' => $value]);
    }

    public function render(): View
    {
        return view('livewire.wishlist-button');
    }
}
