<?php

namespace App\Http\Controllers;

use App\Models\Predio;

class UbicacionController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:ver-ubicacion', ['only' => ['index']]);
        $this->middleware('permission:crear-ubicacion', ['only' => ['create', 'store']]);
        $this->middleware('permission:editar-ubicacion', ['only' => ['edit', 'update']]);
        $this->middleware('permission:borrar-ubicacion', ['only' => ['destroy']]);
    }

    public function index()
    {
        $predios = Predio::with('edificios.pisos.ambientes.equipos')->get();
        return view('ubicacion.index', compact('predios'));
    }

    // Quitar si causa errores, funciona lo de arriba sin impresión en equipos
    public function equipos()
    {
        $predios = Predio::with('edificios.pisos.ambientes.equipos')->get();
        dd($predios); // Agrega esta línea para depurar y verificar los datos
        return view('equipos.index', compact('predios'));
    }
}
