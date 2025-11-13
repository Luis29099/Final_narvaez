<?php

namespace App\Models;

use App\Traits\ApiScopes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
                        use HasFactory, ApiScopes;
    protected $fillable = ['name','description','price','image'];


//listas blancas
    protected $allowIncluded = ['category','carts','orders','company'];
    protected $allowFilter = ['id','name','description','price','image'];  
    protected $allowSort = ['id','name','description','price','image'];
    
    public function category(){
    return $this->belongsTo(Category::class);
}
public function carts(){
    return $this->hasMany(Cart::class);
}
public function orders(){
    return $this->belongsTo(Order::class);
}
public function company(){
    return $this->belongsTo(Company::class);
}
}
