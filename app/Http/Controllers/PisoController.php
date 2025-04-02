<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Ambiente;
use App\Models\Piso;
use App\Models\Edificio;

class PisoController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:editar-ubicacion');
        $this->middleware('permission:borrar-ubicacion', ['only' => ['destroy']]);
    }
  
    public function index()
    {
        $pisos = Piso::all();
        $edificios = Edificio::whereIn('id', $pisos->pluck('edificio_id'))->get();
        return view('ubicacion.index', ['pisos' => $pisos, 'edificios' => $edificios]);
    }

    public function create()
    {
        $edificios = Edificio::all();
        return view('pisos.crear', compact('edificios'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nombre_piso' => 'required|unique:pisos|max:255',
        ], [
            'nombre_piso.unique' => 'El nombre del piso ya existe.'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $piso = new Piso();
        $piso->nombre_piso = $request->nombre_piso;

        $edificio = Edificio::findOrFail($request->edificio_id);
        $piso->edificio()->associate($edificio);
        $piso->save();

        return redirect()->route('ubicacion.index');
    }

    public function update(Request $request, Piso $piso)
    {
        $request->validate([
            'nombre_piso' => 'required|string|max:255',
            'edificio_id' => 'required|integer|exists:edificios,id',
        ]);

        $piso->update([
            'nombre_piso' => $request->nombre_piso,
            'edificio_id' => $request->edificio_id,
        ]);

        return redirect()->route('ubicacion.index')->with('success', 'Piso actualizado con éxito');
    }

    public function edit(Piso $piso)
    {
        $edificios = Edificio::all();
        return view('pisos.editar', compact('piso', 'edificios'));
    }

    public function destroy(Piso $piso)
    {
        $piso->delete();
        return redirect()->route('ubicacion.index')->with('success', 'Piso eliminado con éxito');
    }
    
    public function destroyAmbiente(Ambiente $ambiente)
    {
        if ($ambiente->equipos->count() > 0) {
            return redirect()->route('ubicacion.index')->with('error', 'No se puede eliminar el ambiente porque tiene equipos asociados.');
        }

        $ambiente->delete();
        return redirect()->route('ubicacion.index');
    }
}
