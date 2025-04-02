<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Equipo;
use App\Models\Ambiente;
use App\Models\Imagen;
use App\Models\Estado;
use App\Models\Prestamo;
use App\Models\Situacion;
use App\Models\User;


use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;

class EquipoController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:ver-equipo', ['only' => ['index']]);
        $this->middleware('permission:crear-equipo', ['only' => ['create', 'store']]);
        $this->middleware('permission:editar-equipo', ['only' => ['edit', 'update']]);
        $this->middleware('permission:borrar-equipo', ['only' => ['destroy']]);
    }

    public function index(Request $request)
{
    // Inicializamos la consulta con las relaciones necesarias
    $query = Equipo::with('imagenes', 'ambiente.piso.edificio', 'situacion', 'encargado');  // Cargamos las relaciones de situación y encargado

    // Verificar si se proporciona un término de búsqueda
    if ($request->filled('search')) {
        $searchTerm = $request->search;
        $query->where(function ($q) use ($searchTerm) {
            $q->where('nombre', 'like', '%' . $searchTerm . '%')
              ->orWhere('placa', 'like', '%' . $searchTerm . '%');
        });
    }

    // Verificar si se han encontrado equipos a través de la búsqueda por imagen
    if ($request->filled('equipos')) {
        $equiposIds = explode(',', $request->equipos);
        $query->whereIn('id', $equiposIds);
    }

    // Obtener los equipos paginados
    $equipos = $query->paginate(10);

    // Convertir los resultados a colección antes de aplicar map()
    $ambienteIds = collect($equipos->items())->pluck('ambiente_id')->unique()->toArray();

    // Obtener los ambientes relacionados
    $ambientes = Ambiente::whereIn('id', $ambienteIds)->get();

    // Variable para saber si se realizó una búsqueda
    $searchPerformed = $request->filled('search') || $request->filled('equipos');

    return view('equipos.index', compact('equipos', 'ambientes', 'searchPerformed'));
}



    public function create()
    {
        $ambientes = Ambiente::all();
        $equipos = Equipo::all();
        $estados = Estado::all();
        $situaciones = Situacion::all();
        $encargados = User::all();
        return view('equipos.crear', compact('ambientes', 'estados','situaciones','encargados'));
    }
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'placa' => 'nullable|string|max:255', // No obligatorio
            'nombre' => 'required|string|max:255', // Obligatorio
            'ambiente_id' => 'nullable|exists:ambientes,id',
            'estado_id' => 'nullable|exists:estados,id',
            'imagenes.*' => 'nullable|image|mimes:jpeg,jpg',

            'descripcion' => 'nullable|string',
            'codigo_anterior' => 'nullable|string',
            'placa_anterior' => 'nullable|string',

            'situacion_id' => 'nullable|exists:situaciones,id',
            'encargado_id' => 'nullable|exists:users,id', // Asegurarse de que el ID sea válido
        ],[
            'nombre.required' => 'El campo Nombre del equipo es obligatorio.',
        ]);


        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $equipo = new Equipo();
        $equipo->placa = $request->placa;
        $equipo->nombre = $request->nombre;
        $equipo->descripcion = $request->descripcion ?? 'Sin descripción';
        $equipo->codigo_anterior = $request->codigo_anterior;
        $equipo->placa_anterior = $request->placa_anterior;
        
        $equipo->ambiente_id = $request->ambiente_id;
        $equipo->estado_id = $request->estado_id;
        $equipo->situacion_id = $request->situacion_id;
        $equipo->encargado_id = $request->encargado_id; // Guardar el ID del encargado

        if ($request->filled('ambiente_id')) {
            $ambiente = Ambiente::find($request->ambiente_id);
            if ($ambiente) {
                $equipo->ambiente()->associate($ambiente);
            }
        }

        if ($request->filled('estado_id')) {
            $equipo->estado_id = $request->estado_id;
        }

        $equipo->save();

        if ($request->hasFile('imagenes')) {
            foreach ($request->file('imagenes') as $imagen) {
                $extension = strtolower($imagen->getClientOriginalExtension());
                if (!in_array($extension, ['jpg', 'jpeg'])) {
                    return redirect()->back()->withErrors(['imagenes' => 'Cada imagen debe tener extensión .jpg o .jpeg.'])->withInput();
                }

                $rutaGuardarImg = 'imagen/';
                $imagenEquipo = date('YmdHis') . "_" . $imagen->getClientOriginalName();
                $imagen->move(public_path($rutaGuardarImg), $imagenEquipo);

                Imagen::create([
                    'equipo_id' => $equipo->id,
                    'ruta' => $imagenEquipo,
                ]);
            }
        }

        return redirect()->route('equipos.index')->with('success', 'Equipo creado correctamente.');
    }

    public function edit($id)
    {
        $equipo = Equipo::find($id);
        $ambientes = Ambiente::pluck('nombre_ambiente', 'id')->all();
        $equipoambiente = $equipo->ambiente ? $equipo->ambiente->id : null;
        $estados = Estado::all();
        $situaciones = Situacion::all();
        $encargados = User::all();

        return view('equipos.editar', compact('equipo', 'ambientes', 'equipoambiente','estados','situaciones','encargados'));
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'nombre' => 'nullable|string|max:255',
            'placa' => 'nullable|string|max:255',
            'imagenes.*' => 'nullable|image|mimes:jpeg,jpg',

            'ambiente_id' => 'nullable|exists:ambientes,id',
            'estado_id' => 'nullable|exists:estados,id',

            'descripcion' => 'nullable|string',
            'codigo_anterior' => 'nullable|string',
            'placa_anterior' => 'nullable|string',

            'situacion_id' => 'nullable|exists:situaciones,id',
            'encargado_id' => 'nullable|exists:users,id', // Asegurarse de que el ID sea válido
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $equipo = Equipo::find($id);
        if (!$equipo) {
            return redirect()->back()->withErrors(['equipo' => 'El equipo no se encontró.']);
        }

        $equipo->nombre = $request->input('nombre', $equipo->nombre);
        $equipo->placa = $request->input('placa', $equipo->placa);
        $equipo->codigo_anterior = $request->input('codigo_anterior', $equipo->codigo_anterior);
        $equipo->placa_anterior = $request->input('placa_anterior', $equipo->placa_anterior);

        $equipo->ambiente_id = $request->ambiente_id;
        $equipo->estado_id = $request->estado_id;
        $equipo->situacion_id = $request->situacion_id;
        $equipo->encargado_id = $request->encargado_id;

        $equipo->descripcion = $request->descripcion ?? 'Sin descripción';
        
        if ($request->filled('ambiente_id')) {
            $equipo->ambiente_id = $request->ambiente_id;
        }

        $equipo->save();

        if ($request->hasFile('imagenes')) {
            foreach ($request->file('imagenes') as $imagen) {
                $rutaGuardarImg = 'imagen/';
                $extension = strtolower($imagen->getClientOriginalExtension());

                if (!in_array($extension, ['jpg', 'jpeg'])) {
                    return redirect()->back()->withErrors(['imagenes' => 'Uno de los archivos seleccionados no es una imagen válida.'])->withInput();
                }

                $imagenProducto = date('YmdHis') . "_" . uniqid() . "." . $extension;
                $imagen->move(public_path($rutaGuardarImg), $imagenProducto);

                Imagen::create([
                    'equipo_id' => $equipo->id,
                    'ruta' => $imagenProducto,
                ]);
            }
        }

        return redirect()->route('equipos.index')->with('success', 'Equipo actualizado correctamente');
    }

    public function destroy($id)
    {
        $equipo = Equipo::findOrFail($id);
        Prestamo::where('equipo_id', $id)->delete();
        $equipo->delete();

        return redirect()->route('equipos.index')->with('success', 'Equipo eliminado con éxito');
    }

    public function eliminarImagen($equipo_id, $imagen_id)
    {
        $imagen = Imagen::find($imagen_id);
        if ($imagen) {
            $imagen_path = public_path('imagen/' . $imagen->ruta);
            if (File::exists($imagen_path)) {
                File::delete($imagen_path);
            }
            $imagen->delete();
        }

        return redirect()->route('equipos.edit', $equipo_id)->with('success', 'Imagen eliminada correctamente.');
    }
    public function buscarDocente(Request $request)
    {
        // Asegurarse de que haya un término de búsqueda
        if ($request->has('query')) {
            $query = $request->input('query');
            
            // Buscar todos los usuarios que coincidan con el término de búsqueda
            $usuarios = User::where('name', 'like', '%' . $query . '%')->get();

            // Retornar los resultados como un JSON
            return response()->json($usuarios);
        }

        return response()->json([]);
    }
}
