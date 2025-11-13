@extends('admin.layouts.main')
@section('content')
    <div class="main-content app-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-xl-12">
                    <div class="card custom-card">
                        <div class="card-header justify-content-between align-items-center">
                            <div class="card-title">
                                Employees </div>
                                <span class="fw-semibold text-success">Default password: Employee Phone Number</span>
                            <div class="d-flex flex-wrap gap-1 project-list-main">
                                <a href="{{ Route('employee-create') }}" class="btn btn-primary me-2"><i
                                        class="ri-add-line me-1 fw-medium align-middle"></i>Add Employee</a>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="datatable-basic" class="table table-bordered text-nowrap w-100">
                                    <thead>
                                        <tr>
                                            <th>No.</th>
                                            <th>Photo</th>
                                            <th>Username</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Phone</th>
                                            <th>Status</th>
                                            <th class="text-end">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($employees ?? '' as $index => $emp)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td><img src="/{{ $emp->photo }}" style="max-width:100px;"
                                                        class="rounded img-fluid" alt=""></td>
                                                <td>{{ $emp->username }}</td>
                                                <td>{{ $emp->name }}</td>
                                                <td>{{ $emp->email }}</td>
                                                <td>{{ $emp->phone }}</td>
                                                <td>
                                                    @php
                                                        $btn_text =
                                                            $emp->created_at == $emp->updated_at
                                                                ? 'Pending'
                                                                : ($emp->status == 1
                                                                    ? 'Active'
                                                                    : 'Inactive');
                                                        $btn_class =
                                                            $emp->created_at == $emp->updated_at
                                                                ? 'btn-warning'
                                                                : ($emp->status == 1
                                                                    ? 'btn-success'
                                                                    : 'btn-danger');
                                                    @endphp
                                                    <button class="btn btn-sm {{ $btn_class }}"
                                                        id="change_status_{{ $emp->id }}"
                                                        onclick="changeStatus('{{ $emp->id }}','{{ $emp->status }}');">{{ $btn_text }}</button>
                                                </td>
                                                <td>
                                                    <a href="/agent/employee/edit/{{ $emp->id }}"
                                                        class="btn btn-sm btn-warning me-2"><i class="far fa-edit me-1"></i>
                                                        Edit</a>
                                                    <a href="javascript:void(0);" onclick="destroy('{{ $emp->id }}');"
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
                        url: "/agent/employee/delete",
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
                url: '/agent/employee/change-status/' + id,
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
