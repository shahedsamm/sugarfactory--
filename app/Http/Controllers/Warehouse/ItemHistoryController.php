<?php

namespace App\Http\Controllers\Warehouse;

use App\Http\Controllers\Controller;
use App\Http\Requests\Warehouse\ItemHistoryRequest;
use App\Services\Warehouse\ItemHistoryService;
use App\Models\Item;

class ItemHistoryController extends Controller
{
    public function __construct(private ItemHistoryService $service) {}

    public function show(ItemHistoryRequest $request, Item $item)
    {
        $history = $this->service->getHistory($item);

        return response()->json([
            'status' => true,
            'item' => $item->name,
            'data' => $history
        ]);
    }
}