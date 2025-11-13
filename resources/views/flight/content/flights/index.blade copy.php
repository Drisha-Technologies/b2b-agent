@extends('flight.layouts.main')
@section('title', 'Landing Page')
@section('keywords')
@section('description')
@section('styles')
@endsection
@section('schema')
@endsection
@section('content')



    <!-- Banner One -->
    <div class="banner-one w-100 float-start">
        <div class="banner-one_image-layer" style="background-image: url(/flight-assets/images/banner-image.png)"></div>
        <div class="auto-container">
            <!-- Content Column -->
            <div class="banner-one_content">
                <div class="banner-one_content-inner">

                    <h1 class="banner-one_heading">Book Flight Tickets Online</h1>

                    <!-- Form Box -->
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
                                    <form method="post" class="flight-search-form" action="{{ Route('get-flight-list-sabre') }}">
                                        @csrf
                                        <input type="hidden" name="journey_type" value="one-way">
                                        
                                        <div class="row clearfix mb-3">
                                            <div class="col form-group">
                                                <div class="form-group_inner">
                                                    <label>Depart From</label>
                                                    <select class="select-location" name="source" required="">
                                                        <option value=""selected>Select Location</option>
                                                        @foreach ($locations as $l)
                                                            <option value="{{ $l->code }}">({{ $l->code }}) - {{ $l->location }}</option>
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
                                                            <option value="{{ $l->code }}">({{ $l->code }}) - {{ $l->location }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col form-group">
                                                <div class="form-group_inner">
                                                    <label>Departure Date</label>
                                                    <input class="flatpickr" type="text" name="departure-date"
                                                        name="calendar" placeholder="Select Date">
                                                </div>
                                            </div>

                                            <div class="col form-group">
                                                <div class="form-group_inner">
                                                    <label>Traveller(s), Class</label>
                                                    <input type="text" readonly data-bs-toggle="collapse"
                                                        data-bs-target="#oneWayTraveller" name="text"
                                                        placeholder="Traveller(s), Class"
                                                        class="toggleButton one-way-toggle" id="oneWayPassengerInfo">
                                                    <div class="drop-down collapse" id="oneWayTraveller">
                                                        <div class="form-group">
                                                            <div class="row gx-1">
                                                                <div class="item col">
                                                                    <label>Adult</label>
                                                                    <div class="number">
                                                                        <span class="minus">-</span>
                                                                        <input type="text"
                                                                            class="adults one-way-adults" name="adults"
                                                                            value="1" />
                                                                        <span class="plus">+</span>
                                                                    </div>
                                                                </div>
                                                                <div class="item col">
                                                                    <label>Child ( 2-12 YRS )</label>
                                                                    <div class="number">
                                                                        <span class="minus">-</span>
                                                                        <input type="text"
                                                                            class="children one-way-children"
                                                                            name="children" value="0" />
                                                                        <span class="plus">+</span>
                                                                    </div>
                                                                </div>
                                                                <div class="item col">
                                                                    <label>Infant ( Below 2 YRS )</label>
                                                                    <div class="number">
                                                                        <span class="minus">-</span>
                                                                        <input type="text"
                                                                            class="infants one-way-infants" name="infants"
                                                                            value="0" />
                                                                        <span class="plus">+</span>
                                                                    </div>
                                                                </div>
                                                                <div class="item col">
                                                                    <label class="d-none d-sm-block">&nbsp;</label>
                                                                    <select class="seat one-way-seat" name="seat"
                                                                        class="form-control select-default">
                                                                        <option value="E" selected>Economy</option>
                                                                        <option value="F">First</option>
                                                                        <option value="P">Premium Economy</option>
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
                                    <form method="post" class="flight-search-form"
                                        action="{{ Route('get-flight-list') }}">
                                        @csrf
                                        <input type="hidden" name="journey_type" value="round-trip">

                                        <div class="row clearfix mb-3">

                                            <div class="col form-group">
                                                <div class="form-group_inner">
                                                    <label>Depart From</label>
                                                    <select class="select-location" name="source" required="">
                                                        <option value=""selected>Select Location</option>
                                                        @foreach ($locations as $l)
                                                            <option value="{{ $l->code }}">{{ $l->location }}
                                                            </option>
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
                                                            <option value="{{ $l->code }}">{{ $l->location }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col form-group">
                                                <div class="form-group_inner">
                                                    <label>Departure Date</label>
                                                    <input class="flatpickr" type="text" name="departure-date"
                                                        placeholder="Select Date">
                                                </div>
                                            </div>

                                            <div class="col form-group">
                                                <div class="form-group_inner">
                                                    <label>Return Date</label>
                                                    <input class="flatpickr" type="text" name="return-date"
                                                        placeholder="Select Date">
                                                </div>
                                            </div>

                                            <div class="col form-group">
                                                <div class="form-group_inner">
                                                    <label>Traveller(s), Class</label>
                                                    <input type="text" readonly data-bs-toggle="collapse"
                                                        data-bs-target="#roundTripTraveller" name="text"
                                                        placeholder="Traveller(s), Class"
                                                        class="toggleButton round-trip-toggle"
                                                        id="roundTripPassengerInfo">
                                                    <div class="drop-down collapse" id="roundTripTraveller">
                                                        <div class="form-group">
                                                            <div class="row gx-1">
                                                                <div class="item col">
                                                                    <label>Adult</label>
                                                                    <div class="number">
                                                                        <span class="minus">-</span>
                                                                        <input type="text"
                                                                            class="adults round-trip-adults"
                                                                            name="adults" value="1" />
                                                                        <span class="plus">+</span>
                                                                    </div>
                                                                </div>
                                                                <div class="item col">
                                                                    <label>Child ( 2-12 YRS )</label>
                                                                    <div class="number">
                                                                        <span class="minus">-</span>
                                                                        <input type="text"
                                                                            class="children round-trip-children"
                                                                            name="children" value="0" />
                                                                        <span class="plus">+</span>
                                                                    </div>
                                                                </div>
                                                                <div class="item col">
                                                                    <label>Infant ( Below 2 YRS )</label>
                                                                    <div class="number">
                                                                        <span class="minus">-</span>
                                                                        <input type="text"
                                                                            class="infants round-trip-infants"
                                                                            name="infants" value="0" />
                                                                        <span class="plus">+</span>
                                                                    </div>
                                                                </div>
                                                                <div class="item col">
                                                                    <label class="d-none d-sm-block">&nbsp;</label>
                                                                    <select class="seat round-trip-seat" name="seat"
                                                                        class="form-control select-default">
                                                                        <option value="E" selected>Economy</option>
                                                                        <option value="F">First</option>
                                                                        <option value="P">Premium Economy</option>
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
                                    <form method="post" class="flight-search-form"
                                        action="{{ Route('get-flight-list') }}">
                                        @csrf
                                        <input type="hidden" name="journey_type" value="multi-city">
                                        <div class="row mb-3 itenraryRow">

                                            <div class="col form-group">
                                                <div class="form-group_inner">
                                                    <label>Depart From</label>
                                                    <select class="select-location" name="source[]" required="">
                                                        <option value=""selected>Select Location</option>
                                                        @foreach ($locations as $l)
                                                            <option value="{{ $l->code }}">{{ $l->location }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col form-group">
                                                <div class="form-group_inner">
                                                    <label>Going To</label>
                                                    <select class="select-location" name="destination[]" required="">
                                                        <option value=""selected>Select Location</option>
                                                        @foreach ($locations as $l)
                                                            <option value="{{ $l->code }}">{{ $l->location }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col form-group">
                                                <div class="form-group_inner">
                                                    <label>Departure Date</label>
                                                    <input class="flatpickr" type="text" name="departure-date[]"
                                                        placeholder="Select Date">
                                                </div>
                                            </div>

                                        </div>

                                        <div class="row mb-4">
                                            <div class="col text-start">
                                                <button type="button" id="addMultiCity"
                                                    class="btn-style-two theme-btn btn-sm">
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
                                                    <input type="text" readonly data-bs-toggle="collapse"
                                                        data-bs-target="#multiCityTraveller" name="text"
                                                        placeholder="Traveller(s), Class"
                                                        class="toggleButton multi-city-toggle"
                                                        id="multiCityPassengerInfo">
                                                    <div class="drop-down collapse" id="multiCityTraveller">
                                                        <div class="form-group">
                                                            <div class="row gx-1">
                                                                <div class="item col">
                                                                    <label>Adult</label>
                                                                    <div class="number">
                                                                        <span class="minus">-</span>
                                                                        <input type="text"
                                                                            class="adults multi-city-adults"
                                                                            name="adults" value="1" />
                                                                        <span class="plus">+</span>
                                                                    </div>
                                                                </div>
                                                                <div class="item col">
                                                                    <label>Child ( 2-12 YRS )</label>
                                                                    <div class="number">
                                                                        <span class="minus">-</span>
                                                                        <input type="text"
                                                                            class="children multi-city-children"
                                                                            name="children" value="0" />
                                                                        <span class="plus">+</span>
                                                                    </div>
                                                                </div>
                                                                <div class="item col">
                                                                    <label>Infant ( Below 2 YRS )</label>
                                                                    <div class="number">
                                                                        <span class="minus">-</span>
                                                                        <input type="text"
                                                                            class="infants multi-city-infants"
                                                                            name="infants" value="0" />
                                                                        <span class="plus">+</span>
                                                                    </div>
                                                                </div>
                                                                <div class="item col">
                                                                    <label class="d-none d-sm-block">&nbsp;</label>
                                                                    <select class="seat multi-city-seat" name="seat"
                                                                        class="form-control select-default">
                                                                        <option value="E" selected>Economy</option>
                                                                        <option value="F">First</option>
                                                                        <option value="P">Premium Economy</option>
                                                                        <option value="B">Business</option>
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
    <!-- End Banner One -->
    <section class="auto-container">
        <div id="searchResults" class="d-none row"></div>

    </section>
    <section class="gallery-one">
        <div class="auto-container">
            <!-- Sec Title Two -->
            <div class="sec-title_two">
                <div class="title">Popular Domestic Flight Routes</div>
            </div>
            <!-- MixitUp Galery -->
            <div class="mixitup-gallery">
                <div class="row clearfix">
                    <!-- Location Block One -->
                    <div class="location-block_one mix all city nature col-lg-3 col-md-6 col-sm-6">
                        <div class="location-block_one-inner">
                            <div class="location-block_one-image">
                                <a href="#"><img src="/flight-assets/images/domestic-flight/1.png"
                                        alt="" /></a>
                            </div>
                            <div class="location-block_one-content">
                                <h5 class="location-block_one-heading"><a href="#">
                                        Delhi Flights
                                    </a></h5>
                                <div class="location-block_one-location">
                                    <div class="icon-box">from:
                                        <a class="bg-link" href="#">Pune</a>,
                                        <a class="bg-link" href="#">Mumbai</a>,
                                        <a class="bg-link" href="#">Bangalore</a>,
                                        <a class="bg-link" href="#">Goa</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Location Block One -->
                    <div class="location-block_one mix all nature city col-lg-3 col-md-6 col-sm-6">
                        <div class="location-block_one-inner">
                            <div class="location-block_one-image">
                                <a href="#"><img src="/flight-assets/images/domestic-flight/2.png"
                                        alt="" /></a>
                            </div>
                            <div class="location-block_one-content">
                                <h5 class="location-block_one-heading"><a href="#">Kolkata Flights</a></h5>
                                <div class="location-block_one-location">
                                    <div class="icon-box">from:
                                        <a class="bg-link" href="#">Pune</a>,
                                        <a class="bg-link" href="#">Mumbai</a>,
                                        <a class="bg-link" href="#">Bangalore</a>,
                                        <a class="bg-link" href="#">Goa</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Location Block One -->
                    <div class="location-block_one mix all seasonal seller col-lg-3 col-md-6 col-sm-6">
                        <div class="location-block_one-inner">
                            <div class="location-block_one-image">
                                <a href="#"><img src="/flight-assets/images/domestic-flight/3.png"
                                        alt="" /></a>
                            </div>
                            <div class="location-block_one-content">
                                <h5 class="location-block_one-heading"><a href="#">Mumbai Flights</a></h5>
                                <div class="location-block_one-location">
                                    <div class="icon-box">from:
                                        <a class="bg-link" href="#">Pune</a>,
                                        <a class="bg-link" href="#">Mumbai</a>,
                                        <a class="bg-link" href="#">Bangalore</a>,
                                        <a class="bg-link" href="#">Goa</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Location Block One -->
                    <div class="location-block_one mix all seasonal seller col-lg-3 col-md-6 col-sm-6">
                        <div class="location-block_one-inner">
                            <div class="location-block_one-image">
                                <a href="#"><img src="/flight-assets/images/domestic-flight/4.png"
                                        alt="" /></a>
                            </div>
                            <div class="location-block_one-content">
                                <h5 class="location-block_one-heading"><a href="#">Jaipur Flights</a></h5>
                                <div class="location-block_one-location">
                                    <div class="icon-box">from:
                                        <a class="bg-link" href="#">Pune</a>,
                                        <a class="bg-link" href="#">Mumbai</a>,
                                        <a class="bg-link" href="#">Bangalore</a>,
                                        <a class="bg-link" href="#">Goa</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </section>

    <section class="gallery-one">
        <div class="auto-container">
            <!-- Sec Title Two -->
            <div class="sec-title_two">
                <div class="title">Popular International Flight Routes</div>
            </div>
            <!-- MixitUp Galery -->
            <div class="mixitup-gallery">
                <div class="row clearfix">
                    <!-- Location Block One -->
                    <div class="location-block_one mix all city nature col-lg-3 col-md-6 col-sm-6">
                        <div class="location-block_one-inner">
                            <div class="location-block_one-image">
                                <a href="#"><img src="/flight-assets/images/international-flight/1.png"
                                        alt="" /></a>
                            </div>
                            <div class="location-block_one-content">
                                <h5 class="location-block_one-heading"><a href="#">Dubai Flights</a></h5>
                                <div class="location-block_one-location">
                                    <div class="icon-box">from:
                                        <a class="bg-link" href="#">Delhi</a>,
                                        <a class="bg-link" href="#">Mumbai</a>,
                                        <a class="bg-link" href="#">Chennai</a>,
                                        <a class="bg-link" href="#">Bangalore</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Location Block One -->
                    <div class="location-block_one mix all nature city col-lg-3 col-md-6 col-sm-6">
                        <div class="location-block_one-inner">
                            <div class="location-block_one-image">
                                <a href="#"><img src="/flight-assets/images/international-flight/2.png"
                                        alt="" /></a>
                            </div>
                            <div class="location-block_one-content">
                                <h5 class="location-block_one-heading"><a href="#">Bali Flights</a></h5>
                                <div class="location-block_one-location">
                                    <div class="icon-box">from:
                                        <a class="bg-link" href="#">Delhi</a>,
                                        <a class="bg-link" href="#">Bangalore</a>,
                                        <a class="bg-link" href="#">Hyderabad</a>,
                                        <a class="bg-link" href="#">Kolkata</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Location Block One -->
                    <div class="location-block_one mix all seasonal seller col-lg-3 col-md-6 col-sm-6">
                        <div class="location-block_one-inner">
                            <div class="location-block_one-image">
                                <a href="#"><img src="/flight-assets/images/international-flight/3.png"
                                        alt="" /></a>
                            </div>
                            <div class="location-block_one-content">
                                <h5 class="location-block_one-heading"><a href="#">
                                        Singapore Flights</a></h5>
                                <div class="location-block_one-location">
                                    <div class="icon-box">from:
                                        <a class="bg-link" href="#">Delhi</a>,
                                        <a class="bg-link" href="#">Mumbai</a>,
                                        <a class="bg-link" href="#">Chennai</a>,
                                        <a class="bg-link" href="#">Bangalore</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Location Block One -->
                    <div class="location-block_one mix all seasonal seller col-lg-3 col-md-6 col-sm-6">
                        <div class="location-block_one-inner">
                            <div class="location-block_one-image">
                                <a href="#"><img src="/flight-assets/images/international-flight/4.png"
                                        alt="" /></a>
                            </div>
                            <div class="location-block_one-content">
                                <h5 class="location-block_one-heading"><a href="#">New York Flights</a></h5>
                                <div class="location-block_one-location">
                                    <div class="icon-box">from:
                                        <a class="bg-link" href="#">Delhi</a>,
                                        <a class="bg-link" href="#">Mumbai</a>,
                                        <a class="bg-link" href="#">Hyderabad</a>,
                                        <a class="bg-link" href="#">Chennai</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </section>

    <section class="achivements-one">
        <div class="auto-container">
            <!-- Sec Title -->
            <div class="sec-title_two">
                <div class="title">Discounts For You</div>
            </div>

            <div class="achivement-carousel owl-carousel owl-theme">

                <!-- Achivement Block One -->
                <div class="achivement-block_one">
                    <img src="/flight-assets/images/discount/1.jpg" class="img-fluid" alt="...">
                </div>

                <!-- Achivement Block One -->
                <div class="achivement-block_one">
                    <img src="/flight-assets/images/discount/2.jpg" class="img-fluid" alt="...">
                </div>

                <!-- Achivement Block One -->
                <div class="achivement-block_one">
                    <img src="/flight-assets/images/discount/3.jpg" class="img-fluid" alt="...">
                </div>

                <!-- Achivement Block One -->
                <div class="achivement-block_one">
                    <img src="/flight-assets/images/discount/4.jpg" class="img-fluid" alt="...">
                </div>

                <!-- Achivement Block One -->
                <div class="achivement-block_one">
                    <img src="/flight-assets/images/discount/5.jpg" class="img-fluid" alt="...">
                </div>

            </div>
        </div>
    </section>

    <!-- Popular Hotels -->
    <section class="popular-hotels gallery-five">
        <div class="auto-container">
            <div class="sec-title_two">
                <div class="title">Popular Hotels</div>
            </div>
            <!-- Column -->
            <div class="column col-lg-12 col-md-12 col-sm-12">
                <div class="popular-hotels_outer">
                    <div class="row">

                        <!-- Hotel Block One -->
                        <div class="hotel-block_one col-md-3">
                            <div class="hotel-block_one-inner">
                                <div class="hotel-block_one-image">
                                    <div class="rating">
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                    </div>
                                    <a href="#"><img src="/flight-assets/images/resource/hotel-1.jpg"
                                            alt="" /></a>
                                </div>
                                <div class="hotel-block_one-content">
                                    <h5 class="hotel-block_one-heading"><a href="#">Grand
                                            Elysée</a></h5>
                                    <div class="hotel-block_one-location">Paris, France</div>
                                    <div class="hotel-block_one-price">$ 350 / night</div>
                                </div>
                            </div>
                        </div>

                        <!-- Hotel Block One -->
                        <div class="hotel-block_one col-md-3">
                            <div class="hotel-block_one-inner">
                                <div class="hotel-block_one-image">
                                    <div class="rating">
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                    </div>
                                    <a href="#"><img src="/flight-assets/images/resource/hotel-2.jpg"
                                            alt="" /></a>
                                </div>
                                <div class="hotel-block_one-content">
                                    <h5 class="hotel-block_one-heading"><a href="#">Seaside
                                            Santorini</a></h5>
                                    <div class="hotel-block_one-location">Santorini, Greece</div>
                                    <div class="hotel-block_one-price">$ 250 / night</div>
                                </div>
                            </div>
                        </div>

                        <!-- Hotel Block One -->
                        <div class="hotel-block_one col-md-3">
                            <div class="hotel-block_one-inner">
                                <div class="hotel-block_one-image">
                                    <div class="rating">
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                    </div>
                                    <a href="#"><img src="/flight-assets/images/resource/hotel-3.jpg"
                                            alt="" /></a>
                                </div>
                                <div class="hotel-block_one-content">
                                    <h5 class="hotel-block_one-heading"><a href="#">Imperial
                                            Palace</a></h5>
                                    <div class="hotel-block_one-location">Istanbul, Turkey</div>
                                    <div class="hotel-block_one-price">$ 400 / night</div>
                                </div>
                            </div>
                        </div>

                        <!-- Hotel Block One -->
                        <div class="col-md-3">
                            <div class="hotel-block_one-inner">
                                <div class="hotel-block_one-image">
                                    <div class="rating">
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                    </div>
                                    <a href="#"><img src="/flight-assets/images/resource/hotel-4.jpg"
                                            alt="" /></a>
                                </div>
                                <div class="hotel-block_one-content">
                                    <h5 class="hotel-block_one-heading"><a href="#">Island
                                            Paradise</a></h5>
                                    <div class="hotel-block_one-location">Bali, Indonesia</div>
                                    <div class="hotel-block_one-price">$ 450 / night</div>
                                </div>
                            </div>
                        </div>

                        <!-- Hotel Block One -->
                        <div class="hotel-block_one col-md-3">
                            <div class="hotel-block_one-inner">
                                <div class="hotel-block_one-image">
                                    <div class="rating">
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                    </div>
                                    <a href="#"><img src="/flight-assets/images/resource/hotel-1.jpg"
                                            alt="" /></a>
                                </div>
                                <div class="hotel-block_one-content">
                                    <h5 class="hotel-block_one-heading"><a href="#">Grand
                                            Elysée</a></h5>
                                    <div class="hotel-block_one-location">Paris, France</div>
                                    <div class="hotel-block_one-price">$ 350 / night</div>
                                </div>
                            </div>
                        </div>

                        <!-- Hotel Block One -->
                        <div class="hotel-block_one col-md-3">
                            <div class="hotel-block_one-inner">
                                <div class="hotel-block_one-image">
                                    <div class="rating">
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                    </div>
                                    <a href="#"><img src="/flight-assets/images/resource/hotel-2.jpg"
                                            alt="" /></a>
                                </div>
                                <div class="hotel-block_one-content">
                                    <h5 class="hotel-block_one-heading"><a href="#">Seaside
                                            Santorini</a></h5>
                                    <div class="hotel-block_one-location">Santorini, Greece</div>
                                    <div class="hotel-block_one-price">$ 250 / night</div>
                                </div>
                            </div>
                        </div>

                        <!-- Hotel Block One -->
                        <div class="hotel-block_one col-md-3">
                            <div class="hotel-block_one-inner">
                                <div class="hotel-block_one-image">
                                    <div class="rating">
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                    </div>
                                    <a href="#"><img src="/flight-assets/images/resource/hotel-3.jpg"
                                            alt="" /></a>
                                </div>
                                <div class="hotel-block_one-content">
                                    <h5 class="hotel-block_one-heading"><a href="#">Imperial
                                            Palace</a></h5>
                                    <div class="hotel-block_one-location">Istanbul, Turkey</div>
                                    <div class="hotel-block_one-price">$ 400 / night</div>
                                </div>
                            </div>
                        </div>

                        <!-- Hotel Block One -->
                        <div class="hotel-block_one col-md-3">
                            <div class="hotel-block_one-inner">
                                <div class="hotel-block_one-image">
                                    <div class="rating">
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                    </div>
                                    <a href="#"><img src="/flight-assets/images/resource/hotel-4.jpg"
                                            alt="" /></a>
                                </div>
                                <div class="hotel-block_one-content">
                                    <h5 class="hotel-block_one-heading">
                                        <a href="#">Island
                                            Paradise</a>
                                    </h5>
                                    <div class="hotel-block_one-location">Bali, Indonesia</div>
                                    <div class="hotel-block_one-price">$ 450 / night</div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                <!-- Pagination Outer -->

            </div>

        </div>
    </section>
    <!-- End Popular Hotels -->

    <section class="feature-one" style="background-image: url(/flight-assets/images/feature1.png)">
        <div class="auto-container">
            <div class="row">
                <div class="col-md-10 mx-auto">
                    <div class="sec-title_two">
                        <div class="title">Book Domestic and International Flight Tickets</div>
                    </div>
                    <p class="lh-lg text-center text-white mb-0">
                        Planning a trip? Your search for booking flight tickets ends with MK Global, which provides
                        numerous exceptional benefits in addition to offering cost-effective airfare on major routes
                        throughout the year. Booking flights is more convenient than ever, thanks to our improved,
                        user-friendly interface on both our app and website, complete with a plethora of additional
                        features and payment choices.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="why-choose-us">
        <div class="auto-container">
            <div class="sec-title_two">
                <div class="title">Why Choose Us</div>
            </div>
            <div class="row y-gap-40 justify-between pt-50">
                <div class="col-lg-4 col-sm-6">
                    <div class="featureIcon -type-1 ">
                        <div class="d-flex justify-center"><img src="/flight-assets/images/why/1.svg" alt="image"
                                class="js-lazy"></div>
                        <div class="text-center">
                            <h4 class="">Best Price Guarantee</h4>
                            <p class="">Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6">
                    <div class="featureIcon -type-1 ">
                        <div class="d-flex justify-center"><img src="/flight-assets/images/why/2.svg" alt="image"
                                class="js-lazy"></div>
                        <div class="text-center">
                            <h4 class="">Easy &amp; Quick Booking</h4>
                            <p class="">Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6">
                    <div class="featureIcon -type-1 ">
                        <div class="d-flex justify-center"><img src="/flight-assets/images/why/3.svg" alt="image"
                                class="js-lazy"></div>
                        <div class="text-center">
                            <h4 class="">Customer Care 24/7</h4>
                            <p class="">Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="gallery-three packages-section w-100 float-start">
        <div class="bg-layer" style="background-image: url/flight-assets/images/background/pattern-1.png)"></div>
        <div class="auto-container">
            <div class="sec-title_two">
                <div class="title">Travel Packages</div>
            </div>

            <div class="gallery-carousel-three owl-theme owl-carousel">

                <div class="package-block">
                    <div class="inner-box">
                        <div class="image-box">
                            <div class="image">
                                <a href="#"><img src="/flight-assets/images/destinations/italy.jpg"
                                        alt="Italy"></a>
                            </div>
                        </div>
                        <div class="lower-box">
                            <div class="p-icon">
                                <img src="/flight-assets/images/icons/t-icon-9.png" alt="">
                                <span class="icon flaticon-family"></span>
                            </div>
                            <div class="location">Italy</div>
                            <h5><a href="#">Romantic Venice, The City of Canals and Love</a></h5>
                            <div class="info clearfix">
                                <div class="duration">
                                    <i class='bx bxs-time'></i> 5 Days 6 Nights
                                </div>
                                <div class="persons"><i class='bx bxs-user'></i> 2</div>
                            </div>
                            <div class="bottom-box clearfix">
                                <div class="rating">
                                    <a href="#" class="theme-btn"><i class='bx bxs-star'></i><strong>4.8</strong>
                                        &ensp;<span class="count">1260 Reviews</span></a>
                                </div>
                                <p class="price">Start from &ensp;<span class="amount">$199</span></p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="package-block">
                    <div class="inner-box">
                        <div class="image-box">
                            <div class="image">
                                <a href="#"><img src="/flight-assets/images/destinations/egypt.jpg"
                                        alt="Egypt"></a>
                            </div>
                        </div>
                        <div class="lower-box">
                            <div class="p-icon">
                                <img src="/flight-assets/images/icons/t-icon-3.png" alt="">
                                <span class="icon flaticon-adventure"></span>
                            </div>
                            <div class="location">Egypt</div>
                            <h5><a href="#">Unraveling Ancient Wonders, Exploring Egypt</a></h5>
                            <div class="info clearfix">
                                <div class="duration">
                                    <i class='bx bxs-time'></i> 3 Days 4 Nights
                                </div>
                                <div class="persons"><i class='bx bxs-user'></i> 8</div>
                            </div>
                            <div class="bottom-box clearfix">
                                <div class="rating">
                                    <a href="#" class="theme-btn"><i class='bx bxs-star'></i><strong>4.4</strong>
                                        &ensp;<span class="count">2190 Reviews</span></a>
                                </div>
                                <p class="price">Start from &ensp;<span class="amount">$399</span></p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="package-block">
                    <div class="inner-box">
                        <div class="image-box">
                            <div class="image">
                                <a href="#"><img src="/flight-assets/images/destinations/canada.jpg"
                                        alt="Canada"></a>
                            </div>
                        </div>
                        <div class="lower-box">
                            <div class="p-icon">
                                <img src="/flight-assets/images/icons/t-icon-1.png" alt="">
                                <span class="icon flaticon-adventure"></span>
                            </div>
                            <div class="location">Canada</div>
                            <h5><a href="#">Adventure in the Canadian Rockies, Majesty
                                    Unleashed</a></h5>
                            <div class="info clearfix">
                                <div class="duration">
                                    <i class='bx bxs-time'></i> 5 Days 6 Nights
                                </div>
                                <div class="persons"><i class='bx bxs-user'></i> 12</div>
                            </div>
                            <div class="bottom-box clearfix">
                                <div class="rating">
                                    <a href="#" class="theme-btn"><i class='bx bxs-star'></i><strong>4.8</strong>
                                        &ensp;<span class="count">4210 Reviews</span></a>
                                </div>
                                <p class="price">Start from &ensp;<span class="amount">$329</span></p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="package-block">
                    <div class="inner-box">
                        <div class="image-box">
                            <div class="image">
                                <a href="#"><img src="/flight-assets/images/destinations/maldives.jpg"
                                        alt="Maldives"></a>
                            </div>
                        </div>
                        <div class="lower-box">
                            <div class="p-icon">
                                <img src="/flight-assets/images/icons/t-icon-2.png" alt="">
                                <span class="icon flaticon-family"></span>
                            </div>
                            <div class="location">Maldives</div>
                            <h5><a href="#">Unveiling the Serenity of Maldivian Islands</a></h5>
                            <div class="info clearfix">
                                <div class="duration">
                                    <i class='bx bxs-time'></i> 5 Days 6 Nights
                                </div>
                                <div class="persons"><i class='bx bxs-user'></i> 2</div>
                            </div>
                            <div class="bottom-box clearfix">
                                <div class="rating">
                                    <a href="#" class="theme-btn"><i class='bx bxs-star'></i><strong>4.9</strong>
                                        &ensp;<span class="count">5330 Reviews</span></a>
                                </div>
                                <p class="price">Start from &ensp;<span class="amount">$699</span></p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="package-block">
                    <div class="inner-box">
                        <div class="image-box">
                            <div class="image">
                                <a href="#"><img src="/flight-assets/images/destinations/morocco.jpg"
                                        alt="Morocco"></a>
                            </div>
                        </div>
                        <div class="lower-box">
                            <div class="p-icon">
                                <img src="/flight-assets/images/icons/t-icon-3.png" alt="">
                                <span class="icon flaticon-chinese-temple-1"></span>
                            </div>
                            <div class="location">Morocco</div>
                            <h5><a href="#">Marrakech, A Tapestry of Colors and Culture</a></h5>
                            <div class="info clearfix">
                                <div class="duration">
                                    <i class='bx bxs-time'></i> 5 Days 6 Nights
                                </div>
                                <div class="persons"><i class='bx bxs-user'></i> 4</div>
                            </div>
                            <div class="bottom-box clearfix">
                                <div class="rating">
                                    <a href="#" class="theme-btn"><i class='bx bxs-star'></i><strong>4.7</strong>
                                        &ensp;<span class="count">3610 Reviews</span></a>
                                </div>
                                <p class="price">Start from &ensp;<span class="amount">$359</span></p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="package-block">
                    <div class="inner-box">
                        <div class="image-box">
                            <div class="image">
                                <a href="#"><img src="/flight-assets/images/destinations/australia.jpg"
                                        alt="Australia"></a>
                            </div>
                        </div>
                        <div class="lower-box">
                            <div class="p-icon">
                                <img src="/flight-assets/images/icons/t-icon-1.png" alt="">
                                <span class="icon flaticon-adventure"></span>
                            </div>
                            <div class="location">Australia</div>
                            <h5><a href="#">Enchanting Great Barrier Reef, Aquatic Wonderland</a>
                            </h5>
                            <div class="info clearfix">
                                <div class="duration">
                                    <i class='bx bxs-time'></i> 5 Days 6 Nights
                                </div>
                                <div class="persons"><i class='bx bxs-user'></i> 12</div>
                            </div>
                            <div class="bottom-box clearfix">
                                <div class="rating">
                                    <a href="#" class="theme-btn"><i class='bx bxs-star'></i><strong>4.5</strong>
                                        &ensp;<span class="count">7278 Reviews</span></a>
                                </div>
                                <p class="price">Start from &ensp;<span class="amount">$199</span></p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="package-block">
                    <div class="inner-box">
                        <div class="image-box">
                            <div class="image">
                                <a href="#"><img src="/flight-assets/images/destinations/japan.jpg"
                                        alt="Japan"></a>
                            </div>
                        </div>
                        <div class="lower-box">
                            <div class="p-icon">
                                <img src="/flight-assets/images/icons/t-icon-2.png" alt="">
                                <span class="icon flaticon-chinese-temple-1"></span>
                            </div>
                            <div class="location">Japan</div>
                            <h5><a href="#">Captivating Tokyo, Serenity and Tradition Unite</a>
                            </h5>
                            <div class="info clearfix">
                                <div class="duration">
                                    <i class='bx bxs-time'></i> 7 Days 8 Nights
                                </div>
                                <div class="persons"><i class='bx bxs-user'></i> 14</div>
                            </div>
                            <div class="bottom-box clearfix">
                                <div class="rating">
                                    <a href="#" class="theme-btn"><i class='bx bxs-star'></i><strong>4.8</strong>
                                        &ensp;<span class="count">3890 Reviews</span></a>
                                </div>
                                <p class="price">Start from &ensp;<span class="amount">$799</span></p>
                            </div>
                        </div>
                    </div>
                </div>



            </div>

        </div>
    </section>

    <section class="cta-one w-100 float-start">
        <div class="auto-container">
            <!-- Title Box -->
            <div class="cta-one_title-box">
                <h1 class="cta-one_heading">start your adventure</h1>
                <div class="cta-one_text">Sign up for our newsletter and receive exclusive travel deals, insider
                    tips, and destination <br> inspiration. Don't miss out on the adventure - join our mailing list
                    today!</div>

                <!-- Subscribe Box -->
                <div class="row">
                    <div class="col-md-8 mx-auto">
                        <div class="subscribe-box">
                            <form method="post" action="#">
                                <div class="form-group">
                                    <input type="email" name="email" value=""
                                        placeholder="Enter your email address here ..." required=""
                                        fdprocessedid="pmysom">
                                    <button class="submit-btn theme-btn">
                                        Subscribe
                                    </button>
                                </div>
                            </form>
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
    {{-- <script>
        let adults = $('.adults');
        let children = $('.children');
        let infants = $('.infants');
        let seat = $('.seat');
        $(document).ready(function() {
            let passengerInfo = parseInt(adults.val() || 0) + parseInt(children.val() || 0) + parseInt(infants
                    .val() || 0) +
                ' traveller(s), ' + seat.val();
            $('.toggleButton1').val(passengerInfo);
            // $('.departureate"]')
            flatpickr(".flatpickr", {
                dateFormat: "d/m/Y",
            });
        });
        adults.add(children).add(infants).add(seat).on('change', function() {
            let passengerInfo = parseInt(adults.val() || 0) + parseInt(children.val() || 0) + parseInt(infants
                    .val() || 0) +
                ' traveller(s), ' + seat.val();
            $('.toggleButton1').val(passengerInfo);
        });
    </script> --}}
    <script>
        $(document).ready(function() {
            function updatePassengerInfo(selector, adults, children, infants, seat) {
                let passengerInfo =
                    `${parseInt(adults.val() || 0) + parseInt(children.val() || 0) + parseInt(infants.val() || 0)} traveller(s), ${seat.val()}`;
                $(selector).val(passengerInfo);
            }

            // Initialize flatpickr
            flatpickr(".flatpickr", {
                dateFormat: "d/m/Y",
            });

            // One-way form
            let oneWayAdults = $('.one-way-adults');
            let oneWayChildren = $('.one-way-children');
            let oneWayInfants = $('.one-way-infants');
            let oneWaySeat = $('.one-way-seat');
            updatePassengerInfo('.one-way-toggle', oneWayAdults, oneWayChildren, oneWayInfants, oneWaySeat);

            oneWayAdults.add(oneWayChildren).add(oneWayInfants).add(oneWaySeat).on('change', function() {
                updatePassengerInfo('.one-way-toggle', oneWayAdults, oneWayChildren, oneWayInfants,
                    oneWaySeat);
            });

            // Round-trip form
            let roundTripAdults = $('.round-trip-adults');
            let roundTripChildren = $('.round-trip-children');
            let roundTripInfants = $('.round-trip-infants');
            let roundTripSeat = $('.round-trip-seat');
            updatePassengerInfo('.round-trip-toggle', roundTripAdults, roundTripChildren, roundTripInfants,
                roundTripSeat);

            roundTripAdults.add(roundTripChildren).add(roundTripInfants).add(roundTripSeat).on('change',
                function() {
                    updatePassengerInfo('.round-trip-toggle', roundTripAdults, roundTripChildren,
                        roundTripInfants, roundTripSeat);
                });
            // multi-city form
            let multiCityAdults = $('.multi-city-adults');
            let multiCityChildren = $('.multi-city-children');
            let multiCityInfants = $('.multi-city-infants');
            let multiCitySeat = $('.multi-city-seat');
            updatePassengerInfo('.multi-city-toggle', multiCityAdults, multiCityChildren, multiCityInfants,
                multiCitySeat);

            multiCityAdults.add(multiCityChildren).add(multiCityInfants).add(multiCitySeat).on('change',
                function() {
                    updatePassengerInfo('.multi-city-toggle', multiCityAdults, multiCityChildren,
                        multiCityInfants, multiCitySeat);
                });

            $('#addMultiCity').on('click', function() {
                let newRow = $('.itenraryRow:first').clone();

                newRow.find('select').val('');
                newRow.find('input.flatpickr').val('');

                newRow.insertAfter('.itenraryRow:last');

                flatpickr(newRow.find('.flatpickr'), {
                    dateFormat: "d/m/Y",
                });
                newRow.find('.select-location').select2({
                    matcher: function(params, data) {
                        if ($.trim(params.term) === '') {
                            return data;
                        }
                        if (data.text.toLowerCase().includes(params.term.toLowerCase()) ||
                            data.element.value.toLowerCase().includes(params.term.toLowerCase())
                        ) {
                            return data;
                        }
                        return null;
                    }
                })
            });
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
@endsection
