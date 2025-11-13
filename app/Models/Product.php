<?php

namespace App\Models;

use App\Traits\ApiScopes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
            use HasFactory, ApiScopes;
    protected $fillable = ['name','description','price','quantity','image'];


//listas blancas
    protected $allowIncluded = ['category','company','carts','orders','category.services','company.user','carts.service'];
    protected $allowFilter = ['id','name','description','price','quantity','image'];  
    protected $allowSort = ['id', 'name','description','price','quantity','image'];
    
    public function category(){
    return $this->belongsTo(Category::class);
}
public function company(){
    return $this->belongsTo(Company::class);
}
public function carts(){
    return $this->hasMany(Cart::class);
}
public function orders(){
    return $this->hasMany(Order::class);

}
}