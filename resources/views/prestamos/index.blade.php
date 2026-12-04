@extends('layouts.app')

@section('content')
<section class="section">
    <div class="section-header">
        <h3 class="page__heading">Pantalla de Préstamos</h3>
    </div>

    <div class="section-body">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body prestamos-container">
                        <h3 class="text-center titulo-tabla">PANTALLA DE PRÉSTAMOS</h3>

                        @if (session('error'))
                            <div class="alert alert-danger">
                                {{ session('error') }}
                            </div>
                        @endif

                        <h1 class="subtitulo-pagina">Préstamo de Equipos</h1>

                        <form action="{{ route('prestamos.index') }}" method="GET" class="mb-4">
                            <div class="form-group">
                                <input type="text" name="search" class="form-control" placeholder="BUSCAR EQUIPOS /// BUSCAR CÓDIGO PLACA">
                            </div>
                            <button type="submit" class="btn btn-primary btn-buscar">Buscar</button>
                        </form>

                        <h2 class="subtitulo-lista">Lista de Equipos</h2>

                        <div class="table-responsive">
                            <table class="table mt-2 tabla-equipos">
                                <thead>
                                    <tr>
                                        <th>Equipo</th>
                                        <th>Placa</th>
                                        <th>Descripción</th>
                                        <th>Estado de Préstamo</th>
                                        <th>Acción</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($equipos as $equipo)
                                    <tr>
                                        <td>{{ $equipo->nombre }}</td>
                                        <td>{{ $equipo->placa }}</td>
                                        <td>{{ $equipo->descripcion }}</td>
                                        <td>
                                            @php
                                                $prestamoActivo = $equipo->prestamos()->whereIn('estado', ['pendiente', 'aprobado'])->exists();
                                            @endphp

                                            @if ($prestamoActivo)
                                                <span class="badge badge-danger estado-badge">En préstamo</span>
                                            @else
                                                <span class="badge badge-success estado-badge">Disponible</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if (!$prestamoActivo)
                                                <form action="{{ route('prestamos.store') }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="equipo_id" value="{{ $equipo->id }}">
                                                    <button type="submit" class="btn btn-success btn-tabla">Solicitar Préstamo</button>
                                                </form>
                                            @else
                                                <button class="btn btn-danger btn-tabla" disabled>No Disponible</button>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="pagination justify-content-end">
                            {!! $equipos->links() !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection