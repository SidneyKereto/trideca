<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VerificationReport extends Model
{
    protected $guarded = [];

    protected $casts = ['audit_checklist' => 'array'];

    public function parcel() { return $this->belongsTo(Parcel::class); }
    public function officer() { return $this->belongsTo(User::class, 'officer_id'); }
}
