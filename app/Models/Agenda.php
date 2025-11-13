<?php

namespace App\Models;

use App\Traits\ApiScopes;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Agenda extends Model
{
    use HasFactory, ApiScopes;
    protected $fillable = ['nombre', 
    'horarios',
    'activo'];

//listas blancas
    protected $allowIncluded = ['user'];
    protected $allowFilter = ['id', 'nombre'];  
    protected $allowSort = ['id', 'nombre'];
    public function user(){
    return $this->belongsTo(User::class);

}
   
}
