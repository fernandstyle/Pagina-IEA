<aside id="sidebar-wrapper">
    <div class="sidebar-brand">
        <!-- Logo texto desplegado -->
        <img class="navbar-brand-full app-header-logo" src="{{ asset('img/umsa_logo.png') }}" width="30"
             alt="Infyom Logo">
        <a href="{{ url('/') }}"></a>
    </div>
    <div class="sidebar-brand sidebar-brand-sm">
        <!-- Logo texto menu oculto -->
        <a href="{{ url('/') }}" class="small-sidebar-text">
            <img class="navbar-brand-full" src="{{ asset('img/umsa_logo.png') }}" width="30px" alt=""/>
        </a>
    </div>
    <ul class="sidebar-menu">
        @include('layouts.menu')
    </ul>
</aside>
