@include('front.panels.header-top')

@yield('styles')
@yield('schema')

@include('front.panels.header-bottom')
@include('front.panels.menu')
@yield('content')
@include('front.panels.footer-top')
@include('front.panels.scripts')
@yield('scripts')
@include('front.panels.footer-bottom')