<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use MeShaon\RequestAnalytics\Contracts\CanAccessAnalyticsDashboard;
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements CanAccessAnalyticsDashboard, JWTSubject
{
    use HasFactory, Notifiable;

    /**
     * Determine if the user can access the analytics dashboard.
     */
    public function canAccessAnalyticsDashboard(): bool
    {
        // Implement your logic here. For now, allow all users.
        return $this->role === 'admin';
    }

    /**
     * Get the identifier that will be stored in the JWT subject claim.
     *
     * @return mixed
     */
    public function getJWTIdentifier()
    {
        return $this->getKey(); // Return the primary key of the user (id)
    }

    /**
     * Return a key value array, containing any custom claims to be added to the JWT.
     *
     * @return array
     */
    public function getJWTCustomClaims()
    {
        return [];
    }

    protected $guarded = [];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'email_verified_at',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'agree_to_terms' => 'boolean',
            'id' => 'integer',
        ];
    }

    public function carts()
    {
        return $this->hasMany(Cart::class, 'user_id', 'id');
    }

    public function orders(){
        return $this->hasMany(Order::class, 'user_id', 'id');
    }

    public function billingAddress(){
        return $this->hasOne(BillingAddress::class, 'user_id', 'id');
    }
}