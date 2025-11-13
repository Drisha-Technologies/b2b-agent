@extends('admin.layouts.main')
@section('styles')
@endsection
@section('content')
     <div class="main-content app-content">
        <div class="section">

            <div class="container col-lg-12">
                 
                <div class="form-step form-step-active">
                    <div class="card p-md-4 p-2">
                        <div class="card-body p-0">
                            <div class="title-box text-center mb-4">
                                <h3 class="text-primary">Sub Agent Signup</h3>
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

                                <form method="post" action="{{ route('agent-subagent-store') }}" id="submitAgent" name="agentRegister"
                                      novalidate="novalidate">
                                    @csrf
                                    <div class="row">
                                    <input type="hidden" name="agent_id" value="{{ $agent_id }}">
                                     
      <div class="col-md-4 col-12">
        <div class="form-group mb-3">
                                          <input required class="form-control" class="form-control" type="text" placeholder="Username" name="username">
                                        <span class="badge bg-danger error-text username_error"></span>
                                    </div>
                                    </div>
                                     
      <div class="col-md-4 col-12">
        <div class="form-group mb-3">
                                          <input required class="form-control" class="form-control" type="text" placeholder="Agent name" name="agent_name">
                                        <span class="badge bg-danger error-text agent_name_error"></span>
                                    </div>
                                     
                                     </div>
      <div class="col-md-4 col-12">
        <div class="form-group mb-3">
                                         <input required class="form-control" type="text" placeholder="Agency or store name"
                                            name="agency_name">
                                        <span class="badge bg-danger error-text agency_name_error"></span>
                                    </div>
                                     </div>
      
      <div class="col-md-4 col-12">
        <div class="form-group mb-3">
                                        <input class="form-control" type="text" name="website" required placeholder="Website">
                                        <span class="badge bg-danger error-text website_error"></span>
                                    </div>

                                     </div>
       
      <div class="col-md-4 col-12">
        <div class="form-group mb-3">
                                         <input required class="form-control" type="email" placeholder="Email address" name="account_email">
                                        <span class="badge bg-danger error-text account_email_error"></span>
                                    </div>

                                     </div>
       
      <div class="col-md-4 col-12">
        <div class="form-group mb-3">
                                         <input required class="form-control" type="password" placeholder="Password (min 8 characters, 1 capital)"
                                            name="password">
                                        <span class="badge bg-danger error-text password_error"></span>
                                    </div>

                                     </div>
      
      <div class="col-md-4 col-12">
        <div class="form-group mb-3">
                                         <input required class="form-control" type="text" placeholder="Address" name="address">
                                        <span class="badge bg-danger error-text address_error"></span>
                                    </div>

                                     </div>
     
      <div class="col-md-4 col-12">
        <div class="form-group mb-3">
                                        <input class="form-control" type="text" placeholder="Address line 2" name="address_line">
                                    </div>
                                     </div>
      
      <div class="col-md-4 col-12">
        <div class="form-group mb-3">
                                         <input required class="form-control" type="text" placeholder="City" name="city">
                                        <span class="badge bg-danger error-text city_error"></span>
                                    </div>
                                     </div>
      
      <div class="col-md-4 col-12">
        <div class="form-group mb-3">
                                         <input required class="form-control" type="text" placeholder="Postcode" name="post_code">
                                        <span class="badge bg-danger error-text post_code_error"></span>
                                    </div>
                                     </div>
      <div class="col-md-4 col-12">
        <div class="form-group mb-3">
                                         <input required class="form-control" type="text" placeholder="State" name="state">
                                        <span class="badge bg-danger error-text state_error"></span>
                                    </div>
                                     </div>
      <div class="col-md-4 col-12">
        <div class="form-group mb-3">
                                         <input required class="form-control" type="text" placeholder="Country" name="country">
                                        <span class="badge bg-danger error-text country_error"></span>
                                    </div>
                                     </div>
      <div class="col-md-4 col-12">
        <div class="form-group mb-3">
                                         <input required class="form-control" type="text" name="store_manager_name"
                                            placeholder="Full name of store manager or owner">
                                        <span class="badge bg-danger error-text store_manager_name_error"></span>
                                    </div>
                                     </div>
      <div class="col-md-4 col-12">
        <div class="form-group mb-3">
                                         <input required class="form-control" type="text" placeholder="Store telephone number"
                                            name="store_phone">
                                        <span class="badge bg-danger error-text store_phone_error"></span>
                                    </div>
                                     </div>
      <div class="col-md-4 col-12">
        <div class="form-group mb-3">
                                         <input required class="form-control" type="email" placeholder="Store email address" name="store_email">
                                        <span class="badge bg-danger error-text store_email_error"></span>
                                    </div>
                                     </div>
      <div class="col-md-4 col-12">
        <div class="form-group mb-3">
                                         <input required class="form-control" type="email" placeholder="Store manager or owner email address"
                                            name="store_manager_email">
                                        <span class="badge bg-danger error-text store_manager_email_error"></span>
                                    </div>
                                     </div>
      <div class="col-md-4 col-12">
        <div class="form-group mb-3">
                                        <select class="form-control" required name="selling_currency">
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
                                     </div>
      <div class="col-md-4 col-12">
        <div class="form-group mb-3">
                                         <input required class="form-control" type="text"
                                            placeholder="IATA/ABTA number (or other; please specify if different)"
                                            name="iata_number">
                                        <span class="badge bg-danger error-text iata_number_error"></span>
                                    </div>
                                     </div>
      <div class="col-md-4 col-12">
        <div class="form-group mb-3">
                                         <input required class="form-control" type="text" placeholder="Store ID" name="store_id">
                                        <span class="badge bg-danger error-text store_id_error"></span>
                                    </div>
                                     </div>
      <div class="col-md-4 col-12">
        <div class="form-group mb-3">
                                         <input required class="form-control" type="text"
                                            placeholder="Business ID (ABN/VAT number or other; please specify if different)"
                                            name="business_id">
                                        <span class="badge bg-danger error-text business_id_error"></span>
                                    </div>
                                     </div>

                                     <div class="col-md-4 col-12">
        <div class="form-group mb-3">
                                         <input required class="form-control" type="text" placeholder="Taxpayer ID" name="taxpayer_id">
                                        <span class="badge bg-danger error-text taxpayer_id_error"></span>
                                    </div>

                                     </div>
      <div class="col-md-4 col-12">
        <div class="form-group mb-3">
                                         <input required class="form-control" type="text" placeholder="Legal Entity Name"
                                            name="entity_name">
                                        <span class="badge bg-danger error-text entity_name_error"></span>
                                    </div>

                                     </div>
      <div class="col-md-4 col-12">
        <div class="form-group mb-3">
                                         <input required class="form-control" type="text" placeholder="Legal Entity City"
                                            name="entity_city">
                                        <span class="badge bg-danger error-text entity_city_error"></span>
                                    </div>

                                     </div>
      <div class="col-md-4 col-12">
        <div class="form-group mb-3">
                                         <input required class="form-control" type="text" placeholder="Address" name="entity_address">
                                        <span class="badge bg-danger error-text entity_address_error"></span>
                                    </div>

                                     </div>
      <div class="col-md-4 col-12">
        <div class="form-group mb-3">
                                         <input required class="form-control" type="text" placeholder="Postcode" name="company_post_code">
                                        <span class="badge bg-danger error-text company_post_code_error"></span>
                         </div>           
      </div>


                <div class="col-md-4 col-12">
                    <div class="form-group mb-3">
                        <input  class="form-control" type="text" placeholder="Markup" name="markup">
                        <span class="badge bg-danger error-text markup_code_error"></span>
                    </div>           
                </div>


                                    
      
      <div class="col-md-12 col-12">
        <div class="form-group mb-3">
                                        <span class="w-100 float-start">By proceeding, I agree to the website terms of use
                                            and to my personal information being handled in accordance with the website’s
                                            privacy policy.</span>
                                    </div>
              </div>                      

                                       <div class="col-sm-12 mb15">
                                                <div class="btn-panel u-text-right">
                                                    <button type="submit"  class="btn fw-medium btn-primary btn-next saveUser" >Save</button>
                                                    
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
@endsection
@section('script')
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
                        if (response.status == '200') {
                           // alert(response.message);
                            Toastify({
                                text: response.message,
                                duration: 1500,
                                style: {
                                    background: "linear-gradient(to right, #00b09b, #96c93d)",
                                }
                            }).showToast();
                            setTimeout(() => {
                                window.location.href = '{{ Route('agent-subagents') }}';
                            }, 1500);
                        } else {
                            Toastify({
                                text: response.message,
                                duration: 1500,
                                style: {
                                    background: "linear-gradient(111.4deg, rgb(246, 4, 26) 0.4%, rgb(251, 139, 34) 100.2%)",
                                }
                            }).showToast();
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
