<?php

namespace App\Models;

use App\Traits\ApiScopes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
                use HasFactory, ApiScopes;
    protected $fillable = ['quantity'];


//listas blancas
    protected $allowIncluded = ['user','product','service','product.company','user.delivery','service.orders'];
    protected $allowFilter = ['id','quantity'];  
    protected $allowSort = ['id', 'quantity'];
    
    public function user(){
    return $this->belongsTo(User::class);
}
public function product(){
    return $this->belongsTo(Product::class);
}
public function service(){
    return $this->belongsTo(Service::class);
}
}
