<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product_Attributes;
use App\Models\Product;
use Illuminate\Http\Request;
use League\CommonMark\Extension\Attributes\Node\Attributes;

class ProductAttributesController extends Controller
{
    public function index()
    {
        $attributes = Product_Attributes::with('product')
            ->latest()
            ->get();

        return view(
            'admin.product-attributes.index',
            compact('attributes')
        );
    }

    public function create()
    {
        $products = Product::orderBy('name')
            ->get();

        return view(
            'admin.product-attributes.create',
            compact('products')
        );
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => [
                'required',
                'exists:products,id'
            ],

            'attribute_name' => [
                'required',
                'string',
                'max:255'
            ],

            'attribute_value' => [
                'required',
                'string',
                'max:255'
            ],
        ]);

        Product_Attributes::create($data);

        return redirect()
            ->route('admin.product-attributes.index')
            ->with(
                'created',
                'Product attribute created successfully.'
            );
    }

    public function edit(Product_Attributes $productAttribute)
    {
        $products = Product::orderBy('name')
            ->get();

        return view(
            'admin.product-attributes.edit',
            compact(
                'productAttribute',
                'products'
            )
        );
    }

    public function update(
        Request $request,
        Product_Attributes $productAttribute
    ) {
        $data = $request->validate([
            'product_id' => [
                'required',
                'exists:products,id'
            ],

            'attribute_name' => [
                'required',
                'string',
                'max:255'
            ],

            'attribute_value' => [
                'required',
                'string',
                'max:255'
            ],
        ]);

        $productAttribute->update($data);

        return redirect()
            ->route('admin.product-attributes.index')
            ->with(
                'updated',
                'Product attribute updated successfully.'
            );
    }

    public function destroy(
        Product_Attributes $productAttribute
    ) {
        $productAttribute->delete();

        return redirect()
            ->route('admin.product-attributes.index')
            ->with(
                'deleted',
                'Product attribute deleted successfully.'
            );
    }
}
