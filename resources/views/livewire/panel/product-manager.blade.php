<div class="space-y-6">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div class="w-full sm:w-80">
            <x-form.input name="search" :label="__('Search')" wire:model.live.debounce.300ms="search" />
        </div>
        @can('create', App\Models\Product::class)
            <x-button type="button" wire:click="create" wire:loading.attr="disabled" wire:target="create">{{ __('New product') }}</x-button>
        @endcan
    </div>

    @if ($showForm)
        <form wire:submit="save" class="bg-white shadow sm:rounded-lg p-6 space-y-4">
            <h3 class="font-semibold text-gray-800">{{ $editingId ? __('Edit product') : __('New product') }}</h3>

            <div class="grid gap-4 sm:grid-cols-3">
                <x-form.input name="name" :label="__('Name')" wire:model.blur="name" />
                <x-form.input name="brand" :label="__('Brand')" wire:model.blur="brand" />
                <x-form.input name="sku" :label="__('SKU')" wire:model.blur="sku" />
                <x-form.select name="categoryId" :label="__('Category')" :options="$categoryOptions" :placeholder="__('Choose a category')" wire:model="categoryId" />
                <x-form.input type="number" step="0.01" min="0" name="price" :label="__('Price (€)')" wire:model.blur="price" />
                <x-form.input type="number" step="0.01" min="0" name="discountPrice" :label="__('Sale price (€)')" wire:model.blur="discountPrice" />
                <x-form.input type="number" min="0" name="stock" :label="__('Stock')" wire:model.blur="stock" />
                <div class="sm:mt-7">
                    <x-form.checkbox name="isActive" :label="__('Visible in the shop')" :checked="$isActive" wire:model="isActive" />
                </div>
            </div>

            <div>
                <x-label for="description" :value="__('Description')" />
                <textarea id="description" wire:model.blur="description" rows="3" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"></textarea>
                <x-input-error for="description" class="mt-2" />
            </div>

            <div class="flex items-center gap-3">
                <x-button wire:loading.attr="disabled" wire:target="save">{{ $editingId ? __('Save changes') : __('Create') }}</x-button>
                <x-secondary-button type="button" wire:click="cancel">{{ __('Cancel') }}</x-secondary-button>
                <span wire:loading wire:target="save" class="text-xs text-gray-500">{{ __('Saving...') }}</span>
            </div>
        </form>
    @endif

    <div class="bg-white shadow sm:rounded-lg overflow-hidden" wire:loading.class="opacity-50" wire:target="search, gotoPage, nextPage, previousPage, delete">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-left text-gray-600">
                <tr>
                    <th class="px-4 py-3">{{ __('Product') }}</th>
                    <th class="px-4 py-3">{{ __('Category') }}</th>
                    <th class="px-4 py-3 text-right">{{ __('Price') }}</th>
                    <th class="px-4 py-3 text-right">{{ __('Stock') }}</th>
                    <th class="px-4 py-3">{{ __('Status') }}</th>
                    <th class="px-4 py-3">{{ __('Actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse ($products as $product)
                    <tr wire:key="product-{{ $product->id }}">
                        <td class="px-4 py-3">
                            <span class="font-medium">{{ $product->name }}</span>
                            <span class="block text-xs text-gray-500">{{ $product->brand }} · {{ $product->sku }}</span>
                        </td>
                        <td class="px-4 py-3">{{ $product->category->name }}</td>
                        <td class="px-4 py-3 text-right">
                            @if ($product->discount_price)
                                <x-price :amount="$product->price" class="text-gray-400 line-through me-1" />
                            @endif
                            <x-price :amount="$product->final_price" />
                        </td>
                        <td class="px-4 py-3 text-right">{{ $product->stock }}</td>
                        <td class="px-4 py-3">{{ $product->is_active ? __('Visible') : __('Hidden') }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                @can('update', $product)
                                    <button type="button" wire:click="edit({{ $product->id }})" class="text-sm text-indigo-600 hover:underline">{{ __('Edit') }}</button>
                                @endcan
                                @can('delete', $product)
                                    <button type="button" wire:click="delete({{ $product->id }})" wire:confirm="{{ __('Are you sure you want to delete this product?') }}" class="text-sm text-red-600 hover:underline">{{ __('Delete') }}</button>
                                @endcan
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-6 text-center text-gray-500">{{ __('No products match the filter.') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $products->links() }}
</div>
