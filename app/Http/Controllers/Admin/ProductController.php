<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Support\ImageUploader;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with([
            'category',
            'user',
            'attributes',
        ])
            ->latest()
            ->get();
        $categories = Category::all();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::all();

        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([

            'name' => [
                'required',
                'string',
                'max:255',
                'unique:products,name',
            ],

            'description' => [
                'required',
                'string',
            ],

            'price' => [
                'required',
                'numeric',
                'min:0',
            ],

            'category_id' => [
                'required',
                'exists:categories,id',
            ],

            'stock_quantity' => [
                'required',
                'integer',
                'min:0',
            ],

            'image' => ImageUploader::rules(required: true),

            // Product Attributes

            'attributes' => [
                'nullable',
                'array',
            ],

            'attributes.*.attribute_name' => [
                'nullable',
                'string',
                'max:255',
                'required_with:attributes.*.attribute_value',
            ],

            'attributes.*.attribute_value' => [
                'nullable',
                'string',
                'max:255',
                'required_with:attributes.*.attribute_name',
            ],

        ], ImageUploader::messages());

        $product = DB::transaction(function () use ($data, $request) {

            $product = Product::create([

                'name' => $data['name'],

                'description' => $data['description'],

                'image' => ImageUploader::store($request->file('image'), 'products'),

                'price' => $data['price'],

                'category_id' => $data['category_id'],

                'stock_quantity' => $data['stock_quantity'],

                'user_id' => Auth::id(),

            ]);

            foreach ($data['attributes'] ?? [] as $attribute) {

                if (
                    empty($attribute['attribute_name']) ||
                    empty($attribute['attribute_value'])
                ) {
                    continue;
                }

                $product->attributes()->create([
                    'attribute_name' => $attribute['attribute_name'],

                    'attribute_value' => $attribute['attribute_value'],
                ]);
            }

            return $product;

        });

        return redirect()
            ->route('admin.products.index')
            ->with(
                'created',
                $product->name
            );
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:products,name,'.$product->id],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'category_id' => ['required', 'exists:categories,id'],
            'stock_quantity' => ['required', 'integer', 'min:0'],
            'image' => ImageUploader::rules(required: ! $product->image),
        ], ImageUploader::messages());

        $data['user_id'] = Auth::id();
        $data['image'] = ImageUploader::store($request->file('image'), 'products', $product->image);

        $product->update($data);

        return redirect()
            ->route('admin.products.index')
            ->with('updated', $product->name);
    }

    public function destroy(Product $product)
    {
        $productName = $product->name;

        ImageUploader::delete($product->image);
        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('deleted', $productName);
    }
}
