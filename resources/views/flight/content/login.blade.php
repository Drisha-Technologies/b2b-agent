@extends('flight.layouts.main')
@section('title', 'Landing Page')
@section('keywords')
@section('description')
@section('styles')
@endsection
@section('schema')
@endsection
@section('content')
    <section class="page-banner login-banner" style="background-image: url(/flight-assets/images/login-bg.png)">
        <div class="auto-container">


            <div class="row clearfix">

                <!-- Contact Column -->
                <div class="col-lg-6 col-md-8 col-sm-12 offset-lg-3 offset-md-2">
                    <div class="card p-4">
                        <div class="card-body p-0">
                            <div class="title-box text-center mb-5">
                                <h4>Login Your Account</h4>
                                <p class="mt-2 mb-0">Don't have an account? <a href="{{Route('signUp')}}">Sign Up</a> </p>

                            </div>

                            <div class="booking-form text-start">
                                <form method="post" action="#">

                                    <div class="form-group">
                                        <input type="text" name="u-name" placeholder="Email or User Name">
                                    </div>

                                    <div class="form-group">
                                        <input type="password" name="password" placeholder="Password">
                                    </div>

                                    <div class="row">
                                        <div class="col-sm-6">
                                            <div class="form-group d-flex align-items-center gap-2">
                                                <input type="checkbox" class="form-control-checkbox" name="checkbox1"
                                                    value="">
                                                <label class="form-label mb-0 text-capitalize fw-normal"
                                                    for="checkbox1">Remember Password</label>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-group text-sm-end">
                                                <a href="#" data-bs-toggle="modal"
                                                    data-bs-target="#forgotPasswordModal">Forgotten Your Password?</a>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group text-center">
                                        <button class="btn-style-one theme-btn w-100">
                                            <div class="btn-wrap">
                                                <span class="text-one">Login</span>
                                                <span class="text-two">Login</span>
                                            </div>
                                        </button>
                                    </div>

                                </form>
                                <p class="mt-4 mb-0 text-center"><a href="{{ Route('agentLogin') }}"
                                        class="fs-5 text-decoration-underline">Agent Login</a> </p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

@endsection
@section('scripts')

@endsection
