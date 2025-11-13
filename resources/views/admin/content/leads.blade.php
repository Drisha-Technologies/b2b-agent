@extends('admin.layouts.main')
@section('content')



<div class="main-content app-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-xl-12">
                <div class="card custom-card">
                    <div class="card-header">
                        <div class="card-title">
                            Leads
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="datatable-basic" class="table table-bordered text-nowrap w-100">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                        <th>Courses</th>
                                        <th>State</th>
                                        <th>Created On</th>

                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($leads as $lead)

                                    <tr>
                                        <td>{{$lead->name}}</td>
                                        <td>{{$lead->email}}</td>
                                        <td>{{$lead->contact}}</td>
                                        <td>{{$lead->course}}</td>
                                        <td>{{$lead->state}}</td>
                                        <td>{{$lead->created_at}}</td>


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