@extends('layouts.app')

@section('content')
<section class="section">
    <div class="section-header">
        <h3 class="page__heading">GESTIÓN DE EQUIPOS</h3>
    </div>
    <div class="section-body">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <form method="GET" action="{{ route('equipos.index') }}" class="mb-3">
                        <div class="input-group">
                            <input type="text" name="search" class="form-control" placeholder="CÓDIGO//NOMBRE" value="{{ request('search') }}">
                            <div class="input-group-append">
                                <button type="submit" class="btn btn-primary">Buscar</button>
                            </div>
                        </div>
                    </form>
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
                        @can('crear-equipo')
                            <a class="btn btn-warning" href="{{ route('equipos.create') }}">Nuevo</a>
                        @endcan
                        @can('ver-equipo')
                            <a class="btn btn-warning" href="{{ route('generar.pdf') }}">PDF</a>
                        @endcan


                        <table class="table table-striped mt-2">
                            <thead style="background-color:#6777ef">
                                <th style="display: none;">ID</th>
                                <th style="color:#fff;">Placa</th>
                                <th style="color:#fff;">Nombre</th>
                                <th style="color:#fff;">Encargado</th> 
                                <th style="color:#fff;">Situación</th> 
                                <th style="color:#fff;">Edificio</th>
                                <th style="color:#fff;">Ambiente</th>
                                <th style="color:#fff;">Descripción</th>
                                <th style="color:#fff;">Código Anterior</th>
                                <th style="color:#fff;">Placa Anterior</th>
                                <th style="color:#fff;">Imagen</th>
                                <th style="color:#fff;">Estado</th>
                                @php
                                    $canEditar = \Illuminate\Support\Facades\Gate::allows('editar-equipo');
                                    $canBorrar = \Illuminate\Support\Facades\Gate::allows('borrar-equipo');
                                @endphp
                                @if($canEditar || $canBorrar)
                                    <th style="color:#fff;">Acciones</th>
                                @endif
                            </thead>
                            <tbody>
                                @foreach ($equipos as $equipo)
                                    <tr>
                                        <td style="display: none;">{{ $equipo->id }}</td>
                                        <td class="border px-14 py-1">{{ $equipo->placa }}</td>
                                        <td class="border px-14 py-1">{{ $equipo->nombre }}</td>
                                        <td class="border px-14 py-1">
                                            @if ($equipo->encargado)
                                                {{ $equipo->encargado->name }} 
                                            @else
                                                No asignado
                                            @endif
                                        </td>
                                        <td class="border px-14 py-1">
                                            @if ($equipo->situacion)
                                                @if ($equipo->situacion->nombre == 'Funcional')
                                                    <span class="badge badge-success">Funcional</span> 
                                                @elseif ($equipo->situacion->nombre == 'No funcional')
                                                    <span class="badge badge-danger">No funcional</span> 
                                                @else
                                                    <span class="badge badge-secondary">{{ $equipo->situacion->nombre }}</span> 
                                                @endif
                                            @else
                                                No definida
                                            @endif
                                        </td>

                                        <td class="border px-14 py-1">{{ $equipo->ambiente->piso->edificio->nombre_edificio }}</td>
                                        <td class="border px-14 py-1">{{ $equipo->ambiente->nombre_ambiente }}</td>
                                        <td class="border px-14 py-1">{{ $equipo->descripcion }}</td>
                                        <td class="border px-14 py-1">{{ $equipo->codigo_anterior }}</td>
                                        <td class="border px-14 py-1">{{ $equipo->placa_anterior }}</td>
                                        <td class="border px-14 py-1">
                                            @if ($equipo->imagenes->isNotEmpty())
                                                @foreach ($equipo->imagenes as $imagen)
                                                    <div class="image-zoom-container">
                                                        <img src="{{ asset('imagen/' . $imagen->ruta) }}" class="image-zoom">
                                                    </div>
                                                @endforeach
                                            @else
                                                No hay imagen
                                            @endif
                                        </td>
                                        <td class="border px-14 py-1">
                                            @if ($equipo->estado->nombre == 'En uso')
                                                <span class="badge badge-success">Activo</span>
                                            @elseif ($equipo->estado->nombre == 'En deposito')
                                                <span class="badge badge-primary    ">En depósito</span>
                                            @elseif ($equipo->estado->nombre == 'En prestamo')
                                                <span class="badge badge-warning">En prestamo</span>
                                            @else
                                                <span class="badge badge-secondary">{{ $equipo->estado->nombre }}</span>
                                            @endif
                                        </td>
                                        <td class="border px-14 py-1">
                                            <form id="delete-form-{{ $equipo->id }}" action="{{ route('equipos.destroy', $equipo->id) }}" method="POST">
                                                @can('editar-equipo')
                                                    <a class="btn btn-info" href="{{ route('equipos.edit', $equipo->id) }}">Editar</a>
                                                @endcan

                                                @csrf
                                                @method('DELETE')
                                                @can('borrar-equipo')
                                                    <button type="button" class="btn btn-danger" onclick="confirmDelete('{{ $equipo->id }}')">Borrar</button>
                                                @endcan
                                            </form>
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

<!-- Contenedor para la imagen ampliada -->
<div id="image-zoom-overlay" style="display: none;">
    <img id="image-zoom-overlay-img" src="" alt="Imagen ampliada">
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const images = document.querySelectorAll('.image-zoom');
        const overlay = document.getElementById('image-zoom-overlay');
        const overlayImg = document.getElementById('image-zoom-overlay-img');

        images.forEach(image => {
            image.addEventListener('click', function () {
                overlayImg.src = this.src;
                overlay.style.display = 'flex';
            });
        });

        overlay.addEventListener('click', function () {
            overlay.style.display = 'none';
        });
    });

    function confirmDelete(id) {
        Swal.fire({
            title: '¿Estás seguro?',
            text: 'Una vez eliminado, no podrás recuperar este equipo.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar',
            dangerMode: true,
        }).then((result) => {
            if (result.isConfirmed) {
                // Segundo mensaje de confirmación
                Swal.fire({
                    title: 'Advertencia',
                    text: 'Este equipo tiene vinculaciones o claves foráneas. ¿Realmente desea eliminarlo?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Sí, eliminar',
                    cancelButtonText: 'Cancelar',
                    dangerMode: true,
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById('delete-form-' + id).submit();
                    } else {
                        Swal.fire('Tu equipo está a salvo.');
                    }
                });
            } else {
                Swal.fire('Tu equipo está a salvo.');
            }
        });
    }
</script>
@endsection
