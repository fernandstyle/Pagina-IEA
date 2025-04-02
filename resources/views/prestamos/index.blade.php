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

                        @if (session('error'))
                            <div class="alert alert-danger">
                                {{ session('error') }}
                            </div>
                        @endif

                        <h1>Préstamo de Equipos</h1>

                        <!-- Formulario de búsqueda -->
                        <form action="{{ route('prestamos.index') }}" method="GET" class="mb-3">
                            <div class="form-group">
                                <input type="text" name="search" class="form-control" placeholder="BUSCAR EQUIPOS /// BUSCAR CÓDIGO PLACA">
                            </div>
                            <button type="submit" class="btn btn-primary">Buscar</button>
                        </form>

                        <!-- Tabla de Equipos -->
                        <h2>Lista de Equipos</h2>
                        <table class="table table-striped mt-2">
                            <thead style="background-color:#6777ef">
                                <th class="border px-14 py-1" style="color:#fff;">Equipo</th>
                                <th class="border px-14 py-1" style="color:#fff;">Placa</th>
                                <th class="border px-14 py-1" style="color:#fff;">Descripción</th>
                                <th class="border px-14 py-1" style="color:#fff;">Estado de Préstamo</th>
                                <th class="border px-14 py-1" style="color:#fff;">Acción</th>
                            </thead>
                            <tbody>
                                @foreach($equipos as $equipo)
                                <tr>
                                    <td class="border px-14 py-1">{{ $equipo->nombre }}</td>
                                    <td class="border px-14 py-1">{{ $equipo->placa }}</td>
                                    <td class="border px-14 py-1">{{ $equipo->descripcion }}</td>
                                    <td class="border px-14 py-1">
            @php
                $prestamoActivo = $equipo->prestamos()->whereIn('estado', ['pendiente', 'aprobado'])->exists();
            @endphp
            @if ($prestamoActivo)
                <span class="badge badge-danger">En prestamo</span>
            @else
                <span class="badge badge-success">Disponible</span>
            @endif
        </td>
        <td class="border px-14 py-1">
            <!-- Botón para solicitar préstamo solo si está disponible -->
            @if (!$prestamoActivo)
                <form action="{{ route('prestamos.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="equipo_id" value="{{ $equipo->id }}">
                    <button type="submit" class="btn btn-success">Solicitar Préstamo</button>
                </form>
            @else
                <button class="btn btn-danger" disabled>No Disponible</button>
            @endif
            
        </td>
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
    
</section>
@endsection
