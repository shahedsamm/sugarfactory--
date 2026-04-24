<?php

namespace App\Services\Warehouse;

use App\Models\Item;

class ItemHistoryService
{
    public function getHistory(Item $item)
    {
        return $item->shipmentItems()
            ->with([
                'shipment',
                'batch'
            ])
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($shipmentItem) {

                return [
                    'shipment_id' => $shipmentItem->shipment->id,
                    'supplier' => $shipmentItem->shipment->supplier,
                    'received_at' => $shipmentItem->shipment->received_at,

                    'quantity' => $shipmentItem->quantity,
                    'price' => $shipmentItem->price,

                    'batch' => [
                        'expiry_date' => $shipmentItem->batch?->expiry_date,
                        'entered_at' => $shipmentItem->batch?->entered_at,
                        'note' => $shipmentItem->batch?->note,
                    ],
                ];
            });
    }
}