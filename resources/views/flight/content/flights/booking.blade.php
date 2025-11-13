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
                <li>Flight Booking</li>
            </ul>
            <h1 class="page-banner_title">Flight Booking</h1>
        </div>
    </section>
    <!-- End Page Banner -->


    <section class="tour-detail-two flight-booking-area">
        <div class="auto-container">
            <form method="post" action="">
                <div class="row clearfix">
                    <div class="col-lg-3 col-md-3 col-sm-12">
                        <div class="position-sticky">
                            <!-- Price Summary  -->
                            <div class="card flight-booking-card">
                                <div class="card-header">
                                    <h5>Fare Details</h5>
                                </div>
                                <div class="card-body">
                                    <ul>
                                        <!-- Base Fare Section -->
                                        <li data-bs-toggle="collapse" data-bs-target="#basefare"
                                            class="d-flex align-items-center justify-content-between mb-2">
                                            <span>Base Fare
                                                ({{ $passengerCounts['ADT'] + $passengerCounts['CHD'] + $passengerCounts['INF'] }}
                                                Traveller)<small><i class="fas fa-chevron-down ms-1"></i></small></span>
                                            <?php
                                            $totalBaseFare = 0;
                                            foreach ($flight['Fares'] as $fare) {
                                                if ($fare['PaxType'] == 'ADT') {
                                                    $totalBaseFare += $fare['BaseFare'] * $passengerCounts['ADT'];
                                                } elseif ($fare['PaxType'] == 'CHD') {
                                                    $totalBaseFare += $fare['BaseFare'] * $passengerCounts['CHD'];
                                                } elseif ($fare['PaxType'] == 'INF') {
                                                    $totalBaseFare += $fare['BaseFare'] * $passengerCounts['INF'];
                                                }
                                            }
                                            ?>
                                            <span><i class="bx bx-pound"></i>{{ number_format($totalBaseFare, 2) }}</span>
                                        </li>
                                        <ul id="basefare" class="collapse">
                                            @foreach ($flight['Fares'] as $fare)
                                                @if ($fare['PaxType'] == 'ADT')
                                                    <li class="d-flex align-items-center justify-content-between mb-2">
                                                        <span>Adult x {{ $passengerCounts['ADT'] }}</span>
                                                        <span><i
                                                                class="bx bx-pound"></i>{{ number_format($fare['BaseFare'] * $passengerCounts['ADT'], 2) }}</span>
                                                    </li>
                                                @elseif($fare['PaxType'] == 'CHD')
                                                    <li class="d-flex align-items-center justify-content-between mb-2">
                                                        <span>Child x {{ $passengerCounts['CHD'] }}</span>
                                                        <span><i
                                                                class="bx bx-pound"></i>{{ number_format($fare['BaseFare'] * $passengerCounts['CHD'], 2) }}</span>
                                                    </li>
                                                @elseif($fare['PaxType'] == 'INF')
                                                    <li class="d-flex align-items-center justify-content-between mb-2">
                                                        <span>Infant x {{ $passengerCounts['INF'] }}</span>
                                                        <span><i
                                                                class="bx bx-pound"></i>{{ number_format($fare['BaseFare'] * $passengerCounts['INF'], 2) }}</span>
                                                    </li>
                                                @endif
                                            @endforeach
                                        </ul>

                                        <!-- Surcharges Section -->
                                        <li data-bs-toggle="collapse" data-bs-target="#surcharges"
                                            class="d-flex align-items-center justify-content-between mb-2">
                                            <span>Fee & Surcharges<small><i
                                                        class="fas fa-chevron-down ms-1"></i></small></span>
                                            <?php
                                            $totalTaxes = 0;
                                            foreach ($flight['Fares'] as $fare) {
                                                if (isset($fare['Taxes']) && is_array($fare['Taxes'])) {
                                                    foreach ($fare['Taxes'] as $tax) {
                                                        if ($fare['PaxType'] == 'ADT') {
                                                            $totalTaxes += $tax * $passengerCounts['ADT'];
                                                        } elseif ($fare['PaxType'] == 'CHD') {
                                                            $totalTaxes += $tax * $passengerCounts['CHD'];
                                                        } elseif ($fare['PaxType'] == 'INF') {
                                                            $totalTaxes += $tax * $passengerCounts['INF'];
                                                        }
                                                    }
                                                } elseif (isset($fare['Taxes']) && is_numeric($fare['Taxes'])) {
                                                    // If Taxes is a single numeric value
                                                    if ($fare['PaxType'] == 'ADT') {
                                                        $totalTaxes += $fare['Taxes'] * $passengerCounts['ADT'];
                                                    } elseif ($fare['PaxType'] == 'CHD') {
                                                        $totalTaxes += $fare['Taxes'] * $passengerCounts['CHD'];
                                                    } elseif ($fare['PaxType'] == 'INF') {
                                                        $totalTaxes += $fare['Taxes'] * $passengerCounts['INF'];
                                                    }
                                                }
                                            }
                                            ?>
                                            <span><i class="bx bx-pound"></i>{{ number_format($totalTaxes, 2) }}</span>
                                        </li>
                                        <ul id="surcharges" class="collapse">
                                            <li class="d-flex align-items-center justify-content-between mb-2">
                                                <span>Total Taxes</span>
                                                <span><i class="bx bx-pound"></i>{{ number_format($totalTaxes, 2) }}</span>
                                            </li>
                                        </ul>
                                    </ul>
                                </div>

                                <div class="card-footer">
                                    <?php
                                    $totalFare = $totalBaseFare + $totalTaxes;
                                    ?>
                                    <h5 class="d-flex align-items-center justify-content-between">
                                        <span>Total Fare</span>
                                        <span><i class="bx bx-pound"></i>{{ number_format($totalFare, 2) }}</span>
                                    </h5>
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
                                            <span><i class="bx bx-pound"></i>500</span>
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
                                                        <span class="text-two w-100">Applied</span>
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

                        <div class="card flight-summary">
                            <div class="card-header">
                                <h5>Review Your Booking</h5>
                            </div>
                            <div class="card-body d-flex align-items-center gap-4 flex-wrap flex-lg-nowrap">
                                <div class="box-content">

                                    <div class="acc-content">
                                        @if ($flight)
                                            @foreach ($flight['Citypairs'] as $citypair)
                                                <div class="itenary-details">
                                                    <span class="trip-time">Total Time: {{ $citypair['Duration'] }}</span>
                                                    <div class="leg-type clearfix">
                                                        <span class="review-title gray">Departure</span>
                                                    </div>

                                                    @foreach ($citypair['FlightSegment'] as $segment)
                                                        <div class="sector-details">
                                                            <article class="row review-article">
                                                                <div
                                                                    class="text-sm-center col-sm-2 col-lg-3 text-xs-left sm-gutter-bottom">
                                                                    <p>
                                                                        <img src="{{ asset('images/' . $segment['FlightLogoName']) }}"
                                                                            class="img-fluid"
                                                                            alt="{{ $segment['MarketingAirlineName'] }}">
                                                                    </p>
                                                                    <div class="airline-box">
                                                                        <span
                                                                            class="ib fs-12 gray">{{ $segment['MarketingAirlineName'] }}
                                                                            <br>
                                                                            <span
                                                                                class="fs-xs gray">{{ $segment['FlightNumber'] }}</span>
                                                                        </span>
                                                                        <br class="hidden-xs-down">
                                                                        <span
                                                                            class="fs-xs gray block">{{ $segment['AirEquipmentType'] }}</span>
                                                                    </div>
                                                                </div>
                                                                <div class="col-sm-10 col-lg-9 bdr bdr-left">
                                                                    <div class="row">
                                                                        <div class="col-md-3">
                                                                            <p class="fs-base">
                                                                                {{ $segment['DepartureDisplayName'] }}
                                                                            </p>
                                                                            <h3 class="fs-24 lh28 bold gray-dark">
                                                                                {{ \Carbon\Carbon::parse($segment['DepartureDateTime'])->format('H:i') }}
                                                                            </h3>
                                                                            <p class="fs-sm gray lh18">
                                                                                <span
                                                                                    class="bold">{{ \Carbon\Carbon::parse($segment['DepartureDateTime'])->format('Y-m-d') }}</span>
                                                                                <br>
                                                                                <span
                                                                                    class="gray-light">{{ $segment['OriginAirportName'] }}</span>
                                                                            </p>
                                                                        </div>
                                                                        <div class="col-md-6 text-center">
                                                                            <p class=""><i class='bx bx-time'></i>
                                                                                {{ $segment['Duration'] }} <span
                                                                                    class="mx-1">|</span> <i
                                                                                    class="fas fa-utensils"></i>
                                                                                {{ $segment['LayoverTime'] ? $segment['LayoverTime'] : 'No Layover' }}
                                                                                <span class="mx-1">|</span> Economy
                                                                            </p>
                                                                            <p class="hidden-sm-down two-dots">
                                                                                <i class="bx bxs-plane-alt ytfi-plane"><span
                                                                                        class="type-text">Flight</span></i>
                                                                            </p>
                                                                            <p class="fs-sm gray-light">Baggage Allowance:
                                                                                {{ $segment['baggageAllowance'] }}
                                                                            </p>
                                                                            <a href="{{ $segment['baggageInfoUrl'] }}"
                                                                                target="_blank">View Fare Rules</a>
                                                                        </div>
                                                                        <div class="col-md-3">
                                                                            <p class="fs-base">
                                                                                {{ $segment['DisplayName'] }}
                                                                            </p>
                                                                            <h3 class="fs-24 lh28 bold gray-dark">
                                                                                {{ \Carbon\Carbon::parse($segment['ArrivalDateTime'])->format('H:i') }}
                                                                            </h3>
                                                                            <p class="fs-sm gray lh18">
                                                                                <span
                                                                                    class="bold">{{ \Carbon\Carbon::parse($segment['ArrivalDateTime'])->format('Y-m-d') }}</span>
                                                                                <br>
                                                                                <span
                                                                                    class="gray-light">{{ $segment['DestinationAirportName'] }}</span>
                                                                            </p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </article>

                                                            @if (!empty($segment['IntermediateStops']))
                                                                <section class="layover-seprator"></section>
                                                                <div class="text-center clearfix">
                                                                    <div class="col-sm-2 col-lg-3"></div>
                                                                    <div
                                                                        class="box-condensed pr col-sm-10 col-lg-9 padd-none mx-auto">
                                                                        <div class="block fs-12 msg-bar my-2">
                                                                            <i class="ytfi-info-circled"></i>
                                                                            Change planes at <span
                                                                                class="bold">{{ $segment['IntermediateStops'][0]['AirportName'] }}</span>,
                                                                            Connecting Time: <span
                                                                                class="bold">{{ $segment['IntermediateStops'][0]['LayoverTime'] }}</span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            @endif
                                                        </div>
                                                        <hr class="leg-seprator">
                                                    @endforeach
                                                </div>
                                            @endforeach
                                        @else
                                            <p>No flight information available.</p>
                                        @endif
                                    </div>

                                    <div class="note-block-new full-lrb">
                                        <i class="fas fa-info-circle"></i>
                                        <span class="bold fs-sm">Important Note</span>
                                        <ul class="">

                                            <li class="">
                                                <span class="fs-sm">Two or more separate PNRs will be created and the
                                                    airline may depart from a
                                                    different
                                                    terminal.</span>
                                            </li>
                                            <li class="">
                                                <span class="fs-sm">The special discounted fares are applicable only to
                                                    the students pursuing
                                                    studies in a
                                                    bonafide school/university. A
                                                    valid identity card issued by the respective University/ form signed by
                                                    the head of the
                                                    Institution/Student visa
                                                    copy
                                                    (I 20 form) is a necessary condition for travel under this offer and
                                                    passengers will be required
                                                    to produce the
                                                    documents
                                                    at the Airline check in counter at the airport</span>
                                            </li>
                                            <li>
                                                <span class="fs-sm"><b class=""> fare </b>is not available on <b
                                                        class=""> New Delhi - Mumbai</b> <span
                                                        style="padding-left:0" class="">flight</span> <span
                                                        style="padding-left:0" class=""> and </span> <b
                                                        class=""> Mumbai - New Delhi</b> <span
                                                        style="padding-left:0"> flight</span>, please review flight details
                                                    before booking.</span>
                                            </li>
                                            <li class="">
                                                <span class="fs-sm">The Fare Rules for your flight selection have changed.
                                                    Please review them before
                                                    proceeding.</span>
                                            </li>
                                            <li>
                                                <span class="fs-sm">This is a special fare given by the airline. The
                                                    airline does not allow partial
                                                    cancellation.</span>
                                            </li>
                                        </ul>
                                    </div>

                                </div>
                            </div>
                        </div>

                        <form action="/book-flight" method="POST" class="pax-details-form">
                            @csrf
                            <input type="hidden" name="itenaryId" value="{{ $flight['ItineraryId'] }}">
                            <div class="card mt-4">
                                <div class="card-header">
                                    <h5>Enter Traveller Details</h5>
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
                                                    <input type="text" name="phone" placeholder="Phone Number"
                                                        required>
                                                </div>
                                            </div>
                                            <div class="col-md-12 mb-3">
                                                <p class="text-center">Your booking details will be sent to this email
                                                    address
                                                    and mobile number.</p>
                                            </div>
                                            <div class="col-md-12 mb-3">
                                                <h5 class="mb-3">Traveller Information</h5>
                                                <p><span class="bg-warning p-1">Important Note:</span> Please ensure that
                                                    the
                                                    names of the passengers on the travel documents is the same as on their
                                                    government issued identity proof.</p>
                                            </div>
                                            <div class="col-md-12 text-end mb-3">
                                                <button id="addPassenger" type="button" class="btn btn-primary">+ Add
                                                    Passenger</button>
                                            </div>
                                            <div id="passengerForms">
                                                <div class="row passenger-form mb-3 border-bottom">
                                                    <div class="col-md-2">
                                                        <div class="form-group">
                                                            <label class="form-label">Pax
                                                                Type</label>
                                                            <select name="passenger_type0"
                                                                class="form-select d-inline-block w-auto me-2">
                                                                <option value="" selected>Passenger Type</option>
                                                                <option value="ADT">Adult</option>
                                                                <option value="CHD">Child</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <div class="form-group">
                                                            <label class="form-label">Title</label>
                                                            <select name="title0" class="form-select px-3">
                                                                <option selected>Select</option>
                                                                <option value="Mrs.">Mrs.</option>
                                                                <option value="Mr.">Mr.</option>
                                                                <option value="Ms.">Ms.</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label class="form-label">First Name</label>
                                                            <input name="first_name0" type="text"
                                                                placeholder="First Name & Middle Name">
                                                        </div>
                                                    </div>

                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label class="form-label">Last Name</label>
                                                            <input name="last_name0" type="text"
                                                                placeholder="Last Name">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <div class="form-group">
                                                            <label class="form-label">Pax DOB</label>
                                                            <input class="dob" type="text" id=""
                                                                name="dob0" placeholder="Select Date">
                                                        </div>
                                                    </div>
                                                    <div class="col-12">
                                                        <p class="fw-bold">Passport Details</p>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <div class="form-group">
                                                            <label class="form-label">Passport No.</label>
                                                            <input name="pass_no0" type="text"
                                                                placeholder="Passport Number">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <div class="form-group">
                                                            <label class="form-label">Nationality</label>
                                                            <input name="nationality0" type="text"
                                                                placeholder="Nationality">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label class="form-label">Issuing Country</label>
                                                            <input name="country_of_issue0" type="text"
                                                                placeholder="Country Of Issue">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <div class="form-group">
                                                            <label class="form-label">Issue Date</label>
                                                            <input class="dob" name="issue_date0" type="text"
                                                                placeholder="Passport Issue Date">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <div class="form-group">
                                                            <label class="form-label">Expiry Date</label>
                                                            <input class="dob" name="expiry_date0" type="text"
                                                                placeholder="Passport Expiry Date">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row mt-3">
                                                <div class="col-md-12 mb-3">
                                                    <div class="d-flex justify-content-between">
                                                        <h5 class="mb-3">Address Information</h5>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <!-- Form Group -->
                                                    <div class="form-group">
                                                        <label class="form-label">Address number 1</label>
                                                        <input type="text" class="form-control"
                                                            placeholder="Address number 1" name="street">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <!-- Form Group -->
                                                    <div class="form-group">
                                                        <label class="form-label">Address number 2</label>
                                                        <input type="text" class="form-control"
                                                            placeholder="Address number 2" name="house_number">
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <!-- Form Group -->
                                                    <div class="form-group">
                                                        <label class="form-label">City</label>
                                                        <input type="text" class="form-control" name="city"
                                                            placeholder="City">
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <!-- Form Group -->
                                                    <div class="form-group">
                                                        <label class="form-label">Post Code</label>
                                                        <input type="text" name="postal_code" class="form-control"
                                                            placeholder="Postal Code">
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <!-- Form Group -->
                                                    <div class="form-group">
                                                        <label class="form-label">Country</label>
                                                        <input type="text" class="form-control" name="country"
                                                            placeholder="Country">
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card mt-4">

                                <div class="card-body">
                                    <ul class="accordion-box style-three">
                                        <li class="accordion block">
                                            <div class="acc-content d-block">
                                                <div class="booking-form content text-center pt-0">
                                                    <h6 class="mb-0">Add your GST Details (Optional)</h6>
                                                    <p>Claim credit of GST charges. Your taxes may get updated post
                                                        submitting
                                                        your GST details.</p>
                                                    <button type="button"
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
                                <button type="submit" class="btn-style-one theme-btn">
                                    <div class="btn-wrap">
                                        <span class="text-one">Continue</span>
                                        <span class="text-two">Continue</span>
                                    </div>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </form>
        </div>
    </section>
