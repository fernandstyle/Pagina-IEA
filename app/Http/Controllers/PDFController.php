<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Equipo;
use Barryvdh\DomPDF\Facade\Pdf;

class PDFController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:ver-equipo');
    }

    public function generarPDF()
    {
        $equipos = Equipo::with([
            'ambiente.piso.edificio.predio',
            'encargado'
        ])->get();

        // Agrupar por encargado_id (o 'sin_encargado' si es null)
        $equiposAgrupados = $equipos->groupBy(function ($equipo) {
            return $equipo->encargado?->id ?? 'sin_encargado';
        });

        // Ordenar cada grupo por ambiente
        $equiposAgrupados = $equiposAgrupados->map(function ($grupo) {
            return $grupo->sortBy(function ($equipo) {
                return $equipo->ambiente->nombre_ambiente ?? ''; // Asegúrate que esta propiedad exista
            });
        });

        $pdf = PDF::loadView('mi_pdf', compact('equiposAgrupados'))
                ->setPaper('letter', 'landscape');

        return $pdf->stream('tenencia_bienes.pdf');
    }
}
