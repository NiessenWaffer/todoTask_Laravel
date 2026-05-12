<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CategoryController
{
    /**
     * Show all categories for the authenticated user.
     */
    public function index(): View
    {
        $categories = auth()->user()->categories()->withCount('todos')->latest()->get();

        return view('categories.index', compact('categories'));
    }

    /**
     * Store a new category.
     */
    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        auth()->user()->categories()->create([
            'name' => $request->name,
        ]);

        return redirect()->route('categories.index')->with('success', 'Category created successfully.');
    }

    /**
     * Show the edit form for a category.
     */
    public function edit(Category $category): View
    {
        // Ensure the category belongs to the authenticated user
        if ($category->user_id !== auth()->id()) {
            abort(403);
        }

        return view('categories.index', [
            'categories' => auth()->user()->categories()->withCount('todos')->latest()->get(),
            'editingCategory' => $category,
        ]);
    }

    /**
     * Update a category.
     */
    public function update(UpdateCategoryRequest $request, Category $category): RedirectResponse
    {
        // Ensure the category belongs to the authenticated user
        if ($category->user_id !== auth()->id()) {
            abort(403);
        }

        $category->update([
            'name' => $request->name,
        ]);

        return redirect()->route('categories.index')->with('success', 'Category updated successfully.');
    }

    /**
     * Delete a category.
     */
    public function destroy(Category $category): RedirectResponse
    {
        // Ensure the category belongs to the authenticated user
        if ($category->user_id !== auth()->id()) {
            abort(403);
        }

        // Set category_id to null for all todos in this category
        $category->todos()->update(['category_id' => null]);

        $category->delete();

        return redirect()->route('categories.index')->with('success', 'Category deleted successfully.');
    }
}
