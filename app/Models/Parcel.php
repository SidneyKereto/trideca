<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Parcel extends Model
{
    protected $guarded = [];

    protected $casts = ['submitted_at' => 'datetime', 'published_at' => 'datetime'];

    public function seller() { return $this->belongsTo(User::class, 'seller_id'); }
    public function documents() { return $this->hasMany(Document::class); }
    public function reports() { return $this->hasMany(VerificationReport::class); }
    public function inquiries() { return $this->hasMany(Inquiry::class); }
    public function savedBy() { return $this->hasMany(SavedParcel::class); }
}
