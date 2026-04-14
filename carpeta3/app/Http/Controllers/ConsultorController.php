<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ConsultorController extends Controller
{
    public function index()
    {
        return view('consultor.menuConsultor');
    }
}
