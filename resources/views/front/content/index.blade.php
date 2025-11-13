@extends('front.layouts.main')
@section('title', 'Landing Page')
@section('keywords')
@section('description')
@section('styles')
    <style>
        .header-left-list a {
            font-size: 18px;
            color: #fff !important;
        }

        .bg-light-success {
            background-color: #d4eee3 !important;
        }

        .bg-light-purple {
            background-color: #e3e3ff !important;
        }

        .bg-light-danger {
            background-color: #ffe2e0 !important;
        }

        .bg-light-warning {
            background-color: #fff3cd !important;
        }

        .landing-page {
            z-index: -1;
        }

        .landing-page .shm-top-slider {
            height: 695px;
            position: relative;
        }

        .landing-page .shm-top-slider img {
            height: 695px;
            width: 100%;
        }
    </style>
@endsection
@section('schema')
@endsection
@section('content')
    <div class="landing-page w-100 float-start position-relative">
        <section class="main-banner-top w-100 float-start position-relative">
            <div class="shm-top-slider w-100 float-start position-relative">
                <div>
                    <img src="https://live.themewild.com/travelox/assets/img/slider/slider-1.jpg" alt="Image 1">
                </div>
            </div>
            <div class="top-abs-banner image-cover hero-header" style="background:url()no-repeat; background-size: cover;"
                data-overlay="5">
                <div class="container-md h-100 position-relative">
                    <div class="row justify-content-center align-items-center h-100 position-relative">
                        <div class="col-xl-12 col-xxl-9 col-lg-12 col-md-12 col-sm-12 position-relative">
                            <div class="w-100 float-start home-search-box home_search_box_area">
                                <div class="position-relative text-center mb-5 hero_content">
                                    <h1>B2B TRAVEL PORTAL DEVELOPMENT</h1>
                                    <p class="fs-5 fw-light text-white">
                                        Online is World largest B2B ravel portal, enabling our partners to serve their
                                        customers efficiently, with the right pricing and inventory
                                    </p>
                                </div>
                                <!-- Desktop Search Box -->

                            </div>
                        </div>
                    </div>
                </div>

                <div class="search-bar">

                    <div class="container-lg h-100">
                        <div class="inner">
                            <ul class="nav nav-pills mb-3 justify-content-center search_boxOP" id="pills-tab"
                                role="tablist">
                                <li class="nav-item " role="presentation">
                                    <button class="nav-link active d-md-flex align-items-center" id="pills-tab1-tab"
                                        data-bs-toggle="pill" data-bs-target="#pills-tab1" type="button" role="tab"
                                        aria-controls="pills-tab1" aria-selected="true">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24">
                                            <path
                                                d="M21 16v-2l-8-5V3.5c0-.83-.67-1.5-1.5-1.5S10 2.67 10 3.5V9l-8 5v2l8-2.5V19l-2 1.5V22l3.5-1 3.5 1v-1.5L13 19v-5.5l8 2.5z">
                                            </path>
                                            <path d="M0 0h24v24H0z" fill="none"></path>
                                        </svg>
                                        <span class="d-none d-md-block ms-2">Flights</span>
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link d-md-flex align-items-center " id="pills-tab2-tab"
                                        data-bs-toggle="pill" data-bs-target="#pills-tab2" type="button" role="tab"
                                        aria-controls="pills-tab2" aria-selected="false" tabindex="-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24">
                                            <path
                                                d="M21 16v-2l-8-5V3.5c0-.83-.67-1.5-1.5-1.5S10 2.67 10 3.5V9l-8 5v2l8-2.5V19l-2 1.5V22l3.5-1 3.5 1v-1.5L13 19v-5.5l8 2.5z">
                                            </path>
                                            <path d="M0 0h24v24H0z" fill="none"></path>
                                        </svg>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24">
                                            <path d="M0 0h24v24H0z" fill="none"></path>
                                            <path
                                                d="M7 13c1.66 0 3-1.34 3-3S8.66 7 7 7s-3 1.34-3 3 1.34 3 3 3zm12-6h-8v7H3V5H1v15h2v-3h18v3h2v-9c0-2.21-1.79-4-4-4z">
                                            </path>
                                        </svg>
                                        <span class="d-none d-md-block ms-2">Flight + Hotel</span>
                                    </button>
                                </li>


                                <li class="nav-item" role="presentation">
                                    <button class="nav-link d-md-flex align-items-center" id="pills-tab3-tab"
                                        data-bs-toggle="pill" data-bs-target="#pills-tab3" type="button" role="tab"
                                        aria-controls="pills-tab3" aria-selected="false" tabindex="-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24">
                                            <path d="M0 0h24v24H0z" fill="none"></path>
                                            <path
                                                d="M7 13c1.66 0 3-1.34 3-3S8.66 7 7 7s-3 1.34-3 3 1.34 3 3 3zm12-6h-8v7H3V5H1v15h2v-3h18v3h2v-9c0-2.21-1.79-4-4-4z">
                                            </path>
                                        </svg>
                                        <span class="d-none d-md-block ms-2">Hotels</span>
                                    </button>
                                </li>

                                <li class="nav-item" role="presentation">
                                    <button class="nav-link d-md-flex align-items-center" id="pills-tab4-tab"
                                        data-bs-toggle="pill" data-bs-target="#pills-tab4" type="button" role="tab"
                                        aria-controls="pills-tab4" aria-selected="false" tabindex="-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24">
                                            <path
                                                d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99zM6.5 16c-.83 0-1.5-.67-1.5-1.5S5.67 13 6.5 13s1.5.67 1.5 1.5S7.33 16 6.5 16zm11 0c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5zM5 11l1.5-4.5h11L19 11H5z">
                                            </path>
                                            <path d="M0 0h24v24H0z" fill="none"></path>
                                        </svg>
                                        <span class="d-none d-md-block ms-2">Car hire</span>
                                    </button>
                                </li>

                            </ul>

                            <div class="serchBox_mi" style="display:none;">

                                <div class="tab-content w-100 float-start pt-0" id="pills-tabContent">

                                    <div class="tab-pane fade show active" id="pills-tab1" role="tabpanel"
                                        aria-labelledby="pills-tab1-tab" tabindex="0">

                                        <div class="nf-ng-search--radio mb-1 d-flex align-items-center">
                                            <div class="nf-form-field d-flex justify-content-start">
                                                <label class="nf-form-radio-label">Return<input name="journeyType"
                                                        type="radio" class="nf-form-element" value="R"
                                                        checked=""><span></span></label><label
                                                    class="nf-form-radio-label">One-Way<input name="journeyType"
                                                        type="radio" class="nf-form-element"
                                                        value="O"><span></span></label><label
                                                    class="nf-form-radio-label">Multi-City<input name="journeyType"
                                                        type="radio" class="nf-form-element"
                                                        value="M"><span></span></label>
                                            </div>
                                            <div class="nf-check-bx">
                                                <label class="nf-form-radio-label">Direct flights only<input
                                                        type="checkbox" class="nf-form-element"><span></span></label>

                                            </div>
                                        </div>

                                        <div class="rounded-div">
                                            <div class="row g-3">

                                                <div class="col">
                                                    <div class="d-flex">
                                                        <i class="fa-solid fa-plane-departure icon"
                                                            aria-hidden="true"></i>

                                                        <div class="form-control form-control2">
                                                            <label>Flying from</label>
                                                            <input type="text" placeholder="Enter city or airport">
                                                            <span class="ex-icon"><i
                                                                    class="fa-solid fa-arrow-right-arrow-left"
                                                                    aria-hidden="true"></i></span>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col">
                                                    <div class="d-flex">
                                                        <i class="fa-solid fa-plane-arrival icon" aria-hidden="true"></i>

                                                        <div class="form-control form-control2">
                                                            <label>Flying To</label>
                                                            <input type="text" placeholder="Enter city or airport">
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col">
                                                    <div class="d-flex">
                                                        <i class="fa-solid fa-calendar-days icon" aria-hidden="true"></i>

                                                        <div class="form-control date date1">
                                                            <label>Departure Date</label>
                                                            <input type="text" class="date-calendar" name="datefilter"
                                                                value="30 Mar 2024">
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col">
                                                    <div class="d-flex">
                                                        <i class="fa-solid fa-calendar-days icon" aria-hidden="true"></i>

                                                        <div class="form-control date date1">
                                                            <label>Return Date</label>
                                                            <input type="text" class="date-calendar" name="datefilter"
                                                                value="30 Mar 2024">
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col">
                                                    <div class="d-flex">
                                                        <i class="fa-solid fa-users icon" aria-hidden="true"></i>

                                                        <div class="form-control form-control2 chevron-dropdown">
                                                            <label>Travellers & Class</label>
                                                            <input type="text" placeholder="1 Traveller"
                                                                class="travel_type">
                                                            <div class="hovermenu hovermenu_tranffer hovermenu1"
                                                                style="display: none;">

                                                                <div class="desktop_mh">
                                                                    <div class="others">
                                                                        <div class="">

                                                                            <div
                                                                                class="row justify-content-between align-items-center">
                                                                                <div class="col-12 mb-3">
                                                                                    <p class="mb-2 f-12 lh-1 ">
                                                                                        <span class="f-14"><b>Adults</b>
                                                                                            <span class="f-12">(16+
                                                                                                Years):</span> </span>
                                                                                    </p>
                                                                                    <div class="add_adults add_travlerC">
                                                                                        <button
                                                                                            class="minus btn btn-default btn-number"
                                                                                            data-target="adults">-</button>
                                                                                        <input type="text"
                                                                                            class="qty" id="adults"
                                                                                            value="1" readonly>
                                                                                        <button
                                                                                            class="plus btn btn-default btn-number"
                                                                                            data-target="adults">+</button>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-12 mb-3">
                                                                                    <p class="mb-2 f-12 lh-1">
                                                                                        <span
                                                                                            class="f-14"><b>Children</b>
                                                                                            <span class="f-12">(2-15
                                                                                                Years):</span>
                                                                                        </span>
                                                                                    </p>
                                                                                    <div class="add_adults add_travlerC">
                                                                                        <button
                                                                                            class="minus btn btn-default btn-number"
                                                                                            data-target="children">-</button>
                                                                                        <input type="text"
                                                                                            class="qty" id="children"
                                                                                            value="1" readonly>
                                                                                        <button
                                                                                            class="plus btn btn-default btn-number"
                                                                                            data-target="children">+</button>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-12 mb-3">
                                                                                    <p class="mb-2 f-12 lh-1">
                                                                                        <span class="f-14"><b>Infants</b>
                                                                                            <span class="f-12">(0-2
                                                                                                Years):</span>
                                                                                        </span>
                                                                                    </p>
                                                                                    <div class="add_adults add_travlerC">
                                                                                        <button
                                                                                            class="minus btn btn-default btn-number"
                                                                                            data-target="infants">-</button>
                                                                                        <input type="text"
                                                                                            class="qty" id="infants"
                                                                                            value="1" readonly>
                                                                                        <button
                                                                                            class="plus btn btn-default btn-number"
                                                                                            data-target="infants">+</button>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="others d-flex align-items-center pt-0"
                                                                        style="height:40px !important;">
                                                                        <a href="#" id="doneButton"
                                                                            class="ms-auto btn-style-one rounded-pill theme-btn btn-default fs-6 d-flex align-items-center justify-content-center px-4 w-100"
                                                                            style="height:40px !important;">
                                                                            Done
                                                                        </a>
                                                                    </div>

                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-auto">
                                                    <div class="searchbtn text-center">
                                                        <button type="submit" class="btn">Search</button>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>


                                    </div>

                                    <div class="tab-pane fade" id="pills-tab2" role="tabpanel"
                                        aria-labelledby="pills-tab2-tab" tabindex="0">
                                        <div class="nf-ng-search--radio mb-1 d-flex align-items-center">
                                            <div class="nf-check-bx">
                                                <label class="nf-form-radio-label">Direct flights only
                                                    <input type="checkbox" class="nf-form-element"><span></span>
                                                </label>

                                            </div>
                                        </div>

                                        <div class="rounded-div">
                                            <div class="row g-3 ">

                                                <div class="col">
                                                    <div class="d-flex">
                                                        <i class="fa-solid fa-plane-departure icon"></i>

                                                        <div class="form-control form-control2">
                                                            <label>Flying from</label>
                                                            <input type="text" placeholder="Enter city or airport">
                                                            <span class="ex-icon"><i
                                                                    class="fa-solid fa-arrow-right-arrow-left"
                                                                    aria-hidden="true"></i></span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col">
                                                    <div class="d-flex">
                                                        <i class="fa-solid fa-plane-arrival icon"></i>

                                                        <div class="form-control form-control2">
                                                            <label>Flying To</label>
                                                            <input type="text" placeholder="Enter city or airport">
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col">
                                                    <div class="d-flex">
                                                        <i class="fa-solid fa-calendar-days icon" aria-hidden="true"></i>

                                                        <div class="form-control date date1">
                                                            <label>Departure Date</label>
                                                            <input type="text" class="date-calendar" name="datefilter"
                                                                value="30 Mar 2024">
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col">
                                                    <div class="d-flex">
                                                        <i class="fa-solid fa-calendar-days icon" aria-hidden="true"></i>

                                                        <div class="form-control date date1">
                                                            <label>Return Date</label>
                                                            <input type="text" class="date-calendar" name="datefilter"
                                                                value="30 Mar 2024">
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col traveller-info">
                                                    <div class="d-flex">
                                                        <i class="fa-solid fa-users icon"></i>

                                                        <div class="form-control form-control2 travelerinfo collapsed chevron-dropdown"
                                                            data-bs-toggle="collapse" data-bs-target="#traveller-info"
                                                            aria-expanded="false" aria-controls="traveller-info">
                                                            <label>Passengers</label>
                                                            <p class="blackText">
                                                                <span class=" latoBlack">1 </span>
                                                                <span>Room</span>
                                                                <span class=" latoBlack">2 </span>
                                                                <span>Adults</span>
                                                            </p>

                                                        </div>
                                                    </div>
                                                    <div id="traveller-info" class="dropdown-menu" style="">
                                                        <span class="chevron"></span>
                                                        <h3 class="">Room 1</h3>
                                                        <div>
                                                            <div
                                                                class="d-flex justify-content-between align-items-center mb-4">
                                                                <div>
                                                                    <label>Adults (16 )</label>
                                                                </div>
                                                                <div class="range add_adults add_travlerC">
                                                                    <button class="minus"
                                                                        data-target="FHroomadults">-</button>
                                                                    <input type="text" class="qty"
                                                                        id="FHroomadults" value="1" readonly="">
                                                                    <button class="plus"
                                                                        data-target="FHroomadults">+</button>
                                                                </div>
                                                            </div>
                                                            <div
                                                                class="d-flex justify-content-between align-items-center mb-4">
                                                                <div>
                                                                    <label>Children (0-15)</label>
                                                                    <!-- <span class="child-ages">Ages 0 to 17</span> -->
                                                                </div>
                                                                <div class="range add_adults add_travlerC">
                                                                    <button class="minus"
                                                                        data-target="FHroomchildren">-</button>
                                                                    <input type="text" class="qty"
                                                                        id="FHroomchildren" value="1"
                                                                        readonly="">
                                                                    <button class="plus"
                                                                        data-target="FHroomchildren">+</button>
                                                                </div>
                                                            </div>

                                                        </div>

                                                        <div class="d-flex align-items-center mb-3 bg-warning p-2 rounded-1"
                                                            role="button">
                                                            <i class="fa-sharp fa-solid fa-circle-plus me-2"
                                                                aria-hidden="true"></i>
                                                            <span>Add a room</span>
                                                        </div>

                                                        <div class="form-control form-control-select p-0">
                                                            <select>
                                                                <option>All Classes</option>
                                                                <option>Economy</option>
                                                                <option>Business</option>
                                                                <option>First class</option>
                                                                <option>Premium economy</option>
                                                            </select>

                                                        </div>

                                                        <div class="w-100 float-start">
                                                            <hr class="w-100 float-start">
                                                        </div>

                                                        <div class="form-check form-check-inline">
                                                            <div
                                                                class="nf-ng-search--radio mb-1 d-flex align-items-center">
                                                                <div class="nf-check-bx">
                                                                    <label class="nf-form-radio-label">Direct only?
                                                                        <input type="checkbox"
                                                                            class="nf-form-element"><span></span>
                                                                    </label>

                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="w-100 float-start">
                                                            <button type="button" class="btn w-100 mt-0">Done</button>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-auto">
                                                    <div class="searchbtn text-center">
                                                        <button type="submit" class="btn">Search</button>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>

                                    </div>

                                    <div class="tab-pane fade" id="pills-tab3" role="tabpanel"
                                        aria-labelledby="pills-tab3-tab" tabindex="0">

                                        <div class="rounded-div">
                                            <div class="row g-3">

                                                <div class="col">
                                                    <div class="d-flex">
                                                        <i class="fa-solid fa-location-dot icon"></i>

                                                        <div class="form-control form-control2">
                                                            <label>City or Location</label>
                                                            <input type="text" placeholder="Goa">
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col">
                                                    <div class="d-flex">
                                                        <i class="fa-solid fa-calendar-days icon" aria-hidden="true"></i>

                                                        <div class="form-control date date1">
                                                            <label>Check In</label>
                                                            <input type="text" class="date-calendar" name="datefilter"
                                                                value="30 Mar 2024">
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col">
                                                    <div class="d-flex">
                                                        <i class="fa-solid fa-calendar-days icon" aria-hidden="true"></i>

                                                        <div class="form-control date date1">
                                                            <label>Check Out</label>
                                                            <input type="text" class="date-calendar" name="datefilter"
                                                                value="30 Mar 2024">
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col traveller-info">
                                                    <div class="d-flex">
                                                        <i class="fa-solid fa-users icon" aria-hidden="true"></i>

                                                        <div class="form-control form-control2 travelerinfo collapsed chevron-dropdown"
                                                            data-bs-toggle="collapse"
                                                            data-bs-target="#hotel-traveller-info" aria-expanded="false"
                                                            aria-controls="hotel-traveller-info">
                                                            <label>Rooms & Guests</label>
                                                            <p class="blackText">
                                                                <span class=" latoBlack">1 </span>
                                                                <span>Room</span>
                                                                <span class=" latoBlack">2 </span>
                                                                <span>Adults</span>
                                                            </p>

                                                        </div>
                                                    </div>
                                                    <div id="hotel-traveller-info" class="dropdown-menu collapse"
                                                        style="">
                                                        <span class="chevron"></span>
                                                        <h3 class="">Room 1</h3>
                                                        <div>
                                                            <div
                                                                class="d-flex justify-content-between align-items-center mb-4">
                                                                <div>
                                                                    <label>Adults (16 )</label>
                                                                </div>
                                                                <div class="range add_adults add_travlerC">
                                                                    <button class="minus"
                                                                        data-target="roomadults">-</button>
                                                                    <input type="text" class="qty" id="roomadults"
                                                                        value="1" readonly="">
                                                                    <button class="plus"
                                                                        data-target="roomadults">+</button>
                                                                </div>
                                                            </div>
                                                            <div
                                                                class="d-flex justify-content-between align-items-center mb-4">
                                                                <div>
                                                                    <label>Children (0-15)</label>
                                                                    <!-- <span class="child-ages">Ages 0 to 17</span> -->
                                                                </div>
                                                                <div class="range add_adults add_travlerC">
                                                                    <button class="minus"
                                                                        data-target="roomchildren">-</button>
                                                                    <input type="text" class="qty"
                                                                        id="roomchildren" value="1" readonly="">
                                                                    <button class="plus"
                                                                        data-target="roomchildren">+</button>
                                                                </div>
                                                            </div>

                                                        </div>

                                                        <div class="d-flex align-items-center mb-3 bg-warning p-2 rounded-1"
                                                            role="button">
                                                            <i class="fa-sharp fa-solid fa-circle-plus me-2"
                                                                aria-hidden="true"></i>
                                                            <span>Add a room</span>
                                                        </div>

                                                        <div class="w-100 float-start">
                                                            <button type="button" class="btn w-100 mt-0">Done</button>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col traveller-info">
                                                    <div class="d-flex">
                                                        <i class="fa-solid fa-sterling-sign icon"></i>

                                                        <div class="form-control form-control2 travelerinfo collapsed chevron-dropdown"
                                                            data-bs-toggle="collapse" data-bs-target="#pricepernight"
                                                            aria-expanded="false" aria-controls="pricepernight">
                                                            <label>Price Per Night</label>
                                                            <p class="blackText">
                                                                <span class="">GBP0-GBP1500,...</span>
                                                            </p>

                                                        </div>
                                                    </div>
                                                    <div id="pricepernight" class="dropdown-menu w-100 collapse"
                                                        style="">
                                                        <ul class="ppn__list list-unstyled lh-lg m-0">
                                                            <li class="ppn__list--item" role="button">GBP0-GBP1500</li>
                                                            <li class="ppn__list--item" role="button">GBP1500-GBP2500
                                                            </li>
                                                            <li class="ppn__list--item" role="button">GBP2500-GBP5000
                                                            </li>
                                                            <li class="ppn__list--item" role="button">GBP5000+</li>
                                                        </ul>
                                                    </div>
                                                </div>

                                                <div class="col-auto">
                                                    <div class="searchbtn text-center">
                                                        <button type="submit" class="btn">Search</button>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>

                                    </div>

                                    <div class="tab-pane fade" id="pills-tab4" role="tabpanel"
                                        aria-labelledby="pills-tab4-tab" tabindex="0">

                                        <div class="rounded-div">
                                            <div class="row g-3">

                                                <div class="col">
                                                    <div class="d-flex">
                                                        <i class="fa-solid fa-location-dot icon"></i>

                                                        <div class="form-control form-control2">
                                                            <label>Pick-up Location</label>
                                                            <input type="text" placeholder="Goa">
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col">
                                                    <div class="d-flex">
                                                        <i class="fa-solid fa-location-dot icon"></i>

                                                        <div class="form-control form-control2">
                                                            <label>Drop-off location</label>
                                                            <input type="text" placeholder="Goa">
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col">
                                                    <div class="d-flex">
                                                        <i class="fa-solid fa-calendar-days icon"></i>

                                                        <div class="form-control date date1">
                                                            <label>Departure</label>
                                                            <input type="text" class="date-calendar" name="datefilter"
                                                                value="30 Mar 2024">
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col">
                                                    <div class="d-flex">
                                                        <i class="fa-solid fa-calendar-days icon"></i>
                                                        <div class="form-control date date1">
                                                            <label>Return</label>
                                                            <input type="text" class="date-calendar" name="datefilter"
                                                                value="30 Mar 2024">
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col">
                                                    <div class="d-flex">
                                                        <i class="fa-solid fa-user icon"></i>

                                                        <div class="form-control form-control2">
                                                            <label>Driver's age</label>
                                                            <input type="text" placeholder="30">
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="traveller-info col">
                                                    <div class="d-flex">
                                                        <i class="fa-solid fa-clock icon"></i>

                                                        <div class="form-control form-control2 travelerinfo collapsed chevron-dropdown"
                                                            data-bs-toggle="collapse" data-bs-target="#pickuptime"
                                                            aria-expanded="false" aria-controls="pickuptime">
                                                            <label>Pickup Time</label>
                                                            <p class="blackText">
                                                                <span class="latoBlack">10:00</span>
                                                                <span>AM</span>
                                                            </p>
                                                        </div>
                                                    </div>
                                                    <div id="pickuptime" class="dropdown-menu collapse" style="">
                                                        <div class="d-flex justify-content-between">
                                                            <div class="d-flex">
                                                                <div class="bottomBorder">
                                                                    <div class="selectedItemHighlight">10</div>
                                                                </div>
                                                                <div>:</div>
                                                                <div class="">
                                                                    <div class="">00</div>
                                                                </div>
                                                                <div class="">
                                                                    <div class="">AM</div>
                                                                </div>
                                                            </div>
                                                            <div class="applyBtn">
                                                                <span class="applyBtnText text-center d-block">APPLY</span>
                                                            </div>
                                                        </div>
                                                        <div class="makeFlex row d-flex">
                                                            <ul class="newTimeSlotHrUl">
                                                                <li data-cy="HrSlots_81" class="hrSlotItemParent "><span
                                                                        class="hrSlotItemChild ">12 Hr</span></li>
                                                                <li data-cy="HrSlots_81" class="hrSlotItemParent "><span
                                                                        class="hrSlotItemChild ">01 Hr</span></li>
                                                                <li data-cy="HrSlots_81" class="hrSlotItemParent "><span
                                                                        class="hrSlotItemChild ">02 Hr</span></li>
                                                                <li data-cy="HrSlots_81" class="hrSlotItemParent "><span
                                                                        class="hrSlotItemChild ">03 Hr</span></li>
                                                                <li data-cy="HrSlots_81" class="hrSlotItemParent "><span
                                                                        class="hrSlotItemChild ">04 Hr</span></li>
                                                                <li data-cy="HrSlots_81" class="hrSlotItemParent "><span
                                                                        class="hrSlotItemChild ">05 Hr</span></li>
                                                                <li data-cy="HrSlots_81" class="hrSlotItemParent "><span
                                                                        class="hrSlotItemChild ">06 Hr</span></li>
                                                                <li data-cy="HrSlots_81" class="hrSlotItemParent "><span
                                                                        class="hrSlotItemChild ">07 Hr</span></li>
                                                                <li data-cy="HrSlots_81" class="hrSlotItemParent "><span
                                                                        class="hrSlotItemChild ">08 Hr</span></li>
                                                                <li data-cy="HrSlots_81" class="hrSlotItemParent "><span
                                                                        class="hrSlotItemChild ">09 Hr</span></li>
                                                                <li data-cy="HrSlots_81"
                                                                    class="hrSlotItemParent hrSlotItemParent_sel"><span
                                                                        class="hrSlotItemChild hrSlotItemChild_sel">10
                                                                        Hr</span>
                                                                </li>
                                                                <li data-cy="HrSlots_81" class="hrSlotItemParent "><span
                                                                        class="hrSlotItemChild ">11 Hr</span></li>
                                                            </ul>
                                                            <ul class="newTimeSlotMinUl">
                                                                <li data-cy="MinSlots_83"
                                                                    class="minSlotItemParent minSlotItemParent_sel"><span
                                                                        class="minSlotItemChild minSlotItemChild_sel">00
                                                                        min</span></li>
                                                                <li data-cy="MinSlots_83" class="minSlotItemParent "><span
                                                                        class="minSlotItemChild ">05 min</span></li>
                                                                <li data-cy="MinSlots_83" class="minSlotItemParent "><span
                                                                        class="minSlotItemChild ">10 min</span></li>
                                                                <li data-cy="MinSlots_83" class="minSlotItemParent "><span
                                                                        class="minSlotItemChild ">15 min</span></li>
                                                                <li data-cy="MinSlots_83" class="minSlotItemParent "><span
                                                                        class="minSlotItemChild ">20 min</span></li>
                                                                <li data-cy="MinSlots_83" class="minSlotItemParent "><span
                                                                        class="minSlotItemChild ">25 min</span></li>
                                                                <li data-cy="MinSlots_83" class="minSlotItemParent "><span
                                                                        class="minSlotItemChild ">30 min</span></li>
                                                                <li data-cy="MinSlots_83" class="minSlotItemParent "><span
                                                                        class="minSlotItemChild ">35 min</span></li>
                                                                <li data-cy="MinSlots_83" class="minSlotItemParent "><span
                                                                        class="minSlotItemChild ">40 min</span></li>
                                                                <li data-cy="MinSlots_83" class="minSlotItemParent "><span
                                                                        class="minSlotItemChild ">45 min</span></li>
                                                                <li data-cy="MinSlots_83" class="minSlotItemParent "><span
                                                                        class="minSlotItemChild ">50 min</span></li>
                                                                <li data-cy="MinSlots_83" class="minSlotItemParent "><span
                                                                        class="minSlotItemChild ">55 min</span></li>
                                                            </ul>
                                                            <ul class="newTimeSlotMerUl">
                                                                <li data-cy="MeridianSlots_82"
                                                                    class="meridianSlotItemParent meridianSlotItemParent_sel">
                                                                    <span
                                                                        class="meridianSlotItemChild meridianSlotItemChild_sel">AM</span>
                                                                </li>
                                                                <li data-cy="MeridianSlots_82"
                                                                    class="meridianSlotItemParent ">
                                                                    <span class="meridianSlotItemChild ">PM</span>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-auto">
                                                    <div class="searchbtn text-center">
                                                        <button type="submit" class="btn">Search</button>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>

                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="container position-relative" id="login-content">
                    <div class="login-container">
                        <div class="login-box">
                            <div class="login-left">
                                <h2 class="mb-0">Account Login</h2>
                            </div>
                            <div class="login-right">
                                <form method="post" action="{{ route('login-post') }}" id="loginForm" novalidate>
                                    @csrf
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <div class="input-group">
                                                <label for="username">User Name</label>
                                                <input type="text" class="form-control" id="username"
                                                    name="username" placeholder="Enter User Name" required>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="input-group">
                                                <label for="password">Password</label>
                                                <input type="password" class="form-control" id="password"
                                                    placeholder="Enter Password" name="password" required>
                                            </div>
                                        </div>
                                    </div>
                                    <button type="submit" class="btn fw-medium btn-primary w-100">LOGIN</button>
                                </form>
                                <a href="#" class="forgot-password" data-bs-toggle="modal"
                                    data-bs-target="#forgotPasswordModal">Forgot Password?</a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <section class="w-100 float-start section aboutus">
            <div class="container">
                <div class="section-title text-center">
                    <h2>Why Choose Us?</h2>
                </div>
                <div class="row justify-content-between gy-4 gx-xl-4 gx-lg-3 gx-md-3 gx-4">

                    <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6">
                        <div class="pop-touritems h-100">
                            <div class="card bg-light-success rounded-3 p-4 m-0 h-100">
                                <div class="card-body py-3 px-1">
                                    <div class="im mb-4">
                                        <img src="https://img.icons8.com/?size=100&id=11162&format=png&color=27a974"
                                            class="im-responsive" alt="best-deal">
                                    </div>
                                    <h4 class="fw-medium">24X7 customer & technical support</h4>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6">
                        <div class="pop-touritems h-100">
                            <div class="card bg-light-purple rounded-3 p-4 m-0 h-100">
                                <div class="card-body py-3 px-1">
                                    <div class="im mb-4">
                                        <img src="https://img.icons8.com/?size=100&id=57926&format=png&color=6363f5"
                                            class="im-responsive" alt="best-deal">
                                    </div>
                                    <h4 class="fw-medium">100% Satisfaction Guarantee</h4>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6">
                        <div class="pop-touritems h-100">
                            <div class="card bg-light-danger rounded-3 p-4 m-0 h-100">
                                <div class="card-body py-3 px-1">
                                    <div class="im mb-4">
                                        <img src="https://img.icons8.com/?size=100&id=22396&format=png&color=ce3426"
                                            class="im-responsive" alt="best-deal">
                                    </div>
                                    <h4 class="fw-medium">Dedicated Travel Consultants</h4>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6">
                        <div class="pop-touritems h-100">
                            <div class="card bg-light-warning rounded-3 p-4 m-0 h-100">
                                <div class="card-body py-3 px-1">
                                    <div class="im mb-4">
                                        <img src="https://img.icons8.com/?size=100&id=dJmZPAqp4mxA&format=png&color=ffc107"
                                            class="im-responsive" alt="best-deal">
                                    </div>
                                    <h4 class="fw-medium">Trusted Travel Expert</h4>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>
    </div>

    <section class="gray-simple w-100 float-start py-5 contact-us">
        <div class="container">

            <div class="row align-items-center justify-content-between g-4">

                <div class="col-xl-7 col-lg-7 col-md-12">
                    <div class="contactForm">
                        <form>
                            <div class="row align-items-center">

                                <div class="col-xl-12 col-lg-12 col-md-12">
                                    <div class="touch-block d-flex flex-column mb-4">
                                        <h2 class="fw-bold">Drop Us a Line</h2>
                                        <p>Get in touch via form below and we will reply as soos as we can. </p>
                                    </div>
                                </div>

                                <div class="col-xl-6 col-lg-6 col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Your Name</label>
                                        <input type="text" class="form-control" fdprocessedid="jo27p">
                                    </div>
                                </div>

                                <div class="col-xl-6 col-lg-6 col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">eMail ID</label>
                                        <input type="email" class="form-control" fdprocessedid="7z0dre">
                                    </div>
                                </div>

                                <div class="col-xl-6 col-lg-6 col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Phone No.</label>
                                        <input type="text" class="form-control" fdprocessedid="yxxcj">
                                    </div>
                                </div>

                                <div class="col-xl-6 col-lg-6 col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Subject</label>
                                        <input type="text" class="form-control" fdprocessedid="kkvxr9">
                                    </div>
                                </div>

                                <div class="col-xl-12 col-lg-12 col-md-12">
                                    <div class="form-group">
                                        <label class="form-label">Your Query</label>
                                        <textarea class="form-control ht-120"></textarea>
                                    </div>
                                </div>

                                <div class="col-xl-12 col-lg-12 col-md-12">
                                    <div class="form-group mb-0">
                                        <button type="button" class="btn fw-medium btn-primary">Send Message<i
                                                class="fa-solid fa-paper-plane ms-2"></i></button>
                                    </div>
                                </div>

                            </div>
                        </form>
                    </div>
                </div>

                <div class="col-xl-4 col-lg-4 col-md-12">
                    <div class="card p-4 rounded-4 border br-dashed text-center mb-4">
                        <div class="crds-icons d-inline-flex mx-auto mb-4 text-primary fs-2">
                            <img src="https://img.icons8.com/?size=100&id=2848&format=png&color=ffc107"
                                class="img-fluid mb-3" alt="..." width="50px">
                        </div>
                        <div class="crds-desc">
                            <h5 class="fw-bold">Drop a Mail</h5>
                            <p class="text-md lh-2 mb-0"><a
                                    href="mailto:info@drishatechnologies.com">info@drishatechnologies.com</a></p>
                        </div>
                    </div>

                    <div class="card p-4 rounded-4 border br-dashed text-center">
                        <div class="crds-icons d-inline-flex mx-auto mb-4 text-primary fs-2">
                            <img src="https://img.icons8.com/?size=100&id=53439&format=png&color=ffc107"
                                class="img-fluid mb-3" alt="..." width="50px">
                        </div>
                        <div class="crds-desc">
                            <h5 class="fw-bold">Call Us</h5>
                            <p class="text-md lh-2 mb-0"><a href="tel:+918792743574">+918792743574</a></p>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </section>

