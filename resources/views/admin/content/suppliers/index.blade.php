@extends('admin.layouts.main')
@section('content')
    <div class="main-content app-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-xl-12">
                    <div class="card custom-card">
                        <div class="card-header justify-content-between">
                            <div class="card-title">
                                Suppliers
                            </div>
                            <div class="d-flex flex-wrap gap-1 project-list-main">
                                <button onclick="add();" class="btn btn-primary me-2"><i
                                        class="ri-add-line me-1 fw-medium align-middle"></i>New Supplier</button>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="datatable-basic" class="table table-bordered text-nowrap w-100">
                                    <thead>
                                        <tr>
                                            <th>Supplier Code</th>
                                            <th>Supplier Name</th>
                                            <th>Adderss</th>
                                            <th>Phone</th>
                                            <th>Balance</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($suppliers as $supplier)
                                            <tr>
                                                <td>{{ $supplier->code }}</td>
                                                <td>{{ $supplier->first_name }}</td>
                                                <td>{{ $supplier->address }}</td>
                                                <td>{{ $supplier->phone }}</td>
                                                <td>{{ $supplier->balance }}</td>
                                                <td>
                                                    @php
                                                        $btn_text =
                                                            $supplier->created_at == $supplier->updated_at
                                                                ? 'Pending'
                                                                : ($supplier->status == 1
                                                                    ? 'Active'
                                                                    : 'Inactive');
                                                        $btn_class =
                                                            $supplier->created_at == $supplier->updated_at
                                                                ? 'btn-warning'
                                                                : ($supplier->status == 1
                                                                    ? 'btn-success'
                                                                    : 'btn-danger');
                                                    @endphp
                                                    <button class="btn btn-sm {{ $btn_class }}"
                                                        id="change_status_{{ $supplier->id }}"
                                                        onclick="changeStatus('{{ $supplier->id }}','{{ $supplier->status }}');">{{ $btn_text }}</button>
                                                </td>
                                                <td>
                                                    <button onclick="edit('{{ $supplier->id }}');"
                                                        class="btn btn-sm btn-warning me-2"><i class="far fa-edit me-1"></i>
                                                        Edit</button>
                                                    <button onclick="destroy('{{ $supplier->id }}');"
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
                        url: "/supplier/delete",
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
