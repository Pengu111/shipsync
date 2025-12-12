<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Customer;
use App\Models\Service;
use App\Models\Driver;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    // Show index (Eloquent with relations)
    public function index()
    {
    $orders = Order::with(['customer', 'service'])
        ->orderBy('order_date', 'desc')
        ->paginate(10);

    return view('orders.index', compact('orders'));
    }


    // Show create form
    public function create()
    {
        $customers = Customer::pluck('name', 'id');
        $services  = Service::pluck('name', 'id');
        $drivers   = Driver::pluck('name', 'id');

        return view('orders.create', compact('customers', 'services', 'drivers'));
    }

    // Store new order — recalc price on server side
    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_date'        => 'required|date',
            'customer_id'       => 'required|exists:customers,id',
            'service_id'        => 'required|exists:services,id',
            'driver_id'         => 'nullable|exists:drivers,id',
            'pickup_location'   => 'required|string',
            'delivery_location' => 'required|string',
            'km'                => 'required|numeric|min:0.01',
        ]);

        // ambil harga service dari DB (source of truth)
        $service      = Service::findOrFail($validated['service_id']);
        $servicePrice = $service->default_price;

        // generate order code
        $month = date('m'); // ambil bulan sekarang (01-12)

        $lastOrder = Order::whereMonth('order_date', $month)
            ->orderBy('id', 'desc')
            ->first();

        if ($lastOrder) {
            $lastNumber = (int) substr($lastOrder->order_code, -3);
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }

        $orderCode = 'order-' . $month . '-' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

        $data = [
            'order_code'        => $orderCode,
            'order_date'        => $validated['order_date'],
            'customer_id'       => $validated['customer_id'],
            'service_id'        => $validated['service_id'],
            'driver_id'         => $validated['driver_id'] ?? null,
            'pickup_location'   => $validated['pickup_location'],
            'delivery_location' => $validated['delivery_location'],
            'km'                => $validated['km'],
            'service_price'     => $servicePrice,
            'status'            => 'on_process',
        ];

        Order::create($data);

        return redirect()
            ->route('orders.index')
            ->with('success', 'Order berhasil dibuat.');
    }
}
