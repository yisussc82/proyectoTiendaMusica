<div class="mt-4 flex flex-wrap items-center gap-4">
    <button
        type="button"
        wire:click="toggle"
        class="inline-flex items-center px-4 py-2 rounded-md text-sm font-medium border {{ $inWishlist ? 'bg-indigo-600 text-white border-indigo-600' : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50' }}"
    >
        {{ $inWishlist ? __('In your wishlist') : __('Add to wishlist') }}
    </button>

    <label class="inline-flex items-center text-sm text-gray-600">
        <input type="checkbox" wire:model.live="notifyOnDiscount" class="rounded border-gray-300 text-indigo-600 shadow-sm">
        <span class="ms-2">{{ __('Notify me if the price drops') }}</span>
    </label>

    <span wire:loading class="text-xs text-gray-400">{{ __('Saving...') }}</span>
</div>
