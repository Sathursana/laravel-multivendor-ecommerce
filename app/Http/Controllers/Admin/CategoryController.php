<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Support\ImageUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::with('user', 'parent')->latest()->get();

        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        $parents = Category::whereNull('parent_id')
            ->orderBy('category_name')
            ->get();

        return view('admin.categories.create', compact('parents'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category_name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('categories', 'category_name')->where(function ($query) {
                    return $query->where('user_id', auth()->id());
                }),
            ],
            'parent_id' => ['nullable', 'exists:categories,id'],
            'image' => ImageUploader::rules(required: true),
        ], ImageUploader::messages());

        $category = Category::create([
            'category_name' => $data['category_name'],
            'parent_id' => $data['parent_id'] ?? null,
            'user_id' => auth()->id(),
            'image' => ImageUploader::store($request->file('image'), 'categories'),
        ]);

        return redirect()
            ->route('admin.categories.index')
            ->with('created', $category->category_name);
    }

    public function edit(Category $category): View
    {
        $parents = Category::whereNull('parent_id')
            ->where('id', '!=', $category->id)
            ->orderBy('category_name')
            ->get();

        return view('admin.categories.edit', compact('category', 'parents'));
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $data = $request->validate([
            'category_name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('categories', 'category_name')
                    ->where(function ($query) use ($category) {
                        return $query->where('user_id', $category->user_id);
                    })
                    ->ignore($category->id),
            ],
            'parent_id' => ['nullable', 'exists:categories,id'],
            'image' => ImageUploader::rules(required: ! $category->image),
        ], ImageUploader::messages());

        $category->update([
            'category_name' => $data['category_name'],
            'parent_id' => $data['parent_id'] ?? null,
            'image' => ImageUploader::store($request->file('image'), 'categories', $category->image),
        ]);

        return redirect()
            ->route('admin.categories.index')
            ->with('updated', $category->category_name);
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->products()->exists()) {
            return redirect()
                ->route('admin.categories.index')
                ->with('error', 'This category has products and cannot be deleted.');
        }

        if ($category->children()->exists()) {
            return redirect()
                ->route('admin.categories.index')
                ->with('error', 'This category has subcategories and cannot be deleted.');
        }

        $name = $category->category_name;
        ImageUploader::delete($category->image);
        $category->delete();

        return redirect()
            ->route('admin.categories.index')
            ->with('deleted', $name);
    }
}
