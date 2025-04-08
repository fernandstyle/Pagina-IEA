<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Prestamo;
use App\Models\Equipo;
use App\Models\Estado;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;

class PrestamoController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:ver-prestamo')->only(['verificarPrestamos', 'historial', 'pendientesDevolucion']);
    }

    public function index(Request $request)
    {
        $query = Equipo::query();

        if ($request->has('search')) {
            $searchTerm = $request->search;
            $query->where('nombre', 'like', '%' . $searchTerm . '%')
                  ->orWhere('placa', 'like', '%' . $searchTerm . '%');
        }

        $equipos = $query->paginate(15);

        $prestamos = Prestamo::with('user', 'equipo')->get();

        return view('prestamos.index', compact('prestamos', 'equipos'));
    }

    public function verificarPrestamos()
    {
        $prestamosPendientes = Prestamo::where('estado', 'pendiente')->with('user', 'equipo')->get();

        return view('prestamos.verificar_prestamos', compact('prestamosPendientes'));
    }

    public function update(Request $request, Prestamo $prestamo)
    {
        $request->validate([
            'observaciones' => 'nullable|string|max:255',
        ]);

        $observaciones = $request->input('observaciones', ' ');
        if (trim($observaciones) === '') {
            $observaciones = ' ';
        }

        if ($request->input('action') == 'aprobar') {
            $prestamo->update([
                'estado' => 'aprobado',
                'fecha_aprobacion' => Carbon::now(),
                'observaciones' => $observaciones,
            ]);
            
            $prestamo->equipo->update([
            'estado_id' => Estado::where('nombre', 'En préstamo')->first()->id
        ]);
            return redirect()->route('verificar_prestamos')->with('success', 'Préstamo aprobado correctamente.');
        } elseif ($request->input('action') == 'rechazar') {
            $prestamo->update([
                'estado' => 'rechazado',
                'fecha_rechazo' => Carbon::now(), 
                'observaciones' => $observaciones,
            ]);
            return redirect()->route('verificar_prestamos')->with('success', 'Préstamo rechazado correctamente.');
        }

        return redirect()->route('verificar_prestamos')->with('error', 'Acción no válida.');
    }

    public function store(Request $request)
    {
        $rules = [
            'equipo_id' => 'required|exists:equipos,id',
        ];

        $messages = [
            'equipo_id.exists' => 'El equipo seleccionado no es válido.',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $equipo = Equipo::findOrFail($request->equipo_id);
        $prestamoActivo = Prestamo::where('equipo_id', $equipo->id)
                                ->whereIn('estado', ['pendiente', 'aprobado'])
                                ->exists();

        if ($prestamoActivo) {
            return redirect()->back()->with('error', '⚠️ El equipo "' . $equipo->nombre . '" ya está en préstamo. Por favor, elige otro equipo.');
        }

        Prestamo::create([
            'usuario_id' => Auth::user()->id,
            'equipo_id' => $request->equipo_id,
            'fecha_inicio' => Carbon::now(),
            'fecha_fin' => Carbon::now(),
            'estado' => 'pendiente', 
            'observaciones' => $request->input('observaciones', ''), 
            'observaciones_finales' => $request->input('observaciones_finales', ''), 
        ]);

        return redirect()->route('prestamos.index')->with('success', '✅ Préstamo solicitado exitosamente.');
    }

    public function historial(Request $request)
    {
        $query = Prestamo::with('equipo', 'user');

        if ($request->has('search')) {
            $searchTerm = $request->input('search');

            $query->whereHas('user', function($q) use ($searchTerm) {
                $q->where('name', 'like', '%' . $searchTerm . '%')
                  ->orWhere('email', 'like', '%' . $searchTerm . '%');
            })->orWhereHas('equipo', function($q) use ($searchTerm) {
                $q->where('nombre', 'like', '%' . $searchTerm . '%')
                  ->orWhere('placa', 'like', '%' . $searchTerm . '%');
            })->orWhere('estado', 'like', '%' . $searchTerm . '%')
              ->orWhere('observaciones', 'like', '%' . $searchTerm . '%')
              ->orWhere('observaciones_finales', 'like', '%' . $searchTerm . '%');
        }

        $prestamos = $query->paginate(15);

        return view('prestamos.historial', compact('prestamos'));
    }

    public function pendientesDevolucion()
    {
        $prestamos = Prestamo::where('estado', 'aprobado')->with('equipo')->get();

        return view('prestamos.pendientes_devolucion', compact('prestamos'));
    }

    public function devolver(Request $request, Prestamo $prestamo)
    {
        $request->validate([
            'observaciones_finales' => 'nullable|string|max:255',
        ]);

        $observacionesFinales = $request->input('observaciones_finales', ' ');
        if (trim($observacionesFinales) === '') {
            $observacionesFinales = ' ';
        }

        $prestamo->update([
            'estado' => 'devuelto',
            'fecha_fin' => Carbon::now(), 
            'observaciones_finales' => $observacionesFinales,
        ]);
        
        $prestamo->equipo->update([
            'estado_id' => Estado::where('nombre', 'En uso')->first()->id
        ]);

        return redirect()->route('prestamos.pendientes_devolucion')->with('success', 'Préstamo devuelto correctamente.');
    }

    public function destroy($id)
    {
        $equipo = Equipo::findOrFail($id);

        Prestamo::where('equipo_id', $id)->update(['equipo_id' => null]);

        $equipo->delete();

        return redirect()->route('equipos.index')
                         ->with('success', 'Equipo eliminado con éxito');
    }
}
