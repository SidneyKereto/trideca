<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SavedParcel extends Model
{
    protected $guarded = [];

    public function parcel() { return $this->belongsTo(Parcel::class); }
    public function buyer() { return $this->belongsTo(User::class, 'buyer_id'); }
}
