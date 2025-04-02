@extends('layouts.app')

@section('content')
    <section class="section">
        <div class="section-header">
            <h3 class="page__heading">Crear edificio</h3>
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

                            <form action="{{ route('edificios.store') }}" method="POST">
                                @csrf
                                <div class="form-group">
                                    <label for="nombre_edificio">Nombre del edificio</label>
                                    <input type="text" name="nombre_edificio" class="form-control" placeholder="Nombre del edificio">
                                </div>
                                <div class="form-group">
                                    <label for="predio_id">Predio</label>
                                    <select name="predio_id" class="form-control">
                                        @foreach ($predios as $predio)
                                            <option value="{{ $predio->id }}">{{ $predio->nombre_predio }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <button type="submit" class="btn btn-primary">Guardar</button>
                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