@endsection
@section('scripts')
    <script>
        $(function() {
            $("#loginForm").on("submit", function(e) {
                var formData = new FormData(this);
                
                $.ajax({
                    url: this.action,
                    type: 'post',
                    data: formData,
                    cache: false,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                         
                        if (response.status == 200) {
                            
                            $('#toastBody').html(response.message);
                            $('.toast').removeClass('text-bg-danger');
                            $('.toast').addClass('text-bg-success');
                            Toast.show();
                            setTimeout(() => {
                                window.location.href = response.url;
                            }, 1500);
                        }else{
                            
                            $('#toastBody').html('Login successful!');
                            $('.toast').removeClass('text-bg-danger');
                            $('.toast').addClass('text-bg-success');
                            Toast.show();
                            setTimeout(() => {
                                window.location.href = 'dashboard';
                            }, 1500);
                        } 
                        
                        // else {
                              
                        //     $('#toastBody').html(response.message);
                        //     $('.toast').removeClass('text-bg-success');
                        //     $('.toast').addClass('text-bg-danger');
                        //     Toast.show();
                        //     setTimeout(() => {
                        //         Toast.hide();
                        //     }, 1500);
                        // }
                    },
                     error: function(response) {
                          
                         $('#toastBody').html('These credentials do not match our records.');
                            $('.toast').removeClass('text-bg-success');
                            $('.toast').addClass('text-bg-danger');
                            Toast.show();
                            setTimeout(() => {
                                Toast.hide();
                                $('#login-content').show();
                            }, 1500);
                     }
                });
                e.preventDefault();
            });
        });
    </script>
@endsection
