@extends('layouts.app')

@section('content')
<section class="section">
    <div class="section-header">
        <h3 class="page__heading">DEVOLUCIONES</h3>
    </div>
    <div class="section-body">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="table-responsive" style="padding: 20px;">
                        <h3 class="text-center">PENDIENTES DEVOLUCIÓN</h3>
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Usuario</th>
                                    <th>Email</th>
                                    <th>Equipo</th>
                                    <th>Placa</th>
                                    <th>Fecha de Inicio</th>
                                    <th>Fecha de Fin</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($prestamos as $prestamo)
                                <tr>
                                    <td>{{ $prestamo->user->name }}</td>
                                    <td>{{ $prestamo->user->email }}</td>
                                    <td>{{ $prestamo->equipo->nombre }}</td>
                                    <td>{{ $prestamo->equipo->placa }}</td>
                                    <td>{{ $prestamo->fecha_inicio }}</td>
                                    <td>{{ $prestamo->fecha_fin }}</td>
                                    <td>
                                        <form action="{{ route('prestamos.devolver', $prestamo) }}" method="POST" id="devolver-form-{{ $prestamo->id }}">
                                            @csrf
                                            @method('PUT')
                                            <input type="text" name="observaciones_finales" class="form-control" placeholder="Añadir observaciones finales">
                                            <button type="button" class="btn btn-success mt-2" onclick="confirmDevolver('{{ $prestamo->id }}')">Devolver</button>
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

<!-- Incluye SweetAlert -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function confirmDevolver(id) {
        Swal.fire({
            title: '¿Estás seguro?',
            text: 'Una vez devuelto, no podrás deshacer o cambiar esta acción.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Sí, devolver',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('devolver-form-' + id).submit();
            }
        });
    }
</script>
@endsection
