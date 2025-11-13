<div class="card custom-card">
    <div class="card-header justify-content-between">
        <div class="card-title">
            Supplier Statement Report
        </div>
        <div class="d-flex flex-wrap gap-1 project-list-main">
            <button onclick="printPDF();" class="btn btn-primary me-2"><i
                    class="ri-printer-fill me-1 fw-medium align-middle"></i>Print</button>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover text-nowrap">
                <thead class="table-primary">
                    <tr>
                        <th scope="col">Travel Date</th>
                        <th scope="col">Lead Passenger</th>
                        <th scope="col">Folder No.</th>
                        <th scope="col">Inet Ref</th>
                        <th scope="col">Customer</th>
                        <th scope="col">Destination</th>
                        <th scope="col">Customer Pay Status</th>
                        <th scope="col">Status</th>
                        <th scope="col">Buy Amount</th>
                        <th scope="col">Dep. Due Date</th>
                        <th scope="col">Deposit Amt.</th>
                        <th scope="col">Bal. Due Date</th>
                        <th scope="col">Balance Amt.</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($filteredSuppliers as $index => $supplier)
                        <tr>
                            <th class="fw-bold" colspan="13">{{ $supplier->name }}</th>
                        </tr>
                        @if ($bookingBySuppliers[$supplier->id]->isNotEmpty())
                            @php
                                $buyTotal = 0;
                                $dueTotal = 0;
                                $depositTotal = 0;
                            @endphp
                            @foreach ($bookingBySuppliers[$supplier->id] as $booking)
                                @php
                                    $bookingData = json_decode($booking->booking_details, true);
                                    $buyTotal += $booking->invoice->buy;
                                    $dueTotal += $booking->invoice->balance;
                                    $depositTotal += $booking->invoice->already_paid;
                                @endphp
                                <tr>
                                    <th scope="col">
                                        {{-- \Carbon\Carbon::parse($bookingData['Itinerary']['Citypairs'][0]['FlightSegment'][0]['DepartureDateTime'])->format('d-m-Y') --}}
                                    </th>
                                    <th scope="col">
                                        {{-- $bookingData['Travellers'][0]['firstName'] . ' ' . $bookingData['Travellers'][0]['lastName'] --}}
                                    </th>
                                    <th scope="col">{{ $booking->folder->folder_no ?? '' }}</th>
                                    <th scope="col">Inet Ref</th>
                                    <th scope="col">
                                        {{-- findUserbyId($booking->sub_agent_id)?->first_name . ' ' . findUserbyId($booking->sub_agent_id)?->last_name --}}
                                    </th>
                                    <th scope="col">
                                        {{-- $bookingData['Itinerary']['Citypairs'][0]['FlightSegment'][count($bookingData['Itinerary']['Citypairs'][0]['FlightSegment']) - 1]['ArrivalLocationCode'] --}}
                                    </th>
                                    <th scope="col">Customer Pay Status</th>
                                    <th scope="col">{{-- $booking->status --}}</th>
                                    <th scope="col">{{-- $booking->invoice->buy --}}</th>
                                    <th scope="col">Dep. Due Date</th>
                                    <th scope="col">{{-- $booking->invoice->already_paid --}}</th>
                                    <th scope="col">
                                        {{-- $booking->invoice->balance_due_date ? \Carbon\Carbon::parse($booking->invoice->balance_due_date)->format('d-m-Y') : '' --}}
                                    </th>
                                    <th scope="col">{{-- $booking->invoice->balance --}}</th>
                                </tr>
                            @endforeach
                            <tr>
                                <td class="fw-bold text-center" colspan="8">Total</td>
                                <td class="fw-bold" colspan="1">{{ $buyTotal }}</td>
                                <td class="fw-bold" colspan="1"></td>
                                <td class="fw-bold" colspan="1">{{ $depositTotal }}</td>
                                <td class="fw-bold" colspan="1"></td>
                                <td class="fw-bold" colspan="1">{{ $dueTotal }}</td>
                            </tr>
                        @else
                            <tr>
                                <td>
                                    No Invoices Found
                                </td>
                            </tr>
                        @endif
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
<script>
    function printPDF() {
        var filteredSuppliers = @json($filteredSuppliers);
        var bookingBySupplier = @json($bookingBySuppliers);

        $.ajax({
            url: "{{ route('outstandingByFolderBalancePdf') }}",
            type: 'POST',
            data: {
                filteredSuppliers: filteredSuppliers,
                bookingBySupplier: bookingBySupplier
            },
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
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
    }
</script>
