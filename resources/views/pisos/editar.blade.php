@extends('layouts.app')

@section('content')
<section class="section">
    <div class="section-header">
        <h3 class="page__heading">EDITAR PISO</h3>
    </div>
    <div class="section-body">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('pisos.update', $piso->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="form-group">
                                <label for="nombre_piso">Nombre del Piso</label>
                                <input type="text" name="nombre_piso" class="form-control" value="{{ $piso->nombre_piso }}" required>
                            </div>
                            <div class="form-group">
                                <label for="edificio_id">Edificio</label>
                                <select name="edificio_id" class="form-control" required>
                                    @foreach($edificios as $edificio)
                                    <option value="{{ $edificio->id }}" {{ $edificio->id == $piso->edificio_id ? 'selected' : '' }}>
                                        {{ $edificio->nombre_edificio }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                        </form>
                        @can('borrar-ubicacion')
                        <form id="delete-form" action="{{ route('pisos.destroy', $piso->id) }}" method="POST" style="margin-top: 20px;">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="btn btn-danger" onclick="confirmDelete()">Borrar</button>
                        </form>
                        @endcan
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function confirmDelete() {
        Swal.fire({
            title: '¿Estás seguro?',
            text: 'Una vez eliminado, no podrás recuperar este piso.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar',
            dangerMode: true,
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form').submit();
            }
        });
    }
</script>
@endsection
