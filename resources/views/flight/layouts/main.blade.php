@include('flight.panels.header-top')

@yield('styles')
@yield('schema')

@include('flight.panels.header-bottom')
@include('flight.panels.menu')
@yield('content')
@include('flight.panels.footer-top')
@include('flight.panels.scripts')
@yield('scripts')
@include('flight.panels.footer-bottom')