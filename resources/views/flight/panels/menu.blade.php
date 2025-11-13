<div class="page-wrapper w-100 float-start z-index-0">

    <!-- Main Header -->
    <header class="header header_style_one w-100 float-start">
        <div class="middle_bar">
            <div class="auto-container">
                <div
                    class="middle_bar_inner d-flex align-items-center justify-content-center justify-content-between gap-4">
                    <!-- Logo -->
                    <div class="logo">
                        <a href="index.php" class="logo_default"><img src="/flight-assets/images/logo.svg"
                                alt="img"></a>
                        <a href="index.php" class="logo_sticky"><img src="/flight-assets/images/logo.svg"
                                alt="img"></a>
                    </div>
                    <div class="mainnav d-none d-lg-block">
                        <ul class="main_menu">

                            <li class="menu-item">
                                <a href="{{ Route('flights') }}"
                                    class="{{ Route::currentRouteName() === 'flights' ? 'active' : '' }}">
                                    Flight</a>
                            </li>
                            <li class="menu-item">
                                <a href="{{ Route('hotels') }}"
                                    class="{{ Route::currentRouteName() === 'hotels' ? 'active' : '' }}">Hotel</a>
                            </li>
                            <li class="menu-item">
                                <a href="{{ Route('flightsHotels') }}"
                                    class="{{ Route::currentRouteName() === 'flightsHotels' ? 'active' : '' }}">Flight +
                                    Hotel</a>
                            </li>
                            <li class="menu-item">
                                <a href="{{ Route('transfer') }}"
                                    class="{{ Route::currentRouteName() === 'transfer' ? 'active' : '' }}">Transfer</a>
                            </li>
                            <li class="menu-item">
                                <a href="{{ Route('umrah') }}"
                                    class="{{ Route::currentRouteName() === 'umrah' ? 'active' : '' }}">Umrah
                                    Builder</a>
                            </li>
                            <li class="menu-item">
                                <a href="{{ Route('contact') }}"
                                    class="<{{ Route::currentRouteName() === 'contact' ? 'active' : '' }}">Contact
                                    Us</a>
                            </li>
                            {{-- <div class="w-100 float-start text-center d-sm-none">
                                <a class="btn-style-one theme-btn p-2 mt-4" href="{{ Route('newLogin') }}">
                                    <div class="btn-wrap">
                                        <span class="text-one">Login / Registration</span>
                                        <span class="text-two">Login / Registration</span>
                                    </div>
                                </a>
                            </div> --}}

                        </ul>
                    </div>

                    <div class="other_elements_wrapper d-flex align-items-center gap-4">
                        <!-- Button Box -->
                        {{-- <div class="button-box d-none d-sm-block">
                            <a class="btn-style-one theme-btn" href="{{ Route('newLogin') }}">
                                <div class="btn-wrap">
                                    <span class="text-one">Login / Registration</span>
                                    <span class="text-two">Login / Registration</span>
                                </div>
                            </a>

                        </div> --}}

                        <!-- Mobile Menu Toggle Button -->
                        <div class="mr_menu_toggle d-lg-none">
                            <span class="toggle_line"></span>
                            <span class="toggle_line"></span>
                            <span class="toggle_line"></span>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Sticky/Fixed Nav -->
    <div class="fixed_menu w-100">
        <header class="header header_style_one"></header>
    </div>

    <!-- Mobile Responsive Menu -->
    <div class="mr_menu d-lg-none">

        <button type="button" class="mr_menu_close"><i class="fa fa-times"></i></button>
        <div class="logo"></div> <!-- Keep this div empty. Logo will come here by JavaScript -->
        <div class="mr_navmenu"></div> <!-- Keep this div empty. Menu will come here by JavaScript -->
    </div>
    <!-- End Main Header -->
