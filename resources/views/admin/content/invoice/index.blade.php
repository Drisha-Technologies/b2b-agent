@extends('admin.layouts.main')
@section('content')
    <div class="main-content app-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-xl-12">
                    <div class="card custom-card">
                        <div class="card-header justify-content-between">
                            <div class="card-title">
                                Invoices
                            </div>

                            {{-- <div class="d-flex flex-wrap gap-1 project-list-main">
                                    <a href="{{ Route('agent-subagent-create') }}" class="btn btn-primary me-2"><i
                                        class="ri-add-line me-1 fw-medium align-middle"></i>Add Sub Agent</a>
                                        </div> --}}
                        </div>
                        {{-- <div class="card-header row justify-content-between">
                            <div class="col-12">
                                <button id="resetFilter" class="btn btn-primary d-none"
                                    onclick="window.location.reload();">Reset Filters</button>
                                <button class="btn btn-warning" data-bs-toggle="modal"
                                    data-bs-target="#filterBookingModal">Filters</button>
                            </div>

                        </div> --}}
                        <div class="card-body">
                            <div id="results"></div>
                            <div class="table-responsive">
                                <table id="datatable-basic" class="table table-bordered text-nowrap w-100">
                                    <thead>
                                        <tr>
                                            <th>No.</th>
                                            <th>Booking Id</th>
                                            <th>Invoice No.</th>
                                            <th>Created By</th>
                                            <th>Invoice Date</th>
                                            <th>Booking Date</th>
                                            <th>Booking Type</th>
                                            <th>Amount</th>
                                            <th>Status</th>
                                            <th>Name</th>
                                            <th class="text-end">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($invoices ?? '' as $index => $b)
                                            @php
                                                $bookingDetails = json_decode($b->booking_details, true);
                                              //  print_r($bookingDetails);
                                            @endphp
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>{{ $bookingDetails['Pnr'] ?? $bookingDetails['bookingId'] ?? '' }}</td>
                                                <td><a class="btn-link"
                                                        href="/invoices/{{ $b->id }}">{{ $b->invoice->invoice_no }}</a>
                                                </td>
                                                <td>{{ $b->booked_by }}</td>
                                                <td>{{ $b->created_at->format('d M Y') }}</td>
                                                <td>{{ $bookingDetails['Itinerary']['Citypairs'][0]['FlightSegment'][0]['DepartureDateTime'] ?? '' }}</td>
                                                <td>Flight</td>
                                                <td>{{ $b->invoice->balance }}</td>
                                                <td>{{ $b->status }}</td>
                                                <td>
                                                    {{ isset($bookingDetails['Travellers']) ? $bookingDetails['Travellers'][0]['firstName'] . ' ' . $bookingDetails['Travellers'][0]['lastName']  : '' }}

                                                    
                                                </td>

                                                <td class="text-start">
                                                    <a href="/invoices/{{ $b->id }}"
                                                        class="btn btn-sm btn-success me-2">
                                                        <i class="ri-eye-2-fill me-1"></i> View Details
                                                    </a>

                                                    {{-- <a href="/delete-invoice/{{ $b->id }}"
                                                        class="btn btn-sm btn-warning me-2">
                                                        <i class="fe-edit fe me-1"></i> Edit Details
                                                    </a> --}}
                                                    {{-- <a href="/edit-booking/{{ $b->id }}"
                                                        class="btn btn-sm btn-warning me-2">
                                                        <i class="fe-edit fe me-1"></i> Edit Details
                                                    </a> --}}

                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal -->
    {{-- <div class="modal fade effect-sign" id="filterBookingModal" tabindex="-1" aria-labelledby="filterBookingModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="filterBookingModalLabel">Search Booking</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="/filter-booking" id="filterForm">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label for="booked_by">Booked By</label>
                                <select name="booked_by" id="booked_by" class="form-select">
                                    <option value="">Booked By</option>
                                    <option value="{{ $agentId->user_id }}">
                                        {{ $agentId->first_name . ' ' . $agentId->last_name . ' (' . $agentId->agent_code . ')' }}
                                    </option>
                                    @foreach ($subagentList as $s)
                                        <option value="{{ $s->user_id }}">
                                            {{ $s->first_name . ' ' . $s->last_name . ' (' . $s->sub_agent_code . ')' }}
                                        </option>
                                    @endforeach
                                    @foreach ($employeeList as $e)
                                        <option value="{{ $e->user_id }}">
                                            {{ $e->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="booked_by">Status</label>
                                <input type="text" name="status" id="status" class="form-control"
                                    placeholder="Status">
                            </div>
                            <div class="col-md-3">
                                <label for="booked_by">Pay Status</label>
                                <input type="text" name="pay_status" id="pay_status" class="form-control"
                                    placeholder="Pay Status">
                            </div>
                            <div class="col-md-3">
                                <label for="booked_by">Airline PNR</label>
                                <input type="text" name="airline_pnr" id="airline_pnr" class="form-control"
                                    placeholder="Airline PNR">
                            </div>
                            <div class="col-md-3">
                                <label for="booked_by">Folder No.</label>
                                <input type="text" name="folder_no" id="folder_no" class="form-control"
                                    placeholder="Folder No.">
                            </div>
                            <div class="col-md-3">
                                <label for="booked_by">Order No.</label>
                                <input type="text" name="order_no" id="order_no" class="form-control"
                                    placeholder="Order No.">
                            </div>
                            <div class="col-md-3">
                                <label for="booked_by">Lead Passenger</label>
                                <input type="text" name="lead_passenger" id="lead_passenger" class="form-control"
                                    placeholder="Lead Passenger">
                            </div>
                            <div class="col-md-3">
                                <label for="booked_by">Passenger Email</label>
                                <input type="text" name="passenger_email" id="passenger_email" class="form-control"
                                    placeholder="Passenger Email">
                            </div>
                            <div class="col-md-3">
                                <label for="booked_by">Passenger Phone</label>
                                <input type="text" name="passenger_phone" id="passenger_phone" class="form-control"
                                    placeholder="Passenger Phone">
                            </div>
                            <div class="col-md-3">
                                <label for="booked_by">Passenger Post Code</label>
                                <input type="text" name="passenger_post_code" id="passenger_post_code"
                                    class="form-control" placeholder="Passenger Post Code">
                            </div>
                            <div class="col-md-3">
                                <label for="booked_by">Any Pax Name</label>
                                <input type="text" name="any_pax" id="any_pax" class="form-control"
                                    placeholder="Any Pax Name">
                            </div>
                            <div class="col-md-3">
                                <label for="booked_by">Invoice No.</label>
                                <input type="text" name="invoice_no" id="invoice_no" class="form-control"
                                    placeholder="Invoice No.">
                            </div>
                            <div class="col-md-3">
                                <label for="booked_by">Invoice Date Range</label>
                                <input type="text" name="invoice_date_range" id="invoice_date_range"
                                    class="form-control" placeholder="Invoice Date Range">
                            </div>
                            <div class="col-md-6">
                                <label for="booked_by">Invoice Amt.</label>
                                <div class="d-flex align-items-center justify-content-between">
                                    <input type="text" name="invoice_amt_frm" id="invoice_amt_frm"
                                        class="form-control" placeholder="Invoice Amt. From">
                                    <span>To</span>
                                    <input type="text" name="invoice_amt_to" id="invoice_amt_to" class="form-control"
                                        placeholder="Invoice Amt. To">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <label for="booked_by">Ticket No.</label>
                                <input type="text" name="ticket_no" id="ticket_no" class="form-control"
                                    placeholder="Ticket No.">
                            </div>
                            <div class="col-md-3">
                                <label for="booked_by">Customer Name</label>
                                <input type="text" name="customer_name" id="customer_name" class="form-control"
                                    placeholder="Customer Name">
                            </div>
                            <div class="col-md-3">
                                <label for="booked_by">Dep. Date</label>
                                <input type="text" name="dep_date" id="dep_date" class="form-control"
                                    placeholder="Dep. Date">
                            </div>
                            <div class="col-md-3">
                                <label for="booked_by">Your Ref</label>
                                <input type="text" name="your_ref" id="your_ref" class="form-control"
                                    placeholder="Your Ref">
                            </div>
                            <div class="col-md-3">
                                <label for="booked_by">Creation Date</label>
                                <input type="text" name="creation_date_range" id="creation_date_range"
                                    class="form-control" placeholder="Creation Date">
                            </div>
                            <div class="col-md-3">
                                <label for="booked_by">Quote Convert Date</label>
                                <input type="text" name="quote_convert_date_range" id="quote_convert_date_range"
                                    class="form-control" placeholder="Quote Convert Date">
                            </div>
                            <div class="col-md-3">
                                <label for="booked_by">Destination</label>
                                <input type="text" name="destination" id="destination" class="form-control"
                                    placeholder="Destination">
                            </div>
                            <div class="col-md-12 d-flex justify-content-end">
                                <button class="btn btn-primary" type="submit">Search</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div> --}}
@endsection
@section('script')
    <script>
        $(document).ready(function() {
            $('#booked_by').select2({
                dropdownParent: $('#filterBookingModal'),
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
            });
            $('#invoice_date_range').flatpickr({
                mode: 'range',
                dateFormat: 'Y-m-d',
            });
            $('#creation_date_range').flatpickr({
                mode: 'range',
                dateFormat: 'Y-m-d',
            });
            $('#quote_convert_date_range').flatpickr({
                mode: 'range',
                dateFormat: 'Y-m-d',
            });
        });
    </script>

    <script>
        $('#filterForm').on('submit', function(e) {
            e.preventDefault();
            var formData = $(this).serialize();;
            $.ajax({
                url: this.action,
                type: 'GET',
                data: formData,
                success: function(response) {
                    $('#datatable-basic').find('tbody').html(response.html);
                    $('#resetFilter').removeClass('d-none');
                    $('#filterBookingModal').modal('hide');
                },
                error: function(xhr) {
                    console.error(xhr.responseText);
                }
            });
        })
    </script>
@endsection
