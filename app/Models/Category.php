<?php

namespace App\Models;

use App\Traits\ApiScopes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
                            use HasFactory, ApiScopes;
    protected $fillable = ['name','description'];


//listas blancas
    protected $allowIncluded = ['services','products','company','services.carts'];
    protected $allowFilter = ['id','name','description'];  
    protected $allowSort = ['id','name','description'];
    
    public function services(){
    return $this->hasMany(Service::class);
}
public function products(){
    return $this->hasMany(Product::class);
}
public function company(){
    return $this->belongsTo(Company::class);
}
}
