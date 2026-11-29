<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ParcelPhoto extends Model
{
    protected $guarded = [];

    public function parcel()
    {
        return $this->belongsTo(Parcel::class);
    }
}