<?php

namespace App\Services\Warehouse;
use App\Models\PurchaseRequest;
use App\Models\Item;


class ItemService
{
    public function store(array $data): Item
{
    $item = Item::create($data);

    // صورة
    if (request()->hasFile('image')) {
        $item->addMediaFromRequest('image')
            ->toMediaCollection('item_image');
    }

    
    return $item;
}

}