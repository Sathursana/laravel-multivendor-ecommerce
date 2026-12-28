<?php

namespace App\Http\Controllers\vendor;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Support\ImageUploader;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::with('parent')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('vendor.category.index', compact('categories'));
    }

    public function create()
    {
        $parents = Category::where('user_id', auth()->id())
            ->whereNull('parent_id')
            ->orderBy('category_name')
            ->get();

        return view('vendor.category.create', compact('parents'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category_name' => ['required', 'string', 'max:255'],
            'category_type' => ['required', 'in:parent,child'],
            'parent_id' => ['nullable', 'required_if:category_type,child', 'exists:categories,id'],
            'image' => ImageUploader::rules(required: true),
        ], ImageUploader::messages());

        if (! empty($data['parent_id'])) {
            $validParent = Category::where('id', $data['parent_id'])
                ->where('user_id', auth()->id())
                ->whereNull('parent_id')
                ->exists();

            if (! $validParent) {
                return back()
                    ->withInput()
                    ->withErrors(['parent_id' => 'Invalid parent category.']);
            }
        }

        $category = Category::create([
            'category_name' => $data['category_name'],
            'parent_id' => $data['category_type'] === 'child' ? $data['parent_id'] : null,
            'user_id' => auth()->id(),
            'image' => ImageUploader::store($request->file('image'), 'categories'),
        ]);

        return redirect()
            ->route('vendor.categories.index')
            ->with('created', $category->category_name);
    }

    public function edit(Category $category)
    {
        $this->checkOwnership($category);

        $parents = Category::where('user_id', auth()->id())
            ->whereNull('parent_id')
            ->where('id', '!=', $category->id)
            ->orderBy('category_name')
            ->get();

        return view('vendor.category.edit', compact('category', 'parents'));
    }

    public function update(Request $request, Category $category)
    {
        $this->checkOwnership($category);

        $data = $request->validate([
            'category_name' => ['required', 'string', 'max:255'],
            'parent_id' => ['nullable', 'exists:categories,id'],
            'image' => ImageUploader::rules(required: ! $category->image),
        ], ImageUploader::messages());

        if (! empty($data['parent_id'])) {
            $parent = Category::where('id', $data['parent_id'])
                ->where('user_id', auth()->id())
                ->whereNull('parent_id')
                ->where('id', '!=', $category->id)
                ->first();

            if (! $parent) {
                return back()
                    ->withInput()
                    ->withErrors(['parent_id' => 'Invalid parent category.']);
            }
        }

        $category->update([
            'category_name' => $data['category_name'],
            'parent_id' => $data['parent_id'] ?? null,
            'image' => ImageUploader::store($request->file('image'), 'categories', $category->image),
        ]);

        return redirect()
            ->route('vendor.categories.index')
            ->with('updated', $category->category_name);
    }

    public function destroy(Category $category)
    {
        $this->checkOwnership($category);

        if ($category->products()->exists()) {
            return redirect()
                ->route('vendor.categories.index')
                ->with('error', 'This category has products and cannot be deleted.');
        }

        if ($category->children()->exists()) {
            return redirect()
                ->route('vendor.categories.index')
                ->with('error', 'This category has subcategories and cannot be deleted.');
        }

        $name = $category->category_name;
        ImageUploader::delete($category->image);
        $category->delete();

        return redirect()
            ->route('vendor.categories.index')
            ->with('deleted', $name);
    }

    protected function checkOwnership(Category $category): void
    {
        if ($category->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }
    }
}
