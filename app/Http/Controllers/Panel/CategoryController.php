<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        Gate::authorize('viewAny', Category::class);

        $categories = Category::with('parent')
            ->withCount(['children', 'products'])
            ->orderBy('name')
            ->get();

        return view('panel.categories.index', ['categories' => $categories]);
    }

    public function destroy(Category $category): RedirectResponse
    {
        Gate::authorize('delete', $category);

        $category->delete();

        return redirect()->route('panel.categories.index')
            ->with('flash.banner', __('Category deleted.'));
    }
}
