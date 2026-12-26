<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        return view('admin.categories.index', [
            'categories' => Category::tree()->load('parent')->loadCount(['products', 'children']),
            'mainCategories' => Category::query()->topLevel()->ordered()->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        Category::query()->create($data);

        return back()->with('ok', "Category “{$data['name']}” added.");
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $category->update($this->validated($request, $category));

        return back()->with('ok', "Category “{$category->name}” saved.");
    }

    public function destroy(Category $category): RedirectResponse
    {
        $name = $category->name;
        $category->delete(); // products stay; they are only removed from this category

        return back()->with('ok', "Category “{$name}” deleted. Its products were kept.");
    }

    private function validated(Request $request, ?Category $category = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80', Rule::unique('categories', 'name')->ignore($category?->id)],
            'description' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'parent_id' => ['nullable', 'integer', Rule::exists('categories', 'id')->whereNull('parent_id')],
        ], ['parent_id.exists' => 'Choose a main category (sub-categories cannot have their own sub-categories).']);

        // One level only: a category can't be its own parent, and one with sub-categories can't move under another
        $parentId = $data['parent_id'] ?? null;
        if ($parentId && $category && ((int) $parentId === $category->id || $category->children()->exists())) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'parent_id' => $category->children()->exists()
                    ? "“{$category->name}” has its own sub-categories, so it must stay a main category."
                    : 'A category cannot be inside itself.',
            ]);
        }
        $slug = Str::slug($data['name']) ?: 'category';
        if (Category::query()->where('slug', $slug)->whereKeyNot($category?->id ?? 0)->exists()) {
            $slug .= '-'.Str::lower(Str::random(4));
        }

        return ['parent_id' => $parentId ? (int) $parentId : null] + $data + [
            'slug' => $slug,
            'sort_order' => (int) ($data['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ];
    }
}
