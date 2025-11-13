@extends('admin.layouts.main')
@section('styles')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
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
                        <div class="card-body">
                            <div class="tab-content">
                                <div class="tab-pane text-muted active show" id="folder" role="tabpanel">
                                    <form action="" id="folderForm">
                                        <div class="row">
                                            <div class="col-md-4 col-12">
                                                <div class="form-group mb-3">
                                                    <label class="form-label">Folder</label>
                                                    <input type="text" class="form-control" name="folder"
                                                        placeholder="Folder" value="{{ $booking->folder->folder_no }}">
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
                                                    <Select class="form-select">
                                                        <option value="">Order Type</option>
                                                        <option
                                                            {{ $booking->invoice->order_Type == 'retail' ? 'selected' : '' }}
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
                                                        @foreach ($subagentList as $c)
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
                                                        <option {{ $booking->invoice->branch_id == '1' ? 'selected' : '' }}
                                                            value="1">1</option>
                                                        <option {{ $booking->invoice->branch_id == '2' ? 'selected' : '' }}
                                                            value="2">2</option>
                                                        <option {{ $booking->invoice->branch_id == '3' ? 'selected' : '' }}
                                                            value="3">3</option>
                                                        <option {{ $booking->invoice->branch_id == '4' ? 'selected' : '' }}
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
                                                            {{ $booking->invoice->branch_area == '1' ? 'selected' : '' }}
                                                            value="1">1</option>
                                                        <option
                                                            {{ $booking->invoice->branch_area == '2' ? 'selected' : '' }}
                                                            value="2">2</option>
                                                        <option
                                                            {{ $booking->invoice->branch_area == '3' ? 'selected' : '' }}
                                                            value="3">3</option>
                                                        <option
                                                            {{ $booking->invoice->branch_area == '4' ? 'selected' : '' }}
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
                                                        @foreach ($agentsList as $a)
                                                            <option value="{{ $a->user_id }}"
                                                                {{ $a->user_id == $booking->booked_by ? 'selected' : '' }}>
                                                                {{ $a->first_name . ' ' . $a->last_name . '(' . $a->agent_code . ')' }}
                                                            </option>
                                                        @endforeach
                                                        @foreach ($subagentList as $s)
                                                            <option value="{{ $s->user_id }}"
                                                                {{ $s->user_id == $booking->booked_by ? 'selected' : '' }}>
                                                                {{ $s->first_name . ' ' . $s->last_name . '(' . $s->sub_agent_code . ')' }}
                                                            </option>
                                                        @endforeach
                                                        @foreach ($employeeList as $e)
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
                                                            {{ $booking->invoice->currency == 'GBP' ? 'selected' : '' }}>
                                                            GBP</option>
                                                        <option value="USD"
                                                            {{ $booking->invoice->currency == 'USD' ? 'selected' : '' }}>
                                                            USD</option>
                                                        <option value="INR"
                                                            {{ $booking->invoice->currency == 'INR' ? 'selected' : '' }}>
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
                                                            @if(isset($b['Itinerary']['Citypairs']))
                                                            <option
                                                                {{ end($bookingData['Itinerary']['Citypairs'][0]['FlightSegment'])['ArrivalLocationCode'] === $item->code ? 'selected' : '' }}
                                                                value="{{ $item->code }}">
                                                                {{ $item->location }}
                                                            </option>
                                                            @endif

                                                            @if(isset($b['flights']))
                                                            <option
                                                                {{ end($b['flights'])['toAirportCode'] === $item->code ? 'selected' : '' }}
                                                                value="{{ $item->code }}">
                                                                {{ $item->location }}
                                                            </option>
                                                            @endif

                                                        @endforeach

                                                    </select>
                                                    <p class="badge bg-danger error-text name_error"></p>
                                                </div>
                                            </div>

                                             @if(isset($b['Itinerary']['Citypairs']))
                                            <div class="col-md-4">
                                                <div class="form-group mb-3">
                                                    <label class="form-label">Travel Date</label>
                                                    <input type="text" class="form-control" id="travelDate"
                                                        name="travel_date" placeholder="Travel Date"
                                                        value="{{ \Carbon\Carbon::parse($bookingData['Itinerary']['Citypairs'][0]['FlightSegment'][0]['DepartureDateTime'])->format('d-m-Y') }}"
                                                        placeholder="Travel Date" required>
                                                    <p class="badge bg-danger error-text name_error"></p>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group mb-3">
                                                    <label class="form-label">No. of Passengers</label>
                                                    <input type="number" class="form-control" name="passenger_number"
                                                        min="0" value="{{ count($bookingData['Travellers']) }}">
                                                    <p class="badge bg-danger error-text name_error"></p>
                                                </div>
                                            </div>
                                            @endif
                                        </div>
                                        <hr>
                                    </form>
                                    <div class="row">
                                        <div class="col-xl-12">
                                            <div class="card custom-card">
                                                <div class="card-header">
                                                    <ul class="nav nav-tabs nav-style-1 d-sm-flex d-block" role="tablist">
                                                        <li class="nav-item" role="presentation">
                                                            <a class="nav-link active" data-bs-toggle="tab"
                                                                role="tab" href="#buy" aria-selected="false"
                                                                tabindex="-1">Buy</a>
                                                        </li>
                                                        <li class="nav-item" role="presentation">
                                                            <a class="nav-link" data-bs-toggle="tab" role="tab"
                                                                href="#sell" aria-selected="false" tabindex="-1">Sell
                                                                (<span
                                                                    class="currencyVal">{{ isset($bookingData['customerCurrencyExchange']) ? $bookingData['customerCurrencyExchange']['universal']['currency'] : '' }}</span>)</a>
                                                        </li>
                                                    </ul>
                                                </div>
                                                <div class="card-body">
                                                    <div class="tab-content">
                                                        <div class="tab-pane show active" id="buy" role="tabpanel">
                                                            <div class="card custom-card bg-light">
                                                                <div class="card-header">
                                                                    <ul class="nav nav-tabs nav-style-1 d-sm-flex d-block"
                                                                        role="tablist">
                                                                        <li class="nav-item" role="presentation">
                                                                            <a class="nav-link active"
                                                                                data-bs-toggle="tab" role="tab"
                                                                                href="#buyPassenger" aria-selected="false"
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
                                                                                    <form id="passengerForm"
                                                                                        action="">
                                                                                        @csrf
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
                                                                                            @endif
                                                                                        </div>

                                                                                    </form>
                                                                                </div>
                                                                                <div class="col-md-3">
                                                                                    <button
                                                                                        class="btn btn-primary w-100 mb-3 d-block">Select</button>
                                                                                    <button id="retrievePnr"
                                                                                        class="btn btn-success w-100 mb-3 d-block">Retrieve
                                                                                        PNR</button>
                                                                                    <button
                                                                                        class="btn btn-warning w-100 mb-3 d-block">Retrieve
                                                                                        Ref</button>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="tab-pane" id="buyIteneary"
                                                                            role="tabpanel">
                                                                            <div class="row align-items-start">
                                                                                <div class="col-md-9">
                                                                                    <form action="">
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
                                                                                                            value="{{ isset($bookingData['Travellers']) ? count($bookingData['Travellers']) : 0 }}"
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
                                                                                                            value="{{ isset($bookingData['Itinerary']) ? end($bookingData['Itinerary']['Citypairs'][0]['FlightSegment'])['ArrivalLocationCode'] : '' }}"
                                                                                                            placeholder="To">
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="col">
                                                                                                    <div
                                                                                                        class="form-group mb-3">
                                                                                                        <label
                                                                                                            class="form-label">Payable*</label>
                                                                                                        <input
                                                                                                            type="text"
                                                                                                            class="form-control"
                                                                                                            name="payable"
                                                                                                            value="{{ $bookingData['customerCurrencyExchange']['universal']['totalFare'] ?? '' }}"
                                                                                                            placeholder="Payable"
                                                                                                            required>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="col">
                                                                                                    <div
                                                                                                        class="form-group mb-3">
                                                                                                        <label
                                                                                                            class="form-label">Supplier*</label>
                                                                                                        <select
                                                                                                            class="form-select"
                                                                                                            name="supplier">
                                                                                                            <option
                                                                                                                value="">
                                                                                                                Supplier
                                                                                                            </option>
                                                                                                            @foreach ($suppliers as $item)
                                                                                                                <option
                                                                                                                    value="{{ $item->id }}"
                                                                                                                    {{ $item->id == $booking->invoice->supplier_id ? 'selected' : '' }}>
                                                                                                                    {{ $item->name . '(' . $item->code . ')' }}
                                                                                                                </option>
                                                                                                            @endforeach
                                                                                                        </select>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>

                                                                                    </form>
                                                                                </div>
                                                                                <div class="col-md-3">
                                                                                    <button
                                                                                        class="btn btn-primary w-100 mb-3 d-block">Air
                                                                                        Segs</button>
                                                                                    <button
                                                                                        class="btn btn-success w-100 mb-3 d-block">Purchase
                                                                                        Requisition</button>
                                                                                    <button
                                                                                        class="btn btn-primary w-100 mb-3 d-block">ADM/ACM</button>
                                                                                    <button
                                                                                        class="btn btn-danger w-100 mb-3 d-block">Void</button>
                                                                                    <button
                                                                                        class="btn btn-success w-100 mb-3 d-block">Re-Issue</button>
                                                                                    <button
                                                                                        class="btn btn-warning w-100 mb-3 d-block">Edit</button>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="tab-pane" id="sell" role="tabpanel">
                                                            <form action="">
                                                                <div class="row row-cols-10">
                                                                    <div class="col">
                                                                        <div class="form-group mb-3">
                                                                            <label class="form-label">Type</label>
                                                                            <input type="text" class="form-control"
                                                                                name="type"
                                                                                value="{{ $bookingData['ProductStatus'] ?? '' }}"
                                                                                placeholder="Type">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col">
                                                                        <div class="form-group mb-3">
                                                                            <label class="form-label">Description</label>
                                                                            <input type="text" class="form-control"
                                                                                name="description"
                                                                                placeholder="Description">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col">
                                                                        <div class="form-group mb-3">
                                                                            <label class="form-label">Net Fare</label>
                                                                            <input type="text" class="form-control"
                                                                                name="net_fare"
                                                                                value="{{ $bookingData['Itinerary']['Fares'][0]['BaseFare'] ?? '' }}"
                                                                                placeholder="Net Fare">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col">
                                                                        <div class="form-group mb-3">
                                                                            <label class="form-label">Airline Tax</label>
                                                                            <input type="text" class="form-control"
                                                                                name="airline_tax"
                                                                                value="{{ $bookingData['Itinerary']['Fares'][0]['Taxes'] ?? '' }}"
                                                                                placeholder="Airline Tax">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col">
                                                                        <div class="form-group mb-3">
                                                                            <label class="form-label">Other</label>
                                                                            <input type="text"
                                                                                value="{{ isset($bookingData['Itinerary']) ? $bookingData['Itinerary']['Fares'][0]['CCFee'] + $bookingData['Itinerary']['Fares'][0]['ChangeFare'] : ''}}"
                                                                                class="form-control" name="other"
                                                                                placeholder="Other">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col">
                                                                        <div class="form-group mb-3">
                                                                            <label class="form-label">Buy</label>
                                                                            <input type="text" class="form-control"
                                                                                name="row_buy"
                                                                                value="{{ $booking->invoice->buy ?? 0 }}"
                                                                                placeholder="Buy">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col">
                                                                        <div class="form-group mb-3">
                                                                            <label class="form-label">Comm</label>
                                                                            <input type="text" class="form-control"
                                                                                name="row_comm"
                                                                                value="{{ $booking->invoice->commission ?? 0 }}"
                                                                                placeholder="Comm">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col">
                                                                        <div class="form-group mb-3">
                                                                            <label class="form-label">Sell</label>
                                                                            <input type="text" class="form-control"
                                                                                name="row_sell"
                                                                                value="{{ ($booking->invoice->sell ?? 0) + ($booking->invoice->commission ?? 0) }}
