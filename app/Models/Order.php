<?php

namespace App\Models;

use App\Traits\ApiScopes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
                    use HasFactory, ApiScopes;
    protected $fillable = ['date','name_customer','address','phone','status','quatity'];


//listas blancas
    protected $allowIncluded = ['user','product','service','company','service.company'];
    protected $allowFilter = ['id','date','name_customer','address','phone','status','quatity'];  
    protected $allowSort = ['id','date','name_customer','address','phone','status','quatity'];
    
    public function user(){
    return $this->belongsTo(User::class);
}
public function product(){
    return $this->belongsTo(Product::class);
}
public function service(){
    return $this->belongsTo(Service::class);
}
public function company(){
    return $this->belongsTo(Company::class);
}
}
