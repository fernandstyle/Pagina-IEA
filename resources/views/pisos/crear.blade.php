@extends('layouts.app')

@section('content')
<section class="section">
    <div class="section-header">
        <h3 class="page__heading">Crear Pisos</h3>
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
                        <form action="{{ route('pisos.store') }}" method="POST">
                            @csrf
                            <input type="text" name="nombre_piso" placeholder="Nombre del piso">
                            <select name="edificio_id">
                                @foreach ($edificios as $edificio)
                                <option value="{{ $edificio->id }}">{{ $edificio->nombre_edificio }}</option>
                                @endforeach
                            </select>
                            <button type="submit" class="btn btn-primary">Guardar</button>       
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
