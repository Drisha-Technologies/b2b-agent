@extends('front.layouts.main')
@section('title', 'Landing Agent Signup')
@section('keywords')
@section('description')
@section('styles')
    <style>
        .header-left-list a {
            font-size: 18px;
        }

        .header-left-list img {
            filter: invert(1)
        }

        .bg-light-success {
            background-color: #d4eee3 !important
        }

        .bg-light-purple {
            background-color: #e3e3ff !important
        }

        .bg-light-danger {
            background-color: #ffe2e0 !important
        }

        .bg-light-warning {
            background-color: #fff3cd !important
        }

        .landing-page {
            margin-top: 50px;
            z-index: 0
        }

        .landing-page .shm-top-slider {
            height: 695px;
            position: relative
        }

        .landing-page .shm-top-slider img {
            height: 695px;
            width: 100%
        }

        @media screen and (max-width:575.98px) {
            .landing-page {
                margin-top: 0
            }
        }
    </style>
@endsection
@section('schema')
@endsection
@section('content')
    <div class="landing-page w-100 float-start position-relative">
        <div class="section">

            <div class="container col-lg-6">
                <div class="card p-md-4 p-2">
                    <div class="card-body p-0">
                        <div class="title-box text-center mb-4">
                            <h3 class="text-primary">Login Your Account</h3>
                            <p class="mt-2 mb-0">Don't have an account? <a href="landing-agent-signup.html"
                                    class="text-decoration-underline">Sign Up</a>
                            </p>
                        </div>

                        <div class="booking-form text-start">

                            <form method="post" action="{{ route('login-post') }}" id="loginForm" novalidate="novalidate">
                                @csrf
                                <div class="form-group">
                                    <input required type="text" placeholder="User Name" name="username">
                                </div>

                                <div class="form-group">
                                    <input required type="password" placeholder="Password" name="password">
                                </div>
                                <div class="row">
                                    <div class="col-sm-6">

                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group text-sm-end">
                                            <a href="#" class="text-primary" data-bs-toggle="modal"
                                                data-bs-target="#forgotPasswordModal">Forgotten Your Password?</a>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group mb-0">
                                    <button type="submit" class="btn fw-medium btn-primary">
                                        Login
                                    </button>
                                </div>
                            </form>

                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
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
                        } else {
                            $('#toastBody').html(response.message);
                            $('.toast').removeClass('text-bg-success');
                            $('.toast').addClass('text-bg-danger');
                            Toast.show();
                            setTimeout(() => {
                                Toast.hide();
                            }, 1500);
                        }
                    }
                });
                e.preventDefault();
            });
        });

        function submitCompany(e) {
            e.preventDefault();

            let form = $('form[name="companyRegister"]');
            let formData = new FormData(form[0]);

            $.ajax({
                url: form.attr('action'),
                method: 'POST',
                data: formData,
                dataType: 'JSON',
                contentType: false,
                cache: false,
                processData: false,
                success: function(response) {
                    if (response.status == 200) {
                        $('#toastBody').html(response.message);
                        $('.toast').removeClass('text-bg-danger');
                        $('.toast').addClass('text-bg-success');
                        Toast.show();
                        formStepsNum++;
                        updateFormSteps();
                        updateProgressBar();
                    }
                    $('#responseMail').text(response.mail);
                },
                error: function(response) {
                    // Handle validation errors
                    if (response.status === 422) {
                        let errors = response.responseJSON.errors;
                        $('.error-text').text('');
                        $.each(errors, function(key, value) {
                            $('.' + key + '_error').text(value[0]);
                            $('#toastBody').html(value[0]);
                            $('.toast').removeClass('text-bg-success');
                            $('.toast').addClass('text-bg-danger');
                        });
                    } else {
                        $('#toastBody').html(response.message);
                        $('.toast').removeClass('text-bg-success');
                        $('.toast').addClass('text-bg-danger');
                    }
                }
            });
        };
    </script>

    {{-- <script>
        // script.js
        const prevBtns = document.querySelectorAll(".btn-prev");
        const nextBtns = document.querySelectorAll(".btn-next");
        const progress = document.getElementById("progress");
        const formSteps = document.querySelectorAll(".form-step");
        const progressSteps = document.querySelectorAll(".progress-step");

        let formStepsNum = 0;

        nextBtns.forEach(btn => {
            btn.addEventListener("click", () => {
                formStepsNum++;
                updateFormSteps();
                updateProgressBar();
            });
        });

        prevBtns.forEach(btn => {
            btn.addEventListener("click", () => {
                formStepsNum--;
                updateFormSteps();
                updateProgressBar();
            });
        });

        function updateFormSteps() {
            formSteps.forEach(formStep => {
                formStep.classList.contains("form-step-active") && formStep.classList.remove("form-step-active");
            });

            formSteps[formStepsNum].classList.add("form-step-active");
        }

        function updateProgressBar() {
            progressSteps.forEach((progressStep, idx) => {
                if (idx < formStepsNum + 1) {
                    progressStep.classList.add("progress-step-active");
                } else {
                    progressStep.classList.remove("progress-step-active");
                }
            });

            const progressActive = document.querySelectorAll(".progress-step-active");

            progress.style.width = ((progressActive.length - 1) / (progressSteps.length - 1)) * 100 + "%";
        }
    </script> --}}
@endsection
