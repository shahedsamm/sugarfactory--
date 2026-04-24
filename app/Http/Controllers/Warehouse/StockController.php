<?php

namespace App\Http\Controllers\Warehouse;

use App\Http\Controllers\Controller;
use App\Services\Warehouse\StockService;
use App\Models\Item;

class StockController extends Controller
{
    private StockService $service;

    public function __construct(StockService $service)
    {
        $this->service = $service;
    }

    public function all()
    {
        return response()->json([
            'status' => true,
            'data' => $this->service->allItemsSummary()
        ]);
    }

    public function show(Item $item)
    {
        return response()->json([
            'status' => true,
            'data' => $this->service->singleItemSummary($item)
        ]);
    }
}