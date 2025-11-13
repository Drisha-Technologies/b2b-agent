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

    <section class="gallery-five style-two">
        <div class="auto-container">
            <div class="page-header d-flex align-items-center justify-content-between flex-wrap flex-md-nowrap gap-md-5">
                <!-- Gallery Five Title Box -->
                <div class="gallery-five_title-box text-center w-100">
                    <h4 class="text-dark">Goa <p>WED, 15 NOV - FRI, 17 NOV (2 NIGHTS) | 1 ROOM | 2 ADULTS</p>
                    </h4>
                </div>

            </div>

            <div class="row">

                <div class="col-lg-3 col-md-4 col-sm-12 ">
                    <div class="projects-one_filters d-md-none">
                        <ul class="filter-tabs">
                            <li class="collapse-btn" data-bs-toggle="collapse" data-bs-target="#collapseFilter">
                                Show Filters
                            </li>
                        </ul>
                    </div>

                    <div id="collapseFilter" class="collapse d-md-block">
                        <div class="sidebar-filter position-sticky">
                            <div class="widget border-bottom-0">
                                <h6 class="widget-title">Search Hotel</h6>
                                <div class="filter-search">
                                    <form method="post" action="">
                                        <div class="form-group">
                                            <input type="search" name="search-field" value=""
                                                placeholder="Search..." required>
                                            <button type="submit"><span class="icon fa fa-search"></span></button>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <div class="widget">
                                <h6 class="widget-title">Deals</h6>
                                <div class="filter-style">
                                    <form action="" method="post">
                                        <div class="form-check">
                                            <label for="checkbox1">Last Minute Deal</label>
                                            <input type="checkbox" class="form-check-input" name="checkbox1"
                                                value="">
                                            <span class="content_count">2</span>
                                        </div>

                                    </form>
                                </div>
                            </div>

                            <div class="widget">
                                <h6 class="widget-title">Price For 2 nights</h6>
                                <div class="filter-style">
                                    <form action="" method="post">
                                        <div class="form-check">
                                            <label for="checkbox1">Less than Rs. 1,000</label>
                                            <input type="checkbox" class="form-check-input" name="checkbox1"
                                                value="">
                                            <span class="content_count">12</span>
                                        </div>
                                        <div class="form-check">
                                            <label for="checkbox2">Rs. 1,001 to Rs. 2,000</label>
                                            <input type="checkbox" class="form-check-input" name="checkbox2" checked
                                                value="">
                                            <span class="content_count">09</span>
                                        </div>
                                        <div class="form-check">
                                            <label for="checkbox3">Rs. 2,001 to Rs. 4,000</label>
                                            <input type="checkbox" class="form-check-input" name="checkbox3"
                                                value="">
                                            <span class="content_count">18</span>
                                        </div>
                                        <div class="form-check">
                                            <label for="checkbox4">Rs. 4,001 to Rs. 7,000</label>
                                            <input type="checkbox" class="form-check-input" name="checkbox4"
                                                value="">
                                            <span class="content_count">28</span>
                                        </div>
                                        <div class="form-check">
                                            <label for="checkbox4">Rs. 7,001 to Rs. 10,000</label>
                                            <input type="checkbox" class="form-check-input" name="checkbox4"
                                                value="">
                                            <span class="content_count">28</span>
                                        </div>
                                        <div class="form-check">
                                            <label for="checkbox4">Greater than Rs. 10,001</label>
                                            <input type="checkbox" class="form-check-input" name="checkbox4"
                                                value="">
                                            <span class="content_count">28</span>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <div class="widget star-rating">
                                <h6 class="widget-title">Star Rating</h6>
                                <div class="filter-rating">
                                    <form action="" method="post">
                                        <div class="d-flex m-0">
                                            <div class="form-check col-auto ps-0">
                                                <input type="checkbox" class="btn-check" name="checkbox1" value=""
                                                    checked>
                                                <label for="checkbox1" class="btn">5 <i
                                                        class="fa fa-star"></i></label>
                                            </div>
                                            <div class="form-check col-auto">
                                                <input type="checkbox" class="btn-check" name="checkbox2"
                                                    value="">
                                                <label for="checkbox2" class="btn">4 <i
                                                        class="fa fa-star"></i></label>
                                            </div>
                                            <div class="form-check col-auto">
                                                <input type="checkbox" class="btn-check" name="checkbox3"
                                                    value="">
                                                <label for="checkbox3" class="btn">3 <i
                                                        class="fa fa-star"></i></label>
                                            </div>
                                            <div class="form-check col-auto">
                                                <input type="checkbox" class="btn-check" name="checkbox4"
                                                    value="">
                                                <label for="checkbox4" class="btn">2 <i
                                                        class="fa fa-star"></i></label>
                                            </div>
                                            <div class="form-check col-auto">
                                                <input type="checkbox" class="btn-check" name="checkbox5"
                                                    value="">
                                                <label for="checkbox5" class="btn">1 <i
                                                        class="fa fa-star"></i></label>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <div class="widget star-rating">
                                <h6 class="widget-title">User Rating</h6>
                                <div class="filter-rating">
                                    <form action="" method="post">
                                        <div class="d-flex m-0">
                                            <div class="form-check col-auto ps-0">
                                                <input type="checkbox" class="btn-check" name="checkbox1" value=""
                                                    checked>
                                                <label for="checkbox1" class="btn">5+ <i
                                                        class="fa fa-star"></i></label>
                                            </div>
                                            <div class="form-check col-auto">
                                                <input type="checkbox" class="btn-check" name="checkbox2"
                                                    value="">
                                                <label for="checkbox2" class="btn">4+ <i
                                                        class="fa fa-star"></i></label>
                                            </div>
                                            <div class="form-check col-auto">
                                                <input type="checkbox" class="btn-check" name="checkbox3"
                                                    value="">
                                                <label for="checkbox3" class="btn">3+ <i
                                                        class="fa fa-star"></i></label>
                                            </div>
                                            <div class="form-check col-auto">
                                                <input type="checkbox" class="btn-check" name="checkbox4"
                                                    value="">
                                                <label for="checkbox4" class="btn">2+ <i
                                                        class="fa fa-star"></i></label>
                                            </div>
                                            <div class="form-check col-auto">
                                                <input type="checkbox" class="btn-check" name="checkbox5"
                                                    value="">
                                                <label for="checkbox5" class="btn">1+ <i
                                                        class="fa fa-star"></i></label>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <div class="widget">
                                <h6 class="widget-title">Show Hotels With</h6>
                                <div class="filter-amenities">
                                    <form action="" method="post">
                                        <div class="form-check">
                                            <label for="checkbox1">Free Cancellation</label>
                                            <input type="checkbox" class="form-check-input" name="checkbox1"
                                                value="">
                                            <span class="content_count">26</span>
                                        </div>
                                        <div class="form-check">
                                            <label for="checkbox2">Clean Pass</label>
                                            <input type="checkbox" class="form-check-input" name="checkbox2" checked
                                                value="">
                                            <span class="content_count">18</span>
                                        </div>
                                        <div class="form-check">
                                            <label for="checkbox3">Couple Friendly</label>
                                            <input type="checkbox" class="form-check-input" name="checkbox3"
                                                value="">
                                            <span class="content_count">15</span>
                                        </div>
                                        <div class="form-check">
                                            <label for="checkbox4">Longstay Hotels</label>
                                            <input type="checkbox" class="form-check-input" name="checkbox4"
                                                value="">
                                            <span class="content_count">32</span>
                                        </div>
                                        <div class="form-check">
                                            <label for="checkbox4">Pet Friendly</label>
                                            <input type="checkbox" class="form-check-input" name="checkbox4"
                                                value="">
                                            <span class="content_count">32</span>
                                        </div>
                                        <div class="form-check">
                                            <label for="checkbox4">Free Breakfast</label>
                                            <input type="checkbox" class="form-check-input" name="checkbox4"
                                                value="">
                                            <span class="content_count">32</span>
                                        </div>
                                        <div class="form-check">
                                            <label for="checkbox4">Free WiFi</label>
                                            <input type="checkbox" class="form-check-input" name="checkbox4"
                                                value="">
                                            <span class="content_count">32</span>
                                        </div>
                                        <div class="form-check">
                                            <label for="checkbox4">Yatra Smart</label>
                                            <input type="checkbox" class="form-check-input" name="checkbox4"
                                                value="">
                                            <span class="content_count">32</span>
                                        </div>
                                        <div class="form-check">
                                            <label for="checkbox4">Eco Plus</label>
                                            <input type="checkbox" class="form-check-input" name="checkbox4"
                                                value="">
                                            <span class="content_count">32</span>
                                        </div>
                                        <div class="form-check">
                                            <label for="checkbox4">Women Friendly</label>
                                            <input type="checkbox" class="form-check-input" name="checkbox4"
                                                value="">
                                            <span class="content_count">32</span>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <div class="widget">
                                <h6 class="widget-title">Payment Mode</h6>
                                <div class="filter-amenities">
                                    <form action="" method="post">
                                        <div class="form-check">
                                            <label>Pay at Hotel</label>
                                            <input type="checkbox" class="form-check-input" value="">
                                            <span class="content_count">26</span>
                                        </div>
                                        <div class="form-check">
                                            <label>PrePay</label>
                                            <input type="checkbox" class="form-check-input" checked value="">
                                            <span class="content_count">18</span>
                                        </div>
                                        <div class="form-check">
                                            <label>BookNow PayLater</label>
                                            <input type="checkbox" class="form-check-input" value="">
                                            <span class="content_count">15</span>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <div class="widget">
                                <h6 class="widget-title">Main Localities</h6>
                                <div class="filter-amenities">
                                    <form action="" method="post">
                                        <div class="form-check">
                                            <label>North Goa</label>
                                            <input type="checkbox" class="form-check-input" value="">
                                            <span class="content_count">26</span>
                                        </div>
                                        <div class="form-check">
                                            <label>South Goa</label>
                                            <input type="checkbox" class="form-check-input" checked value="">
                                            <span class="content_count">18</span>
                                        </div>
                                        <div class="form-check">
                                            <label>Panjim</label>
                                            <input type="checkbox" class="form-check-input" value="">
                                            <span class="content_count">15</span>
                                        </div>
                                        <div class="form-check">
                                            <label>Old Goa</label>
                                            <input type="checkbox" class="form-check-input" value="">
                                            <span class="content_count">15</span>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <div class="widget">
                                <h6 class="widget-title">All Localities</h6>
                                <div class="filter-amenities">
                                    <form action="" method="post">
                                        <div class="form-check">
                                            <label>Bardez</label>
                                            <input type="checkbox" class="form-check-input" value="">
                                            <span class="content_count">26</span>
                                        </div>
                                        <div class="form-check">
                                            <label>North Goa</label>
                                            <input type="checkbox" class="form-check-input" checked value="">
                                            <span class="content_count">18</span>
                                        </div>
                                        <div class="form-check">
                                            <label>Calangute</label>
                                            <input type="checkbox" class="form-check-input" value="">
                                            <span class="content_count">15</span>
                                        </div>
                                        <div class="form-check">
                                            <label>South Goa</label>
                                            <input type="checkbox" class="form-check-input" value="">
                                            <span class="content_count">15</span>
                                        </div>
                                        <div class="form-check">
                                            <label>Candolim</label>
                                            <input type="checkbox" class="form-check-input" value="">
                                            <span class="content_count">15</span>
                                        </div>
                                        <div class="form-check">
                                            <label>Anjuna</label>
                                            <input type="checkbox" class="form-check-input" value="">
                                            <span class="content_count">15</span>
                                        </div>
                                        <div class="form-check">
                                            <label>Canacona</label>
                                            <input type="checkbox" class="form-check-input" value="">
                                            <span class="content_count">15</span>
                                        </div>
                                        <div class="form-check">
                                            <label>Mandrem</label>
                                            <input type="checkbox" class="form-check-input" value="">
                                            <span class="content_count">15</span>
                                        </div>
                                        <div class="form-check">
                                            <label>Vagator</label>
                                            <input type="checkbox" class="form-check-input" value="">
                                            <span class="content_count">15</span>
                                        </div>
                                        <div class="form-check">
                                            <label>Panjim</label>
                                            <input type="checkbox" class="form-check-input" value="">
                                            <span class="content_count">15</span>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <div class="widget">
                                <h6 class="widget-title">Amenities</h6>
                                <div class="filter-amenities">
                                    <form action="" method="post">
                                        <div class="form-check">
                                            <label>Central Air Conditioning</label>
                                            <input type="checkbox" class="form-check-input" value="">
                                            <span class="content_count">26</span>
                                        </div>
                                        <div class="form-check">
                                            <label>WIFI</label>
                                            <input type="checkbox" class="form-check-input" checked value="">
                                            <span class="content_count">18</span>
                                        </div>
                                        <div class="form-check">
                                            <label>Airport transportation</label>
                                            <input type="checkbox" class="form-check-input" value="">
                                            <span class="content_count">15</span>
                                        </div>
                                        <div class="form-check">
                                            <label>Laundry facilities</label>
                                            <input type="checkbox" class="form-check-input" value="">
                                            <span class="content_count">15</span>
                                        </div>
                                        <div class="form-check">
                                            <label>ATM/banking</label>
                                            <input type="checkbox" class="form-check-input" value="">
                                            <span class="content_count">15</span>
                                        </div>
                                        <div class="form-check">
                                            <label>Bar</label>
                                            <input type="checkbox" class="form-check-input" value="">
                                            <span class="content_count">15</span>
                                        </div>
                                        <div class="form-check">
                                            <label>Suitable for children</label>
                                            <input type="checkbox" class="form-check-input" value="">
                                            <span class="content_count">15</span>
                                        </div>
                                        <div class="form-check">
                                            <label>Jacuzzi</label>
                                            <input type="checkbox" class="form-check-input" value="">
                                            <span class="content_count">15</span>
                                        </div>
                                        <div class="form-check">
                                            <label>Fitness Centre</label>
                                            <input type="checkbox" class="form-check-input" value="">
                                            <span class="content_count">15</span>
                                        </div>
                                        <div class="form-check">
                                            <label>Swimming pool</label>
                                            <input type="checkbox" class="form-check-input" value="">
                                            <span class="content_count">15</span>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <div class="widget">
                                <h6 class="widget-title">Property Type</h6>
                                <div class="filter-amenities">
                                    <form action="" method="post">
                                        <div class="form-check">
                                            <label>Guesthouse</label>
                                            <input type="checkbox" class="form-check-input" value="">
                                            <span class="content_count">26</span>
                                        </div>
                                        <div class="form-check">
                                            <label>Hotels</label>
                                            <input type="checkbox" class="form-check-input" checked value="">
                                            <span class="content_count">18</span>
                                        </div>
                                        <div class="form-check">
                                            <label>Villa</label>
                                            <input type="checkbox" class="form-check-input" value="">
                                            <span class="content_count">15</span>
                                        </div>
                                        <div class="form-check">
                                            <label>Cottage</label>
                                            <input type="checkbox" class="form-check-input" value="">
                                            <span class="content_count">15</span>
                                        </div>
                                        <div class="form-check">
                                            <label>Resort</label>
                                            <input type="checkbox" class="form-check-input" value="">
                                            <span class="content_count">15</span>
                                        </div>
                                        <div class="form-check">
                                            <label>Apartment</label>
                                            <input type="checkbox" class="form-check-input" value="">
                                            <span class="content_count">15</span>
                                        </div>
                                        <div class="form-check">
                                            <label>Bed and Breakfast</label>
                                            <input type="checkbox" class="form-check-input" value="">
                                            <span class="content_count">15</span>
                                        </div>
                                        <div class="form-check">
                                            <label>Hostel</label>
                                            <input type="checkbox" class="form-check-input" value="">
                                            <span class="content_count">15</span>
                                        </div>
                                        <div class="form-check">
                                            <label>Farm House</label>
                                            <input type="checkbox" class="form-check-input" value="">
                                            <span class="content_count">15</span>
                                        </div>

                                    </form>
                                </div>
                            </div>

                            <div class="widget">
                                <h6 class="widget-title">Property Type</h6>
                                <div class="filter-amenities">
                                    <form action="" method="post">
                                        <div class="form-check">
                                            <label>Guesthouse</label>
                                            <input type="checkbox" class="form-check-input" value="">
                                            <span class="content_count">26</span>
                                        </div>
                                        <div class="form-check">
                                            <label>Hotels</label>
                                            <input type="checkbox" class="form-check-input" checked value="">
                                            <span class="content_count">18</span>
                                        </div>
                                        <div class="form-check">
                                            <label>Villa</label>
                                            <input type="checkbox" class="form-check-input" value="">
                                            <span class="content_count">15</span>
                                        </div>
                                        <div class="form-check">
                                            <label>Cottage</label>
                                            <input type="checkbox" class="form-check-input" value="">
                                            <span class="content_count">15</span>
                                        </div>
                                        <div class="form-check">
                                            <label>Resort</label>
                                            <input type="checkbox" class="form-check-input" value="">
                                            <span class="content_count">15</span>
                                        </div>
                                        <div class="form-check">
                                            <label>Apartment</label>
                                            <input type="checkbox" class="form-check-input" value="">
                                            <span class="content_count">15</span>
                                        </div>
                                        <div class="form-check">
                                            <label>Bed and Breakfast</label>
                                            <input type="checkbox" class="form-check-input" value="">
                                            <span class="content_count">15</span>
                                        </div>
                                        <div class="form-check">
                                            <label>Hostel</label>
                                            <input type="checkbox" class="form-check-input" value="">
                                            <span class="content_count">15</span>
                                        </div>
                                        <div class="form-check">
                                            <label>Farm House</label>
                                            <input type="checkbox" class="form-check-input" value="">
                                            <span class="content_count">15</span>
                                        </div>

                                    </form>
                                </div>
                            </div>

                            <div class="widget">
                                <h6 class="widget-title">Hotel Chains</h6>
                                <div class="filter-amenities">
                                    <form action="" method="post">
                                        <div class="form-check">
                                            <label>Yatra Smart</label>
                                            <input type="checkbox" class="form-check-input" value="">
                                            <span class="content_count">26</span>
                                        </div>
                                        <div class="form-check">
                                            <label>Hilton Hotels</label>
                                            <input type="checkbox" class="form-check-input" checked value="">
                                            <span class="content_count">18</span>
                                        </div>

                                    </form>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>

                <div class="col-lg-9 col-md-8 col-sm-12">
                    <div class="mixitup-gallery">

                        <div class="filter-list">

                            <div class="tour-block_one mix cloud seasonal shadow-sm">
                                <div class="tour-block_one-inner align-items-center row g-3">
                                    <div class="col-lg-4">
                                        <div class="tour-block_one-image">
                                            <a href="hotel-detail.php" class="position-relative">
                                                <img src="/flight-assets/images/hotel/1.jpg" alt="" class="image" />
                                                <img src="/flight-assets/images/icons/5star.png" class="img-fluid star-rating"
                                                    alt="...">
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-lg-5">
                                        <div class="tour-block_one-content">
                                            <div class="tour-block_one-location">Calangute, Goa</div>
                                            <h4 class="tour-block_one-heading">
                                                <a href="hotel-detail.php">TSK The Golden Nest - Serviced Apartments</a>
                                            </h4>
                                            <ul class="hotel-amenities">
                                                <li>
                                                    <img src="/flight-assets/images/icons/check.png" class="img-fluid" alt="..."
                                                        width="15px">
                                                    <span class="">Free Cancellation</span>
                                                </li>
                                                <li>
                                                    <img src="/flight-assets/images/icons/swimming.png" class="img-fluid" alt="..."
                                                        width="15px">
                                                    <span class="">Swimming pool</span>
                                                </li>
                                            </ul>
                                            <small class="d-block mt-3 save">You Save <span class="text-success"><i
                                                        class="bx bx-rupee"></i> 3,000</span> | <a
                                                    href="#">Login</a> & get additional <i
                                                    class="bx bx-rupee"></i>250 off using <span
                                                    class="text-warning">eCash</span></small>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 text-center border-lg-start">
                                        <div class="tour-block_one-info">
                                            <ul class="tour-block_one-info_list">
                                                <li><i class='bx bxs-calendar me-1'></i>For 2 nights</li>
                                                <li><i class='bx bx-rupee'></i>1,94,530</li>
                                            </ul>
                                            <div class="tour-block_one-buttons">
                                                <a class="btn-style-two theme-btn" href="hotel-detail.php">
                                                    <div class="btn-wrap">
                                                        <span class="text-one">Choose Room</span>
                                                        <span class="text-two w-100">Choose Room</span>
                                                    </div>
                                                </a>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="tour-block_one mix cloud seasonal shadow-sm">
                                <div class="tour-block_one-inner align-items-center row g-3">
                                    <div class="col-lg-4">
                                        <div class="tour-block_one-image">
                                            <a href="hotel-detail.php" class="position-relative">
                                                <img src="/flight-assets/images/hotel/1.jpg" alt="" class="image" />
                                                <img src="/flight-assets/images/icons/5star.png" class="img-fluid star-rating"
                                                    alt="...">
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-lg-5">
                                        <div class="tour-block_one-content">
                                            <div class="tour-block_one-location">Calangute, Goa</div>
                                            <h4 class="tour-block_one-heading">
                                                <a href="hotel-detail.php">TSK The Golden Nest - Serviced Apartments</a>
                                            </h4>
                                            <ul class="hotel-amenities">
                                                <li>
                                                    <img src="/flight-assets/images/icons/check.png" class="img-fluid" alt="..."
                                                        width="15px">
                                                    <span class="">Free Cancellation</span>
                                                </li>
                                                <li>
                                                    <img src="/flight-assets/images/icons/swimming.png" class="img-fluid" alt="..."
                                                        width="15px">
                                                    <span class="">Swimming pool</span>
                                                </li>
                                            </ul>
                                            <small class="d-block mt-3">You Save <span class="text-success"><i
                                                        class="bx bx-rupee"></i> 3,000</span> | <a
                                                    href="#">Login</a> & get additional <i
                                                    class="bx bx-rupee"></i>250 off using <span
                                                    class="text-warning">eCash</span></small>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 text-center border-lg-start">
                                        <div class="tour-block_one-info">
                                            <ul class="tour-block_one-info_list">
                                                <li><i class='bx bxs-calendar me-1'></i>For 2 nights</li>
                                                <li><i class='bx bx-rupee'></i>1,94,530</li>
                                            </ul>
                                            <div class="tour-block_one-buttons">
                                                <a class="btn-style-two theme-btn" href="hotel-detail.php">
                                                    <div class="btn-wrap">
                                                        <span class="text-one">Choose Room</span>
                                                        <span class="text-two w-100">Choose Room</span>
                                                    </div>
                                                </a>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <!-- Pagination Outer -->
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
    </section>
@endsection
@section('scripts')

@endsection
