<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCategoryRequest;
use App\Http\Requests\Admin\UpdateCategoryRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;

use Illuminate\View\View;

class CategoryController extends Controller
{
     public function index(): View
    {
        $categories = Category::withCount('books')->orderBy('name_ar')->paginate(15);

        return view('categories.index', compact('categories'));
    }


    public function create(): View
    {
        $this->authorize('create', Category::class);

        return view('categories.create');
    }


    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        Category::create($request->validated());

        return redirect()
            ->route('admin.categories.index')
            ->with('success', __('app.category_created'));
    }


    public function edit(Category $category): View
    {
        $this->authorize('update', $category);

        return view('categories.edit', compact('category'));
    }


    public function update(UpdateCategoryRequest $request, Category $category): RedirectResponse
    {
        $category->update($request->validated());

        return redirect()
            ->route('admin.categories.index')
            ->with('success', __('app.category_updated'));
    }

    public function destroy(Category $category): RedirectResponse
    {
        $this->authorize('delete', $category);

        if (! $category->canBeDelete()) {
            return back()->with('error', __('app.category_has_books'));
        }

        $category->delete();

        return redirect()
            ->route('admin.categories.index')
            ->with('success', __('app.category_deleted'));
    }
}
