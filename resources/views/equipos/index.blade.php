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
                                <th style="color:#fff;">Ambiente</th>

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
                                        <td class="border px-14 py-1">{{ $equipo->ambiente->nombre_ambiente }}</td>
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

                                                {{-- Botón para ver descripción --}}
                                                <button type="button" 
                                                class="btn btn-secondary ver-detalles"
                                                data-situacion="{{ $equipo->situacion->nombre ?? 'No definida' }}"
                                                data-descripcion="{{ $equipo->descripcion ?? 'Sin descripción' }}"
                                                data-codigo="{{ $equipo->codigo_anterior ?? 'No registrado' }}"
                                                data-placa="{{ $equipo->placa_anterior ?? 'No registrada' }}"
                                                data-imagenes='@json($equipo->imagenes->pluck("ruta")->map(fn($ruta) => asset("imagen/".$ruta)))'>
                                            Ver detalles
                                        </button>
                                            @csrf
                                            @method('DELETE')
                                            @can('borrar-equipo')
                                                <button type="button" class="btn btn-danger" onclick="confirmDelete('{{ $equipo->id }}')">Borrar</button>
                                            @endcan
                                        </form>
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
    document.querySelectorAll('.ver-detalles').forEach(btn => {
        btn.addEventListener('click', function () {
            let situacion = this.dataset.situacion;
            let descripcion = this.dataset.descripcion;
            let codigoAnterior = this.dataset.codigo;
            let placaAnterior = this.dataset.placa;
            let imagen = this.dataset.imagen;

            let html = `
                <p><strong>Situación:</strong> ${situacion}</p>
                <p><strong>Descripción:</strong> ${descripcion}</p>
                <p><strong>Código anterior:</strong> ${codigoAnterior}</p>
                <p><strong>Placa anterior:</strong> ${placaAnterior}</p>
            `;

            if (imagen) {
                html += `<div style="text-align:center; margin-top:10px;">
                            <img src="${imagen}" alt="Imagen del equipo" style="max-width:250px; border-radius:10px; box-shadow:0px 2px 6px rgba(0,0,0,0.3);">
                         </div>`;
            } else {
                html += `<p><strong>Imagen:</strong> No disponible</p>`;
            }

            Swal.fire({
                title: 'Detalles del equipo',
                html: html,
                icon: 'info',
                confirmButtonText: 'Cerrar',
                width: 600
            });
        });
    });
});

