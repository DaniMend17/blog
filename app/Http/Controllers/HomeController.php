<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function __invoke()
    {
        //* Retorna una vista y recibe unicamente el nombre de la vista sin la extensión blade.php
        return view('welcome');
    }
}
