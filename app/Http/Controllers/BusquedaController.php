<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Equipo;
use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\LengthAwarePaginator;

class BusquedaController extends Controller
{
    public function index(Request $request)
    {
        $query = Equipo::query();

        // Verificar si se proporciona un término de búsqueda
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            // Buscar por nombre o por placa
            $query->where('nombre', 'like', '%' . $searchTerm . '%')
                  ->orWhere('placa', 'like', '%' . $searchTerm . '%');
        }

        // Verificar si se han encontrado equipos a través de la búsqueda por imagen
        if ($request->filled('equipos')) {
            $equiposIds = explode(',', $request->equipos);
            $query->whereIn('id', $equiposIds);
        }

        $equipos = $query->paginate(10);

        $searchPerformed = $request->filled('search') || $request->filled('equipos');

        return view('busquedas.index', compact('equipos', 'searchPerformed'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'imagen' => 'required|image|mimes:jpeg,jpg', // Validación de imagen requerida
        ]);

        // Procesar la imagen
        if ($request->hasFile('imagen')) {
            $imagen = $request->file('imagen');
            $extension = $imagen->getClientOriginalExtension();
            if (!in_array($extension, ['jpg', 'jpeg'])) {
                // Manejo de error si la extensión no es .jpg o .jpeg
                return redirect()->back()->with('error', 'La imagen debe tener extensión .jpg o .jpeg.');
            }

            $rutaGuardarImg = storage_path('python_scripts/') . 'imagenguardada.jpeg';
            $imagen->move(public_path('temp/'), $imagen->getClientOriginalName());
            $rutaImagen = public_path('temp/') . $imagen->getClientOriginalName();

            // Redimensionar la imagen
            list($ancho, $alto) = getimagesize($rutaImagen);
            $nuevoAncho = 224;
            $nuevoAlto = 224;
            $imagenRedimensionada = imagecreatetruecolor($nuevoAncho, $nuevoAlto);
            $imagenOriginal = imagecreatefromjpeg($rutaImagen);
            imagecopyresampled($imagenRedimensionada, $imagenOriginal, 0, 0, 0, 0, $nuevoAncho, $nuevoAlto, $ancho, $alto);

            imagejpeg($imagenRedimensionada, $rutaGuardarImg);
            
            imagedestroy($imagenRedimensionada);
            imagedestroy($imagenOriginal);

            // Ejecutar el script Python con la imagen redimensionada como argumento
            $equiposEncontrados = shell_exec("python " . storage_path("python_scripts/comparador.py") . " " . $rutaImagen);

            // Verificar si $equiposEncontrados es una cadena JSON válida y convertirla a un array u objeto
            if (!empty($equiposEncontrados)) {
                $equipos = json_decode($equiposEncontrados);
                if (!is_array($equipos) && !is_object($equipos)) {
                    $equipos = null;
                } else {
                    // Obtener los modelos completos de los equipos correspondientes a los IDs encontrados
                    $equiposIds = collect($equipos);
                    $equiposCompletos = Equipo::whereIn('id', $equiposIds)->orderByRaw(DB::raw("FIELD(id, " . $equiposIds->implode(',') . ")"))->get();

                    $page = LengthAwarePaginator::resolveCurrentPage();
                    $perPage = 20;
                    $offset = ($page * $perPage) - $perPage;
                    $equiposCompletos = new LengthAwarePaginator(
                        $equiposCompletos->slice($offset, $perPage),
                        $equiposCompletos->count(),
                        $perPage,
                        $page,
                        ['path' => LengthAwarePaginator::resolveCurrentPath(), 'query' => ['search' => $request->search]]
                    );
                }
            } else {
                $equiposCompletos = collect(); // Inicializar como una colección vacía
            }
        }

        // Si no se proporciona una imagen o no se encuentran equipos, redirigir de vuelta con un mensaje de error
        return view('busquedas.index', ['equipos' => $equiposCompletos ?? null, 'searchPerformed' => true])
            ->with('search', $request->search);
    }
}
