@extends('layouts.app')

@section('content')
    <section class="section">
        <div class="section-header">
            <h3 class="page__heading">Migrar Equipos</h3>
        </div>
        <div class="section-body">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <!-- Formulario de migración -->
                            <form action="{{ route('ambientes.migrar.store', $ambiente->id) }}" method="POST">
                                @csrf
                                <div class="form-group">
                                    <label for="predio_id">Predio</label>
                                    <select name="predio_id" id="predio_id" class="form-control" required>
                                        <option value="">Seleccione un predio</option>
                                        @foreach($predios as $predio)
                                            <option value="{{ $predio->id }}">{{ $predio->nombre_predio }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="edificio_id">Edificio</label>
                                    <select name="edificio_id" id="edificio_id" class="form-control" required>
                                        <option value="">Seleccione un edificio</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="piso_id">Piso</label>
                                    <select name="piso_id" id="piso_id" class="form-control" required>
                                        <option value="">Seleccione un piso</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="ambiente_id">Ambiente de destino</label>
                                    <select name="ambiente_id" id="ambiente_id" class="form-control" required>
                                        <option value="">Seleccione un ambiente</option>
                                    </select>
                                </div>

                                <button type="submit" class="btn btn-primary">Migrar Equipos</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            // Cuando se selecciona un predio
            $('#predio_id').change(function() {
                var predio_id = $(this).val();

                if (predio_id) {
                    // Obtener edificios del predio seleccionado
                    $.ajax({
                        url: '/obtener-edificios/' + predio_id,
                        type: 'GET',
                        success: function(data) {
                            var edificioSelect = $('#edificio_id');
                            edificioSelect.empty();
                            edificioSelect.append('<option value="">Seleccione un edificio</option>');

                            $.each(data, function(key, value) {
                                edificioSelect.append('<option value="' + value.id + '">' + value.nombre_edificio + '</option>');
                            });
                        }
                    });
                }
            });

            // Cuando se selecciona un edificio
            $('#edificio_id').change(function() {
                var edificio_id = $(this).val();

                if (edificio_id) {
                    // Obtener pisos del edificio seleccionado
                    $.ajax({
                        url: '/obtener-pisos/' + edificio_id,
                        type: 'GET',
                        success: function(data) {
                            var pisoSelect = $('#piso_id');
                            pisoSelect.empty();
                            pisoSelect.append('<option value="">Seleccione un piso</option>');

                            $.each(data, function(key, value) {
                                pisoSelect.append('<option value="' + value.id + '">' + value.nombre_piso + '</option>');
                            });
                        }
                    });
                }
            });

            // Cuando se selecciona un piso
            $('#piso_id').change(function() {
                var piso_id = $(this).val();

                if (piso_id) {
                    // Obtener ambientes del piso seleccionado
                    $.ajax({
                        url: '/obtener-ambientes/' + piso_id,
                        type: 'GET',
                        success: function(data) {
                            var ambienteSelect = $('#ambiente_id');
                            ambienteSelect.empty();
                            ambienteSelect.append('<option value="">Seleccione un ambiente</option>');

                            $.each(data, function(key, value) {
                                ambienteSelect.append('<option value="' + value.id + '">' + value.nombre_ambiente + '</option>');
                            });
                        }
                    });
                }
            });
        });
    </script>
@endsection
