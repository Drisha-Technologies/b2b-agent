@extends('admin.layouts.main')
@section('content')
    @php
        $b = json_decode($booking->booking_details, true);
        // dd($b, $p);
    @endphp
    <div class="main-content app-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-xl-12">
                    <div class="card custom-card">
                        <div class="card-header justify-content-between">
                            <div class="card-title">
                                Bookings
                            </div>
                            <a href="/edit-booking/{{ $booking->id }}" class="btn btn-warning"><i class="fe-edit fe"></i></a>
                        </div>
                        <div class="card-header justify-content-between">
                            <div class="px-2">
                                <p class="fw-bold">PNR</p>
                                <p>{{ $b['Pnr'] ?? $b['bookingId']  }}</p>
                            </div>
                            {{-- <div class="px-2">
                                <p class="fw-bold">GDS</p>
                                <p>{{ $b['flightItinerary']['GDSType'] }}</p>
                            </div> --}}
                            <div class="px-2">
                                <p class="fw-bold">Booking Id</p>
                                <p></p>
                            </div>
                            <div class="px-2">
                                <p class="fw-bold">ProductId</p>
                                <p>{{ $b['ProductId'] ?? '' }}</p>
                            </div>
                            <div class="px-2">
                                <p class="fw-bold">TripId</p>
                                <p>{{ $b['TripId'] ?? '' }}</p>
                            </div>
                            <div class="px-2">
                                <p class="fw-bold">Status</p>
                                <p>{{ $b['ProductStatus'] ?? '' }}</p>
                            </div>
                            <div class="px-2">
                                <p class="fw-bold">Travel Date</p>
                                <p>
                                    @if(isset($b['Itinerary']['Citypairs'][0]['FlightSegment'][0]['DepartureDateTime']))
                                        {{ \Carbon\Carbon::parse($b['Itinerary']['Citypairs'][0]['FlightSegment'][0]['DepartureDateTime'])->format('d M Y') }}
                                    @endif

                                    @if(isset($b['startDate']))
                                        {{ \Carbon\Carbon::parse($b['startDate'])->format('d M Y') }}
                                    @endif


                                </p>
                            </div>
                            <div class="px-2">
                                <p class="fw-bold">Agent</p>
                                <p>{{ $agent->first_name . ' ' . $agent->last_name }}</p>
                            </div>
                            <div class="px-2">
                                <p class="fw-bold">Customer</p>
                                @if (isset($subAgent))
                                    <p>{{ $subAgent->first_name . ' ' . $subAgent->last_name }}</p>
                                @else
                                    <select name="setCustomer" id="setCustomer" class="form-select">
                                        <option value="">Assign Customer</option>
                                        @foreach ($subagentList as $s)
                                            <option value="{{ $s->id }}">{{ $s->first_name . ' ' . $s->last_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                @endif
                            </div>
                            <div class="px-2">
                                <p class="fw-bold">Employee</p>
                                @if (isset($employee))
                                    <p>{{ $employee->name }}</p>
                                @else
                                    <select name="setEmployee" id="setEmployee" class="form-select">
                                        <option value="">Assign Employee</option>
                                        @foreach ($employeeList as $s)
                                            <option value="{{ $s->id }}">{{ $s->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="card custom-card">
                        <div class="card-header justify-content-between">
                            <div class="card-title">Client Information
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row justify-content-between">
                                <div class="col-md-4">
                                    <p class="fw-bold">Lead Pax Name</p>

                                    <p>
                                        
                            @if(isset($b['Travellers'][0]))
                                <p>{{ $b['Travellers'][0]['firstName'] . ' ' . $b['Travellers'][0]['lastName'] }}</p>
                            @else
                                <p>
                                    {{ $b['request']['surname'] ?? '' }} {{ $b['request']['givenName'] ?? '' }}
                                </p>
                            @endif
                                
                                </p>
                                </div>
                                <div class="col-md-4">
                                    <p class="fw-bold">Email</p>
                                    <p>{{ $booking->contact?->email }}</p>
                                </div>
                                <div class="col-md-4">
                                    <p class="fw-bold">Phone</p>
                                    <p>{{ $booking->contact?->phone_number }}</p>
                                </div>
                                <div class="col-md-4">
                                    <p class="fw-bold">Customer ID</p>
                                    <p></p>
                                </div>
                                <div class="col-md-4">
                                    <p class="fw-bold">Total Pax</p>
                                    <p>
                                        <!-- {{ count($b['Travellers'] ?? []) }}  -->
                                        {{$passenger->count()}} </p>
                                </div>
                                <div class="col-md-4">
                                    <p class="fw-bold">Address</p>

                                    <p>{{ $booking->contact?->billing_address }}</p>
                                    </p>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="card custom-card">
                        <div class="card-header justify-content-between">
                            <div class="card-title">TRAVELLERS DETAILS</div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover">
                                    <thead>
                                        <tr class="">
                                            <th><strong>No.</strong></th>
                                            <th><strong>First Name</strong></th>
                                            <th><strong>Last Name</strong></th>
                                            <th><strong>Gender</strong></th>
                                            <th><strong>Pax Type</strong></th>
                                            <th><strong>Date of Birth</strong></th>
                                            <th><strong>eticket Number</strong></th>
                                            <th><strong>Full Ticket Number</strong></th>
                                            <th><strong>Ticketing Code</strong></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if (!empty($b['Travellers']))
                                        @foreach ($b['Travellers'] as $index => $row)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>{{ $row['firstName'] }}</td>
                                                <td>{{ $row['lastName'] }}</td>
                                                <td>{{ $row['gender'] }}</td>
                                                <td>{{ $row['paxType'] }}</td>
                                                <td>{{ $row['dateOfBirth'] }}</td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                            </tr>
                                        @endforeach
                                        @elseif ($passenger->count() > 0)
                                           @foreach($passenger as $index => $p)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $p->first_name ?? '' }}</td>
                                            <td>{{ $p->last_name ?? '' }}</td>
                                            <td>{{ $p->gender ?? '' }}</td>
                                            <td>{{ $p->pax_type ?? '' }}</td>
                                            <td>{{ $p->dob ?? '' }}</td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                          @endforeach
                                   

                                        @elseif (!empty($b['request']))
                                        <tr>
                                            <td>1</td>
                                            <td>{{ $b['request']['givenName'] ?? '' }}</td>
                                            <td>{{ $b['request']['surname'] ?? '' }}</td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                    @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="card custom-card">
                        <div class="card-header justify-content-between">
                            <div class="card-title">Flight Details</div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover">
                                    <thead>
                                        <tr class="">
                                            <th><strong>From</strong></th>
                                            <th><strong>To</strong></th>
                                            <th><strong>Duration</strong></th>
                                            <th><strong>Flight</strong></th>
                                            <th><strong>Airline PNR</strong></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                            {{-- @foreach ($b['Itinerary']['Citypairs'] as $citypair)
                                                @foreach ($citypair['FlightSegment'] as $segment)
                                                    <tr>
                                                        <td>{{ $segment['DepartureDisplayName'] }}
                                                            ({{ $segment['DepartureLocationCode'] }})
                                                        </td>
                                                        <td>{{ $segment['DisplayName'] }}
                                                            ({{ $segment['ArrivalLocationCode'] }})</td>
                                                        <td>{{ $segment['Duration'] }}</td>
                                                        <td>{{ $segment['MarketingAirline'] }}
                                                            {{ $segment['FlightNumber'] }}</td>
                                                        <td>{{ $segment['AirlinePnr'] ?? 'N/A' }}</td>
                                                    </tr>
                                                @endforeach
                                            @endforeach --}}

                                            {{-- For non-Sabre response --}}
                                            @if(isset($b['Itinerary']['Citypairs']))
                                                @foreach ($b['Itinerary']['Citypairs'] as $citypair)
                                                    @foreach ($citypair['FlightSegment'] as $segment)
                                                        <tr>
                                                            <td>{{ $segment['DepartureDisplayName'] }} ({{ $segment['DepartureLocationCode'] }})</td>
                                                            <td>{{ $segment['DisplayName'] }} ({{ $segment['ArrivalLocationCode'] }})</td>
                                                            <td>{{ $segment['Duration'] }}</td>
                                                            <td>{{ $segment['MarketingAirline'] }} {{ $segment['FlightNumber'] }}</td>
                                                            <td>{{ $segment['AirlinePnr'] ?? 'N/A' }}</td>
                                                        </tr>
                                                    @endforeach
                                                @endforeach
                                            @endif

                                            {{-- For Sabre response --}}
                                            @if(isset($b['flights']))
                                                @foreach ($b['flights'] as $flight)
                                                    
                                                            <tr>
                                                                <td>{{ $flight['fromAirportCode'] ?? '' }} </td>
                                                                <td>{{ $flight['toAirportCode'] ?? '' }} </td>
                                                                <td>{{ $flight['durationInMinutes']/60 ?? '' }} hrs</td>
                                                                <td>{{ $flight['airlineName'] ?? '' }} {{ $flight['flightNumber'] ?? '' }}</td>
                                                                <td>{{ $flight['operatingAirlineCode'] ?? 'N/A' }}</td>
                                                            </tr>
                                                       
                                                @endforeach
                                            @endif

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="card custom-card">
                        <div class="card-header justify-content-between">
                            <div class="card-title">Fares</div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover">
                                    <thead>
                                        <tr class="">
                                            <th><strong>No.</strong></th>
                                            <th><strong>First Name</strong></th>
                                            <th><strong>Last Name</strong></th>
                                            <th><strong>PAX Type</strong></th>
                                            <th><strong>Gender</strong></th>
                                            <th><strong>Ticket Number</strong></th>
                                            <th><strong>Currency Code</strong></th>
                                            <th><strong>BaseFare</strong></th>
                                            <th><strong>Taxes</strong></th>
                                            <th><strong>Total</strong></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $totalBaseFare = $booking->invoice->balance ?? 0;
                                            $totalTaxes = $booking->invoice->vat ?? 0;
                                            $totalCCFee = 0;
                                            //print_r($booking);
                                            //die();
                                           
                                        @endphp
                                        @if(isset($b['Travellers']))
                                        @foreach ($b['Travellers'] as $index => $row)
                                            @php
                                                $baseFare = (float) ($b['Itinerary']['Fares'][0]['BaseFare'] ?? 0);
                                                $taxes = (float) ($b['Itinerary']['Fares'][0]['Taxes'] ?? 0);

                                                $totalBaseFare += $baseFare;
                                                $totalTaxes += $taxes;
                                            @endphp
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>{{ $row['firstName'] }}</td>
                                                <td>{{ $row['lastName'] }}</td>
                                                <td>{{ $row['paxType'] }}</td>
                                                <td>{{ $row['gender'] }}</td>
                                                <td></td> <!-- Assuming 'Ticket Number' is the PNR -->
                                                <td>{{ $b['Itinerary']['Fares'][0]['CurrencyCode'] ?? '' }}</td>
                                                <td>{{ number_format($baseFare, 2) }}</td>
                                                <td>{{ number_format($taxes, 2) }}</td>
                                                <td>{{ number_format($baseFare + $taxes, 2) }}</td>
                                                <!-- Change Fare -->
                                            </tr>
                                        @endforeach

                                          @elseif (!empty($b['request']))
                                        <tr>
                                            <td>1</td>
                                            <td>{{ $b['request']['givenName'] ?? '' }}</td>
                                            <td>{{ $b['request']['surname'] ?? '' }}</td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                         

                                        @endif
                                        <!-- Totals row -->
                                        <tr>
                                            <td colspan="7"><strong>Total</strong></td>
                                            <td><strong>{{ number_format($totalBaseFare, 2) }}</strong></td>
                                            <td><strong>{{ number_format($totalTaxes, 2) }}</strong></td>
                                            <td><strong>{{ number_format($totalBaseFare + $totalTaxes, 2) }}</strong>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="card custom-card">
                        <div class="card-header justify-content-between">
                            <div class="card-title">Invoice</div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                @if ($booking->invoice)
                                    <table class="table table-bordered table-hover">
                                        <thead>
                                            <tr class="">
                                                <th><strong>PNR</strong></th>
                                                <th><strong>Amount</strong></th>
                                                <th><strong>Invoice</strong></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>{{ $b['Pnr'] ?? $b['bookingId']   }}</td>
                                                <td>{{ number_format($totalBaseFare + $totalTaxes, 2) }}</td>
                                                <td><a href="/download-invoice/{{ $booking->id }}" target="_blank"
                                                        class="btn-primary btn"><i class="ri-download-2-fill"></i> Download
                                                        Invoice</a></td>
                                            </tr>

                                        </tbody>
                                    </table>
                                @else
                                    <p class="fw-bold text-center">
                                        No invoice found for this booking. Please generate an invoice first.
                                    </p>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="card custom-card">
                        <div class="card-header justify-content-between">
                            <div class="card-title">Booking Notes</div>
                        </div>
                        <div class="card-body">

                        </div>
                    </div>
                    <div class="card custom-card">
                        <div class="card-header justify-content-between">
                            <div class="card-title">E-Ticket & Vouchers</div>
                        </div>
                        <div class="card-body">
                        </div>
                    </div>
                    <div class="card custom-card">
                        <div class="card-header justify-content-between">
                            <div class="card-title">Account </div>
                        </div>
                        <div class="card-body">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        $('#setEmployee').on('change', function() {
            var customerId = $(this).val();
            $.ajax({
                url: '/set-booking-employee',
                type: 'POST',
                data: {
                    id: customerId,
                    _token: '{{ csrf_token() }}',
                    booking_id: {{ $booking->id }}
                },
                success: function(data) {
                    if (data.status == '200') {
                        Toastify({
                            text: data.message,
                            duration: 1500,
                            style: {
                                background: "linear-gradient(to right, #00b09b, #96c93d)",
                            }
                        }).showToast();
                        setTimeout(() => {
                            window.location.reload();
                        }, 1500);
                    } else {
                        Toastify({
                            text: data.message,
                            duration: 1500,
                            style: {
                                background: "linear-gradient(111.4deg, rgb(246, 4, 26) 0.4%, rgb(251, 139, 34) 100.2%)",
                            }
                        }).showToast();
                    }
                },
                error: function(response) {
                    if (response.status == '422') {
                        let errors = response.responseJSON.errors;
                        $('.error-text').text('');
                        $.each(errors, function(key, value) {
                            $('.' + key + '_error').text(value[0]);
                        });
                    }
                }
            });
        })
        $('#setCustomer').on('change', function() {
            var customerId = $(this).val();
            $.ajax({
                url: '/set-booking-customer',
                type: 'POST',
                data: {
                    id: customerId,
                    _token: '{{ csrf_token() }}',
                    booking_id: {{ $booking->id }}
                },
                success: function(data) {
                    if (data.status == '200') {
                        Toastify({
                            text: data.message,
                            duration: 1500,
                            style: {
                                background: "linear-gradient(to right, #00b09b, #96c93d)",
                            }
                        }).showToast();
                        setTimeout(() => {
                            window.location.reload();
                        }, 1500);
                    } else {
                        Toastify({
                            text: data.message,
                            duration: 1500,
                            style: {
                                background: "linear-gradient(111.4deg, rgb(246, 4, 26) 0.4%, rgb(251, 139, 34) 100.2%)",
                            }
                        }).showToast();
                    }
                },
                error: function(response) {
                    if (response.status == '422') {
                        let errors = response.responseJSON.errors;
                        $('.error-text').text('');
                        $.each(errors, function(key, value) {
                            $('.' + key + '_error').text(value[0]);
                        });
                    }
                }
            });
        })
    </script>
@endsection
