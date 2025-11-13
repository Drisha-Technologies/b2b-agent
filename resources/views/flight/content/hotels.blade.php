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
        <div class="banner-one_image-layer" style="background-image: url(/flight-assets/images/hotelbanner.png)"></div>
        <div class="auto-container">
            <!-- Content Column -->
            <div class="banner-one_content">
                <div class="banner-one_content-inner">

                    <h1 class="banner-one_heading">RESERVE YOUR HOTEL STAY ONLINE</h1>

                    <!-- Form Box -->
                    <div class="banner-one_form-box">
                        <!-- Travel Form -->
                        <div class="travel-form">

                            <div class="tab-content" id="pills-tabContent">
                                <form method="post" action="#">

                                    <div class="row mb-3">

                                        <div class="col form-group">
                                            <div class="form-group_inner">
                                                <label>Select City, Location or Hotel Name</label>
                                                <select class="select-location" required="">
                                                    <option value="0">New Delhi, Delhi, India (4138 hotels)</option>
                                                    <option value="1">Bangalore, Karnataka, India (3424 hotels)
                                                    </option>
                                                    <option value="2">Mumbai, Maharashtra, India (2145 hotels)</option>
                                                    <option value="3">Pune, Maharashtra, India (1767 hotels)</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col form-group">
                                            <div class="form-group_inner">
                                                <label>Check-In</label>
                                                <input class="flatpickr" type="text" name="calendar"
                                                    placeholder="Select Date">
                                            </div>
                                        </div>

                                        <div class="col form-group">
                                            <div class="form-group_inner">
                                                <label>Check-Out</label>
                                                <input class="flatpickr" type="text" name="calendar"
                                                    placeholder="Select Date">
                                            </div>
                                        </div>

                                        <div class="col form-group">
                                            <div class="form-group_inner">
                                                <label>Traveller and Hotel</label>
                                                <input type="text" data-bs-toggle="collapse" data-bs-target="#traveller1"
                                                    name="text" placeholder="Traveller(s), Class"
                                                    value="2 Travellers, 1 Room" class="toggleButton1">
                                                <div class="drop-down collapse" id="traveller1">
                                                    <div class="form-group">
                                                        <div class="w-100 float-start">

                                                            <p class="fw-bold mb-1">Room 1:</p>

                                                            <div class="d-flex justify-content-between gap-1">
                                                                <div class="item">
                                                                    <label><small>Adult Above 12 years</small></label>
                                                                    <div class="number">
                                                                        <span class="minus">-</span>
                                                                        <input type="text" value="1" />
                                                                        <span class="plus">+</span>
                                                                    </div>
                                                                </div>
                                                                <div class="item">
                                                                    <label><small>Child Below 12 years</small></label>
                                                                    <div class="number">
                                                                        <span class="minus">-</span>
                                                                        <input type="text" value="0" />
                                                                        <span class="plus">+</span>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <p class="fw-bold mb-1">Room 2:</p>

                                                            <div class="d-flex justify-content-between gap-1">
                                                                <div class="item">
                                                                    <label><small>Adult Above 12 years</small></label>
                                                                    <div class="number">
                                                                        <span class="minus">-</span>
                                                                        <input type="text" value="1" />
                                                                        <span class="plus">+</span>
                                                                    </div>
                                                                </div>
                                                                <div class="item">
                                                                    <label><small>Child Below 12 years</small></label>
                                                                    <div class="number">
                                                                        <span class="minus">-</span>
                                                                        <input type="text" value="0" />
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
                                                                    <button
                                                                        class="btn-style-two theme-btn btn-sm bg-dark w-100">
                                                                        <span class="btn-wrap">
                                                                            <span class="text-one">Remove Room</span>
                                                                            <span class="text-two">Remove Room</span>
                                                                        </span>
                                                                    </button>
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

                                </form>
                            </div>

                        </div>
                        <!-- End Travel Form -->
                    </div>

                </div>
            </div>
        </div>
    </div>

    <section class="achivements-one">
        <div class="auto-container">
            <!-- Sec Title -->
            <div class="sec-title_two">
                <div class="title">Hotel Discounts For You</div>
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
                        <div class="hotel-block_one col-lg-3 col-md-4 col-sm-6">
                            <div class="hotel-block_one-inner">
                                <div class="hotel-block_one-image">
                                    <div class="rating">
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                    </div>
                                    <a href="#"><img src="/flight-assets/images/resource/hotel-1.jpg" alt="" /></a>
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
                        <div class="hotel-block_one col-lg-3 col-md-4 col-sm-6">
                            <div class="hotel-block_one-inner">
                                <div class="hotel-block_one-image">
                                    <div class="rating">
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                    </div>
                                    <a href="#"><img src="/flight-assets/images/resource/hotel-2.jpg" alt="" /></a>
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
                        <div class="hotel-block_one col-lg-3 col-md-4 col-sm-6">
                            <div class="hotel-block_one-inner">
                                <div class="hotel-block_one-image">
                                    <div class="rating">
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                    </div>
                                    <a href="#"><img src="/flight-assets/images/resource/hotel-3.jpg" alt="" /></a>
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
                        <div class="hotel-block_one col-lg-3 col-md-4 col-sm-6">
                            <div class="hotel-block_one-inner">
                                <div class="hotel-block_one-image">
                                    <div class="rating">
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                    </div>
                                    <a href="#"><img src="/flight-assets/images/resource/hotel-4.jpg" alt="" /></a>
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
                        <div class="hotel-block_one col-lg-3 col-md-4 col-md-6 col-sm-6">
                            <div class="hotel-block_one-inner">
                                <div class="hotel-block_one-image">
                                    <div class="rating">
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                    </div>
                                    <a href="#"><img src="/flight-assets/images/resource/hotel-1.jpg" alt="" /></a>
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
                        <div class="hotel-block_one col-lg-3 col-md-4 col-md-6 col-sm-6">
                            <div class="hotel-block_one-inner">
                                <div class="hotel-block_one-image">
                                    <div class="rating">
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                    </div>
                                    <a href="#"><img src="/flight-assets/images/resource/hotel-2.jpg" alt="" /></a>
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
                        <div class="hotel-block_one col-lg-3 col-md-4 col-md-6 col-sm-6">
                            <div class="hotel-block_one-inner">
                                <div class="hotel-block_one-image">
                                    <div class="rating">
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                    </div>
                                    <a href="#"><img src="/flight-assets/images/resource/hotel-3.jpg" alt="" /></a>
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
                        <div class="hotel-block_one col-lg-3 col-md-4 col-md-6 col-sm-6">
                            <div class="hotel-block_one-inner">
                                <div class="hotel-block_one-image">
                                    <div class="rating">
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                    </div>
                                    <a href="#"><img src="/flight-assets/images/resource/hotel-4.jpg" alt="" /></a>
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

    <section class="feature-one" style="background-image: url(/flight-assets/images/hotelfeature1.png)">

        <div class="auto-container">
            <div class="row">
                <div class="col-md-10 mx-auto">
                    <div class="sec-title_two">
                        <div class="title">Why to book Hotels Online with MK Global</div>
                    </div>
                    <p class="lh-lg text-center text-white mb-0">
                        In the world after the pandemic, we have returned with a diverse collection of hotels in various
                        Indian cities, catering to both leisure and business travelers. MK Global, a brand known for
                        prioritizing your comfort and value for money, now provides an online hotel booking service that
                        ensures clean and sanitized rooms in hotels across India. Discover a range of enticing features such
                        as Clean Pass accommodations, travel promotions, and extended stay discounts, all designed to
                        inspire you to travel once more and book your hotel without any concerns.
                    </p>
                </div>
            </div>
        </div>
    </section>
@endsection
@section('scripts')

@endsection
