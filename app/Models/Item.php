<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Item extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;

    protected $fillable = [
        'name',
        'section_id',
        'price',
        'unit_id',
        'is_raw_material'
    ];
  protected $hidden = [
        'created_at',
        'updated_at',
    ];
  
    public function section()
    {
        return $this->belongsTo(Section::class);
    }

   
    public function unit()
{
    return $this->belongsTo(Unit::class);
}

public function shipmentItems()
{
    return $this->hasMany(ShipmentItem::class);
}


}