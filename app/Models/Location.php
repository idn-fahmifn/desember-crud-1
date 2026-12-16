<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    protected $fillable = [
        'uuid', 'location_name', 'size', 'desc'
    ];


    public function item()
    {
        return $this->hasMany(Item::class, 'location_id');
    }

}
