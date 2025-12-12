<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Service;

class ServiceController extends Controller
{

    public function index(Request $request)
    {
        $services = Service::latest()->paginate(15);
        return view('services.index', compact('services'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'code' => 'required|string|max:50|unique:services,code',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'default_price' => 'nullable|numeric|min:0',
        ]);

        Service::create($data);

        return redirect()
            ->route('services.index')
            ->with('success', 'Service berhasil ditambahkan.');
    }
}