@extends('admin.layouts.main')
@section('styles')
    <style>
        .mw-100 {
            max-width: 100%;
            overflow-x: auto;
            flex-wrap: nowrap;
        }
    </style>
@endsection
@section('content')
    @php
        $bookingData = json_decode($booking->booking_details, true);
        $totalBaseFare = 0;
        $totalTaxes = 0;
        $totalCCFee = 0;
        if(isset($bookingData['Travellers']))
        { 
        
            foreach ($bookingData['Travellers'] as $index => $row) {
                $baseFare = $bookingData['Itinerary']['Fares'][0]['BaseFare'];
                $taxes = $bookingData['Itinerary']['Fares'][0]['Taxes'];
                $ccFee = $bookingData['Itinerary']['Fares'][0]['CCFee'];
                $totalBaseFare += $baseFare;
                $totalTaxes += $taxes;
                
            }
        }

        if(isset($bookingData['request']))
        { 
        
             
        }

    @endphp

    <div class="main-content app-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-xl-12">
                    <div class="card custom-card">
                        <div class="card-header">
                            <ul class="col-12 nav nav-tabs nav-justified nav-style-1 d-sm-flex d-block" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link active" data-bs-toggle="tab" role="tab" href="#folder"
                                        aria-selected="true">Folder</a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link" data-bs-toggle="tab" role="tab" href="#history"
                                        aria-selected="false" tabindex="-1">History/Alert</a>
                                </li>
                                <li class="nav-item active" role="presentation">
                                    <a class="nav-link" data-bs-toggle="tab" role="tab" href="#notes"
                                        aria-selected="false" tabindex="-1">Notes</a>
                                </li>
                            </ul>
                        </div>
                        <form   id="passengerForm">
                            <div class="card-body">
                                @csrf
                                <input type="hidden" name="booking_id" value="{{ $booking->id }}">
                                <div class="tab-content">
                                    <div class="tab-pane text-muted active show" id="folder" role="tabpanel">
                                        <div class="row">
                                            <div class="col-md-4 col-12">
                                                <div class="form-group mb-3">
                                                    <label class="form-label">Folder</label>
                                                    <input type="text" class="form-control" name="folder"
                                                        placeholder="Folder" value="{{ $booking->folder->folder_no ?? '' }}">
                                                    <p class="badge bg-danger error-text name_error"></p>
                                                </div>
                                            </div>
                                            <div class="col-md-4 col-12">
                                                <div class="form-group mb-3">
                                                    <label class="form-label">Order</label>
                                                    <input type="text" class="form-control" name="order"
                                                        placeholder="Order" value="{{ $booking->order_id }}">
                                                    <p class="badge bg-danger error-text name_error"></p>
                                                </div>
                                            </div>
                                            <div class="col-md-4 col-12">
                                                <div class="form-group mb-3">
                                                    <label class="form-label">Order Type</label>
                                                    <Select name="" class="form-select">
                                                        <option value="">Order Type</option>
                                                        <option
                                                            {{ $booking->invoice?->order_Type == 'retail' ? 'selected' : '' }}
                                                            value="retail">Retail</option>
                                                    </Select>
                                                    <p class="badge bg-danger error-text name_error"></p>

                                                </div>
                                            </div>
                                        </div>
                                        <hr>
                                        <div class="row">
                                            <div class="col-12">
                                                <p class="fw-semibold text-dark">Customer Profile</p>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group mb-3">
                                                    <label for="autoComplete" class="form-label">Customer(Sub Agent)
                                                        *</label>
                                                    <select name="customer_id" data-placeholder="Select a Customer"
                                                        id="customerId" class="form-select">
                                                        <option value="">Select Customer ID</option>
                                                        @foreach ($customers as $c)
                                                            <option value="{{ $c->id }}"
                                                                {{ $c->id == $booking->sub_agent_id ? 'selected' : '' }}>
                                                                {{ $c->first_name . ' ' . $c->last_name . ' (' . $c->user_id . ')' }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    <p class="badge bg-danger error-text name_error"></p>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group mb-3">
                                                    <label class="form-label">Branch ID</label>
                                                    <select name="branch_id" data-placeholder="Select Branch" id="branchId"
                                                        class="form-select">
                                                        <option value="">Select Branch ID</option>
                                                        <option {{ $booking->invoice?->branch_id == '1' ? 'selected' : '' }}
                                                            value="1">1</option>
                                                        <option {{ $booking->invoice?->branch_id == '2' ? 'selected' : '' }}
                                                            value="2">2</option>
                                                        <option {{ $booking->invoice?->branch_id == '3' ? 'selected' : '' }}
                                                            value="3">3</option>
                                                        <option
                                                            {{ $booking->invoice?->branch_id == '4' ? 'selected' : '' }}
                                                            value="4">4</option>
                                                        <option value="new">Add New Branch</option>
                                                    </select>
                                                    <p class="badge bg-danger error-text name_error"></p>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group mb-3">
                                                    <label class="form-label">Branch Area</label>
                                                    <select name="branch_area" data-placeholder="Select Branch Area"
                                                        id="branchArea" class="form-select">
                                                        <option value="">Select Branch Area</option>
                                                        <option
                                                            {{ $booking->invoice?->branch_area == '1' ? 'selected' : '' }}
                                                            value="1">1</option>
                                                        <option
                                                            {{ $booking->invoice?->branch_area == '2' ? 'selected' : '' }}
                                                            value="2">2</option>
                                                        <option
                                                            {{ $booking->invoice?->branch_area == '3' ? 'selected' : '' }}
                                                            value="3">3</option>
                                                        <option
                                                            {{ $booking->invoice?->branch_area == '4' ? 'selected' : '' }}
                                                            value="4">4</option>
                                                    </select>
                                                    <p class="badge bg-danger error-text name_error"></p>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group mb-3">
                                                    <label class="form-label">Status</label>
                                                    <select name="branch_area" id="Status" class="form-select">
                                                        <option value="">Select Status</option>
                                                        <option {{ $booking->status == 'open' ? 'selected' : '' }}
                                                            value="open">Open</option>
                                                        <option {{ $booking->status == 'closed' ? 'selected' : '' }}
                                                            value="closed">Closed</option>
                                                    </select>
                                                    <p class="badge bg-danger error-text name_error"></p>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group mb-3">
                                                    <label class="form-label">Booked By</label>
                                                    <select name="booked_by" data-placeholder="Select User"
                                                        id="bookedBy" class="form-select">
                                                        <option value="">Select Booked By</option>
                                                        @foreach ($allAgents as $a)
                                                            <option value="{{ $a->user_id }}"
                                                                {{ $a->user_id == $booking->booked_by ? 'selected' : '' }}>
                                                                {{ $a->first_name . ' ' . $a->last_name . '(' . $a->agent_code . ')' }}
                                                            </option>
                                                        @endforeach
                                                        @foreach ($allSubagents as $s)
                                                            <option value="{{ $s->user_id }}"
                                                                {{ $s->user_id == $booking->booked_by ? 'selected' : '' }}>
                                                                {{ $s->first_name . ' ' . $s->last_name . '(' . $s->sub_agent_code . ')' }}
                                                            </option>
                                                        @endforeach
                                                        @foreach ($allEmployees as $e)
                                                            <option value="{{ $e->user_id }}"
                                                                {{ $e->user_id == $booking->booked_by ? 'selected' : '' }}>
                                                                {{ $e->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    <p class="badge bg-danger error-text name_error"></p>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group mb-3">
                                                    <label class="form-label">Language</label>
                                                    <select name="language" id="language"
                                                        data-placeholder="Select Language" class="form-select">
                                                        <option value="">Select Language</option>
                                                        <option {{ $booking->branch_area == '4' ? 'selected' : '' }}
                                                            value="english">English</option>
                                                    </select>
                                                    <p class="badge bg-danger error-text name_error"></p>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group mb-3">
                                                    <label class="form-label">Currency</label>
                                                    <select name="currency" id="currency"
                                                        data-placeholder="Select Currency" class="form-select">
                                                        <option value="">Select Curency</option>
                                                        <option value="GBP"
                                                            {{ $booking->invoice?->currency == 'GBP' ? 'selected' : '' }}>
                                                            GBP</option>
                                                        <option value="USD"
                                                            {{ $booking->invoice?->currency == 'USD' ? 'selected' : '' }}>
                                                            USD</option>
                                                        <option value="INR"
                                                            {{ $booking->invoice?->currency == 'INR' ? 'selected' : '' }}>
                                                            INR</option>
                                                    </select>
                                                    <p class="badge bg-danger error-text name_error"></p>
                                                </div>
                                            </div>
                                        </div>
                                        <hr>
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group mb-3">
                                                    <label for="autoComplete" class="form-label">Destination *</label>
                                                    <select name="destination" id="destination"
                                                        data-placeholder="Select Destination" class="form-select">
                                                        <option value="">Select Destination</option>
                                                        @foreach ($locations as $item)
                                                            <option
                                                                {{-- end($bookingData['Itinerary']['Citypairs'][0]['FlightSegment'])['ArrivalLocationCode'] === $item->code ? 'selected' : '' --}}
                                                                value="{{ $item->code }}">
                                                                {{ $item->location }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    <p class="badge bg-danger error-text name_error"></p>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group mb-3">
                                                    <label class="form-label">Travel Date</label>
                                                    <input type="text" class="form-control"
                                                        value="{{-- \Carbon\Carbon::parse($bookingData['Itinerary']['Citypairs'][0]['FlightSegment'][0]['DepartureDateTime'])->format('d-m-Y') --}}"
                                                        id="travelDate" name="travel_date" placeholder="Travel Date"
                                                        required>
                                                    <p class="badge bg-danger error-text name_error"></p>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group mb-3">
                                                    <label class="form-label">No. of Passengers</label>
                                                    <input type="number" class="form-control" name="passenger_number"
                                                        min="0" value="{{  count($passenger ?? []) }}">
                                                    <p class="badge bg-danger error-text name_error"></p>
                                                </div>
                                            </div>
                                        </div>
                                        <hr>
                                        <div class="row">
                                            <div class="col-xl-12">
                                                <div class="card custom-card">
                                                    <div class="card-header">
                                                        <ul class="nav nav-tabs nav-style-1 d-sm-flex d-block"
                                                            role="tablist">
                                                            <li class="nav-item" role="presentation">
                                                                <a class="nav-link active" data-bs-toggle="tab"
                                                                    role="tab" href="#buy" aria-selected="false"
                                                                    tabindex="-1">Buy</a>
                                                            </li>
                                                            <li class="nav-item" role="presentation">
                                                                <a class="nav-link" data-bs-toggle="tab" role="tab"
                                                                    href="#sell" aria-selected="false"
                                                                    tabindex="-1">Sell
                                                                    (<span
                                                                        class="currencyVal">GBP</span>)</a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="tab-content">
                                                            <div class="tab-pane show active" id="buy"
                                                                role="tabpanel">
                                                                <div class="card custom-card bg-light">
                                                                    <div class="card-header">
                                                                        <ul class="nav nav-tabs nav-style-1 d-sm-flex d-block"
                                                                            role="tablist">
                                                                            <li class="nav-item" role="presentation">
                                                                                <a class="nav-link active"
                                                                                    data-bs-toggle="tab" role="tab"
                                                                                    href="#buyPassenger"
                                                                                    aria-selected="false"
                                                                                    tabindex="-1">Passenger/Guest</a>
                                                                            </li>
                                                                            <li class="nav-item" role="presentation">
                                                                                <a class="nav-link" data-bs-toggle="tab"
                                                                                    role="tab" href="#buyIteneary"
                                                                                    aria-selected="false"
                                                                                    tabindex="-1">Iteneary</a>
                                                                            </li>
                                                                        </ul>
                                                                    </div>
                                                                    <div class="card-body">
                                                                        <div class="tab-content">
                                                                            <div class="tab-pane show active"
                                                                                id="buyPassenger" role="tabpanel">
                                                                                <div class="row align-items-start">
                                                                                    <div class="col-md-9">
                                                                                        <div id="paxRows">
                                                                                              @if (!empty($b['Travellers']))
                                                                                            @foreach ($bookingData['Travellers'] as $passenger)
                                                                                                <div class="row mw-100">
                                                                                                    <div
                                                                                                        class="col-md-2 col-12">
                                                                                                        <div
                                                                                                            class="form-group mb-3">
                                                                                                            <label
                                                                                                                class="form-label">PNR</label>
                                                                                                            <input
                                                                                                                type="text"
                                                                                                                class="form-control"
                                                                                                                name="pnr[]"
                                                                                                                value="{{ $bookingData['Pnr'] ?? '' }}"
                                                                                                                placeholder="PNR">
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <div
                                                                                                        class="col-md-2 col-12">
                                                                                                        <div
                                                                                                            class="form-group mb-3">
                                                                                                            <label
                                                                                                                class="form-label">Last
                                                                                                                Name</label>
                                                                                                            <input
                                                                                                                type="text"
                                                                                                                class="form-control"
                                                                                                                name="last_name[]"
                                                                                                                value="{{ $passenger['lastName'] ?? '' }}"
                                                                                                                placeholder="Last Name">
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <div
                                                                                                        class="col-md-2 col-12">
                                                                                                        <div
                                                                                                            class="form-group mb-3">
                                                                                                            <label
                                                                                                                class="form-label">First
                                                                                                                Name</label>
                                                                                                            <input
                                                                                                                type="text"
                                                                                                                class="form-control"
                                                                                                                name="first_name[]"
                                                                                                                value="{{ $passenger['firstName'] ?? '' }}"
                                                                                                                placeholder="First Name">
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <div
                                                                                                        class="col-md-2 col-12">
                                                                                                        <div
                                                                                                            class="form-group mb-3">
                                                                                                            <label
                                                                                                                class="form-label">Title</label>
                                                                                                            <input
                                                                                                                type="text"
                                                                                                                class="form-control"
                                                                                                                name="title[]"
                                                                                                                value="{{ $passenger['title'] ?? '' }}"
                                                                                                                placeholder="Title">
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <div
                                                                                                        class="col-md-2 col-12">
                                                                                                        <div
                                                                                                            class="form-group mb-3">
                                                                                                            <label
                                                                                                                class="form-label">Type</label>
                                                                                                            <input
                                                                                                                type="text"
                                                                                                                class="form-control"
                                                                                                                name="type[]"
                                                                                                                value="{{ $passenger['paxType'] ?? '' }}"
                                                                                                                placeholder="Type">
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <div
                                                                                                        class="col-md-2 col-12">
                                                                                                        <div
                                                                                                            class="form-group mb-3">
                                                                                                            <label
                                                                                                                class="form-label">Phone</label>
                                                                                                            <input
                                                                                                                type="tel"
                                                                                                                class="form-control"
                                                                                                                name="phone[]"
                                                                                                                value="{{ $passenger['Phone'] ?? '' }}"
                                                                                                                placeholder="Phone">
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <div
                                                                                                        class="col-md-2 col-12">
                                                                                                        <div
                                                                                                            class="form-group mb-3">
                                                                                                            <label
                                                                                                                class="form-label">Email</label>
                                                                                                            <input
                                                                                                                type="email"
                                                                                                                class="form-control"
                                                                                                                name="email[]"
                                                                                                                value="{{ $passenger['Email'] ?? '' }}"
                                                                                                                placeholder="Email">
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            @endforeach
                                                                                             @elseif ($passenger->count() > 0)
                                                                                                @foreach($passenger as $index => $p)
                                                                                                 
                                                                                                 <div class="row mw-100">
                                                                                                    <div
                                                                                                        class="col-md-2 col-12">
                                                                                                        <div
                                                                                                            class="form-group mb-3">
                                                                                                            <label
                                                                                                                class="form-label">PNR</label>
                                                                                                            <input
                                                                                                                type="text"
                                                                                                                class="form-control"
                                                                                                                name="pnr[]"
                                                                                                                value="{{ $booking->pnr_number ?? '' }}"
                                                                                                                placeholder="PNR">
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <div
                                                                                                        class="col-md-2 col-12">
                                                                                                        <div
                                                                                                            class="form-group mb-3">
                                                                                                            <label
                                                                                                                class="form-label">Last
                                                                                                                Name</label>
                                                                                                            <input
                                                                                                                type="text"
                                                                                                                class="form-control"
                                                                                                                name="last_name[]"
                                                                                                                value="{{ $p->last_name ?? '' }}"
                                                                                                                placeholder="Last Name">
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <div
                                                                                                        class="col-md-2 col-12">
                                                                                                        <div
                                                                                                            class="form-group mb-3">
                                                                                                            <label
                                                                                                                class="form-label">First
                                                                                                                Name</label>
                                                                                                            <input
                                                                                                                type="text"
                                                                                                                class="form-control"
                                                                                                                name="first_name[]"
                                                                                                                value="{{$p->first_name ?? '' }}"
                                                                                                                placeholder="First Name">
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <div
                                                                                                        class="col-md-2 col-12">
                                                                                                        <div
                                                                                                            class="form-group mb-3">
                                                                                                            <label
                                                                                                                class="form-label">Title</label>
                                                                                                            <input
                                                                                                                type="text"
                                                                                                                class="form-control"
                                                                                                                name="title[]"
                                                                                                                value="{{ $p->user_title ?? '' }}"
                                                                                                                placeholder="Title">
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <div
                                                                                                        class="col-md-2 col-12">
                                                                                                        <div
                                                                                                            class="form-group mb-3">
                                                                                                            <label
                                                                                                                class="form-label">Type</label>
                                                                                                            <input
                                                                                                                type="text"
                                                                                                                class="form-control"
                                                                                                                name="type[]"
                                                                                                                value="{{ $p->pax_type ?? '' }}"
                                                                                                                placeholder="Type">
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <div
                                                                                                        class="col-md-2 col-12">
                                                                                                        <div
                                                                                                            class="form-group mb-3">
                                                                                                            <label
                                                                                                                class="form-label">Phone</label>
                                                                                                            <input
                                                                                                                type="tel"
                                                                                                                class="form-control"
                                                                                                                name="phone[]"
                                                                                                                value="{{ $contact->phone_number ?? '' }}"
                                                                                                                placeholder="Phone">
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <div
                                                                                                        class="col-md-2 col-12">
                                                                                                        <div
                                                                                                            class="form-group mb-3">
                                                                                                            <label
                                                                                                                class="form-label">Email</label>
                                                                                                            <input
                                                                                                                type="email"
                                                                                                                class="form-control"
                                                                                                                name="email[]"
                                                                                                                value="{{ $contact->email ?? '' }}"
                                                                                                                placeholder="Email">
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                                @endforeach
                                            @else
                                            <div class="row mw-100">
                                                <div
                                                    class="col-md-2 col-12">

            <div
            class="form-group mb-3">
            <label
                class="form-label">Web Services
                </label>
            <select
                class="form-select"
                name="supplier_type[]">
                <option
                    value="">
                    Web Services
                </option>

                <option value="Mondee">
                    Mondee
                </option>

                <option value="Sabre">
                    Sabre
                </option>

            
            </select>
        </div>
         </div>

 <div class="col-md-2 col-12">
                                                    <div
                                                        class="form-group mb-3">
                                                        <label
                                                            class="form-label">PNR</label>
                                                        <input
                                                            type="text"
                                                            class="form-control"
                                                            name="pnr[]"
                                                            value="{{ $booking->pnr_number ?? '' }}"
                                                            placeholder="PNR">
                                                    </div>
                                                </div>
                                                <div
                                                    class="col-md-2 col-12">
                                                    <div
                                                        class="form-group mb-3">
                                                        <label
                                                            class="form-label">Last
                                                            Name</label>
                                                        <input
                                                            type="text"
                                                            class="form-control"
                                                            name="last_name[]"
                                                            value="{{ $booking->last_name ?? '' }}"
                                                            placeholder="Last Name">
                                                    </div>
                                                </div>
                                                <div
                                                    class="col-md-2 col-12">
                                                    <div
                                                        class="form-group mb-3">
                                                        <label
                                                            class="form-label">First
                                                            Name</label>
                                                        <input
                                                            type="text"
                                                            class="form-control"
                                                            name="first_name[]"
                                                            value="{{$booking->first_name ?? '' }}"
                                                            placeholder="First Name">
                                                    </div>
                                                </div>
                                                <div
                                                    class="col-md-2 col-12">
                                                    <div
                                                        class="form-group mb-3">
                                                        <label
                                                            class="form-label">Title</label>
                                                        <input
                                                            type="text"
                                                            class="form-control"
                                                            name="title[]"
                                                            value="{{ $booking->user_title ?? '' }}"
                                                            placeholder="Title">
                                                    </div>
                                                </div>
                                                <div
                                                    class="col-md-2 col-12">
                                                    <div
                                                        class="form-group mb-3">
                                                        <label
                                                            class="form-label">Type</label>
                                                        <input
                                                            type="text"
                                                            class="form-control"
                                                            name="type[]"
                                                            value="{{ $booking->pax_type ?? '' }}"
                                                            placeholder="Type">
                                                    </div>
                                                </div>
                                                <div
                                                    class="col-md-2 col-12">
                                                    <div
                                                        class="form-group mb-3">
                                                        <label
                                                            class="form-label">Phone</label>
                                                        <input
                                                            type="tel"
                                                            class="form-control"
                                                            name="phone[]"
                                                            value="{{ $contact->phone_number ?? '' }}"
                                                            placeholder="Phone">
                                                    </div>
                                                </div>
                                                <div
                                                    class="col-md-2 col-12">
                                                    <div
                                                        class="form-group mb-3">
                                                        <label
                                                            class="form-label">Email</label>
                                                        <input
                                                            type="email"
                                                            class="form-control"
                                                            name="email[]"
                                                            value="{{ $contact->email ?? '' }}"
                                                            placeholder="Email">
                                                    </div>
                                                </div>
                                            </div>
                                            @endif
                                                                                        
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="col-md-3">
                                                                                        <button type="button"
                                                                                            class="btn btn-primary w-100 mb-3 d-block">Select</button>
                                                                                        <button id="retrievePnr"
                                                                                            type="button"
                                                                                            class="btn btn-success w-100 mb-3 d-block">Retrieve
                                                                                            PNR</button>
                                                                                        <button id="retrieveRef"
                                                                                            type="button"
                                                                                            class="btn btn-warning w-100 mb-3 d-block">Retrieve
                                                                                            Ref</button>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="tab-pane" id="buyIteneary"
                                                                                role="tabpanel">
                                                                                <div class="row align-items-start">
                                                                                    <div class="col-md-9">
                                                                                        <div id="itenraryRows">
                                                                                            <div class="row row-cols-8">
                                                                                                <div class="col">
                                                                                                    <div
                                                                                                        class="form-group mb-3">
                                                                                                        <label
                                                                                                            class="form-label">Pax*</label>
                                                                                                        <input
                                                                                                            type="text"
                                                                                                            class="form-control"
                                                                                                            name="pax"
                                                                                                            value="{{ count($passenger) ?? 0 }}"
                                                                                                            placeholder="Pax">
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="col">
                                                                                                    <div
                                                                                                        class="form-group mb-3">
                                                                                                        <label
                                                                                                            class="form-label">TKT
                                                                                                            No.</label>
                                                                                                        <input
                                                                                                            type="text"
                                                                                                            class="form-control"
                                                                                                            name="ticket_number"
                                                                                                            value="{{ $bookingData['TicketNumber'] ?? '' }}"
                                                                                                            placeholder="Ticket Number">
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="col">
                                                                                                    <div
                                                                                                        class="form-group mb-3">
                                                                                                        <label
                                                                                                            class="form-label">Ticket
                                                                                                            Date</label>
                                                                                                        <input
                                                                                                            type="text"
                                                                                                            class="form-control"
                                                                                                            name="ticket_date"
                                                                                                            value="{{ $bookingData['Itinerary']['Citypairs'][0]['FlightSegment'][0]['DepartureDateTime'] ?? '' }}"
                                                                                                            placeholder="Ticket Date">
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="col">
                                                                                                    <div
                                                                                                        class="form-group mb-3">
                                                                                                        <label
                                                                                                            class="form-label">V.
                                                                                                            Airline</label>
                                                                                                        <input
                                                                                                            type="text"
                                                                                                            class="form-control"
                                                                                                            name="type"
                                                                                                            value="{{ $bookingData['Itinerary']['Citypairs'][0]['FlightSegment'][0]['MarketingAirline'] ?? '' }}"
                                                                                                            placeholder="V. Airline">
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="col">
                                                                                                    <div
                                                                                                        class="form-group mb-3">
                                                                                                        <label
                                                                                                            class="form-label">From</label>
                                                                                                        <input
                                                                                                            type="text"
                                                                                                            class="form-control"
                                                                                                            name="from"
                                                                                                            value="{{ $bookingData['Itinerary']['Citypairs'][0]['FlightSegment'][0]['DepartureLocationCode'] ?? '' }}"
                                                                                                            placeholder="From">
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="col">
                                                                                                    <div
                                                                                                        class="form-group mb-3">
                                                                                                        <label
                                                                                                            class="form-label">To</label>
                                                                                                        <input
                                                                                                            type="text"
                                                                                                            class="form-control"
                                                                                                            name="to"
                                                                                                            value="{{-- end($bookingData['Itinerary']['Citypairs'][0]['FlightSegment'])['ArrivalLocationCode'] ?? '' --}}"
                                                                                                            placeholder="To">
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="col">
                                                                                                    <div
                                                                                                        class="form-group mb-3">
                                                                                                        <label
                                                                                                            class="form-label">Payable
                                                                                                            *</label>
                                                                                                        <input
                                                                                                            type="text"
                                                                                                            class="form-control"
                                                                                                            name="payable"
                                                                                                            value="{{ number_format($totalBaseFare + $totalTaxes, 2) }}"
                                                                                                            placeholder="Payable">
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="col">
                                                                                                    <div
                                                                                                        class="form-group mb-3">
                                                                                                        <label
                                                                                                            class="form-label">Supplier
                                                                                                            *</label>
                                                                                                        <select
                                                                                                            name="supplier"
                                                                                                            id="supplier"
                                                                                                            class="form-select">
                                                                                                            <option
                                                                                                                value="">
                                                                                                                Select
                                                                                                                Supplier
                                                                                                            </option>
                                                                                                            @foreach ($suppliers as $sup)
                                                                                                                <option
                                                                                                                    {{ $sup->id == $booking->invoice?->supplier_id ? ' selected' : '' }}
                                                                                                                    value="{{ $sup->id }}">
                                                                                                                    {{ $sup->name }}
                                                                                                                </option>
                                                                                                            @endforeach

                                                                                                        </select>
                                                                                                    </div>
                                                                                                </div>

                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="col-md-3">
                                                                                        <button type="button"
                                                                                            class="btn btn-primary w-100 mb-3 d-block">Air
                                                                                            Segs</button>
                                                                                        <button type="button"
                                                                                            class="btn btn-success w-100 mb-3 d-block">Purchase
                                                                                            Requisition</button>
                                                                                        <button type="button"
                                                                                            class="btn btn-primary w-100 mb-3 d-block">ADM/ACM</button>
                                                                                        <button type="button" id="voidBooking"
                                                                                            class="btn btn-danger w-100 mb-3 d-block">Void</button>
                                                                                        <button type="button"
                                                                                            class="btn btn-success w-100 mb-3 d-block">Re-Issue</button>
                                                                                        <button type="button"
                                                                                            class="btn btn-warning w-100 mb-3 d-block">Edit</button>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="tab-pane" id="sell" role="tabpanel">
                                                                <div class="row row-cols-10">
                                                                    <div class="col">
                                                                        <div class="form-group mb-3">
                                                                            <label class="form-label">Type</label>
                                                                            <input type="text"
                                                                                value="{{ $booking->invoice?->type }}"
                                                                                class="form-control" name="type"
                                                                                placeholder="Type">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col">
                                                                        <div class="form-group mb-3">
                                                                            <label class="form-label">Description</label>
                                                                            <input type="text" class="form-control"
                                                                                name="description"
                                                                                value="{{ $booking->invoice?->description }}"
                                                                                placeholder="Description">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col">
                                                                        <div class="form-group mb-3">
                                                                            <label class="form-label">Net Fare</label>
                                                                            <input type="text" class="form-control"
                                                                                name="net_fare"
                                                                                value="{{ $bookingData['Itinerary']['Fares'][0]['BaseFare'] ?? ''}}"
                                                                                placeholder="Net Fare">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col">
                                                                        <div class="form-group mb-3">
                                                                            <label class="form-label">Airline Tax</label>
                                                                            <input type="text" class="form-control"
                                                                                name="airline_tax"
                                                                                placeholder="Airline Tax"
                                                                                value="{{ $bookingData['Itinerary']['Fares'][0]['Taxes'] ?? '' }}">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col">
                                                                        <div class="form-group mb-3">
                                                                            <label class="form-label">Other</label>

                                                                            @php
                                                                                $ccFee = $bookingData['Itinerary']['Fares'][0]['CCFee'] ?? 0;
                                                                                $changeFare = $bookingData['Itinerary']['Fares'][0]['ChangeFare'] ?? 0;
                                                                            @endphp

                                                                            <input type="text" class="form-control"
                                                                                name="other" placeholder="Other"
                                                                                value="{{ $ccFee + $changeFare }}">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col">
                                                                        <div class="form-group mb-3">
                                                                            <label class="form-label">Buy</label>
                                                                            <input type="text" class="form-control"
                                                                                name="row_buy" placeholder="Buy"
                                                                                value="{{ $booking->invoice->buy ?? 0 }}">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col">
                                                                        <div class="form-group mb-3">
                                                                            <label class="form-label">Comm</label>
                                                                            <input type="text" class="form-control"
                                                                                name="row_comm" placeholder="Comm"
                                                                                value="{{ $booking->invoice->commission ?? 0 }}">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col">
                                                                        <div class="form-group mb-3">
                                                                            <label class="form-label">Sell</label>
                                                                            <input type="text" class="form-control"
                                                                                name="row_sell" placeholder="Sell"
                                                                                value="{{ ($booking->invoice->sell ?? 0) + ($booking->invoice->commission ?? 0) }}
                                                                                ">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col">
                                                                        <div class="form-group mb-3">
                                                                            <label class="form-label">Tax</label>
                                                                            <input type="text" class="form-control"
                                                                                name="tax" placeholder="Tax"
                                                                                value="{{ $booking->invoice->tax ?? 0 }}">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col">
                                                                        <div class="form-group mb-3">
                                                                            <label class="form-label">Payable</label>
                                                                            <input type="text" class="form-control"
                                                                                name="payable" placeholder="Payable"
                                                                                value="{{ $booking->invoice->total_recievable ?? 0 }}">
                                                                        </div>
                                                                    </div>

                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-md-5">
                                                                        <button type="button"
                                                                            class="btn btn-primary mb-3">Foreign
                                                                            Currency
                                                                            Sell (<span
                                                                                class="currencyVal">{{ $bookingData['customerCurrencyExchange']['universal']['currency'] ?? 'GBP' }}</span>)</button>
                                                                        <div class="row">
                                                                            <div class="col-6">
                                                                                <p class="mb-0">Folder Total Values</p>
                                                                                <div class="form-group mb-3">
                                                                                    <label class="form-label">Buy</label>
                                                                                    <input type="text"
                                                                                        class="form-control"
                                                                                        name="buy" placeholder="Buy"
                                                                                        value="{{ $booking->invoice->buy ?? 0 }}">
                                                                                </div>
                                                                                <div class="form-group mb-3">
                                                                                    <label class="form-label">Comm</label>
                                                                                    <input type="text"
                                                                                        class="form-control"
                                                                                        name="comm" placeholder="Comm"
                                                                                        value="{{ $booking->invoice->commission ?? 0 }}">
                                                                                </div>
                                                                                <div class="form-group mb-3">
                                                                                    <label class="form-label">Sell</label>
                                                                                    <input type="text"
                                                                                        class="form-control"
                                                                                        value="{{ ($booking->invoice->sell ?? 0) + ($booking->invoice->commission ?? 0) }}"
                                                                                        name="sell" placeholder="Sell">
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-6"></div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-3">
                                                                        <div class="form-group mb-3">
                                                                            <label class="form-label">Credit Card</label>
                                                                            <input type="text" class="form-control"
                                                                                name="credit_card"
                                                                                value="{{ $booking->invoice?->credit_card }}"
                                                                                placeholder="Credit Card">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <div class="form-group mb-3">
                                                                            <label class="form-label">Total
                                                                                Recievable</label>
                                                                            <input type="text" class="form-control"
                                                                                name="total_recievable"
                                                                                placeholder="Total Recievable"
                                                                                value="{{ $booking->invoice->total_recievable ?? 0 }}">
                                                                        </div>

                                                                        <div class="form-group mb-3">
                                                                            <label class="form-label">Vat(20%)</label>
                                                                            <input type="text" class="form-control"
                                                                                name="vat"
                                                                                placeholder="Vat"
                                                                                value="{{ $booking->invoice->vat ?? 0 }}">
                                                                        </div>

                                                                        <div class="form-group mb-3">
                                                                            <label class="form-label">Already Paid</label>
                                                                            <input type="text" class="form-control"
                                                                                name="already_paid"
                                                                                value="{{ $booking->invoice->already_paid ?? 0 }}"
                                                                                placeholder="Already Paid">
                                                                        </div>
                                                                        <div class="form-group mb-3">
                                                                            <label class="form-label">Other Credit</label>
                                                                            <input type="text" class="form-control"
                                                                                name="other_credit"
                                                                                value="{{ $booking->invoice->other_credit ?? 0 }}"
                                                                                placeholder="Other Credit">
                                                                        </div>
                                                                        <div class="form-group mb-3">
                                                                            <label class="form-label">Discount</label>
                                                                            <input type="text" class="form-control"
                                                                                value="{{ $booking->invoice->discount ?? 0 }}"
                                                                                name="discount" placeholder="Discount">
                                                                        </div>
                                                                        <div class="form-group mb-3">
                                                                            <label class="form-label">Balance</label>
                                                                            <input type="text" class="form-control"
                                                                                value="{{ $booking->invoice->balance ?? 0 }}"
                                                                                name="balance" placeholder="Balance">
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row justify-content-center">
                                                                    <div class="col-md-3">
                                                                        <div class="form-group mb-3">
                                                                            <label class="form-label">Balance Due
                                                                                Date</label>
                                                                            <input type="text" name="due_date"
                                                                                id="dueDate" class="form-control"
                                                                                value="{{ $booking->invoice?->balance_due_date }}">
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
                                    <div class="tab-pane text-muted" id="history" role="tabpanel">
                                        <div class="table-responsive">
                                            <table id="datatable-basic" class="table table-bordered text-nowrap w-100">
                                                <thead>
                                                    <tr>
                                                        <th>No.</th>
                                                        <th>User</th>
                                                        <th>Date</th>
                                                        <th>Time</th>
                                                        <th>Action</th>
                                                        <th>Details</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @if(count($invoiceLogs)>0)
                                                    @foreach ($invoiceLogs as $index => $log)
                                                        <tr>
                                                            <td>{{ $index + 1 }}</td>
                                                            <td>
                                                            {{ $log->first_name }}    
                                                            {{-- findUserbyUserId($log->user_id)->first_name ? findUserbyUserId($log->user_id)->first_name . ' ' . findUserbyUserId($log->user_id)->name : findUserbyUserId($log->user_id)->name --}}
                                                            </td>
                                                            <td>{{-- $log->created_at->format('d-m-Y') --}}</td>
                                                            <td>{{-- $log->created_at->format('H:i') --}}</td>
                                                            <td>{{-- $log->action --}}</td>
                                                            <td>{{-- $log->details --}}</td>
                                                        </tr>
                                                    @endforeach
                                                     @endif
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="tab-pane text-muted" id="notes" role="tabpanel">
                                        There are many variations of passages of <b>Lorem Ipsum available</b>, but the
                                        majority have suffered alteration in some form, by injected humour, or
                                        randomised words which don't look even slightly believable. If you are going to
                                        use a passage of Lorem Ipsum, you need to be sure there isn't anything.
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer d-flex align-items-center justify-content-between">
                                <div class="d-flex mx-2 justify-content-start">
                                    <button type="button" class="mx-2 btn btn-primary btn-sm">Summary</button>
                                    <button type="button" class="mx-2 btn btn-primary btn-sm">Add</button>
                                    <button type="button" class="mx-2 btn btn-primary btn-sm">Add Expense</button>
                                </div>
                                <div class="d-flex mx-2 justify-content-end">
                                    <button type="button" class="mx-2 btn btn-primary btn-sm">Supplier</button>
                                    @if ($booking->invoice)
                                        <a href="/download-invoice/{{ $booking->id }}"
                                            class="mx-2 btn btn-info btn-sm">Invoice</a>
                                    @else
                                        <button type="button" class="btn btn-secondary">Invoice Not Generated</button>
                                    @endif
                                    <button type="button" id="refund"
                                        class="mx-2 btn btn-warning btn-sm">Refund</button>
                                    <button type="button" class="mx-2 btn btn-success btn-sm"
                                        id="saveBooking">Save</button>
                                    <button type="button" class="mx-2 btn btn-warning btn-sm">Cancel</button>
                                    <button type="button" class="ms-2 btn btn-danger btn-sm">Delete</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade effect-sign" id="retrieveRefModal" tabindex="-1" aria-labelledby="retrieveRefModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="retrieveRefModalLabel">Retrieve Refs</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="passengerList"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" id="refs">Proceed</button>
                </div>
            </div>
        </div>
    </div>
    @if (isset($booking->invoice->invoice_no))
        <div class="text-left modal fade effect-sign" id="refundModal" tabindex="-1" role="dialog"
            aria-labelledby="myModalLabel18" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="filterBookingModalLabel">Refund Booking</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="/process-refund" id="refundForm">
                            @csrf
                            <input type="hidden" name="booking_id" value="{{ $booking->id }}">
                            <div class="row">
                                <div class="col-md-12 text-center">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="refundType"
                                            id="customerRefund" value="customer">
                                        <label class="form-check-label" for="inlineRadio1">Customer Refund</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="refundType"
                                            id="supplierRefund" value="supplier">
                                        <label class="form-check-label" for="inlineRadio2">Supplier Refund</label>
                                    </div>
                                </div>
                                <div class="row g-3 d-none" id="refundValue">
                                    <div class="col-md-12">
                                        <label for="refundAmt">Refund Amount</label> <span
                                            class="fw-bold text-danger">Max:
                                            <span id="maxRefundAmt"></span></span>
                                        <input type="number" step=".01" id="refundAmt" required name="refund_amt"
                                            class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <button class="btn btn-warning mx-2" type="reset">Reset</button>
                                        <button class="btn btn-primary mx-2" type="submit">Submit</button>
                                    </div>
                                </div>

                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection
@section('script')
    @if (Route::currentRouteName() == 'retrieveRef')
        <script>
            $('#retrieveRef').on('click', function() {
                let paxRows = $('#paxRows .row').clone();
                paxRows.each(function() {
                    $(this).prepend(`
                <div class="col-md-1 col-12">
                    <div class="form-group mb-3">
                        <input type="checkbox" class="form-check-input pax-checkbox">
                    </div>
                </div>
            `);
                });

                $('#retrieveRefModal').find('#passengerList').html(paxRows);
                $('#retrieveRefModal').modal('show');
            });

            $('#refs').on('click', function() {
                let checkedRows = $('#passengerList .pax-checkbox:checked').closest('.row').clone();
                checkedRows.find('.pax-checkbox').closest('.col-md-1').remove();
                $('#paxRows').html(checkedRows);
                $('#retrieveRefModal').modal('hide');
            });
        </script>

        <script>
            $('#retrievePnr_old').click(function() {
                var formData = $('#passengerForm').serialize();
                $.ajax({
                    url: '/retrieve-pnr',
                    type: 'POST',
                    data: formData,
                    success: function(response) {
                        if (response.status == 200) {
                            Toastify({
                                text: response.msg,
                                duration: 1500,
                                style: {
                                    background: "linear-gradient(to right, #00b09b, #96c93d)",
                                }
                            }).showToast();
                            let pnrData = response.pnrData;
                            var cityPairs = pnrData.Itinerary.Citypairs[0];
                            var lastFlightSegment = cityPairs.FlightSegment[cityPairs.FlightSegment.length -
                                1];
                            var destinationCode = lastFlightSegment.ArrivalLocationCode;

                            $('#destination').val(destinationCode).trigger('change.select2');

                            var travelDate = new Date(pnrData.Itinerary.Citypairs[0].FlightSegment[0]
                                .DepartureDateTime);
                            $('#travelDate').flatpickr({
                                dateFormat: "d-m-Y",
                                defaultDate: formatDate(travelDate)
                            });

                            var numberOfPassengers = pnrData.Travellers.length;
                            $('input[name="passenger_number"]').val(numberOfPassengers);
                            $('#paxRows').html('');
                            pnrData.Travellers.forEach(function(traveller, index) {
                                var passengerRow = `
                    <div class="row mw-100">
                        <div class="col-md-2 col-12">
                            <div class="form-group mb-3">
                                <label class="form-label">PNR</label>
                                <input type="text" class="form-control" name="pnr[]" value="${pnrData.Pnr}" placeholder="PNR">
                            </div>
                        </div>
                        <div class="col-md-2 col-12">
                            <div class="form-group mb-3">
                                <label class="form-label">Last Name</label>
                                <input type="text" class="form-control" name="last_name[]" value="${traveller.lastName}" placeholder="Last Name">
                            </div>
                        </div>
                        <div class="col-md-2 col-12">
                            <div class="form-group mb-3">
                                <label class="form-label">First Name</label>
                                <input type="text" class="form-control" name="first_name[]" value="${traveller.firstName}" placeholder="First Name">
                            </div>
                        </div>
                        <div class="col-md-2 col-12">
                            <div class="form-group mb-3">
                                <label class="form-label">Title</label>
                                <input type="text" class="form-control" name="title[]" value="${traveller.paxType}" placeholder="Title">
                            </div>
                        </div>
                        <div class="col-md-2 col-12">
                            <div class="form-group mb-3">
                                <label class="form-label">Type</label>
                                <input type="text" class="form-control" name="type[]" value="ADT" placeholder="Type">
                            </div>
                        </div>
                        <div class="col-md-2 col-12">
                            <div class="form-group mb-3">
                                <label class="form-label">Phone</label>
                                <input type="tel" class="form-control" name="phone[]" placeholder="Phone">
                            </div>
                        </div>
                        <div class="col-md-2 col-12">
                            <div class="form-group mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" name="email[]" placeholder="Email">
                            </div>
                        </div>
                    </div>
                `;
                                // Append the new row to the #paxRows div
                                $('#paxRows').append(passengerRow);
                            });

                            var totalFare = pnrData.customerCurrencyExchange.universal.totalFare || '';

                            var suppliers = @json($suppliers);
                            var supplierOptions = `
                                                <select class="form-select" name="supplier" required>
                                                    <option value="">Supplier</option>
                                                    ${suppliers.map(item => `
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <option value="${item.id}">${item.name} (${item.code})</option>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    `).join('')}
                                                </select>
                                            `;
                            // Populate itinerary row
                            var itineraryRow = `
                                                    <div class="row row-cols-8">
                                                        <div class="col">
                                                            <div class="form-group mb-3">
                                                                <label class="form-label">Pax*</label>
                                                                <input type="text" class="form-control" name="pax" value="${numberOfPassengers}" placeholder="Pax" required>
                                                            </div>
                                                        </div>
                                                        <div class="col">
                                                            <div class="form-group mb-3">
                                                                <label class="form-label">TKT No.</label>
                                                                <input type="text" class="form-control" name="ticket_number" value="${pnrData.TicketNumber || ''}" placeholder="Ticket Number">
                                                            </div>
                                                        </div>
                                                        <div class="col">
                                                            <div class="form-group mb-3">
                                                                <label class="form-label">Ticket Date</label>
                                                                <input type="text" class="form-control" name="ticket_date" value="${formatDate(travelDate)}" placeholder="Ticket Date">
                                                            </div>
                                                        </div>
                                                        <div class="col">
                                                            <div class="form-group mb-3">
                                                                <label class="form-label">V. Airline</label>
                                                                <input type="text" class="form-control" name="type" value="${lastFlightSegment.MarketingAirline || ''}" placeholder="V. Airline">
                                                            </div>
                                                        </div>
                                                        <div class="col">
                                                            <div class="form-group mb-3">
                                                                <label class="form-label">From</label>
                                                                <input type="text" class="form-control" name="from" value="${pnrData.Itinerary.Citypairs[0].FlightSegment[0]
                                                            .DepartureLocationCode || ''}" placeholder="From">
                                                            </div>
                                                        </div>
                                                        <div class="col">
                                                            <div class="form-group mb-3">
                                                                <label class="form-label">To</label>
                                                                <input type="text" class="form-control" name="to" value="${destinationCode || ''}" placeholder="To">
                                                            </div>
                                                        </div>
                                                        <div class="col">
                                                            <div class="form-group mb-3">
                                                                <label class="form-label">Payable*</label>
                                                                <input type="text" class="form-control" name="payable" value="${totalFare}" placeholder="Payable" required>
                                                            </div>
                                                        </div>
                                                        <div class="col">
                                                            <div class="form-group mb-3">
                                                                <label class="form-label">Supplier*</label>
                                                                ${supplierOptions}
                                                            </div>
                                                        </div>
                                                    </div>
                                                `;
                            $('#itenraryRows').html(itineraryRow);
                            $('.currencyVal').html(pnrData.customerCurrencyExchange.universal.currency);
                            $('#currency').val(pnrData.customerCurrencyExchange.universal.currency)
                                .trigger('change.select2');

                            $('input[name="type"]').val(pnrData.ProductStatus);
                            $('input[name="net_fare"]').val(pnrData.Itinerary.Fares[0].BaseFare);
                            $('input[name="airline_tax"]').val(pnrData.Itinerary.Fares[0].Taxes);
                            $('input[name="other"]').val(pnrData.Itinerary.Fares[0].CCFee + pnrData
                                .Itinerary.Fares[0]
                                .ChangeFare);
                            $('input[name="row_buy"],input[name="buy"]').val(totalFare);
                            $('input[name="row_buy"]').on('change', function() {
                                $('input[name="buy"]').val($(this).val());
                            });

                            $('input[name="row_comm"]').on('change', function() {
                                $('input[name="comm"]').val($(this).val());
                                $('input[name="row_sell"]').val(parseFloat($(this).val()) +
                                    parseFloat(
                                        $(
                                            'input[name="row_buy"]').val()));
                                $('input[name="sell"]').val(parseFloat($(this).val()) +
                                    parseFloat(
                                        $(
                                            'input[name="row_buy"]').val()));

                            });
                            $('input[name="tax"]').on('change', function() {
                                $('input[name="payable"]').val(parseFloat($(this).val()) +
                                    parseFloat($('input[name="row_sell"]').val()));
                                $('input[name="total_recievable"],input[name="balance"]').val(
                                    parseFloat($(this).val()) +
                                    parseFloat($('input[name="row_sell"]').val()));
                            });
                            $('input[name="already_paid"]').on('change', function() {
                                $('input[name="balance"]').val(parseFloat($(
                                    'input[name="total_recievable"]').val()) - parseFloat($(
                                    this).val()));
                            });
                            $('input[name="discount"]').on('change', function() {
                                $('input[name="balance"]').val(parseFloat($(
                                    'input[name="total_recievable"]').val()) - parseFloat($(
                                    'input[name="already_paid"]').val()) - parseFloat($(
                                    'input[name="other_credit"]').val()) - parseFloat($(
                                    this).val()));
                            });
                            $('input[name="other_credit"]').on('change', function() {
                                $('input[name="balance"]').val(parseFloat($(
                                    'input[name="total_recievable"]').val()) - parseFloat($(
                                    'input[name="already_paid"]').val()) - parseFloat($(
                                        this)
                                    .val()));
                            });


                        } else {
                            console.log(response);
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error:', error);
                    }
                });
            });

            function formatDate_old(date) {
                var day = String(date.getDate()).padStart(2, '0'); // Add leading zero
                var month = String(date.getMonth() + 1).padStart(2, '0'); // Months are zero-indexed
                var year = date.getFullYear();
                return `${day}-${month}-${year}`; // Return formatted date
            }
        </script>

        <script>

        $('#retrievePnr').click(function (e) {
            e.preventDefault();
            var formData = $('#passengerForm').serialize();

            $.ajax({
                url: '/retrieve-pnr',
                type: 'POST',
                data: formData,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (response) {
                    if (response.status == 200) {
                        Toastify({
                            text: response.msg,
                            duration: 1500,
                            style: { background: "linear-gradient(to right, #00b09b, #96c93d)" }
                        }).showToast();

                        let supplier_type = response.supplier_type;
                        let pnrData = response.pnrData;

                        // ====== SABRE ======
                        if (supplier_type === "Sabre") {
                            var cityPairs = pnrData.flights;
                            var lastFlightSegment = cityPairs[cityPairs.length - 1];
                            var destinationCode = lastFlightSegment.toAirportCode;

                            $('#destination').val(destinationCode).trigger('change.select2');

                            var travelDate = new Date(
                                pnrData.flights[0].departureDate + " " + pnrData.flights[0].departureTime
                            );
                            $('#travelDate').flatpickr({
                                dateFormat: "d-m-Y",
                                defaultDate: formatDate(travelDate)
                            });

                            var numberOfPassengers = pnrData.flights[0].numberOfSeats;
                            $('input[name="passenger_number"]').val(numberOfPassengers);

                            $('#paxRows').html('');
                            for (let i = 0; i < numberOfPassengers; i++) {
                                var passengerRow = `
                                    <div class="row mw-100">
                                        <div class="col-md-2"><label>PNR</label>
                                            <input type="text" class="form-control" name="pnr[]" value="${pnrData.bookingId}">
                                        </div>
                                        <div class="col-md-2"><label>Last Name</label>
                                            <input type="text" class="form-control" name="last_name[]" value="${pnrData.request.surname}">
                                        </div>
                                        <div class="col-md-2"><label>First Name</label>
                                            <input type="text" class="form-control" name="first_name[]" value="${pnrData.request.givenName || ''}">
                                        </div>
                                        <div class="col-md-2"><label>Title</label>
                                            
                                            <select
                                            class="form-select"
                                            name="title[]">
                                            <option  value="">Title</option>
                                            <option  value="MR">MR</option>
                                            <option  value="MRS">MRS</option>
                                            <option  value="MISS">MISS</option>

                                            </select>

                                        </div>
                                         
                                    <div class="col-md-2 col-12">
                                    <div class="form-group mb-3">
                                            <label class="form-label">Type</label>
                                            <input type="text" class="form-control" name="type[]" value="ADT" placeholder="Type">
                                        </div>
                                    </div>
                                    <div class="col-md-2 col-12">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Phone</label>
                                            <input type="tel" class="form-control" name="phone[]" placeholder="Phone">
                                        </div>
                                    </div>
                                    <div class="col-md-2 col-12">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Email</label>
                                            <input type="email" class="form-control" name="email[]" placeholder="Email">
                                        </div>
                                    </div>

                                    </div>`;
                                $('#paxRows').append(passengerRow);
                            }

                            var suppliers = @json($suppliers);
                            var supplierOptions = `
                                <select class="form-select" name="supplier" required>
                                    <option value="">Supplier</option>
                                    ${suppliers.map(item => `<option value="${item.id}">${item.first_name} (${item.code})</option>`).join('')}
                                </select>
                            `;

                            var itineraryRow = `
                                <div class="row row-cols-8">
                                    <div class="col"><label>Pax*</label>
                                        <input type="text" class="form-control" name="pax" value="${numberOfPassengers}" required>
                                    </div>
                                    <div class="col"><label>Ticket Date</label>
                                        <input type="text" class="form-control" name="ticket_date" value="${formatDate(travelDate)}">
                                    </div>
                                    <div class="col"><label>V. Airline</label>
                                        <input type="text" class="form-control" name="airline" value="${lastFlightSegment.airlineName}">
                                    </div>
                                    <div class="col"><label>From</label>
                                        <input type="text" class="form-control" name="from" value="${pnrData.flights[0].fromAirportCode}">
                                    </div>
                                    <div class="col"><label>To</label>
                                        <input type="text" class="form-control" name="to" value="${destinationCode}">
                                    </div>
                                    <div class="col"><label>Supplier*</label>
                                        ${supplierOptions}
                                    </div>
                                </div>`;
                            $('#itenraryRows').html(itineraryRow);

                            $('.currencyVal').html("USD");
                            $('#currency').val("USD").trigger('change.select2');
                            $('input[name="type"]').val("Confirmed");
                            $('input[name="net_fare"]').val("0.00");
                            $('input[name="airline_tax"]').val("0.00");
                            $('input[name="other"]').val("0.00");
                            $('input[name="row_buy"],input[name="buy"]').val("0.00");
                        }

                        // ====== MONDEE ======
                        else if (supplier_type === "Mondee") {
                            var cityPairs = pnrData.Itinerary.Citypairs[0];
                            var lastFlightSegment = cityPairs.FlightSegment[cityPairs.FlightSegment.length - 1];
                            var destinationCode = lastFlightSegment.ArrivalLocationCode;

                            $('#destination').val(destinationCode).trigger('change.select2');

                            var travelDate = new Date(pnrData.Itinerary.Citypairs[0].FlightSegment[0].DepartureDateTime);
                            $('#travelDate').flatpickr({
                                dateFormat: "d-m-Y",
                                defaultDate: formatDate(travelDate)
                            });

                            var numberOfPassengers = pnrData.Travellers.length;
                            $('input[name="passenger_number"]').val(numberOfPassengers);

                            $('#paxRows').html('');
                            pnrData.Travellers.forEach(function (traveller) {
                                var passengerRow = `
                        <div class="row mw-100">
                            <div class="col-md-2 col-12">
                                <div class="form-group mb-3">
                                    <label class="form-label">PNR</label>
                                    <input type="text" class="form-control" name="pnr[]" value="${pnrData.Pnr}" placeholder="PNR">
                                </div>
                            </div>
                            <div class="col-md-2 col-12">
                                <div class="form-group mb-3">
                                    <label class="form-label">Last Name</label>
                                    <input type="text" class="form-control" name="last_name[]" value="${traveller.lastName}" placeholder="Last Name">
                                </div>
                            </div>
                            <div class="col-md-2 col-12">
                                <div class="form-group mb-3">
                                    <label class="form-label">First Name</label>
                                    <input type="text" class="form-control" name="first_name[]" value="${traveller.firstName}" placeholder="First Name">
                                </div>
                            </div>
                            <div class="col-md-2 col-12">
                                <div class="form-group mb-3">
                                    <label class="form-label">Title</label>
                                    <input type="text" class="form-control" name="title[]" value="${traveller.paxType}" placeholder="Title">
                                </div>
                            </div>
                            <div class="col-md-2 col-12">
                                <div class="form-group mb-3">
                                    <label class="form-label">Type</label>
                                    <input type="text" class="form-control" name="type[]" value="ADT" placeholder="Type">
                                </div>
                            </div>
                            <div class="col-md-2 col-12">
                                <div class="form-group mb-3">
                                    <label class="form-label">Phone</label>
                                    <input type="tel" class="form-control" name="phone[]" placeholder="Phone">
                                </div>
                            </div>
                            <div class="col-md-2 col-12">
                                <div class="form-group mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" class="form-control" name="email[]" placeholder="Email">
                                </div>
                            </div>
                        </div>
                        `;
                               
                               $('#paxRows').append(passengerRow);
                            });

                            var totalFare = pnrData.customerCurrencyExchange.universal.totalFare || '';
                            var suppliers = @json($suppliers);
                            var supplierOptions = `
                                <select class="form-select" name="supplier" required>
                                    <option value="">Supplier</option>
                                    ${suppliers.map(item => `<option value="${item.id}">${item.first_name} (${item.code})</option>`).join('')}
                                </select>
                            `;

                            var itineraryRow = `
                                <div class="row row-cols-8">
                                    <div class="col"><label>Pax*</label>
                                        <input type="text" class="form-control" name="pax" value="${numberOfPassengers}" required>
                                    </div>
                                    <div class="col"><label>TKT No.</label>
                                        <input type="text" class="form-control" name="ticket_number" value="${pnrData.TicketNumber || ''}">
                                    </div>
                                    <div class="col"><label>Ticket Date</label>
                                        <input type="text" class="form-control" name="ticket_date" value="${formatDate(travelDate)}">
                                    </div>
                                    <div class="col"><label>V. Airline</label>
                                        <input type="text" class="form-control" name="airline" value="${lastFlightSegment.MarketingAirline || ''}">
                                    </div>
                                    <div class="col"><label>From</label>
                                        <input type="text" class="form-control" name="from" value="${pnrData.Itinerary.Citypairs[0].FlightSegment[0].DepartureLocationCode || ''}">
                                    </div>
                                    <div class="col"><label>To</label>
                                        <input type="text" class="form-control" name="to" value="${destinationCode || ''}">
                                    </div>
                                    <div class="col"><label>Payable*</label>
                                        <input type="text" class="form-control" name="payable" value="${totalFare}" required>
                                    </div>
                                    <div class="col"><label>Supplier*</label>
                                        ${supplierOptions}
                                    </div>
                                </div>`;
                            $('#itenraryRows').html(itineraryRow);

                            $('.currencyVal').html(pnrData.customerCurrencyExchange.universal.currency);
                            $('#currency').val(pnrData.customerCurrencyExchange.universal.currency).trigger('change.select2');
                            $('input[name="type"]').val(pnrData.ProductStatus);
                            $('input[name="net_fare"]').val(pnrData.Itinerary.Fares[0].BaseFare);
                            $('input[name="airline_tax"]').val(pnrData.Itinerary.Fares[0].Taxes);
                            $('input[name="other"]').val(pnrData.Itinerary.Fares[0].CCFee + pnrData.Itinerary.Fares[0].ChangeFare);
                            $('input[name="row_buy"],input[name="buy"]').val(totalFare);
                        }

                            $('input[name="row_comm"]').on('change', function() {
                            $('input[name="comm"]').val($(this).val());
                            $('input[name="row_sell"]').val(parseFloat($(this).val()) +
                                parseFloat(
                                    $(
                                        'input[name="row_buy"]').val()));
                            $('input[name="sell"]').val(parseFloat($(this).val()) +
                                parseFloat(
                                    $(
                                        'input[name="row_buy"]').val()));

                        });
                        $('input[name="tax"]').on('change', function() {
                            $('input[name="payable"]').val(parseFloat($(this).val()) +
                                parseFloat($('input[name="row_sell"]').val()));
                            $('input[name="total_recievable"]').val(
                                parseFloat($(this).val()) +
                                parseFloat($('input[name="row_sell"]').val()));

                            const totalReceivable = parseFloat($('input[name="total_recievable"]').val());  
                            const vat = parseFloat(totalReceivable/5);
                            $('input[name="vat"]').val(vat);

                             $('input[name="balance"]').val(
                                parseFloat($(this).val()) +
                                parseFloat($('input[name="row_sell"]').val()) + vat);



                        });
                        $('input[name="already_paid"]').on('change', function() {


                            $('input[name="balance"]').val(parseFloat($(
                                'input[name="total_recievable"]').val()) - parseFloat($(
                                this).val()) + $('input[name="vat"]').val());
                            
                        });
                        $('input[name="discount"]').on('change', function() {
                            $('input[name="balance"]').val(parseFloat($(
                                'input[name="total_recievable"]').val()) - parseFloat($(
                                'input[name="already_paid"]').val()) - parseFloat($(
                                'input[name="other_credit"]').val()) - parseFloat($(
                                this).val()) + $('input[name="vat"]').val());
                        });
                        $('input[name="other_credit"]').on('change', function() {
                            $('input[name="balance"]').val(parseFloat($(
                                'input[name="total_recievable"]').val()) - parseFloat($(
                                'input[name="already_paid"]').val()) - parseFloat($(
                                    this)
                                .val()) + $('input[name="vat"]').val());
                        });

                    } else {
                        console.log(response);
                    }
                },
                error: function (xhr) {
                    let response;
                    try { response = JSON.parse(xhr.responseText); }
                    catch (e) { console.error("Failed to parse JSON:", e); response = {}; }

                    Toastify({
                        text: response.msg || "An unexpected error occurred.",
                        duration: 1500,
                        style: { background: "linear-gradient(111.4deg, rgb(246, 4, 26), rgb(251, 139, 34))" }
                    }).showToast();
                }
            });
        });

        $('#retrievePnr_sabre').click(function (e) {
            e.preventDefault();
            var formData = $('#passengerForm').serialize();

            $.ajax({
                url: '/retrieve-pnr',
                type: 'POST',
                data: formData,
                success: function (response) {
                    if (response.status == 200) {
                        Toastify({
                            text: response.msg,
                            duration: 1500,
                            style: {
                                background: "linear-gradient(to right, #00b09b, #96c93d)",
                            }
                        }).showToast();

                        let pnrData = response.pnrData;

                        // Flights
                        var cityPairs = pnrData.flights;
                        var lastFlightSegment = cityPairs[cityPairs.length - 1];
                        var destinationCode = lastFlightSegment.toAirportCode;

                        // Destination select
                        $('#destination').val(destinationCode).trigger('change.select2');

                        // Travel Date
                        var travelDate = new Date(
                            pnrData.flights[0].departureDate + " " + pnrData.flights[0].departureTime
                        );
                        $('#travelDate').flatpickr({
                            dateFormat: "d-m-Y",
                            defaultDate: formatDate(travelDate)
                        });

                        // Passengers (based on number of seats)
                        var numberOfPassengers = pnrData.flights[0].numberOfSeats;
                        $('input[name="passenger_number"]').val(numberOfPassengers);

                        $('#paxRows').html('');
                        for (let i = 0; i < numberOfPassengers; i++) {
                            var passengerRow = `
                                <div class="row mw-100">
                                    <div class="col-md-2 col-12">
                                        <div class="form-group mb-3">
                                            <label class="form-label">PNR</label>
                                            <input type="text" class="form-control" name="pnr[]" value="${pnrData.bookingId}" placeholder="PNR">
                                        </div>
                                    </div>
                                    <div class="col-md-2 col-12">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Last Name</label>
                                            <input type="text" class="form-control" name="last_name[]" value="${pnrData.request.surname}" placeholder="Last Name">
                                        </div>
                                    </div>
                                    <div class="col-md-2 col-12">
                                        <div class="form-group mb-3">
                                            <label class="form-label">First Name</label>
                                            <input type="text" class="form-control" name="first_name[]" value="${pnrData.request.givenName || ''}" placeholder="First Name">
                                        </div>
                                    </div>
                                    <div class="col-md-2 col-12">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Title</label>
                                             <select
                                            class="form-select"
                                            name="title[]">
                                            <option  value="">Title</option>
                                            <option  value="MR">MR</option>
                                            <option  value="MRS">MRS</option>
                                            <option  value="MISS">MISS</option>

                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-2 col-12">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Type</label>
                                            <input type="text" class="form-control" name="type[]" value="ADT" placeholder="Type">
                                        </div>
                                    </div>
                                    <div class="col-md-2 col-12">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Phone</label>
                                            <input type="tel" class="form-control" name="phone[]" placeholder="Phone">
                                        </div>
                                    </div>
                                    <div class="col-md-2 col-12">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Email</label>
                                            <input type="email" class="form-control" name="email[]" placeholder="Email">
                                        </div>
                                    </div>
                                </div>
                            `;
                            $('#paxRows').append(passengerRow);
                        }

                        // Supplier options (from Laravel blade variable)
                        var suppliers = @json($suppliers);
                        var supplierOptions = `
                            <select class="form-select" name="supplier" required>
                                <option value="">Supplier</option>
                                ${suppliers.map(item => `
                                    <option value="${item.id}">${item.first_name} (${item.code})</option>
                                `).join('')}
                            </select>
                        `;

                        // Itinerary row
                        var itineraryRow = `
                            <div class="row row-cols-8">
                                <div class="col">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Pax*</label>
                                        <input type="text" class="form-control" name="pax" value="${numberOfPassengers}" placeholder="Pax" required>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Ticket Date</label>
                                        <input type="text" class="form-control" name="ticket_date" value="${formatDate(travelDate)}" placeholder="Ticket Date">
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="form-group mb-3">
                                        <label class="form-label">V. Airline</label>
                                        <input type="text" class="form-control" name="airline" value="${lastFlightSegment.airlineName}" placeholder="V. Airline">
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="form-group mb-3">
                                        <label class="form-label">From</label>
                                        <input type="text" class="form-control" name="from" value="${pnrData.flights[0].fromAirportCode}" placeholder="From">
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="form-group mb-3">
                                        <label class="form-label">To</label>
                                        <input type="text" class="form-control" name="to" value="${destinationCode}" placeholder="To">
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Supplier*</label>
                                        ${supplierOptions}
                                    </div>
                                </div>
                            </div>
                        `;
                        $('#itenraryRows').html(itineraryRow);

                        // Currency and fare placeholders (since not in JSON)
                        $('.currencyVal').html("USD");
                        $('#currency').val("USD").trigger('change.select2');

                        $('input[name="type"]').val("Confirmed");
                        $('input[name="net_fare"]').val("0.00");
                        $('input[name="airline_tax"]').val("0.00");
                        $('input[name="other"]').val("0.00");
                        $('input[name="row_buy"],input[name="buy"]').val("0.00");
                    } else {
                        console.log(response);
                    }
                },
                error: function (xhr) {
                    let response;
                    try {
                        response = JSON.parse(xhr.responseText);
                    } catch (e) {
                        console.error("Failed to parse JSON:", e);
                        response = {};
                    }

                    if (response.msg && typeof response.msg === "object") {
                        const errorMessages = Object.values(response.msg).flat().join('<br>');
                        Toastify({
                            text: errorMessages,
                            duration: 1500,
                            escapeMarkup: false,
                            style: {
                                background: "linear-gradient(111.4deg, rgb(246, 4, 26) 0.4%, rgb(251, 139, 34) 100.2%)",
                            }
                        }).showToast();
                    } else {
                        Toastify({
                            text: response.msg || "An unexpected error occurred.",
                            duration: 1500,
                            style: {
                                background: "linear-gradient(111.4deg, rgb(246, 4, 26) 0.4%, rgb(251, 139, 34) 100.2%)",
                            }
                        }).showToast();
                    }
                }
            });
        });

        $('#retrievePnr_Mondee').click(function(e) {
            e.preventDefault();
            var formData = $('#passengerForm').serialize();
            $.ajax({
                url: '/retrieve-pnr',
                type: 'POST',
                data: formData,
                success: function(response) {
                    if (response.status == 200) {
                        Toastify({
                           // text: response.msg+' ' +JSON.parse(response.pnrData),
                            text: response.msg,
                            duration: 1500,
                            style: {
                                background: "linear-gradient(to right, #00b09b, #96c93d)",
                            }
                        }).showToast();
                        let supplier_type = response.supplier_type;

                        let pnrData = response.pnrData;
                        var cityPairs = pnrData.Itinerary.Citypairs[0];
                        var lastFlightSegment = cityPairs.FlightSegment[cityPairs.FlightSegment.length -
                            1];
                        var destinationCode = lastFlightSegment.ArrivalLocationCode;

                        $('#destination').val(destinationCode).trigger('change.select2');

                        var travelDate = new Date(pnrData.Itinerary.Citypairs[0].FlightSegment[0]
                            .DepartureDateTime);
                        $('#travelDate').flatpickr({
                            dateFormat: "d-m-Y",
                            defaultDate: formatDate(travelDate)
                        });

                        var numberOfPassengers = pnrData.Travellers.length;
                        $('input[name="passenger_number"]').val(numberOfPassengers);
                        $('#paxRows').html('');
                        pnrData.Travellers.forEach(function(traveller, index) {
                        var passengerRow = `
                        <div class="row mw-100">
                            <div class="col-md-2 col-12">
                                <div class="form-group mb-3">
                                    <label class="form-label">PNR</label>
                                    <input type="text" class="form-control" name="pnr[]" value="${pnrData.Pnr}" placeholder="PNR">
                                </div>
                            </div>
                            <div class="col-md-2 col-12">
                                <div class="form-group mb-3">
                                    <label class="form-label">Last Name</label>
                                    <input type="text" class="form-control" name="last_name[]" value="${traveller.lastName}" placeholder="Last Name">
                                </div>
                            </div>
                            <div class="col-md-2 col-12">
                                <div class="form-group mb-3">
                                    <label class="form-label">First Name</label>
                                    <input type="text" class="form-control" name="first_name[]" value="${traveller.firstName}" placeholder="First Name">
                                </div>
                            </div>
                            <div class="col-md-2 col-12">
                                <div class="form-group mb-3">
                                    <label class="form-label">Title</label>
                                    <input type="text" class="form-control" name="title[]" value="${traveller.paxType}" placeholder="Title">
                                </div>
                            </div>
                            <div class="col-md-2 col-12">
                                <div class="form-group mb-3">
                                    <label class="form-label">Type</label>
                                    <input type="text" class="form-control" name="type[]" value="ADT" placeholder="Type">
                                </div>
                            </div>
                            <div class="col-md-2 col-12">
                                <div class="form-group mb-3">
                                    <label class="form-label">Phone</label>
                                    <input type="tel" class="form-control" name="phone[]" placeholder="Phone">
                                </div>
                            </div>
                            <div class="col-md-2 col-12">
                                <div class="form-group mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" class="form-control" name="email[]" placeholder="Email">
                                </div>
                            </div>
                        </div>
                        `;
                            
                            $('#paxRows').append(passengerRow);
                        });

                        var totalFare = pnrData.customerCurrencyExchange.universal.totalFare || '';

                        var suppliers = @json($suppliers);
                        var supplierOptions = `
                                                    <select class="form-select" name="supplier" required>
                                                        <option value="">Supplier</option>
                                                        ${suppliers.map(item => `
                                                                                                                                                                                                                                                                                                        <option value="${item.id}">${item.first_name} (${item.code})</option>
                                                                                                                                                                                                                                                                                                    `).join('')}
                                                    </select>
                                                `;
                        
                        var itineraryRow = `
                    <div class="row row-cols-8">
                        <div class="col">
                            <div class="form-group mb-3">
                                <label class="form-label">Pax*</label>
                                <input type="text" class="form-control" name="pax" value="${numberOfPassengers}" placeholder="Pax" required>
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group mb-3">
                                <label class="form-label">TKT No.</label>
                                <input type="text" class="form-control" name="ticket_number" value="${pnrData.TicketNumber || ''}" placeholder="Ticket Number">
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group mb-3">
                                <label class="form-label">Ticket Date</label>
                                <input type="text" class="form-control" name="ticket_date" value="${formatDate(travelDate)}" placeholder="Ticket Date">
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group mb-3">
                                <label class="form-label">V. Airline</label>
                                <input type="text" class="form-control" name="type" value="${lastFlightSegment.MarketingAirline || ''}" placeholder="V. Airline">
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group mb-3">
                                <label class="form-label">From</label>
                                <input type="text" class="form-control" name="from" value="${pnrData.Itinerary.Citypairs[0].FlightSegment[0]
                            .DepartureLocationCode || ''}" placeholder="From">
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group mb-3">
                                <label class="form-label">To</label>
                                <input type="text" class="form-control" name="to" value="${destinationCode || ''}" placeholder="To">
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group mb-3">
                                <label class="form-label">Payable*</label>
                                <input type="text" class="form-control" name="payable" value="${totalFare}" placeholder="Payable" required>
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group mb-3">
                                <label class="form-label">Supplier*</label>
                                ${supplierOptions}
                            </div>
                        </div>
                    </div>
                `;
                        $('#itenraryRows').html(itineraryRow);
                        $('.currencyVal').html(pnrData.customerCurrencyExchange.universal.currency);
                        $('#currency').val(pnrData.customerCurrencyExchange.universal.currency)
                            .trigger('change.select2');

                        $('input[name="type"]').val(pnrData.ProductStatus);
                        $('input[name="net_fare"]').val(pnrData.Itinerary.Fares[0].BaseFare);
                        $('input[name="airline_tax"]').val(pnrData.Itinerary.Fares[0].Taxes);
                        $('input[name="other"]').val(pnrData.Itinerary.Fares[0].CCFee + pnrData
                            .Itinerary.Fares[0]
                            .ChangeFare);
                        $('input[name="row_buy"],input[name="buy"]').val(totalFare);
                        $('input[name="row_buy"]').on('change', function() {
                            $('input[name="buy"]').val($(this).val());
                        });

                        $('input[name="row_comm"]').on('change', function() {
                            $('input[name="comm"]').val($(this).val());
                            $('input[name="row_sell"]').val(parseFloat($(this).val()) +
                                parseFloat(
                                    $(
                                        'input[name="row_buy"]').val()));
                            $('input[name="sell"]').val(parseFloat($(this).val()) +
                                parseFloat(
                                    $(
                                        'input[name="row_buy"]').val()));

                        });
                        $('input[name="tax"]').on('change', function() {
                            $('input[name="payable"]').val(parseFloat($(this).val()) +
                                parseFloat($('input[name="row_sell"]').val()));
                            $('input[name="total_recievable"]').val(
                                parseFloat($(this).val()) +
                                parseFloat($('input[name="row_sell"]').val()));

                            const totalReceivable = parseFloat($('input[name="total_recievable"]').val());  
                            const vat = parseFloat(totalReceivable/5);
                            $('input[name="vat"]').val(vat);

                             $('input[name="balance"]').val(
                                parseFloat($(this).val()) +
                                parseFloat($('input[name="row_sell"]').val()) + vat);



                        });
                        $('input[name="already_paid"]').on('change', function() {


                            $('input[name="balance"]').val(parseFloat($(
                                'input[name="total_recievable"]').val()) - parseFloat($(
                                this).val()) + $('input[name="vat"]').val());
                            
                        });
                        $('input[name="discount"]').on('change', function() {
                            $('input[name="balance"]').val(parseFloat($(
                                'input[name="total_recievable"]').val()) - parseFloat($(
                                'input[name="already_paid"]').val()) - parseFloat($(
                                'input[name="other_credit"]').val()) - parseFloat($(
                                this).val()) + $('input[name="vat"]').val());
                        });
                        $('input[name="other_credit"]').on('change', function() {
                            $('input[name="balance"]').val(parseFloat($(
                                'input[name="total_recievable"]').val()) - parseFloat($(
                                'input[name="already_paid"]').val()) - parseFloat($(
                                    this)
                                .val()) + $('input[name="vat"]').val());
                        });


                    } else {
                        console.log(response);
                    }
                },
                error: function(xhr) {
                    let response;
                    try {
                        response = JSON.parse(xhr.responseText);
                    } catch (e) {
                        console.error("Failed to parse JSON:", e);
                        response = {};
                    }

                    if (response.msg && typeof response.msg === "object") {
                        const errorMessages = Object.values(response.msg)
                            .flat()
                            .join('<br>');

                        Toastify({
                            text: errorMessages,
                            duration: 1500,
                            escapeMarkup: false,
                            style: {
                                background: "linear-gradient(111.4deg, rgb(246, 4, 26) 0.4%, rgb(251, 139, 34) 100.2%)",
                            }
                        }).showToast();
                    } else {
                        Toastify({
                            text: response.msg || "An unexpected error occurred.",
                            duration: 1500,
                            style: {
                                background: "linear-gradient(111.4deg, rgb(246, 4, 26) 0.4%, rgb(251, 139, 34) 100.2%)",
                            }
                        }).showToast();
                    }
                }
            });
        });

        function formatDate(date) {
            var day = String(date.getDate()).padStart(2, '0'); // Add leading zero
            var month = String(date.getMonth() + 1).padStart(2, '0'); // Months are zero-indexed
            var year = date.getFullYear();
            return `${day}-${month}-${year}`; // Return formatted date
        }
    </script>
        <script>
            $('#saveBooking').on('click', function() {
                var formData = $('#passengerForm').serialize();

                $.ajax({
                    type: "POST",
                    url: "/save-ref",
                    data: formData,
                    success: function(response) {
                        Toastify({
                            text: response.msg,
                            duration: 1500,
                            style: {
                                background: "linear-gradient(to right, #00b09b, #96c93d)",
                            }
                        }).showToast();
                        $('input[name="order"]').val(response.invoice.order_id);

                    }
                });
            })
        </script>
    @endif
    <script>
        $('#saveBooking').on('click', function() {
            var formData = $('#passengerForm').serialize();

            $.ajax({
                type: "POST",
                url: "/update-booking",
                data: formData,
                success: function(response) {
                    Toastify({
                        text: response.msg,
                        duration: 1500,
                        style: {
                            background: "linear-gradient(to right, #00b09b, #96c93d)",
                        }
                    }).showToast();
                    $('input[name="order"]').val(response.invoice.order_id);

                }
            });
        })
    </script>
    <script>
        $('#generateInvoice').on('click', function() {
            var formData = $('#passengerForm').serialize();
            $.ajax({
                type: "POST",
                url: "/generate-invoice",
                data: formData,
                success: function(response) {
                    const pdfWindow = window.open("");
                    pdfWindow.document.write(
                        `<iframe width="100%" height="100%" src="${response.pdfUrl}"></iframe>`
                    );
                }
            });
        })
    </script>
    <script>
        flatpickr("#travelDate", {
            dateFormat: "d-m-Y",
            defaultDate: "{{-- \Carbon\Carbon::parse($bookingData['Itinerary']['Citypairs'][0]['FlightSegment'][0]['DepartureDateTime'])->format('d M Y') --}}"
        });
        flatpickr("#dueDate", {
            dateFormat: "d-m-Y",
        });

        $('#customerId,#branchId,#branchArea,#bookedBy,#language,#currency,#destination').select2({
            allowClear: true,
        })
        $('#branchId').on('change', function() {
            if ($(this).val() === 'new') {
                $.ajax({
                    url: "/branch/create",
                    success: function(response) {
                        $('#md_modal_content').html(response);
                        $('#md_modal').modal('show');
                    }
                });
            }
        })
        $('#currency').on('change', function() {
            $('.currencyVal').html($(this).val())
        })
    </script>
 
    @if (isset($booking->invoice->invoice_no))
        <script>
            $('#refund').click(function() {
                $('#refundModal').modal('show');
            });
            $(document).ready(function() {
                $('input[name="refundType"]').on('change', function() {
                    if ($('#customerRefund').is(':checked')) {
                        $('#maxRefundAmt').html($('input[name="sell"]').val())
                        $('#refundAmt').attr('max', parseFloat($('input[name="sell"]').val()))
                        $('#refundValue').removeClass('d-none');
                    } else if ($('#supplierRefund').is(':checked')) {
                        $('#maxRefundAmt').html($('input[name="buy"]').val())
                        $('#refundAmt').attr('max', parseFloat($('input[name="buy"]').val()))
                        $('#refundValue').removeClass('d-none');
                    }
                });
            });
            $('#refundForm').on('submit', function(e) {
                e.preventDefault();

                let formData = $(this).serialize();
                let maxRefundAmt = parseFloat($('#maxRefundAmt').html());
                let refundAmt = parseFloat($('#refundAmt').val());
                let status = '';

                if (refundAmt < maxRefundAmt) {
                    status = 'partial refund';
                } else if (refundAmt === maxRefundAmt) {
                    status = 'full refund';
                } else {
                    $('#refundAmt').val(0);
                    alert('Invalid Refund Amount');
                    return false;
                }
                formData += '&status=' + encodeURIComponent(status);

                $.ajax({
                    url: '/process-refund',
                    type: 'POST',
                    data: formData,
                    success: function(data) {
                        if (data.status == '200') {
                            $('#refundModal').modal('hide');
                            Toastify({
                                text: data.msg,
                                duration: 1500,
                                style: {
                                    background: "linear-gradient(to right, #00b09b, #96c93d)",
                                }
                            }).showToast();
                            setTimeout(() => {
                                window.location.href = '/refunds';
                            }, 1500);
                        } else {
                            $('#refundModal').modal('hide');
                            Toastify({
                                text: data.msg,
                                duration: 1500,
                                style: {
                                    background: "linear-gradient(111.4deg, rgb(246, 4, 26) 0.4%, rgb(251, 139, 34) 100.2%)",
                                }
                            }).showToast();
                        }
                    },
                    error: function(xhr) {
                        alert('Error: ' + xhr.responseText);
                    }
                });
            });
        </script>
    @else
        <script>
            $('#refund').click(function() {
                Toastify({
                    text: "Generate invoice before initiating refund",
                    duration: 1500,
                    style: {
                        background: "linear-gradient(111.4deg, rgb(246, 4, 26) 0.4%, rgb(251, 139, 34) 100.2%)",
                    }
                }).showToast();
            });
        </script>
    @endif

    <script>
        $(document).ready(function() {

            function safeParseFloat(value) {
                return parseFloat(value) || 0;
            }

            $('input[name="row_buy"]').on('change', function() {
                $('input[name="buy"]').val($(this).val());
            });

            $('input[name="row_comm"]').on('change', function() {
                const rowComm = safeParseFloat($(this).val());
                const rowBuy = safeParseFloat($('input[name="row_buy"]').val());

                $('input[name="comm"]').val(rowComm);
                $('input[name="row_sell"]').val(rowComm + rowBuy);
                $('input[name="sell"]').val(rowComm + rowBuy);
            });

            $('input[name="tax"]').on('change', function() {
                const tax = safeParseFloat($(this).val());
                const rowSell = safeParseFloat($('input[name="row_sell"]').val());

                $('input[name="payable"]').val(tax + rowSell);
                $('input[name="total_recievable"], input[name="balance"]').val(tax + rowSell);

                //by manoj
                const totalReceivable = safeParseFloat($('input[name="total_recievable"]').val());  
                const vat = safeParseFloat(totalReceivable/5);
                $('input[name="vat"]').val(vat);

            });

            


            $('input[name="already_paid"]').on('change', function() {
                const totalReceivable = safeParseFloat($('input[name="total_recievable"]').val());
                const alreadyPaid = safeParseFloat($(this).val());
                const vat = safeParseFloat(totalReceivable/5);
                $('input[name="balance"]').val(totalReceivable - alreadyPaid + vat);
            });

            $('input[name="discount"]').on('change', function() {
                const totalReceivable = safeParseFloat($('input[name="total_recievable"]').val());
                const vat = safeParseFloat(totalReceivable/5);
                const alreadyPaid = safeParseFloat($('input[name="already_paid"]').val());
                const otherCredit = safeParseFloat($('input[name="other_credit"]').val());
                const discount = safeParseFloat($(this).val());

                $('input[name="balance"]').val(totalReceivable - alreadyPaid - otherCredit - discount + vat);
            });

            $('input[name="other_credit"]').on('change', function() {
                const totalReceivable = safeParseFloat($('input[name="total_recievable"]').val());
                 const vat = safeParseFloat(totalReceivable/5);
                const alreadyPaid = safeParseFloat($('input[name="already_paid"]').val());
                const otherCredit = safeParseFloat($(this).val());

                $('input[name="balance"]').val(totalReceivable - alreadyPaid - otherCredit + vat);
            });
        });
    </script>

    
<script>
$('#voidBooking').on('click', function() {
var formData = $('#passengerForm').serialize();

    $.ajax({
    type: "POST",
    url: "/void-booking",

    data: formData,
    success: function(response) {
        Toastify({
            text: response.msg,
            duration: 1500,
            style: {
                background: "linear-gradient(to right, #00b09b, #96c93d)",
            }
        }).showToast();
        }
    });
});

</script>
@endsection
