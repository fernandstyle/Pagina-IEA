@extends('layouts.app')

@section('content')
<section class="section">
    <div class="section-header">
        <h3 class="page__heading">GESTION DE UBICACIONES</h3>
    </div>
    <div class="section-body">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="table-responsive" style="padding: 20px;">
                        @if(session('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                {{ session('error') }}
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        @endif

                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('success') }}
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        @endif
                        @can('crear-ubicacion')
                            <a class="btn btn-warning" href="{{ route('predios.create') }}">Nuevo Predio</a>
                            <a class="btn btn-warning" href="{{ route('edificios.create') }}">Nuevo Edificio</a>
                            <a class="btn btn-warning" href="{{ route('pisos.create') }}">Nuevo Piso</a>
                            <a class="btn btn-warning" href="{{ route('ambientes.create') }}">Nuevo Ambiente</a>
                        @endcan

                        <table class="table table-striped mt-2">
                            <thead style="background-color:#6777ef">
                                <tr>
                                    <th style="color:#fff;">#</th>
                                    <th style="color:#fff;">Predios</th>
                                    <th style="color:#fff;">Edificios</th>
                                    <th style="color:#fff;">Pisos</th>
                                    <th style="color:#fff;">Ambientes</th>
                                    @can('editar-ubicacion')
                                    <th style="color:#fff;">Acciones</th>
                                    @endcan
                                </tr>
                            </thead>
                            <tbody>
                                @php $contador = 1; @endphp
                                @foreach($predios as $predio)
                                @if($predio->edificios->isEmpty())
                                <tr>
                                    <td>{{ $contador++ }}</td>
                                    <td>{{ $predio->nombre_predio }}</td>
                                    <td style="color: red;">No hay edificios</td>
                                    <td style="color: red;">No hay pisos</td>
                                    <td style="color: red;">No hay ambientes</td>
                                    @can('editar-ubicacion')
                                    <td>
                                        <a class="btn btn-danger" href="{{ route('predios.edit', $predio->id) }}">Editar Predio</a>
                                    </td>
                                    @endcan
                                </tr>
                                @else
                                @foreach($predio->edificios as $edificio)
                                @if($edificio->pisos->isEmpty())
                                <tr>
                                    <td>{{ $contador++ }}</td>
                                    <td>{{ $predio->nombre_predio }}</td>
                                    <td>{{ $edificio->nombre_edificio }}</td>
                                    <td style="color: red;">No hay pisos</td>
                                    <td style="color: red;">No hay ambientes</td>
                                    @can('editar-ubicacion')
                                    <td>
                                        <a class="btn btn-warning" href="{{ route('edificios.edit', $edificio->id) }}">Editar Edificio</a>
                                    </td>
                                    @endcan
                                </tr>
                                @else
                                @foreach($edificio->pisos as $piso)
                                @if($piso->ambientes->isEmpty())
                                <tr>
                                    <td>{{ $contador++ }}</td>
                                    <td>{{ $predio->nombre_predio }}</td>
                                    <td>{{ $edificio->nombre_edificio }}</td>
                                    <td>{{ $piso->nombre_piso }}</td>
                                    <td style="color: red;">No hay ambientes</td>
                                    @can('editar-ubicacion')
                                    <td>
                                        <a class="btn btn-success" href="{{ route('pisos.edit', $piso->id) }}">Editar Piso</a>
                                    </td>
                                    @endcan
                                </tr>
                                @else
                                @foreach($piso->ambientes as $ambiente)
                                <tr>
                                    <td>{{ $contador++ }}</td>
                                    <td>{{ $predio->nombre_predio }}</td>
                                    <td>{{ $edificio->nombre_edificio }}</td>
                                    <td>{{ $piso->nombre_piso }}</td>
                                    <td>{{ $ambiente->nombre_ambiente }}</td>
                                    @can('editar-ubicacion')
                                    <td>
                                        <a class="btn btn-info" href="{{ route('ambientes.edit', $ambiente->id) }}">Editar Ambiente</a>
                                    </td>
                                    @endcan
                                </tr>
                                @endforeach
                                @endif
                                @endforeach
                                @endif
                                @endforeach
                                @endif
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
