@extends('layouts.app')

@section('content')
    <section class="section">
        <div class="section-header">
            <h3 class="page__heading">Crear Ambiente</h3>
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
                            <form action="{{ route('ambientes.store') }}" method="POST">
                                @csrf
                                <div class="form-group">
                                    <label for="nombre_ambiente">Nombre del ambiente</label>
                                    <input type="text" name="nombre_ambiente" class="form-control" placeholder="Nombre del ambiente">
                                </div>
                                <div class="form-group">
                                    <label for="piso_id">Piso</label>
                                    <select name="piso_id" class="form-control">
                                        @foreach ($pisos as $piso)
                                            <option value="{{ $piso->id }}">{{ $piso->nombre_piso }}</option>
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
