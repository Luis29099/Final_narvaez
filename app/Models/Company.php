<?php

namespace App\Models;

use App\Traits\ApiScopes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
                use HasFactory, ApiScopes;
    protected $fillable = ['company_name','nit','person_type','legal_representative_email','terms_and_conditions','bank_name'];

//listas blancas
    protected $allowIncluded = ['categories','user','orders','products','services'];
    protected $allowFilter = ['id','company_name','nit','person_type','legal_representative_email','terms_and_conditions','bank_name'];  
    protected $allowSort = ['id', 'company_name','nit','person_type','legal_representative_email','terms_and_conditions','bank_name'];
    public function user(){
    return $this->belongsTo(User::class);
}
public function categories(){
    return $this->hasMany(Category::class);
}
public function orders(){
    return $this->hasMany(Order::class);
}
public function products(){
    return $this->hasMany(Product::class);
}
public function services(){
    return $this->hasMany(Service::class);
}
}
