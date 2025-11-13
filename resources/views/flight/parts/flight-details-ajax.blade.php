@php
    $last_segment = end($flight['Citypairs'][0]['FlightSegment']);
@endphp
@php
    // Initialize an array to store check-in baggage weights for each segment
    $checkinWeights = [];

    // Loop through each Citypair
    foreach ($flight['Citypairs'] as $citypair) {
        // Loop through each FlightSegment in the Citypair
        foreach ($citypair['FlightSegment'] as $segment) {
            // Get the route key
            $routeKey = $segment['DepartureLocationCode'] . '-' . $segment['ArrivalLocationCode'];

            // Check if baggage allowance exists for the route
            if (isset($flight['Fares'][0]['baggageAllowance'][$routeKey])) {
                foreach ($flight['Fares'][0]['baggageAllowance'][$routeKey] as $baggage) {
                    // Check if 'type' is 'CHECKIN' and store the weight
                    if (isset($baggage['type']) && $baggage['type'] === 'CHECKIN') {
                        $checkinWeights[$routeKey][] = $baggage['weight'];
                    }
                }
            }
        }
    }
@endphp
<div class="modal-header">
    <h4 class="modal-title fs-6" id="bookflightModalLabel">Your Flight To {{ $last_segment['DisplayName'] }}</h4>
    <a href="#" class="text-muted fs-4" data-bs-dismiss="modal" aria-label="Close"><i class='bx bx-x'></i></a>
