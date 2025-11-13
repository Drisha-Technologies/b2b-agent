@extends('flight.layouts.main')
@section('title', 'Landing Agent Signup')
@section('keywords')
@section('description')
@section('styles')
@endsection
@section('schema')
@endsection
@section('content')
    <section class="page-banner" style="background-image: url(/flight-assets/images/contactusbanner.png)">
        <div class="auto-container">
            <ul class="page-breadbrumbs">
                <li><a href="index.php">Home</a></li>
                <li>Hotel Booking</li>
            </ul>
            <h1 class="page-banner_title">Hotel Booking</h1>
        </div>
    </section>
    <!-- End Page Banner -->

    <section class="tour-detail-two">
        <div class="auto-container">
            <form method="post" action="">
                <div class="row clearfix">
                    <div class="col-lg-3 col-md-3 col-sm-12">
                        <div class="position-sticky">
                            <!-- Price Summary  -->
                            <div class="card">
                                <div class="card-header">
                                    <h5>Tariff Details</h5>
                                </div>
                                <div class="card-body">
                                    <ul>
                                        <li class="d-flex align-items-center justify-content-between mb-2"><span>Hotel
                                                Charges</span> <span><i class="bx bx-rupee"></i>6,998</span></li>
                                        <li
                                            class="d-flex align-items-center justify-content-between mb-2 border-bottom pb-2">
                                            <span>Discounts<i class="bx bxs-info-circle ms-1 cancellation-hover"
                                                    id="cancellation-hover1"></i>
                                                <div class="cancellation-hover-content bg-white px-0"
                                                    id="cancellation-hover-content1" style="display: none;">
                                                    <div class="p-2">
                                                        The convenience fee charged have been partially/fully adjusted in
                                                        the MKGlobal promo discount.
                                                    </div>
                                                </div>
                                            </span> <span><i class="bx bx-rupee"></i>2,473</span>
                                        </li>
                                        <li class="d-flex align-items-center justify-content-between mb-2">
                                            <h6>Sub Total</h6>
                                            <h6><i class="bx bx-rupee"></i>4,525</h6>
                                        </li>
                                        <li class="d-flex align-items-center justify-content-between mb-2 "><span>Hotel
                                                GST</span> <span><i class="bx bx-rupee"></i>755</span></li>
                                        <li class="d-flex align-items-center justify-content-between mb-2 "><span>Service
                                                Charge<i class="bx bxs-info-circle ms-1 cancellation-hover"
                                                    id="cancellation-hover2"></i>
                                                <div class="cancellation-hover-content bg-white px-0"
                                                    id="cancellation-hover-content2" style="display: none;">
                                                    <div class="p-2">
                                                        <b class="d-block">Service Charge & Fee</b>
                                                        This service charge / convenience fee is charged by mkglobal.com
                                                    </div>
                                                </div>
                                            </span> <span><i class="bx bx-rupee"></i>333</span></li>
                                    </ul>
                                </div>

                                <div class="card-footer">
                                    <h5 class="d-flex align-items-center justify-content-between"><span>Total Payable</span>
                                        <span><i class="bx bx-rupee"></i>5,613</span>
                                    </h5>
                                    <li class="d-flex align-items-center justify-content-between"><span
                                            class="text-success">Total Savings:</span> <span class="text-success"><i
                                                class="bx bx-rupee"></i>2,547</span></li>
                                </div>
                                <div class="card-body">
                                    <ul>
                                        <li class="d-flex align-items-center justify-content-between mb-2">
                                            <span>Earn <span class="text-warning">eCash</span><i
                                                    class="bx bxs-info-circle ms-1 cancellation-hover"
                                                    id="cancellation-hover3"></i>
                                                <div class="cancellation-hover-content bg-white px-0"
                                                    id="cancellation-hover-content3" style="display: none;">
                                                    <div class="p-2">
                                                        Earn eCash now and save on your next flights, hotel, holidays, bus,
                                                        train, activities booking.
                                                    </div>
                                                </div>
                                            </span>
                                            <span><i class="bx bx-rupee"></i>500</span>
                                        </li>
                                    </ul>
                                </div>
                            </div>

                            <!-- Cancellation Ploicy  -->
                            <div class="card mt-4 promo-code">
                                <div class="card-header">
                                    <h5>Promo Code</h5>
                                </div>
                                <div class="card-body pb-0">
                                    <div class="form-group mb-3">
                                        <label class="mb-0">Select a Promo Code</label>
                                        <div class="row g-0">
                                            <div class="col-sm-8 col-md-12 col-lg-7">
                                                <input type="text" class="col-xs-12 text-uppercase h-100 w-100 px-2"
                                                    placeholder="" value="YATAUPREMIUM" disabled>
                                            </div>
                                            <div class="col-sm-4 col-md-12 col-lg-5">
                                                <button class="btn-style-two theme-btn w-100 p-2">
                                                    <span class="btn-wrap">
                                                        <span class="text-one">Applied</span>
                                                        <span class="text-two">Applied</span>
                                                    </span>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <ul>
                                        <li class="mb-3 d-flex align-items-center gap-2">
                                            <div><i class='bx bxs-check-circle fs-4 text-success'></i> </div>
                                            <div>Congrats! You have availed a discount of Rs.1847 , TnC apply.</div>
                                        </li>
                                    </ul>
                                </div>
                                <div class="filter-style card-body pt-0">
                                    <form action="" method="post">
                                        <div class="form-check">
                                            <label for="checkbox1">
                                                <span class="promo-success promo-brdr cursor-pointer">
                                                    <span class="promo-key">YATAUPREMIUM</span>
                                                </span>
                                                <span class="text-warning">
                                                    Save <i class="rs">Rs.</i>1,847
                                                </span>
                                                <span class="w-100 float-start">Flat 25% OFF upto Rs. 5,000 on using Au IVY
                                                    and Royale Debit Cards only.<a href="#">T&C</a></span>
                                            </label>
                                            <input type="radio" class="form-check-input" name="promo-code" value="">
                                        </div>
                                        <div class="form-check">
                                            <label for="checkbox1">
                                                <span class="promo-success promo-brdr cursor-pointer">
                                                    <span class="promo-key">YATAUPREMIUM</span>
                                                </span>
                                                <span class="text-warning">
                                                    Save <i class="rs">Rs.</i>1,847
                                                </span>
                                                <span class="w-100 float-start">Flat 25% OFF upto Rs. 5,000 on using Au IVY
                                                    and Royale Debit Cards only.<a href="#">T&C</a></span>
                                            </label>
                                            <input type="radio" class="form-check-input" name="promo-code" checked=""
                                                value="">
                                        </div>
                                        <div class="form-check">
                                            <label for="checkbox1">
                                                <span class="promo-success promo-brdr cursor-pointer">
                                                    <span class="promo-key">YATAUPREMIUM</span>
                                                </span>
                                                <span class="text-warning">
                                                    Save <i class="rs">Rs.</i>1,847
                                                </span>
                                                <span class="w-100 float-start">Flat 25% OFF upto Rs. 5,000 on using Au IVY
                                                    and Royale Debit Cards only.<a href="#">T&C</a></span>
                                            </label>
                                            <input type="radio" class="form-check-input" name="promo-code"
                                                value="">
                                        </div>
                                        <div class="form-check">
                                            <label for="checkbox1">
                                                <span class="promo-success promo-brdr cursor-pointer">
                                                    <span class="promo-key">YATAUPREMIUM</span>
                                                </span>
                                                <span class="text-warning">
                                                    Save <i class="rs">Rs.</i>1,847
                                                </span>
                                                <span class="w-100 float-start">Flat 25% OFF upto Rs. 5,000 on using Au IVY
                                                    and Royale Debit Cards only.<a href="#">T&C</a></span>
                                            </label>
                                            <input type="radio" class="form-check-input" name="promo-code"
                                                value="">
                                        </div>
                                        <div class="form-check">
                                            <label for="checkbox1">
                                                <span class="promo-success promo-brdr cursor-pointer">
                                                    <span class="promo-key">YATAUPREMIUM</span>
                                                </span>
                                                <span class="text-warning">
                                                    Save <i class="rs">Rs.</i>1,847
                                                </span>
                                                <span class="w-100 float-start">Flat 25% OFF upto Rs. 5,000 on using Au IVY
                                                    and Royale Debit Cards only.<a href="#">T&C</a></span>
                                            </label>
                                            <input type="radio" class="form-check-input" name="promo-code"
                                                value="">
                                        </div>
                                        <div class="form-check">
                                            <label for="checkbox1">
                                                <span class="promo-success promo-brdr cursor-pointer">
                                                    <span class="promo-key">YATAUPREMIUM</span>
                                                </span>
                                                <span class="text-warning">
                                                    Save <i class="rs">Rs.</i>1,847
                                                </span>
                                                <span class="w-100 float-start">Flat 25% OFF upto Rs. 5,000 on using Au IVY
                                                    and Royale Debit Cards only.<a href="#">T&C</a></span>
                                            </label>
                                            <input type="radio" class="form-check-input" name="promo-code"
                                                value="">
                                        </div>
                                        <div class="form-check">
                                            <label for="checkbox1">
                                                <span class="promo-success promo-brdr cursor-pointer">
                                                    <span class="promo-key">YATAUPREMIUM</span>
                                                </span>
                                                <span class="text-warning">
                                                    Save <i class="rs">Rs.</i>1,847
                                                </span>
                                                <span class="w-100 float-start">Flat 25% OFF upto Rs. 5,000 on using Au IVY
                                                    and Royale Debit Cards only.<a href="#">T&C</a></span>
                                            </label>
                                            <input type="radio" class="form-check-input" name="promo-code"
                                                value="">
                                        </div>
                                        <div class="form-check">
                                            <label for="checkbox1">
                                                <span class="promo-success promo-brdr cursor-pointer">
                                                    <span class="promo-key">YATAUPREMIUM</span>
                                                </span>
                                                <span class="text-warning">
                                                    Save <i class="rs">Rs.</i>1,847
                                                </span>
                                                <span class="w-100 float-start">Flat 25% OFF upto Rs. 5,000 on using Au IVY
                                                    and Royale Debit Cards only.<a href="#">T&C</a></span>
                                            </label>
                                            <input type="radio" class="form-check-input" name="promo-code"
                                                value="">
                                        </div>
                                        <div class="form-check">
                                            <label for="checkbox1">
                                                <span class="promo-success promo-brdr cursor-pointer">
                                                    <span class="promo-key">YATAUPREMIUM</span>
                                                </span>
                                                <span class="text-warning">
                                                    Save <i class="rs">Rs.</i>1,847
                                                </span>
                                                <span class="w-100 float-start">Flat 25% OFF upto Rs. 5,000 on using Au IVY
                                                    and Royale Debit Cards only.<a href="#">T&C</a></span>
                                            </label>
                                            <input type="radio" class="form-check-input" name="promo-code"
                                                value="">
                                        </div>
                                        <div class="form-check">
                                            <label for="checkbox1">
                                                <span class="promo-success promo-brdr cursor-pointer">
                                                    <span class="promo-key">YATAUPREMIUM</span>
                                                </span>
                                                <span class="text-warning">
                                                    Save <i class="rs">Rs.</i>1,847
                                                </span>
                                                <span class="w-100 float-start">Flat 25% OFF upto Rs. 5,000 on using Au IVY
                                                    and Royale Debit Cards only.<a href="#">T&C</a></span>
                                            </label>
                                            <input type="radio" class="form-check-input" name="promo-code"
                                                value="">
                                        </div>
                                        <div class="form-check">
                                            <label for="checkbox1">
                                                <span class="promo-success promo-brdr cursor-pointer">
                                                    <span class="promo-key">YATAUPREMIUM</span>
                                                </span>
                                                <span class="text-warning">
                                                    Save <i class="rs">Rs.</i>1,847
                                                </span>
                                                <span class="w-100 float-start">Flat 25% OFF upto Rs. 5,000 on using Au IVY
                                                    and Royale Debit Cards only.<a href="#">T&C</a></span>
                                            </label>
                                            <input type="radio" class="form-check-input" name="promo-code"
                                                value="">
                                        </div>
                                        <div class="form-check">
                                            <label for="checkbox1">
                                                <span class="promo-success promo-brdr cursor-pointer">
                                                    <span class="promo-key">YATAUPREMIUM</span>
                                                </span>
                                                <span class="text-warning">
                                                    Save <i class="rs">Rs.</i>1,847
                                                </span>
                                                <span class="w-100 float-start">Flat 25% OFF upto Rs. 5,000 on using Au IVY
                                                    and Royale Debit Cards only.<a href="#">T&C</a></span>
                                            </label>
                                            <input type="radio" class="form-check-input" name="promo-code"
                                                value="">
                                        </div>
                                        <div class="form-check">
                                            <label for="checkbox1">
                                                <span class="promo-success promo-brdr cursor-pointer">
                                                    <span class="promo-key">YATAUPREMIUM</span>
                                                </span>
                                                <span class="text-warning">
                                                    Save <i class="rs">Rs.</i>1,847
                                                </span>
                                                <span class="w-100 float-start">Flat 25% OFF upto Rs. 5,000 on using Au IVY
                                                    and Royale Debit Cards only.<a href="#">T&C</a></span>
                                            </label>
                                            <input type="radio" class="form-check-input" name="promo-code"
                                                value="">
                                        </div>
                                        <div class="form-check">
                                            <label for="checkbox1">
                                                <span class="promo-success promo-brdr cursor-pointer">
                                                    <span class="promo-key">YATAUPREMIUM</span>
                                                </span>
                                                <span class="text-warning">
                                                    Save <i class="rs">Rs.</i>1,847
                                                </span>
                                                <span class="w-100 float-start">Flat 25% OFF upto Rs. 5,000 on using Au IVY
                                                    and Royale Debit Cards only.<a href="#">T&C</a></span>
                                            </label>
                                            <input type="radio" class="form-check-input" name="promo-code"
                                                value="">
                                        </div>
                                        <div class="form-check">
                                            <label for="checkbox1">
                                                <span class="promo-success promo-brdr cursor-pointer">
                                                    <span class="promo-key">YATAUPREMIUM</span>
                                                </span>
                                                <span class="text-warning">
                                                    Save <i class="rs">Rs.</i>1,847
                                                </span>
                                                <span class="w-100 float-start">Flat 25% OFF upto Rs. 5,000 on using Au IVY
                                                    and Royale Debit Cards only.<a href="#">T&C</a></span>
                                            </label>
                                            <input type="radio" class="form-check-input" name="promo-code"
                                                value="">
                                        </div>
                                        <div class="form-check">
                                            <label for="checkbox1">
                                                <span class="promo-success promo-brdr cursor-pointer">
                                                    <span class="promo-key">YATAUPREMIUM</span>
                                                </span>
                                                <span class="text-warning">
                                                    Save <i class="rs">Rs.</i>1,847
                                                </span>
                                                <span class="w-100 float-start">Flat 25% OFF upto Rs. 5,000 on using Au IVY
                                                    and Royale Debit Cards only.<a href="#">T&C</a></span>
                                            </label>
                                            <input type="radio" class="form-check-input" name="promo-code"
                                                value="">
                                        </div>
                                        <div class="form-check">
                                            <label for="checkbox1">
                                                <span class="promo-success promo-brdr cursor-pointer">
                                                    <span class="promo-key">YATAUPREMIUM</span>
                                                </span>
                                                <span class="text-warning">
                                                    Save <i class="rs">Rs.</i>1,847
                                                </span>
                                                <span class="w-100 float-start">Flat 25% OFF upto Rs. 5,000 on using Au IVY
                                                    and Royale Debit Cards only.<a href="#">T&C</a></span>
                                            </label>
                                            <input type="radio" class="form-check-input" name="promo-code"
                                                value="">
                                        </div>
                                        <div class="form-check">
                                            <label for="checkbox1">
                                                <span class="promo-success promo-brdr cursor-pointer">
                                                    <span class="promo-key">YATAUPREMIUM</span>
                                                </span>
                                                <span class="text-warning">
                                                    Save <i class="rs">Rs.</i>1,847
                                                </span>
                                                <span class="w-100 float-start">Flat 25% OFF upto Rs. 5,000 on using Au IVY
                                                    and Royale Debit Cards only.<a href="#">T&C</a></span>
                                            </label>
                                            <input type="radio" class="form-check-input" name="promo-code"
                                                value="">
                                        </div>
                                        <div class="form-check">
                                            <label for="checkbox1">
                                                <span class="promo-success promo-brdr cursor-pointer">
                                                    <span class="promo-key">YATAUPREMIUM</span>
                                                </span>
                                                <span class="text-warning">
                                                    Save <i class="rs">Rs.</i>1,847
                                                </span>
                                                <span class="w-100 float-start">Flat 25% OFF upto Rs. 5,000 on using Au IVY
                                                    and Royale Debit Cards only.<a href="#">T&C</a></span>
                                            </label>
                                            <input type="radio" class="form-check-input" name="promo-code"
                                                value="">
                                        </div>
                                        <div class="form-check">
                                            <label for="checkbox1">
                                                <span class="promo-success promo-brdr cursor-pointer">
                                                    <span class="promo-key">YATAUPREMIUM</span>
                                                </span>
                                                <span class="text-warning">
                                                    Save <i class="rs">Rs.</i>1,847
                                                </span>
                                                <span class="w-100 float-start">Flat 25% OFF upto Rs. 5,000 on using Au IVY
                                                    and Royale Debit Cards only.<a href="#">T&C</a></span>
                                            </label>
                                            <input type="radio" class="form-check-input" name="promo-code"
                                                value="">
                                        </div>
                                        <div class="form-check">
                                            <label for="checkbox1">
                                                <span class="promo-success promo-brdr cursor-pointer">
                                                    <span class="promo-key">YATAUPREMIUM</span>
                                                </span>
                                                <span class="text-warning">
                                                    Save <i class="rs">Rs.</i>1,847
                                                </span>
                                                <span class="w-100 float-start">Flat 25% OFF upto Rs. 5,000 on using Au IVY
                                                    and Royale Debit Cards only.<a href="#">T&C</a></span>
                                            </label>
                                            <input type="radio" class="form-check-input" name="promo-code"
                                                value="">
                                        </div>
                                        <div class="form-check">
                                            <label for="checkbox1">
                                                <span class="promo-success promo-brdr cursor-pointer">
                                                    <span class="promo-key">YATAUPREMIUM</span>
                                                </span>
                                                <span class="text-warning">
                                                    Save <i class="rs">Rs.</i>1,847
                                                </span>
                                                <span class="w-100 float-start">Flat 25% OFF upto Rs. 5,000 on using Au IVY
                                                    and Royale Debit Cards only.<a href="#">T&C</a></span>
                                            </label>
                                            <input type="radio" class="form-check-input" name="promo-code"
                                                value="">
                                        </div>
                                        <div class="form-check">
                                            <label for="checkbox1">
                                                <span class="promo-success promo-brdr cursor-pointer">
                                                    <span class="promo-key">YATAUPREMIUM</span>
                                                </span>
                                                <span class="text-warning">
                                                    Save <i class="rs">Rs.</i>1,847
                                                </span>
                                                <span class="w-100 float-start">Flat 25% OFF upto Rs. 5,000 on using Au IVY
                                                    and Royale Debit Cards only.<a href="#">T&C</a></span>
                                            </label>
                                            <input type="radio" class="form-check-input" name="promo-code"
                                                value="">
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-9 col-md-9 col-sm-12">
                        <!-- Room Details -->
                        <div class="card">
                            <div class="card-header">
                                <h5>Hotel Summary</h5>
                            </div>
                            <div class="card-body d-flex align-items-center gap-4 flex-wrap flex-lg-nowrap">
                                <div class="room-decoration flex-shrink-0 position-relative">
                                    <a class="">
                                        <span class="position-absolute top-0 start-0 badge rounded-pill bg-success m-2">
                                            You Save <i class="bx bx-rupee"></i>2,547
                                        </span>
                                        <img src="/flight-assets/images/gallery/52.jpg" alt="">
                                        <div class="position-absolute bottom-0 start-0 w-100 roomname">
                                            Deluxe Room With Breakfast
                                        </div>
                                    </a>
                                </div>
                                <div class="room-content">
                                    <h5><a href="tour-booking.html">GRAND ELYSÉE</a></h5>
                                    <div class="room-info mt-2">
                                        <p class="mb-2"><i class="fas fa-map-marker-alt fa-fw"></i> 10 Rue de la Paix
                                            75001 Paris, France</p>
                                        <div class="room-rating">
                                            <span class="fa fa-star"></span>
                                            <span class="fa fa-star"></span>
                                            <span class="fa fa-star"></span>
                                            <span class="fa fa-star"></span>
                                            <span class="fa fa-star"></span>
                                        </div>
                                        <ul class="room-facilities flex-wrap flex-xl-nowrap">
                                            <li>Breakfast</li>
                                            <li>AC</li>
                                            <li>Mini Bar</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Booking Details  -->
                        <div class="card mt-4">
                            <div class="card-header">
                                <h5>Booking Summary</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="booking-table w-100">
                                        <thead>
                                            <tr>
                                                <th>Check-In</th>
                                                <th>Check-Out</th>
                                                <th>Rooms</th>
                                                <th>Guests</th>
                                                <th>Duration</th>
                                                <th>&nbsp;</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>
                                                    <div class="booking-row-title">22 Sep, 2023</div>
                                                    <p class="booking-row-time mb-0">01:00 PM</p>
                                                </td>
                                                <td>
                                                    <div class="booking-row-title">27 Sep, 2023</div>
                                                    <p class="booking-row-time mb-0">09:00 AM</p>
                                                </td>
                                                <td>
                                                    <div class="booking-row-title">2 Rooms</div>
                                                </td>
                                                <td>
                                                    <div class="booking-row-title">4 Guests</div>
                                                </td>
                                                <td>
                                                    <div class="booking-row-title">3 Days & 2 Nights</div>
                                                </td>
                                                <td>
                                                    <div class="booking-row-title">
                                                        <button
                                                            class="btn-style-two theme-btn btn-outline-warning px-4 py-2 bg-primary">
                                                            <span class="btn-wrap">
                                                                <span class="text-one">Change Room</span>
                                                                <span class="text-two">Change Room</span>
                                                            </span>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="d-flex align-items-center justify-content-evenly">
                                    <p class="mb-3">Cancellation Policy : Cancelled</p>
                                    <p class="mb-3">100% of booking amount</p>
                                </div>
                                <p class="text-center mb-0">You might be charged upto full cost of stay (Inclusion taxes &
                                    service charges) if you do not check-in to the hotel.</p>
                            </div>
                        </div>

                        <!-- Guest Information -->
                        <div class="card mt-4">
                            <div class="card-header">
                                <h5>Enter Traveller Details | <a href="login.php">Sign in</a> to book faster and use eCash
                                </h5>
                            </div>

                            <div class="card-body">
                                <!-- Booking Form -->
                                <div class="booking-form">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <!-- Form Group -->
                                            <div class="form-group mb-0">
                                                <label class="form-label">Email Address</label>
                                                <input type="email" name="email" placeholder="Email Address"
                                                    required>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <!-- Form Group -->
                                            <div class="form-group mb-0">
                                                <label class="form-label">Phone Number</label>
                                                <input type="text" name="phone" placeholder="Phone Number" required>
                                            </div>
                                        </div>
                                        <div class="col-md-12 mb-3">
                                            <p class="text-center">Your booking details will be sent to this email address
                                                and mobile number.</p>
                                        </div>


                                        <div class="col-md-2">
                                            <!-- Form Group -->
                                            <div class="form-group">
                                                <label class="form-label">Title</label>
                                                <select class="custom-select-box select-default px-3">
                                                    <option>Select</option>
                                                    <option>Mrs.</option>
                                                    <option>Mr.</option>
                                                    <option>Ms.</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-md-5">
                                            <!-- Form Group -->
                                            <div class="form-group">
                                                <label class="form-label">First Name</label>
                                                <input type="text" placeholder="First Name & Middle Name">
                                            </div>
                                        </div>

                                        <div class="col-md-5">
                                            <!-- Form Group -->
                                            <div class="form-group">
                                                <label class="form-label">Last Name</label>
                                                <input type="text" placeholder="Last Name">
                                            </div>
                                        </div>

                                        <div class="col-md-12">
                                            <!-- Form Group -->
                                            <div class="form-group">
                                                <label class="form-label">Special Request</label>
                                                <textarea placeholder="e.g. I want early check-in or specify the time you will check-in." cols="40"
                                                    row="2"></textarea>
                                                <p>Special request can't be guaranteed. We will pass these requests to the
                                                    hotels.</p>
                                            </div>
                                        </div>


                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Payment Information -->
                        <div class="card mt-4">

                            <div class="card-body">
                                <ul class="accordion-box style-three">
                                    <li class="accordion block">
                                        <div class="acc-content d-block">
                                            <div class="booking-form content text-center pt-0">
                                                <h6 class="mb-0">Add your GST Details (Optional)</h6>
                                                <p>Claim credit of GST charges. Your taxes may get updated post submitting
                                                    your GST details.</p>
                                                <button
                                                    class="btn-style-two theme-btn btn-outline-warning px-4 py-2 bg-primary">
                                                    <span class="btn-wrap">
                                                        <span class="text-one">Add</span>
                                                        <span class="text-two">Add</span>
                                                    </span>
                                                </button>
                                            </div>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <div class="button-box mt-4 text-center">
                            <a class="btn-style-one theme-btn">
                                <div class="btn-wrap">
                                    <span class="text-one">Continue</span>
                                    <span class="text-two">Continue</span>
                                </div>
                            </a>
                        </div>

                    </div>
                </div>
            </form>
        </div>
    </section>
@endsection
@section('scripts')

@endsection
