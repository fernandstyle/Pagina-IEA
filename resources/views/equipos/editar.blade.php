@extends('layouts.app')

@section('content')
<section class="section">
    <div class="section-header">
        <h3 class="page__heading">EDITAR EQUIPO</h3>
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
                            <span class="badge badge-danger">{{ $error }}</span>
                            @endforeach
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        @endif

                        <!-- Formulario de Actualización -->
                        {!! Form::model($equipo, ['method' => 'PUT', 'route' => ['equipos.update', $equipo->id], 'enctype' => 'multipart/form-data']) !!}
                        <div class="row">
                            <!-- Campos del formulario -->
                            <div class="col-xs-12 col-sm-12 col-lg-6">
                                <div class="form-group">
                                    <label for="nombre">Nombre del equipo:</label>
                                    {!! Form::text('nombre', null, ['class' => 'form-control']) !!}
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-12 col-lg-6">
                                <div class="form-group">
                                    <label for="placa">Placa:</label>
                                    {!! Form::text('placa', null, ['class' => 'form-control']) !!}
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-12 col-lg-6">
                                <div class="form-group">
                                    <label for="descripcion">Descripción:</label>
                                    {!! Form::text('descripcion', null, ['class' => 'form-control']) !!}
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-12 col-lg-6">
                                <div class="form-group">
                                    <label for="codigo_anterior">Código Anterior:</label>
                                    {!! Form::text('codigo_anterior', null, ['class' => 'form-control']) !!}
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-12 col-lg-6">
                                <div class="form-group">
                                    <label for="placa_anterior">Placa Anterior:</label>
                                    {!! Form::text('placa_anterior', null, ['class' => 'form-control']) !!}
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-12 col-lg-6">
                                <div class="form-group">
                                    <label for="ambiente_id">Ambiente:</label>
                                    {!! Form::select('ambiente_id', $ambientes, $equipoambiente, ['class' => 'form-control']) !!}
                                </div>
                            </div>
                            <!-- Estado: -->
                            <div class="col-xs-12 col-sm-12 col-lg-6">
                                <div class="form-group">
                                    <label for="estado_id">Estado:</label>
                                    {!! Form::select('estado_id', $estados->pluck('nombre', 'id'), $equipo->estado_id, ['class' => 'form-control']) !!}
                                </div>
                            </div>
                            <!-- Situación: -->
                            <div class="col-xs-12 col-sm-12 col-lg-6">
                                <div class="form-group">
                                    <label for="situacion_id">Situación:</label>
                                    {!! Form::select('situacion_id', $situaciones->pluck('nombre', 'id'), $equipo->situacion_id, ['class' => 'form-control']) !!}
                                </div>
                            </div>

                            <!-- Encargado: -->
                            <div class="col-xs-12 col-sm-12 col-lg-6">
                                <div class="form-group">
                                    <label for="encargado_id">Encargado:</label>
                                    {!! Form::select('encargado_id', $encargados->pluck('name', 'id'), $equipo->encargado_id, ['class' => 'form-control']) !!}
                                </div>
                            </div>
                            
                            
                            <!-- Subir nuevas imágenes -->
                            <div class="col-xs-12 col-sm-12 col-lg-12">
                                <div class="form-group">
                                    <label for="imagenes">Subir Imágenes:</label>
                                    <input name="imagenes[]" id="imagenes" type="file" class="form-control-file" multiple />
                                    <div id="preview" class="mt-2"></div>
                                </div>
                            </div>

                            <!-- Botón de guardar al final del formulario -->
                            <div class="col-xs-12 col-sm-12 col-lg-12">
                                <div class="text-center mt-3">
                                    <button type="submit" class="btn btn-primary">Guardar</button>
                                </div>
                            </div>
                        </div>
                        {!! Form::close() !!}

                        <!-- Previsualización de imágenes existentes con botones de eliminación -->
                        <div class="col-xs-12 col-sm-12 col-lg-12 mt-4">
                            <div class="form-group">
                                <label>Imágenes existentes:</label>
                                <div class="mt-2">
                                    @foreach ($equipo->imagenes as $imagen)
                                    <div class="d-flex align-items-center mb-2">
                                        <img src="{{ asset('imagen/' . $imagen->ruta) }}" width="100px" />
                                        <form action="{{ route('equipos.eliminarImagen', ['equipo' => $equipo->id, 'imagen' => $imagen->id]) }}" method="POST" class="ml-2 eliminar-imagen-form">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                                        </form>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script>
    $(document).ready(function () {
        $('#imagenes').change(function () {
            let files = this.files;
            let reader;
            for (let i = 0; i < files.length; i++) {
                reader = new FileReader();
                reader.onload = (e) => {
                    $('#preview').append(`<img src="${e.target.result}" width="100px" class="mr-2" />`);
                }
                reader.readAsDataURL(files[i]);
            }
        });

        // Prevenir que el formulario de eliminar imagen recargue la página completa
        $('.eliminar-imagen-form').on('submit', function (e) {
            e.preventDefault();
            let form = $(this);
            let actionUrl = form.attr('action');

            $.ajax({
                type: 'POST',
                url: actionUrl,
                data: form.serialize(),
                success: function (response) {
                    form.closest('.d-flex').remove();
                },
                error: function (response) {
                    alert('Error al eliminar la imagen.');
                }
            });
        });
    });
</script>
@endsection
