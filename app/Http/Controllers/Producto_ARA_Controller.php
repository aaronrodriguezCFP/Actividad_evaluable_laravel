<?php

namespace App\Http\Controllers;

use App\Models\Producto_ARA; // <-- IMPORTANTE: este use debe existir y coincidir

class Producto_ARA_Controller extends Controller
{
    public function index()
    {
        $productos = Producto_ARA::orderBy('nombre')->get();
        return view('productos.index', compact('productos'));
    }

    public function show($id)
    {
        $producto = Producto_ARA::findOrFail($id);
        return view('productos.show', compact('producto'));
    }
}
