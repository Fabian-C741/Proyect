<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ShippingZone;
use Illuminate\Http\Request;

class ShippingController extends Controller
{
    public function index()
    {
        $zones = ShippingZone::latest()->paginate(15);
        return view('admin.shipping.index', compact('zones'));
    }

    public function create()
    {
        return view('admin.shipping.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'states' => 'nullable|string',
            'base_price' => 'required|numeric|min:0',
            'price_per_kg' => 'nullable|numeric|min:0',
            'min_days' => 'required|integer|min:1',
            'max_days' => 'required|integer|min:1|gte:min_days',
            'active' => 'boolean',
        ]);

        $validated['active'] = $request->boolean('active', true);

        ShippingZone::create($validated);

        return redirect()->route('admin.shipping.index')
            ->with('success', 'Zona de envío creada correctamente.');
    }

    public function edit(ShippingZone $shipping)
    {
        return view('admin.shipping.edit', ['zone' => $shipping]);
    }

    public function update(Request $request, ShippingZone $shipping)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'states' => 'nullable|string',
            'base_price' => 'required|numeric|min:0',
            'price_per_kg' => 'nullable|numeric|min:0',
            'min_days' => 'required|integer|min:1',
            'max_days' => 'required|integer|min:1|gte:min_days',
            'active' => 'boolean',
        ]);

        $validated['active'] = $request->boolean('active', true);

        $shipping->update($validated);

        return redirect()->route('admin.shipping.index')
            ->with('success', 'Zona de envío actualizada correctamente.');
    }

    public function destroy(ShippingZone $shipping)
    {
        $shipping->delete();

        return redirect()->route('admin.shipping.index')
            ->with('success', 'Zona de envío eliminada correctamente.');
    }
}
