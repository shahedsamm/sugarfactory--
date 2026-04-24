<?php

namespace App\Http\Controllers\Warehouse;

use App\Http\Controllers\Controller;
use App\Http\Requests\Warehouse\StoreShipmentRequest;
use App\Services\Warehouse\ShipmentService;

class ShipmentController extends Controller
{
    public function __construct(private ShipmentService $service) {}

    public function store(StoreShipmentRequest $request)
    {
        $shipment = $this->service->store($request->validated());

        return response()->json([
            'status' => true,
            'message' => 'تم استلام الشحنة بنجاح',
            'data' => $shipment
        ]);
    }
    public function index()
{
    $shipments = \App\Models\Shipment::with('items.item')->latest()->get();

    return response()->json([
        'status' => true,
        'data' => $shipments
    ]);
}

public function show(\App\Models\Shipment $shipment)
{
    $shipment->load('items.item');

    return response()->json([
        'status' => true,
        'data' => $shipment
    ]);
}
}
