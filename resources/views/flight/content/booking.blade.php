@extends('flight.layouts.main')
@section('title', 'Landing Agent Signup')
@section('keywords')
@section('description')
@section('styles')
@endsection
@section('schema')
@endsection
@section('content')
    <section class="section myBookings pt-5 min-vh-100" style="background-color: #f1f1f1;">
        <div class="container mt-5 pt-5 mb-5">
            <div class="myBookings_inner">
                <div class="">
                    <h5 class="card-title mb-4">My Bookings</h5>
                </div>
                <!-- <div class="col-lg-3 col-md-4">
                    <div class="card border-0">
                        <div class="card-body">
                            <ul class="list-unstyled pp_menu">
                                <li class="menu_for_p">
                                    <a href="#" class="menu_for_p_item p-2 py-2 rounded-1 d-flex justify-content-between ali">
                                        My Profile
                                    </a>
                                </li>
                                <li class="menu_for_p">
                                    <a href="#" class="menu_for_p_item p-2 py-2 rounded-1 d-block">
                                        My Bookings
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div> -->
                <div class="">
                    <div class="card border-0 mb-3">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="fs-5">Filters</span>
                                <a href="#" class="clear_all_link">Clear All</a>
                            </div>
                            <form class="" method="">
                                <div class="category_filter">

                                    <div class="row">
                                        <div class="col-md-6">

                                            <div class="form-group">
                                                <label class="form-label d-block mb-2 text-muted">Category</label>
                                                <button class="btn form_toggle_c w-50" type="button"
                                                    data-bs-toggle="dropdown" aria-expanded="false">Category <i
                                                        class="bx bxs-chevron-down chev_d"></i></button>
                                                <ul class="dropdown-menu">
                                                    <li><a class="dropdown-item" href="#">Option 1</a></li>
                                                    <li><a class="dropdown-item" href="#">Option 2</a></li>
                                                    <li><a class="dropdown-item" href="#">Option 3</a></li>
                                                    <li>
                                                        <hr class="dropdown-divider">
                                                    </li>
                                                    <li><a class="dropdown-item" href="#">Option 4</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label d-block mb-2 text-muted">&nbsp;</label>
                                            <div class="input-group position-relative">
                                                <button class="btn form_toggle_c rounded-start" type="button"
                                                    data-bs-toggle="dropdown" aria-expanded="false">Dropdown <i
                                                        class="bx bxs-chevron-down chev_d"></i></button>
                                                <ul class="dropdown-menu">
                                                    <li><a class="dropdown-item" href="#">Option 1</a></li>
                                                    <li><a class="dropdown-item" href="#">Option 2</a></li>
                                                    <li><a class="dropdown-item" href="#">Option 3</a></li>
                                                    <li>
                                                        <hr class="dropdown-divider">
                                                    </li>
                                                    <li><a class="dropdown-item" href="#">Option 4</a></li>
                                                </ul>
                                                <input type="text" class="form-control custom_search rounded-end"
                                                    aria-label="" placeholder="Search By PNR Number">
                                                <i class='bx bx-search pos_seach'></i>
                                            </div>

                                            <script>
                                                document.querySelectorAll('.dropdown-item').forEach(item => {
                                                    item.addEventListener('click', event => {
                                                        const selectedText = event.target.textContent;
                                                        const button = event.target.closest('.dropdown-menu').previousElementSibling;
                                                        button.innerHTML = selectedText + ' <i class="bx bxs-chevron-down chev_d"></i>';
                                                    });
                                                });
                                            </script>
                                        </div>
                                        <div class="col-12 mt-3">
                                            <div class="row filter_auto_col">
                                                <div class="col">

                                                    <div class="form-group">
                                                        <label class="form-label d-block mb-2 text-muted">Status</label>
                                                        <button class="btn form_toggle_c w-100" type="button"
                                                            data-bs-toggle="dropdown" aria-expanded="false">Booking Status
                                                            <i class="bx bxs-chevron-down chev_d"></i></button>
                                                        <ul class="dropdown-menu">
                                                            <li><a class="dropdown-item" href="#">Option 1</a></li>
                                                            <li><a class="dropdown-item" href="#">Option 2</a></li>
                                                            <li><a class="dropdown-item" href="#">Option 3</a></li>
                                                            <li>
                                                                <hr class="dropdown-divider">
                                                            </li>
                                                            <li><a class="dropdown-item" href="#">Option 4</a></li>
                                                        </ul>
                                                    </div>
                                                </div>
                                                <div class="col form-group date_flat_picker">
                                                    <div class="form-group_inner">
                                                        <label class="form-label d-block mb-2 text-muted">Trip Date
                                                            Start</label>
                                                        <div class="date_flat_picker position-relative">
                                                            <input class="flatpickr form-control" type="text"
                                                                name="calendar" placeholder="Select Date">
                                                            <i class='bx bx-calendar'></i>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col form-group">
                                                    <div class="form-group_inner">
                                                        <label class="form-label d-block mb-2 text-muted">Trip Date
                                                            End</label>
                                                        <div class="date_flat_picker position-relative">
                                                            <input class="flatpickr form-control" type="text"
                                                                name="calendar" placeholder="Select Date">
                                                            <i class='bx bx-calendar'></i>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col">
                                                    <div class="form-group_inner">
                                                        <label class="form-label d-block mb-2 text-muted">Booking Date
                                                            Start</label>
                                                        <div class="date_flat_picker position-relative">
                                                            <input class="flatpickr form-control" type="text"
                                                                name="calendar" placeholder="Select Date">
                                                            <i class='bx bx-calendar'></i>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col">
                                                    <div class="form-group_inner">
                                                        <label class="form-label d-block mb-2 text-muted">Booking Date
                                                            End</label>
                                                        <div class="date_flat_picker position-relative">
                                                            <input class="flatpickr form-control" type="text"
                                                                name="calendar" placeholder="Select Date">
                                                            <i class='bx bx-calendar'></i>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    </div>

                                </div>
                            </form>

                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="card-title">Recent Bookings</h5>
                        <a href="#" class="d_csv d-flex align-items-center d-block fs-6">
                            <i class='bx bxs-download me-2'></i>
                            <span class="">Download CSV</span>
                        </a>
                    </div>
                    <div class="table-responsive">
                        <table class="table recent_bookings_table align-middle bdr">
                            <thead class="">
                                <tr>
                                    <th scope="col">Booking Code</th>
                                    <th scope="col">Lead Pax Name</th>
                                    <th scope="col">Date of Travel</th>
                                    <th scope="col">Destination</th>
                                    <th scope="col">Booking Status</th>
                                    <th scope="col">Amount</th>
                                    <th scope="col">Download</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white">
                                <tr>
                                    <td>B2B TKA00</td>
                                    <td>Mr. John Doe</td>
                                    <td>26-05-2024</td>
                                    <td>DEL-IXC
                                        <small class="d-block">Flight</small>
                                    </td>
                                    <td><span class="text-success">Confirmed</span></td>
                                    <td>£500</td>
                                    <td><a href="#" class="fs-3 d-block text-center"><i
                                                class='bx bxs-download'></i></a></td>
                                </tr>
                                <tr>
                                    <td>B2B TKA00</td>
                                    <td>Mr. John Doe</td>
                                    <td>26-05-2024</td>
                                    <td>DEL-IXC
                                        <small class="d-block">Flight</small>
                                    </td>
                                    <td><span class="text-success">Confirmed</span></td>
                                    <td>£500</td>
                                    <td class="text-center"><a href="#" class="btn btn-primary btn-sm">Voucher</a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>B2B TKA00</td>
                                    <td>Mr. John Doe</td>
                                    <td>26-05-2024</td>
                                    <td>DEL-IXC
                                        <small class="d-block">Flight</small>
                                    </td>
                                    <td><span class="text-success">Confirmed</span></td>
                                    <td>£500</td>
                                    <td><a href="#" class="fs-3 d-block text-center"><i
                                                class='bx bxs-download'></i></a></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
@section('scripts')

@endsection
