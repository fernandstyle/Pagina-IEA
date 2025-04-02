@extends('layouts.app')

@section('content')
    <section class="section">
        <div class="section-header">
            <h3 class="page__heading">BUSQUEDAS</h3>
        </div>
        <div class="section-body">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <!-- Mostrar formulario de búsqueda -->
                            <form action="{{ route('busquedas.index') }}" method="GET" class="mb-3">
                                <div class="form-group">
                                    <input type="text" name="search" class="form-control" placeholder="BUSCAR EQUIPOS /// BUSCAR CODIGO PLACA">
                                </div>
                                <button type="submit" class="btn btn-primary">Buscar</button>
                            </form>

                            <!-- Mostrar formulario de búsqueda de imagen -->
                            <form action="{{ route('busquedas.store') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="mt-5 mx-7 flex items-center">
                                    <!-- Para ver la imagen seleccionada -->
                                    <div class="mr-2">
                                        <img id="imagenSeleccionada" style="max-height: 300px;">
                                    </div>
                                    <!-- Selector de imágenes -->
                                    <div class="flex items-center justify-center" id="selectorImagen">
                                        <label class="flex flex-col border-4 border-dashed w-full h-32 hover:bg-gray-100 hover:border-purple-300 group">
                                            <div class="flex flex-col items-center justify-center pt-7">
                                                <svg class="w-10 h-10 text-purple-400 group-hover:text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                </svg>
                                                <p class="text-sm text-gray-400 group-hover:text-purple-600 pt-1 tracking-wider"></p>
                                            </div>
                                            <input name="imagen" id="imagen" type="file" class="hidden" />
                                        </label>
                                    </div>
                                </div>
                                <!-- Botón para buscar por imagen -->
                                <button id="botonBuscar" type="submit" class="btn btn-primary">Buscar por imagen</button>
                            </form>

                            <!-- Mostrar lista de equipos solo si hay una búsqueda -->
                            @if($searchPerformed && $equipos !== null && $equipos->count() > 0)
                                <h2>Lista de Equipos</h2>
                                <table class="table table-striped mt-2">
                                    <thead style="background-color:#6777ef">
                                        <tr>
                                            <th class="border px-14 py-1" style="color:#fff;">Equipo</th>
                                            <th class="border px-14 py-1" style="color:#fff;">Placa</th>
                                            <th class="border px-14 py-1" style="color:#fff;">Descripcion</th>
                                            <th class="border px-14 py-1" style="color:#fff;">Imagen</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($equipos as $equipo)
                                            <tr>
                                                <td class="border px-14 py-1">{{ $equipo->nombre }}</td>
                                                <td class="border px-14 py-1">{{ $equipo->placa }}</td>
                                                <td class="border px-14 py-1">{{ $equipo->descripcion }}</td>
                                                <td class="border px-14 py-1">
                                                    @foreach($equipo->imagenes as $imagen)
                                                        <img src="{{ asset('imagen/' . $imagen->ruta) }}" width="10%" class="image-zoom">
                                                    @endforeach
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                <div class="pagination justify-content-end">
                                    {{ $equipos->appends(['search' => request()->search])->links() }}
                                </div>
                            @elseif($searchPerformed && ($equipos === null || $equipos->isEmpty()))
                                <p>No se encontraron equipos.</p>
                            @endif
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

    <!-- Script para ver la imagen antes de CREAR UN NUEVO PRODUCTO -->
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script>
        $(document).ready(function (e) {
            $('#imagen').change(function() {
                let reader = new FileReader();
                reader.onload = (e) => {
                    $('#imagenSeleccionada').attr('src', e.target.result);
                }
                reader.readAsDataURL(this.files[0]);
            });
        });

        // Ocultar el selector de imágenes después de seleccionar una nueva imagen
        $(document).ready(function (e) {
            $('#imagen').change(function() {
                $('#selectorImagen').hide();
            });
        });

        // Script para ampliar la imagen al hacer clic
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
    </script>
@endsection
