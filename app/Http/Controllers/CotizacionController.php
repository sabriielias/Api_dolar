<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CotizacionController extends Controller
{
    public function index()
{
    $cotizacion = 987.50; // o el valor que obtengas desde una API

    return view('welcome', compact('cotizacion'));
}

}   


 