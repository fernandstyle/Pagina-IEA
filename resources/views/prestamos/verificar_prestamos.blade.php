@extends('layouts.app')

@section('content')
<section class="section">
    <div class="section-header">
        <h3 class="page__heading">GESTIÓN DE PRÉSTAMOS</h3>
    </div>
    <div class="section-body">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="table-responsive" style="padding: 20px;">
                        <h3 class="text-center">VERIFICAR PRÉSTAMOS</h3>
                        <a class="btn btn-warning" href="{{ route('prestamos.historial') }}">HISTORIAL</a>
                        <a class="btn btn-warning" href="{{ route('prestamos.pendientes_devolucion') }}">DEVOLUCIONES</a>
                        <table class="table table-striped mt-2">
                            <thead style="background-color:#6777ef">
                                <tr>
                                    <th class="border px-14 py-1" style="color:#fff;">Usuario</th>
                                    <th class="border px-14 py-1" style="color:#fff;">Equipo</th>
                                    <th class="border px-14 py-1" style="color:#fff;">Fecha de Inicio</th>
                                    <th class="border px-14 py-1" style="color:#fff;">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($prestamosPendientes as $prestamo)
                                <tr>
                                    <td class="border px-14 py-1">{{ $prestamo->user->name }}</td>
                                    <td class="border px-14 py-1">{{ $prestamo->equipo->nombre }}</td>
                                    <td class="border px-14 py-1">{{ $prestamo->fecha_inicio }}</td>
                                    <td class="border px-14 py-1">
                                        <form id="form-{{ $prestamo->id }}" action="{{ route('prestamos.update', $prestamo->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="action" value="">
                                            <input type="text" name="observaciones" placeholder="Observaciones" class="form-control mb-2">
                                            <button type="button" class="btn btn-success" onclick="confirmAprobar('{{ $prestamo->id }}')">Aprobar</button>
                                            <button type="button" class="btn btn-danger" onclick="confirmRechazar('{{ $prestamo->id }}')">Rechazar</button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    function confirmAprobar(prestamoId) {
        Swal.fire({
            title: '¿Estás seguro?',
            text: "Una vez aprobado, el préstamo será registrado.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Sí, aprobar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                const form = document.getElementById(`form-${prestamoId}`);
                form.action.value = 'aprobar';
                form.submit();
            }
        });
    }

    function confirmRechazar(prestamoId) {
        Swal.fire({
            title: '¿Estás seguro?',
            text: "Una vez rechazado, no podrás revertir esta acción.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Sí, rechazar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                const form = document.getElementById(`form-${prestamoId}`);
                form.action.value = 'rechazar';
                form.submit();
            }
        });
    }
</script>
@endsection
