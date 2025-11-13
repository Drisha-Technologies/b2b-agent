@extends('flight.layouts.main')
@section('title', 'Landing Agent Signup')
@section('keywords')
@section('description')
@section('styles')
    <link href="/flight-assets/css/flight.css" rel="stylesheet">
     <link rel="stylesheet" href="http://localhost:88/imrantravel/public/css/bootstrap.min.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap" rel="stylesheet">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-slider/11.0.2/css/bootstrap-slider.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.css"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick-theme.min.css"/>
  <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-datetimepicker/2.5.20/jquery.datetimepicker.min.css"/>
 

  <link rel="stylesheet" href="http://localhost:88/imrantravel/public/css/main-style.css">
  <link rel="stylesheet" href="http://localhost:88/imrantravel/public/css/simple-lightbox.css?v2_14_0=" />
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

     <?php
                            

                               
// Load and decode JSON
//$flight_data = json_decode($flight_data, true);

// Extract flights

function layoverOutsideRange($schedules, $scheduleDescs, $range) {
    if (!$range) return false;
    $min = 0; $max = 24;
    if ($range == 5) { $min = 0; $max = 5; }
    elseif ($range == 10) { $min = 5; $max = 10; }
    elseif ($range == 15) { $min = 10; $max = 15; }
    for ($i = 0; $i < count($schedules) - 1; $i++) {
        $arrTime = new DateTime($scheduleDescs[$schedules[$i]['ref']]['arrival']['time']);
        $depTime = new DateTime($scheduleDescs[$schedules[$i+1]['ref']]['departure']['time']);
        $gap = $arrTime->diff($depTime);
        $hours = $gap->h + $gap->i / 60;
        if ($hours < $min || $hours > $max) {
            return true;
        }
    }
    return false;
}
$m=1;



?>



<?php
// /$flight_data = json_decode(file_get_contents('one_way_search_response.txt'), true);
 $baseUrl ='';
 $_GET['passenger']=1;
$itineraries = $flight_data['groupedItineraryResponse']['itineraryGroups'][0]['itineraries'];
$legDescs = array_column($flight_data['groupedItineraryResponse']['legDescs'], null, 'id');
$scheduleDescs = array_column($flight_data['groupedItineraryResponse']['scheduleDescs'], null, 'id');
$baggageDescs = array_column($flight_data['groupedItineraryResponse']['baggageAllowanceDescs'], null, 'id');


$priceFrom = isset($_GET['price_from']) ? (float)$_GET['price_from'] : null;
$priceTo = isset($_GET['price_to']) ? (float)$_GET['price_to'] : null;
$stops = isset($_GET['stops']) ? (int)$_GET['stops'] : null;
$layoverRange = isset($_GET['layovertime']) ? (int)$_GET['layovertime'] : null;

