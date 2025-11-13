@extends('admin.layouts.main')
@section('content')
    <div class="main-content app-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-xl-12">
                    <div class="card custom-card">
                        <div class="card-header justify-content-between">
                            <div class="card-title">
                                Agency
                            </div>
                            <div class="d-flex flex-wrap gap-1 project-list-main">
                                <a href="{{ Route('agency-create') }}" class="btn btn-primary me-2"><i
                                        class="ri-add-line me-1 fw-medium align-middle"></i>Add Agency</a>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="datatable-basic" class="table table-bordered text-nowrap w-100">
                                    <thead>
                                        <tr>
                                            <th>No.</th>
                                            <th>Username</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Status</th>
                                            <th class="text-end">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($subagents ?? '' as $index => $subagent)
                                       
                                            <tr>
                                                <td>{{ $index + 1 }}  </td>
                                                <td>{{ $subagent->username }}</td>
                                                <td>{{ $subagent->first_name . $subagent->last_name }}</td>
                                                <td>{{ $subagent->email }}</td>
                                                <td>
                                                    @php
                                                        $btn_text =
                                                            $subagent->created_at == $subagent->updated_at
                                                                ? 'Pending'
                                                                : ($subagent->status == 1
                                                                    ? 'Active'
                                                                    : 'Inactive');
                                                        $btn_class =
                                                            $subagent->created_at == $subagent->updated_at
                                                                ? 'btn-warning'
                                                                : ($subagent->status == 1
                                                                      ? 'btn-success'
                                                                    : 'btn-danger');
                                                    @endphp
                                                    <button class="btn btn-sm {{ $btn_class }}"
                                                        id="change_status_{{ $subagent->id }}"
                                                        onclick="changeStatus('{{ $subagent->id }}','{{ $subagent->status }}');">{{ $btn_text }}</button>
                                                </td>
                                                <td>
                                                    <a href="/agency/edit/{{ $subagent->id }}"
                                                        class="btn btn-sm btn-warning me-2"><i class="far fa-edit me-1"></i>
                                                        Edit</a>
                                                    <a href="javascript:void(0);" onclick="destroy('{{ $subagent->id }}');"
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
                        url: "/agency/delete",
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
                url: '/agent/change-subagent-status/' + id,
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
