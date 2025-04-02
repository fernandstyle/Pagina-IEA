<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Predio;

class PredioController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:editar-ubicacion');
        $this->middleware('permission:borrar-ubicacion', ['only' => ['destroy']]);
    }

    public function index()
    {
        $predios = Predio::with('edificios.pisos')->get();
        return view('ubicacion.index', compact('predios'));
    }

    public function create()
    {
        return view('predios.crear');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nombre_predio' => 'required|unique:predios|max:255',
        ], [
            'nombre_predio.unique' => 'El nombre del predio ya existe.'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $predio = new Predio();
        $predio->nombre_predio = $request->nombre_predio;
        $predio->save();

        return redirect()->route('ubicacion.index');
    }

    public function edit($id)
    {
        $predio = Predio::findOrFail($id);
        return view('predios.editar', compact('predio'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre_predio' => 'required|string|max:255',
        ]);

        $predio = Predio::findOrFail($id);
        $predio->nombre_predio = $request->nombre_predio;
        $predio->save();

        return redirect()->route('ubicacion.index')
            ->with('success', 'Predio actualizado con éxito');
    }

    public function destroy(Predio $predio)
    {
        $predio->delete();

        return redirect()->route('ubicacion.index');
    }
}
