<?php

namespace App\Http\Controllers;

use App\Models\Local;
use App\Models\Marca;
use App\Models\Modelo;
use App\Models\Seminuevo;
use App\Models\Servicio;
use App\Models\TransporteRenting;

class HomeController extends Controller
{
    public function index()
    {
        $marcas = Marca::where('activo', true)->orderBy('orden')->get();

        $modelos = Modelo::with('marca')
            ->where('activo', true)
            ->where('destacado', true)
            ->whereHas('marca', fn ($q) => $q->where('activo', true))
            ->orderBy('orden')
            ->take(8)
            ->get();

        $servicios         = Servicio::where('activo', true)->orderBy('orden')->get();
        $locales           = Local::where('activo', true)->orderBy('orden')->get();
        $transporteRenting = TransporteRenting::where('activo', true)->orderBy('orden')->get();
        $seminuevos        = Seminuevo::where('activo', true)->orderBy('orden')->get(['id', 'nombre', 'slug', 'precio']);

        return view('home', compact('marcas', 'modelos', 'servicios', 'locales', 'transporteRenting', 'seminuevos'));
    }
}
