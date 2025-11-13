@php
    $last_segment = end($flight['Citypairs'][0]['FlightSegment']);
@endphp
<div class="row align-items-center justify-content-between g-2 g-lg-3">
    <div class="col-md-4 col-sm-4 col-6">
        <div class="d-flex align-items-center gap-lg-3 gap-2 border-end">
            <img src="/flight-assets/images/flag/1.png" class="img-fluid" alt="...">
            <div>
                <div>
                    {{ \Carbon\Carbon::parse($flight['Citypairs'][0]['FlightSegment'][0]['DepartureDateTime'])->format('H:i') }}
                </div>
                <small
                    class="text-white-50 d-block">{{ $flight['Citypairs'][0]['FlightSegment'][0]['MarketingAirlineName'] }}</small>
            </div>
            <div>
                <div class="duration-stop clearfix">
                    <span class="stop-circle abs">
                        <i class="tipsy white-circle">
                            <div class="tipsy-content no-wrap fs-11 i-b bold right-center right">
                                <table>
                                    <tbody>
                                        <tr class="stop-det-tim-heading">
                                            <th class="text-left pr-5">Stop</th>
                                            <th class="text-right">Layover Time</th>
                                        </tr>
                                        @foreach ($flight['Citypairs'][0]['FlightSegment'] as $index => $segment)
                                            @if ($index > 0)
                                                <tr>
                                                    <td class="text-left pr-5">
                                                        {{ $flight['Citypairs'][0]['FlightSegment'][$index - 1]['DisplayName'] }}
                                                    </td>
                                                    <td class="text-right">{{ $segment['LayoverTime'] }}</td>
                                                </tr>
                                            @endif
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </i>
                    </span>
                </div>
            </div>
            <div class="">
                @php
                    $duration = $flight['Citypairs'][0]['Duration']; // Example: "1d 5h 30m"
                    $days = 0;
                    if (preg_match('/(\d+)[dD]/', $duration, $matches)) {
                        $days = $matches[1]; // Extracted day value
                    }
                @endphp
                @if ($days > 0)
                    <small class="text-danger fw-bold">+ {{ $days }} day</small>
                @endif
                <div>
                    {{ \Carbon\Carbon::parse($last_segment['ArrivalDateTime'])->format('H:i') }}
                </div>
            </div>
            <div>
                <small class="d-block"> {{ $flight['Citypairs'][0]['Duration'] }}</small>
                <small class="d-block"> {{ count($flight['Citypairs'][0]['FlightSegment']) - 1 }} Stop</small>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-sm-4 col-12">
        <div class="d-flex gap-lg-3 gap-2 align-items-center">
            <div>
                @php
                    $totalFare = 0;

                    foreach ($flight['Fares'] as $fare) {
                        $totalFare += $fare['BaseFare'] + $fare['Taxes'];
                        // Add other relevant amounts if needed
                        // $totalFare += $fare['CCFee'] + $fare['marketFare'];
                    }
                @endphp
                <small>Total Fare:</small>
                <div class="fs-3"><i class="bx bx-pound"></i>{{ number_format($totalFare, 2) }}</div>
                <small>Earn eCash:<span class="text-danger"><i class="bx bx-rupee"></i>500</span></small>
            </div>
            <div>
                <a href="/book-flight/{{ $flight['ItineraryId'] }}" class="btn btn-primary btn-lg fw-medium full-width">
                    Book Now
                </a>
            </div>
        </div>
    </div>
</div>
