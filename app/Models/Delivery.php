<?php

namespace App\Models;

use App\Traits\ApiScopes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Delivery extends Model
{
        use HasFactory, ApiScopes;
    protected $fillable = ['gender','brith_date','vehicle_type','dni_document_front','dni_document_back','driving_license','transint','mandatory','profile_photo'];


//listas blancas
    protected $allowIncluded = ['vehicle','user'];
    protected $allowFilter = ['id','gender','brith_date','vehicle_type','dni_document_front','dni_document_back','driving_license','transint','mandatory','profile_photo'];  
    protected $allowSort = ['id', 'gender','brith_date','vehicle_type','dni_document_front','dni_document_back','driving_license','transint','mandatory','profile_photo'];
    public function vehicle(){
    return $this->hasOne(Vehicle::class);
}
public function user(){
    return $this->belongsTo(User::class);
}
}