@endsection
@section('scripts')
    <script>
        flatpickr(".dob", {
            dateFormat: "m/d/Y",
        });
    </script>
    <script>
        let passengerCount = 1;

        $('#addPassenger').on('click', function() {
            passengerCount++;
            let newForm = $('.passenger-form:first').clone();

            // Update the name attributes for passenger type and other fields
            newForm.find('select[name^="passenger_type"]').attr('name', 'passenger_type' + (passengerCount - 1));
            newForm.find('select[name^="title"]').attr('name', 'title' + (passengerCount - 1));
            newForm.find('input[name^="first_name"]').attr('name', 'first_name' + (passengerCount - 1));
            newForm.find('input[name^="last_name"]').attr('name', 'last_name' + (passengerCount - 1));
            newForm.find('input[name^="dob"]').attr('name', 'dob' + (passengerCount - 1));

            // Clear the values in the cloned form
            newForm.find('select').val('Passenger Type'); // Reset to default value
            newForm.find('input').val('');

            // Reinitialize any date picker or other plugin for the new fields
            newForm.find('.dob').flatpickr({
                dateFormat: "m/d/Y",
            }); // Reinitialize flatpickr

            // Append the new form
            $('#passengerForms').append(newForm);
        });
    </script>
    <script>
        $('.pax-details-form').on('submit', function(e) {
            var formData = new FormData(this);
            $.ajax({
                url: this.action,
                type: 'post',
                data: formData,
                cache: false,
                contentType: false,
                processData: false,
                success: function(response) {
                    if (response.status === 200) {
                        $('#toastBody').html(response.message);
                        $('.toast').removeClass('text-bg-danger');
                        $('.toast').addClass('text-bg-success');
                        Toast.show();
                        setTimeout(() => {
                            Toast.hide();
                        }, 1500);
                    } else {
                        $('#toastBody').html(response.message);
                        console.log(response.response);
                        $('.toast').removeClass('text-bg-success');
                        $('.toast').addClass('text-bg-danger');
                        Toast.show();
                        setTimeout(() => {
                            Toast.hide();
                        }, 1500);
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
        })
    </script>
@endsection