"
                                                                                placeholder="Sell">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col">
                                                                        <div class="form-group mb-3">
                                                                            <label class="form-label">Tax</label>
                                                                            <input type="text" class="form-control"
                                                                                name="tax"
                                                                                value="{{ $booking->invoice->tax ?? 0 }}"
                                                                                placeholder="Tax">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col">
                                                                        <div class="form-group mb-3">
                                                                            <label class="form-label">Payable</label>
                                                                            <input type="text" class="form-control"
                                                                                name="payable"
                                                                                value="{{ $booking->invoice->total_recievable ?? 0 }}"
                                                                                placeholder="Payable">
                                                                        </div>
                                                                    </div>

                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-md-5">
                                                                        <button class="btn btn-primary mb-3">Foreign
                                                                            Currency
                                                                            Sell (<span class="currencyVal"></span>
                                                                            )</button>
                                                                        <div class="row">
                                                                            <div class="col-6">
                                                                                <p class="mb-0">Folder Total Values</p>
                                                                                <div class="form-group mb-3">
                                                                                    <label class="form-label">Buy</label>
                                                                                    <input type="text"
                                                                                        class="form-control"
                                                                                        name="buy"
                                                                                        value="{{ $booking->invoice->buy ?? 0 }}"
                                                                                        placeholder="Buy">
                                                                                </div>
                                                                                <div class="form-group mb-3">
                                                                                    <label class="form-label">Comm</label>
                                                                                    <input type="text"
                                                                                        class="form-control"
                                                                                        name="comm"
                                                                                        value="{{ $booking->invoice->commission ?? 0 }}"
                                                                                        placeholder="Comm">
                                                                                </div>
                                                                                <div class="form-group mb-3">
                                                                                    <label class="form-label">Sell</label>
                                                                                    <input type="text"
                                                                                        class="form-control"
                                                                                        name="sell"
                                                                                        value="{{ ($booking->invoice->sell ?? 0) + ($booking->invoice->commission ?? 0) }}"
                                                                                        placeholder="Sell">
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
                                                                                value="{{ $booking->invoice?->balance_due_date }}"
                                                                                id="dueDate" class="form-control">
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </form>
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
                                                @foreach ($invoiceLogs as $index => $log)
                                                    <tr>
                                                        <td>{{ $index + 1 }}</td>
                                                        <td>
                                                            {{-- findUserbyUserId($log->user_id)->first_name ? findUserbyUserId($log->user_id)->first_name . ' ' . findUserbyUserId($log->user_id)->name : findUserbyUserId($log->user_id)->name --}}
                                                        </td>
                                                        <td>{{ $log->created_at->format('d-m-Y') }}</td>
                                                        <td>{{ $log->created_at->format('H:i') }}</td>
                                                        <td>{{ $log->action }}</td>
                                                        <td>{{ $log->details }}</td>
                                                    </tr>
                                                @endforeach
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
                                <button class="mx-2 btn btn-primary btn-sm">Summary</button>
                                <button class="mx-2 btn btn-primary btn-sm">Add</button>
                                <button class="mx-2 btn btn-primary btn-sm">Add Expense</button>
                            </div>
                            <div class="d-flex mx-2 justify-content-end">
                                <button class="mx-2 btn btn-primary btn-sm">Supplier</button>
                                <a href="/download-invoice/{{ $booking->id }}"
                                    class="mx-2 btn btn-info btn-sm">Invoice</a>
                                <button class="mx-2 btn btn-warning btn-sm" id="refund">Refund</button>
                                <button id="saveBooking" class="mx-2 btn btn-success btn-sm">Save</button>
                                <button class="mx-2 btn btn-warning btn-sm">Cancel</button>
                                <button class="ms-2 btn btn-danger btn-sm">Delete</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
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
                                    <input class="form-check-input" type="radio" name="refundType" id="supplierRefund"
                                        value="supplier" required>
                                    <label class="form-check-label" for="supplierRefund">Supplier Refund</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="refundType" id="customerRefund"
                                        value="customer" @if (!$booking->refund) disabled @endif required>
                                    <label class="form-check-label" for="customerRefund">Customer Refund</label>
                                </div>
                            </div>
                            <div class="row g-3 d-none" id="refundValue">
                                <div class="col-md-12">
                                    <label for="refundAmt">Refund Amount</label> <span class="fw-bold text-danger">Max:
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
@endsection
@section('script')
    {{-- <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        flatpickr("#travelDate,#dueDate", {
            dateFormat: "d-m-Y",
        });

        $('#customerId,#branchId,#branchArea,#bookedBy,#language,#currency, #destination').select2({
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
    <script>
        $('#retrievePnr').click(function() {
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
                                        'input[name="row_sell"]').val()));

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


                            $('input[input[name="balance"]').val(
                                parseFloat($(this).val()) +
                                parseFloat($('input[name="row_sell"]').val()) + vat);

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
                                this).val()) + parseFloat($(
                                'input[name="vat"]').val()));
                        });
                        $('input[name="other_credit"]').on('change', function() {
                            $('input[name="balance"]').val(parseFloat($(
                                'input[name="total_recievable"]').val()) - parseFloat($(
                                'input[name="already_paid"]').val()) - parseFloat($(
                                    this)
                                .val()) + parseFloat($('input[name="vat"]').val()));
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

        function formatDate(date) {
            var day = String(date.getDate()).padStart(2, '0'); // Add leading zero
            var month = String(date.getMonth() + 1).padStart(2, '0'); // Months are zero-indexed
            var year = date.getFullYear();
            return `${day}-${month}-${year}`; // Return formatted date
        }
    </script>
    <script>
        $('#generateInvoice').on('click', function() {
            $.ajax({
                type: "POST",
                url: "/generate-invoice",
                data: {
                    'commission': $('input[name="comm"]').val(),
                    'tax': $('input[name="tax"]').val(),
                    'total_recievable': $('input[name="total_recievable"]').val(),
                    'booked_by_id': $('select[name="booked_by"]').val(),
                    'customer_id': $('select[name="customer_id"]').val(),
                    'discount': $('input[name="discount"]').val(),
                    'already_paid': $('input[name="already_paid"]').val(),
                    'balance': $('input[name="balance"]').val(),
                    'supplier': $('select[name="supplier"]').val(),
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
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
        $('#saveBooking').on('click', function() {
            $.ajax({
                type: "POST",
                url: "/save-booking",
                data: {
                    'commission': $('input[name="comm"]').val(),
                    'tax': $('input[name="tax"]').val(),
                    'total_recievable': $('input[name="total_recievable"]').val(),
                    'booked_by_id': $('select[name="booked_by"]').val(),
                    'customer_id': $('select[name="customer_id"]').val(),
                    'discount': $('input[name="discount"]').val(),
                    'already_paid': $('input[name="already_paid"]').val(),
                    'balance': $('input[name="balance"]').val(),
                    'supplier': $('select[name="supplier"]').val(),
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    Toastify({
                        text: response.msg,
                        duration: 1500,
                        style: {
                            background: "linear-gradient(to right, #00b09b, #96c93d)",
                        }
                    }).showToast();
                    $('input[name="folder"]').val(response.invoice.folder_id);
                    $('input[name="order"]').val(response.invoice.order_id);

                }
            });
        })
    </script> --}}

    <script>
        // $(document).ready(function() {
        //     $('input, select').attr('disabled', true);        
        // });
    </script>
    <script>
        $('#refund').click(function() {
            $('#refundModal').modal('show');
        });
        $(document).ready(function() {
            $('input[name="refundType"]').on('change', function() {
                if ($('#customerRefund').is(':checked')) {
                    $('#maxRefundAmt').html(
                        {{ $booking->refund?->supplier_refund_amt }})
                    $('#refundAmt').attr('max', parseFloat({{ $booking->refund?->supplier_refund_amt }}))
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
                    Toastify({
                        text: 'Something Went Wrong',
                        duration: 1500,
                        style: {
                            background: "linear-gradient(111.4deg, rgb(246, 4, 26) 0.4%, rgb(251, 139, 34) 100.2%)",
                        }
                    }).showToast();
                }
            });
        });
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
                parseFloat($('input[name="row_sell"]').val()) + parseFloat($('input[name="vat"]').val()));

        });
        $('input[name="already_paid"]').on('change', function() {
            $('input[name="balance"]').val(parseFloat($(
                'input[name="total_recievable"]').val()) - parseFloat($(
                this).val()) + parseFloat($('input[name="vat"]').val()));
        });
        $('input[name="discount"]').on('change', function() {
            $('input[name="balance"]').val(parseFloat($(
                'input[name="total_recievable"]').val()) - parseFloat($(
                'input[name="already_paid"]').val()) - parseFloat($(
                'input[name="other_credit"]').val()) - parseFloat($(
                this).val()) + parseFloat($('input[name="vat"]').val()));
        });
        $('input[name="other_credit"]').on('change', function() {
            $('input[name="balance"]').val(parseFloat($(
                'input[name="total_recievable"]').val()) - parseFloat($(
                'input[name="already_paid"]').val()) - parseFloat($(
                    this)
                .val()) + parseFloat($('input[name="vat"]').val()));
        });
    </script>
@endsection
