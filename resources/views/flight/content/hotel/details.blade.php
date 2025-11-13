@extends('flight.layouts.main')
@section('title', 'Landing Agent Signup')
@section('keywords')
@section('description')
@section('styles')
@endsection
@section('schema')
@endsection
@section('content')
    <div class="banner-one w-100 float-start">
        <div class="banner-one_image-layer" style="background-image: url(/flight-assets/images/hotelbanner.png)"></div>
        <div class="auto-container">
            <!-- Content Column -->
            <div class="banner-one_content">
                <div class="banner-one_content-inner">

                    <h1 class="banner-one_heading">Modify Your Search</h1>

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
                                                <input type="text" name="text" placeholder="Traveller(s), Class"
                                                    value="2 Travellers, 1 Room" class="toggleButton">
                                                <div class="drop-down toggleDiv">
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
                                                        <span class="text-one">Search Again</span>
                                                        <span class="text-two">Search Again</span>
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

    <section class="full hotel-detail w-100 float-start pb-3">
        <div class="auto-container">
            <div class="d-flex gap-3 justify-content-between align-items-center">
                <div class="hotel-name-header bxs hotel-name-header-pwa">
                    <h3 class="mb-0">Nexstay Aromiaa Villas</h3>
                    <p class="mb-0"><span>Baga ,Subway No. 176/1, Cudchar, Bardez, Near Club Cabana, </span>Goa, 403516
                    </p>
                </div>
                <div class="d-flex gap-3 align-items-center">
                    <div class="">
                        <p class="mb-0">
                            <span class="text-primary">Save <i class="bx bx-rupee"></i>4,260</span>
                            <del>
                                <i class="bx bx-rupee"></i>12,598
                            </del>
                        </p>
                        <h3 class="mb-0"><i class="bx bx-rupee"></i>8,338</h3>
                        <p class="mb-0">Price for 2 nights</p>
                    </div>
                    <div>
                        <a class="btn-style-two theme-btn px-2 py-2" href="#">
                            <div class="btn-wrap">
                                <span class="text-one">Choose Room</span>
                                <span class="text-two">Choose Room</span>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="hotel-detail_gallery pb-0 pt-0">
        <div class="auto-container">
            <div class="row clearfix">
                <div class="col-lg-9 col-md-9 col-sm-12">
                    <div class="image">
                        <a class="lightbox-image" href="images/gallery/48.jpg"><img src="/flight-assets/images/gallery/48.jpg"
                                alt="" /></a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-3 col-sm-12">
                    <div class="image">
                        <a class="lightbox-image" href="images/gallery/49.jpg"><img src="/flight-assets/images/gallery/49.jpg"
                                alt="" /></a>
                    </div>
                    <div class="image">
                        <a class="lightbox-image" href="images/gallery/50.jpg"><img src="/flight-assets/images/gallery/50.jpg"
                                alt="" /></a>
                    </div>
                    <div class="image">
                        <img src="/flight-assets/images/gallery/51.jpg" alt="" />
                        <div class="overlay-box">
                            <div class="overlay-inner">
                                <a class="lightbox-image" href="images/gallery/51.jpg">See All Photos</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End Hotel Detail -->

    <!-- Hotel Detail -->
    <section class="hotel-detail">
        <div class="auto-container">
            <div class="row clearfix">
                <!-- Left Column -->
                <div class="left-column col-lg-9 col-md-12 col-sm-12">
                    <h2>Advantages</h2>
                    <div class="clearfix">

                        <!-- Hotel Feature List -->
                        <div class="hotel-feature_list">
                            <span class="icon"><img src="/flight-assets/images/icons/hotel-detail-1.png" alt="" /></span>
                            Free Cancellation
                        </div>

                        <!-- Hotel Feature List -->
                        <div class="hotel-feature_list">
                            <span class="icon"><img src="/flight-assets/images/icons/hotel-detail-2.png" alt="" /></span>
                            Free Wifi
                        </div>

                        <!-- Hotel Feature List -->
                        <div class="hotel-feature_list">
                            <span class="icon"><img src="/flight-assets/images/icons/hotel-detail-3.png" alt="" /></span>
                            24x7 Security
                        </div>

                        <!-- Hotel Feature List -->
                        <div class="hotel-feature_list">
                            <span class="icon"><img src="/flight-assets/images/icons/hotel-detail-4.png" alt="" /></span>
                            24x7 Room service
                        </div>

                        <!-- Hotel Feature List -->
                        <div class="hotel-feature_list">
                            <span class="icon"><img src="/flight-assets/images/icons/hotel-detail-5.png" alt="" /></span>
                            2 Water Bottles
                        </div>

                        <!-- Hotel Feature List -->
                        <div class="hotel-feature_list">
                            <span class="icon"><img src="/flight-assets/images/icons/hotel-detail-6.png" alt="" /></span>
                            A/C Rooms, Power back up
                        </div>

                        <!-- Hotel Feature List -->
                        <div class="hotel-feature_list">
                            <span class="icon"><img src="/flight-assets/images/icons/hotel-detail-7.png" alt="" /></span>
                            24x7 H/C water
                        </div>

                        <!-- Hotel Feature List -->
                        <div class="hotel-feature_list">
                            <span class="icon"><img src="/flight-assets/images/icons/hotel-detail-8.png" alt="" /></span>
                            DTH services
                        </div>

                    </div>
                    <h2>Overview</h2>
                    <p>
                        The Nanee Suites is a luxury hotel located at a distance of 5 km from Great India Palace. It
                        features Wi-Fi connectivity.This New Delhi hotel has 3 floors and accommodates 20 well-furnished
                        rooms equipped with a cable television, telephone and an attached bathroom with hot and cold water
                        facility.Guests can enjoy a variety of cuisines at the restaurant. The bar serves exotic drinks with
                        snacks. A swimming pool and lounge is available at the hotel. Other facilities like a business
                        centre, laundry and room service are available at this property.New Delhi Railway Station is 13 km
                        and IGI Airport is 18 km away from the hotel. Akshardham Palace (8 km) and Red Fort (10 km) are the
                        famous nearby tourist attractions from this property.
                    </p>

                    <div class="hotel-detail_policies">
                        <h4>Advantages</h4>
                        <ul class="tour-detail-two_options p-4 border rounded-5 bg-white">
                            <li>Hotel Staff and Guest's body temperature monitored at hotel entry points. Refused entry if
                                the temperature is above 99.1 ( F ) degree Fahrenheit.</li>
                            <li>Hotels are advised to keep sanitizer in room and face mask in every room for guest use.</li>
                            <li>Every hotel staff to have Aarogya Setu App as advised by Govt.</li>
                            <li>Every staff member wears face masks and gloves at all service times.</li>
                            <li>Hotel rooms/floors and public areas are cleaned with hospital-grade disinfectants.</li>
                            <li>The hotel has In-Room Dining options available with minimal contact service and
                                disposable/sanitized crockery & cutlery.</li>
                            <li>Hotel staff ensures to maintain social distancing at all times.</li>
                            <li>Every guest's travel records are maintained as per local and central Government of India
                                guidelines.</li>
                            <li>While working with supplier and contractors hotel complies with health advisories and
                                Government guidelines.</li>
                        </ul>
                    </div>


                    <!-- End Attractions -->

                    <!-- Hotel Rooms -->
                    <div class="hotel-rooms">
                        <h3>Choose Room</h3>
                    </div>
                    <!-- End Hotel Rooms -->

                    <div class="room-block_one">
                        <div class="banner-one_form-box w-100 mw-100 mt-0 mb-4">

                            <div class="travel-form">
                                <div class="row">

                                    <div class="col form-group">
                                        <div class="form-group_inner">
                                            <label>Check-In</label>
                                            <input class="flatpickr flatpickr-input" type="text" name="calendar"
                                                placeholder="Select Date" readonly="readonly">
                                        </div>
                                    </div>

                                    <div class="col form-group">
                                        <div class="form-group_inner">
                                            <label>Check-Out</label>
                                            <input class="flatpickr flatpickr-input" type="text" name="calendar"
                                                placeholder="Select Date" readonly="readonly">
                                        </div>
                                    </div>

                                    <div class="col form-group">
                                        <div class="form-group_inner">
                                            <label>Guests - Rooms</label>
                                            <input type="text" name="text" data-bs-toggle="collapse"
                                                data-bs-target="#traveller1" placeholder="Traveller(s), Class"
                                                value="20 Guests, 2 Room" class="toggleButton1">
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
                                                                            <option value="-1" selected="selected">
                                                                                Select</option>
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
                                                                            <option value="-1" selected="selected">
                                                                                Select</option>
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
                                                                            <option value="-1" selected="selected">
                                                                                Select</option>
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
                                                                            <option value="-1" selected="selected">
                                                                                Select</option>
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

                                    <div class="col-md-auto form-group">
                                        <div class="button-box mt-lg-4">
                                            <button class="btn-style-two theme-btn">
                                                <span class="btn-wrap">
                                                    <span class="text-one">Check Availability</span>
                                                    <span class="text-two">Check Availability</span>
                                                </span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <!-- End Travel Form -->
                            </div>
                        </div>
                        <div class="room-block_one-inner">
                            <div class="comfort-section position-static">
                                <ul class="image-carousel">
                                    <li class="h-100">
                                        <a href="images/gallery/52.jpg" class="lightbox-image">
                                            <img src="/flight-assets/images/gallery/52.jpg" alt="">
                                        </a>
                                    </li>
                                </ul>
                                <span class="fw-bold mt-4 d-block">Amenities</span>
                                <ul class="room-block_one-list mt-1 amenities ms-0">
                                    <li>Attached Bathroom</li>
                                    <li>Western Toilet</li>
                                    <li>Hot/cold Water</li>
                                    <li>Cable/satellite TV</li>
                                    <li>No Breakfast</li>
                                </ul>
                                <small class="text-decoration-underline"><a href="#" data-bs-toggle="modal"
                                        data-bs-target="#moreamenities">More Amenities</a></small>
                            </div>
                            <div class="room-block_one-content">
                                <div class="d-block w-100 float-start">
                                    <div class="room-block_one-title mb-3">
                                        <h5><a href="hotel-booking.php">Deluxe Double Room</a></h5>
                                    </div>

                                    <div class="row">
                                        <div class="col-lg-3">
                                            <span class="fw-bold d-block">Max Guests</span>
                                            <ul class="room-block_one-list mt-1 ms-0 list-unstyled">
                                                <li class="list-unstyled-none"><img src="/flight-assets/images/icons/hotel-detail-9.png"
                                                        class="img-fluid" alt="..." width="50px"></li>
                                            </ul>
                                        </div>
                                        <div class="col-lg-3">
                                            <span class="fw-bold">Inclusions</span>
                                            <ul class="room-block_one-list mt-1">
                                                <li>Complimentary Wifi</li>
                                                <li class="">Free Upgrade to Next Room Category; subject to
                                                    availability.</li>
                                            </ul>
                                        </div>
                                        <div class="col-lg-3">
                                            <span class="fw-bold">Highlights <span
                                                    class="badge bg-success rounded-pill align-top">BEST
                                                    VALUE</span></span>
                                            <ul class="room-block_one-list mt-1">
                                                <li>Cancellation Conditional<i
                                                        class='bx bxs-info-circle ms-1 cancellation-hover'
                                                        id="cancellation-hover1"></i>
                                                    <div class="cancellation-hover-content bg-white px-0"
                                                        id="cancellation-hover-content1">
                                                        <table class="table table-bordered mb-2">
                                                            <tbody>
                                                                <tr>
                                                                    <th>DATE</th>
                                                                    <th>CANCELLATION CHARGES</th>
                                                                </tr>
                                                                <tr>
                                                                    <td>
                                                                        Cancelled
                                                                    </td>
                                                                    <td>
                                                                        20% of booking amount
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                        <div class="px-2">You might be charged upto full cost of stay
                                                            (Inclusion taxes & service charges) if you do not check-in to
                                                            the hotel.</div>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="col-lg-3">
                                            <div class="price-box text-center">
                                                <div class="price text-white" id="room-price1"> <i
                                                        class="bx bx-rupee"></i>24,875 <span>/ 5 N</span>
                                                    <div class="cancellation-hover-content bg-white px-0"
                                                        id="room-price-content1">
                                                        <div class="table-responsive">
                                                            <table class="table table-bordered mb-0">
                                                                <tbody>
                                                                    <tr>
                                                                        <td width="50%">Hotel Charges</td>
                                                                        <td width="50%"><i
                                                                                class="bx bx-rupee"></i>36,250</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td width="50%">
                                                                            Hotel GST
                                                                        </td>
                                                                        <td width="50%">
                                                                            <i class="bx bx-rupee"></i>4,170
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td width="50%">
                                                                            Convenience Fee & Taxes
                                                                        </td>
                                                                        <td width="50%">
                                                                            <i class="bx bx-rupee"></i>2,296
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td width="50%" class="text-success">
                                                                            Hotel Offer (-)
                                                                        </td>
                                                                        <td width="50%" class="text-success">
                                                                            <i class="bx bx-rupee"></i>1,500
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td width="50%" class="text-success">
                                                                            Yatra Promo Offer(-)
                                                                        </td>
                                                                        <td width="50%" class="text-success">
                                                                            <i class="bx bx-rupee"></i>3,000
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <th width="50%">
                                                                            Total Amount
                                                                        </th>
                                                                        <th width="50%">
                                                                            <i class="bx bx-rupee"></i>38,216
                                                                        </th>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- Button Box -->
                                                <div class="button-box">
                                                    <a class="btn-style-two theme-btn p-2 px-3" href="hotel-booking.php">
                                                        <div class="btn-wrap">
                                                            <span class="text-one">Book Now</span>
                                                            <span class="text-two">Book Now</span>
                                                        </div>
                                                    </a>
                                                </div>
                                                <small class="text-warning fw-medium">2 ROOM(S) LEFT</small>
                                                <small class="border d-inline-block px-1 mt-2">Get eCash
                                                    <span class=""><i class="bx bx-rupee"></i>500</span>
                                                </small>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <small class="d-block save">You Save <span class="text-success"><i
                                                        class="bx bx-rupee"></i> 3,000</span> | <a
                                                    href="#">Login</a> & save more using <span
                                                    class="text-warning">eCash</span></small>
                                        </div>
                                    </div>
                                </div>
                                <hr class="d-block w-100 float-start">
                                <div class="d-block w-100 float-start">
                                    <div class="room-block_one-title mb-3">
                                        <h5><a href="hotel-booking.php">Deluxe Double Room</a></h5>
                                    </div>

                                    <div class="row">
                                        <div class="col-lg-3">
                                            <span class="fw-bold d-block">Max Guests</span>
                                            <ul class="room-block_one-list mt-1 ms-0 list-unstyled">
                                                <li class="list-unstyled-none"><img src="/flight-assets/images/icons/hotel-detail-9.png"
                                                        class="img-fluid" alt="..." width="50px"></li>
                                            </ul>
                                        </div>
                                        <div class="col-lg-3">
                                            <span class="fw-bold">Inclusions</span>
                                            <ul class="room-block_one-list mt-1">
                                                <li>Complimentary Wifi</li>
                                                <li class="">Free Upgrade to Next Room Category; subject to
                                                    availability.</li>
                                            </ul>
                                        </div>
                                        <div class="col-lg-3">
                                            <span class="fw-bold">Highlights</span>
                                            <ul class="room-block_one-list mt-1">
                                                <li>Cancellation Conditional<i
                                                        class='bx bxs-info-circle ms-1 cancellation-hover'
                                                        id="cancellation-hover2"></i>
                                                    <div class="cancellation-hover-content bg-white px-0"
                                                        id="cancellation-hover-content2">
                                                        <table class="table table-bordered mb-2">
                                                            <tbody>
                                                                <tr>
                                                                    <th>DATE</th>
                                                                    <th>CANCELLATION CHARGES</th>
                                                                </tr>
                                                                <tr>
                                                                    <td>
                                                                        Cancelled
                                                                    </td>
                                                                    <td>
                                                                        20% of booking amount
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                        <div class="px-2">You might be charged upto full cost of stay
                                                            (Inclusion taxes & service charges) if you do not check-in to
                                                            the hotel.</div>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="col-lg-3">
                                            <div class="price-box text-center">
                                                <div class="price text-white" id="room-price2"> <i
                                                        class="bx bx-rupee"></i>24,875 <span>/ 5 N</span>
                                                    <div class="cancellation-hover-content bg-white px-0"
                                                        id="room-price-content2">
                                                        <div class="table-responsive">
                                                            <table class="table table-bordered mb-0">
                                                                <tbody>
                                                                    <tr>
                                                                        <td width="50%">Hotel Charges</td>
                                                                        <td width="50%"><i
                                                                                class="bx bx-rupee"></i>36,250</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td width="50%">
                                                                            Hotel GST
                                                                        </td>
                                                                        <td width="50%">
                                                                            <i class="bx bx-rupee"></i>4,170
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td width="50%">
                                                                            Convenience Fee & Taxes
                                                                        </td>
                                                                        <td width="50%">
                                                                            <i class="bx bx-rupee"></i>2,296
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td width="50%" class="text-success">
                                                                            Hotel Offer (-)
                                                                        </td>
                                                                        <td width="50%" class="text-success">
                                                                            <i class="bx bx-rupee"></i>1,500
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td width="50%" class="text-success">
                                                                            Yatra Promo Offer(-)
                                                                        </td>
                                                                        <td width="50%" class="text-success">
                                                                            <i class="bx bx-rupee"></i>3,000
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <th width="50%">
                                                                            Total Amount
                                                                        </th>
                                                                        <th width="50%">
                                                                            <i class="bx bx-rupee"></i>38,216
                                                                        </th>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- Button Box -->
                                                <div class="button-box">
                                                    <a class="btn-style-two theme-btn p-2 px-3" href="hotel-booking.php">
                                                        <div class="btn-wrap">
                                                            <span class="text-one">Book Now</span>
                                                            <span class="text-two">Book Now</span>
                                                        </div>
                                                    </a>
                                                </div>
                                                <small class="text-warning fw-medium">2 ROOM(S) LEFT</small>
                                                <small class="border d-inline-block px-1 mt-2">Get eCash
                                                    <span class=""><i class="bx bx-rupee"></i>500</span>
                                                </small>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <small class="d-block save">You Save <span class="text-success"><i
                                                        class="bx bx-rupee"></i> 3,000</span> | <a
                                                    href="#">Login</a> & save more using <span
                                                    class="text-warning">eCash</span></small>
                                        </div>
                                    </div>
                                </div>

                            </div>

                        </div>

                    </div>

                    <h2>Location</h2>
                    <!-- Map Three -->
                    <div class="map-three">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d805184.6331292129!2d144.49266890254142!3d-37.97123689954809!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x6ad646b5d2ba4df7%3A0x4045675218ccd90!2sMelbourne%20VIC%2C%20Australia!5e0!3m2!1sen!2s!4v1574408946759!5m2!1sen!2s"
                            allowfullscreen=""></iframe>
                    </div>
                    <!-- End Map Three -->

                    <!-- Attractions -->
                    <div class="hotel-attractions">
                        <h4>Nearby Landmarks</h4>
                        <div class="row clearfix">

                            <div class="column col-lg-6 col-md-6 col-sm-12">
                                <ul class="location-distance">
                                    <li>Go Karting<span></span> <i>( 1,5 km )</i></li>
                                    <li>Club Cabana Club<span></span> <i>( 2,3 km )</i></li>
                                    <li>Baga Lake<span></span> <i>( 3,1 km )</i></li>
                                    <li>Brangza Research Centre<span></span> <i>( 4,2 km )</i></li>
                                    <li>Football Ground<span></span> <i>( 4,2 km )</i></li>
                                    <li>Anjuna Wednesday Market<span></span> <i>( 4,2 km )</i></li>
                                    <li>Anjuana Flea Market<span></span> <i>( 4,2 km )</i></li>
                                </ul>
                            </div>
                            <div class="column col-lg-6 col-md-6 col-sm-12">
                                <ul class="location-distance">
                                    <li>Club Cubana Disco<span></span> <i>( 1,5 km )</i></li>
                                    <li>Splashdown Waterpark<span></span> <i>( 2,3 km )</i></li>
                                    <li>Arpora Beach<span></span> <i>( 3,1 km )</i></li>
                                    <li>Brittos Restaurant<span></span> <i>( 4,2 km )</i></li>
                                    <li>Titos Lane<span></span> <i>( 4,2 km )</i></li>
                                    <li>Saturday Flee Market<span></span> <i>( 4,2 km )</i></li>
                                    <li>Tito'S Bar<span></span> <i>( 4,2 km )</i></li>
                                </ul>
                            </div>

                        </div>
                    </div>

                    <div class="hotel-detail_policies mt-4 hotel-amenities2">
                        <h4>Hotel Amenities</h4>
                        <div class="p-4 border rounded-5 bg-primary">
                            <div class="row">
                                <div class="col-md-4">
                                    <ul class="tour-detail-two_options">
                                        <li>Attached Bathroom</li>
                                        <li>Hot/cold Water</li>
                                        <li>Electronic Room Keys</li>
                                        <li>Shower</li>
                                        <li>Bathrobe</li>
                                    </ul>
                                </div>
                                <div class="col-md-4">
                                    <ul class="tour-detail-two_options">
                                        <li>Attached Bathroom</li>
                                        <li>Hot/cold Water</li>
                                        <li>Electronic Room Keys</li>
                                        <li>Shower</li>
                                        <li>Bathrobe</li>
                                    </ul>
                                </div>
                                <div class="col-md-4">
                                    <ul class="tour-detail-two_options">
                                        <li>Attached Bathroom</li>
                                        <li>Hot/cold Water</li>
                                        <li>Electronic Room Keys</li>
                                        <li>Shower</li>
                                        <li>Bathrobe</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Right Column -->
                <div class="right-column col-lg-3 col-md-12 col-sm-12">
                    <div class="tour_plans position-sticky">
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="title-box mb-0">
                                <h4 class="mb-0 text-success">Very Good</h4>
                                <p class="mb-0 text-success">3.9/5</p>
                            </div>
                            <div><a href="#" class="text-decoration-underline"><small>488 REVIEWS</small></a></div>
                        </div>

                        <hr>

                        <p class="mb-2"><i class="bx bx-show me-1 fs-5 text-danger align-text-bottom"></i>1 person
                            viewing</p>
                        <p><i class="bx bxs-calendar me-1 fs-5 align-text-bottom text-danger"></i>Last Booked : 3 hours ago
                        </p>

                        <hr>

                        <p class="mb-2"><b>CHECKIN</b> : 12:00 PM</p>
                        <p class="mb-0"><b>CHECKOUT</b> : 10:00 AM</p>

                    </div>
                </div>

            </div>
        </div>
    </section>
    <!-- End Hotel Detail -->

    <section class="w-100 float-start pt-0">
        <div class="auto-container">
            <div class="hotel-detail_policies">
                <h4 class="mb-4">Hotel Policies</h4>
                <ul class="tour-detail-two_options p-4 border rounded-5 bg-white">
                    <li><span class="fw-bold">Due to the ongoing pandemic, we request you to refer and adhere to guidelines
                            issued by the State and Union Government wherever applicable.</span></li>
                    <li><span class="fw-bold">Your cooperation is important for hassle-free travel and safety of yourself,
                            staff and co-travelers</span></li>
                    <li><span class="fw-bold">Not following the guidelines, may result in denied check-in, cancellation of
                            booking or denial of entry through the state borders</span></li>
                    <li>MK Global shall not be responsible or be liable for any denied check-in or cancellation of booking
                        or denial of entry through the state borders or any such like, due to the government-mandated
                        guidelines.</span></li>
                    <li>The primary guest must be at least 18 years of age to check into this hotel(s).</span></li>
                    <li>As per Government regulations, It is mandatory for all guests above 18 years of age to carry a valid
                        photo identity card &amp; address proof at the time of check-in. In case, check-in is denied by the
                        hotel(s) due to lack of required documents, you cannot claim for the refund &amp; the booking will
                        be considered as NO SHOW.</span></li>
                    <li>Unless mentioned, the tariff does not include charges for optional room services (such as telephone
                        calls, room service, mini bar, snacks, laundry extra bed etc.). In case, such additional charges are
                        levied by the hotel(s), we shall not be held responsible for it.</span></li>
                    <li>Extra bed can be accommodated with a folding cot or a mattress, subject to room size &amp;
                        availability.</span></li>
                    <li>The hotel(s) reserves the right to decline accommodation to localites/same city residents / Posing
                        Couples. Mkglobal.com will not be responsible for any check-in declined by the hotel(s) or any
                        refunds due to the above mentioned reason.</span></li>
                    <li>The hotelier may charge your Card/Account for additional cancellation charges, if any.</span></li>
                    <li>All hotel(s) charge a compulsory Gala Dinner Supplement on Christmas and New Year's eve. Other
                        special supplements may also be applicable during festival periods such as Dusshera, Diwali etc. Any
                        such charge would have to be cleared directly at the hotel(s).</span></li>
                    <li>In case of an increase in the hotel(s) tariff (due to an event or festive occasion) the customer is
                        liable to pay the difference, if the period of stay falls within this duration.</span></li>
                    <li>Invoice for hotel stay must be collected at the time of checkout, directly from the hotel.</span>
                    </li>
                    <li>Local ID proof &amp; Pan card will not be acceptable as ID proof. </span></li>
                    <li>Mkglobal.com will not be responsible for any service issues at the hotel(s)</span></li>
                    <li>For Day Use booking, extension of stay beyond the time slots booked will levy additional
                        charges.</span></li>
                    <li>For FlexiStay hotels, refer <a target="_blank" href="#">T&amp;C</a> here.</span></li>
                </ul>
            </div>
        </div>
    </section>

@endsection
@section('scripts')

@endsection
