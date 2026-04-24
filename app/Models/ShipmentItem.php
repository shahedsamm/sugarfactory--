<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShipmentItem extends Model
{
    protected $fillable = [
        'shipment_id',
        'item_id',
        'quantity',
        'price',
        'expiry_date',
        'note',
    ];

    public function shipment()
    {
        return $this->belongsTo(Shipment::class);
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }
    public function batch()
{
    return $this->hasOne(ItemBatch::class);
}

    
}