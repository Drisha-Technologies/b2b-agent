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
        <div class="banner-one_image-layer " style="background-image: url(/flight-assets/images/transferbanner.png)"></div>
        <div class="auto-container">
            <!-- Content Column -->
            <div class="banner-one_content">
                <div class="banner-one_content-inner">

                    <h1 class="banner-one_heading">Your Gateway to Smooth Transfers</h1>

                    <!-- Form Box -->
                    <div class="banner-one_form-box">
                        <!-- Travel Form -->
                        <div class="travel-form">

                            <div class="tab-content" id="pills-tabContent">
                                <form method="post" action="#">

                                    <div class="row mb-3">

                                        <div class="col form-group">
                                            <div class="form-group_inner">
                                                <label>Pick-Up Point</label>
                                                <select class="select-location" required="">
                                                    <option value="0">Dubai(DXB)</option>
                                                    <option value="1">Abu Dhabi(AUH)</option>
                                                    <option value="2">Sharjah(SHJ)</option>
                                                    <option value="3">Fujairah(FJR)</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col form-group">
                                            <div class="form-group_inner">
                                                <label>Drop-Off Point</label>
                                                <select class="select-location" required="">
                                                    <option value="0">Dubai(DXB)</option>
                                                    <option value="1">Abu Dhabi(AUH)</option>
                                                    <option value="2">Sharjah(SHJ)</option>
                                                    <option value="3">Fujairah(FJR)</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col form-group">
                                            <div class="form-group_inner">
                                                <label>Pick-Up Date</label>
                                                <input class="flatpickr" type="text" name="calendar"
                                                    placeholder="Select Date">
                                            </div>
                                        </div>

                                        <div class="col form-group">
                                            <div class="form-group_inner">
                                                <label>Drop-Off Date</label>
                                                <input class="flatpickr" type="text" name="calendar"
                                                    placeholder="Select Date">
                                            </div>
                                        </div>

                                        <div class="col form-group">
                                            <div class="form-group_inner">
                                                <label>Pax</label>
                                                <select class="form-control select-default">
                                                    <option>1</option>
                                                    <option>2</option>
                                                    <option>3</option>
                                                    <option>4</option>
                                                    <option>5</option>
                                                    <option>6</option>
                                                    <option>7</option>
                                                    <option>8</option>
                                                    <option>9</option>
                                                </select>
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

    <section class="bg-white pt-0">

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
