<?php

namespace App\Http\Controllers\Warehouse;
use App\Http\Controllers\Controller;
use App\Http\Requests\Warehouse\StoreItemRequest;
use App\Services\warehouse\ItemService;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    protected $service;

    public function __construct(ItemService $service)
    {
        $this->service = $service;
    }

    public function store(StoreItemRequest $request)
    {
        $item = $this->service->store($request->validated());

        return response()->json([
            'status' => true,
            'message' => 'تم إضافة المادة بنجاح',
           'data' => [
            ...$item->toArray(),
            'image' => $item->getFirstMediaUrl('item_image') // 🔥 هون الحل
        ]
        ]);
    }
}
