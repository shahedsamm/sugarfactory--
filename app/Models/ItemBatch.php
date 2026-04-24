<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItemBatch extends Model
{
    protected $fillable = [
   'shipment_item_id',
    'quantity',
    'entered_at',
    'note',
    'price',
    'expiry_date',
];

public function item()
{
    return $this->belongsTo(Item::class);
}

public function shipmentItem()
{
    return $this->belongsTo(ShipmentItem::class);
}
}
