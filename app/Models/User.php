<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role_id', 'phone', 'status'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Role Relationship
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    // Seller KYC Identity Profile Relationship
    public function sellerProfile()
    {
        return $this->hasOne(SellerProfile::class);
    }

    // Seller Land Parcels
    public function parcels()
    {
        return $this->hasMany(Parcel::class, 'seller_id');
    }

    // Officer Verification Reports
    public function verificationReports()
    {
        return $this->hasMany(VerificationReport::class, 'officer_id');
    }
}
