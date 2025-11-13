@extends('flight.layouts.main')
@section('title', 'Landing Agent Signup')
@section('keywords')
@section('description')
@section('styles')
    <link href="/flight-assets/css/flight.css" rel="stylesheet">
@endsection
@section('schema')
@endsection
@section('content')
    <div class="banner-one w-100 float-start">
        <div class="banner-one_image-layer" style="background-image: url(/flight-assets/images/flightbanner.png)"></div>
        <div class="auto-container">
            <!-- Content Column -->
            <div class="banner-one_content">
                <div class="banner-one_content-inner">

                    <h1 class="banner-one_heading">Modify Your Search</h1>

                    <div class="banner-one_form-box">
                        <!-- Travel Form -->
                        <div class="travel-form">
                            <ul class="nav nav-pills mb-4 align-items-center gap-1" id="pills-tab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="pills-tab2-tab" data-bs-toggle="pill"
                                        data-bs-target="#pills-tab2" type="button" role="tab"
                                        aria-controls="pills-tab2" aria-selected="false">Round Trip
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="pills-tab1-tab" data-bs-toggle="pill"
                                        data-bs-target="#pills-tab1" type="button" role="tab"
                                        aria-controls="pills-tab1" aria-selected="true">One Way
                                    </button>
                                </li>

                                <!-- <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="pills-tab3-tab" data-bs-toggle="pill" data-bs-target="#pills-tab3" type="button" role="tab" aria-controls="pills-tab3" aria-selected="false">Multi City
                                            </button>
                                        </li> -->
                                <div class="form-check me-3">
                                    <label>Direct Flights Only</label>
                                    <input type="checkbox" class="form-check-input" value="">
                                </div>
                                <div class="form-check">
                                    <label>Flexi (+/-3 Days)</label>
                                    <input type="checkbox" class="form-check-input" value="">
                                </div>
                            </ul>
                            <div class="tab-content" id="pills-tabContent">

                                <div class="tab-pane fade show active" id="pills-tab1" role="tabpanel"
                                    aria-labelledby="pills-tab1-tab" tabindex="0">
                                    <form method="post" action="#">
                                        <div class="row clearfix mb-3">

                                            <div class="col form-group">
                                                <div class="form-group_inner">
                                                    <label>Depart From</label>
                                                    <select class="select-location" required="">
                                                        <option value="0">NewYork, USA</option>
                                                        <option value="1">Paris, France</option>
                                                        <option value="2">London, UK</option>
                                                        <option value="3">Jakarta, Indonesia</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col form-group">
                                                <div class="form-group_inner">
                                                    <label>Going To</label>
                                                    <select class="select-location" required="">
                                                        <option value="0">NewYork, USA</option>
                                                        <option value="1">Paris, France</option>
                                                        <option value="2">London, UK</option>
                                                        <option value="3">Jakarta, Indonesia</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col form-group">
                                                <div class="form-group_inner">
                                                    <label>Departure Date</label>
                                                    <input class="flatpickr" type="text" name="calendar"
                                                        placeholder="Select Date">
                                                </div>
                                            </div>

                                            <div class="col form-group">
                                                <div class="form-group_inner">
                                                    <label>Traveller(s), Class</label>
                                                    <input type="text" data-bs-toggle="collapse"
                                                        data-bs-target="#traveller1" name="text"
                                                        placeholder="Traveller(s), Class" value="1 Traveller, Economy"
                                                        class="toggleButton1">
                                                    <div class="drop-down collapse" id="traveller1">
                                                        <div class="form-group">
                                                            <div class="row gx-1">
                                                                <div class="item col">
                                                                    <label>Adult</label>
                                                                    <div class="number">
                                                                        <span class="minus">-</span>
                                                                        <input type="text" value="1" />
                                                                        <span class="plus">+</span>
                                                                    </div>
                                                                </div>
                                                                <div class="item col">
                                                                    <label>Child ( 2-12 YRS )</label>
                                                                    <div class="number">
                                                                        <span class="minus">-</span>
                                                                        <input type="text" value="0" />
                                                                        <span class="plus">+</span>
                                                                    </div>
                                                                </div>
                                                                <div class="item col">
                                                                    <label>Infant ( Below 2 YRS )</label>
                                                                    <div class="number">
                                                                        <span class="minus">-</span>
                                                                        <input type="text" value="0" />
                                                                        <span class="plus">+</span>
                                                                    </div>
                                                                </div>
                                                                <div class="item col">
                                                                    <label class="d-none d-sm-block">&nbsp;</label>
                                                                    <select class="form-control select-default">
                                                                        <option>Economy</option>
                                                                        <option>First</option>
                                                                        <option>Premium Economy</option>
                                                                        <option>Business</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>

                                        <div class="row">
                                            <div class="col-md-auto form-group">
                                                <div class="button-box">
                                                    <button class="btn-style-two theme-btn">
                                                        <span class="btn-wrap">
                                                            <span class="text-one">Search</span>
                                                            <span class="text-two">Search</span>
                                                        </span>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>

                                    </form>

                                </div>

                                <div class="tab-pane fade" id="pills-tab2" role="tabpanel"
                                    aria-labelledby="pills-tab2-tab" tabindex="0">
                                    <form method="post" action="#">

                                        <div class="row clearfix mb-3">

                                            <div class="col form-group">
                                                <div class="form-group_inner">
                                                    <label>Depart From</label>
                                                    <select class="select-location" required="">
                                                        <option value="0">NewYork, USA</option>
                                                        <option value="1">Paris, France</option>
                                                        <option value="2">London, UK</option>
                                                        <option value="3">Jakarta, Indonesia</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col form-group">
                                                <div class="form-group_inner">
                                                    <label>Going To</label>
                                                    <select class="select-location" required="">
                                                        <option value="0">NewYork, USA</option>
                                                        <option value="1">Paris, France</option>
                                                        <option value="2">London, UK</option>
                                                        <option value="3">Jakarta, Indonesia</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col form-group">
                                                <div class="form-group_inner">
                                                    <label>Departure Date</label>
                                                    <input class="flatpickr" type="text" name="calendar"
                                                        placeholder="Select Date">
                                                </div>
                                            </div>

                                            <div class="col form-group">
                                                <div class="form-group_inner">
                                                    <label>Return Date</label>
                                                    <input class="flatpickr" type="text" name="calendar"
                                                        placeholder="Select Date">
                                                </div>
                                            </div>

                                            <div class="col form-group">
                                                <div class="form-group_inner">
                                                    <label>Traveller(s), Class</label>
                                                    <input data-bs-toggle="collapse" data-bs-target="#traveller2"
                                                        type="text" name="text" placeholder="Traveller(s), Class"
                                                        value="1 Traveller, Economy" class="toggleButton1">
                                                    <div class="drop-down collapse" id="traveller2">
                                                        <div class="form-group">
                                                            <div class="row gx-1">
                                                                <div class="item col">
                                                                    <label>Adult</label>
                                                                    <div class="number">
                                                                        <span class="minus">-</span>
                                                                        <input type="text" value="1" />
                                                                        <span class="plus">+</span>
                                                                    </div>
                                                                </div>
                                                                <div class="item col">
                                                                    <label>Child ( 2-12 YRS )</label>
                                                                    <div class="number">
                                                                        <span class="minus">-</span>
                                                                        <input type="text" value="0" />
                                                                        <span class="plus">+</span>
                                                                    </div>
                                                                </div>
                                                                <div class="item col">
                                                                    <label>Infant ( Below 2 YRS )</label>
                                                                    <div class="number">
                                                                        <span class="minus">-</span>
                                                                        <input type="text" value="0" />
                                                                        <span class="plus">+</span>
                                                                    </div>
                                                                </div>
                                                                <div class="item col">
                                                                    <label class="d-none d-sm-block">&nbsp;</label>
                                                                    <select class="form-control select-default">
                                                                        <option>Economy</option>
                                                                        <option>First</option>
                                                                        <option>Premium Economy</option>
                                                                        <option>Business</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>

                                        </div>

                                        <div class="row">
                                            <div class="col-md-auto form-group">
                                                <div class="button-box">
                                                    <button class="btn-style-two theme-btn">
                                                        <span class="btn-wrap">
                                                            <span class="text-one">Search</span>
                                                            <span class="text-two">Search</span>
                                                        </span>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>

                                    </form>
                                </div>

                                <div class="tab-pane fade d-none" id="pills-tab3" role="tabpanel"
                                    aria-labelledby="pills-tab3-tab" tabindex="0">
                                    <form method="post" action="#">

                                        <div class="row mb-3">

                                            <div class="col form-group">
                                                <div class="form-group_inner">
                                                    <label>Depart From</label>
                                                    <select class="select-location" required="">
                                                        <option value="0">NewYork, USA</option>
                                                        <option value="1">Paris, France</option>
                                                        <option value="2">London, UK</option>
                                                        <option value="3">Jakarta, Indonesia</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col form-group">
                                                <div class="form-group_inner">
                                                    <label>Going To</label>
                                                    <select class="select-location" required="">
                                                        <option value="0">NewYork, USA</option>
                                                        <option value="1">Paris, France</option>
                                                        <option value="2">London, UK</option>
                                                        <option value="3">Jakarta, Indonesia</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col form-group">
                                                <div class="form-group_inner">
                                                    <label>Departure Date</label>
                                                    <input class="flatpickr" type="text" name="calendar"
                                                        placeholder="Select Date">
                                                </div>
                                            </div>

                                        </div>

                                        <div class="row mb-3">
                                            <div class="col form-group">
                                                <div class="form-group_inner">
                                                    <label>Depart From</label>
                                                    <select class="select-location" required="">
                                                        <option value="0">NewYork, USA</option>
                                                        <option value="1">Paris, France</option>
                                                        <option value="2">London, UK</option>
                                                        <option value="3">Jakarta, Indonesia</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col form-group">
                                                <div class="form-group_inner">
                                                    <label>Going To</label>
                                                    <select class="select-location" required="">
                                                        <option value="0">NewYork, USA</option>
                                                        <option value="1">Paris, France</option>
                                                        <option value="2">London, UK</option>
                                                        <option value="3">Jakarta, Indonesia</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col form-group">
                                                <div class="form-group_inner">
                                                    <label>Departure Date</label>
                                                    <input class="flatpickr" type="text" name="calendar"
                                                        placeholder="Select Date">
                                                </div>
                                            </div>

                                        </div>

                                        <div class="row mb-4">
                                            <div class="col text-start">
                                                <button class="btn-style-two theme-btn btn-sm">
                                                    <span class="btn-wrap">
                                                        <span class="text-one">Add City</span>
                                                        <span class="text-two">Add City</span>
                                                    </span>
                                                </button>
                                            </div>
                                        </div>

                                        <div class="row mb-3">

                                            <div class="col-md-3 form-group">
                                                <div class="form-group_inner">
                                                    <label>Traveller(s), Class</label>
                                                    <input type="text" name="text" data-bs-toggle="collapse"
                                                        data-bs-target="#traveller3" placeholder="Traveller(s), Class"
                                                        value="1 Traveller, Economy" class="toggleButton">
                                                    <div class="drop-down collapse" id="traveller3">
                                                        <div class="form-group">
                                                            <div class="row gx-1">
                                                                <div class="item col">
                                                                    <label>Adult</label>
                                                                    <div class="number">
                                                                        <span class="minus">-</span>
                                                                        <input type="text" value="1" />
                                                                        <span class="plus">+</span>
                                                                    </div>
                                                                </div>
                                                                <div class="item col">
                                                                    <label>Child ( 2-12 YRS )</label>
                                                                    <div class="number">
                                                                        <span class="minus">-</span>
                                                                        <input type="text" value="0" />
                                                                        <span class="plus">+</span>
                                                                    </div>
                                                                </div>
                                                                <div class="item col">
                                                                    <label>Infant ( Below 2 YRS )</label>
                                                                    <div class="number">
                                                                        <span class="minus">-</span>
                                                                        <input type="text" value="0" />
                                                                        <span class="plus">+</span>
                                                                    </div>
                                                                </div>
                                                                <div class="item col">
                                                                    <label class="d-none d-sm-block">&nbsp;</label>
                                                                    <select class="form-control select-default">
                                                                        <option>Economy</option>
                                                                        <option>First</option>
                                                                        <option>Premium Economy</option>
                                                                        <option>Business</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-auto form-group d-grid align-content-center">
                                                <div class="form-check">
                                                    <label>Non Stop Flights</label>
                                                    <input type="checkbox" class="form-check-input" value="">
                                                </div>
                                            </div>

                                        </div>

                                        <div class="row">
                                            <div class="col-md-auto form-group">
                                                <div class="button-box">
                                                    <button class="btn-style-two theme-btn">
                                                        <span class="btn-wrap">
                                                            <span class="text-one">Search</span>
                                                            <span class="text-two">Search</span>
                                                        </span>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>

                                    </form>
                                </div>

                            </div>

                        </div>
                        <!-- End Travel Form -->
                    </div>

                </div>
            </div>
        </div>
    </div>

    <section class="gallery-five style-two">
        <div class="auto-container">

            <div class="row gy-4">

                <div class="col-lg-3">
                    <div class="projects-one_filters d-lg-none mb-0 mt-0">
                        <ul class="filter-tabs">
                            <li class="collapse-btn" data-bs-toggle="collapse" data-bs-target="#collapseFilter">
                                Show Filters
                            </li>
                        </ul>
                    </div>

                    <div id="collapseFilter" class="collapse d-lg-block">
                        <div class="sidebar-filter position-sticky">
                            <div class="widget border-bottom-0">
                                <h6 class="widget-title mb-0">Filters</h6>

                            </div>

                            <div class="widget">
                                <h6 class="widget-title">Stops</h6>
                                <div class="filter-style">
                                    <form action="" method="post">
                                        <div class="form-check">
                                            <label for="checkbox1">0</label>
                                            <input type="checkbox" class="form-check-input" name="checkbox1"
                                                value="">
                                            <span class="content_count">20</span>
                                        </div>
                                        <div class="form-check">
                                            <label for="checkbox1">1</label>
                                            <input type="checkbox" class="form-check-input" name="checkbox1"
                                                value="">
                                            <span class="content_count">20</span>
                                        </div>
                                        <div class="form-check">
                                            <label for="checkbox1">2</label>
                                            <input type="checkbox" class="form-check-input" name="checkbox1"
                                                value="">
                                            <span class="content_count">20</span>
                                        </div>
                                    </form>
                                </div>
                            </div>



                            <div class="widget">
                                <h6 class="widget-title">Price</h6>
                                <div class="filter-price-range">
                                    <div class="value_field d-flex align-items-center justify-content-between mt-2">
                                        <input type="number" min=10 max="2090" id="min_price"
                                            class="text-start text-black" readonly>
                                        <input type="number" min=15 max="2100" id="max_price"
                                            class="text-end text-black" readonly>
                                    </div>
                                    <div id="slider-range" class="price-filter-range" name="rangeInput"></div>
                                </div>
                            </div>

                            <div class="widget">
                                <h6 class="widget-title">Layover Time</h6>
                                <div class="filter-style">
                                    <div class="searchBar-single-wrap mb-4">
                                        <ul class="row align-items-center justify-content-between p-0 gx-3 gy-2">
                                            <li class="col-6">
                                                <input type="radio" class="btn-check" name="layovertime"
                                                    id="00h-05h">
                                                <label class="btn btn-sm btn-secondary rounded-1 fw-medium px-4 full-width"
                                                    for="00h-05h">00h-05h</label>
                                            </li>
                                            <li class="col-6">
                                                <input type="radio" class="btn-check" name="layovertime"
                                                    id="05h-10h">
                                                <label class="btn btn-sm btn-secondary rounded-1 fw-medium px-4 full-width"
                                                    for="05h-10h">
                                                    05h-10h
                                                </label>
                                            </li>
                                            <li class="col-6">
                                                <input type="radio" class="btn-check" name="layovertime"
                                                    id="10h-15h">
                                                <label class="btn btn-sm btn-secondary rounded-1 fw-medium px-4 full-width"
                                                    for="10h-15h">
                                                    10h-15h
                                                </label>
                                            </li>
                                            <li class="col-6">
                                                <input type="radio" class="btn-check" name="layovertime"
                                                    id="15h+">
                                                <label class="btn btn-sm btn-secondary rounded-1 fw-medium px-4 full-width"
                                                    for="15h+">
                                                    15h+
                                                </label>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <div class="widget">
                                <h6 class="widget-title">Layover Time Return</h6>
                                <div class="filter-style">
                                    <div class="searchBar-single-wrap mb-4">
                                        <ul class="row align-items-center justify-content-between p-0 gx-3 gy-2">
                                            <li class="col-6">
                                                <input type="radio" class="btn-check" name="layovertimereturn"
                                                    id="lot00h-05h">
                                                <label class="btn btn-sm btn-secondary rounded-1 fw-medium px-4 full-width"
                                                    for="lot00h-05h">00h-05h</label>
                                            </li>
                                            <li class="col-6">
                                                <input type="radio" class="btn-check" name="layovertimereturn"
                                                    id="lot05h-10h">
                                                <label class="btn btn-sm btn-secondary rounded-1 fw-medium px-4 full-width"
                                                    for="lot05h-10h">
                                                    05h-10h
                                                </label>
                                            </li>
                                            <li class="col-6">
                                                <input type="radio" class="btn-check" name="layovertimereturn"
                                                    id="lot10h-15h">
                                                <label class="btn btn-sm btn-secondary rounded-1 fw-medium px-4 full-width"
                                                    for="lot10h-15h">
                                                    10h-15h
                                                </label>
                                            </li>
                                            <li class="col-6">
                                                <input type="radio" class="btn-check" name="layovertimereturn"
                                                    id="lot15h+">
                                                <label class="btn btn-sm btn-secondary rounded-1 fw-medium px-4 full-width"
                                                    for="lot15h+">
                                                    15h+
                                                </label>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <div class="widget border-bottom-0">
                                <h6 class="widget-title">Baggage</h6>

                                <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link active" id="pills-baggageonward-tab"
                                            data-bs-toggle="pill" data-bs-target="#pills-baggageonward" type="button"
                                            role="tab" aria-controls="pills-baggageonward"
                                            aria-selected="true">Onward</button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="pills-baggagereturn-tab" data-bs-toggle="pill"
                                            data-bs-target="#pills-baggagereturn" type="button" role="tab"
                                            aria-controls="pills-baggagereturn" aria-selected="false">Return</button>
                                    </li>

                                </ul>
                                <div class="tab-content">
                                    <div class="tab-pane fade show active" id="pills-baggageonward" role="tabpanel"
                                        aria-labelledby="pills-baggageonward-tab" tabindex="0">
                                        <div class="widget">
                                            <div class="filter-amenities">
                                                <form action="" method="post">
                                                    <div class="form-check">
                                                        <label>15KG</label>
                                                        <input type="checkbox" class="form-check-input" value="">
                                                    </div>
                                                    <div class="form-check">
                                                        <label>20KG</label>
                                                        <input type="checkbox" class="form-check-input" value="">
                                                    </div>
                                                    <div class="form-check">
                                                        <label>25KG</label>
                                                        <input type="checkbox" class="form-check-input" value="">
                                                    </div>
                                                </form>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="tab-pane fade" id="pills-baggagereturn" role="tabpanel"
                                        aria-labelledby="pills-baggagereturn-tab" tabindex="0">
                                        <div class="widget">
                                            <div class="filter-amenities">
                                                <form action="" method="post">
                                                    <div class="form-check">
                                                        <label>15KG</label>
                                                        <input type="checkbox" class="form-check-input" value="">
                                                    </div>
                                                    <div class="form-check">
                                                        <label>20KG</label>
                                                        <input type="checkbox" class="form-check-input" value="">
                                                    </div>
                                                    <div class="form-check">
                                                        <label>25KG</label>
                                                        <input type="checkbox" class="form-check-input" value="">
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>

                            <div class="widget">
                                <h6 class="widget-title">Fare Type</h6>
                                <div class="filter-style">
                                    <form action="" method="post">
                                        <div class="form-check">
                                            <label>Refundable</label>
                                            <input type="checkbox" class="form-check-input">
                                        </div>
                                        <div class="form-check">
                                            <label>Non-Refundable</label>
                                            <input type="checkbox" class="form-check-input">
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <div class="widget border-bottom-0">
                                <h6 class="widget-title">Travel Time</h6>

                                <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link active" id="pills-traveltimeonward-tab"
                                            data-bs-toggle="pill" data-bs-target="#pills-traveltimeonward" type="button"
                                            role="tab" aria-controls="pills-traveltimeonward"
                                            aria-selected="true">Onward</button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="pills-traveltimereturn-tab" data-bs-toggle="pill"
                                            data-bs-target="#pills-traveltimereturn" type="button" role="tab"
                                            aria-controls="pills-traveltimereturn" aria-selected="false">Return</button>
                                    </li>

                                </ul>
                                <div class="tab-content">
                                    <div class="tab-pane fade show active" id="pills-traveltimeonward" role="tabpanel"
                                        aria-labelledby="pills-traveltimeonward-tab" tabindex="0">
                                        <div class="widget departure">
                                            <h6 class="widget-title">Departure From Delhi</h6>
                                            <div class="filter-style">
                                                <div class="searchBar-single-wrap mb-4">
                                                    <ul
                                                        class="row align-items-center justify-content-between p-0 gx-3 gy-2">
                                                        <li class="col-3">
                                                            <input type="radio" class="btn-check" id="departure00-06"
                                                                name="departure">
                                                            <label
                                                                class="btn btn-sm btn-secondary rounded-1 fw-medium px-4 full-width"
                                                                for="departure00-06">
                                                                <img
                                                                    src="https://s3.amazonaws.com/travel-static-files/images/icons/early-morning.png">
                                                                <span class="d-block">00-06</span>
                                                            </label>
                                                        </li>
                                                        <li class="col-3">
                                                            <input type="radio" class="btn-check" id="departure06-12"
                                                                name="departure">
                                                            <label
                                                                class="btn btn-sm btn-secondary rounded-1 fw-medium px-4 full-width"
                                                                for="departure06-12">
                                                                <img
                                                                    src="https://s3.amazonaws.com/travel-static-files/images/icons/day.png">
                                                                <span class="d-block">06-12</span>
                                                            </label>
                                                        </li>
                                                        <li class="col-3">
                                                            <input type="radio" class="btn-check" id="departure12-18"
                                                                name="departure">
                                                            <label
                                                                class="btn btn-sm btn-secondary rounded-1 fw-medium px-4 full-width"
                                                                for="departure12-18">
                                                                <img
                                                                    src="https://s3.amazonaws.com/travel-static-files/images/icons/evening.png">
                                                                <span class="d-block">12-18</span>
                                                            </label>
                                                        </li>
                                                        <li class="col-3">
                                                            <input type="radio" class="btn-check" id="departure18-00"
                                                                name="departure">
                                                            <label
                                                                class="btn btn-sm btn-secondary rounded-1 fw-medium px-4 full-width"
                                                                for="departure18-00">
                                                                <img
                                                                    src="https://s3.amazonaws.com/travel-static-files/images/icons/night.png">
                                                                <span class="d-block">18-00</span>
                                                            </label>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="widget departure">
                                            <h6 class="widget-title">Arrival at Delhi</h6>
                                            <div class="filter-style">
                                                <div class="searchBar-single-wrap mb-4">
                                                    <ul
                                                        class="row align-items-center justify-content-between p-0 gx-3 gy-2">
                                                        <li class="col-3">
                                                            <input type="radio" class="btn-check" id="arrival00-06"
                                                                name="arrival">
                                                            <label
                                                                class="btn btn-sm btn-secondary rounded-1 fw-medium px-4 full-width"
                                                                for="arrival00-06">
                                                                <img
                                                                    src="https://s3.amazonaws.com/travel-static-files/images/icons/early-morning.png">
                                                                <span class="d-block">00-06</span>
                                                            </label>
                                                        </li>
                                                        <li class="col-3">
                                                            <input type="radio" class="btn-check" id="arrival06-12"
                                                                name="arrival">
                                                            <label
                                                                class="btn btn-sm btn-secondary rounded-1 fw-medium px-4 full-width"
                                                                for="arrival06-12">
                                                                <img
                                                                    src="https://s3.amazonaws.com/travel-static-files/images/icons/day.png">
                                                                <span class="d-block">06-12</span>
                                                            </label>
                                                        </li>
                                                        <li class="col-3">
                                                            <input type="radio" class="btn-check" id="arrival12-18"
                                                                name="arrival">
                                                            <label
                                                                class="btn btn-sm btn-secondary rounded-1 fw-medium px-4 full-width"
                                                                for="arrival12-18">
                                                                <img
                                                                    src="https://s3.amazonaws.com/travel-static-files/images/icons/evening.png">
                                                                <span class="d-block">12-18</span>
                                                            </label>
                                                        </li>
                                                        <li class="col-3">
                                                            <input type="radio" class="btn-check" id="arrival18-00"
                                                                name="arrival">
                                                            <label
                                                                class="btn btn-sm btn-secondary rounded-1 fw-medium px-4 full-width"
                                                                for="arrival18-00">
                                                                <img
                                                                    src="https://s3.amazonaws.com/travel-static-files/images/icons/night.png">
                                                                <span class="d-block">18-00</span>
                                                            </label>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="pills-traveltimereturn" role="tabpanel"
                                        aria-labelledby="pills-traveltimereturn-tab" tabindex="0">
                                        <div class="widget departure">
                                            <h6 class="widget-title">Departure From Delhi</h6>
                                            <div class="filter-style">
                                                <div class="searchBar-single-wrap mb-4">
                                                    <ul
                                                        class="row align-items-center justify-content-between p-0 gx-3 gy-2">
                                                        <li class="col-3">
                                                            <input type="radio" class="btn-check"
                                                                id="traveltimereturndeparture00-06"
                                                                name="traveltimereturndeparture">
                                                            <label
                                                                class="btn btn-sm btn-secondary rounded-1 fw-medium px-4 full-width"
                                                                for="traveltimereturndeparture00-06">
                                                                <img
                                                                    src="https://s3.amazonaws.com/travel-static-files/images/icons/early-morning.png">
                                                                <span class="d-block">00-06</span>
                                                            </label>
                                                        </li>
                                                        <li class="col-3">
                                                            <input type="radio" class="btn-check"
                                                                id="traveltimereturndeparture06-12"
                                                                name="traveltimereturndeparture">
                                                            <label
                                                                class="btn btn-sm btn-secondary rounded-1 fw-medium px-4 full-width"
                                                                for="traveltimereturndeparture06-12">
                                                                <img
                                                                    src="https://s3.amazonaws.com/travel-static-files/images/icons/day.png">
                                                                <span class="d-block">06-12</span>
                                                            </label>
                                                        </li>
                                                        <li class="col-3">
                                                            <input type="radio" class="btn-check"
                                                                id="traveltimereturndeparture12-18"
                                                                name="traveltimereturndeparture">
                                                            <label
                                                                class="btn btn-sm btn-secondary rounded-1 fw-medium px-4 full-width"
                                                                for="traveltimereturndeparture12-18">
                                                                <img
                                                                    src="https://s3.amazonaws.com/travel-static-files/images/icons/evening.png">
                                                                <span class="d-block">12-18</span>
                                                            </label>
                                                        </li>
                                                        <li class="col-3">
                                                            <input type="radio" class="btn-check"
                                                                id="traveltimereturndeparture18-00"
                                                                name="traveltimereturndeparture">
                                                            <label
                                                                class="btn btn-sm btn-secondary rounded-1 fw-medium px-4 full-width"
                                                                for="traveltimereturndeparture18-00">
                                                                <img
                                                                    src="https://s3.amazonaws.com/travel-static-files/images/icons/night.png">
                                                                <span class="d-block">18-00</span>
                                                            </label>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="widget departure">
                                            <h6 class="widget-title">Arrival at Delhi</h6>
                                            <div class="filter-style">
                                                <div class="searchBar-single-wrap mb-4">
                                                    <ul
                                                        class="row align-items-center justify-content-between p-0 gx-3 gy-2">
                                                        <li class="col-3">
                                                            <input type="radio" class="btn-check"
                                                                id="traveltimereturnarrival00-06"
                                                                name="traveltimereturnarrival">
                                                            <label
                                                                class="btn btn-sm btn-secondary rounded-1 fw-medium px-4 full-width"
                                                                for="traveltimereturnarrival00-06">
                                                                <img
                                                                    src="https://s3.amazonaws.com/travel-static-files/images/icons/early-morning.png">
                                                                <span class="d-block">00-06</span>
                                                            </label>
                                                        </li>
                                                        <li class="col-3">
                                                            <input type="radio" class="btn-check"
                                                                id="traveltimereturnarrival06-12"
                                                                name="traveltimereturnarrival">
                                                            <label
                                                                class="btn btn-sm btn-secondary rounded-1 fw-medium px-4 full-width"
                                                                for="traveltimereturnarrival06-12">
                                                                <img
                                                                    src="https://s3.amazonaws.com/travel-static-files/images/icons/day.png">
                                                                <span class="d-block">06-12</span>
                                                            </label>
                                                        </li>
                                                        <li class="col-3">
                                                            <input type="radio" class="btn-check"
                                                                id="traveltimereturnarrival12-18"
                                                                name="traveltimereturnarrival">
                                                            <label
                                                                class="btn btn-sm btn-secondary rounded-1 fw-medium px-4 full-width"
                                                                for="traveltimereturnarrival12-18">
                                                                <img
                                                                    src="https://s3.amazonaws.com/travel-static-files/images/icons/evening.png">
                                                                <span class="d-block">12-18</span>
                                                            </label>
                                                        </li>
                                                        <li class="col-3">
                                                            <input type="radio" class="btn-check"
                                                                id="traveltimereturnarrival18-00"
                                                                name="traveltimereturnarrival">
                                                            <label
                                                                class="btn btn-sm btn-secondary rounded-1 fw-medium px-4 full-width"
                                                                for="traveltimereturnarrival18-00">
                                                                <img
                                                                    src="https://s3.amazonaws.com/travel-static-files/images/icons/night.png">
                                                                <span class="d-block">18-00</span>
                                                            </label>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>

                            <div class="widget">
                                <h6 class="widget-title">Airlines</h6>
                                <div class="filter-amenities scroll">
                                    <form action="" method="post">
                                        <div class="form-check">
                                            <label>Air India</label>
                                            <input type="checkbox" class="form-check-input" value="">
                                        </div>
                                        <div class="form-check">
                                            <label>AirIndia Express</label>
                                            <input type="checkbox" class="form-check-input" value="">
                                        </div>
                                        <div class="form-check">
                                            <label>Akasa Air</label>
                                            <input type="checkbox" class="form-check-input" value="">
                                        </div>
                                        <div class="form-check">
                                            <label>IndiGo</label>
                                            <input type="checkbox" class="form-check-input" value="">
                                        </div>
                                        <div class="form-check">
                                            <label>Multiple Airline</label>
                                            <input type="checkbox" class="form-check-input" value="">
                                        </div>
                                        <div class="form-check">
                                            <label>SpiceJet</label>
                                            <input type="checkbox" class="form-check-input" value="">
                                        </div>
                                        <div class="form-check">
                                            <label>Vistara</label>
                                            <input type="checkbox" class="form-check-input" value="">
                                        </div>
                                        <div class="form-check">
                                            <label>Air India</label>
                                            <input type="checkbox" class="form-check-input" value="">
                                        </div>
                                        <div class="form-check">
                                            <label>AirIndia Express</label>
                                            <input type="checkbox" class="form-check-input" value="">
                                        </div>
                                        <div class="form-check">
                                            <label>Akasa Air</label>
                                            <input type="checkbox" class="form-check-input" value="">
                                        </div>
                                        <div class="form-check">
                                            <label>IndiGo</label>
                                            <input type="checkbox" class="form-check-input" value="">
                                        </div>
                                        <div class="form-check">
                                            <label>Multiple Airline</label>
                                            <input type="checkbox" class="form-check-input" value="">
                                        </div>
                                        <div class="form-check">
                                            <label>SpiceJet</label>
                                            <input type="checkbox" class="form-check-input" value="">
                                        </div>
                                        <div class="form-check">
                                            <label>Vistara</label>
                                            <input type="checkbox" class="form-check-input" value="">
                                        </div>
                                        <div class="form-check">
                                            <label>Air India</label>
                                            <input type="checkbox" class="form-check-input" value="">
                                        </div>
                                        <div class="form-check">
                                            <label>AirIndia Express</label>
                                            <input type="checkbox" class="form-check-input" value="">
                                        </div>
                                        <div class="form-check">
                                            <label>Akasa Air</label>
                                            <input type="checkbox" class="form-check-input" value="">
                                        </div>
                                        <div class="form-check">
                                            <label>IndiGo</label>
                                            <input type="checkbox" class="form-check-input" value="">
                                        </div>
                                        <div class="form-check">
                                            <label>Multiple Airline</label>
                                            <input type="checkbox" class="form-check-input" value="">
                                        </div>
                                        <div class="form-check">
                                            <label>SpiceJet</label>
                                            <input type="checkbox" class="form-check-input" value="">
                                        </div>
                                        <div class="form-check">
                                            <label>Vistara</label>
                                            <input type="checkbox" class="form-check-input" value="">
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <div class="widget">
                                <h6 class="widget-title">Aircraft</h6>
                                <div class="filter-amenities scroll">
                                    <form action="" method="post">
                                        <div class="form-check">
                                            <label>32W</label>
                                            <input type="checkbox" class="form-check-input" value="">
                                        </div>
                                        <div class="form-check">
                                            <label>7MA</label>
                                            <input type="checkbox" class="form-check-input" value="">
                                        </div>
                                        <div class="form-check">
                                            <label>Airbus A319</label>
                                            <input type="checkbox" class="form-check-input" value="">
                                        </div>
                                        <div class="form-check">
                                            <label>Airbus A320</label>
                                            <input type="checkbox" class="form-check-input" value="">
                                        </div>
                                        <div class="form-check">
                                            <label>Airbus A320-100</label>
                                            <input type="checkbox" class="form-check-input" value="">
                                        </div>
                                        <div class="form-check">
                                            <label>Airbus A320-212</label>
                                            <input type="checkbox" class="form-check-input" value="">
                                        </div>
                                        <div class="form-check">
                                            <label>Airbus A321</label>
                                            <input type="checkbox" class="form-check-input" value="">
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <div class="widget">
                                <h6 class="widget-title">Layover Airports</h6>
                                <div class="filter-amenities scroll">
                                    <form action="" method="post">
                                        <div class="form-check">
                                            <label>Ahmedabad Airport (AMD)</label>
                                            <input type="checkbox" class="form-check-input" value="">
                                        </div>
                                        <div class="form-check">
                                            <label>Sanganeer Airport (JAI)</label>
                                            <input type="checkbox" class="form-check-input" value="">
                                        </div>
                                        <div class="form-check">
                                            <label>Kempegowda International Airport (BLR)</label>
                                            <input type="checkbox" class="form-check-input" value="">
                                        </div>
                                        <div class="form-check">
                                            <label>Sonegaon Airport (NAG)</label>
                                            <input type="checkbox" class="form-check-input" value="">
                                        </div>
                                        <div class="form-check">
                                            <label>Chennai Airport (MAA)</label>
                                            <input type="checkbox" class="form-check-input" value="">
                                        </div>
                                        <div class="form-check">
                                            <label>Trivandrum International Airport (TRV)</label>
                                            <input type="checkbox" class="form-check-input" value="">
                                        </div>
                                        <div class="form-check">
                                            <label>Amausi Airport (LKO)</label>
                                            <input type="checkbox" class="form-check-input" value="">
                                        </div>
                                        <div class="form-check">
                                            <label>Indore Airport (IDR)</label>
                                            <input type="checkbox" class="form-check-input" value="">
                                        </div>
                                        <div class="form-check">
                                            <label>(HSR)</label>
                                            <input type="checkbox" class="form-check-input" value="">
                                        </div>
                                        <div class="form-check">
                                            <label>Rajiv Gandhi International Airport (HYD)</label>
                                            <input type="checkbox" class="form-check-input" value="">
                                        </div>
                                        <div class="form-check">
                                            <label>Dabolim Airport (GOI)</label>
                                            <input type="checkbox" class="form-check-input" value="">
                                        </div>
                                        <div class="form-check">
                                            <label>Raja Sansi Airport (ATQ)</label>
                                            <input type="checkbox" class="form-check-input" value="">
                                        </div>
                                        <div class="form-check">
                                            <label>Netaji Subhas Chandra Airport (CCU)</label>
                                            <input type="checkbox" class="form-check-input" value="">
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <div class="widget border-bottom-0">
                                <h6 class="widget-title">Nearest Airport</h6>

                                <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link active" id="pills-onward-tab" data-bs-toggle="pill"
                                            data-bs-target="#pills-onward" type="button" role="tab"
                                            aria-controls="pills-onward" aria-selected="true">Onward</button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="pills-return-tab" data-bs-toggle="pill"
                                            data-bs-target="#pills-return" type="button" role="tab"
                                            aria-controls="pills-return" aria-selected="false">Return</button>
                                    </li>

                                </ul>
                                <div class="tab-content" id="pills-tabContent">
                                    <div class="tab-pane fade show active" id="pills-onward" role="tabpanel"
                                        aria-labelledby="pills-onward-tab" tabindex="0">
                                        <div class="widget">
                                            <h6 class="widget-title">Departure Airport</h6>
                                            <div class="filter-amenities scroll">
                                                <form action="" method="post">
                                                    <div class="form-check">
                                                        <label>Ahmedabad Airport (AMD)</label>
                                                        <input type="checkbox" class="form-check-input" value="">
                                                    </div>
                                                    <div class="form-check">
                                                        <label>Sanganeer Airport (JAI)</label>
                                                        <input type="checkbox" class="form-check-input" value="">
                                                    </div>
                                                    <div class="form-check">
                                                        <label>Kempegowda International Airport (BLR)</label>
                                                        <input type="checkbox" class="form-check-input" value="">
                                                    </div>
                                                    <div class="form-check">
                                                        <label>Sonegaon Airport (NAG)</label>
                                                        <input type="checkbox" class="form-check-input" value="">
                                                    </div>

                                                </form>
                                            </div>
                                        </div>
                                        <div class="widget">
                                            <h6 class="widget-title">Arrival Airport</h6>
                                            <div class="filter-amenities scroll">
                                                <form action="" method="post">
                                                    <div class="form-check">
                                                        <label>Ahmedabad Airport (AMD)</label>
                                                        <input type="checkbox" class="form-check-input" value="">
                                                    </div>
                                                    <div class="form-check">
                                                        <label>Sanganeer Airport (JAI)</label>
                                                        <input type="checkbox" class="form-check-input" value="">
                                                    </div>
                                                    <div class="form-check">
                                                        <label>Kempegowda International Airport (BLR)</label>
                                                        <input type="checkbox" class="form-check-input" value="">
                                                    </div>
                                                    <div class="form-check">
                                                        <label>Sonegaon Airport (NAG)</label>
                                                        <input type="checkbox" class="form-check-input" value="">
                                                    </div>
                                                    <div class="form-check">
                                                        <label>Chennai Airport (MAA)</label>
                                                        <input type="checkbox" class="form-check-input" value="">
                                                    </div>
                                                    <div class="form-check">
                                                        <label>Trivandrum International Airport (TRV)</label>
                                                        <input type="checkbox" class="form-check-input" value="">
                                                    </div>

                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="pills-return" role="tabpanel"
                                        aria-labelledby="pills-return-tab" tabindex="0">
                                        <div class="widget">
                                            <h6 class="widget-title">Departure Airport</h6>
                                            <div class="filter-amenities scroll">
                                                <form action="" method="post">
                                                    <div class="form-check">
                                                        <label>Ahmedabad Airport (AMD)</label>
                                                        <input type="checkbox" class="form-check-input" value="">
                                                    </div>
                                                    <div class="form-check">
                                                        <label>Sanganeer Airport (JAI)</label>
                                                        <input type="checkbox" class="form-check-input" value="">
                                                    </div>
                                                    <div class="form-check">
                                                        <label>Kempegowda International Airport (BLR)</label>
                                                        <input type="checkbox" class="form-check-input" value="">
                                                    </div>
                                                    <div class="form-check">
                                                        <label>Sonegaon Airport (NAG)</label>
                                                        <input type="checkbox" class="form-check-input" value="">
                                                    </div>

                                                </form>
                                            </div>
                                        </div>
                                        <div class="widget">
                                            <h6 class="widget-title">Arrival Airport</h6>
                                            <div class="filter-amenities scroll">
                                                <form action="" method="post">
                                                    <div class="form-check">
                                                        <label>Ahmedabad Airport (AMD)</label>
                                                        <input type="checkbox" class="form-check-input"
                                                            value="">
                                                    </div>
                                                    <div class="form-check">
                                                        <label>Sanganeer Airport (JAI)</label>
                                                        <input type="checkbox" class="form-check-input"
                                                            value="">
                                                    </div>
                                                    <div class="form-check">
                                                        <label>Kempegowda International Airport (BLR)</label>
                                                        <input type="checkbox" class="form-check-input"
                                                            value="">
                                                    </div>
                                                    <div class="form-check">
                                                        <label>Sonegaon Airport (NAG)</label>
                                                        <input type="checkbox" class="form-check-input"
                                                            value="">
                                                    </div>
                                                    <div class="form-check">
                                                        <label>Chennai Airport (MAA)</label>
                                                        <input type="checkbox" class="form-check-input"
                                                            value="">
                                                    </div>
                                                    <div class="form-check">
                                                        <label>Trivandrum International Airport (TRV)</label>
                                                        <input type="checkbox" class="form-check-input"
                                                            value="">
                                                    </div>

                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>

                        </div>
                    </div>

                </div>

                <div class="col-lg-9">
                    <div class="flexi_booking_date mb-4">

                        <div class="flexi_booking_date_item">
                            <div class="upper-row">
                                <div class="top-f-col"> <img class="img-responsive"
                                        src="https://www.btres.com/images/flex-date-icon.jpg"> </div>
                                <div class="top-return-col"><span class="return">Return</span>05 Apr (Fri)</div>
                                <div class="top-return-col"><span class="return">Return</span>06 Apr (Sat)</div>
                                <div class="top-return-col"><span class="return">Return</span>07 Apr (Sun)</div>
                                <div class="top-return-col"><span class="return">Return</span>08 Apr (Mon)</div>
                                <div class="top-return-col"><span class="return">Return</span>09 Apr (Tue)</div>
                                <div class="top-return-col"><span class="return">Return</span>10 Apr (Wed)</div>
                                <div class="top-return-col"><span class="return">Return</span>11 Apr (Thu)</div>
                            </div>

                            <div class="left-row d-flex">

                                <div class="d-flex flex-column">
                                    <div class="row-f-date">
                                        <span class="depart-date">Depart</span> 31 Mar (Sun)
                                    </div>
                                    <div class="row-f-date">
                                        <span class="depart-date">Depart</span> 31 Mar (Sun)
                                    </div>
                                    <div class="row-f-date">
                                        <span class="depart-date">Depart</span> 31 Mar (Sun)
                                    </div>
                                    <div class="row-f-date">
                                        <span class="depart-date">Depart</span> 31 Mar (Sun)
                                    </div>
                                    <div class="row-f-date">
                                        <span class="depart-date">Depart</span> 31 Mar (Sun)
                                    </div>

                                </div>

                                <div class="d-flex flex-column">
                                    <div>
                                        <div class="fare-box">
                                            <div class="flight-col-one" title="">
                                                <span class="fl-logo"></span>
                                                <span class="flight-fare"> Not Available</span>
                                            </div>
                                        </div>
                                        <div class="fare-box">
                                            <div class="flight-col-one" title="">
                                                <span class="fl-logo"></span>
                                                <span class="flight-fare"> Not Available</span>
                                            </div>
                                        </div>
                                        <div class="fare-box">
                                            <div class="flight-col-one" title="">
                                                <span class="fl-logo"></span>
                                                <span class="flight-fare"> Not Available</span>
                                            </div>
                                        </div>
                                        <div class="fare-box">
                                            <div class="flight-col-one" title="">
                                                <span class="fl-logo"></span>
                                                <span class="flight-fare"> Not Available</span>
                                            </div>
                                        </div>
                                        <div class="fare-box">
                                            <div class="flight-col-one" title="">
                                                <span class="fl-logo"></span>
                                                <span class="flight-fare"> Not Available</span>
                                            </div>
                                        </div>
                                        <div class="fare-box">
                                            <div class="flight-col-one" title="">
                                                <span class="fl-logo"></span>
                                                <span class="flight-fare"> Not Available</span>
                                            </div>
                                        </div>
                                        <div class="fare-box">
                                            <div class="flight-col-one" title="">
                                                <span class="fl-logo"></span>
                                                <span class="flight-fare"> Not Available</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="fare-box">
                                            <div class="flight-col-one" title="">
                                                <span class="fl-logo"></span>
                                                <span class="flight-fare"> Not Available</span>
                                            </div>
                                        </div>
                                        <div class="fare-box">
                                            <div class="flight-col-one" title="">
                                                <span class="fl-logo"></span>
                                                <span class="flight-fare"> Not Available</span>
                                            </div>
                                        </div>
                                        <div class="fare-box">
                                            <div class="flight-col-one" title="">
                                                <span class="fl-logo"></span>
                                                <span class="flight-fare"> Not Available</span>
                                            </div>
                                        </div>
                                        <div class="fare-box">
                                            <div class="flight-col-one" title="">
                                                <span class="fl-logo"></span>
                                                <span class="flight-fare"> Not Available</span>
                                            </div>
                                        </div>
                                        <div class="fare-box">
                                            <div class="flight-col-one" title="">
                                                <span class="fl-logo"></span>
                                                <span class="flight-fare"> Not Available</span>
                                            </div>
                                        </div>
                                        <div class="fare-box">
                                            <div class="flight-col-one" title="">
                                                <span class="fl-logo"></span>
                                                <span class="flight-fare"> Not Available</span>
                                            </div>
                                        </div>
                                        <div class="fare-box">
                                            <div class="flight-col-one" title="">
                                                <span class="fl-logo"></span>
                                                <span class="flight-fare"> Not Available</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="fare-box">
                                            <div class="flight-col-one" title="">
                                                <span class="fl-logo"></span>
                                                <span class="flight-fare"> Not Available</span>
                                            </div>
                                        </div>
                                        <div class="fare-box">
                                            <div class="flight-col-one" title="">
                                                <span class="fl-logo"></span>
                                                <span class="flight-fare"> Not Available</span>
                                            </div>
                                        </div>
                                        <div class="fare-box">
                                            <div class="flight-col-one" title="">
                                                <span class="fl-logo"></span>
                                                <span class="flight-fare"> Not Available</span>
                                            </div>
                                        </div>
                                        <div class="fare-box">
                                            <div class="flight-col-one" title="">
                                                <span class="fl-logo"></span>
                                                <span class="flight-fare"> Not Available</span>
                                            </div>
                                        </div>
                                        <div class="fare-box">
                                            <div class="flight-col-one" title="">
                                                <span class="fl-logo"></span>
                                                <span class="flight-fare"> Not Available</span>
                                            </div>
                                        </div>
                                        <div class="fare-box">
                                            <div class="flight-col-one" title="">
                                                <span class="fl-logo"></span>
                                                <span class="flight-fare"> Not Available</span>
                                            </div>
                                        </div>
                                        <div class="fare-box">
                                            <div class="flight-col-one" title="">
                                                <span class="fl-logo"></span>
                                                <span class="flight-fare"> Not Available</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="fare-box">
                                            <div class="flight-col-one" title="">
                                                <span class="fl-logo"></span>
                                                <span class="flight-fare"> Not Available</span>
                                            </div>
                                        </div>
                                        <div class="fare-box">
                                            <div class="flight-col-one" title="">
                                                <span class="fl-logo"></span>
                                                <span class="flight-fare"> Not Available</span>
                                            </div>
                                        </div>
                                        <div class="fare-box">
                                            <div class="flight-col-one" title="">
                                                <span class="fl-logo"></span>
                                                <span class="flight-fare"> Not Available</span>
                                            </div>
                                        </div>
                                        <div class="fare-box">
                                            <div class="flight-col-one" title="">
                                                <span class="fl-logo"></span>
                                                <span class="flight-fare"> Not Available</span>
                                            </div>
                                        </div>
                                        <div class="fare-box">
                                            <div class="flight-col-one" title="">
                                                <span class="fl-logo"></span>
                                                <span class="flight-fare"> Not Available</span>
                                            </div>
                                        </div>
                                        <div class="fare-box">
                                            <div class="flight-col-one" title="">
                                                <span class="fl-logo"></span>
                                                <span class="flight-fare"> Not Available</span>
                                            </div>
                                        </div>
                                        <div class="fare-box">
                                            <div class="flight-col-one" title="">
                                                <span class="fl-logo"></span>
                                                <span class="flight-fare"> Not Available</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="fare-box" title="">
                                            <div class="flight-col-one" title="">
                                                <span class="fl-logo">
                                                    <img alt=""
                                                        src="https://www.btres.com/Images/AirlineImg/SV.gif"
                                                        title="Saudi Arabian">
                                                </span>
                                                <span class="flight-fare">
                                                    £913.29
                                                </span>
                                            </div>
                                        </div>
                                        <div class="fare-box" title="">
                                            <div class="flight-col-one" title="">
                                                <span class="fl-logo">
                                                    <img alt=""
                                                        src="https://www.btres.com/Images/AirlineImg/SV.gif"
                                                        title="Saudi Arabian">
                                                </span>
                                                <span class="flight-fare">
                                                    £913.29
                                                </span>
                                            </div>
                                        </div>
                                        <div class="fare-box" title="">
                                            <div class="flight-col-one" title="">
                                                <span class="fl-logo">
                                                    <img alt=""
                                                        src="https://www.btres.com/Images/AirlineImg/SV.gif"
                                                        title="Saudi Arabian">
                                                </span>
                                                <span class="flight-fare">
                                                    £913.29
                                                </span>
                                            </div>
                                        </div>
                                        <div class="fare-box" title="">
                                            <div class="flight-col-one" title="">
                                                <span class="fl-logo">
                                                    <img alt=""
                                                        src="https://www.btres.com/Images/AirlineImg/SV.gif"
                                                        title="Saudi Arabian">
                                                </span>
                                                <span class="flight-fare">
                                                    £913.29
                                                </span>
                                            </div>
                                        </div>
                                        <div class="fare-box" title="">
                                            <div class="flight-col-one" title="">
                                                <span class="fl-logo">
                                                    <img alt=""
                                                        src="https://www.btres.com/Images/AirlineImg/SV.gif"
                                                        title="Saudi Arabian">
                                                </span>
                                                <span class="flight-fare">
                                                    £913.29
                                                </span>
                                            </div>
                                        </div>
                                        <div class="fare-box" title="">
                                            <div class="flight-col-one" title="">
                                                <span class="fl-logo">
                                                    <img alt=""
                                                        src="https://www.btres.com/Images/AirlineImg/SV.gif"
                                                        title="Saudi Arabian">
                                                </span>
                                                <span class="flight-fare">
                                                    £913.29
                                                </span>
                                            </div>
                                        </div>
                                        <div class="fare-box" title="">
                                            <div class="flight-col-one" title="">
                                                <span class="fl-logo">
                                                    <img alt=""
                                                        src="https://www.btres.com/Images/AirlineImg/SV.gif"
                                                        title="Saudi Arabian">
                                                </span>
                                                <span class="flight-fare">
                                                    £913.29
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <!-- <div class="left-row">
                                    <div class="row-f-date">
                                        <span class="depart-date">Depart</span> 01 Apr (Mon)
                                    </div>
                                    <div class="fare-box" title="">
                                        <div class="flight-col-one" title="">
                                            <span class="fl-logo"></span>
                                            <span class="flight-fare"> Not Available</span>
                                        </div>
                                    </div>
                                    <div class="fare-box" title="">
                                        <div class="flight-col-one" title="">
                                            <span class="fl-logo"></span>
                                            <span class="flight-fare"> Not Available</span>
                                        </div>
                                    </div>
                                    <div class="fare-box" title="">
                                        <div class="flight-col-one" title="">
                                            <span class="fl-logo"></span>
                                            <span class="flight-fare"> Not Available</span>
                                        </div>
                                    </div>
                                    <div class="fare-box" title="">
                                        <div class="flight-col-one" title="">
                                            <span class="fl-logo"></span>
                                            <span class="flight-fare"> Not Available</span>
                                        </div>
                                    </div>
                                    <div class="fare-box" title="">
                                        <div class="flight-col-one" title="">
                                            <span class="fl-logo"></span>
                                            <span class="flight-fare"> Not Available</span>
                                        </div>
                                    </div>
                                    <div class="fare-box" title="">
                                        <div class="flight-col-one" title="">
                                            <span class="fl-logo"></span>
                                            <span class="flight-fare"> Not Available</span>
                                        </div>
                                    </div>
                                    <div class="fare-box" title="">
                                        <div class="flight-col-one" title="">
                                            <span class="fl-logo"></span>
                                            <span class="flight-fare"> Not Available</span>
                                        </div>
                                    </div>

                                </div>
                                <div class="left-row">
                                    <div class="row-f-date">
                                        <span class="depart-date">Depart</span> 02 Apr (Tue)
                                    </div>
                                    <div class="fare-box" title="">
                                        <div class="flight-col-one" title="">
                                            <span class="fl-logo"></span>
                                            <span class="flight-fare"> Not Available</span>
                                        </div>
                                    </div>
                                    <div class="fare-box" title="">
                                        <div class="flight-col-one" title="">
                                            <span class="fl-logo"></span>
                                            <span class="flight-fare"> Not Available</span>
                                        </div>
                                    </div>
                                    <div class="fare-box" title="">
                                        <div class="flight-col-one" title="">
                                            <span class="fl-logo"></span>
                                            <span class="flight-fare"> Not Available</span>
                                        </div>
                                    </div>
                                    <div class="fare-box" title="">
                                        <div class="flight-col-one" title="">
                                            <span class="fl-logo"></span>
                                            <span class="flight-fare"> Not Available</span>
                                        </div>
                                    </div>
                                    <div class="fare-box" title="">
                                        <div class="flight-col-one" title="">
                                            <span class="fl-logo"></span>
                                            <span class="flight-fare"> Not Available</span>
                                        </div>
                                    </div>
                                    <div class="fare-box" title="">
                                        <div class="flight-col-one" title="">
                                            <span class="fl-logo"></span>
                                            <span class="flight-fare"> Not Available</span>
                                        </div>
                                    </div>
                                    <div class="fare-box" title="">
                                        <div class="flight-col-one" title="">
                                            <span class="fl-logo"></span>
                                            <span class="flight-fare"> Not Available</span>
                                        </div>
                                    </div>

                                </div>
                                <div class="left-row">
                                    <div class="row-f-date"> <span class="depart-date">Depart</span> 03 Apr (Wed)</div>
                                    <div class="fare-box" title="">
                                        <div class="flight-col-one" title="">
                                            <span class="fl-logo">
                                                <img alt="" src="https://www.btres.com/Images/AirlineImg/SV.gif" title="Saudi Arabian">
                                            </span>
                                            <span class="flight-fare">
                                                £913.29
                                            </span>
                                        </div>
                                    </div>
                                    <div class="fare-box" title="">
                                        <div class="flight-col-one" title="">
                                            <span class="fl-logo">
                                                <img alt="" src="https://www.btres.com/Images/AirlineImg/ET.gif" title="Ethiopian Airways">
                                            </span>
                                            <span class="flight-fare">
                                                £771.69


                                            </span>
                                        </div>
                                    </div>
                                    <div class="fare-box" title="">
                                        <div class="flight-col-one" title="">
                                            <span class="fl-logo">
                                                <img alt="" src="https://www.btres.com/Images/AirlineImg/SV.gif" title="Saudi Arabian">
                                            </span>
                                            <span class="flight-fare">
                                                £867.29


                                            </span>
                                        </div>
                                    </div>
                                    <div class="fare-box" title="">
                                        <div class="flight-col-one" title="">
                                            <span class="fl-logo">
                                                <img alt="" src="https://www.btres.com/Images/AirlineImg/SV.gif" title="Saudi Arabian">
                                            </span>
                                            <span class="flight-fare">
                                                £867.29


                                            </span>
                                        </div>
                                    </div>
                                    <div class="fare-box" title="">
                                        <div class="flight-col-one" title="">
                                            <span class="fl-logo">
                                                <img alt="" src="https://www.btres.com/Images/AirlineImg/KL1.jpg" title="KLM">
                                            </span>
                                            <span class="flight-fare">
                                                £756.69


                                            </span>
                                        </div>
                                    </div>
                                    <div class="fare-box" title="">
                                        <div class="flight-col-one" title="">
                                            <span class="fl-logo">
                                                <img alt="" src="https://www.btres.com/Images/AirlineImg/ET.gif" title="Ethiopian Airways">
                                            </span>
                                            <span class="flight-fare">
                                                £771.69


                                            </span>
                                        </div>
                                    </div>
                                    <div class="fare-box" title="">
                                        <div class="flight-col-one" title="">
                                            <span class="fl-logo">
                                                <img alt="" src="https://www.btres.com/Images/AirlineImg/LH1.jpg" title="Lufthansa">
                                            </span>
                                            <span class="flight-fare">
                                                £789.59


                                            </span>
                                        </div>
                                    </div>

                                </div>
                                <div class="left-row">
                                    <div class="row-f-date"> <span class="depart-date">Depart</span> 04 Apr (Thu)</div>
                                    <div class="fare-box" title="">
                                        <div class="flight-col-one" title="">
                                            <span class="fl-logo">
                                                <img alt="" src="https://www.btres.com/Images/AirlineImg/SV.gif" title="Saudi Arabian">
                                            </span>
                                            <span class="flight-fare">
                                                £913.29


                                            </span>
                                        </div>
                                    </div>
                                    <div class="fare-box" title="">
                                        <div class="flight-col-one" title="">
                                            <span class="fl-logo">
                                                <img alt="" src="https://www.btres.com/Images/AirlineImg/SV.gif" title="Saudi Arabian">
                                            </span>
                                            <span class="flight-fare">
                                                £794.29


                                            </span>
                                        </div>
                                    </div>
                                    <div class="fare-box" title="">
                                        <div class="flight-col-one" title="">
                                            <span class="fl-logo">
                                                <img alt="" src="https://www.btres.com/Images/AirlineImg/SV.gif" title="Saudi Arabian">
                                            </span>
                                            <span class="flight-fare">
                                                £867.29


                                            </span>
                                        </div>
                                    </div>
                                    <div class="fare-box" title="">
                                        <div class="flight-col-one" title="">
                                            <span class="fl-logo">
                                                <img alt="" src="https://www.btres.com/Images/AirlineImg/SV.gif" title="Saudi Arabian">
                                            </span>
                                            <span class="flight-fare">
                                                £867.29


                                            </span>
                                        </div>
                                    </div>
                                    <div class="fare-box" title="">
                                        <div class="flight-col-one" title="">
                                            <span class="fl-logo">
                                                <img alt="" src="https://www.btres.com/Images/AirlineImg/QR2.jpg" title="Qatar Airways">
                                            </span>
                                            <span class="flight-fare">
                                                £1263.49


                                            </span>
                                        </div>
                                    </div>
                                    <div class="fare-box" title="">
                                        <div class="flight-col-one" title="">
                                            <span class="fl-logo">
                                                <img alt="" src="https://www.btres.com/Images/AirlineImg/J2.gif" title="Azerbaijan Air">
                                            </span>
                                            <span class="flight-fare">
                                                £2674.49


                                            </span>
                                        </div>
                                    </div>
                                    <div class="fare-box" title="">
                                        <div class="flight-col-one" title="">
                                            <span class="fl-logo">
                                                <img alt="" src="https://www.btres.com/Images/AirlineImg/KC.gif" title="Air Astana">
                                            </span>
                                            <span class="flight-fare">
                                                £826.09


                                            </span>
                                        </div>
                                    </div>

                                </div>
                                <div class="left-row">
                                    <div class="row-f-date"> <span class="depart-date">Depart</span> 05 Apr (Fri)</div>
                                    <div class="fare-box" title="">
                                        <div class="flight-col-one" title="">
                                            <span class="fl-logo"></span>
                                            <span class="flight-fare"> Not Available</span>
                                        </div>
                                    </div>
                                    <div class="fare-box" title="">
                                        <div class="flight-col-one" title="">
                                            <span class="fl-logo">
                                                <img alt="" src="https://www.btres.com/Images/AirlineImg/ET.gif" title="Ethiopian Airways">
                                            </span>
                                            <span class="flight-fare">
                                                £816.69


                                            </span>
                                        </div>
                                    </div>
                                    <div class="fare-box" title="">
                                        <div class="flight-col-one" title="">
                                            <span class="fl-logo">
                                                <img alt="" src="https://www.btres.com/Images/AirlineImg/ET.gif" title="Ethiopian Airways">
                                            </span>
                                            <span class="flight-fare">
                                                £871.69


                                            </span>
                                        </div>
                                    </div>
                                    <div class="fare-box" title="">
                                        <div class="flight-col-one" title="">
                                            <span class="fl-logo">
                                                <img alt="" src="https://www.btres.com/Images/AirlineImg/ET.gif" title="Ethiopian Airways">
                                            </span>
                                            <span class="flight-fare">
                                                £959.69


                                            </span>
                                        </div>
                                    </div>
                                    <div class="fare-box" title="">
                                        <div class="flight-col-one" title="">
                                            <span class="fl-logo">
                                                <img alt="" src="https://www.btres.com/Images/AirlineImg/KL1.jpg" title="KLM">
                                            </span>
                                            <span class="flight-fare">
                                                £776.69


                                            </span>
                                        </div>
                                    </div>
                                    <div class="fare-box" title="">
                                        <div class="flight-col-one" title="">
                                            <span class="fl-logo">
                                                <img alt="" src="https://www.btres.com/Images/AirlineImg/ET.gif" title="Ethiopian Airways">
                                            </span>
                                            <span class="flight-fare">
                                                £766.69


                                            </span>
                                        </div>
                                    </div>
                                    <div class="fare-box" title="">
                                        <div class="flight-col-one" title="">
                                            <span class="fl-logo">
                                                <img alt="" src="https://www.btres.com/Images/AirlineImg/LX1.jpg" title="Swiss Airlines">
                                            </span>
                                            <span class="flight-fare">
                                                £781.79


                                            </span>
                                        </div>
                                    </div>

                                </div>
                                <div class="left-row">
                                    <div class="row-f-date"> <span class="depart-date">Depart</span> 06 Apr (Sat)</div>
                                    <div class="fare-box" title="">
                                        <div class="flight-col-one" title="">
                                            <span class="fl-logo"></span>
                                            <span class="flight-fare"> Not Available</span>
                                        </div>
                                    </div>
                                    <div class="fare-box" title="">
                                        <div class="flight-col-one" title="">
                                            <span class="fl-logo"></span>
                                            <span class="flight-fare"> Not Available</span>
                                        </div>
                                    </div>
                                    <div class="fare-box" title="">
                                        <div class="flight-col-one" title="">
                                            <span class="fl-logo">
                                                <img alt="" src="https://www.btres.com/Images/AirlineImg/SV.gif" title="Saudi Arabian">
                                            </span>
                                            <span class="flight-fare">
                                                £835.29


                                            </span>
                                        </div>
                                    </div>
                                    <div class="fare-box" title="">
                                        <div class="flight-col-one" title="">
                                            <span class="fl-logo">
                                                <img alt="" src="https://www.btres.com/Images/AirlineImg/SV.gif" title="Saudi Arabian">
                                            </span>
                                            <span class="flight-fare">
                                                £835.29


                                            </span>
                                        </div>
                                    </div>
                                    <div class="fare-box" title="">
                                        <div class="flight-col-one" title="">
                                            <span class="fl-logo">
                                                <img alt="" src="https://www.btres.com/Images/AirlineImg/QR2.jpg" title="Qatar Airways">
                                            </span>
                                            <span class="flight-fare">
                                                £1185.49
                                            </span>
                                        </div>
                                    </div>
                                    <div class="fare-box" title="">
                                        <div class="flight-col-one" title="">
                                            <span class="fl-logo">
                                                <img alt="" src="https://www.btres.com/Images/AirlineImg/LX1.jpg" title="Swiss Airlines">
                                            </span>
                                            <span class="flight-fare">
                                                £781.79
                                            </span>
                                        </div>
                                    </div>
                                    <div class="fare-box" title="">
                                        <div class="flight-col-one" title="">
                                            <span class="fl-logo">
                                                <img alt="" src="#" title="Swiss Airlines">
                                            </span>
                                            <span class="flight-fare">
                                                £781.79
                                            </span>
                                        </div>
                                    </div>

                                </div> -->
                    </div>

                    <div class="clearfix"></div>

                    <div class="row">
                        <div class="col-lg-12">

                            <div class="row align-items-center g-4 mt-2">

                                <div class="col-xl-12 col-lg-12 col-md-12 mx-auto">
                                    <div class="flights-accordion">
                                        <div class="flights-list-item bg-white rounded-3 p-3">
                                            <div class="row align-items-center">

                                                <div class="col-lg-9 col-md-9">
                                                    <div class="col-xl-12 col-lg-12 col-md-12">
                                                        <div class="d-flex align-items-center mb-2">
                                                            <span
                                                                class="label bg-light-primary text-primary me-2">Departure</span>
                                                            <span class="text-muted text-sm">Fri 05 April 2024</span>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-12 col-md-12">
                                                        <div class="row gx-lg-5 gx-3 gy-4 align-items-center">

                                                            <div class="col-sm-auto">
                                                                <div
                                                                    class="d-flex align-items-center justify-content-start">
                                                                    <div class="d-start fl-pic">
                                                                        <img class="img-fluid"
                                                                            src="https://cms.brightsun.co.uk/images/Airlineimg/J2.gif"
                                                                            width="45" alt="image">
                                                                    </div>
                                                                    <div class="d-end fl-title ps-2">
                                                                        <div class="text-dark fw-medium">Azerbaijan Air
                                                                        </div>
                                                                        <div class="text-sm text-muted">Economy</div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="col">
                                                                <div class="row gx-3 align-items-center">
                                                                    <div class="col-auto">
                                                                        <div class="text-dark fw-bold">11:25</div>
                                                                        <div class="text-muted text-sm fw-medium">LGW
                                                                        </div>
                                                                    </div>

                                                                    <div class="col text-center">
                                                                        <div class="flightLine departure">
                                                                            <span><i class="bx bxs-plane-alt"></i></span>
                                                                            <div></div>
                                                                            <div></div>
                                                                        </div>
                                                                        <div class="text-muted text-sm fw-medium mt-3">
                                                                            1Stop</div>
                                                                    </div>

                                                                    <div class="col-auto">
                                                                        <div class="text-dark fw-bold">01:10</div>
                                                                        <div class="text-muted text-sm fw-medium">DXB
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="col-md-auto">
                                                                <div class="text-dark fw-medium">10hr 45min</div>
                                                                <div class="text-muted text-sm fw-medium">1 Stop</div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-xl-12 col-lg-12 col-md-12 mt-4">
                                                        <div class="d-flex align-items-center mb-2">
                                                            <span
                                                                class="label bg-light-primary text-primary me-2">Return</span>
                                                            <span class="text-muted text-sm">Fri 12 April 2024</span>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-12 col-md-12">
                                                        <div class="row gx-lg-5 gx-3 gy-4 align-items-center">

                                                            <div class="col-sm-auto">
                                                                <div
                                                                    class="d-flex align-items-center justify-content-start">
                                                                    <div class="d-start fl-pic">
                                                                        <img class="img-fluid"
                                                                            src="https://cms.brightsun.co.uk/images/Airlineimg/J2.gif"
                                                                            width="45" alt="image">
                                                                    </div>
                                                                    <div class="d-end fl-title ps-2">
                                                                        <div class="text-dark fw-medium">Azerbaijan Air
                                                                        </div>
                                                                        <div class="text-sm text-muted">Economy</div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="col">
                                                                <div class="row gx-3 align-items-center">
                                                                    <div class="col-auto">
                                                                        <div class="text-dark fw-bold">11:25</div>
                                                                        <div class="text-muted text-sm fw-medium">LGW
                                                                        </div>
                                                                    </div>

                                                                    <div class="col text-center">
                                                                        <div class="flightLine departure">
                                                                            <span><i class="bx bxs-plane-alt"></i></span>
                                                                            <div></div>
                                                                            <div></div>
                                                                        </div>
                                                                        <div class="text-muted text-sm fw-medium mt-3">
                                                                            1Stop</div>
                                                                    </div>

                                                                    <div class="col-auto">
                                                                        <div class="text-dark fw-bold">01:10</div>
                                                                        <div class="text-muted text-sm fw-medium">DXB
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="col-md-auto">
                                                                <div class="text-dark fw-medium">10hr 45min</div>
                                                                <div class="text-muted text-sm fw-medium">1 Stop</div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-lg-3 col-md-3">
                                                    <div class="d-flex items-center h-100 justify-content-center">
                                                        <div class="d-lg-block d-none border br-dashed me-4"></div>
                                                        <div class="text-center">

                                                            <div class="">
                                                                <div class="text-dark fs-3 fw-bold lh-base">£ 386.57</div>
                                                            </div>

                                                            <div class="flight-button-wrap">
                                                                <a href="#"
                                                                    class="btn btn-primary btn-md fw-medium full-width">
                                                                    Book Now
                                                                </a>
                                                                <a href="javascript:void(0);"
                                                                    class="fw-medium full-width" data-bs-toggle="modal"
                                                                    data-bs-target="#flight-details">
                                                                    Flight Details
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <div class="pagination-outer text-center">
                                    <ul class="paginations">
                                        <li><a href="#"><span class="flaticon-left-arrow-2"></span></a></li>
                                        <li class="active"><a href="#">01</a></li>
                                        <li><a href="#">02</a></li>
                                        <li><a href="#">03</a></li>
                                        <li>...</li>
                                        <li><a href="#">10</a></li>
                                        <li><a href="#"><span class="flaticon-next-2"></span></a></li>
                                    </ul>
                                </div>

                            </div>

                        </div>

                    </div>
                </div>
            </div>

        </div>
    </section>

    <div class="modal modal-lg fade" id="flight-details" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title fs-6">Your Flight To London</h4>
                    <a href="#" class="text-muted fs-4" data-bs-dismiss="modal" aria-label="Close"><i class="bx bx-x"></i></a>
                </div>
                <div class="modal-body px-4 py-4 px-xl-5 px-lg-5">
    
                    <div class="flight-details pr slide-down ovf-hidden full-width full-details">
    
                        <ul class="nav nav-pills mb-4 align-items-center gap-1" id="pills-tab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="pills-modaltab1-tab" data-bs-toggle="pill" data-bs-target="#pills-modaltab1" type="button" role="tab" aria-controls="pills-modaltab1" aria-selected="true">Flight Details
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="pills-modaltab2-tab" data-bs-toggle="pill" data-bs-target="#pills-modaltab2" type="button" role="tab" aria-controls="pills-modaltab2" aria-selected="false">Fare Summary
                                </button>
                            </li>
                        </ul>
                        <div class="details">
                            <div class="contents white-bg ">
                                <div class="pr container">
                                    <div class="tab-content scroll-v" id="pills-tabContent">
                                        <div class="tab-pane fade show active" id="pills-modaltab1" role="tabpanel" aria-labelledby="pills-modaltab1-tab">
                                            <div class="schedule">
                                                <div class="airline-det fs-13 flex">
                                                    <div class=" clearfix"><span class=""><span class="airline-logo"><img src="https://cms.brightsun.co.uk/images/Airlineimg/J2.gif" class="img-fluid" alt="..."></span></span></div>
                                                    <div class="airline text-left">
                                                        <div class="airline-text full-width mb-2">
                                                            <span class="i-b name fs-13 ellipsis pull-left" title="SpiceJet">Azerbaijan Air</span>
                                                            <span class="ellipsis font-lightestgrey fs-12 i-b air-className v-aligm-m" title="Economy"> (Economy)</span>
                                                        </div>
                                                        <div class="airline-sub fs-10 font-lightgrey i-b ellipsis full pull-left"><span>108</span></div>
                                                    </div>
                                                    <div class="amenties text-right fs-13">
                                                        <div class="amenety font-lightgrey i-b meal">
                                                            <div class="tipsy">
                                                                <img src="/flight-assets/images/icons/hotel-detail-4.png" class="img-fluid" alt="..." width="15px">
                                                                <div class="text-center tipsy-content fs-10 bottom bottom-center">
                                                                    <p class="content">Paid Meal</p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="amenety font-lightgrey i-b wifi disabled">
                                                            <div class="tipsy">
                                                                <img src="/flight-assets/images/icons/hotel-detail-2.png" class="img-fluid" alt="..." width="15px">
                                                                <div class="text-center tipsy-content fs-10 bottom bottom-center">
                                                                    <p class="content"></p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="amenety font-lightgrey i-b seat disabled">
                                                            <div class="tipsy"><img src="/flight-assets/images/flight/seat.png" class="img-fluid" alt="..." width="15px">
                                                                <div class="text-center tipsy-content fs-10 bottom bottom-center">
                                                                    <p class="content"></p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="amenety font-lightgrey i-b power disabled">
                                                            <div class="tipsy"><img src="/flight-assets/images/flight/supply.png" class="img-fluid" alt="..." width="15px">
                                                                <div class="text-center tipsy-content fs-10 bottom bottom-right">
                                                                    <p class="content"></p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="amenety font-lightgrey i-b entTyp disabled">
                                                            <div class="tipsy"><img src="/flight-assets/images/flight/play.png" class="img-fluid" alt="..." width="15px">
                                                                <div class="text-center tipsy-content fs-10 bottom bottom-right">
                                                                    <p class="content"></p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="text-center full-width schedule-det clearfix">
                                                    <div class="pr-18 depart-det city pull-left text-left">
                                                        <div class="mb-2 fs-13 no-wrap ellipsis" title="London (LGW)">London (LGW)</div>
                                                        <div class="bold fs-16 mb-2">11:25</div>
                                                        <div class="bold fs-12 mb-5">Fri 05 April 2024</div>
                                                        <div class="font-lightestgrey fs-12 ellipsis" title="London Gatwick Arpt"><span>London Gatwick Arpt</span></div>
                                                    </div>
                                                    <div class="duration-stop pull-left text-center clearfix pr"><span class="fs-12 i-b mb-14 no-wrap"><i class="bx bx-time align-middle me-1"></i><span class="fs-12 du text-left mb-14">21hr 30min </span></span>
                                                        <div class="bdr-btm-grey full-width pull-left pr"><i class="abs white-bg transport-icon abs font-lightestgrey bx bxs-plane-alt"></i></div>
                                                        <div class="fs-12 du mt-10 no-wrap"><span class="">Direct</span></div>
                                                    </div>
                                                    <div class="arrive-det city pull-left text-left">
                                                        <div class="mb-2 fs-13 no-wrap ellipsis" title="Dubai (DXB)">Dubai (DXB)</div>
                                                        <div class="bold fs-16 mb-2">04:25</div>
                                                        <div class="bold fs-12 mb-5 ellipsis" title="11:55">Sat 06 April 2024</div>
                                                        <div class="ellipsis font-lightestgrey fs-12" title="Dubai Intl Arpt"><span>Dubai Intl Arpt</span></div>
                                                    </div>
                                                </div>
                                                <div class="amen-details mb-15 text-center">
                                                    <div class="fs-12 no-wrap">
                                                        <span class="baggage">
                                                            Checkin Baggage: <i class="bx bxs-briefcase align-text-top"></i>0P</span>
    
                                                        <span class="meal">Paid Meal: <i class="bx bxs-dish align-text-top"></i></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="pills-modaltab2" role="tabpanel" aria-labelledby="pills-modaltab2-tab">
                                            <div class="v-aligm-t">
                                                <div class="rules v-aligm-t mb-35">
                                                    <div class="contents">
                                                        <div class="text-left tooltip-header component-bg"><span class="bold">Fare Summary</span></div>
                                                        <div class="fare-summary-rules">
                                                            <table class="full-width fs-13 mb-12">
                                                                <thead>
                                                                    <tr class="">
                                                                        <th class="text-left pb-5"> Fare Summary</th>
                                                                        <th class="text-right pb-5">Base Fare</th>
                                                                        <th class="text-right pb-5"> Fees &amp; Taxes</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <tr>
                                                                        <td class="text-left">Adult x 1</td>
                                                                        <td class="text-right">£ 398.57</td>
                                                                        <td class="text-right">£ 165.57</td>
                                                                    </tr>
                                                                </tbody>
                                                                <tfoot class="">
                                                                    <tr class="bold fs-14 fsummbg total upay">
                                                                        <td colspan="2" class="text-left">You Pay<span class="ml-7">:</span></td>
                                                                        <td class="text-right">£ 398.57</td>
                                                                    </tr>
                                                                </tfoot>
                                                            </table>
                                                        </div>
                                                        <div class="rules-table hide">
                                                            <div class="scroll-v">
                                                                <div class="sector-rules mb-15">
                                                                    <p class="fs-14 bold head mb-15 pb-16">LGW-DXB</p>
                                                                    <table class="fare-table full-width fs-13" width="100%">
                                                                        <thead>
                                                                            <tr>
                                                                                <td class="pb-9 pr bold no-wrap text-left" colspan="2">Airline Cancellation Fee</td>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
    
                                                            </div>
                                                            <div class="disclaimer fs-12 pr-10"><span class="asterisk">*</span> Prior to the date/time of departure.<p class="mb-10 mt-5"><span class="asterisk">**</span>Please note: Service fee is over and above the airline cancellation fee due to which refund type may vary.</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
    
                </div>
            </div>
        </div>
    </div>
@endsection
@section('scripts')

@endsection
