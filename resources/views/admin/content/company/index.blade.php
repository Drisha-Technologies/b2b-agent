@extends('admin.layouts.main')
@section('content')
    <div class="main-content app-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-xl-12">
                    <div class="card custom-card">
                        <div class="card-header justify-content-between">
                            <div class="card-title">
                                Company
                            </div>
                            <div class="d-flex flex-wrap gap-1 project-list-main">
                                <button onclick="location.href='{{ Route('company-create') }}'" class="btn btn-primary me-2"><i
                                        class="ri-add-line me-1 fw-medium align-middle"></i>New Company</button>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="datatable-basic" class="table table-bordered text-nowrap w-100">
                                    <thead>
                                        <tr>
                                            <th>Company Name</th>
                                            <th>Access Code</th>
                                            <th>Currency</th>
                                            <th>Adderss</th>
                                            <th>Country</th>
                                            <th>Accounts Email</th>
                                            <th>Contact No.</th>
                                            <th>ATOL No.</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($companies as $company)
                                            <tr>
                                                <td>{{ $company->company_name }}</td>
                                                <td>{{ $company->access_code }}</td>
                                                <td>{{ $company->currency }}</td>
                                                <td>{{ $company->address }}</td>
                                                <td>{{ $company->country }}</td>
                                                <td>{{ $company->account_email }}</td>
                                                <td>{{ $company->contact_no }}</td>
                                                <td>{{ $company->atol_no }}</td>
                                                <td>
                                                    @php
                                                        $btn_text =
                                                            $company->created_at == $company->updated_at
                                                                ? 'Pending'
                                                                : ($company->status == 1
                                                                    ? 'Active'
                                                                    : 'Inactive');
                                                        $btn_class =
                                                            $company->created_at == $company->updated_at
                                                                ? 'btn-warning'
                                                                : ($company->status == 1
                                                                    ? 'btn-success'
                                                                    : 'btn-danger');
                                                    @endphp
                                                    <button class="btn btn-sm {{ $btn_class }}"
                                                        id="change_status_{{ $company->id }}"
                                                        onclick="changeStatus('{{ $company->id }}','{{ $company->status }}');">{{ $btn_text }}</button>
                                                </td>
                                                <td>
                                                    <button onclick="location.href='/company/edit/{{ $company->id }}';"
                                                        class="btn btn-sm btn-warning me-2"><i class="far fa-edit me-1"></i>
                                                        Edit</button>
                                                    <button onclick="destroy('{{ $company->id }}');"
                                                        class="btn btn-sm btn-danger me-2"><i
                                                            class="far fa-trash-alt me-1"></i>Delete</button>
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
@endsection
@section('script')
    <script>
        function add() {
            $.ajax({
                url: "/supplier/create",
                success: function(data) {
                    $('#lg_modal_content').html(data);
                    $('#lg_modal').modal('show');
                }
            })
        }

        function edit(id) {
            $.ajax({
                url: '/supplier/edit/' + id,
                success: function(data) {
                    $('#lg_modal_content').html(data);
                    $('#lg_modal').modal('show');
                }
            })
        }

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
                        url: "/company/delete",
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
                url: '/supplier/change-status/' + id,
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
    </script>
@endsection
