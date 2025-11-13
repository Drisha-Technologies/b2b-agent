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
                        <th scope="col">Invoice No.</th>
                        <th scope="col">Invoice Date</th>
                        <th scope="col">Folder No.</th>
                        <th scope="col">Lead Passenger</th>
                        <th scope="col">Buy Amount</th>
                        <th scope="col">Comm. Amount</th>
                        <th scope="col">Recievable</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($filteredSuppliers as $index => $supplier)
                        <tr>
                            <th class="fw-bold" colspan="13">{{ $supplier->name }}</th>
                        </tr>
                        @if (!empty($bookingBySuppliers[$supplier->id]))
                            @php
                                $buyTotal = 0;
                                $dueTotal = 0;
                                $commTotal = 0;
                            @endphp
                            @foreach ($bookingBySuppliers[$supplier->id] as $booking)
                                @php
                                    $bookingData = json_decode($booking->booking_details, true);
                                    $buyTotal += $booking->invoice->buy;
                                    $dueTotal += $booking->invoice->balance;
                                    $commTotal += $booking->invoice->commission;

                                    // Check if 'Travellers' exists and has elements
                                    $leadPassenger = isset($bookingData['Travellers'][0])
                                        ? $bookingData['Travellers'][0]['firstName'] .
                                            ' ' .
                                            $bookingData['Travellers'][0]['lastName']
                                        : 'N/A';
                                @endphp
                                <tr>
                                    <th scope="col">{{ $booking->invoice->invoice_no }}</th>
                                    <th scope="col">{{ $booking->created_at->format('d-m-y') }}</th>
                                    <th scope="col">{{ $booking->folder->folder_no??'' }}</th>
                                    <th scope="col">{{ $leadPassenger }}</th>
                                    <th scope="col">{{ $booking->invoice->buy }}</th>
                                    <th scope="col">{{ $booking->invoice->commission }}</th>
                                    <th scope="col">{{ $booking->invoice->total_recievable }}</th>
                                </tr>
                            @endforeach

                            <tr>
                                <td class="fw-bold text-center" colspan="4">Total</td>
                                <td class="fw-bold" colspan="1">{{ $buyTotal }}</td>
                                <td class="fw-bold" colspan="1">{{ $commTotal }}</td>
                                <td class="fw-bold" colspan="1">{{ $dueTotal }}</td>
                            </tr>
                        @else
                            <tr>
                                <td colspan="7" class="fw-bold text-center">No Invoices Found</td>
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
            url: "{{ route('getStatementReportPdf') }}",
            type: 'POST',
            data: {
                filteredSuppliers: filteredSuppliers,
                bookingBySupplier: bookingBySupplier,
                report_dateRange: $('input[name="report_dateRange"]').val(),
                status: $('#status').val()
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
