@foreach ($flights as $flight)
    <div class="flights-list-item bg-white rounded-3 p-3">
        <div class="row gy-4 align-items-center justify-content-between">

            <div class="col">
                <div class="row">
                    <div class="col-md-12">
                        <div class="alert alert-success py-1 px-3 d-inline-block text-center">
                            <small>Avail Flat 12% OFF upto <i class="bx bx-rupee"></i>1800
                                on
                                CITI Bank No Cost EMI. Use promo code - YRCITIEMI</small>
                        </div>
                    </div>
                    <div class="col-xl-12 col-lg-12 col-md-12">
                        <div class="d-flex align-items-center mb-2">
                            <span class="label bg-light-primary text-primary me-2">Departure</span>
                            <span class="text-muted text-sm">
                                {{ \Carbon\Carbon::parse($flight['Citypairs'][0]['FlightSegment'][0]['DepartureDateTime'])->format('d M Y') }}
                        </div>
                    </div>
                    <div class="col-lg-9 col-md-9">
                        <div class="row gx-lg-5 gx-3 gy-4 align-items-center">

                            <div class="col-auto pe-0">
                                <div class="form-check mb-0">
                                    <input class="form-check-input" type="radio"
                                        onclick="bookFLight('{{ $flight['ItineraryId'] }}');" name="departure">
                                </div>
                            </div>

                            <div class="col-sm-auto">
                                <div class="d-flex align-items-center justify-content-start">
                                    <div class="d-start fl-pic">
                                        <img class="img-fluid" src="/flight-assets/images/flight/air-1.png"
                                            width="45" alt="image">
                                    </div>
                                    <div class="d-end fl-title ps-2">
                                        <div class="text-dark fw-medium">
                                            {{ $flight['ValidatingCarrierName'] }}
                                        </div>
                                        <div class="text-sm text-muted">
                                            {{ Str::title($flight['BrandName']) }}</div>
                                    </div>
                                </div>
                            </div>

                            <div class="col">
                                <div class="row gx-3 align-items-center">
                                    <div class="col-auto">
                                        <div class="text-dark fw-bold">
                                            {{ \Carbon\Carbon::parse($flight['Citypairs'][0]['FlightSegment'][0]['DepartureDateTime'])->format('H:i') }}
                                        </div>
                                        <div class="text-muted text-sm fw-medium">
                                            {{ $flight['Citypairs'][0]['FlightSegment'][0]['DepartureLocationCode'] }}
                                        </div>
                                    </div>

                                    <div class="col text-center">
                                        <div class="flightLine departure">
                                            <span><i class='bx bxs-plane-alt'></i></span>
                                            <div></div>
                                            <div></div>
                                        </div>
                                        <div class="text-muted text-sm fw-medium mt-3">
                                            @if (count($flight['Citypairs'][0]['FlightSegment']) > 1)
                                                Connecting
                                            @else
                                                Direct
                                            @endif
                                        </div>
                                    </div>

                                    <div class="col-auto">
                                        @php
                                            $last_segment = end($flight['Citypairs'][0]['FlightSegment']);
                                        @endphp
                                        <div class="text-dark fw-bold">
                                            {{ \Carbon\Carbon::parse($flight['Citypairs'][0]['FlightSegment'][0]['ArrivalDateTime'])->format('H:i') }}
                                        </div>
                                        <div class="text-muted text-sm fw-medium">
                                            {{ $last_segment['ArrivalLocationCode'] }}
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-auto">
                                <div class="text-dark fw-medium">
                                    {{ $flight['Citypairs'][0]['Duration'] }}</div>
                                <div class="text-muted text-sm fw-medium">
                                    {{ count($flight['Citypairs'][0]['FlightSegment']) - 1 }}
                                    Stop</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-3">
                        <div class="d-flex items-center h-100 justify-content-center">
                            <div class="d-lg-block d-none border br-dashed me-4"></div>
                            <div class="text-center">

                                <div class="">
                                    <div class="text-dark fs-3 fw-bold lh-base">
                                        {{ $flight['Fares'][0]['BaseFare'] + $flight['Fares'][0]['Taxes'] . '(' . $flight['Fares'][0]['CurrencyCode'] . ')' }}
                                    </div>
                                </div>

                                <div class="flight-button-wrap">
                                    <button class="btn btn-primary btn-md fw-medium full-width"
                                        onclick="getFlightDetails('{{ $flight['ItineraryId'] }}');">
                                        Flight Details
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- <div class="row">
            <div class="col-md-12">
                <div class="alert alert-success py-1 px-3 d-inline-block text-center">
                    <small>Avail Flat 12% OFF upto <i class="bx bx-rupee"></i>1800 on
                        CITI Bank No Cost EMI. Use promo code - YRCITIEMI</small>
                </div>
            </div>
            <div class="col-xl-12 col-lg-12 col-md-12">
                <div class="d-flex align-items-center mb-2">
                    <span
                        class="label bg-light-success text-success me-2">Return</span>
                    <span class="text-muted text-sm">26 Jun 2023</span>
                </div>
            </div>
            <div class="col-lg-9 col-md-9">

                <div class="row gx-lg-5 gx-3 gy-4 align-items-center">

                    <div class="col-auto pe-0">
                        <div class="form-check mb-0">
                            <input class="form-check-input" type="radio"
                                name="return">
                        </div>
                    </div>

                    <div class="col-sm-auto">
                        <div class="d-flex align-items-center justify-content-start">
                            <div class="d-start fl-pic">
                                <img class="img-fluid"
                                    src="/flight-assets/images/flight/air-1.png"
                                    width="45" alt="image">
                            </div>
                            <div class="d-end fl-title ps-2">
                                <div class="text-dark fw-medium">Qutar Airways</div>
                                <div class="text-sm text-muted">First Class</div>
                            </div>
                        </div>
                    </div>

                    <div class="col">
                        <div class="row gx-3 align-items-center">
                            <div class="col-auto">
                                <div class="text-dark fw-bold">07:40</div>
                                <div class="text-muted text-sm fw-medium">DOH</div>
                            </div>

                            <div class="col text-center">
                                <div class="flightLine return">
                                    <span><i class='bx bxs-plane-alt'></i></span>
                                    <div></div>
                                    <div></div>
                                </div>
                                <div class="text-muted text-sm fw-medium mt-3">Direct
                                </div>
                            </div>

                            <div class="col-auto">
                                <div class="text-dark fw-bold">12:20</div>
                                <div class="text-muted text-sm fw-medium">DEL</div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-auto">
                        <div class="text-dark fw-medium">4H 40M</div>
                        <div class="text-muted text-sm fw-medium">2 Stop</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-3">
                <div class="d-flex items-center h-100 justify-content-center">
                    <div class="d-lg-block d-none border br-dashed me-4"></div>
                    <div class="text-center">

                        <div class="">
                            <div class="text-dark fs-3 fw-bold lh-base"><i
                                    class="bx bx-rupee fs-4"></i>934</div>
                        </div>

                        <div class="flight-button-wrap">
                            <button
                                class="btn btn-primary btn-md fw-medium full-width"
                                data-bs-toggle="modal" data-bs-target="#bookflight">
                                Flight Details
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div> --}}
            </div>


        </div>
    </div>
@endforeach
