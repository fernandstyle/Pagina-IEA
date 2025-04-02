@extends('layouts.app')

@section('content')
    <section class="section">
        <div class="section-header">
            <h3 class="page__heading">EDITAR AMBIENTE</h3>
        </div>
        <div class="section-body">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <form action="{{ route('ambientes.update', $ambiente->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="form-group">
                                    <label for="nombre_ambiente">Nombre del Ambiente</label>
                                    <input type="text" name="nombre_ambiente" class="form-control" value="{{ $ambiente->nombre_ambiente }}">
                                </div>
                                <div class="form-group">
                                    <label for="piso_id">Piso</label>
                                    <select name="piso_id" class="form-control">
                                        @foreach($pisos as $piso)
                                            <option value="{{ $piso->id }}" @if($piso->id == $ambiente->piso_id) selected @endif>
                                                {{ $piso->nombre_piso }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                            </form>
                            @can('borrar-ubicacion')
                                <form id="delete-form" action="{{ route('ambientes.destroy', $ambiente->id) }}" method="POST" style="margin-top: 20px;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-danger" onclick="confirmDelete()">Borrar</button>
                                </form>
                            @endcan
                            @can('editar-ubicacion')
                                <form action="{{ route('ambientes.migrar', $ambiente->id) }}" method="GET" style="margin-top: 20px;">
                                    <button type="submit" class="btn btn-info">Migrar Equipos</button>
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
                text: 'Una vez eliminado, no podrás recuperar este ambiente.',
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
