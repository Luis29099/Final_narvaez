<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Traits\ApiScopes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, ApiScopes;
    protected $fillable = ['name','lastname','email','country','phone','pasword'];

//listas blancas
    protected $allowIncluded = ['roles','carts','delivery','company','orders','company.products','delivery.vehicle','carts.product','orders.service'];
    protected $allowFilter = ['id','name','lastname','email','country','phone','pasword'];  
    protected $allowSort = ['id', 'name','lastname','email','country','phone','pasword'];
    public function roles(){
    return $this->belongsToMany(Role::class);
}
public function carts(){
    return $this->hasMany(Cart::class);
}
public function delivery(){
    return $this->hasOne(Delivery::class);
}
public function company(){
    return $this->hasOne(Company::class);
}
public function orders(){
    return $this->hasMany(Order::class);
}
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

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
}
