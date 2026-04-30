<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Courier;
use Illuminate\Http\Request;

class CourierController extends Controller
{
    public function index()
    {
        $couriers = Courier::latest()->paginate(20);
        return view('admin.couriers.index', compact('couriers'));
    }

    public function create()
    {
        return view('admin.couriers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'charge' => 'required|numeric|min:0',
        ]);

        Courier::create([
            'name' => $request->name,
            'cities_available' => $request->cities_available,
            'zones_available' => $request->zones_available,
            'charge' => $request->charge,
            'is_active' => $request->has('is_active') ? 1 : 0,
        ]);

        return redirect()->route('admin.couriers')->with('success', 'Courier created successfully');
    }

    public function edit($id)
    {
        $courier = Courier::findOrFail($id);
        return view('admin.couriers.edit', compact('courier'));
    }

    public function update(Request $request, $id)
    {
        $courier = Courier::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'charge' => 'required|numeric|min:0',
        ]);

        $courier->update([
            'name' => $request->name,
            'cities_available' => $request->cities_available,
            'zones_available' => $request->zones_available,
            'charge' => $request->charge,
            'is_active' => $request->has('is_active') ? 1 : 0,
        ]);

        return redirect()->route('admin.couriers')->with('success', 'Courier updated successfully');
    }

    public function destroy($id)
    {
        Courier::findOrFail($id)->delete();
        return redirect()->route('admin.couriers')->with('success', 'Courier deleted successfully');
    }
}