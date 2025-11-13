@extends('admin.layouts.main')
@section('content')
    <div class="main-content app-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-xl-12">
                    <div class="card custom-card">
                        <div class="card-header justify-content-between align-items-center">
                            <div class="card-title">
                                Banks </div>
                            <div class="d-flex flex-wrap gap-1 project-list-main">
                                <a href="{{ Route('bank-create') }}" class="btn btn-primary me-2"><i
                                        class="ri-add-line me-1 fw-medium align-middle"></i>Add Bank</a>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="datatable-basic" class="table table-bordered text-nowrap w-100">
                                    <thead>
                                        <tr>
                                            <th>No.</th>
                                            <th>Bank Name</th>
                                            <th>Account No.</th>
                                            <th>Account Holder</th>
                                            <th>IFSC Code</th>
                                            <th>Branch</th>
                                            <th class="text-end">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($banks ?? '' as $index => $b)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>{{ $b->name }}</td>
                                                <td>{{ $b->account_number }}</td>
                                                <td>{{ $b->holder_name }}</td>
                                                <td>{{ $b->ifsc_code }}</td>
                                                <td>{{ $b->branch }}</td>
                                                <td>
                                                    @php
                                                        $btn_text = $b->status == 1 ? 'Active' : 'Inactive';
                                                        $btn_class = $b->status == 1 ? 'btn-success' : 'btn-warning';
                                                    @endphp
                                                    <button class="btn btn-sm {{ $btn_class }}"
                                                        id="change_status_{{ $b->id }}"
                                                        onclick="changeStatus('{{ $b->id }}','{{ $b->status }}');">{{ $btn_text }}</button>
                                                </td>
                                                <td>
                                                    <a href="/bank/edit/{{ $b->id }}"
                                                        class="btn btn-sm btn-warning me-2"><i class="far fa-edit me-1"></i>
                                                        Edit</a>
                                                    <a href="javascript:void(0);" onclick="destroy('{{ $b->id }}');"
                                                        class="btn btn-sm btn-danger me-2"><i
                                                            class="far fa-trash-alt me-1"></i>Delete</a>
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
    <div class="modal fade" id="detailsModal" tabindex="-1" aria-labelledby="detailsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="detailsModalLabel">Booking Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="detailsModal-body">

                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        function destroy(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "/bank/delete",
                        type: 'POST',
                        data: {
                            "_token": "{{ csrf_token() }}",
                            "id": id
                        },
                        success: function(data) {
                            if (data.status == 200) {
                                Swal.fire('Deleted!', data.msg, 'success');
                                window.location.reload(true);
                            } else {
                                Swal.fire('Unable to delete!', data.msg, 'error');
                            }
                        }
                    });
                }
            })
        }

        function changeStatus(id, status) {
            $.ajax({
                type: "POST",
                data: {
                    _token: '{{ csrf_token() }}',
                    'status': status,
                    'id': id
                },
                url: '/bank/change-status/' + id,
                success: function(data) {
                    Swal.fire({
                        title: 'Good job!',
                        text: 'Status Changed Sucessfully!',
                        icon: 'success',
                        showCancelButton: false,
                        confirmButtonColor: "#3085d6",
                        confirmButtonText: "OK"
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.reload();
                        }
                    });
                }
            });
        }

        let x = {
            "ItineraryId": "82a08ede9bef4908b291a2b16335ed61",
            "BookItineraryPaxDetail": [{
                "PaxType": "ADT",
                "Gender": "M",
                "UserTitle": "Mr.",
                "FirstName": "Test Person",
                "LastName": "Test",
                "DateOfBirth": "06\/09\/1994",
                "PassportNumber": "P1804533",
                "CountryOfIssue": "IN",
                "Nationality": "IN",
                "PassportIssueDate": "15\/09\/2020",
                "PassportExpiryDate": "24\/09\/2030"
            }, {
                "PaxType": "CHD",
                "Gender": "M",
                "UserTitle": "Mr.",
                "FirstName": "dxrxdrx",
                "LastName": "EGXdHToRAo",
                "DateOfBirth": "04\/04\/2017",
                "PassportNumber": "",
                "CountryOfIssue": "",
                "Nationality": "",
                "PassportIssueDate": "",
                "PassportExpiryDate": ""
            }],
            "BookItineraryPaxContactInfo": {
                "PhoneNumber": "8556573710",
                "AlternatePhoneNumber": "",
                "Email": "terre@ccc.jbu"
            },
            "BookItineraryPaymentDetail": {
                "PaymentType": "HOLD"
            }
        }
    </script>
@endsection
