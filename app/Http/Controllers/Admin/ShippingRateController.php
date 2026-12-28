<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ShippingRate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShippingRateController extends Controller
{
    public function edit(): View
    {
        return view('admin.shipping.edit', [
            'rates' => ShippingRate::query()->orderBy('sort_order')->get(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'rates' => ['required', 'array'],
            'rates.*.name' => ['required', 'string', 'max:50'],
            'rates.*.cost' => ['required', 'numeric', 'min:0'],
            'rates.*.free_over_amount' => ['nullable', 'numeric', 'min:0'],
        ]);

        foreach ($data['rates'] as $id => $rateData) {
            $rate = ShippingRate::find($id);

            if (! $rate) {
                continue;
            }

            $rate->update([
                'name' => $rateData['name'],
                'cost' => $rateData['cost'],
                'free_over_amount' => $rateData['free_over_amount'] !== null && $rateData['free_over_amount'] !== ''
                    ? $rateData['free_over_amount']
                    : null,
            ]);
        }

        return redirect()
            ->route('admin.shipping.edit')
            ->with('updated', 'Shipping amounts');
    }
}
