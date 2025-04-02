@extends('layouts.app')

@section('content')
<section class="section">
    <div class="section-header">
        <h3 class="page__heading">CREAR EQUIPO</h3>
    </div>
    <div class="section-body">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="table-responsive" style="padding: 20px;">     
                        @if ($errors->any())
                            <div class="alert alert-dark alert-dismissible fade show" role="alert">
                                <strong>¡Revise los campos!</strong>
                                @foreach ($errors->all() as $error)
                                    <span class="badge badge-danger">{{$error}}</span>
                                @endforeach
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        @endif        
                        <form action="{{ route('equipos.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-xs-12 col-sm-12 col-lg-6">
                                    <div class="form-group">
                                        <label for="nombre">Nombre del equipo:</label>
                                        {!! Form::text('nombre', null, array('class' => 'form-control')) !!}
                                    </div>
                                </div>
                                <div class="col-xs-12 col-sm-12 col-lg-6">
                                    <div class="form-group">
                                        <label for="placa">Placa:</label>
                                        {!! Form::text('placa', null, array('class'=>'form-control')) !!}
                                    </div>
                                </div>
                                <div class="col-xs-12 col-sm-12 col-lg-6">
                                    <div class="form-group">
                                        <label for="descripcion">Descripción:</label>
                                        {!! Form::text('descripcion', null, array('class'=>'form-control')) !!}
                                    </div>
                                </div>
                                <div class="col-xs-12 col-sm-12 col-lg-6">
                                    <div class="form-group">
                                        <label for="codigo_anterior">Código Anterior:</label>
                                        {!! Form::text('codigo_anterior', null, array('class'=>'form-control')) !!}
                                    </div>
                                </div>
                                <div class="col-xs-12 col-sm-12 col-lg-6">
                                    <div class="form-group">
                                        <label for="placa_anterior">Placa Anterior:</label>
                                        {!! Form::text('placa_anterior', null, array('class'=>'form-control')) !!}
                                    </div>
                                </div>
                                <div class="col-xs-12 col-sm-12 col-lg-6">
                                    <div class="form-group">
                                        <label for="ambiente_id">Ambiente:</label>
                                        <select name="ambiente_id" class="form-control">
                                            @foreach ($ambientes as $ambiente)
                                                <option value="{{ $ambiente->id }}">{{ $ambiente->nombre_ambiente }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-xs-12 col-sm-12 col-lg-6">
                                    <div class="form-group">
                                        <label for="estado_id">Estado:</label>
                                        <select name="estado_id" class="form-control">
                                            @foreach ($estados as $estado)
                                                <option value="{{ $estado->id }}">{{ $estado->nombre }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>


                                <div class="col-xs-12 col-sm-12 col-lg-6">
                                <div class="form-group">
                                    <label for="situacion_id">Situación:</label>
                                    <select name="situacion_id" class="form-control">
                                        @foreach ($situaciones as $situacion)
                                            <option value="{{ $situacion->id }}">{{ $situacion->nombre }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-xs-12 col-sm-12 col-lg-6">
                                <div class="form-group">
                                    <label for="encargado_id">Encargado:</label>
                                    <input type="text" name="encargado_nombre" id="encargado_nombre" class="form-control" placeholder="Escribe el nombre del encargado" />
                                    <input type="hidden" name="encargado_id" id="encargado_id" />
                                </div>
                            </div>

                            <!-- Div para mostrar sugerencias de búsqueda -->
                            <div id="encargado-suggestions" style="display: none; background-color: #fff; border: 1px solid #ccc; max-height: 200px; overflow-y: auto;"></div>
                            <div class="table-responsive" style="padding: 20px;"> 
                    <!-- Contenedor para la vista previa de las imágenes -->
                    <div class="grid grid-cols-1 mt-5 mx-7" id="vista-previa-imagenes">
                    </div>

                    <div class="col-xs-12 col-sm-12 col-lg-6 d-flex align-items-center justify-content-center">
                        <div class="grid grid-cols-1 mt-5 mx-7">
                            <label class="uppercase md:text-sm text-xs text-gray-500 text-light font-semibold mb-1">Subir Imágenes</label>
                                <div class='flex items-center justify-center w-full'>
                                    <label class='flex flex-col border-4 border-dashed w-full h-32 hover:bg-gray-100 hover:border-purple-300 group'>
                                        <div class='flex flex-col items-center justify-center pt-7'>
                                             <svg class="w-10 h-10 text-purple-400 group-hover:text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                            <p class='text-sm text-gray-400 group-hover:text-purple-600 pt-1 tracking-wider'>Selecciona múltiples imágenes</p>
                                            </div>
                                             <input name="imagenes[]" id="imagenes" type='file' multiple class="hidden" />
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                                
                            </div>
                            <button type="submit" class="btn btn-primary">Guardar</button>
                        </form>
                    </div>
                </div>
                
            </div>
        </div>
    </div>
</section>
<!-- Script para ver las imágenes antes de CREAR UN NUEVO PRODUCTO -->
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script> 
<script>
    $(document).ready(function(e) {
        $('#imagenes').change(function() {
            $('#vista-previa-imagenes').empty(); // Limpiar la vista previa anterior
            let files = this.files;
            for(let i = 0; i < files.length; i++) {
                let reader = new FileReader();
                reader.onload = function(e) {
                    let img = $('<img>').attr('src', e.target.result).css('max-height', '100px').css('margin', '5px');
                    $('#vista-previa-imagenes').append(img);
                }
                reader.readAsDataURL(files[i]);
            }
        });
    });
</script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        document.querySelector("form").addEventListener("submit", function(event) {
            let nombre = document.querySelector('input[name="nombre"]').value.trim();
            
            if (nombre === "") {
                event.preventDefault(); // Evita que el formulario se envíe
                alert("⚠️ El campo 'Nombre del equipo' es obligatorio.");
                document.querySelector('input[name="nombre"]').focus(); // Enfocar el campo vacío
            }
        });
    });
</script>

<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script>
$(document).ready(function() {
    // Cuando se escriba algo en el campo de texto
    $('#encargado_nombre').on('keyup', function() {
        var query = $(this).val();

        if (query.length > 2) { // Solo buscar si hay más de 2 caracteres
            $.ajax({
                url: '/buscar-docente',  // URL para la búsqueda de docentes (será manejada en el controlador)
                method: 'GET',
                data: { query: query },
                success: function(data) {
                    var suggestions = $('#encargado-suggestions');
                    suggestions.empty(); // Limpiar las sugerencias anteriores
                    if (data.length > 0) {
                        suggestions.show();
                        data.forEach(function(docente) {
                            suggestions.append('<div class="suggestion-item" data-id="' + docente.id + '" data-name="' + docente.name + '">' + docente.name + '</div>');
                        });
                    } else {
                        suggestions.hide();
                    }
                }
            });
        } else {
            $('#encargado-suggestions').hide();
        }
    });

    // Cuando se selecciona un docente de las sugerencias
    $(document).on('click', '.suggestion-item', function() {
        var docenteName = $(this).data('name');
        var docenteId = $(this).data('id');

        $('#encargado_nombre').val(docenteName);  // Llenar el input con el nombre
        $('#encargado_id').val(docenteId);  // Guardar el ID del docente en el campo oculto
        $('#encargado-suggestions').hide();  // Ocultar las sugerencias
    });

    // Cerrar las sugerencias cuando se hace clic fuera
    $(document).click(function(e) {
        if (!$(e.target).closest('#encargado_nombre').length) {
            $('#encargado-suggestions').hide();
        }
    });
});
</script>

@endsection
