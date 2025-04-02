// predio Controller
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Predio;
use App\Models\Edificio;
use Illuminate\Support\Facades\Validator;

class PredioController extends Controller
{
    function __construct()
    {
         $this->middleware('permission:ver-predio|crear-predio|editar-predio|borrar-predio')->only('index');
         $this->middleware('permission:crear-predio', ['only' => ['create','store']]);
         $this->middleware('permission:editar-predio', ['only' => ['edit','update']]);
         $this->middleware('permission:borrar-predio', ['only' => ['destroy']]);
//Acceso solo a rol:administrador
        // $this->middleware('can:administrador')->only('index');

    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {       
        // funcionando
         //$predios = Predio::all();
         //return view('ubicacion.index',compact('predios'));   

        $predios = Predio::with('edificios')->get();
        return view('ubicacion.index', compact('predios'));

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */  
    public function create()
    {
        return view('predios.crear');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // Funcionanddo
        /* request()->validate([
            'nombre_predio' => 'required',
        ]);
    
        Predio::create($request->all());
    
        return redirect()->route('ubicacion.index'); */
        $validator = Validator::make($request->all(),[
            'nombre_predio' => 'required|unique:predios|max:255',
        ], [
            'nombre_predio.unique' => 'El nombre del predio ya existe. '
        ]
    );

        if ($validator->fails()){
            return redirect()->back()
            ->withErrors($validator)
            ->withInput();

            
        }
        $predio = new predio();
            $predio->nombre_predio = $request->nombre_predio;
            $predio->save();

            return redirect()->route('ubicacion.index');

    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $predio = Predio::findOrFail($id);
        return view('predios.edit', compact('predio'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Predio $predio)
    {
         request()->validate([
            'nombre_predio' => 'required',
        ]);
    
        $predio->update($request->all());
    
        return redirect()->route('ubicacion.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Predio $predio)
    {
        $predio->delete();
    
        return redirect()->route('ubicacion.index');
    }
}




// edificio controller

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

//use Illuminate\Support\Facades\Log;

use App\Models\Edificio;
use App\Models\Predio;

class EdificioController extends Controller
{
    function __construct()
    {
         $this->middleware('permission:ver-edificio|crear-edificio|editar-edificio|borrar-edificio')->only('index');
         $this->middleware('permission:crear-edificio', ['only' => ['create','store']]);
         $this->middleware('permission:editar-edificio', ['only' => ['edit','update']]);
         $this->middleware('permission:borrar-edificio', ['only' => ['destroy']]);
//Acceso solo a rol:administrador
        // $this->middleware('can:administrador')->only('index');

    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {       
         //$edificios = Edificio::with('edificio')->get();
         //return view('edificios.index', compact('edificios'));

        $edificios = Edificio::all();
        $predios = Predio::whereIn('id', $edificios->pluck('predio_id'))->get();

   //     Log::info('Edificios:', $edificios->toArray());
   //     Log::info('Predios:', $predios->toArray());

        return view('ubicacion.index', ['edificios' => $edificios, 'predios' => $predios]);

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */  
    public function create()
    {
        $predios = Predio::all();
        return view('edificios.crear', compact('predios'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {


        /*request()->validate([
            'nombre_edificio' => 'required',
            'predio_id' => 'required'
        ]);
        $edificio = new Edificio();
        $edificio->nombre_edificio = $request->nombre_edificio;

        $edificio = Predio::findorFail($request->predio_id);

        $edificio->edificio()->associate($edificio);
        $edificio->save(); 
    
        return redirect()->route('edificios.index'); */

        //Edificio::create($request->all());
        
        /* Edificio::create([
            'nombre_edificio' => $request->nombre_edificio,
            'predio_id' => $request->predio_id,
        ]);*/

        $validator = Validator::make($request->all(),[
            'nombre_edificio' => 'required|unique:edificios|max:255',
        ], [
            'nombre_edificio.unique' => 'El nombre del edificio ya existe. '
        ]
    );

        if ($validator->fails()){
            return redirect()->back()
            ->withErrors($validator)
            ->withInput();

            
        }
        $edificio = new Edificio();
            $edificio->nombre_edificio = $request->nombre_edificio;
            $edificio->save();

            return redirect()->route('ubicacion.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Edificio $edificio)
    {
        return view('edificios.editar',compact('edificio'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Edificio $edificio)
    {
         request()->validate([
            'nombre_edificio' => 'required',
        ]);
    
        $edificio->update($request->all());
    
        return redirect()->route('ubicacion.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Edificio $edificio)
    {
        $edificio->delete();
    
        return redirect()->route('ubicacion.index');
    }
}







@if ($errors->any())
                        <div class="alert alert-dark alert-dismissible fade show" role="alert">
                        <strong>!Revise los campos!</strong>
                            @foreach ($errors->all() as $error)
                            <span class="badge badge-danger">{{$error}}</span>
                            @endforeach
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        @endif
                        <form action="{{ route('ambientes.store') }}" method="POST">
                            @csrf
                                <input type="text" name="nombre_ambiente" placeholder="Nombre del ambiente">
                                <select name="piso_id">
                                    @foreach ($pisos as $piso)
                                        <option value="{{ $piso->id }}">{{ $piso->nombre_piso }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="btn btn-primary">Guardar</button>       
                        </form>







                        @foreach ($predios as $predio)
                        <h2>{{ $predio->nombre_predio }}</h2>
                        @foreach ($predio->edificios as $edificio)
                        <h3>{{ $edificio->nombre_edificio }}</h3>
                            @foreach($edificio->pisos as $piso)
                                <h4>{{ $piso->nombre_piso }}</h4>
                                @foreach($piso->ambientes as $ambiente)
                                    <h5>{{ $ambiente->nombre_ambiente }}</h5>
                                @endforeach
                            @endforeach
                        @endforeach
                    @endforeach





                    @foreach($predios as $predio)
                                        <tr>
                                            <td>{{$predio->nombre_predio}}</td>
                                            <td>
                                                @if($predio->edificios->isEmpty())
                                                    No hay edificios
                                                @else
                                                    @foreach($predio->edificios as $edificio)
                                                        {{$edificio->nombre_edificio}}<br>
                                                    @endforeach
                                                @endif
                                            </td>
                                            <td>
                                                @if($predio->edificios->isEmpty())
                                                    No hay edificios
                                                @else
                                                    @foreach($predio->edificios as $edificio)
                                                        @if($edificio->pisos->isEmpty())
                                                            No hay pisos
                                                        @else
                                                            @foreach($edificio->pisos as $piso)
                                                                {{$piso->nombre_piso}}<br>
                                                            @endforeach
                                                        @endif
                                                    @endforeach
                                                @endif
                                            </td>
                                            <td>
                                                @if($predio->edificios->isEmpty())
                                                    No hay edificios
                                                @else
                                                    @foreach($predio->edificios as $edificio)
                                                        @if($edificio->pisos->isEmpty())
                                                            No hay pisos
                                                        @else
                                                            @foreach($edificio->pisos as $piso)
                                                                @if($piso->ambientes->isEmpty())
                                                                    No hay ambientes
                                                                @else
                                                                    @foreach($piso->ambientes as $ambiente)
                                                                        {{$ambiente->nombre_ambiente}}<br>
                                                                    @endforeach
                                                                @endif
                                                            @endforeach
                                                        @endif
                                                    @endforeach
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach










// app.blade.php sin modificaciones de vista dispositivos moviles
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}"/>
    <title>@yield('title') | {{ config('app.name') }}</title>
    <meta content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no' name='viewport'>
    <!-- Bootstrap 4.1.1 -->
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css"/>
    <!-- Ionicons -->
    <link href="//fonts.googleapis.com/css?family=Lato&display=swap" rel="stylesheet">
    <link href="{{ asset('assets/css/@fortawesome/fontawesome-free/css/all.css') }}" rel="stylesheet" type="text/css">
    <link rel="stylesheet" href="{{ asset('assets/css/iziToast.min.css') }}">
    <link href="{{ asset('assets/css/sweetalert.css') }}" rel="stylesheet" type="text/css"/>
    <link href="{{ asset('assets/css/select2.min.css') }}" rel="stylesheet" type="text/css"/>

@yield('page_css')
<!-- Template CSS -->
    <link rel="stylesheet" href="{{ asset('web/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('web/css/components.css')}}">
    @yield('page_css')

    @yield('css')
</head>
<body>

<div id="app">
    <div class="main-wrapper main-wrapper-1">
        <div class="navbar-bg"></div>
        <nav class="navbar navbar-expand-lg main-navbar">
            @include('layouts.header')

        </nav>
        <div class="main-sidebar main-sidebar-postion">
            @include('layouts.sidebar')
        </div>
        <!-- Main Content -->
        <div class="main-content">
            @yield('content')
        </div>
        <footer class="main-footer">
            @include('layouts.footer')
        </footer>
    </div>
</div>

@include('profile.change_password')
@include('profile.edit_profile')

</body>
<script src="{{ asset('assets/js/jquery.min.js') }}"></script>
<script src="{{ asset('assets/js/popper.min.js') }}"></script>
<script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('assets/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('assets/js/iziToast.min.js') }}"></script>
<script src="{{ asset('assets/js/select2.min.js') }}"></script>
<script src="{{ asset('assets/js/jquery.nicescroll.js') }}"></script>

<!-- Template JS File -->
<script src="{{ asset('web/js/stisla.js') }}"></script>
<script src="{{ asset('web/js/scripts.js') }}"></script>
<script src="{{ mix('assets/js/profile.js') }}"></script>
<script src="{{ mix('assets/js/custom/custom.js') }}"></script>
@yield('page_js')
@yield('scripts')
<script>
    let loggedInUser =@json(\Illuminate\Support\Facades\Auth::user());
    let loginUrl = '{{ route('login') }}';
    const userUrl = '{{url('users')}}';
    // Loading button plugin (removed from BS4)
    (function ($) {
        $.fn.button = function (action) {
            if (action === 'loading' && this.data('loading-text')) {
                this.data('original-text', this.html()).html(this.data('loading-text')).prop('disabled', true);
            }
            if (action === 'reset' && this.data('original-text')) {
                this.html(this.data('original-text')).prop('disabled', false);
            }
        };
    }(jQuery));
</script>
</html>







<li class="side-menus {{ Request::is('*') ? 'active' : '' }}">
    <a class="nav-link" href="home" style="background-color: silver;"> 
        <i class="fas fa-home"></i><span>Inicio</span>
    </a>

    @can('ver-prestamo')
    <a class="nav-link" href="/prestamos" style="background-color: silver;">
        <i class="fas fa-file-export"></i><span class="menu-text">Prestamos</span>
    </a>
    @endcan

    @can('ver-user')
    <a class="nav-link" href="/usuarios" style="background-color: silver;">
        <i class="fas fa-user-tie"></i><span class="menu-text">Gestion de usuarios</span>
    </a>
    @endcan

    @can('ver-rol')
    <a class="nav-link" href="/roles" style="background-color: silver;">
        <i class="fas fa-user-tag"></i><span class="menu-text">Roles</span>
    </a>
    @endcan
    
    @can('ver-equipo')
    <a class="nav-link" href="/equipos" style="background-color: silver;">
        <i class="fas fa-network-wired"></i><span class="menu-text">Gestion de equipos</span>
    </a>
    @endcan

    @can('ver-ubicacion')
    <a class="nav-link" href="/ubicacion" style="background-color: silver;">
        <i class=" fas fa-building"></i><span class="menu-text">Gestion de ubicacion</span>
    </a>
    @endcan

    @can('editar-prestamo')
    <a class="nav-link" href="/verificar_prestamos" style="background-color: silver;">
        <i class="fas fa-search-plus"></i><span class="menu-text">Gestion de Prestamos</span>
    </a>
    @endcan
</li>





<li class="side-menus {{ Request::is('*') ? 'active' : '' }}">
    <a class="nav-link" href="home"> 
        <i class="fas fa-home"></i><span>Inicio</span>
    </a>
    <a class="nav-link" href="busquedas"> 
        <i class="fas fa-search"></i><span>Busqueda</span>
    </a>

    @can('ver-prestamo')
    <a class="nav-link" href="/prestamos">
        <i class="fas fa-file-export"></i><span>Prestamos</span>
    </a>
    @endcan

    @can('ver-user')
    <a class="nav-link" href="/usuarios">
        <i class="fas fa-user-tie"></i><span>Gestion de usuarios</span>
    </a>
    @endcan

    @can('ver-rol')
    <a class="nav-link" href="/roles">
        <i class="fas fa-user-tag"></i><span>Roles</span>
    </a>
    @endcan
    
    @can('ver-equipo')
    <a class="nav-link" href="/equipos">
        <i class="fas fa-network-wired"></i><span>Gestion de equipos</span>
    </a>
    @endcan

    @can('ver-ubicacion')
    <a class="nav-link" href="/ubicacion">
        <i class=" fas fa-building"></i><span>Gestion de ubicacion</span>
    </a>
    @endcan

    @can('editar-prestamo')
    <a class="nav-link" href="/verificar_prestamos">
        <i class="fas fa-search-plus"></i><span>Gestion de Prestamos</span>
    </a>
    @endcan

    <!-- Enlace para cerrar sesión con estilos en línea -->
    <a href="{{ url('logout') }}" class="nav-link" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" style="color: red;">
        <i class="fas fa-sign-out-alt" style="color: red;"></i><span>Logout</span> 
    </a>

    <!-- Formulario de logout oculto -->
    <form id="logout-form" action="{{ url('/logout') }}" method="POST" class="d-none">
        {{ csrf_field() }}
    </form>
</li>