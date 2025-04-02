<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Edificio;
use App\Models\Predio;

class EdificioController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:editar-ubicacion');
        $this->middleware('permission:borrar-ubicacion', ['only' => ['destroy']]);
    }

    public function index()
    {       
        $edificios = Edificio::all();
        $predios = Predio::whereIn('id', $edificios->pluck('predio_id'))->get();

        return view('ubicacion.index', ['edificios' => $edificios, 'predios' => $predios]);
    }

    public function create()
    {
        $predios = Predio::all();
        return view('edificios.crear', compact('predios'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nombre_edificio' => 'required|unique:edificios|max:255',
        ], [
            'nombre_edificio.unique' => 'El nombre del edificio ya existe.'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $edificio = new Edificio();
        $edificio->nombre_edificio = $request->nombre_edificio;

        $predio = Predio::findOrFail($request->predio_id);

        $edificio->predio()->associate($predio);
        $edificio->save(); 
        
        return redirect()->route('ubicacion.index');
    }

    public function edit($id)
    {
        $edificio = Edificio::findOrFail($id);
        $predios = Predio::all();
        return view('edificios.editar', compact('edificio', 'predios'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre_edificio' => 'required|string|max:255',
            'predio_id' => 'required|exists:predios,id'
        ]);

        $edificio = Edificio::findOrFail($id);
        $edificio->nombre_edificio = $request->nombre_edificio;
        $edificio->predio_id = $request->predio_id;
        $edificio->save();

        return redirect()->route('ubicacion.index')
                         ->with('success', 'Edificio actualizado con éxito');
    }

    public function destroy(Edificio $edificio)
    {
        $edificio->delete();
    
        return redirect()->route('ubicacion.index');
    }
}
