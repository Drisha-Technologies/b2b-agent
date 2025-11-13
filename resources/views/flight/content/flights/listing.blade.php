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
                                    <button class="nav-link active" id="pills-tab1-tab" data-bs-toggle="pill"
                                        data-bs-target="#pills-tab1" type="button" role="tab"
                                        aria-controls="pills-tab1" aria-selected="true">One Way
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="pills-tab2-tab" data-bs-toggle="pill"
                                        data-bs-target="#pills-tab2" type="button" role="tab"
                                        aria-controls="pills-tab2" aria-selected="false">Round Trip
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="pills-tab3-tab" data-bs-toggle="pill"
                                        data-bs-target="#pills-tab3" type="button" role="tab"
                                        aria-controls="pills-tab3" aria-selected="false">Multi City
                                    </button>
                                </li>
                                <div class="form-check me-3">
                                    <label>Direct Flights Only</label>
                                    <input type="checkbox" class="form-check-input" name="direct-flight" value="">
                                </div>
                                <div class="form-check">
                                    <label>Flexi (+/-3 Days)</label>
                                    <input type="checkbox" class="form-check-input" name="flexi-flight" value="">
                                </div>
                            </ul>
                            <div class="tab-content" id="pills-tabContent">

                                <div class="tab-pane fade show active" id="pills-tab1" role="tabpanel"
                                    aria-labelledby="pills-tab1-tab" tabindex="0">
                                    <form method="post" class="flight-search-form" action="{{ Route('get-flight-list') }}">
                                        @csrf
                                        <input type="hidden" name="journey_type" value="one-way">
                                        <div class="row clearfix mb-3">
                                            <div class="col form-group">
                                                <div class="form-group_inner">
                                                    <label>Depart From</label>
                                                    <select class="select-location" name="source" required="">
                                                        <option value=""selected>Select Location</option>
                                                        @foreach ($locations as $l)
                                                            <option value="{{ $l->code }}"
                                                                @if ($l->code === $params['source']) selected @endif>
                                                                {{ $l->location }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col form-group">
                                                <div class="form-group_inner">
                                                    <label>Going To</label>
                                                    <select class="select-location" name="destination" required="">
                                                        <option value=""selected>Select Location</option>
                                                        @foreach ($locations as $l)
                                                            <option value="{{ $l->code }}"
                                                                @if ($l->code === $params['destination']) selected @endif>
                                                                {{ $l->location }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col form-group">
                                                <div class="form-group_inner">
                                                    <label>Departure Date</label>
                                                    <input class="flatpickr" type="text" id="departureDate"
                                                        name="departure-date" name="calendar"
                                                        value="{{ $params['departure-date'] }}" placeholder="Select Date">
                                                </div>
                                            </div>

                                            <div class="col form-group">
                                                <div class="form-group_inner">
                                                    <label>Traveller(s), Class</label>
                                                    <input type="text" readonly data-bs-toggle="collapse"
                                                        data-bs-target="#traveller1" name="text"
                                                        placeholder="Traveller(s), Class" value="{{ $params['text'] }}"
                                                        class="toggleButton1" id="passengerInfo">
                                                    <div class="drop-down collapse" id="traveller1">
                                                        <div class="form-group">
                                                            <div class="row gx-1">
                                                                <div class="item col">
                                                                    <label>Adult</label>
                                                                    <div class="number">
                                                                        <span class="minus">-</span>
                                                                        <input type="text" name="adults"
                                                                            value="{{ $params['adults'] }}" />
                                                                        <span class="plus">+</span>
                                                                    </div>
                                                                </div>
                                                                <div class="item col">
                                                                    <label>Child ( 2-12 YRS )</label>
                                                                    <div class="number">
                                                                        <span class="minus">-</span>
                                                                        <input type="text" name="children"
                                                                            value="{{ $params['children'] }}" />
                                                                        <span class="plus">+</span>
                                                                    </div>
                                                                </div>
                                                                <div class="item col">
                                                                    <label>Infant ( Below 2 YRS )</label>
                                                                    <div class="number">
                                                                        <span class="minus">-</span>
                                                                        <input type="text" name="infants"
                                                                            value="{{ $params['infants'] }}" />
                                                                        <span class="plus">+</span>
                                                                    </div>
                                                                </div>
                                                                <div class="item col">
                                                                    <label class="d-none d-sm-block">&nbsp;</label>
                                                                    <select name="seat"
                                                                        class="form-control select-default">
                                                                        <option value="E" selected>Economy</option>
                                                                        <option value="F">First</option>
                                                                        <option value="P">Premium Economy
                                                                        </option>
                                                                        <option value="B">Business</option>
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
                                                    <button class="btn-style-two theme-btn" type="submit">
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
                                    <form method="post" class="flight-search-form" action="#">
                                        @csrf
                                        <input type="hidden" name="journey_type" value="round-trip">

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

                                <div class="tab-pane fade" id="pills-tab3" role="tabpanel"
                                    aria-labelledby="pills-tab3-tab" tabindex="0">
                                    <form method="post" class="flight-search-form" action="#">
                                        @csrf
                                        <input type="hidden" name="journey_type" value="multi-city">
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
            <div class="achivements-one mb-35 all-flight">
                <h6 class="mb-4">All Flights</h6>
                <div class="allflight-carousel owl-carousel owl-theme">
                    @foreach ($flights as $flight)
                        <div class="matrix-item flex cursor-pointer pr " title="Show only Air India">
                            <div class="font-lightgrey i-b mr-5"><i class="air-logo domAirLogo size-28 xAI"></i></div>
                            <div class="i-b text-left details">
                                <p class="normal fs-12 font-lightgrey name ellipsis">
                                    {{ $flight['ValidatingCarrierName'] }}
                                </p>
                                <p class="bold fs-14 ">
                                    {{ $flight['Fares'][0]['BaseFare'] + $flight['Fares'][0]['Taxes'] . '(' . $flight['Fares'][0]['CurrencyCode'] . ')' }}
                                </p>
                            </div>
                        </div>
                    @endforeach

                </div>
            </div>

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
                                                        <input type="checkbox" class="form-check-input"
                                                            value="">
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

                <div class="col-lg-7">

                    <div class="flight-info-sec mb-4">
                        <div class="row gy-4">
                            <div class="col-md-4 col-sm-4">
                                <div class="border shadow p-2 text-center d-flex gap-3 justify-content-center position-relative"
                                    id="allBtn">
                                    <span class="badge bg-success d-grid align-items-center rounded-1">All Flights</span>
                                    <small>{{ $flight_count }} Flights</small>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-4">
                                <div class="border shadow p-2 text-center d-flex gap-3 justify-content-center position-relative"
                                    id="fastestBtn">
                                    <span class="badge bg-warning d-grid align-items-center rounded-1">Fastest</span>
                                    <small>{{ $shortestFlight['Citypairs'][0]['Duration'] }}</small>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-4">
                                <div class="border shadow p-2 text-center d-flex gap-3 justify-content-center position-relative"
                                    id="cheapestBtn">
                                    <span class="badge bg-danger d-grid align-items-center rounded-1">Best Value</span>
                                    <small>{{ $cheapestFlight['Fares'][0]['CurrencyCode'] . ' ' . $cheapestFlight['Fares'][0]['BaseFare']+$cheapestFlight['Fares'][0]['Taxes'] }}</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row align-items-center justify-content-between">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <h5 class="fw-bold fs-6 mb-lg-0 mb-3">Showing {{ count($flights) }} Search Results</h5>
                        </div>
                    </div>
                    <div class="row align-items-center g-4 mt-2">

                        <!-- Single Flight -->
                        <div class="col-xl-12 col-lg12 col-md-12">
                            <div class="flights-accordion" id="allFlights">
                                @foreach ($flights as $flight)
                                    <div class="flights-list-item bg-white rounded-3 p-3">
                                        <div class="row gy-4 align-items-center justify-content-between">

                                            <div class="col">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div
                                                            class="alert alert-success py-1 px-3 d-inline-block text-center">
                                                            <small>Avail Flat 12% OFF upto <i class="bx bx-rupee"></i>1800
                                                                on
                                                                CITI Bank No Cost EMI. Use promo code - YRCITIEMI</small>
                                                        </div>
                                                    </div>
                                                    <div class="col-xl-12 col-lg-12 col-md-12">
                                                        <div class="d-flex align-items-center mb-2">
                                                            <span
                                                                class="label bg-light-primary text-primary me-2">Departure</span>
                                                            <span class="text-muted text-sm">
                                                                {{ \Carbon\Carbon::parse($flight['Citypairs'][0]['FlightSegment'][0]['DepartureDateTime'])->format('d M Y') }}
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-9 col-md-9">
                                                        <div class="row gx-lg-5 gx-3 gy-4 align-items-center">

                                                            <div class="col-auto pe-0">
                                                                <div class="form-check mb-0">
                                                                    <input class="form-check-input" type="radio"
                                                                        onclick="bookFLight('{{ $flight['ItineraryId'] }}');"
                                                                        name="departure">
                                                                </div>
                                                            </div>

                                                            <div class="col-sm-auto">
                                                                <div
                                                                    class="d-flex align-items-center justify-content-start">
                                                                    <div class="d-start fl-pic">
                                                                        <img class="img-fluid"
                                                                            src="/flight-assets/images/flight/air-1.png"
                                                                            width="45" alt="image">
                                                                    </div>
                                                                    <div class="d-end fl-title ps-2">
                                                                        <div class="text-dark fw-medium">
                                                                            {{ $flight['ValidatingCarrierName'] }}
                                                                        </div>
                                                                        <div class="text-sm text-muted">
                                                                            {{ Str::title($flight['BrandName']) }}</div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="col">
                                                                <div class="row gx-3 align-items-center">
                                                                    <div class="col-auto">
                                                                        <div class="text-dark fw-bold">
                                                                            {{ \Carbon\Carbon::parse($flight['Citypairs'][0]['FlightSegment'][0]['DepartureDateTime'])->format('H:i') }}
                                                                        </div>
                                                                        <div class="text-muted text-sm fw-medium">
                                                                            {{ $flight['Citypairs'][0]['FlightSegment'][0]['DepartureLocationCode'] }}
                                                                        </div>
                                                                    </div>

                                                                    <div class="col text-center">
                                                                        <div class="flightLine departure">
                                                                            <span><i class='bx bxs-plane-alt'></i></span>
                                                                            <div></div>
                                                                            <div></div>
                                                                        </div>
                                                                        <div class="text-muted text-sm fw-medium mt-3">
                                                                            @if (count($flight['Citypairs'][0]['FlightSegment']) > 1)
                                                                                Connecting
                                                                            @else
                                                                                Direct
                                                                            @endif
                                                                        </div>
                                                                    </div>

                                                                    <div class="col-auto">
                                                                        @php
                                                                            $last_segment = end(
                                                                                $flight['Citypairs'][0][
                                                                                    'FlightSegment'
                                                                                ],
                                                                            );
                                                                        @endphp
                                                                        <div class="text-dark fw-bold">
                                                                            {{ \Carbon\Carbon::parse($flight['Citypairs'][0]['FlightSegment'][0]['ArrivalDateTime'])->format('H:i') }}
                                                                        </div>
                                                                        <div class="text-muted text-sm fw-medium">
                                                                            {{ $last_segment['ArrivalLocationCode'] }}
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="col-md-auto">
                                                                <div class="text-dark fw-medium">
                                                                    {{ $flight['Citypairs'][0]['Duration'] }}</div>
                                                                <div class="text-muted text-sm fw-medium">
                                                                    {{ count($flight['Citypairs'][0]['FlightSegment']) - 1 }}
                                                                    Stop</div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-3 col-md-3">
                                                        <div class="d-flex items-center h-100 justify-content-center">
                                                            <div class="d-lg-block d-none border br-dashed me-4"></div>
                                                            <div class="text-center">

                                                                <div class="">
                                                                    <div class="text-dark fs-3 fw-bold lh-base">
                                                                        {{ $flight['Fares'][0]['BaseFare'] + $flight['Fares'][0]['Taxes'] . '(' . $flight['Fares'][0]['CurrencyCode'] . ')' }}
                                                                    </div>
                                                                </div>

                                                                <div class="flight-button-wrap">
                                                                    <button
                                                                        class="btn btn-primary btn-md fw-medium full-width"
                                                                        onclick="getFlightDetails('{{ $flight['ItineraryId'] }}');">
                                                                        Flight Details
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                {{-- <div class="row">
                                                <div class="col-md-12">
                                                    <div class="alert alert-success py-1 px-3 d-inline-block text-center">
                                                        <small>Avail Flat 12% OFF upto <i class="bx bx-rupee"></i>1800 on
                                                            CITI Bank No Cost EMI. Use promo code - YRCITIEMI</small>
                                                    </div>
                                                </div>
                                                <div class="col-xl-12 col-lg-12 col-md-12">
                                                    <div class="d-flex align-items-center mb-2">
                                                        <span
                                                            class="label bg-light-success text-success me-2">Return</span>
                                                        <span class="text-muted text-sm">26 Jun 2023</span>
                                                    </div>
                                                </div>
                                                <div class="col-lg-9 col-md-9">

                                                    <div class="row gx-lg-5 gx-3 gy-4 align-items-center">

                                                        <div class="col-auto pe-0">
                                                            <div class="form-check mb-0">
                                                                <input class="form-check-input" type="radio"
                                                                    name="return">
                                                            </div>
                                                        </div>

                                                        <div class="col-sm-auto">
                                                            <div class="d-flex align-items-center justify-content-start">
                                                                <div class="d-start fl-pic">
                                                                    <img class="img-fluid"
                                                                        src="/flight-assets/images/flight/air-1.png"
                                                                        width="45" alt="image">
                                                                </div>
                                                                <div class="d-end fl-title ps-2">
                                                                    <div class="text-dark fw-medium">Qutar Airways</div>
                                                                    <div class="text-sm text-muted">First Class</div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="col">
                                                            <div class="row gx-3 align-items-center">
                                                                <div class="col-auto">
                                                                    <div class="text-dark fw-bold">07:40</div>
                                                                    <div class="text-muted text-sm fw-medium">DOH</div>
                                                                </div>

                                                                <div class="col text-center">
                                                                    <div class="flightLine return">
                                                                        <span><i class='bx bxs-plane-alt'></i></span>
                                                                        <div></div>
                                                                        <div></div>
                                                                    </div>
                                                                    <div class="text-muted text-sm fw-medium mt-3">Direct
                                                                    </div>
                                                                </div>

                                                                <div class="col-auto">
                                                                    <div class="text-dark fw-bold">12:20</div>
                                                                    <div class="text-muted text-sm fw-medium">DEL</div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="col-md-auto">
                                                            <div class="text-dark fw-medium">4H 40M</div>
                                                            <div class="text-muted text-sm fw-medium">2 Stop</div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-3 col-md-3">
                                                    <div class="d-flex items-center h-100 justify-content-center">
                                                        <div class="d-lg-block d-none border br-dashed me-4"></div>
                                                        <div class="text-center">

                                                            <div class="">
                                                                <div class="text-dark fs-3 fw-bold lh-base"><i
                                                                        class="bx bx-rupee fs-4"></i>934</div>
                                                            </div>

                                                            <div class="flight-button-wrap">
                                                                <button
                                                                    class="btn btn-primary btn-md fw-medium full-width"
                                                                    data-bs-toggle="modal" data-bs-target="#bookflight">
                                                                    Flight Details
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div> --}}
                                            </div>


                                        </div>
                                    </div>
                                @endforeach

                            </div>
                            <div class="flights-accordion d-none" id="fastestFlights">
                                <div class="flights-list-item bg-white rounded-3 p-3">
                                    <div class="row gy-4 align-items-center justify-content-between">

                                        <div class="col">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="alert alert-success py-1 px-3 d-inline-block text-center">
                                                        <small>Avail Flat 12% OFF upto <i class="bx bx-rupee"></i>1800
                                                            on
                                                            CITI Bank No Cost EMI. Use promo code - YRCITIEMI</small>
                                                    </div>
                                                </div>
                                                <div class="col-xl-12 col-lg-12 col-md-12">
                                                    <div class="d-flex align-items-center mb-2">
                                                        <span
                                                            class="label bg-light-primary text-primary me-2">Departure</span>
                                                        <span class="text-muted text-sm">
                                                            {{ \Carbon\Carbon::parse($shortestFlight['Citypairs'][0]['FlightSegment'][0]['DepartureDateTime'])->format('d M Y') }}
                                                    </div>
                                                </div>
                                                <div class="col-lg-9 col-md-9">
                                                    <div class="row gx-lg-5 gx-3 gy-4 align-items-center">

                                                        <div class="col-auto pe-0">
                                                            <div class="form-check mb-0">
                                                                <input class="form-check-input" type="radio"
                                                                    onclick="bookFLight('{{ $shortestFlight['ItineraryId'] }}');"
                                                                    name="departure">
                                                            </div>
                                                        </div>

                                                        <div class="col-sm-auto">
                                                            <div class="d-flex align-items-center justify-content-start">
                                                                <div class="d-start fl-pic">
                                                                    <img class="img-fluid"
                                                                        src="/flight-assets/images/flight/air-1.png"
                                                                        width="45" alt="image">
                                                                </div>
                                                                <div class="d-end fl-title ps-2">
                                                                    <div class="text-dark fw-medium">
                                                                        {{ $shortestFlight['ValidatingCarrierName'] }}
                                                                    </div>
                                                                    <div class="text-sm text-muted">
                                                                        {{ Str::title($shortestFlight['BrandName']) }}
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="col">
                                                            <div class="row gx-3 align-items-center">
                                                                <div class="col-auto">
                                                                    <div class="text-dark fw-bold">
                                                                        {{ \Carbon\Carbon::parse($shortestFlight['Citypairs'][0]['FlightSegment'][0]['DepartureDateTime'])->format('H:i') }}
                                                                    </div>
                                                                    <div class="text-muted text-sm fw-medium">
                                                                        {{ $shortestFlight['Citypairs'][0]['FlightSegment'][0]['DepartureLocationCode'] }}
                                                                    </div>
                                                                </div>

                                                                <div class="col text-center">
                                                                    <div class="flightLine departure">
                                                                        <span><i class='bx bxs-plane-alt'></i></span>
                                                                        <div></div>
                                                                        <div></div>
                                                                    </div>
                                                                    <div class="text-muted text-sm fw-medium mt-3">
                                                                        @if (count($shortestFlight['Citypairs'][0]['FlightSegment']) > 1)
                                                                            Connecting
                                                                        @else
                                                                            Direct
                                                                        @endif
                                                                    </div>
                                                                </div>

                                                                <div class="col-auto">
                                                                    @php
                                                                        $last_segment = end(
                                                                            $flight['Citypairs'][0]['FlightSegment'],
                                                                        );
                                                                    @endphp
                                                                    <div class="text-dark fw-bold">
                                                                        {{ \Carbon\Carbon::parse($shortestFlight['Citypairs'][0]['FlightSegment'][0]['ArrivalDateTime'])->format('H:i') }}
                                                                    </div>
                                                                    <div class="text-muted text-sm fw-medium">
                                                                        {{ $last_segment['ArrivalLocationCode'] }}
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="col-md-auto">
                                                            <div class="text-dark fw-medium">
                                                                {{ $shortestFlight['Citypairs'][0]['Duration'] }}</div>
                                                            <div class="text-muted text-sm fw-medium">
                                                                {{ count($shortestFlight['Citypairs'][0]['FlightSegment']) - 1 }}
                                                                Stop</div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-3 col-md-3">
                                                    <div class="d-flex items-center h-100 justify-content-center">
                                                        <div class="d-lg-block d-none border br-dashed me-4"></div>
                                                        <div class="text-center">

                                                            <div class="">
                                                                <div class="text-dark fs-3 fw-bold lh-base">
                                                                    {{ $shortestFlight['Fares'][0]['BaseFare'] + $shortestFlight['Fares'][0]['Taxes'] . '(' . $shortestFlight['Fares'][0]['CurrencyCode'] . ')' }}
                                                                </div>
                                                            </div>

                                                            <div class="flight-button-wrap">
                                                                <button
                                                                    class="btn btn-primary btn-md fw-medium full-width"
                                                                    onclick="getFlightDetails('{{ $shortestFlight['ItineraryId'] }}');">
                                                                    Flight Details
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            {{-- <div class="row">
                                            <div class="col-md-12">
                                                <div class="alert alert-success py-1 px-3 d-inline-block text-center">
                                                    <small>Avail Flat 12% OFF upto <i class="bx bx-rupee"></i>1800 on
                                                        CITI Bank No Cost EMI. Use promo code - YRCITIEMI</small>
                                                </div>
                                            </div>
                                            <div class="col-xl-12 col-lg-12 col-md-12">
                                                <div class="d-flex align-items-center mb-2">
                                                    <span
                                                        class="label bg-light-success text-success me-2">Return</span>
                                                    <span class="text-muted text-sm">26 Jun 2023</span>
                                                </div>
                                            </div>
                                            <div class="col-lg-9 col-md-9">

                                                <div class="row gx-lg-5 gx-3 gy-4 align-items-center">

                                                    <div class="col-auto pe-0">
                                                        <div class="form-check mb-0">
                                                            <input class="form-check-input" type="radio"
                                                                name="return">
                                                        </div>
                                                    </div>

                                                    <div class="col-sm-auto">
                                                        <div class="d-flex align-items-center justify-content-start">
                                                            <div class="d-start fl-pic">
                                                                <img class="img-fluid"
                                                                    src="/flight-assets/images/flight/air-1.png"
                                                                    width="45" alt="image">
                                                            </div>
                                                            <div class="d-end fl-title ps-2">
                                                                <div class="text-dark fw-medium">Qutar Airways</div>
                                                                <div class="text-sm text-muted">First Class</div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col">
                                                        <div class="row gx-3 align-items-center">
                                                            <div class="col-auto">
                                                                <div class="text-dark fw-bold">07:40</div>
                                                                <div class="text-muted text-sm fw-medium">DOH</div>
                                                            </div>

                                                            <div class="col text-center">
                                                                <div class="flightLine return">
                                                                    <span><i class='bx bxs-plane-alt'></i></span>
                                                                    <div></div>
                                                                    <div></div>
                                                                </div>
                                                                <div class="text-muted text-sm fw-medium mt-3">Direct
                                                                </div>
                                                            </div>

                                                            <div class="col-auto">
                                                                <div class="text-dark fw-bold">12:20</div>
                                                                <div class="text-muted text-sm fw-medium">DEL</div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-auto">
                                                        <div class="text-dark fw-medium">4H 40M</div>
                                                        <div class="text-muted text-sm fw-medium">2 Stop</div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-md-3">
                                                <div class="d-flex items-center h-100 justify-content-center">
                                                    <div class="d-lg-block d-none border br-dashed me-4"></div>
                                                    <div class="text-center">

                                                        <div class="">
                                                            <div class="text-dark fs-3 fw-bold lh-base"><i
                                                                    class="bx bx-rupee fs-4"></i>934</div>
                                                        </div>

                                                        <div class="flight-button-wrap">
                                                            <button
                                                                class="btn btn-primary btn-md fw-medium full-width"
                                                                data-bs-toggle="modal" data-bs-target="#bookflight">
                                                                Flight Details
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div> --}}
                                        </div>


                                    </div>
                                </div>
                            </div>
                            <div class="flights-accordion d-none" id="cheapestFlights">
                                <div class="flights-list-item bg-white rounded-3 p-3">
                                    <div class="row gy-4 align-items-center justify-content-between">

                                        <div class="col">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="alert alert-success py-1 px-3 d-inline-block text-center">
                                                        <small>Avail Flat 12% OFF upto <i class="bx bx-rupee"></i>1800
                                                            on
                                                            CITI Bank No Cost EMI. Use promo code - YRCITIEMI</small>
                                                    </div>
                                                </div>
                                                <div class="col-xl-12 col-lg-12 col-md-12">
                                                    <div class="d-flex align-items-center mb-2">
                                                        <span
                                                            class="label bg-light-primary text-primary me-2">Departure</span>
                                                        <span class="text-muted text-sm">
                                                            {{ \Carbon\Carbon::parse($cheapestFlight['Citypairs'][0]['FlightSegment'][0]['DepartureDateTime'])->format('d M Y') }}
                                                    </div>
                                                </div>
                                                <div class="col-lg-9 col-md-9">
                                                    <div class="row gx-lg-5 gx-3 gy-4 align-items-center">

                                                        <div class="col-auto pe-0">
                                                            <div class="form-check mb-0">
                                                                <input class="form-check-input" type="radio"
                                                                    onclick="bookFLight('{{ $cheapestFlight['ItineraryId'] }}');"
                                                                    name="departure">
                                                            </div>
                                                        </div>

                                                        <div class="col-sm-auto">
                                                            <div class="d-flex align-items-center justify-content-start">
                                                                <div class="d-start fl-pic">
                                                                    <img class="img-fluid"
                                                                        src="/flight-assets/images/flight/air-1.png"
                                                                        width="45" alt="image">
                                                                </div>
                                                                <div class="d-end fl-title ps-2">
                                                                    <div class="text-dark fw-medium">
                                                                        {{ $cheapestFlight['ValidatingCarrierName'] }}
                                                                    </div>
                                                                    <div class="text-sm text-muted">
                                                                        {{ Str::title($cheapestFlight['BrandName']) }}
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="col">
                                                            <div class="row gx-3 align-items-center">
                                                                <div class="col-auto">
                                                                    <div class="text-dark fw-bold">
                                                                        {{ \Carbon\Carbon::parse($cheapestFlight['Citypairs'][0]['FlightSegment'][0]['DepartureDateTime'])->format('H:i') }}
                                                                    </div>
                                                                    <div class="text-muted text-sm fw-medium">
                                                                        {{ $cheapestFlight['Citypairs'][0]['FlightSegment'][0]['DepartureLocationCode'] }}
                                                                    </div>
                                                                </div>

                                                                <div class="col text-center">
                                                                    <div class="flightLine departure">
                                                                        <span><i class='bx bxs-plane-alt'></i></span>
                                                                        <div></div>
                                                                        <div></div>
                                                                    </div>
                                                                    <div class="text-muted text-sm fw-medium mt-3">
                                                                        @if (count($cheapestFlight['Citypairs'][0]['FlightSegment']) > 1)
                                                                            Connecting
                                                                        @else
                                                                            Direct
                                                                        @endif
                                                                    </div>
                                                                </div>

                                                                <div class="col-auto">
                                                                    @php
                                                                        $last_segment = end(
                                                                            $flight['Citypairs'][0]['FlightSegment'],
                                                                        );
                                                                    @endphp
                                                                    <div class="text-dark fw-bold">
                                                                        {{ \Carbon\Carbon::parse($cheapestFlight['Citypairs'][0]['FlightSegment'][0]['ArrivalDateTime'])->format('H:i') }}
                                                                    </div>
                                                                    <div class="text-muted text-sm fw-medium">
                                                                        {{ $last_segment['ArrivalLocationCode'] }}
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="col-md-auto">
                                                            <div class="text-dark fw-medium">
                                                                {{ $cheapestFlight['Citypairs'][0]['Duration'] }}</div>
                                                            <div class="text-muted text-sm fw-medium">
                                                                {{ count($cheapestFlight['Citypairs'][0]['FlightSegment']) - 1 }}
                                                                Stop</div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-3 col-md-3">
                                                    <div class="d-flex items-center h-100 justify-content-center">
                                                        <div class="d-lg-block d-none border br-dashed me-4"></div>
                                                        <div class="text-center">

                                                            <div class="">
                                                                <div class="text-dark fs-3 fw-bold lh-base">
                                                                    {{ $cheapestFlight['Fares'][0]['BaseFare'] + $cheapestFlight['Fares'][0]['Taxes'] . '(' . $cheapestFlight['Fares'][0]['CurrencyCode'] . ')' }}
                                                                </div>
                                                            </div>

                                                            <div class="flight-button-wrap">
                                                                <button
                                                                    class="btn btn-primary btn-md fw-medium full-width"
                                                                    onclick="getFlightDetails('{{ $cheapestFlight['ItineraryId'] }}');">
                                                                    Flight Details
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            {{-- <div class="row">
                                            <div class="col-md-12">
                                                <div class="alert alert-success py-1 px-3 d-inline-block text-center">
                                                    <small>Avail Flat 12% OFF upto <i class="bx bx-rupee"></i>1800 on
                                                        CITI Bank No Cost EMI. Use promo code - YRCITIEMI</small>
                                                </div>
                                            </div>
                                            <div class="col-xl-12 col-lg-12 col-md-12">
                                                <div class="d-flex align-items-center mb-2">
                                                    <span
                                                        class="label bg-light-success text-success me-2">Return</span>
                                                    <span class="text-muted text-sm">26 Jun 2023</span>
                                                </div>
                                            </div>
                                            <div class="col-lg-9 col-md-9">

                                                <div class="row gx-lg-5 gx-3 gy-4 align-items-center">

                                                    <div class="col-auto pe-0">
                                                        <div class="form-check mb-0">
                                                            <input class="form-check-input" type="radio"
                                                                name="return">
                                                        </div>
                                                    </div>

                                                    <div class="col-sm-auto">
                                                        <div class="d-flex align-items-center justify-content-start">
                                                            <div class="d-start fl-pic">
                                                                <img class="img-fluid"
                                                                    src="/flight-assets/images/flight/air-1.png"
                                                                    width="45" alt="image">
                                                            </div>
                                                            <div class="d-end fl-title ps-2">
                                                                <div class="text-dark fw-medium">Qutar Airways</div>
                                                                <div class="text-sm text-muted">First Class</div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col">
                                                        <div class="row gx-3 align-items-center">
                                                            <div class="col-auto">
                                                                <div class="text-dark fw-bold">07:40</div>
                                                                <div class="text-muted text-sm fw-medium">DOH</div>
                                                            </div>

                                                            <div class="col text-center">
                                                                <div class="flightLine return">
                                                                    <span><i class='bx bxs-plane-alt'></i></span>
                                                                    <div></div>
                                                                    <div></div>
                                                                </div>
                                                                <div class="text-muted text-sm fw-medium mt-3">Direct
                                                                </div>
                                                            </div>

                                                            <div class="col-auto">
                                                                <div class="text-dark fw-bold">12:20</div>
                                                                <div class="text-muted text-sm fw-medium">DEL</div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-auto">
                                                        <div class="text-dark fw-medium">4H 40M</div>
                                                        <div class="text-muted text-sm fw-medium">2 Stop</div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-md-3">
                                                <div class="d-flex items-center h-100 justify-content-center">
                                                    <div class="d-lg-block d-none border br-dashed me-4"></div>
                                                    <div class="text-center">

                                                        <div class="">
                                                            <div class="text-dark fs-3 fw-bold lh-base"><i
                                                                    class="bx bx-rupee fs-4"></i>934</div>
                                                        </div>

                                                        <div class="flight-button-wrap">
                                                            <button
                                                                class="btn btn-primary btn-md fw-medium full-width"
                                                                data-bs-toggle="modal" data-bs-target="#bookflight">
                                                                Flight Details
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div> --}}
                                        </div>


                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- <div class="pagination-outer text-center">
                            {{ $flights->links('flight.partials.paginator') }}
                        </div> --}}

                    </div>

                </div>
                <div class="col-lg-2">
                    <div class="promoList mb-25">
                        <div class="explore-trends shadow">
                            <div class="fw-bold text-center pt-2">TODAY'S OFFERS</div>
                            <div class="clearfix text-center promo-srp">
                                <div class="secndry-bg bold promo-code i-b">RBLFEST</div>
                                <div class="promo-desc-text">Flat 14% OFF (up to Rs 1,600)</div>
                                <div class="link-color copy-text">COPY CODE</div>
                            </div>
                            <div class="clearfix text-center promo-srp">
                                <div class="secndry-bg bold promo-code i-b">YRBOBCCEMI</div>
                                <div class="promo-desc-text">No Cost EMI Available</div>
                                <div class="link-color copy-text">COPY CODE</div>
                            </div>
                            <div class="clearfix text-center promo-srp">
                                <div class="secndry-bg bold promo-code i-b">ICICINB</div>
                                <div class="promo-desc-text">Flat 12% OFF (upto Rs. 1,500)</div>
                                <div class="link-color copy-text">COPY CODE</div>
                            </div>
                            <div class="clearfix text-center promo-srp">
                                <div class="secndry-bg bold promo-code i-b">YATHSBC</div>
                                <div class="promo-desc-text">Flat 12% OFF (upto Rs.1,600)</div>
                                <div class="link-color copy-text">COPY CODE</div>
                            </div>
                            <div class="text-center p-2">
                                <div class="fw-bold show-more-link">View All Offers</div>
                                <div class="promo-text">Above promo code can be applied on the next page.</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <section class="flight-book-now d-none">
        <div class="container" id="bookNow">
            <div class="row align-items-center g-2 g-lg-3">
                <div class="col-md-4 col-sm-4 col-6">
                    <div class="d-flex align-items-center gap-lg-3 gap-2 border-end">
                        <img src="/flight-assets/images/flag/1.png" class="img-fluid" alt="...">
                        <div>
                            <div>18:00</div>
                            <small class="text-white-50 d-block">Vistara</small>
                        </div>
                        <div>
                            <div class="duration-stop clearfix">
                                <span class="stop-circle abs">
                                    <i class="tipsy white-circle">
                                        <div class="tipsy-content no-wrap fs-11 i-b bold right-center right">
                                            <table>
                                                <tbody>
                                                    <tr class="stop-det-tim-heading">
                                                        <th class="text-left pr-5">Stop</th>
                                                        <th class="text-right">Layover Time</th>
                                                    </tr>
                                                    <tr>
                                                        <td class="text-left pr-5">Ahmedabad</td>
                                                        <td class="text-right">9h 05m </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </i>
                                </span>
                            </div>
                        </div>
                        <div class="">
                            <small class="text-danger fw-bold">+ 1 day</small>
                            <div>06:05</div>
                        </div>
                        <div>
                            <small class="d-block">16h 10m</small>
                            <small class="d-block">1 Stop</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-4 col-6">
                    <div class="d-flex align-items-center gap-lg-3 gap-2 border-end">
                        <img src="/flight-assets/images/flag/1.png" class="img-fluid" alt="...">
                        <div>
                            <div>18:00</div>
                            <small class="text-white-50 d-block">Vistara</small>
                        </div>
                        <div>
                            <div class="duration-stop clearfix">
                                <span class="stop-circle abs">
                                    <i class="tipsy white-circle">
                                        <div class="tipsy-content no-wrap fs-11 i-b bold right-center right">
                                            <table>
                                                <tbody>
                                                    <tr class="stop-det-tim-heading">
                                                        <th class="text-left pr-5">Stop</th>
                                                        <th class="text-right">Layover Time</th>
                                                    </tr>
                                                    <tr>
                                                        <td class="text-left pr-5">Ahmedabad</td>
                                                        <td class="text-right">9h 05m </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </i>
                                </span>
                            </div>
                        </div>
                        <div class="">
                            <small class="text-danger fw-bold">+ 1 day</small>
                            <div>06:05</div>
                        </div>
                        <div>
                            <small class="d-block">16h 10m</small>
                            <small class="d-block">1 Stop</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-4 col-12">
                    <div class="d-flex gap-lg-3 gap-2 align-items-center">
                        <div>
                            <small>Total Fare:</small>
                            <div class="fs-3"><i class="bx bx-rupee"></i>23,504</div>
                            <small>Earn eCash:<span class="text-danger"><i class="bx bx-rupee"></i>500</span></small>
                        </div>
                        <div>
                            <button class="btn btn-primary btn-lg fw-medium full-width">
                                Book Now
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
@section('scripts')
    <script>
        $(document).ready(function() {
            $('.select-location').select2({
                matcher: function(params, data) {
                    if ($.trim(params.term) === '') {
                        return data;
                    }
                    if (data.text.toLowerCase().includes(params.term.toLowerCase()) ||
                        data.element.value.toLowerCase().includes(params.term.toLowerCase())) {
                        return data;
                    }
                    return null;
                }
            })
        });
    </script>
    <script>
        let adults = $('input[name="adults"]');
        let children = $('input[name="children"]');
        let infants = $('input[name="infants"]');
        let seat = $('select[name="seat"]');
        $(document).ready(function() {
            let passengerInfo = parseInt(adults.val() || 0) + parseInt(children.val() || 0) + parseInt(infants
                    .val() || 0) +
                ' traveller(s), ' + seat.val();
            $('#passengerInfo').val(passengerInfo);
            // $('input[name="departure-date"]')
            flatpickr("#departureDate", {
                dateFormat: "d/m/Y",
            });
        });
        adults.add(children).add(infants).add(seat).on('change', function() {
            let passengerInfo = parseInt(adults.val() || 0) + parseInt(children.val() || 0) + parseInt(infants
                    .val() || 0) +
                ' traveller(s), ' + seat.val();
            $('#passengerInfo').val(passengerInfo);
        });
    </script>
    <script>
        $(function() {
            $(".flight-search-form").on("submit", function(e) {
                var formData = new FormData(this);
                formData.append('direct-flight', $('input[name="direct-flight"]').is(':checked'));
                formData.append('flexi-flight', $('input[name="flexi-flight"]').is(':checked'));
                $.ajax({
                    url: this.action,
                    type: 'post',
                    data: formData,
                    cache: false,
                    contentType: false,
                    processData: false,
                    beforSend: function() {
                        $('.flight-search-form buttn[type="submit"]').attr('disabled', true);
                    },
                    success: function(response) {
                        if (response.status == 200) {
                            window.location.href = response.url;
                        }
                    },
                    error: function(response) {
                        $('#toastBody').html(response.message);
                        $('.toast').removeClass('text-bg-success');
                        $('.toast').addClass('text-bg-danger');
                        Toast.show();
                        setTimeout(() => {
                            Toast.hide();
                        }, 1500);
                    }
                });
                e.preventDefault();
            });
        });
    </script>
    <script>
        $('#allBtn').on('click', function() {
            $('#allFlights').removeClass('d-none');
            $('#fastestFlights').addClass('d-none')
            $('#cheapestFlights').addClass('d-none')
        })
        $('#fastestBtn').on('click', function() {
            $('#allFlights').addClass('d-none');
            $('#fastestFlights').removeClass('d-none')
            $('#cheapestFlights').addClass('d-none')
        })
        $('#cheapestBtn').on('click', function() {
            $('#allFlights').addClass('d-none');
            $('#fastestFlights').addClass('d-none')
            $('#cheapestFlights').removeClass('d-none')
        })
    </script>
    <script>
        var page = 2;
        var lastPage = {{ $flights->lastPage() }};
        var loading = false;

        $(document).ready(function() {
            $(window).scroll(function() {
                var allFlight = $('#allFlights');
                var windowHeight = $(window).height();
                var scrollTop = $(window).scrollTop();
                var elementOffset = allFlight.offset().top;
                var elementHeight = allFlight.height();

                var elementBottomPosition = elementOffset + elementHeight;

                if (!loading && elementBottomPosition <= (scrollTop + windowHeight * 1.1)) {
                    if (lastPage >= page) {
                        loading = true;
                        loadMore(page);
                        page++;
                    }
                }
            });
        });

        function loadMore(page) {
            $.ajax({
                url: '{{ Route('getMoreFlights') }}',
                type: 'GET',
                data: {
                    page: page
                },
                dataType: 'json',
                beforeSend: function() {
                    $('#allFlights').append(
                        `<p id="loadingDiv" class="h4 fw-bold text-center text-secondary">Loading...</p>`);
                },
                success: function(response) {
                    if (response.status === 200) {
                        $('#loadingDiv').remove();
                        $('#allFlights').append(response.html);
                    }
                    loading = false;
                },
                error: function(xhr, status, error) {
                    console.log('Error:', error);
                    loading = false;
                }
            });
        }
    </script>
    <script>
        function getFlightDetails(id) {
            $.ajax({
                url: '/flight-details',
                type: 'GET',
                data: {
                    id: id
                },
                dataType: 'json',
                success: function(response) {
                    if (response.status === 200) {
                        $('#bookflightContent').html(response.html);
                        $('#bookflight').modal('show');
                    }
                },
                error: function(xhr, status, error) {
                    console.log('Error:', error);
                }
            });
        }
    </script>
    <script>
        function bookFLight(id) {
            $.ajax({
                url: '/get-booking-banner',
                type: 'GET',
                data: {
                    id: id
                },
                dataType: 'json',
                success: function(response) {
                    if (response.status === 200) {
                        $('#bookNow').html(response.html);
                        $('.flight-book-now').removeClass('d-none');
                    }
                },
                error: function(xhr, status, error) {
                    console.log('Error:', error);
                }
            });
        }
    </script>
@endsection
