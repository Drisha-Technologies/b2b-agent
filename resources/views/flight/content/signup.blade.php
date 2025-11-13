@extends('flight.layouts.main')
@section('title', 'Landing Agent Signup')
@section('keywords')
@section('description')
@section('styles')
@endsection
@section('schema')
@endsection
@section('content')
    <section class="page-banner" style="background-image: url(/flight-assets/images/login-bg.png)">
        <div class="auto-container">


            <div class="row clearfix">

                <!-- Contact Column -->
                <div class="col-lg-6 col-md-8 col-sm-12 offset-lg-3 offset-md-2">
                    <div class="card p-4">
                        <div class="card-body p-0">
                            <div class="title-box text-center mb-5">
                                <h4>Create An Account</h4>
                                <p class="mt-2 mb-0">Already have an account? <a href="{{ Route('newLogin') }}">Sign In</a>
                                </p>
                            </div>

                            <!-- Contact Form -->
                            <div class="booking-form text-start">
                                <form method="post" action="#">

                                    <div class="form-group">
                                        <input type="text" name="u-name" placeholder="User Name">
                                    </div>

                                    <div class="form-group">
                                        <input type="email" name="email" placeholder="Email Address" required>
                                    </div>

                                    <div class="form-group">
                                        <input type="number" name="phone" placeholder="Phone Number">
                                    </div>

                                    <div class="form-group">
                                        <input type="password" name="password" placeholder="Password">
                                    </div>

                                    <div class="form-group mb-0">
                                        <button type="submit" class="btn-style-two theme-btn w-100">
                                            <span class="btn-wrap">
                                                <span class="text-one">Signup</span>
                                                <span class="text-two">Signup</span>
                                            </span>
                                        </button>
                                    </div>
                                </form>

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
