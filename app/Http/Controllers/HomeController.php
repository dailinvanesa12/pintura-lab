<?php

namespace App\Http\Controllers;

use App\Models\Categoria;

class HomeController extends Controller
{
    public function index()
    {
        $categorias = Categoria::where('activa', true)
            ->orderBy('nombre')
            ->get();

        return view('home', compact('categorias'));
    }
}