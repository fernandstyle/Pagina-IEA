@extends('layouts.app')

@section('content')
<section class="section">
    <div class="section-header">
        <h3 class="page__heading">GESTION DE USUARIOS</h3>
    </div>
    <form method="GET" action="{{ route('usuarios.index') }}" class="form-inline mb-3">
    <div class="form-group mr-2">
        <input type="text" name="search" class="form-control" placeholder="Buscar usuario..." value="{{ request('search') }}">
    </div>
    <div class="form-group mr-2">
        <select name="role" class="form-control">
            <option value="">-- Todos los roles --</option>
            @foreach($roles as $role)
                <option value="{{ $role }}" {{ request('role') == $role ? 'selected' : '' }}>{{ $role }}</option>
            @endforeach
        </select>
    </div>
    <button type="submit" class="btn btn-primary mr-2">Buscar</button>
    <a href="{{ route('usuarios.index') }}" class="btn btn-secondary">Limpiar</a>
</form>
    <div class="section-body">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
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

                    
                        @can('crear-user')
                        <a class="btn btn-warning" href="{{ route('usuarios.create') }}">Nuevo</a>
                        @endcan
                        <table class="table table-striped mt-2">
                            <thead style="background-color: #6777ef;">
                                <th style="display: none;">ID</th>
                                <th style="color: #fff;">Nombre</th>
                                <th style="color: #fff;">E-mail</th>
                                <th style="color: #fff;">Rol</th>
                                @if(Gate::allows('editar-user') || Gate::allows('borrar-user'))
                                <th style="color: #fff;">Acciones</th>
                                @endif
                            </thead>
                            <tbody>
                                @foreach($usuarios as $usuario)
                                <tr>
                                    <td style="display: none;">{{$usuario->id}}</td>
                                    <td>{{$usuario->name}}</td>
                                    <td>{{$usuario->email}}</td>
                                    <td>
                                        @if(!empty($usuario->getRoleNames()))
                                            @foreach($usuario->getRoleNames() as $rolName)
                                            <h5><span class="badge badge-dark">{{$rolName}}</span></h5>
                                            @endforeach
                                        @endif
                                    </td>
                                    <td>
                                        @can('editar-user')
                                        <a class="btn btn-info" href="{{ route('usuarios.edit',$usuario->id) }}">Editar</a>
                                        @endcan
                                        @can('borrar-user')
                                        <form id="delete-form-{{ $usuario->id }}" method="POST" action="{{ route('usuarios.destroy', $usuario->id) }}" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn btn-danger" onclick="confirmDelete('{{ $usuario->id }}')">Borrar</button>
                                        </form>
                                        @endcan
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="pagination justify-content-end">
                            {!! $usuarios->links() !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="pagination justify-content-end">
    {!! $usuarios->appends(request()->query())->links() !!}
</div>
</section>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function confirmDelete(id) {
        Swal.fire({
            title: '¿Estás seguro?',
            text: 'Una vez eliminado, no podrás recuperar este usuario.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar',
            dangerMode: true,
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + id).submit();
            } else {
                Swal.fire('Tu usuario está a salvo.');
            }
        });
    }
</script>
@endsection
