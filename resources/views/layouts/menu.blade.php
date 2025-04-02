<li class="side-menus {{ Request::is('*') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('home') }}" title="Inicio"> 
        <i class="fas fa-home"></i><span>Inicio</span>
    </a>
    @can('ver-user')
    <a class="nav-link" href="{{ route('busquedas.index') }}" title="Busqueda"> 
        <i class="fas fa-search"></i><span>Busqueda</span>
    </a>
    @endcan

    @can('ver-user')
    <a class="nav-link" href="{{ route('prestamos.index') }}" title="Prestamos">
        <i class="fas fa-file-export"></i><span>Prestamos</span>
    </a>
    @endcan

    @can('editar-user')
    <a class="nav-link" href="{{ route('usuarios.index') }}" title="Gestion de usuarios">
        <i class="fas fa-user-tie"></i><span>Gestion de usuarios</span>
    </a>
    @endcan

    @can('ver-rol')
    <a class="nav-link" href="{{ route('roles.index') }}" title="Gestion de roles">
        <i class="fas fa-user-tag"></i><span>Gestion de roles</span>
    </a>
    @endcan
    
    @can('ver-equipo')
    <a class="nav-link" href="{{ route('equipos.index') }}" title="Gestion de equipos">
        <i class="fas fa-network-wired"></i><span>Gestion de equipos</span>
    </a>
    @endcan

    @can('ver-ubicacion')
    <a class="nav-link" href="{{ route('ubicacion.index') }}" title="Gestion de ubicacion">
        <i class=" fas fa-building"></i><span>Gestion de ubicacion</span>
    </a>
    @endcan

    @can('ver-prestamo')
    <a class="nav-link" href="{{ route('verificar_prestamos') }}" title="Gestion de prestamos">
        <i class="fas fa-search-plus"></i><span>Gestion de Prestamos</span>
    </a>
    @endcan


    <!-- Enlace para cerrar sesión con estilos en línea -->
    <a href="{{ url('logout') }}" class="nav-link" title="LOGOUT" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" style="color: red;">
        <i class="fas fa-sign-out-alt" style="color: red;"></i><span>Logout</span> 
    </a>

    <!-- Formulario de logout oculto -->
    <form id="logout-form" action="{{ url('/logout') }}" method="POST" class="d-none">
        {{ csrf_field() }}
    </form>
</li>
