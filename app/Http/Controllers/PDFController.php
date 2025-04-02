<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Equipo;
use App\Models\Predio;
use Barryvdh\DomPDF\Facade\Pdf;

class PDFController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:ver-equipo');
    }

    public function generarPDF()
    {
        // Asumiendo que Equipo tiene relaciones definidas con Predio, Edificio, Piso, y Ambiente
        $predios = Predio::with('edificios.pisos.ambientes.equipos')->get();
        $pdf = PDF::loadView('mi_pdf', compact('predios'))->setPaper('letter', 'landscape');
        return $pdf->stream();
    }
}
