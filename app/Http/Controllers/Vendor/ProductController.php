<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Support\ImageUploader;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::with([
            'category',
            'attributes'
        ])
        ->where('user_id', Auth::id())
        ->latest()
        ->get();

        return view(
            'vendor.products.index',
            compact('products')
        );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::where('user_id', Auth::id())->orderBy('category_name')->get();
        return view('vendor.products.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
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

        $category = Category::where(
            'id',
            $data['category_id']
        )
        ->where(
            'user_id',
            Auth::id()
        )
        ->first();

        if (!$category) {
            return back()
                ->withInput()
                ->withErrors([
                    'category_id' =>
                        'You can only use your own categories.',
                ]);
        }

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
                if (empty($attribute['attribute_name']) || empty($attribute['attribute_value'])) {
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
            ->route('vendor.products.index')
            ->with(
                'created',
                $product->name
            );
    }
    /**
     * Display the specified resource.
     */
    public function edit(Product $product)
    {
        if ($product->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $categories = Category::where(
            'user_id',
            Auth::id()
        )
        ->orderBy('category_name')
        ->get();

        return view(
            'vendor.products.edit',
            compact(
                'product',
                'categories'
            )
        );
    }

    /**
     * Show the form for editing the specified resource.
     */
   public function update(
    Request $request,
    Product $product
)
    {
        if ($product->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                'unique:products,name,' . $product->id,
            ],

            'description' => [
                'nullable',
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

            'image' => ImageUploader::rules(required: ! $product->image),
        ], ImageUploader::messages());

        $category = Category::where('id',$data['category_id'])->where('user_id',Auth::id())->first();

        if (!$category) {
            return back()
                ->withInput()
                ->withErrors([
                    'category_id' =>
                        'You can only use your own categories.',
                ]);
        }

        $product->update([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'price' => $data['price'],
            'category_id' => $data['category_id'],
            'stock_quantity' => $data['stock_quantity'],
            'image' => ImageUploader::store($request->file('image'), 'products', $product->image),
        ]);

        return redirect()
            ->route('vendor.products.index')
            ->with(
                'updated',
                $product->name
            );
    }


    /**
     * Remove the specified resource from storage.
     */
  public function destroy(Product $product)
    {
        if ($product->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $productName = $product->name;

        ImageUploader::delete($product->image);
        $product->delete();

        return redirect()
            ->route('vendor.products.index')
            ->with(
                'deleted',
                $productName
            );
    }
}
