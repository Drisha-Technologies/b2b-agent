@extends('front.layouts.main')
@section('title', 'Landing Agent Signup')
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
    <div class="landing-page w-100 float-start position-relative">
        <div class="section">

            <div class="container col-lg-6">
                <div class="col-lg-10 mx-auto">
                    <div class="progress-bar">
                        <div class="progress" id="progress"></div>
                        <div class="progress-step progress-step-active">1</div>
                        <div class="progress-step">2</div>
                        <div class="progress-step">3</div>
                    </div>
                </div>
                <div class="form-step form-step-active">
                    <div class="card p-md-4 p-2">
                        <div class="card-body p-0">
                            <div class="title-box text-center mb-4">
                                <h3 class="text-primary">Agent Signup</h3>
                                <p class="mt-2 mb-0">Already have an account? <a href="/login"
                                        class="text-decoration-underline">Sign In</a>
                                </p>
                            </div>

                            <div class="booking-form text-start">

                                <form method="post" action="{{ route('agent-create') }}" name="agentRegister"
                                    id="" novalidate="novalidate">
                                    @csrf
                                    <div class="form-group">
                                        <input required type="text" placeholder="Username" name="username">
                                        <span class="badge bg-danger error-text username_error"></span>
                                    </div>
                                    <div class="form-group">
                                        <input required type="text" placeholder="Agent name" name="agent_name">
                                        <span class="badge bg-danger error-text agent_name_error"></span>
                                    </div>
                                    <div class="form-group">
                                        <input required type="text" placeholder="Agency or store name"
                                            name="agency_name">
                                        <span class="badge bg-danger error-text agency_name_error"></span>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" name="website" required placeholder="Website">
                                        <span class="badge bg-danger error-text website_error"></span>
                                    </div>

                                    <div class="form-group">
                                        <input required type="email" placeholder="Email address" name="account_email">
                                        <span class="badge bg-danger error-text account_email_error"></span>
                                    </div>

                                    <div class="form-group">
                                        <input required type="password" placeholder="Password (min 8 characters, 1 capital)"
                                            name="password">
                                        <span class="badge bg-danger error-text password_error"></span>
                                    </div>

                                    <div class="form-group">
                                        <input required type="text" placeholder="Address" name="address">
                                        <span class="badge bg-danger error-text address_error"></span>
                                    </div>

                                    <div class="form-group">
                                        <input type="text" placeholder="Address line 2" name="address_line">
                                    </div>
                                    <div class="form-group">
                                        <input required type="text" placeholder="City" name="city">
                                        <span class="badge bg-danger error-text city_error"></span>
                                    </div>
                                    <div class="form-group">
                                        <input required type="text" placeholder="Postcode" name="post_code">
                                        <span class="badge bg-danger error-text post_code_error"></span>
                                    </div>
                                    <div class="form-group">
                                        <input required type="text" placeholder="State" name="state">
                                        <span class="badge bg-danger error-text state_error"></span>
                                    </div>
                                    <div class="form-group">
                                        <input required type="text" placeholder="Country" name="country">
                                        <span class="badge bg-danger error-text country_error"></span>
                                    </div>
                                    <div class="form-group">
                                        <input required type="text" name="store_manager_name"
                                            placeholder="Full name of store manager or owner">
                                        <span class="badge bg-danger error-text store_manager_name_error"></span>
                                    </div>
                                    <div class="form-group">
                                        <input required type="text" placeholder="Store telephone number"
                                            name="store_phone">
                                        <span class="badge bg-danger error-text store_phone_error"></span>
                                    </div>
                                    <div class="form-group">
                                        <input required type="email" placeholder="Store email address" name="store_email">
                                        <span class="badge bg-danger error-text store_email_error"></span>
                                    </div>
                                    <div class="form-group">
                                        <input required type="email" placeholder="Store manager or owner email address"
                                            name="store_manager_email">
                                        <span class="badge bg-danger error-text store_manager_email_error"></span>
                                    </div>
                                    <div class="form-group">
                                        <select class="" required name="selling_currency">
                                            <option value="" selected="selected">- Default Selling Currency -
                                            </option>
                                            <option value="ARP">ARP</option>
                                            <option value="ATS">ATS</option>
                                            <option value="AUD">AUD</option>
                                            <option value="BBD">BBD</option>
                                            <option value="BEF">BEF</option>
                                            <option value="BGL">BGL</option>
                                            <option value="BMD">BMD</option>
                                            <option value="BRR">BRR</option>
                                            <option value="BSD">BSD</option>
                                            <option value="CAD">CAD</option>
                                            <option value="CHF">CHF</option>
                                            <option value="CLP">CLP</option>
                                            <option value="CNY">CNY</option>
                                            <option value="CSK">CSK</option>
                                            <option value="CYP">CYP</option>
                                            <option value="DEM">DEM</option>
                                            <option value="DKK">DKK</option>
                                            <option value="DZD">DZD</option>
                                            <option value="DZD">DZD</option>
                                            <option value="ESP">ESP</option>
                                            <option value="EUR">EUR</option>
                                            <option value="FIM">FIM</option>
                                            <option value="FJD">FJD</option>
                                            <option value="FRF">FRF</option>
                                            <option value="GBP">GBP</option>
                                            <option value="GRD">GRD</option>
                                            <option value="HKD">HKD</option>
                                            <option value="HUF">HUF</option>
                                            <option value="IDR">IDR</option>
                                            <option value="IEP">IEP</option>
                                            <option value="ILS">ILS</option>
                                            <option value="INR">INR</option>
                                            <option value="ISK">ISK</option>
                                            <option value="ITL">ITL</option>
                                            <option value="JMD">JMD</option>
                                            <option value="JOD">JOD</option>
                                            <option value="JPY">JPY</option>
                                            <option value="KRW">KRW</option>
                                            <option value="KRW">KRW</option>
                                            <option value="LBP">LBP</option>
                                            <option value="LUF">LUF</option>
                                            <option value="MXP">MXP</option>
                                            <option value="MYR">MYR</option>
                                            <option value="NLG">NLG</option>
                                            <option value="NLG">NLG</option>
                                            <option value="NOK">NOK</option>
                                            <option value="NZD">NZD</option>
                                            <option value="PHP">PHP</option>
                                            <option value="PKR">PKR</option>
                                            <option value="PLZ">PLZ</option>
                                            <option value="PTE">PTE</option>
                                            <option value="ROL">ROL</option>
                                            <option value="RUR">RUR</option>
                                            <option value="SAR">SAR</option>
                                            <option value="SDD">SDD</option>
                                            <option value="SEK">SEK</option>
                                            <option value="SGD">SGD</option>
                                            <option value="SKK">SKK</option>
                                            <option value="THB">THB</option>
                                            <option value="TRL">TRL</option>
                                            <option value="TTD">TTD</option>
                                            <option value="TWD">TWD</option>
                                            <option value="USD">USD</option>
                                            <option value="VEB">VEB</option>
                                            <option value="XAG">XAG</option>
                                        </select>
                                        <span class="badge bg-danger error-text selling_currency_error"></span>
                                    </div>
                                    <div class="form-group">
                                        <input required type="text"
                                            placeholder="IATA/ABTA number (or other; please specify if different)"
                                            name="iata_number">
                                        <span class="badge bg-danger error-text iata_number_error"></span>
                                    </div>
                                    <div class="form-group">
                                        <input required type="text" placeholder="Store ID" name="store_id">
                                        <span class="badge bg-danger error-text store_id_error"></span>
                                    </div>
                                    <div class="form-group">
                                        <input required type="text"
                                            placeholder="Business ID (ABN/VAT number or other; please specify if different)"
                                            name="business_id">
                                        <span class="badge bg-danger error-text business_id_error"></span>
                                    </div>
                                    <div class="form-group">
                                        <span class="w-100 float-start">By proceeding, I agree to the website terms of use
                                            and to my personal information being handled in accordance with the website’s
                                            privacy policy.</span>
                                    </div>

                                    <div class="form-group mb-0">
                                        <button type="button" class="btn fw-medium btn-primary btn btn-next"
                                            id="submitAgent">
                                            Next
                                        </button>
                                    </div>
                                </form>

                            </div>
                        </div>
                    </div>

                </div>
                <div class="form-step">
                    <div class="card p-md-4 p-2">
                        <div class="card-body p-0">
                            <div class="title-box text-center mb-4">
                                <h3 class="text-primary">Company Registration</h3>
                            </div>
                            <div class="booking-form text-start">

                                <form method="post" action="{{ route('agent-company-create') }}" name="companyRegister"
                                    id="companyRegister" novalidate="novalidate">
                                    @csrf
                                    <div class="form-group">
                                        <input required type="text" placeholder="Taxpayer ID" name="taxpayer_id">
                                        <span class="badge bg-danger error-text taxpayer_id_error"></span>
                                    </div>

                                    <div class="form-group">
                                        <input required type="text" placeholder="Legal Entity Name"
                                            name="entity_name">
                                        <span class="badge bg-danger error-text entity_name_error"></span>
                                    </div>

                                    <div class="form-group">
                                        <input required type="text" placeholder="Legal Entity City"
                                            name="entity_city">
                                        <span class="badge bg-danger error-text entity_city_error"></span>
                                    </div>

                                    <div class="form-group">
                                        <input required type="text" placeholder="Address" name="entity_address">
                                        <span class="badge bg-danger error-text entity_address_error"></span>
                                    </div>

                                    <div class="form-group">
                                        <input required type="text" placeholder="Postcode" name="company_post_code">
                                        <span class="badge bg-danger error-text company_post_code_error"></span>
                                    </div>

                                    <div class="form-group mb-0">
                                        <button type="button"
                                            class="btn fw-medium btn-success btn-prev">Previous</button>
                                        <button type="button" class="btn fw-medium btn-primary btn-next"
                                            id="companySubmitBtn" onclick="submitCompany(event);">Next</button>
                                    </div>
                                </form>


                            </div>
                        </div>
                    </div>

                </div>

                <div class="form-step">

                    <div class="card p-md-4 p-2">
                        <div class="card-body p-0">

                            <div class="booking-form text-start">

                                <div class="text-center mb-5">
                                    <h2 class="fw-bold">Welcome to RateHawk</h2>
                                    <h6>An email has been sent to <span class="text-primary"
                                            id="responseMail">abc@gmail.com</span>
                                        to create a password and log in.</h6>
                                </div>

                                <div class="form-group mb-0">
                                    <button type="button" class="btn fw-medium btn-success btn-prev">Previous</button>
                                    <button type="button" class="btn fw-medium btn-primary">Submit</button>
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
