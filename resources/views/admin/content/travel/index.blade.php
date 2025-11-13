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
    <div class="main-content app-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-xl-12">
                    <div class="card custom-card">
                        <form id="folderForm">
                            @csrf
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
                                        <div class="row">
                                            <div class="col-md-4 col-12">
                                                <div class="form-group mb-3">
                                                    <label class="form-label">Folder</label>
                                                    <input type="text" class="form-control" name="folder"
                                                        placeholder="Folder">
                                                    <p class="badge bg-danger error-text name_error"></p>
                                                </div>
                                            </div>
                                            <div class="col-md-4 col-12">
                                                <div class="form-group mb-3">
                                                    <label class="form-label">Order</label>
                                                    <input type="text" class="form-control" name="order"
                                                        placeholder="Order">
                                                    <p class="badge bg-danger error-text name_error"></p>
                                                </div>
                                            </div>
                                            <div class="col-md-4 col-12">
                                                <div class="form-group mb-3">
                                                    <label class="form-label">Order Type</label>
                                                    <Select name="order_type" class="form-select">
                                                        <option value="">Order Type</option>
                                                        <option selected value="retail">Retail</option>
                                                        <option value="">Order Type</option>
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
                                                            <option value="{{ $c->id }}">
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
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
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
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                    </select>
                                                    <p class="badge bg-danger error-text name_error"></p>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group mb-3">
                                                    <label class="form-label">Status</label>
                                                    <select name="status" id="Status" class="form-select">
                                                        <option value="">Select Status</option>
                                                        <option value="open">Open</option>
                                                        <option value="closed">Closed</option>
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
                                                            <option value="{{ $a->id }}">
                                                                {{ $a->first_name . ' ' . $a->last_name . '(' . $a->agency_name . ')' }}
                                                            </option>
                                                        @endforeach
                                                        <!-- @foreach ($subagentList as $s)
                                                            <option value="{{ $s->user_id }}">
                                                                {{ $s->first_name . ' ' . $s->last_name . '(' . $s->sub_agent_code . ')' }}
                                                            </option>
                                                        @endforeach
                                                        @foreach ($employeeList as $e)
                                                            <option value="{{ $e->user_id }}">
                                                                {{ $e->name }}
                                                            </option>
                                                        @endforeach -->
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
                                                        <option value="english">English</option>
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
                                                        <option value="GBP">GBP</option>
                                                        <option value="USD">USD</option>
                                                        <option value="INR">INR</option>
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
                                                            <option value="{{ $item->code }}">{{ $item->location }}
                                                            </option>
                                                        @endforeach

                                                    </select>
                                                    <p class="badge bg-danger error-text name_error"></p>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group mb-3">
                                                    <label class="form-label">Travel Date</label>
                                                    <input type="text" class="form-control" id="travelDate"
                                                        name="travel_date" placeholder="Travel Date" required>
                                                    <p class="badge bg-danger error-text name_error"></p>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group mb-3">
                                                    <label class="form-label">No. of Passengers</label>
                                                    <input type="number" class="form-control" name="passenger_number"
                                                        min="0">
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
                                                                    (<span class="currencyVal"></span>)</a>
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
                                                                                            <div class="row mw-100">
                                                                                        

                                                                                            <div class="col-md-2 col-12">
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
                                                                                                            placeholder="First Name">
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div
                                                                                                    class="col-md-2 col-12">
                                                                                                    <div
                                                                                                        class="form-group mb-3">
                                                                                                        <label
                                                                                                            class="form-label">Title</label>
                                                                                                        <!-- <input
                                                                                                            type="text"
                                                                                                            class="form-control"
                                                                                                            name="title"
                                                                                                            placeholder="Title"> -->

                                                                                                        <select
                                                                                                            class="form-select"
                                                                                                            name="title">
                                                                                                            <option  value="">Title</option>
                                                                                                            <option  value="MR">MR</option>
                                                                                                            <option  value="MRS">MRS</option>
                                                                                                            <option  value="MISS">MISS</option>

                                                                                                        </select>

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
                                                                                                            name="type"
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
                                                                                                            name="phone"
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
                                                                                                            name="email"
                                                                                                            placeholder="Email">
                                                                                                    </div>
                                                                                                </div>

                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="col-md-3">
                                                                                        <button type="button"
                                                                                            class="btn btn-primary w-100 mb-3 d-block">Select</button>
                                                                                        <button type="button"
                                                                                            id="retrievePnr"
                                                                                            class="btn btn-success w-100 mb-3 d-block">Retrieve
                                                                                            PNR</button>
                                                                                        <button type="button"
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
                                                                                                            placeholder="Ticket NUmber">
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
                                                                                                            placeholder="V.
                                                                                                        Airline">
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
                                                                                                            class="form-select"
                                                                                                            name="supplier">
                                                                                                            <option
                                                                                                                value="">
                                                                                                                Supplier
                                                                                                            </option>
                                                                                                            @foreach ($suppliers as $item)
                                                                                                                <option
                                                                                                                    value="{{ $item->id }}">
                                                                                                                    {{ $item->first_name . '(' . $item->code . ')' }}
                                                                                                                </option>
                                                                                                            @endforeach
                                                                                                        </select>
                                                                                                    </div>
                                                                                                </div>

                                                                                            </div>
                                                                                        </div>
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
                                                                                    name="type" placeholder="Type">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col">
                                                                            <div class="form-group mb-3">
                                                                                <label
                                                                                    class="form-label">Description</label>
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
                                                                                    placeholder="Net Fare">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col">
                                                                            <div class="form-group mb-3">
                                                                                <label class="form-label">Airline
                                                                                    Tax</label>
                                                                                <input type="text" class="form-control"
                                                                                    name="airline_tax"
                                                                                    placeholder="Airline Tax">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col">
                                                                            <div class="form-group mb-3">
                                                                                <label class="form-label">Other</label>
                                                                                <input type="text" class="form-control"
                                                                                    name="other" placeholder="Other">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col">
                                                                            <div class="form-group mb-3">
                                                                                <label class="form-label">Buy</label>
                                                                                <input type="text" class="form-control"
                                                                                    name="row_buy" placeholder="Buy">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col">
                                                                            <div class="form-group mb-3">
                                                                                <label class="form-label">Comm</label>
                                                                                <input type="text" class="form-control"
                                                                                    name="row_comm" placeholder="Comm">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col">
                                                                            <div class="form-group mb-3">
                                                                                <label class="form-label">Sell</label>
                                                                                <input type="text" class="form-control"
                                                                                    name="row_sell" placeholder="Sell">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col">
                                                                            <div class="form-group mb-3">
                                                                                <label class="form-label">Tax</label>
                                                                                <input type="text" class="form-control"
                                                                                    name="tax" placeholder="Tax">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col">
                                                                            <div class="form-group mb-3">
                                                                                <label class="form-label">Payable</label>
                                                                                <input type="text" class="form-control"
                                                                                    name="payable" placeholder="Payable">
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
                                                                                    <p class="mb-0">Folder Total Values
                                                                                    </p>
                                                                                    <div class="form-group mb-3">
                                                                                        <label
                                                                                            class="form-label">Buy</label>
                                                                                        <input type="text"
                                                                                            class="form-control"
                                                                                            name="buy"
                                                                                            placeholder="Buy">
                                                                                    </div>
                                                                                    <div class="form-group mb-3">
                                                                                        <label
                                                                                            class="form-label">Comm</label>
                                                                                        <input type="text"
                                                                                            class="form-control"
                                                                                            name="comm"
                                                                                            placeholder="Comm">
                                                                                    </div>
                                                                                    <div class="form-group mb-3">
                                                                                        <label
                                                                                            class="form-label">Sell</label>
                                                                                        <input type="text"
                                                                                            class="form-control"
                                                                                            name="sell"
                                                                                            placeholder="Sell">
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-6"></div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-3">
                                                                            <div class="form-group mb-3">
                                                                                <label class="form-label">Credit
                                                                                    Card</label>
                                                                                <input type="text" class="form-control"
                                                                                    name="credit_card"
                                                                                    placeholder="Credit Card">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-4">
                                                                            <div class="form-group mb-3">
                                                                                <label class="form-label">Total
                                                                                    Recievable</label>
                                                                                <input type="text" class="form-control"
                                                                                    name="total_recievable"
                                                                                    placeholder="Total Recievable">
                                                                            </div>

                                                                            <div class="form-group mb-3">
                                                                            <label class="form-label">Vat(20%)</label>
                                                                            <input type="text" class="form-control"
                                                                                name="vat"
                                                                                placeholder="Vat"
                                                                                value="">
                                                                            </div>

                                                                            <div class="form-group mb-3">
                                                                                <label class="form-label">Already
                                                                                    Paid</label>
                                                                                <input type="text" class="form-control"
                                                                                    name="already_paid"
                                                                                    placeholder="Already Paid">
                                                                            </div>
                                                                            <div class="form-group mb-3">
                                                                                <label class="form-label">Other
                                                                                    Credit</label>
                                                                                <input type="text" class="form-control"
                                                                                    name="other_credit"
                                                                                    placeholder="Other Credit">
                                                                            </div>
                                                                            <div class="form-group mb-3">
                                                                                <label class="form-label">Discount</label>
                                                                                <input type="text" class="form-control"
                                                                                    name="discount"
                                                                                    placeholder="Discount">
                                                                            </div>
                                                                            <div class="form-group mb-3">
                                                                                <label class="form-label">Balance</label>
                                                                                <input type="text" class="form-control"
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
                                                                                    id="dueDate" class="form-control">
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
                                                    @foreach ($invoiceLogs as $index => $log)
                                                        <tr>
                                                            <td>{{ $index + 1 }}</td>
                                                            <td>
                                                                {{ $log->first_name }}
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
                                    <button id="generateInvoice" class="mx-2 btn btn-info btn-sm">Invoice</button>
                                    <button class="mx-2 btn btn-warning btn-sm">Refund</button>
                                    <button id="saveBooking" class="mx-2 btn btn-success btn-sm">Save</button>
                                    <button class="mx-2 btn btn-warning btn-sm">Cancel</button>
                                    <button class="ms-2 btn btn-danger btn-sm">Delete</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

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

        $('#retrievePnr').click(function (e) {
            e.preventDefault();
            var formData = $('#folderForm').serialize();

            $.ajax({
                url: '/retrieve-pnr',
                type: 'POST',
                data: formData,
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
                        parseFloat($('input[name="row_buy"]').val()));
                        $('input[name="sell"]').val(parseFloat($(this).val()) +
                        parseFloat($('input[name="row_buy"]').val()));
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
            var formData = $('#folderForm').serialize();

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
            var formData = $('#folderForm').serialize();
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
        $('#generateInvoice').on('click', function() {
            $.ajax({
                type: "POST",
                url: "/generate-invoice",
                data: {
                    'commission': $('input[name="comm"]').val(),
                    'tax': $('input[name="tax"]').val(),
                    'vat': $('input[name="vat"]').val(),
                    'total_recievable': $('input[name="total_recievable"]').val(),
                    'booked_by_id': $('select[name="booked_by"]').val(),
                    'customer_id': $('select[name="customer_id"]').val(),
                    'discount': $('input[name="discount"]').val(),
                    'already_paid': $('input[name="already_paid"]').val(),
                    'other_credit': $('input[name="other_credit"]').val(),
                    'balance': $('input[name="balance"]').val(),
                    'buy': $('input[name="row_buy"]').val(),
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
        $('#saveBooking').on('click', function(e) {
            e.preventDefault();
            let formData = $('#folderForm').serialize();
            $.ajax({
                type: "POST",
                url: "/save-booking",
                data: formData,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(data) {
                    if (data.status == '200') {
                        Toastify({
                            text: data.msg,
                            duration: 1500,
                            style: {
                                background: "linear-gradient(to right, #00b09b, #96c93d)",
                            }
                        }).showToast();
                        $('input[name="folder"]').val(data.invoice.folder_id);
                        $('input[name="order"]').val(data.invoice.order_id);
                    } else {
                        if (typeof data.msg === "object") {
                            const errorMessages = Object.values(data.msg)
                                .flat() // Flatten the array of messages in case there are multiple errors per field
                                .join(
                                    '<br>'
                                ); // Join the messages with a line break for better readability

                            // Show the toast with the formatted error messages
                            Toastify({
                                text: errorMessages,
                                duration: 1500,
                                escapeMarkup: false, // Allow HTML for line breaks
                                style: {
                                    background: "linear-gradient(111.4deg, rgb(246, 4, 26) 0.4%, rgb(251, 139, 34) 100.2%)",
                                }
                            }).showToast();
                        } else {
                            Toastify({
                                text: data.msg,
                                duration: 1500,
                                style: {
                                    background: "linear-gradient(111.4deg, rgb(246, 4, 26) 0.4%, rgb(251, 139, 34) 100.2%)",
                                }
                            }).showToast();
                        }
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
        })
    </script>
@endsection
