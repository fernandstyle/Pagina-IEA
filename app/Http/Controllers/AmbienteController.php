<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\DB;
use App\Models\Ambiente;
use App\Models\Piso;
use App\Models\Edificio;
use App\Models\Predio;

class AmbienteController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:editar-ubicacion');
        $this->middleware('permission:borrar-ubicacion', ['only' => ['destroy']]);
    }

    public function index()
    {       
        $predios = Predio::all();
        $ambientes = Ambiente::all();
        $pisos = Piso::whereIn('id', $ambientes->pluck('piso_id'))->get();

        return view('ubicacion.index', [
            'ambientes' => $ambientes,
            'pisos' => $pisos,
            'predios' => $predios 
        ]);
    }

    public function create()
    {
        $ambientes = Ambiente::all();
        $pisos = Piso::all();
        return view('ambientes.crear', compact('pisos'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nombre_ambiente' => 'required|unique:ambientes|max:255',
        ], [
            'nombre_ambiente.unique' => 'El nombre del ambiente ya existe.'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $ambiente = new Ambiente();
        $ambiente->nombre_ambiente = $request->nombre_ambiente;

        $piso = Piso::findOrFail($request->piso_id);

        $ambiente->piso()->associate($piso);
        $ambiente->save();

        return redirect()->route('ubicacion.index');
    }

    public function edit(Ambiente $ambiente)
    {
        $pisos = Piso::all();
        return view('ambientes.editar', compact('ambiente', 'pisos'));
    }

    public function update(Request $request, Ambiente $ambiente)
    {
        $request->validate([
            'nombre_ambiente' => 'required|string|max:255',
            'piso_id' => 'required|integer|exists:pisos,id',
        ]);

        $ambiente->update([
            'nombre_ambiente' => $request->nombre_ambiente,
            'piso_id' => $request->piso_id,
        ]);

        return redirect()->route('ubicacion.index')->with('success', 'Ambiente actualizado con éxito');
    }

    public function destroy(Ambiente $ambiente)
    {
        if ($ambiente->equipos()->count() > 0) {
            return redirect()->route('ubicacion.index')
                ->with('error', '⚠️ No se puede eliminar el ambiente porque aún tiene equipos asignados.');
        }

        $ambiente->delete();

        return redirect()->route('ubicacion.index')
            ->with('success', 'Ambiente eliminado con éxito.');
    }
    public function migrar($id)
{
    $ambiente = Ambiente::findOrFail($id);
    $predios = Predio::all();
    $edificios = Edificio::where('predio_id', $ambiente->predio_id)->get(); 
    $pisos = Piso::where('edificio_id', $ambiente->edificio_id)->get(); 
    $ambientes = Ambiente::all();

    return view('ambientes.migrar', compact('ambiente', 'predios', 'edificios', 'pisos', 'ambientes'));
}

    public function migrarStore(Request $request, $id)
    {
        $ambiente = Ambiente::findOrFail($id);

        $request->validate([
            'predio_id' => 'required|exists:predios,id',
            'edificio_id' => 'required|exists:edificios,id',
            'piso_id' => 'required|exists:pisos,id',
            'ambiente_id' => 'required|exists:ambientes,id',
        ]);

        $nuevoAmbiente = Ambiente::findOrFail($request->input('ambiente_id'));

        $ambiente->equipos()->update(['ambiente_id' => $nuevoAmbiente->id]);

        return redirect()->route('ambientes.index')->with('success', 'Equipos migrados con éxito.');
    }

    public function procesarMigracion(Request $request, $id)
    {
        $request->validate([
            'nuevo_ambiente_id' => 'required|exists:ambientes,id',
        ]);

        $ambienteActual = Ambiente::findOrFail($id);
        $nuevoAmbiente = Ambiente::findOrFail($request->nuevo_ambiente_id);

        DB::table('equipos')
            ->where('ambiente_id', $ambienteActual->id)
            ->update(['ambiente_id' => $nuevoAmbiente->id]);

        return redirect()->route('ubicacion.index')->with('success', 'Equipos migrados exitosamente.');
    }

    public function obtenerEdificios($predio_id)
    {
        $edificios = Edificio::where('predio_id', $predio_id)->get();
        return response()->json($edificios);
    }

    public function obtenerPisos($edificio_id)
    {
        $pisos = Piso::where('edificio_id', $edificio_id)->get();
        return response()->json($pisos);
    }

    public function obtenerAmbientes($piso_id)
    {
        $ambientes = Ambiente::where('piso_id', $piso_id)->get();
        return response()->json($ambientes);
    }

}
