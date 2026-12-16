<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $fillable = [
        'uuid', 'item_name', 'brand', 'stock', 'image', 'desc', 'location_id'
    ];


    public function location()
    {
        return $this->belongsTo(Location::class, 'location_id');
    }
}
