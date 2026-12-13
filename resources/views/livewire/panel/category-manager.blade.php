<div class="space-y-6">
    <div class="flex justify-end">
        @can('create', App\Models\Category::class)
            <x-button type="button" wire:click="create" wire:loading.attr="disabled" wire:target="create">{{ __('New category') }}</x-button>
        @endcan
    </div>

    @if ($showForm)
        <form wire:submit="save" class="bg-white shadow sm:rounded-lg p-6 grid gap-4 sm:grid-cols-3 items-start">
            <x-form.input name="name" :label="__('Name')" wire:model.blur="name" />
            <x-form.select name="parentId" :label="__('Parent category')" :options="$parentOptions" :placeholder="__('None (main category)')" wire:model="parentId" />
            <div class="flex items-center gap-3 sm:mt-6">
                <x-button wire:loading.attr="disabled" wire:target="save">{{ $editingId ? __('Save changes') : __('Create') }}</x-button>
                <x-secondary-button type="button" wire:click="cancel">{{ __('Cancel') }}</x-secondary-button>
                <span wire:loading wire:target="save" class="text-xs text-gray-500">{{ __('Saving...') }}</span>
            </div>
        </form>
    @endif

    <div class="bg-white shadow sm:rounded-lg overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-left text-gray-600">
                <tr>
                    <th class="px-4 py-3">{{ __('Category') }}</th>
                    <th class="px-4 py-3">{{ __('Parent') }}</th>
                    <th class="px-4 py-3 text-right">{{ __('Subcategories') }}</th>
                    <th class="px-4 py-3 text-right">{{ __('Products') }}</th>
                    <th class="px-4 py-3">{{ __('Actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse ($categories as $category)
                    <tr wire:key="category-{{ $category->id }}">
                        <td class="px-4 py-3">{{ $category->name }}</td>
                        <td class="px-4 py-3">{{ $category->parent?->name ?? '—' }}</td>
                        <td class="px-4 py-3 text-right">{{ $category->children_count }}</td>
                        <td class="px-4 py-3 text-right">{{ $category->products_count }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                @can('update', $category)
                                    <button type="button" wire:click="edit({{ $category->id }})" class="text-sm text-indigo-600 hover:underline">{{ __('Edit') }}</button>
                                @endcan
                                @can('delete', $category)
                                    <button type="button" wire:click="delete({{ $category->id }})" wire:confirm="{{ __('Are you sure you want to delete this category?') }}" class="text-sm text-red-600 hover:underline">{{ __('Delete') }}</button>
                                @else
                                    <span class="text-xs text-gray-400">{{ __('In use') }}</span>
                                @endcan
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-gray-500">{{ __('There are no categories.') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
