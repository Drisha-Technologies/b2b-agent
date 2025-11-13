@extends('flight.layouts.main')
@section('title', 'Landing Agent Signup')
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
                                <h4>Agent Signup</h4>
                                <p class="mt-2 mb-0">Already have an account? <a href="{{Route('agentLogin')}}">Sign In</a> </p>
                            </div>

                            <!-- Contact Form -->
                            <div class="booking-form text-start">
                                <form method="post" action="#">

                                    <div class="form-group">
                                        <input type="text" placeholder="Agency or store name">
                                    </div>

                                    <div class="form-group">
                                        <input type="email" placeholder="Consortia">
                                    </div>

                                    <div class="form-group">
                                        <input type="number" placeholder="Address">
                                    </div>

                                    <div class="form-group">
                                        <input type="text" placeholder="Address line 2">
                                    </div>
                                    <div class="form-group">
                                        <input type="text" placeholder="City">
                                    </div>
                                    <div class="form-group">
                                        <input type="text" placeholder="Postcode">
                                    </div>
                                    <div class="form-group">
                                        <input type="text" placeholder="State">
                                    </div>
                                    <div class="form-group">
                                        <input type="text" placeholder="Country">
                                    </div>
                                    <div class="form-group">
                                        <input type="text" placeholder="Full name of store manager or owner">
                                    </div>
                                    <div class="form-group">
                                        <input type="text" placeholder="Store telephone number">
                                    </div>
                                    <div class="form-group">
                                        <input type="email" placeholder="Store email address">
                                    </div>
                                    <div class="form-group">
                                        <input type="email" placeholder="Store manager or owner email address">
                                    </div>
                                    <div class="form-group">
                                        <select class="">
                                            <option value="" selected="selected">- Default Selling Currency -</option>
                                            <option value="4">ARP</option>
                                            <option value="6">ATS</option>
                                            <option value="5">AUD</option>
                                            <option value="8">BBD</option>
                                            <option value="9">BEF</option>
                                            <option value="12">BGL</option>
                                            <option value="10">BMD</option>
                                            <option value="11">BRR</option>
                                            <option value="7">BSD</option>
                                            <option value="13">CAD</option>
                                            <option value="65">CHF</option>
                                            <option value="14">CLP</option>
                                            <option value="15">CNY</option>
                                            <option value="17">CSK</option>
                                            <option value="16">CYP</option>
                                            <option value="25">DEM</option>
                                            <option value="18">DKK</option>
                                            <option value="3">DZD</option>
                                            <option value="21">EGP</option>
                                            <option value="61">ESP</option>
                                            <option value="2">EUR</option>
                                            <option value="23">FIM</option>
                                            <option value="22">FJD</option>
                                            <option value="24">FRF</option>
                                            <option value="1">GBP</option>
                                            <option value="27">GRD</option>
                                            <option value="28">HKD</option>
                                            <option value="29">HUF</option>
                                            <option value="32">IDR</option>
                                            <option value="33">IEP</option>
                                            <option value="34">ILS</option>
                                            <option value="31">INR</option>
                                            <option value="30">ISK</option>
                                            <option value="35">ITL</option>
                                            <option value="36">JMD</option>
                                            <option value="38">JOD</option>
                                            <option value="37">JPY</option>
                                            <option value="39">KRW</option>
                                            <option value="60">KRW</option>
                                            <option value="40">LBP</option>
                                            <option value="41">LUF</option>
                                            <option value="43">MXP</option>
                                            <option value="42">MYR</option>
                                            <option value="19">NLG</option>
                                            <option value="44">NLG</option>
                                            <option value="46">NOK</option>
                                            <option value="45">NZD</option>
                                            <option value="49">PHP</option>
                                            <option value="47">PKR</option>
                                            <option value="51">PLZ</option>
                                            <option value="52">PTE</option>
                                            <option value="53">ROL</option>
                                            <option value="54">RUR</option>
                                            <option value="55">SAR</option>
                                            <option value="63">SDD</option>
                                            <option value="64">SEK</option>
                                            <option value="57">SGD</option>
                                            <option value="58">SKK</option>
                                            <option value="67">THB</option>
                                            <option value="69">TRL</option>
                                            <option value="68">TTD</option>
                                            <option value="66">TWD</option>
                                            <option value="0">USD</option>
                                            <option value="70">VEB</option>
                                            <option value="56">XAG</option>
                                            <option value="74">XAG</option>
                                            <option value="26">XAU</option>
                                            <option value="75">XAU</option>
                                            <option value="20">XCD</option>
                                            <option value="72">XCD</option>
                                            <option value="62">XDR</option>
                                            <option value="73">XDR</option>
                                            <option value="48">XPD</option>
                                            <option value="76">XPD</option>
                                            <option value="50">XPT</option>
                                            <option value="77">XPT</option>
                                            <option value="59">ZAR</option>
                                            <option value="71">ZMK</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <input type="text"
                                            placeholder="IATA/ABTA number (or other; please specify if different)">
                                    </div>
                                    <div class="form-group">
                                        <input type="text" placeholder="Store ID">
                                    </div>
                                    <div class="form-group">
                                        <input type="text"
                                            placeholder="Business ID (ABN/VAT number or other; please specify if different)">
                                    </div>
                                    <div class="form-group">
                                        <span class="w-100 float-start">By proceeding, I agree to the website terms of use
                                            and to my personal information being handled in accordance with the website’s
                                            privacy policy.</span>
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
