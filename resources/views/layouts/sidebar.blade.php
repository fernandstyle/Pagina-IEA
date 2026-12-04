<aside id="sidebar-wrapper">
    <div class="sidebar-brand">
        <!-- Logo texto desplegado -->
         <a href="{{ url('/') }}" class="logo-box">
            <img class="navbar-brand-full app-header-logo" src="{{ asset('img/iea_logo_membrete.png') }}" width="125"
                alt="Infyom Logo">
          </a>      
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
        