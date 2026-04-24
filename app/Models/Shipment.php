<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shipment extends Model
{
    protected $fillable = [
        'supplier',
        'received_at',
    ];

 protected $hidden = [
        'created_at',
        'updated_at',
    ];
  

    /**
     * الشحنة تحتوي على عدة مواد
     */
    public function items()
    {
        return $this->hasMany(ShipmentItem::class);
    }

       
}