</div>
<div class="modal-body px-4 py-4 px-xl-5 px-lg-5">
    <div class="upper-section01 mb-3 mt-3">
        <div class="alert alert-success" role="alert">
            13% lower CO2 emissions than the average of all flights we offer for this route
        </div>
    </div>


    <div class="flight-details pr slide-down ovf-hidden full-width full-details">

        <ul class="nav nav-pills mb-4 align-items-center gap-1" id="pills-tab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="pills-tab4-tab" data-bs-toggle="pill" data-bs-target="#pills-tab4"
                    type="button" role="tab" aria-controls="pills-tab4" aria-selected="true">Flight Details
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="pills-tab5-tab" data-bs-toggle="pill" data-bs-target="#pills-tab5"
                    type="button" role="tab" aria-controls="pills-tab5" aria-selected="false">Fare Summary
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="pills-tab6-tab" data-bs-toggle="pill" data-bs-target="#pills-tab6"
                    type="button" role="tab" aria-controls="pills-tab6" aria-selected="false">Fare Rules
                </button>
            </li>

        </ul>
        <div class="details">
            <div class="contents white-bg ">
                <div class="pr container">
                    <div class="tab-content scroll-v" id="pills-tabContent">
                        <div class="tab-pane fade show active" id="pills-tab4" role="tabpanel"
                            aria-labelledby="pills-tab4-tab" tabindex="0">
                            @foreach ($flight['Citypairs'][0]['FlightSegment'] as $index => $f)
                                <div class="schedule">
                                    <div class="airline-det fs-13 flex">
                                        <div class="logo clearfix"><span class="ytfi-plane"><span
                                                    class="airline-logo"><img src="/{{ $f['FlightLogoName'] }}"
                                                        alt=""></span></span>
                                        </div>
                                        <div class="airline text-left">
                                            <div class="airline-text full-width mb-2"><span
                                                    class="i-b name fs-13 ellipsis pull-left" title="SpiceJet">
                                                    {{ $f['MarketingAirlineName'] }}</span><span class="mr-2">,
                                                    {{ $f['MarketingAirline'] }}-{{ $f['FlightNumber'] }}</span><span
                                                    class="ellipsis font-lightestgrey fs-12 i-b air-className v-aligm-m"
                                                    title="Economy"> ({{ $flight['CabinClass'] }})</span></div>
                                            <div class="airline-sub fs-10 font-lightgrey i-b ellipsis full pull-left">
                                                <span>{{ $f['AirEquipmentType'] }}</span>
                                            </div>
                                        </div>
                                        <div class="amenties text-right fs-13">
                                            <div class="amenety font-lightgrey i-b meal">
                                                <div class="tipsy">
                                                    <img src="/flight-assets/images/icons/hotel-detail-4.png"
                                                        class="img-fluid" alt="..." width="15px">
                                                    <div class="text-center tipsy-content fs-10 bottom bottom-center">
                                                        <p class="content">Paid Meal</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="amenety font-lightgrey i-b wifi disabled">
                                                <div class="tipsy">
                                                    <img src="/flight-assets/images/icons/hotel-detail-2.png"
                                                        class="img-fluid" alt="..." width="15px">
                                                    <div class="text-center tipsy-content fs-10 bottom bottom-center">
                                                        <p class="content"></p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="amenety font-lightgrey i-b seat disabled">
                                                <div class="tipsy"><img src="/flight-assets/images/flight/seat.png"
                                                        class="img-fluid" alt="..." width="15px">
                                                    <div class="text-center tipsy-content fs-10 bottom bottom-center">
                                                        <p class="content"></p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="amenety font-lightgrey i-b power disabled">
                                                <div class="tipsy"><img src="/flight-assets/images/flight/supply.png"
                                                        class="img-fluid" alt="..." width="15px">
                                                    <div class="text-center tipsy-content fs-10 bottom bottom-right">
                                                        <p class="content"></p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="amenety font-lightgrey i-b entTyp disabled">
                                                <div class="tipsy"><img src="/flight-assets/images/flight/play.png"
                                                        class="img-fluid" alt="..." width="15px">
                                                    <div class="text-center tipsy-content fs-10 bottom bottom-right">
                                                        <p class="content"></p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="text-center full-width schedule-det clearfix">
                                        <div class="pr-18 depart-det city pull-left text-left">
                                            <div class="mb-2 fs-13 no-wrap ellipsis" title="New Delhi (DEL)">
                                                {{ $f['DepartureDisplayName'] }} ({{ $f['DepartureLocationCode'] }})
                                            </div>
                                            <div class="bold fs-16 mb-2">
                                                {{ \Carbon\Carbon::parse($f['DepartureDateTime'])->format('H:i') }}
                                            </div>
                                            <div class="bold fs-12 mb-5">
                                                {{ \Carbon\Carbon::parse($f['DepartureDateTime'])->format('D, d M Y') }}
                                            </div>
                                            {{-- <div class="font-lightestgrey fs-12 ellipsis" title="Indira Gandhi ,T-3">
                                                <span>Indira Gandhi</span><span class="ml-2">,T-3</span>
                                            </div> --}}
                                        </div>
                                        <div class="duration-stop pull-left text-center clearfix pr"><span
                                                class="fs-12 i-b mb-14 no-wrap"><i
                                                    class='bx bx-time align-middle me-1'></i><span
                                                    class="fs-12 du text-left mb-14">{{ $f['Duration'] }}</span></span>
                                            <div class="bdr-btm-grey full-width pull-left pr"><i
                                                    class="abs white-bg transport-icon abs font-lightestgrey bx bxs-plane-alt"></i>
                                            </div>
                                            <div class="fs-12 du mt-10 no-wrap"><span class="">Non
                                                    Stop</span></div>
                                        </div>
                                        <div class="arrive-det city pull-left text-left">
                                            <div class="mb-2 fs-13 no-wrap ellipsis" title="Mumbai (BOM)">
                                                {{ $f['DestinationAirportName'] }} ({{ $f['ArrivalLocationCode'] }})
                                            </div>
                                            <div class="bold fs-16 mb-2">
                                                {{ \Carbon\Carbon::parse($f['ArrivalDateTime'])->format('H:i') }}
                                            </div>
                                            <div class="bold fs-12 mb-5">
                                                {{ \Carbon\Carbon::parse($f['ArrivalDateTime'])->format('D, d M Y') }}
                                            </div>
                                            {{-- <div class="ellipsis font-lightestgrey fs-12"
                                                title="Chatrapati Shivaji ,T-1">
                                                <span>Chatrapati
                                                    Shivaji</span><span class="ml-2">,T-1</span>
                                            </div> --}}
                                        </div>
                                    </div>
                                    <div class="amen-details mb-15 text-center">
                                        <div class="fs-12 no-wrap">
                                            <span class="baggage">
                                                @php
                                                    // Determine the route key for the current segment
                                                    $routeKey =
                                                        $f['DepartureLocationCode'] . '-' . $f['ArrivalLocationCode'];
                                                    $checkinWeight = !empty($checkinWeights[$routeKey])
                                                        ? implode(', ', $checkinWeights[$routeKey])
                                                        : 'N/A';
                                                @endphp
                                                Checkin Baggage: <i class='bx bxs-briefcase align-text-top'></i>
                                                {{ $checkinWeight }} kgs
                                            </span>
                                            <span class="meal">Paid Meal: <i
                                                    class='bx bxs-dish align-text-top'></i></span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="tab-pane fade" id="pills-tab5" role="tabpanel" aria-labelledby="pills-tab5-tab"
                            tabindex="0">
                            <div class="v-aligm-t">
                                <div class="rules v-aligm-t mb-35">
                                    <div class="contents">
                                        <div class="text-left tooltip-header component-bg">
                                            <span class="bold">Fare Summary</span>
                                        </div>
                                        <div class="fare-summary-rules">
                                            <table class="full-width fs-13 mb-12">
                                                <thead>
                                                    <tr>
                                                        <th class="text-left pb-5">Fare Summary</th>
                                                        <th class="text-right pb-5">Base Fare</th>
                                                        <th class="text-right pb-5">Fees & Taxes</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($flight['Fares'] as $fare)
                                                        <tr>
                                                            <td class="text-left">
                                                                @switch($fare['PaxType'])
                                                                    @case('ADT')
                                                                        Adult x {{$params['adults']}}
                                                                    @break

                                                                    @case('CHD')
                                                                        Child x {{$params['children']}}
                                                                    @break

                                                                    @case('INF')
                                                                        Infant x {{$params['infants']}}
                                                                    @break

                                                                    @default
                                                                        Unknown
                                                                @endswitch
                                                            </td>
                                                            <td class="text-right">
                                                                <i class="fs-12 bx bx-pound"></i>
                                                                {{ number_format($fare['BaseFare'], 2) }}
                                                            </td>
                                                            <td class="text-right">
                                                                <i class="fs-12 bx bx-pound"></i>
                                                                {{ number_format($fare['Taxes'], 2) }}
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                                <tfoot>
                                                    @php
                                                        $totalBaseFare = array_sum(
                                                            array_column($flight['Fares'], 'BaseFare'),
                                                        );
                                                        $totalTaxes = array_sum(
                                                            array_column($flight['Fares'], 'Taxes'),
                                                        );
                                                        $totalAmount = $totalBaseFare + $totalTaxes;
                                                    @endphp
                                                    <tr class="bold fs-14 fsummbg total upay">
                                                        <td colspan="2" class="text-left">You Pay<span
                                                                class="ml-7">:</span></td>
                                                        <td class="text-right">
                                                            <i class="fs-15 bx bx-pound"></i>
                                                            {{ number_format($totalAmount, 2) }}
                                                        </td>
                                                    </tr>
                                                </tfoot>
                                            </table>
                                            <p class="fs-12 disclaimer">
                                                Note: Total fare displayed above has been rounded off and may show a
                                                slight difference from actual fare.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="pills-tab6" role="tabpanel" aria-labelledby="pills-tab6-tab"
                            tabindex="0">
                            <div class="v-aligm-t">
                                <div class="rules v-aligm-t mb-35">
                                    <div class="contents">
                                        <div class="rules-table">
                                            <div class="scroll-v">
                                                <div class="sector-rules mb-15">
                                                    <p class="fs-14 bold head mb-15 pb-16 border-bottom">
                                                        DEL-BOM</p>
                                                    <table class="fare-table full-width fs-13" width="100%">
                                                        <thead>
                                                            <tr>
                                                                <td class="pb-9 pr bold no-wrap text-left"
                                                                    colspan="2">Airline Cancellation
                                                                    Fee</td>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr class="fs-12">
                                                                <td class="text-left pb-9 bold pr">
                                                                    Duration<sup class="abs">*</sup>
                                                                </td>
                                                                <td class="text-right bold">Per Passenger
                                                                </td>
                                                            </tr>
                                                            <tr class="fs-11 color-light">
                                                                <td class="text-left pb-5">0 hour to 2
                                                                    hours</td>
                                                                <td class="text-right"><span
                                                                        class="">Non-Refundable</span>
                                                                </td>
                                                            </tr>
                                                            <tr class="fs-11 color-light last">
                                                                <td class="text-left pb-5">&gt;2 hours
                                                                </td>
                                                                <td class="text-right"><span class="no-wrap"><i
                                                                            class="fs-10 mr-2 bx bx-pound"></i>3,600</span>
                                                                </td>
                                                            </tr>
                                                            <tr class="resrules ">
                                                                <th class="pb-5 pr bold no-wrap text-left pt-15"
                                                                    colspan="2">Airline Date Change Fee
                                                                </th>
                                                            </tr>
                                                            <tr class="fs-12">
                                                                <td class="text-left pb-5 bold pr">
                                                                    Duration<sup class="abs">*</sup>
                                                                </td>
                                                                <td class="text-right bold">Per Passenger
                                                                </td>
                                                            </tr>
                                                            <tr class="fs-11 color-light">
                                                                <td class="text-left pb-5">&gt;2 hours
                                                                </td>
                                                                <td class="text-right"><span class="no-wrap"><i
                                                                            class="fs-10 mr-2  bx bx-pound"></i>3,350</span>
                                                                </td>
                                                            </tr>
                                                            <tr class="rules-disc fs-12 color-light">
                                                                <td class="disclaimer highlight" colspan="2">We
                                                                    would recommend that
                                                                    you reschedule/cancel your tickets
                                                                    atleast 72 hours prior to the flight
                                                                    departure</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                                <div class="pt-5">
                                                    <p class="fs-13 bold mb-5">Yatra Service Fee
                                                        (YSF)<span class="asterisk">**</span></p>
                                                    <p class="fs-12 mb-8">(charged per passenger in
                                                        addition to airline fee as applicable) </p>
                                                    <table class="full-width fs-12">
                                                        <tbody class="color-light servicefee">
                                                            <tr class="fs-11">
                                                                <td class="text-left">Online Cancellation
                                                                    Service Fee</td>
                                                                <td class="text-right"><i
                                                                        class="fs-10 mr-2  bx bx-pound"></i>400
                                                                </td>
                                                            </tr>
                                                            <tr class="fs-11">
                                                                <td class="text-left">Offline Cancellation
                                                                    Service Fee</td>
                                                                <td class="text-right"><i
                                                                        class="fs-10 mr-2  bx bx-pound"></i>400
                                                                </td>
                                                            </tr>
                                                            <tr class="fs-11">
                                                                <td class="text-left">Online Rescheduling
                                                                    Service Fee</td>
                                                                <td class="text-right"><i
                                                                        class="fs-10 mr-2  bx bx-pound"></i>400
                                                                </td>
                                                            </tr>
                                                            <tr class="fs-11">
                                                                <td class="text-left">Offline Rescheduling
                                                                    Service Fee</td>
                                                                <td class="text-right"><i
                                                                        class="fs-10 mr-2  bx bx-pound"></i>1,250
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                            <div class="disclaimer fs-12 pr-10">
                                                <small class="d-block"><span class="asterisk">*</span>
                                                    Prior to the date/time of departure.</small>
                                                <small class="mb-10 mt-5 d-block">
                                                    <span class="asterisk">**</span>Please note: Yatra
                                                    service fee is over and above the airline cancellation
                                                    fee due to which refund type may vary.
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
