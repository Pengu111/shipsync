<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Driver;

class DriverController extends Controller
{
    public function index()
    {
        // optional: tampilkan list kalau sudah ada
        $drivers = Driver::latest()->paginate(15);
        return view('drivers.index', compact('drivers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'phone'       => 'nullable|string|max:50',
            'address'     => 'nullable|string',
            'base_salary' => 'nullable|numeric|min:0',
            'is_active'   => 'nullable|boolean',
        ]);

        $validated['is_active'] = (bool)($request->input('is_active', 0));

        Driver::create($validated);

        return redirect()->route('drivers.index')->with('success', 'Driver created.');
    }
}
