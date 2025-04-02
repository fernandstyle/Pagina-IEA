@extends('layouts.app')

@section('content')
<section class="section">
    <div class="section-header">
        <h3 class="page__heading">HISTORIAL DE PRÉSTAMOS</h3>
    </div>
    <div class="section-body">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="table-responsive" style="padding: 20px;">
                        <!-- Formulario de búsqueda -->
                        <form action="{{ route('prestamos.historial') }}" method="GET" class="mb-3">
                            <div class="form-group">
                                <input type="text" name="search" class="form-control" placeholder="Buscar por usuario, equipo, estado, observaciones" value="{{ request()->input('search') }}">
                            </div>
                            <button type="submit" class="btn btn-primary">Buscar</button>
                        </form>

                        <!-- Tabla de resultados -->
                        <div class="table-responsive" style="padding: 20px;">
                            <table class="table table-striped mt-2">
                                <thead style="background-color:#6777ef">
                                    <tr>
                                        <th class="border px-14 py-1" style="color:#fff;">#</th> <!-- Columna para el número de préstamo -->
                                        <th class="border px-14 py-1" style="color:#fff;">Usuario</th>
                                        <th class="border px-14 py-1" style="color:#fff;">Email</th>
                                        <th class="border px-14 py-1" style="color:#fff;">Equipo</th>
                                        <th class="border px-14 py-1" style="color:#fff;">Placa</th>
                                        <th class="border px-14 py-1" style="color:#fff;">Fecha de Inicio</th>
                                        <th class="border px-14 py-1" style="color:#fff;">Fecha de Fin</th>
                                        <th class="border px-14 py-1" style="color:#fff;">Observaciones iniciales</th>
                                        <th class="border px-14 py-1" style="color:#fff;">Observaciones finales</th>
                                        <th class="border px-14 py-1" style="color:#fff;">Estado</th>
                                    </tr>
                                </thead>
                                <tbody>
                                @php
                                    $counter = 1; // Variable para el contador
                                @endphp
                                @foreach($prestamos as $prestamo)
                                    @if($prestamo->estado == 'aprobado' || $prestamo->estado == 'rechazado' || $prestamo->estado == 'devuelto')
                                        <tr>
                                            <td class="border px-14 py-1">{{ $counter++ }}</td> <!-- Incrementar el contador en cada iteración -->
                                            <td class="border px-14 py-1">{{ $prestamo->user->name }}</td>
                                            <td class="border px-14 py-1">{{ $prestamo->user->email }}</td>
                                            <td class="border px-14 py-1">{{ $prestamo->equipo->nombre }}</td>
                                            <td class="border px-14 py-1">{{ $prestamo->equipo->placa }}</td>
                                            <td class="border px-14 py-1">{{ $prestamo->fecha_inicio }}</td>
                                            <td class="border px-14 py-1">{{ $prestamo->fecha_fin }}</td>
                                            <td class="border px-14 py-1">{{ $prestamo->observaciones }}</td>
                                            <td class="border px-14 py-1">{{ $prestamo->observaciones_finales }}</td>
                                            <td class="border px-14 py-1">
                                                @if($prestamo->estado == 'aprobado')
                                                    <span class="badge badge-success">Aprobado</span>
                                                @elseif($prestamo->estado == 'rechazado')
                                                    <span class="badge badge-danger">Rechazado</span>
                                                @elseif($prestamo->estado == 'devuelto')
                                                    <span class="badge badge-info">Devuelto</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endif
                                @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Paginación -->
                        <div class="pagination justify-content-end">
                            {{ $prestamos->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
