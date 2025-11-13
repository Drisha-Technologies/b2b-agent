@extends('admin.layouts.main')
@section('content')

<div class="main-content app-content">
	<div class="container-fluid">
		<div class="d-flex align-items-center justify-content-between my-4 page-header-breadcrumb flex-wrap gap-2">
			<div>
				<p class="fw-medium fs-20 mb-0">Hello there, {{$details->first_name}}</p>
				<p class="fs-13 text-muted mb-0">Let's make today a productive one!</p>
			</div>

		</div>

		<div class="row">
			<div class="col-xxl-3 col-xl-3 col-lg-6 col-md-6 col-sm-6 col-12">
				<div class="card custom-card">
					<div class="card-body p-4">
						<div class="d-flex align-items-start justify-content-between">
							<div>
								<div>
									<span class="d-block mb-2 ">Sub Agents</span>
									<h5 class="mb-4 fs-4">5</h5>
								</div>
								<a href="/agent/subagents" class="btn btn-link px-0">See All Sub Agents</a>
							</div>
							<div>
								<div class="main-card-icon primary">
									<div class="avatar avatar-lg bg-primary-transparent border border-primary border-opacity-10">
										<i class="ri-wallet-fill display-6"></i>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="col-xxl-3 col-xl-3 col-lg-6 col-md-6 col-sm-6 col-12">
				<div class="card custom-card main-card">
					<div class="card-body p-4">
						<div class="d-flex align-items-start justify-content-between">
							<div>
								<div>
									<span class="d-block mb-2">Bookings</span>
									<h5 class="mb-4 fs-4">10</h5>
								</div>
								<a href="/admin/university" class="btn btn-link px-0">See All Bookings</a>
							</div>
							<div>
								<div class="main-card-icon secondary">
									<div class="avatar avatar-lg bg-secondary-transparent border border-secondary border-opacity-10">
										<i class="ri-school-fill display-6"></i>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="col-xxl-3 col-xl-3 col-lg-6 col-md-6 col-sm-6 col-12">
				<div class="card custom-card main-card">
					<div class="card-body p-4">
						<div class="d-flex align-items-start justify-content-between">
							<div>
								<div>
									<span class="d-block mb-2">Flights</span>
									{{-- <h5 class="mb-4 fs-4">{{$coursecount}}</h5> --}}
								</div>
								<a href="/admin/courses" class="btn btn-link px-0">See All Flights</a>
							</div>
							<div>
								<div class="main-card-icon success">
									<div class="avatar avatar-lg bg-success-transparent border border-success border-opacity-10">
										<i class="ri-book-fill display-6"></i>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="col-xxl-3 col-xl-3 col-lg-6 col-md-6 col-sm-6 col-12">
				<div class="card custom-card main-card">
					<div class="card-body p-4">
						<div class="d-flex align-items-start justify-content-between">
							<div>
								<div>
									<span class="d-block mb-2">Credit</span>
									{{-- <h5 class="mb-4 fs-4">{{$blogcount}}</h5> --}}
								</div>
								<a href="/admin/blog" class="btn btn-link px-0">Manage Credit</a>
							</div>
							<div>
								<div class="main-card-icon orange">
									<div class="avatar avatar-lg bg-orange-transparent border border-orange border-opacity-10">
										<i class="ri-blogger-fill display-6"></i>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>



{{-- 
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
		</div> --}}
	</div>
</div>
<div id="responsive-overlay"></div>
<!-- Scroll To Top -->


@endsection