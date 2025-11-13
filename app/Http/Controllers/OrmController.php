<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Agenda;
use Illuminate\Http\Request;

class OrmController extends Controller
{
    public function consulta(){
        $agenda=Agenda::find(1);
         return $agenda->user;
    }
}
