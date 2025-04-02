@extends('layouts.app')

@section('content')
<section class="section">
    <div class="section-header">
        <h3 class="page__heading">Pantalla de Préstamos</h3>
    </div>
    <div class="table-responsive">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="table-responsive" style="padding: 20px;">
                        <h3 class="text-center">PANTALLA DE PRÉSTAMOS</h3>

                        <div class="table-responsive" style="padding: 20px;">
                            
                        <!-- Formulario para solicitar un nuevo préstamo -->
                            @if (session('error'))
                                <div class="alert alert-danger">
                                    {{ session('error') }}
                                </div>
                            @endif
                            <h2>Solicitar Nuevo Préstamo</h2>
                            <form action="{{ route('prestamos.store') }}" method="POST">
                                @csrf
                                <div class="form-group">
                                    <label for="equipo_id">Selecciona un equipo:</label>
                                    <select name="equipo_id" id="equipo_id" class="form-control">
                                        @foreach($equipos as $equipo)
                                            <option value="{{ $equipo->id }}">{{ $equipo->nombre }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                
                                <button type="submit" class="btn btn-primary">Solicitar Préstamo</button>
                            </form>

                            <h1>Préstamo de Equipos</h1>
                            
                            <!-- Mostrar formulario de búsqueda -->
                            <form action="{{ route('prestamos.index') }}" method="GET" class="mb-3">
                                <div class="form-group">
                                    <input type="text" name="search" class="form-control" placeholder="BUSCAR EQUIPOS /// BUSCAR CÓDIGO PLACA">
                                </div>
                                <button type="submit" class="btn btn-primary">Buscar</button>
                            </form>

                            <!-- Mostrar lista de equipos filtrados o todos los equipos -->
                            <h2>Lista de Equipos</h2>
                            <table class="table table-striped mt-2">
                                <thead style="background-color:#6777ef">
                                    <th class="border px-14 py-1" style="color:#fff;">Equipo</th>
                                    <th class="border px-14 py-1" style="color:#fff;">Placa</th>
                                    <th class="border px-14 py-1" style="color:#fff;">Descripción</th>
                                </thead>
                                <tbody>
                                    @foreach($equipos as $equipo)
                                    <tr>
                                        
                                        <td class="border px-14 py-1">{{ $equipo->nombre }}</td>
                                        <td class="border px-14 py-1">{{ $equipo->placa }}</td>
                                        <td class="border px-14 py-1">{{ $equipo->descripcion }}</td>

                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <div class="pagination justify-content-end">
                                {!! $equipos->links() !!}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
