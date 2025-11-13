@extends('flight.layouts.main')
@section('title', 'Landing Page')
@section('keywords')
@section('description')
@section('styles')
@endsection
@section('schema')
@endsection
@section('content')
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
                                        <input class="flatpickr" type="text" name="calendar" placeholder="Select Date">
                                    </div>
                                </div>
                                <div class="col form-group">
                                    <div class="form-group_inner">
                                        <label>Return Date</label>
                                        <input class="flatpickr" type="text" name="calendar" placeholder="Select Date">
                                    </div>
                                </div>

                                <div class="col form-group">
                                    <div class="form-group_inner">
                                        <label>Traveller(s), Class, Room(s)</label>
                                        <input type="text" data-bs-toggle="collapse" data-bs-target="#traveller1"
                                            name="text" placeholder="Traveller(s), Class"
                                            value="5 Traveller, Economy, 2 Room(s)" class="toggleButton1">
                                        <div class="drop-down collapse" id="traveller1">
                                            <div class="form-group">
                                                <div class="w-100 float-start">

                                                    <p class="fw-bold mb-1">Room 1:</p>

                                                    <div class="d-flex justify-content-between gap-1">
                                                        <div class="item">
                                                            <label><small>Adult Above 12 years</small></label>
                                                            <div class="number">
                                                                <span class="minus">-</span>
                                                                <input type="text" value="1">
                                                                <span class="plus">+</span>
                                                            </div>
                                                        </div>
                                                        <div class="item">
                                                            <label><small>Child Below 12 years</small></label>
                                                            <div class="number">
                                                                <span class="minus">-</span>
                                                                <input type="text" value="0">
                                                                <span class="plus">+</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="d-flex justify-content-between gap-1">
                                                        <div class="item w-100">
                                                            <label><small>Age(s) of Children</small></label>
                                                            <div class="row gx-1">
                                                                <div class="col-3">
                                                                    <select class="form-control select-default">
                                                                        <option value="-1" selected="selected">Select
                                                                        </option>
                                                                        <option value="0">&lt;1</option>
                                                                        <option value="1">1</option>
                                                                        <option value="2">2</option>
                                                                        <option value="3">3</option>
                                                                        <option value="4">4</option>
                                                                        <option value="5">5</option>
                                                                        <option value="6">6</option>
                                                                        <option value="7">7</option>
                                                                        <option value="8">8</option>
                                                                        <option value="9">9</option>
                                                                        <option value="10">10</option>
                                                                        <option value="11">11</option>
                                                                        <option value="12">12</option>
                                                                    </select>

                                                                </div>
                                                                <div class="col-3">
                                                                    <select class="form-control select-default">
                                                                        <option value="-1" selected="selected">Select
                                                                        </option>
                                                                        <option value="0">&lt;1</option>
                                                                        <option value="1">1</option>
                                                                        <option value="2">2</option>
                                                                        <option value="3">3</option>
                                                                        <option value="4">4</option>
                                                                        <option value="5">5</option>
                                                                        <option value="6">6</option>
                                                                        <option value="7">7</option>
                                                                        <option value="8">8</option>
                                                                        <option value="9">9</option>
                                                                        <option value="10">10</option>
                                                                        <option value="11">11</option>
                                                                        <option value="12">12</option>
                                                                    </select>

                                                                </div>
                                                                <div class="col-3">
                                                                    <select class="form-control select-default">
                                                                        <option value="-1" selected="selected">Select
                                                                        </option>
                                                                        <option value="0">&lt;1</option>
                                                                        <option value="1">1</option>
                                                                        <option value="2">2</option>
                                                                        <option value="3">3</option>
                                                                        <option value="4">4</option>
                                                                        <option value="5">5</option>
                                                                        <option value="6">6</option>
                                                                        <option value="7">7</option>
                                                                        <option value="8">8</option>
                                                                        <option value="9">9</option>
                                                                        <option value="10">10</option>
                                                                        <option value="11">11</option>
                                                                        <option value="12">12</option>
                                                                    </select>

                                                                </div>
                                                                <div class="col-3">
                                                                    <select class="form-control select-default">
                                                                        <option value="-1" selected="selected">Select
                                                                        </option>
                                                                        <option value="0">&lt;1</option>
                                                                        <option value="1">1</option>
                                                                        <option value="2">2</option>
                                                                        <option value="3">3</option>
                                                                        <option value="4">4</option>
                                                                        <option value="5">5</option>
                                                                        <option value="6">6</option>
                                                                        <option value="7">7</option>
                                                                        <option value="8">8</option>
                                                                        <option value="9">9</option>
                                                                        <option value="10">10</option>
                                                                        <option value="11">11</option>
                                                                        <option value="12">12</option>
                                                                    </select>

                                                                </div>
                                                            </div>
                                                        </div>

                                                    </div>

                                                    <p class="fw-bold mb-1">Room 2:</p>
                                                    <div class="d-flex justify-content-between gap-1">
                                                        <div class="item">
                                                            <label><small>Adult Above 12 years</small></label>
                                                            <div class="number">
                                                                <span class="minus">-</span>
                                                                <input type="text" value="1">
                                                                <span class="plus">+</span>
                                                            </div>
                                                        </div>
                                                        <div class="item">
                                                            <label><small>Child Below 12 years</small></label>
                                                            <div class="number">
                                                                <span class="minus">-</span>
                                                                <input type="text" value="0">
                                                                <span class="plus">+</span>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="row gx-2">
                                                        <div class="col text-start">
                                                            <button class="btn-style-two theme-btn btn-sm w-100">
                                                                <span class="btn-wrap">
                                                                    <span class="text-one">Add Room</span>
                                                                    <span class="text-two">Add Room</span>
                                                                </span>
                                                            </button>
                                                        </div>
                                                        <div class="col text-start">
                                                            <button class="btn-style-two theme-btn btn-sm bg-dark w-100">
                                                                <span class="btn-wrap">
                                                                    <span class="text-one">Remove Room</span>
                                                                    <span class="text-two">Remove Room</span>
                                                                </span>
                                                            </button>
                                                        </div>
                                                    </div>

                                                    <div class="row mt-2">
                                                        <div class="col">
                                                            <select class="form-control select-default">
                                                                <option>Class</option>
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

                        </div>
                        <!-- End Travel Form -->
                    </div>

                </div>
            </div>
        </div>
    </div>

    <section class="gallery-one">
        <div class="auto-container">
            <!-- Sec Title Two -->
            <div class="sec-title_two">
                <div class="title">Top Flight Routes</div>
            </div>
            <!-- MixitUp Galery -->
            <div class="mixitup-gallery">
                <div class="row clearfix">
                    <!-- Location Block One -->
                    <div class="location-block_one mix all city nature col-lg-3 col-md-6 col-sm-6">
                        <div class="location-block_one-inner">
                            <div class="location-block_one-image">
                                <a href="#"><img src="/flight-assets/images/domestic-flight/1.png" alt=""></a>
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
                                <a href="#"><img src="/flight-assets/images/domestic-flight/2.png" alt=""></a>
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
                                <a href="#"><img src="/flight-assets/images/domestic-flight/3.png" alt=""></a>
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
                                <a href="#"><img src="/flight-assets/images/domestic-flight/4.png" alt=""></a>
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

    <section class="pt-0 bg-white">

        <div class="auto-container">
            <div class="w-100 float-start p-4 p-md-5 rounded-4 feature-one transfer-feature-banner"
                style="background-image: url(/flight-assets/images/hotelfeature3.png)">
                <div class="row">
                    <div class="col-xl-8">
                        <div class="sec-title_two text-start mb-4">
                            <div class="title">Why Book Transfer with MK Global?</div>
                        </div>
                        <p class="lh-lg text-white mb-0">
                            We Guaranteeing a smooth and stress-free shift from one place to another, we focus on meeting
                            your travel demands with top-notch service. As a prominent transfer service, we are committed to
                            maintaining exceptional standards and providing outstanding customer care.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
@section('scripts')

@endsection
