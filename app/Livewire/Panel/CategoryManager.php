<?php

namespace App\Livewire\Panel;

use App\Models\Category;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Livewire\Component;

class CategoryManager extends Component
{
    public ?int $editingId = null;

    public bool $showForm = false;

    public string $name = '';

    public string $parentId = '';

    public function mount(): void
    {
        Gate::authorize('viewAny', Category::class);
    }

    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'parentId' => [
                'nullable',
                'integer',
                Rule::exists('categories', 'id')->whereNull('deleted_at'),
                Rule::notIn($this->forbiddenParentIds()),
            ],
        ];
    }

    protected function messages(): array
    {
        return [
            'parentId.not_in' => __('A category cannot be inside itself or inside one of its subcategories.'),
        ];
    }

    protected function validationAttributes(): array
    {
        return [
            'name' => __('name'),
            'parentId' => __('parent category'),
        ];
    }

    public function create(): void
    {
        Gate::authorize('create', Category::class);

        $this->resetForm();
        $this->showForm = true;
    }

    public function edit(int $id): void
    {
        $category = Category::findOrFail($id);
        Gate::authorize('update', $category);

        $this->resetForm();
        $this->editingId = $category->id;
        $this->name = $category->name;
        $this->parentId = (string) $category->parent_id;
        $this->showForm = true;
    }

    public function save(): void
    {
        if ($this->editingId) {
            $category = Category::findOrFail($this->editingId);
            Gate::authorize('update', $category);
        } else {
            $category = new Category;
            Gate::authorize('create', Category::class);
        }

        $this->validate();

        $slug = Str::slug($this->name);

        $slugTaken = Category::withTrashed()
            ->where('slug', $slug)
            ->when($category->exists, fn ($query) => $query->whereKeyNot($category->id))
            ->exists();

        if ($slugTaken) {
            $this->addError('name', __('There is already a category with this name.'));

            return;
        }

        $category->fill([
            'name' => $this->name,
            'slug' => $slug,
            'parent_id' => $this->parentId === '' ? null : (int) $this->parentId,
        ])->save();

        $this->dispatch('banner-message', style: 'success', message: $category->wasRecentlyCreated ? __('Category created.') : __('Category updated.'));

        $this->resetForm();
    }

    public function delete(int $id): void
    {
        $category = Category::findOrFail($id);
        Gate::authorize('delete', $category);

        $category->delete();

        if ($this->editingId === $id) {
            $this->resetForm();
        }

        $this->dispatch('banner-message', style: 'success', message: __('Category deleted.'));
    }

    public function cancel(): void
    {
        $this->resetForm();
    }

    private function resetForm(): void
    {
        $this->reset(['editingId', 'showForm', 'name', 'parentId']);
        $this->resetValidation();
    }

    private function forbiddenParentIds(): array
    {
        if (! $this->editingId) {
            return [];
        }

        $category = Category::findOrFail($this->editingId);

        return $category->descendantIds()->push($category->id)->all();
    }

    public function render(): View
    {
        return view('livewire.panel.category-manager', [
            'categories' => Category::with('parent')->withCount(['children', 'products'])->orderBy('name')->get(),
            'parentOptions' => Category::orderBy('name')->pluck('name', 'id')->all(),
        ]);
    }
}
