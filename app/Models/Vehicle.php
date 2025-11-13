<?php

namespace App\Models;

use App\Traits\ApiScopes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
            use HasFactory, ApiScopes;
    protected $fillable = ['brand','model','year','plate','type'];


//listas blancas
    protected $allowIncluded = ['delivery','delivery.user'];
    protected $allowFilter = ['id','brand','model','year','plate','type'];  
    protected $allowSort = ['id', 'brand','model','year','plate','type'];
    public function delivery(){
    return $this->belongsTo(Delivery::class);
}

}