foreach ($itineraries as $index => $itinerary) {
    $pricing = $itinerary['pricingInformation'][0];
    $fare = $pricing['fare']['passengerInfoList'][0]['passengerInfo']['passengerTotalFare'];
    $baggageRef = $pricing['fare']['passengerInfoList'][0]['passengerInfo']['baggageInformation'][0]['allowance']['ref'] ?? null;

    $legs = $itinerary['legs'];
    $legDetail = $legDescs[$legs[0]['ref']];
    $outboundLeg = $legDescs[$legs[0]['ref']];
    $scheduleRefs = $legDetail['schedules'];

    $classOfService =  $pricing['fare']['passengerInfoList'][0]['passengerInfo']['fareComponents'][0]['segments'][0]['segment']['bookingCode'] ?? null;
    $cabinCode =  $pricing['fare']['passengerInfoList'][0]['passengerInfo']['fareComponents'][0]['segments'][0]['segment']['cabinCode'] ?? null;

    $cabin='';
    if($cabinCode=='P')
    {
        $cabin="PremiumFirst";
    }

    if($cabinCode=='F')
    {
        $cabin="First";
    }

    if($cabinCode=='J')
    {
        $cabin="PremiumBusiness";
    }

    if($cabinCode=='C')
    {
        $cabin="Business";
    }
    if($cabinCode=='S')
    {
        $cabin="PremiumEconomy";
    }
    if($cabinCode=='Y')
    {
        $cabin="Economy";
    }

    $departureSchedule = $scheduleDescs[$scheduleRefs[0]['ref']];
    $arrivalSchedule = $scheduleDescs[end($scheduleRefs)['ref']];

    $fromCode = $departureSchedule['departure']['airport'];
    $fromCity = $departureSchedule['departure']['city'] ?? $fromCode;
    $toCode = $arrivalSchedule['arrival']['airport'];
    $toCity = $arrivalSchedule['arrival']['city'] ?? $toCode;

    $carrierCode = $departureSchedule['carrier']['marketing'];
    $flightNumber = $departureSchedule['carrier']['marketingFlightNumber'];

    $departureTime = new DateTime($departureSchedule['departure']['time']);
    $arrivalTime = new DateTime($arrivalSchedule['arrival']['time']);

    $departureTime1 = $departureSchedule['departure']['time'];
    $arrivalTime1 = $arrivalSchedule['arrival']['time'];


    $legDescriptions = $flight_data['groupedItineraryResponse']['itineraryGroups'][0]['groupDescription']['legDescriptions'];
    $departureDate = new DateTime($legDescriptions[0]['departureDate']);
    $departureDate1 = $legDescriptions[0]['departureDate'];

    $durationMin = isset($legDetail['elapsedTime']) ? $legDetail['elapsedTime'] : 0 ;
    $durationText = floor($durationMin / 60) . ' H ' . ($durationMin % 60) . ' M';

    $baggage = isset($baggageDescs[$baggageRef]['pieceCount']) ?
        $baggageDescs[$baggageRef]['pieceCount'] . ' PC' :
        (isset($baggageDescs[$baggageRef]['weight']) ? $baggageDescs[$baggageRef]['weight'] . ' ' . $baggageDescs[$baggageRef]['unit'] : 'N/A');

    $base = number_format($fare['equivalentAmount'], 2);
    $tax = number_format($fare['totalTaxAmount'], 2);
    $total = number_format($fare['totalFare'], 2);
    $price = number_format($fare['totalFare'], 2);

    $totalStops = count($outboundLeg['schedules']) - 1;

    if (($priceFrom && $price < $priceFrom) || ($priceTo && $price > $priceTo)) continue;
    if ($stops !== null && $totalStops !== $stops) continue;
    if (layoverOutsideRange($outboundLeg['schedules'], $scheduleDescs, $layoverRange)) continue;
     

    $firstSchedule = $scheduleDescs[$outboundLeg['schedules'][0]['ref']];
    if(isset($_GET['airlines'])){
        $airlines = $_GET['airlines'];
        if(!in_array($firstSchedule['carrier']['marketing'], $airlines)) {
            
            continue;
        } 
    }


    echo "
    <div class='fl-list-inner' data-price='{$total}'>
        <div class='row'>
            <div class='col-md-9'>
                <div class='dr-lft-box'>
                    <div class='fl-way-main mb-3'>
                        <div class='fl-list-heading'>
                            <span>Outbound</span>
                            <h4>{$departureDate->format('d F')}</h4>
                        </div>
                        <div class='logo-fl-time-outer'>
                                                  

                            <div class='logo-code'>
                                <img class='img-gap5' src='{$baseUrl}public/images/airlines/{$carrierCode}.png' alt=''>
                                <b><span class='fl-code'>{$carrierCode}<br>{$flightNumber}</span></b>
                            </div>
                            <div class='loop-flight-main'>
                                <div class='loop-fl-city'>
                                    <h4>{$fromCode}</h4>
                                    <small>{$fromCity} Airport</small>
                                </div>
                                <div class='loop-flight-outer'>
                                    <div class='loop-flight-loc'>
                                        <h5>{$departureTime->format('H:i')}</h5>
                                        <span>{$departureDate->format('d F')}</span>
                                    </div>
                                    <div class='loop-flight-center'>
                                        <small>{$durationText}</small>
                                        <div class='flight-line'><span></span><i class='fa-solid fa-plane'></i></div>
                                        <small>" . (count($scheduleRefs) - 1) . " Connection</small>
                                    </div>
                                    <div class='loop-flight-loc'>
                                        <h5>{$arrivalTime->format('H:i')}</h5>
                                        <span></span>
                                    </div>
                                </div>
                                <div class='loop-fl-city'>
                                    <h4>{$toCode}</h4>
                                    <small>{$toCity} Airport</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class='col-md-3 p-0'>
                <div class='dr-right-box'>
                    <div class='b-1'>
                        <ul class='fav-tab'>
                            <li><a href='#' class='addFav'><img src='{$baseUrl}public/images/icons/add-fav.svg' alt=''></a></li>
                            <li><a data-toggle='modal' data-target='#quote_modal'><img src='{$baseUrl}public/images/icons/rulses-icon.svg' alt=''></a></li>
                            <li><a href='#' data-toggle='modal' data-target='#share-pop{$index}' class='share-btn'><i class='fa-solid fa-share-nodes'></i></a></li>
                        </ul>
                        <h2>£ {$total} <small>(For {$_GET['passenger']} Passenger)</small></h2>
                        <p>{$cabin}</p>
                    </div>
                    <div class='b2'>
                       
                    </div>
                </div>
            </div>

            <div class='col-md-12'>
                <div class='iternary-bar'>
                    <ul>
                        <li data-toggle='modal' data-target='#modal{$index}'><i class='fa-solid fa-plane'></i> Itinerary</li>
                        <li><small><i class='fa-solid fa-suitcase'></i> Baggage: {$baggage}</small></li>
                        <li data-toggle='collapse' data-target='#fareBreakup{$index}'><i class='fa-solid fa-gear'></i> Fare <span class='hd-ms'>Breakup</span></li>
                    </ul>
                </div>

                <div class='fare-break-content collapse' id='fareBreakup{$index}'>
                    <table class='table fare-break-table'>
                        <thead>
                            <tr><th>Passengers</th><th>Base Fare</th><th>Taxes</th><th class='text-right'>Total</th></tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1 (1x Adult)</td>
                                <td>£ {$base}</td>
                                <td>£ {$tax}</td>
                                <td class='text-right'>£ {$total}</td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr><td colspan='4' class='text-right'>Grand Total: £ {$total}</td></tr>
                        </tfoot>
                    </table>
                </div>


            </div>
        </div>

         <!-- Modal -->
        <div class='modal fade' id='modal{$index}'>
            <div class='modal-dialog modal-lg'>
                <div class='modal-content'>
                    <div class='modal-header'>
                        <h4 class='modal-title'>Flight Details</h4>
                        <button type='button' class='close' data-dismiss='modal'>&times;</button>
                    </div>
                    <div class='modal-body p-0'>
                    <div class='itry-pop-outer'>
                            <div class='dr-lft-box'>
                                <div class='fl-way-main mb-3'>
                                    <div class='fl-list-heading'>
                                        <div class='bx-1'>
                                            <span>Outbound</span>
                                            <h4>{$fromCode} to {$toCode}</h4>
                                        </div>
                                        <div class='bx-2'>
                                            <h5><i class='fa-solid fa-clock'></i> <span class='hd-ms'>Total Flight Duration:</span> {$durationText}</h5>
                                        </div>
                                    </div>";

                             $segdata ='';        
                            foreach ($scheduleRefs as $ref) {
                                $seg = $scheduleDescs[$ref['ref']];
                                $depTime = new DateTime($seg['departure']['time']);
                                $arrTime = new DateTime($seg['arrival']['time']);
                                $carrier = $seg['carrier']['marketing'];
                              //  $ClassOfService=$seg['segment']['bookingCode'];
                                $fnum = $seg['carrier']['marketingFlightNumber'];
                                $from = $seg['departure']['airport'];
                                $fromCity = $seg['departure']['city'] ?? $from;
                                $to = $seg['arrival']['airport'];
                                $toCity = $seg['arrival']['city'] ?? $to;
                                $flightDuration = isset($seg['elapsedTime']) ? $seg['elapsedTime'] : 0 ;
                                $flightDurationText = floor($flightDuration / 60) . ' hr ' . ($flightDuration % 60) . ' min';


                                // echo "<li class='list-group-item'>
                                //     {$carrier}{$fnum}: {$from} ({$depTime}) → {$to} ({$arrTime})
                                // </li>";

                                

        echo "<div class='logo-fl-time-outer'>
                <div class='logo-code'>
                    <img class='img-gap5' src='{$baseUrl}public/images/airlines/{$carrier}.png' width='100px' alt='image'>
                    <b><span class='fl-code'> {$carrier} <br> {$fnum}</span></b>
                </div>
                <div class='loop-flight-main'>
                    <div class='loop-flight-outer'>
                        <div class='loop-flight-loc'>
                            <h5>{$depTime->format('H:i')}</h5>
                            <span>{$departureDate->format('D M')}</span>
                            <span>{$from}</span>
                            <small>{$fromCity} Airport</small>
                        </div>
                        <div class='loop-flight-center'>
                            <small>{$flightDurationText}</small>
                            <div class='flight-line'><span></span><i class='fa-solid fa-plane'></i></div>
                            <small><i class='fa-solid fa-suitcase'></i> Baggage: {$baggage}</small>
                        </div>
                        <div class='loop-flight-loc'>
                            <h5>{$arrTime->format('H:i')}</h5>
                            <span></span>
                            <span>{$to}</span>
                            <small>{$toCity} Airport</small>
                        </div>
                    </div>
                </div>
            </div>";

             if (isset($scheduleRefs[$index+1])) {
            $nextSeg = $scheduleDescs[$scheduleRefs[$index+1]['ref']];
            $nextDep = new DateTime($nextSeg['departure']['time']);
            $connection = $nextDep->diff($arrTime);
            $connStr = $connection->h . ' hr ' . $connection->i . ' min';
            echo "<p class='connection-time'>Connection time: {$connStr}</p>";
            }

            if(!empty($segdata))
            {
                $segdata .= ',';
            }

            $segdata .= '{
                            "Number": '.$fnum.',
                            "DepartureDateTime": "'.$departureDate1.'T'.$depTime->format('H:i:s').'",
                            "ArrivalDateTime": "'.$departureDate1.'T'.$arrTime->format('H:i:s').'",
                            "Type": "A",
                            "ClassOfService": "'.$classOfService.'",
                            "OriginLocation": {
                                "LocationCode": "'.$from.'"
                            },
                            "DestinationLocation": {
                                "LocationCode": "'.$to.'"
                            },
                            "Airline": {
                                "Operating": "'.$carrier.'",
                                "Marketing": "'.$carrier.'"
                            }
                        }';



                                
                            }
                        echo " 
                    </div>
                </div>
            </div>
        </div>
        </div>
        </div>
        </div>
    </div>
    ";

    $_SESSION['AirSegment'.$m]=$segdata;
     $m++;
}
?>

 

 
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
        
        var lastPage =100;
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