document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.ver-detalles').forEach(btn => {
        btn.addEventListener('click', function () {
            let situacion = this.dataset.situacion;
            let descripcion = this.dataset.descripcion;
            let codigoAnterior = this.dataset.codigo;
            let placaAnterior = this.dataset.placa;
            let imagenes = JSON.parse(this.dataset.imagenes); 
            let index = 0;

            // Badge de color según situación
            let situacionBadge = '';
            if (situacion === 'Funcional') {
                situacionBadge = `<span style="background:#28a745; color:white; padding:6px 14px; border-radius:20px; font-weight:bold;">${situacion}</span>`;
            } else if (situacion === 'No funcional') {
                situacionBadge = `<span style="background:#dc3545; color:white; padding:6px 14px; border-radius:20px; font-weight:bold;">${situacion}</span>`;
            } else {
                situacionBadge = `<span style="background:#6c757d; color:white; padding:6px 14px; border-radius:20px; font-weight:bold;">${situacion}</span>`;
            }

            // Render imagen con navegación
            function renderImagen() {
                if (imagenes.length === 0) return `<p>No hay imágenes disponibles</p>`;
                return `
                    <div style="text-align:center; margin-top:15px;">
                        <img id="swal-img" src="${imagenes[index]}" 
                             style="max-width:280px; border-radius:12px; box-shadow:0px 4px 10px rgba(0,0,0,0.25); cursor:pointer;">
                        <div style="margin-top:8px;">
                            <button id="prev-img" class="swal2-confirm swal2-styled" style="margin-right:10px;">◀</button>
                            <button id="next-img" class="swal2-confirm swal2-styled">▶</button>
                        </div>
                        <p style="margin-top:5px; font-size:13px; color:#555;">Imagen ${index+1} de ${imagenes.length}</p>
                    </div>
                `;
            }

            // HTML con bloques llamativos
            let html = `
                <div style="font-size:15px; line-height:1.6;">
                    
                    <div style="background:#f8f9fa; padding:12px; border-radius:10px; margin-bottom:10px; box-shadow:0 2px 5px rgba(0,0,0,0.1);">
                        <b style="color:#2c3e50;">Situación:</b><br>
                        ${situacionBadge}
                    </div>
                    
                    <div style="background:#ffffff; padding:12px; border-radius:10px; margin-bottom:10px; border:1px solid #eee; box-shadow:0 1px 3px rgba(0,0,0,0.05);">
                        <b style="color:#2c3e50;">Descripción:</b><br>
                        ${descripcion}
                    </div>

                    <div style="background:#f8f9fa; padding:12px; border-radius:10px; margin-bottom:10px; box-shadow:0 2px 5px rgba(0,0,0,0.1);">
                        <b style="color:#2c3e50;">Código anterior:</b><br>
                        ${codigoAnterior}
                    </div>

                    <div style="background:#ffffff; padding:12px; border-radius:10px; margin-bottom:10px; border:1px solid #eee; box-shadow:0 1px 3px rgba(0,0,0,0.05);">
                        <b style="color:#2c3e50;">Placa anterior:</b><br>
                        ${placaAnterior}
                    </div>

                    <hr style="margin:15px 0; border:0; border-top:1px solid #ddd;">
                    
                    ${renderImagen()}
                </div>
            `;

            Swal.fire({
                title: '<h3 style="color:#2c3e50; font-weight:bold;">Detalles del equipo</h3>',
                html: html,
                icon: 'info',
                width: 650,
                showCloseButton: true,
                confirmButtonText: 'Cerrar',
                didOpen: () => {
                    const prevBtn = Swal.getHtmlContainer().querySelector('#prev-img');
                    const nextBtn = Swal.getHtmlContainer().querySelector('#next-img');
                    const imgTag = Swal.getHtmlContainer().querySelector('#swal-img');

                    if(prevBtn && nextBtn){
                        prevBtn.addEventListener('click', () => {
                            index = (index - 1 + imagenes.length) % imagenes.length;
                            imgTag.src = imagenes[index];
                            Swal.getHtmlContainer().querySelector('p').innerText = `Imagen ${index+1} de ${imagenes.length}`;
                        });
                        nextBtn.addEventListener('click', () => {
                            index = (index + 1) % imagenes.length;
                            imgTag.src = imagenes[index];
                            Swal.getHtmlContainer().querySelector('p').innerText = `Imagen ${index+1} de ${imagenes.length}`;
                        });
                    }

                    // Zoom al click
                    if(imgTag){
                        imgTag.addEventListener('click', () => {
                            Swal.fire({
                                title: 'Imagen ampliada',
                                imageUrl: imagenes[index],
                                imageAlt: 'Imagen del equipo',
                                imageWidth: 'auto',
                                imageHeight: 'auto',
                                width: 800,
                                showCloseButton: true,
                                confirmButtonText: 'Cerrar'
                            });
                        });
                    }
                }
            });
        });
    });
});



function verDescripcion(situacion, descripcion, codigoAnterior, placaAnterior, imagen) {
    let html = `
        <p><strong>Situación:</strong> ${situacion}</p>
        <p><strong>Descripción:</strong> ${descripcion ? descripcion : 'Sin descripción'}</p>
        <p><strong>Código anterior:</strong> ${codigoAnterior}</p>
        <p><strong>Placa anterior:</strong> ${placaAnterior}</p>
    `;

    if (imagen) {
        html += `<div style="text-align:center; margin-top:10px;">
                    <img src="${imagen}" alt="Imagen del equipo" style="max-width:250px; border-radius:10px; box-shadow:0px 2px 6px rgba(0,0,0,0.3);">
                 </div>`;
    } else {
        html += `<p><strong>Imagen:</strong> No disponible</p>`;
    }

    Swal.fire({
        title: 'Detalles del equipo',
        html: html,
        icon: 'info',
        confirmButtonText: 'Cerrar',
        width: 600
    });

}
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
