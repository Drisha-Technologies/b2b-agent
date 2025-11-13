@extends('admin.layouts.main')
@section('title', 'Landing Agency Signup')
@section('keywords')
@section('description')
@section('styles')
    <style>
        .header-left-list a {
            font-size: 18px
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

        .progress-bar {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
            position: relative;
            flex-direction: row;
        }

        .progress {
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 5px;
            background: #23bf8c;
            z-index: 0;
            transform: translateY(-50%);
            transition: width 0.3s;
        }

        .progress-step {
            width: 40px;
            height: 40px;
            line-height: 40px;
            background: #f5f5f5;
            border-radius: 50%;
            z-index: 1;
            transition: background 0.3s;
        }

        .progress-step-active {
            background: #23bf8c;
            color: #fff;
        }

        .form-step {
            display: none;
        }

        .form-step-active {
            display: block;
        }

        .input-group {
            margin-bottom: 20px;
        }

        .input-group label {
            display: block;
            margin-bottom: 5px;
        }

        .input-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .btns-group {
            display: flex;
            justify-content: space-between;
        }


        .btn:disabled {
            background: #ccc;
            cursor: not-allowed;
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
    <div class="main-content app-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-xl-12">
                    <div class="card custom-card">
                        <p>
                        @if (session('success'))
                        <div class="alert alert-success">
                        {{ session('success') }}
                        </div>
                        @endif

                        @if (session('error'))
                        <div class="alert alert-danger">
                        {{ session('error') }}
                        </div>
                        @endif

                        @if (session('info'))
                        <div class="alert alert-info">
                        {{ session('info') }}
                        </div>
                        @endif
                       </p>   

                     <div class="card p-md-4 p-2">
                        <div class="card-header justify-content-between">
                            <div class="card-title">
                                New Agency
                            </div>
                            <div class="d-flex flex-wrap gap-1 project-list-main">
                                
                            </div>
                        </div>

                        <div class="card-body">
                             

                            <div class="booking-form text-start">

                                <form method="post" action="{{  route('agency-store') }}" name="agentRegister"
                                    id="" novalidate="novalidate">
                                    @csrf
                                    <input type="hidden" name="agent_id" value="{{ $agent_id }}">
                                        <div class="row">
                                            <div class="col-md-4 col-12">
                                                <div class="form-group mb-3">
                                                    <label class="form-label">Username</label>
                                                    <input class="form-control" type="text" placeholder="Username" name="username" required>
                                                    <span class="badge bg-danger error-text username_error"></span>
                                                </div>
                                            </div>

                                            <div class="col-md-4 col-12">
                                                <div class="form-group mb-3">
                                                    <label class="form-label">Agent Name</label>
                                                    <input class="form-control" type="text" placeholder="Agent name" name="agent_name" required>
                                                    <span class="badge bg-danger error-text agent_name_error"></span>
                                                </div>
                                            </div>

                                            <div class="col-md-4 col-12">
                                                <div class="form-group mb-3">
                                                    <label class="form-label">Agency or Store Name</label>
                                                    <input class="form-control" type="text" placeholder="Agency or store name" name="agency_name" required>
                                                    <span class="badge bg-danger error-text agency_name_error"></span>
                                                </div>
                                            </div>

                                            <div class="col-md-4 col-12">
                                                <div class="form-group mb-3">
                                                    <label class="form-label">Website</label>
                                                    <input class="form-control" type="text" name="website" placeholder="Website" required>
                                                    <span class="badge bg-danger error-text website_error"></span>
                                                </div>
                                            </div>

                                            <div class="col-md-4 col-12">
                                                <div class="form-group mb-3">
                                                    <label class="form-label">Email Address</label>
                                                    <input class="form-control" type="email" placeholder="Email address" name="account_email" required>
                                                    <span class="badge bg-danger error-text account_email_error"></span>
                                                </div>
                                            </div>

                                            <div class="col-md-4 col-12">
                                                <div class="form-group mb-3">
                                                    <label class="form-label">Password</label>
                                                    <input class="form-control" type="password" placeholder="Password (min 8 characters, 1 capital)" name="password" required>
                                                    <span class="badge bg-danger error-text password_error"></span>
                                                </div>
                                            </div>

                                            <div class="col-md-4 col-12">
                                                <div class="form-group mb-3">
                                                    <label class="form-label">Address</label>
                                                    <input class="form-control" type="text" placeholder="Address" name="address" required>
                                                    <span class="badge bg-danger error-text address_error"></span>
                                                </div>
                                            </div>

                                            <div class="col-md-4 col-12">
                                                <div class="form-group mb-3">
                                                    <label class="form-label">Address Line 2</label>
                                                    <input class="form-control" type="text" placeholder="Address line 2" name="address_line">
                                                </div>
                                            </div>

                                            <div class="col-md-4 col-12">
                                                <div class="form-group mb-3">
                                                    <label class="form-label">City</label>
                                                    <input class="form-control" type="text" placeholder="City" name="city" required>
                                                    <span class="badge bg-danger error-text city_error"></span>
                                                </div>
                                            </div>

                                            <div class="col-md-4 col-12">
                                                <div class="form-group mb-3">
                                                    <label class="form-label">Post Code</label>
                                                    <input class="form-control" type="text" placeholder="Postcode" name="post_code" required>
                                                    <span class="badge bg-danger error-text post_code_error"></span>
                                                </div>
                                            </div>

                                            <div class="col-md-4 col-12">
                                                <div class="form-group mb-3">
                                                    <label class="form-label">State</label>
                                                    <input class="form-control" type="text" placeholder="State" name="state" required>
                                                    <span class="badge bg-danger error-text state_error"></span>
                                                </div>
                                            </div>

                                            <div class="col-md-4 col-12">
                                                <div class="form-group mb-3">
                                                    <label class="form-label">Country</label>
                                                    <input class="form-control" type="text" placeholder="Country" name="country" required>
                                                    <span class="badge bg-danger error-text country_error"></span>
                                                </div>
                                            </div>

                                            <div class="col-md-6 col-12">
                                                <div class="form-group mb-3">
                                                    <label class="form-label">Store Manager/Owner Full Name</label>
                                                    <input class="form-control" type="text" name="store_manager_name" placeholder="Full name of store manager or owner" required>
                                                    <span class="badge bg-danger error-text store_manager_name_error"></span>
                                                </div>
                                            </div>

                                            <div class="col-md-6 col-12">
                                                <div class="form-group mb-3">
                                                    <label class="form-label">Store Phone Number</label>
                                                    <input class="form-control" type="text" placeholder="Store telephone number" name="store_phone" required>
                                                    <span class="badge bg-danger error-text store_phone_error"></span>
                                                </div>
                                            </div>

                                            <div class="col-md-6 col-12">
                                                <div class="form-group mb-3">
                                                    <label class="form-label">Store Email Address</label>
                                                    <input class="form-control" type="email" placeholder="Store email address" name="store_email" required>
                                                    <span class="badge bg-danger error-text store_email_error"></span>
                                                </div>
                                            </div>

                                            <div class="col-md-6 col-12">
                                                <div class="form-group mb-3">
                                                    <label class="form-label">Store Manager Email</label>
                                                    <input class="form-control" type="email" placeholder="Store manager or owner email address" name="store_manager_email" required>
                                                    <span class="badge bg-danger error-text store_manager_email_error"></span>
                                                </div>
                                            </div>

                                            <div class="col-md-6 col-12">
                                                <div class="form-group mb-3">
                                                    <label class="form-label">Selling Currency</label>
                                                    <select class="form-control" name="selling_currency" required>
                                                        <option value="" selected>- Default Selling Currency -</option>
                                                        <!-- Include all your currency options here -->
                                                        <option value="INR">INR</option>
                                                        <option value="USD">USD</option>
                                                        <option value="GBP">GBP</option>
                                                        <option value="EUR">EUR</option>
                                                        <!-- ... rest of options ... -->
                                                    </select>
                                                    <span class="badge bg-danger error-text selling_currency_error"></span>
                                                </div>
                                            </div>

                                            <div class="col-md-6 col-12">
                                                <div class="form-group mb-3">
                                                    <label class="form-label">IATA/ABTA Number</label>
                                                    <input class="form-control" type="text" placeholder="IATA/ABTA number (or other; please specify if different)" name="iata_number" required>
                                                    <span class="badge bg-danger error-text iata_number_error"></span>
                                                </div>
                                            </div>

                                            <div class="col-md-6 col-12">
                                                <div class="form-group mb-3">
                                                    <label class="form-label">Store ID</label>
                                                    <input class="form-control" type="text" placeholder="Store ID" name="store_id" required>
                                                    <span class="badge bg-danger error-text store_id_error"></span>
                                                </div>
                                            </div>

                                            <div class="col-md-6 col-12">
                                                <div class="form-group mb-3">
                                                    <label class="form-label">Business ID</label>
                                                    <input class="form-control" type="text" placeholder="Business ID (ABN/VAT number or other; please specify if different)" name="business_id" required>
                                                    <span class="badge bg-danger error-text business_id_error"></span>
                                                </div>
                                            </div>

                                            <div class="col-sm-12 mb15">
                                                <div class="btn-panel u-text-right">
                                                    <button type="submit" class="c-btn c-btn--success saveUser">Save</button>
                                                    <button type="reset" class="c-btn c-btn--danger resetUser">Reset</button>
                                                </div>
                                            </div>


                                        </div>

                                     
                                </form>

                            </div>
                        </div>
                    </div>
                        
      

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            $('#submitAgent').click(function(e) {
                e.preventDefault(); // Prevent default form submission

                let form = $('form[name="agentRegister"]');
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
                        if (response.status == 201) {
                            $('#toastBody').html(response.message);
                            $('.toast').removeClass('text-bg-danger');
                            $('.toast').addClass('text-bg-success');
                            Toast.show();
                            formStepsNum++;
                            updateFormSteps();
                            updateProgressBar();
                        }
                    },
                    error: function(response) {
                        if (response.status === 422) {
                            let errors = response.responseJSON.errors;
                            $('.error-text').text('');
                            $.each(errors, function(key, value) {
                                $('.' + key + '_error').text(value[0]);
                                $('#toastBody').html(value[0]);
                                $('.toast').removeClass('text-bg-success');
                                $('.toast').addClass('text-bg-danger');
                                Toast.show();
                            });
                        } else {
                            $('#toastBody').html(response.message);
                            $('.toast').removeClass('text-bg-success');
                            $('.toast').addClass('text-bg-danger');
                            Toast.show();
                            console.log(response);
                        }
                    }
                });
            });
        });
    </script>
    <script>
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

    <script>
        // script.js
        const prevBtns = document.querySelectorAll(".btn-prev");
        const nextBtns = document.querySelectorAll(".btn-next");
        const progress = document.getElementById("progress");
        const formSteps = document.querySelectorAll(".form-step");
        const progressSteps = document.querySelectorAll(".progress-step");

        let formStepsNum = 0;

        nextBtns.forEach(btn => {
            btn.addEventListener("click", () => {
                // formStepsNum++;
                // updateFormSteps();
                // updateProgressBar();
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
    </script>

@endsection