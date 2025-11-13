<?php

namespace App\Models;

use App\Traits\ApiScopes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
        use HasFactory, ApiScopes;
    protected $fillable = ['name'];

//listas blancas
    protected $allowIncluded = ['users'];
    protected $allowFilter = ['id', 'name'];  
    protected $allowSort = ['id', 'name'];
    public function users(){
    return $this->belongsToMany(User::class);

}
}
