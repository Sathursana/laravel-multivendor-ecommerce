<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Discount;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class DiscountController extends Controller
{
    public function index()
    {
        $discounts = Discount::latest()->paginate(10);

        return view('admin.discounts.index',
            compact('discounts')
        );
    }

    public function create()
    {
        return view('admin.discounts.create');
    }


    public function store(Request $request)
    {
        $data = $request->validate([
            'code' => ['required','string','max:50','unique:discounts,code',],
            'discount_type' => ['required',Rule::in([
                    'percentage',
                    'fixed',
                ]),
                
            ],

            'discount_value' => ['required','numeric','min:0.01',],
            'minimum_order_amount' => ['nullable','numeric','min:0',],
            'maximum_discount' => ['nullable','numeric','min:0',],
            'starts_at' => ['nullable','date',],
            'expires_at' => ['nullable','date','after_or_equal:starts_at',],
            'is_active' => ['nullable','boolean',],
        ]);

        $data['code'] =
            Str::upper(
                trim($data['code'])
            );

        $data['is_active'] =
            $request->boolean('is_active');

        $discount =
            Discount::create($data);

        return redirect()
            ->route('admin.discounts.index')
            ->with(
                'created',
                $discount->code
            );
    }


    public function edit(Discount $discount) {
        return view(
            'admin.discounts.edit',
            compact('discount')
        );
    }


    public function update(Request $request,Discount $discount
    ) {
        $data = $request->validate([
            'code' => [
                'required',
                'string',
                'max:50',

                Rule::unique(
                    'discounts',
                    'code'
                )->ignore($discount->id),
            ],

            'discount_type' => [
                'required',
                Rule::in([
                    'percentage',
                    'fixed',
                ]),
            ],

            'discount_value' => [
                'required',
                'numeric',
                'min:0.01',
            ],

            'minimum_order_amount' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'maximum_discount' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'starts_at' => [
                'nullable',
                'date',
            ],

            'expires_at' => [
                'nullable',
                'date',
                'after_or_equal:starts_at',
            ],

            'is_active' => [
                'nullable',
                'boolean',
            ],
        ]);

        $data['code'] =
            Str::upper(
                trim($data['code'])
            );

        $data['is_active'] =
            $request->boolean('is_active');

        $discount->update($data);

        return redirect()
            ->route('admin.discounts.index')
            ->with(
                'updated',
                $discount->code
            );
    }


    public function destroy(
        Discount $discount
    ) {
        $code = $discount->code;

        $discount->delete();

        return redirect()
            ->route('admin.discounts.index')
            ->with(
                'deleted',
                $code
            );
    }


    public function toggleStatus(
        Discount $discount
    ) {
        $discount->update([
            'is_active' =>
                ! $discount->is_active,
        ]);

        return back()->with(
            'updated',
            $discount->code
        );
    }
}
