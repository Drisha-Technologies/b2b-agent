@extends('admin.layouts.main')
@section('title', 'Landing Sub Agent Signup')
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
        <div class="section">

            <div class="container col-lg-12">
                
                <div class="form-step form-step-active">
                    <div class="card p-md-4 p-2">
                        <div class="card-body p-0">
                            <div class="title-box text-center mb-4">
                                <h3 class="text-primary">Edit Sub Agent</h3>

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
                       </div>

                            <div class="booking-form text-start">

                                <form method="post" action="{{ route('agent-subagent-update') }}" name="agentRegister"
                                    id="" novalidate="novalidate">
                                    @csrf

                                     <div class="row">
                                    <input type="hidden" name="agent_id" value="{{ Auth::user()->id }}">

                                    <div class="col-md-4 col-12">
    <div class="form-group mb-3">
                                        <input required class="form-control" class="form-control" type="text" placeholder="Username" name="username"
                                            value="{{ $subagent->username }}">
                                        <span class="badge bg-danger error-text username_error"></span>
                                    </div>
                                    </div>
                                    <div class="col-md-4 col-12">
    <div class="form-group mb-3">
                                        <input required class="form-control" type="text" placeholder="Agent name" name="agent_name"
                                            value="{{ $subagent->first_name . ' ' . $subagent->last_name }}">
                                        <span class="badge bg-danger error-text agent_name_error"></span>
                                    </div>
                                    </div>
                                    <div class="col-md-4 col-12">
    <div class="form-group mb-3">
                                        <input required class="form-control" type="text" placeholder="Agency or store name" name="agency_name"
                                            value="{{ $subagent->agency_name }}">
                                        <span class="badge bg-danger error-text agency_name_error"></span>
                                    </div>
                                    </div>
                                    <div class="col-md-4 col-12">
    <div class="form-group mb-3">
                                        <input class="form-control" type="text" name="website" required placeholder="Website"
                                            value="{{ $subagent->website }}">
                                        <span class="badge bg-danger error-text website_error"></span>
                                    </div>
                                    </div>

                                    <div class="col-md-4 col-12">
    <div class="form-group mb-3">
                                        <input required class="form-control" type="email" placeholder="Email address" name="account_email"
                                            value="{{ $subagent->account_email }}">
                                        <span class="badge bg-danger error-text account_email_error"></span>
                                    </div>
                                    </div>

                                    <div class="col-md-4 col-12">
    <div class="form-group mb-3">
                                        <input  class="form-control" type="password" placeholder="Password (min 8 characters, 1 capital)"
                                            name="password">
                                        <span class="badge bg-danger error-text password_error"></span>
                                    </div>
                                    </div>
                                    @php
                                        $address = @explode('@@@', $subagent->address);
                                    @endphp
                                    <div class="col-md-4 col-12">
    <div class="form-group mb-3">
                                        <input required class="form-control" type="text" placeholder="Address" name="address"
                                            value="{{ $address[0] }}">
                                        <span class="badge bg-danger error-text address_error"></span>
                                    </div>
                                    </div>

                                    <div class="col-md-4 col-12">
    <div class="form-group mb-3">
                                        <input class="form-control" type="text" placeholder="Address line 2" name="address_line"
                                            value="{{ $address[1] }}">
                                    </div>
                                    </div>
                                    <div class="col-md-4 col-12">
    <div class="form-group mb-3">
                                        <input required class="form-control" type="text" placeholder="City" name="city"
                                            value="{{ $subagent->city }}">
                                        <span class="badge bg-danger error-text city_error"></span>
                                    </div>
                                    </div>
                                    <div class="col-md-4 col-12">
    <div class="form-group mb-3">
                                        <input required class="form-control" type="text" placeholder="Postcode" name="post_code"
                                            value="{{ $subagent->post_code }}">
                                        <span class="badge bg-danger error-text post_code_error"></span>
                                    </div>
                                    </div>
                                    <div class="col-md-4 col-12">
    <div class="form-group mb-3">
                                        <input required class="form-control" type="text" placeholder="State" name="state"
                                            value="{{ $subagent->state }}">
                                        <span class="badge bg-danger error-text state_error"></span>
                                    </div>
                                    </div>
                                    <div class="col-md-4 col-12">
    <div class="form-group mb-3">
                                        <input required class="form-control" type="text" placeholder="Country" name="country"
                                            value="{{ $subagent->country }}">
                                        <span class="badge bg-danger error-text country_error"></span>
                                    </div>
                                    </div>
                                    <div class="col-md-4 col-12">
    <div class="form-group mb-3">
                                        <input required class="form-control" type="text" name="store_manager_name"
                                            placeholder="Full name of store manager owner"
                                            value="{{ $subagent->store_manager_name }}">
                                        <span class="badge bg-danger error-text store_manager_name_error"></span>
                                    </div>
                                    </div>
                                    <div class="col-md-4 col-12">
    <div class="form-group mb-3">
                                        <input required class="form-control" type="text" placeholder="Store telephone number"
                                            name="store_phone" value="{{ $subagent->phone }}">
                                        <span class="badge bg-danger error-text store_phone_error"></span>
                                    </div>
                                    </div>
                                    <div class="col-md-4 col-12">
    <div class="form-group mb-3">
                                        <input required class="form-control" type="email" placeholder="Store email address"
                                            name="store_email" value="{{ $subagent->store_email }}">
                                        <span class="badge bg-danger error-text store_email_error"></span>
                                    </div>
                                    </div>
                                    <div class="col-md-4 col-12">
    <div class="form-group mb-3">
                                        <input required class="form-control" type="email" placeholder="Store manager or owner email address"
                                            name="store_manager_email" value="{{ $subagent->store_manager_email }}">
                                        <span class="badge bg-danger error-text store_manager_email_error"></span>
                                    </div>
                                    </div>
                                    <div class="col-md-4 col-12">
    <div class="form-group mb-3">
                                        <select class="form-control" required name="selling_currency">
                                            <option value="" selected="selected">- Default Selling Currency -
                                            </option>
                                            <option value="ARP" @if ($subagent->selling_currency == 'ARP') selected @endif>ARP
                                            </option>
                                            <option value="ATS" @if ($subagent->selling_currency == 'ATS') selected @endif>ATS
                                            </option>
                                            <option value="AUD" @if ($subagent->selling_currency == 'AUD') selected @endif>AUD
                                            </option>
                                            <option value="BBD" @if ($subagent->selling_currency == 'BBD') selected @endif>BBD
                                            </option>
                                            <option value="BEF" @if ($subagent->selling_currency == 'BEF') selected @endif>BEF
                                            </option>
                                            <option value="BGL" @if ($subagent->selling_currency == 'BGL') selected @endif>BGL
                                            </option>
                                            <option value="BMD" @if ($subagent->selling_currency == 'BMD') selected @endif>BMD
                                            </option>
                                            <option value="BRR" @if ($subagent->selling_currency == 'BRR') selected @endif>BRR
                                            </option>
                                            <option value="BSD" @if ($subagent->selling_currency == 'BSD') selected @endif>BSD
                                            </option>
                                            <option value="CAD" @if ($subagent->selling_currency == 'CAD') selected @endif>CAD
                                            </option>
                                            <option value="CHF" @if ($subagent->selling_currency == 'CHF') selected @endif>CHF
                                            </option>
                                            <option value="CLP" @if ($subagent->selling_currency == 'CLP') selected @endif>CLP
                                            </option>
                                            <option value="CNY" @if ($subagent->selling_currency == 'CNY') selected @endif>CNY
                                            </option>
                                            <option value="CSK" @if ($subagent->selling_currency == 'CSK') selected @endif>CSK
                                            </option>
                                            <option value="CYP" @if ($subagent->selling_currency == 'CYP') selected @endif>CYP
                                            </option>
                                            <option value="DEM" @if ($subagent->selling_currency == 'DEM') selected @endif>DEM
                                            </option>
                                            <option value="DKK" @if ($subagent->selling_currency == 'DKK') selected @endif>DKK
                                            </option>
                                            <option value="DZD" @if ($subagent->selling_currency == 'DZD') selected @endif>DZD
                                            </option>
                                            <option value="DZD" @if ($subagent->selling_currency == 'DZD') selected @endif>DZD
                                            </option>
                                            <option value="ESP" @if ($subagent->selling_currency == 'ESP') selected @endif>ESP
                                            </option>
                                            <option value="EUR" @if ($subagent->selling_currency == 'EUR') selected @endif>EUR
                                            </option>
                                            <option value="FIM" @if ($subagent->selling_currency == 'FIM') selected @endif>FIM
                                            </option>
                                            <option value="FJD" @if ($subagent->selling_currency == 'FJD') selected @endif>FJD
                                            </option>
                                            <option value="FRF" @if ($subagent->selling_currency == 'FRF') selected @endif>FRF
                                            </option>
                                            <option value="GBP" @if ($subagent->selling_currency == 'GBP') selected @endif>GBP
                                            </option>
                                            <option value="GRD" @if ($subagent->selling_currency == 'GRD') selected @endif>GRD
                                            </option>
                                            <option value="HKD" @if ($subagent->selling_currency == 'HKD') selected @endif>HKD
                                            </option>
                                            <option value="HUF" @if ($subagent->selling_currency == 'HUF') selected @endif>HUF
                                            </option>
                                            <option value="IDR" @if ($subagent->selling_currency == 'IDR') selected @endif>IDR
                                            </option>
                                            <option value="IEP" @if ($subagent->selling_currency == 'IEP') selected @endif>IEP
                                            </option>
                                            <option value="ILS" @if ($subagent->selling_currency == 'ILS') selected @endif>ILS
                                            </option>
                                            <option value="INR" @if ($subagent->selling_currency == 'INR') selected @endif>INR
                                            </option>
                                            <option value="ISK" @if ($subagent->selling_currency == 'ISK') selected @endif>ISK
                                            </option>
                                            <option value="ITL" @if ($subagent->selling_currency == 'ITL') selected @endif>ITL
                                            </option>
                                            <option value="JMD" @if ($subagent->selling_currency == 'JMD') selected @endif>JMD
                                            </option>
                                            <option value="JOD" @if ($subagent->selling_currency == 'JOD') selected @endif>JOD
                                            </option>
                                            <option value="JPY" @if ($subagent->selling_currency == 'JPY') selected @endif>JPY
                                            </option>
                                            <option value="KRW" @if ($subagent->selling_currency == 'KRW') selected @endif>KRW
                                            </option>
                                            <option value="KRW" @if ($subagent->selling_currency == 'KRW') selected @endif>KRW
                                            </option>
                                            <option value="LBP" @if ($subagent->selling_currency == 'LBP') selected @endif>LBP
                                            </option>
                                            <option value="LUF" @if ($subagent->selling_currency == 'LUF') selected @endif>LUF
                                            </option>
                                            <option value="MXP" @if ($subagent->selling_currency == 'MXP') selected @endif>MXP
                                            </option>
                                            <option value="MYR" @if ($subagent->selling_currency == 'MYR') selected @endif>MYR
                                            </option>
                                            <option value="NLG" @if ($subagent->selling_currency == 'NLG') selected @endif>NLG
                                            </option>
                                            <option value="NLG" @if ($subagent->selling_currency == 'NLG') selected @endif>NLG
                                            </option>
                                            <option value="NOK" @if ($subagent->selling_currency == 'NOK') selected @endif>NOK
                                            </option>
                                            <option value="NZD" @if ($subagent->selling_currency == 'NZD') selected @endif>NZD
                                            </option>
                                            <option value="PHP" @if ($subagent->selling_currency == 'PHP') selected @endif>PHP
                                            </option>
                                            <option value="PKR" @if ($subagent->selling_currency == 'PKR') selected @endif>PKR
                                            </option>
                                            <option value="PLZ" @if ($subagent->selling_currency == 'PLZ') selected @endif>PLZ
                                            </option>
                                            <option value="PTE" @if ($subagent->selling_currency == 'PTE') selected @endif>PTE
                                            </option>
                                            <option value="ROL" @if ($subagent->selling_currency == 'ROL') selected @endif>ROL
                                            </option>
                                            <option value="RUR" @if ($subagent->selling_currency == 'RUR') selected @endif>RUR
                                            </option>
                                            <option value="SAR" @if ($subagent->selling_currency == 'SAR') selected @endif>SAR
                                            </option>
                                            <option value="SDD" @if ($subagent->selling_currency == 'SDD') selected @endif>SDD
                                            </option>
                                            <option value="SEK" @if ($subagent->selling_currency == 'SEK') selected @endif>SEK
                                            </option>
                                            <option value="SGD" @if ($subagent->selling_currency == 'SGD') selected @endif>SGD
                                            </option>
                                            <option value="SKK" @if ($subagent->selling_currency == 'SKK') selected @endif>SKK
                                            </option>
                                            <option value="THB" @if ($subagent->selling_currency == 'THB') selected @endif>THB
                                            </option>
                                            <option value="TRL" @if ($subagent->selling_currency == 'TRL') selected @endif>TRL
                                            </option>
                                            <option value="TTD" @if ($subagent->selling_currency == 'TTD') selected @endif>TTD
                                            </option>
                                            <option value="TWD" @if ($subagent->selling_currency == 'TWD') selected @endif>TWD
                                            </option>
                                            <option value="USD" @if ($subagent->selling_currency == 'USD') selected @endif>USD
                                            </option>
                                            <option value="VEB" @if ($subagent->selling_currency == 'VEB') selected @endif>VEB
                                            </option>
                                            <option value="XAG" @if ($subagent->selling_currency == 'XAG') selected @endif>XAG
                                            </option>
                                        </select>
                                        <span class="badge bg-danger error-text selling_currency_error"></span>
                                    </div>
                                    </div>
                                    <div class="col-md-4 col-12">
    <div class="form-group mb-3">
                                        <input required class="form-control" type="text"
                                            placeholder="IATA/ABTA number (or other; please specify if different)"
                                            name="iata_number" value="{{ $subagent->iata_number }}">
                                        <span class="badge bg-danger error-text iata_number_error"></span>
                                    </div>
                                    </div>
                                    <div class="col-md-4 col-12">
    <div class="form-group mb-3">
                                        <input required class="form-control" type="text" placeholder="Store ID" name="store_id"
                                            value="{{ $subagent->store_id }}">
                                        <span class="badge bg-danger error-text store_id_error"></span>
                                    </div>
                                    </div>
                                    <div class="col-md-4 col-12">
    <div class="form-group mb-3">
                                        <input required class="form-control" type="text"
                                            placeholder="Business ID (ABN/VAT number or other; please specify if different)"
                                            name="business_id" value="{{ $subagent->business_id }}">
                                        <span class="badge bg-danger error-text business_id_error"></span>
                                    </div>
                                    </div>
                                     <div class="col-md-4 col-12">
    <div class="form-group mb-3">
                                        <input required class="form-control" type="text" placeholder="Taxpayer ID" name="taxpayer_id"
                                            value="{{ $subagent->taxpayer_id }}">
                                        <span class="badge bg-danger error-text taxpayer_id_error"></span>
                                    </div>
                                    </div>

                                    <div class="col-md-4 col-12">
    <div class="form-group mb-3">
                                        <input required class="form-control" type="text" placeholder="Legal Entity Name" name="entity_name"
                                            value="{{ $subagent->entity_name }}">
                                        <span class="badge bg-danger error-text entity_name_error"></span>
                                    </div>
                                    </div>

                                    <div class="col-md-4 col-12">
    <div class="form-group mb-3">
                                        <input required class="form-control" type="text" placeholder="Legal Entity City" name="entity_city"
                                            value="{{ $subagent->entity_city }}">
                                        <span class="badge bg-danger error-text entity_city_error"></span>
                                    </div>
                                    </div>

                                    <div class="col-md-4 col-12">
    <div class="form-group mb-3">
                                        <input required class="form-control" type="text" placeholder="Address" name="entity_address"
                                            value="{{ $subagent->entity_address }}">
                                        <span class="badge bg-danger error-text entity_address_error"></span>
                                    </div>
                                    </div>    
                                    <div class="col-md-4 col-12">
                                    <div class="form-group mb-3">
                                        <input required class="form-control" type="text" placeholder="Postcode" name="company_post_code"
                                            value="{{ $subagent->entity_post_code }}">
                                        <span class="badge bg-danger error-text company_post_code_error"></span>
                                    </div>
                                    </div>

                                    <div class="col-md-4 col-12">
                                        <div class="form-group mb-3">
                                            <input  class="form-control" type="text" placeholder="Markup" name="markup"   value="{{ $subagent->markup }}">
                                            <span class="badge bg-danger error-text markup_code_error"></span>
                                        </div>           
                                    </div>

                                    <input type="hidden" name="id" value="{{ $subagent->id }}">
                                     
                                    
                                    <div class="col-md-12 col-12">
                                        <div class="form-group mb-3">
                                        <span class="w-100 float-start">By proceeding, I agree to the website terms of use
                                            and to my personal information being handled in accordance with the website’s
                                            privacy policy.</span>
                                    </div>
                                    </div>


                            <div class="col-md-12 col-12">
                           
                                    
                                <div class="form-group mb-0">
                                    
                                    <button type="submit" class="btn fw-medium btn-primary">Submit</button>
                                </div>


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
