<?php

namespace App\Livewire\Panel;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Livewire\Component;
use Livewire\WithPagination;

class ProductManager extends Component
{
    use WithPagination;

    public string $search = '';

    public ?int $editingId = null;

    public bool $showForm = false;

    public string $name = '';

    public string $brand = '';

    public string $sku = '';

    public string $categoryId = '';

    public string $price = '';

    public string $discountPrice = '';

    public string $stock = '0';

    public bool $isActive = true;

    public string $description = '';

    public function mount(): void
    {
        Gate::authorize('viewAny', Product::class);
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'brand' => ['required', 'string', 'max:100'],
            'sku' => ['required', 'string', 'max:50', Rule::unique('products', 'sku')->ignore($this->editingId)],
            'categoryId' => ['required', 'integer', Rule::exists('categories', 'id')->whereNull('deleted_at')],
            'price' => ['required', 'numeric', 'decimal:0,2', 'min:0.01', 'max:99999999.99'],
            'discountPrice' => ['nullable', 'numeric', 'decimal:0,2', 'min:0.01', 'lt:price'],
            'stock' => ['required', 'integer', 'min:0', 'max:100000'],
            'isActive' => ['boolean'],
            'description' => ['nullable', 'string', 'max:2000'],
        ];
    }

    protected function validationAttributes(): array
    {
        return [
            'name' => __('name'),
            'brand' => __('brand'),
            'sku' => __('SKU'),
            'categoryId' => __('category'),
            'price' => __('price'),
            'discountPrice' => __('sale price'),
            'stock' => __('stock'),
            'isActive' => __('visible in the shop'),
            'description' => __('description'),
        ];
    }

    public function create(): void
    {
        Gate::authorize('create', Product::class);

        $this->resetForm();
        $this->showForm = true;
    }

    public function edit(int $id): void
    {
        $product = Product::findOrFail($id);
        Gate::authorize('update', $product);

        $this->resetForm();
        $this->editingId = $product->id;
        $this->name = $product->name;
        $this->brand = $product->brand;
        $this->sku = $product->sku;
        $this->categoryId = (string) $product->category_id;
        $this->price = (string) $product->price;
        $this->discountPrice = (string) $product->discount_price;
        $this->stock = (string) $product->stock;
        $this->isActive = $product->is_active;
        $this->description = (string) $product->description;
        $this->showForm = true;
    }

    public function save(): void
    {
        if ($this->editingId) {
            $product = Product::findOrFail($this->editingId);
            Gate::authorize('update', $product);
        } else {
            $product = new Product;
            Gate::authorize('create', Product::class);
        }

        $this->validate();

        $product->fill([
            'name' => $this->name,
            'brand' => $this->brand,
            'sku' => $this->sku,
            'category_id' => (int) $this->categoryId,
            'price' => $this->price,
            'discount_price' => $this->discountPrice === '' ? null : $this->discountPrice,
            'stock' => (int) $this->stock,
            'is_active' => $this->isActive,
            'description' => $this->description === '' ? null : $this->description,
        ]);

        if (! $product->exists) {
            $product->slug = Str::slug("{$this->name} {$this->sku}");
        }

        $product->save();

        $this->dispatch('banner-message', style: 'success', message: $product->wasRecentlyCreated ? __('Product created.') : __('Product updated.'));

        $this->resetForm();
    }

    public function delete(int $id): void
    {
        $product = Product::findOrFail($id);
        Gate::authorize('delete', $product);

        $product->delete();

        if ($this->editingId === $id) {
            $this->resetForm();
        }

        $this->dispatch('banner-message', style: 'success', message: __('Product deleted.'));
    }

    public function cancel(): void
    {
        $this->resetForm();
    }

    private function resetForm(): void
    {
        $this->reset(['editingId', 'showForm', 'name', 'brand', 'sku', 'categoryId', 'price', 'discountPrice', 'stock', 'isActive', 'description']);
        $this->resetValidation();
    }

    public function render(): View
    {
        return view('livewire.panel.product-manager', [
            'products' => Product::with('category')->search($this->search)->orderBy('name')->paginate(10),
            'categoryOptions' => Category::orderBy('name')->pluck('name', 'id')->all(),
        ]);
    }
}
