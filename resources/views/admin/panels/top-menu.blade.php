@php

$agent = App\Models\Agent::where('id', Auth::user()->id)->first();

$company = App\Models\Companies::where('id', $agent->company_id)->first();



@endphp


<header class="app-header sticky" id="header">

	<!-- Start::main-header-container -->
	<div class="main-header-container container-fluid">

		<!-- Start::header-content-left -->
		<div class="header-content-left">

			<!-- Start::header-element -->
			<div class="header-element ">
				<a aria-label="Hide Sidebar p-2" class="sidemenu-toggle header-link animated-arrow hor-toggle horizontal-navtoggle" data-bs-toggle="sidebar" href="javascript:void(0);"><span></span></a>
			</div>
			<!-- End::header-element -->
 

		</div>
		<!-- End::header-content-left -->

		<!-- Start::header-content-right -->
		<ul class="header-content-right">
			<li class="header-element ">
					Available Credit limit : {{$agent->credit_limit ?? 0}}
			</li>
			<li class="header-element ">
				</li>

			<!-- Start::header-element -->
			<li class="header-element dropdown">
				<!-- Start::header-link|dropdown-toggle -->
				<a href="javascript:void(0);" class="header-link dropdown-toggle" id="mainHeaderProfile" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
					<div class="d-flex align-items-center">
						<div class="me-xl-2 me-0">
							<img src="/admin-assets/images/faces/15.jpg" alt="img" class="avatar avatar-sm avatar-rounded">
						</div>
						<div class="d-xl-block d-none lh-1">
							<span class="fw-medium lh-1">{{Auth::User()->username}}</span>
						</div>
					</div>
				</a>
				<!-- End::header-link|dropdown-toggle -->
				<ul class="main-header-dropdown dropdown-menu pt-0 overflow-hidden header-profile-dropdown dropdown-menu-end" aria-labelledby="mainHeaderProfile">
					<li><a class="dropdown-item d-flex align-items-center" href="/logout"><i class="ti ti-logout me-2 fs-18 text-warning"></i>Log Out</a></li>
				</ul>
			</li>
			<!-- End::header-element -->


		</ul>
		<!-- End::header-content-right -->

	</div>
	<!-- End::main-header-container -->

</header>