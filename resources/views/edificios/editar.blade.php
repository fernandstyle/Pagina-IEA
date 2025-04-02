@extends('layouts.app')

@section('content')
    <section class="section">
        <div class="section-header">
            <h3 class="page__heading">EDITAR EDIFICIO</h3>
        </div>
        <div class="section-body">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <form action="{{ route('edificios.update', $edificio->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="form-group">
                                    <label for="nombre_edificio">Nombre del Edificio</label>
                                    <input type="text" name="nombre_edificio" class="form-control" value="{{ $edificio->nombre_edificio }}">
                                </div>
                                <div class="form-group">
                                    <label for="predio_id">Predio</label>
                                    <select name="predio_id" class="form-control">
                                        @foreach($predios as $predio)
                                            <option value="{{ $predio->id }}" @if($predio->id == $edificio->predio_id) selected @endif>{{ $predio->nombre_predio }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                            </form>
                            
                            @can('borrar-ubicacion')
                                <form id="delete-form" action="{{ route('edificios.destroy', $edificio->id) }}" method="POST" style="margin-top: 20px;">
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
                text: 'Una vez eliminado, no podrás recuperar este edificio.',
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
