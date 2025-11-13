@extends('admin.layouts.main')
@section('content')
    <div class="main-content app-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-xl-12">
                    <div class="card custom-card">
                        <div class="card-header justify-content-between">
                            <div class="card-title col-12">
                                Supplier Report
                            </div>
                            <form class="col-12" id="add_banner" action="/supplier/get-report-pdf">
                                @csrf
                                <div class="row my-3 align-items-end justify-content-between">
                                    <div class="col-md-4">
                                        <label for="basicInput">Date Range</label>
                                        <input type="text" class="form-control flatpickr-input" name="report_dateRange"
                                            id="report_dateRange" placeholder="Date Range" readonly="readonly">
                                    </div>
                                    <div class="col-md-3">
                                        <label for="basicInput">Supplier</label>
                                        <select name="supplier[]" multiple class="form-select" id="suppliers">
                                            <option value="">Select Supplier</option>
                                            @foreach ($suppliers as $s)
                                                <option value="{{ $s->id }}">{{ $s->name . '(' . $s->code . ')' }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-3 text-end">
                                        <button class="btn btn-primary">Download Report</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="datatable-basic" class="table table-bordered text-nowrap w-100">
                                    <thead>
                                        <tr>
                                            <th>No.</th>
                                            <th>PNR No.</th>
                                            <th>Name</th>
                                            <th>Customer</th>
                                            <th>Booking Date</th>
                                            <th>Payment Status</th>
                                            <th>Total Recievable</th>
                                            <th>Recieved Payment</th>
                                            <th>Pending Amt</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($bookings ?? '' as $index => $b)
                                            @php
                                                $bookingDetails = json_decode($b->booking_details, true);
                                                $prettyBookingDetails = json_encode($bookingDetails, JSON_PRETTY_PRINT);
                                            @endphp

                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>{{ $bookingDetails['pnr_number']??'' }}</td>
                                                <td>{{ $b->passengers->first()?->first_name . ' ' . $b->passengers->first()?->last_name }}
                                                </td>
                                                <td>
                                                    {{-- \App\Models\SubAgent::Where('user_id', $b->booked_by)->first()->first_name . ' ' . \App\Models\SubAgent::Where('user_id', $b->booked_by)->first()->last_name --}}
                                                </td>
                                                <td>{{ $b->created_at->format('d-m-Y') }}</td>
                                                <td>{{ $b->invoice->already_paid ? ($b->invoice->already_paid == $b->invoice->total_payable ? 'Paid' : 'Partially Paid') : 'Unpaid' }}
                                                </td>
                                                <td>{{ $b->invoice->total_recievable - $b->invoice->discount }}</td>
                                                <td>{{ $b->invoice->already_paid }}</td>
                                                <td>{{ $b->invoice->balance }}</td>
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
@endsection
@section('script')
    <script>
        $(document).ready(function() {
            $('#report_dateRange').flatpickr({
                mode: 'range',
                dateFormat: 'Y-m-d',
            });
            $('#suppliers').select2({
                placeholder: 'Select Suppliers'
            });
        });
    </script>
    <script>
        $(function() {
            $("#add_banner").on("submit", function(e) {
                var formData = new FormData(this);
                $.ajax({
                    url: this.action,
                    type: 'post',
                    data: formData,
                    cache: false,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        if (response.status == 'Success') {
                            const byteCharacters = atob(response.pdfUrl.split(',')[1]);
                            const byteNumbers = new Array(byteCharacters.length);
                            for (let i = 0; i < byteCharacters.length; i++) {
                                byteNumbers[i] = byteCharacters.charCodeAt(i);
                            }
                            const byteArray = new Uint8Array(byteNumbers);
                            const blob = new Blob([byteArray], {
                                type: 'application/pdf'
                            });
                            const blobUrl = URL.createObjectURL(blob);

                            const pdfWindow = window.open("");
                            pdfWindow.document.write(
                                `<embed width="100%" height="100%" type="application/pdf" src="${blobUrl}">`
                            );
                        } else if (response.status == 'Error') {
                            alert(response.message)
                        }

                    },
                    error: function(xhr) {
                        console.error(xhr.responseText);
                    }
                });
                e.preventDefault();
            });
        });
    </script>
@endsection
