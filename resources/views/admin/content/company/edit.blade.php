 @extends('admin.layouts.main')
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

                      <form id="folderForm" method="post" action="{{ route('company-update') }}" enctype="multipart/form-data">
                      <input type="hidden" name="_token" value="{{ csrf_token() }}">
                       <input type="hidden" name="id" value="{{ $company->id }}">


                        <div class="card-header justify-content-between">
                            <div class="card-title">
                                Edit Company
                            </div>
                            <div class="d-flex flex-wrap gap-1 project-list-main">
                                
                            </div>
                        </div>
                        <div class="card-body">
                           <div class="tab-content">  
                            <div class="tab-pane text-muted active show" id="folder" role="tabpanel">
  
                            <div class="row">
                                
                                                                       
                                        
                                        <div class="col-md-4 col-12">
                                            <div class="form-group mb-3">
                                                <label class="form-label">User Name<sub style="color:red">*</sub></label>
                                                <input class="form-control" type="text" placeholder="" name="user_name" value="{{ $company->user_name }}" required="">
                                            </div>
                                        </div>

                                        <div class="col-md-4 col-12">
                                            <div class="form-group mb-3">
                                                <label class="form-label">Company Name<sub style="color:red">*</sub></label>
                                                <input class="form-control" type="text" placeholder="" name="company_name" value="{{ $company->company_name }}" required="">
                                            </div>
                                        </div>

                                        <div class="col-md-4 col-12">
                                            <div class="form-group mb-3">
                                                <label class="form-label">Access Code</label>
                                                <input class="form-control" type="text" placeholder="" name="access_code" value="{{ $company->access_code }}">
                                                 
                                            </div>
                                        </div>

                                        <div class="col-md-4 col-12">
                                            <div class="form-group mb-3">
                                                <label class="form-label">Password<sub style="color:red">*</sub></label>
                                                <input class="form-control" type="password" placeholder="" name="password" value="{{ $company->password }}" required="">
                                            </div>
                                        </div>

                                        <div class="col-md-4 col-12">
                                            <div class="form-group mb-3">
                                                <label class="form-label">Currency</label>
                                                <select class="form-control" name="currency" required="">
                                                    <option value="{{ $company->currency }}">{{ $company->currency }}</option>
                                                    <option value="GBP">GBP</option>
                                                    <option value="USD">USD</option>
                                                    <option value="INR">INR</option>
                                                    <option value="SAR">SAR</option>
                                                    <option value="EUR">EUR</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-md-4 col-12">
                                            <div class="form-group mb-3">
                                                <label class="form-label">Address<sub style="color:red">*</sub></label>
                                                <input class="form-control" type="text" placeholder="" name="address" value="{{ $company->address }}" required="">
                                            </div>
                                        </div>
                                        <div class="col-md-4 col-12">
                                            <div class="form-group mb-3">
                                                <label class="form-label">Country<sub style="color:red">*</sub></label>
                                                <select class="form-control" name="country" id="country"
                                                    onchange="getStates();" required="" data-select2-id="country" tabindex="-1" aria-hidden="true">
                                                    <option value="{{ $company->country }}" data-select2-id="{{ $company->country }}">{{ $company->country }}</option>
                                                    <option value="1" data-select2-id="4">Afghanistan</option>
                                                    <option value="2" data-select2-id="5">Albania</option>
                                                    <option value="3" data-select2-id="6">Algeria</option>
                                                    <option value="4" data-select2-id="7">American Samoa</option>
                                                    <option value="5" data-select2-id="8">Andorra</option>
                                                    <option value="6" data-select2-id="9">Angola</option>
                                                    <option value="7" data-select2-id="10">Anguilla</option>
                                                    <option value="8" data-select2-id="11">Antarctica</option>
                                                    <option value="9" data-select2-id="12">Antigua And Barbuda</option>
                                                    <option value="10" data-select2-id="13">Argentina</option>
                                                    <option value="11" data-select2-id="14">Armenia</option>
                                                    <option value="12" data-select2-id="15">Aruba</option>
                                                    <option value="13" data-select2-id="16">Australia</option>
                                                    <option value="14" data-select2-id="17">Austria</option>
                                                    <option value="15" data-select2-id="18">Azerbaijan</option>
                                                    <option value="16" data-select2-id="19">Bahamas The</option>
                                                    <option value="17" data-select2-id="20">Bahrain</option>
                                                    <option value="18" data-select2-id="21">Bangladesh</option>
                                                    <option value="19" data-select2-id="22">Barbados</option>
                                                    <option value="20" data-select2-id="23">Belarus</option>
                                                    <option value="21" data-select2-id="24">Belgium</option>
                                                    <option value="22" data-select2-id="25">Belize</option>
                                                    <option value="23" data-select2-id="26">Benin</option>
                                                    <option value="24" data-select2-id="27">Bermuda</option>
                                                    <option value="25" data-select2-id="28">Bhutan</option>
                                                    <option value="26" data-select2-id="29">Bolivia</option>
                                                    <option value="27" data-select2-id="30">Bosnia and Herzegovina</option>
                                                    <option value="28" data-select2-id="31">Botswana</option>
                                                    <option value="29" data-select2-id="32">Bouvet Island</option>
                                                    <option value="30" data-select2-id="33">Brazil</option>
                                                    <option value="31" data-select2-id="34">British Indian Ocean Territory</option>
                                                    <option value="32" data-select2-id="35">Brunei</option>
                                                    <option value="33" data-select2-id="36">Bulgaria</option>
                                                    <option value="34" data-select2-id="37">Burkina Faso</option>
                                                    <option value="35" data-select2-id="38">Burundi</option>
                                                    <option value="36" data-select2-id="39">Cambodia</option>
                                                    <option value="37" data-select2-id="40">Cameroon</option>
                                                    <option value="38" data-select2-id="41">Canada</option>
                                                    <option value="39" data-select2-id="42">Cape Verde</option>
                                                    <option value="40" data-select2-id="43">Cayman Islands</option>
                                                    <option value="41" data-select2-id="44">Central African Republic</option>
                                                    <option value="42" data-select2-id="45">Chad</option>
                                                    <option value="43" data-select2-id="46">Chile</option>
                                                    <option value="44" data-select2-id="47">China</option>
                                                    <option value="45" data-select2-id="48">Christmas Island</option>
                                                    <option value="46" data-select2-id="49">Cocos (Keeling) Islands</option>
                                                    <option value="47" data-select2-id="50">Colombia</option>
                                                    <option value="48" data-select2-id="51">Comoros</option>
                                                    <option value="51" data-select2-id="52">Cook Islands</option>
                                                    <option value="52" data-select2-id="53">Costa Rica</option>
                                                    <option value="53" data-select2-id="54">Cote D'Ivoire (Ivory Coast)</option>
                                                    <option value="54" data-select2-id="55">Croatia (Hrvatska)</option>
                                                    <option value="55" data-select2-id="56">Cuba</option>
                                                    <option value="56" data-select2-id="57">Cyprus</option>
                                                    <option value="57" data-select2-id="58">Czech Republic</option>
                                                    <option value="50" data-select2-id="59">Democratic Republic Of The Congo</option>
                                                    <option value="58" data-select2-id="60">Denmark</option>
                                                    <option value="59" data-select2-id="61">Djibouti</option>
                                                    <option value="60" data-select2-id="62">Dominica</option>
                                                    <option value="61" data-select2-id="63">Dominican Republic</option>
                                                    <option value="62" data-select2-id="64">East Timor</option>
                                                    <option value="63" data-select2-id="65">Ecuador</option>
                                                    <option value="64" data-select2-id="66">Egypt</option>
                                                    <option value="65" data-select2-id="67">El Salvador</option>
                                                    <option value="66" data-select2-id="68">Equatorial Guinea</option>
                                                    <option value="67" data-select2-id="69">Eritrea</option>
                                                    <option value="68" data-select2-id="70">Estonia</option>
                                                    <option value="69" data-select2-id="71">Ethiopia</option>
                                                    <option value="70" data-select2-id="72">External Territories of Australia</option>
                                                    <option value="71" data-select2-id="73">Falkland Islands</option>
                                                    <option value="72" data-select2-id="74">Faroe Islands</option>
                                                    <option value="73" data-select2-id="75">Fiji Islands</option>
                                                    <option value="74" data-select2-id="76">Finland</option>
                                                    <option value="75" data-select2-id="77">France</option>
                                                    <option value="76" data-select2-id="78">French Guiana</option>
                                                    <option value="77" data-select2-id="79">French Polynesia</option>
                                                    <option value="78" data-select2-id="80">French Southern Territories</option>
                                                    <option value="79" data-select2-id="81">Gabon</option>
                                                    <option value="80" data-select2-id="82">Gambia The</option>
                                                    <option value="81" data-select2-id="83">Georgia</option>
                                                    <option value="82" data-select2-id="84">Germany</option>
                                                    <option value="83" data-select2-id="85">Ghana</option>
                                                    <option value="84" data-select2-id="86">Gibraltar</option>
                                                    <option value="85" data-select2-id="87">Greece</option>
                                                    <option value="86" data-select2-id="88">Greenland</option>
                                                    <option value="87" data-select2-id="89">Grenada</option>
                                                    <option value="88" data-select2-id="90">Guadeloupe</option>
                                                    <option value="89" data-select2-id="91">Guam</option>
                                                    <option value="90" data-select2-id="92">Guatemala</option>
                                                    <option value="91" data-select2-id="93">Guernsey and Alderney</option>
                                                    <option value="92" data-select2-id="94">Guinea</option>
                                                    <option value="93" data-select2-id="95">Guinea-Bissau</option>
                                                    <option value="94" data-select2-id="96">Guyana</option>
                                                    <option value="95" data-select2-id="97">Haiti</option>
                                                    <option value="96" data-select2-id="98">Heard and McDonald Islands</option>
                                                    <option value="97" data-select2-id="99">Honduras</option>
                                                    <option value="98" data-select2-id="100">Hong Kong S.A.R.</option>
                                                    <option value="99" data-select2-id="101">Hungary</option>
                                                    <option value="100" data-select2-id="102">Iceland</option>
                                                    <option value="101" data-select2-id="103">India</option>
                                                    <option value="102" data-select2-id="104">Indonesia</option>
                                                    <option value="103" data-select2-id="105">Iran</option>
                                                    <option value="104" data-select2-id="106">Iraq</option>
                                                    <option value="105" data-select2-id="107">Ireland</option>
                                                    <option value="106" data-select2-id="108">Israel</option>
                                                    <option value="107" data-select2-id="109">Italy</option>
                                                    <option value="108" data-select2-id="110">Jamaica</option>
                                                    <option value="109" data-select2-id="111">Japan</option>
                                                    <option value="110" data-select2-id="112">Jersey</option>
                                                    <option value="111" data-select2-id="113">Jordan</option>
                                                    <option value="112" data-select2-id="114">Kazakhstan</option>
                                                    <option value="113" data-select2-id="115">Kenya</option>
                                                    <option value="114" data-select2-id="116">Kiribati</option>
                                                    <option value="115" data-select2-id="117">Korea North</option>
                                                    <option value="116" data-select2-id="118">Korea South</option>
                                                    <option value="117" data-select2-id="119">Kuwait</option>
                                                    <option value="118" data-select2-id="120">Kyrgyzstan</option>
                                                    <option value="119" data-select2-id="121">Laos</option>
                                                    <option value="120" data-select2-id="122">Latvia</option>
                                                    <option value="121" data-select2-id="123">Lebanon</option>
                                                    <option value="122" data-select2-id="124">Lesotho</option>
                                                    <option value="123" data-select2-id="125">Liberia</option>
                                                    <option value="124" data-select2-id="126">Libya</option>
                                                    <option value="125" data-select2-id="127">Liechtenstein</option>
                                                    <option value="126" data-select2-id="128">Lithuania</option>
                                                    <option value="127" data-select2-id="129">Luxembourg</option>
                                                    <option value="128" data-select2-id="130">Macau S.A.R.</option>
                                                    <option value="129" data-select2-id="131">Macedonia</option>
                                                    <option value="130" data-select2-id="132">Madagascar</option>
                                                    <option value="131" data-select2-id="133">Malawi</option>
                                                    <option value="132" data-select2-id="134">Malaysia</option>
                                                    <option value="133" data-select2-id="135">Maldives</option>
                                                    <option value="134" data-select2-id="136">Mali</option>
                                                    <option value="135" data-select2-id="137">Malta</option>
                                                    <option value="136" data-select2-id="138">Man (Isle of)</option>
                                                    <option value="137" data-select2-id="139">Marshall Islands</option>
                                                    <option value="138" data-select2-id="140">Martinique</option>
                                                    <option value="139" data-select2-id="141">Mauritania</option>
                                                    <option value="140" data-select2-id="142">Mauritius</option>
                                                    <option value="141" data-select2-id="143">Mayotte</option>
                                                    <option value="142" data-select2-id="144">Mexico</option>
                                                    <option value="143" data-select2-id="145">Micronesia</option>
                                                    <option value="144" data-select2-id="146">Moldova</option>
                                                    <option value="145" data-select2-id="147">Monaco</option>
                                                    <option value="146" data-select2-id="148">Mongolia</option>
                                                    <option value="147" data-select2-id="149">Montserrat</option>
                                                    <option value="148" data-select2-id="150">Morocco</option>
                                                    <option value="149" data-select2-id="151">Mozambique</option>
                                                    <option value="150" data-select2-id="152">Myanmar</option>
                                                    <option value="151" data-select2-id="153">Namibia</option>
                                                    <option value="152" data-select2-id="154">Nauru</option>
                                                    <option value="153" data-select2-id="155">Nepal</option>
                                                    <option value="154" data-select2-id="156">Netherlands Antilles</option>
                                                    <option value="155" data-select2-id="157">Netherlands The</option>
                                                    <option value="156" data-select2-id="158">New Caledonia</option>
                                                    <option value="157" data-select2-id="159">New Zealand</option>
                                                    <option value="158" data-select2-id="160">Nicaragua</option>
                                                    <option value="159" data-select2-id="161">Niger</option>
                                                    <option value="160" data-select2-id="162">Nigeria</option>
                                                    <option value="161" data-select2-id="163">Niue</option>
                                                    <option value="162" data-select2-id="164">Norfolk Island</option>
                                                    <option value="163" data-select2-id="165">Northern Mariana Islands</option>
                                                    <option value="164" data-select2-id="166">Norway</option>
                                                    <option value="165" data-select2-id="167">Oman</option>
                                                    <option value="166" data-select2-id="168">Pakistan</option>
                                                    <option value="167" data-select2-id="169">Palau</option>
                                                    <option value="168" data-select2-id="170">Palestinian Territory Occupied</option>
                                                    <option value="169" data-select2-id="171">Panama</option>
                                                    <option value="170" data-select2-id="172">Papua new Guinea</option>
                                                    <option value="171" data-select2-id="173">Paraguay</option>
                                                    <option value="172" data-select2-id="174">Peru</option>
                                                    <option value="173" data-select2-id="175">Philippines</option>
                                                    <option value="174" data-select2-id="176">Pitcairn Island</option>
                                                    <option value="175" data-select2-id="177">Poland</option>
                                                    <option value="176" data-select2-id="178">Portugal</option>
                                                    <option value="177" data-select2-id="179">Puerto Rico</option>
                                                    <option value="178" data-select2-id="180">Qatar</option>
                                                    <option value="49" data-select2-id="181">Republic Of The Congo</option>
                                                    <option value="179" data-select2-id="182">Reunion</option>
                                                    <option value="180" data-select2-id="183">Romania</option>
                                                    <option value="181" data-select2-id="184">Russia</option>
                                                    <option value="182" data-select2-id="185">Rwanda</option>
                                                    <option value="183" data-select2-id="186">Saint Helena</option>
                                                    <option value="184" data-select2-id="187">Saint Kitts And Nevis</option>
                                                    <option value="185" data-select2-id="188">Saint Lucia</option>
                                                    <option value="186" data-select2-id="189">Saint Pierre and Miquelon</option>
                                                    <option value="187" data-select2-id="190">Saint Vincent And The Grenadines</option>
                                                    <option value="188" data-select2-id="191">Samoa</option>
                                                    <option value="189" data-select2-id="192">San Marino</option>
                                                    <option value="190" data-select2-id="193">Sao Tome and Principe</option>
                                                    <option value="191" data-select2-id="194">Saudi Arabia</option>
                                                    <option value="192" data-select2-id="195">Senegal</option>
                                                    <option value="193" data-select2-id="196">Serbia</option>
                                                    <option value="194" data-select2-id="197">Seychelles</option>
                                                    <option value="195" data-select2-id="198">Sierra Leone</option>
                                                    <option value="196" data-select2-id="199">Singapore</option>
                                                    <option value="197" data-select2-id="200">Slovakia</option>
                                                    <option value="198" data-select2-id="201">Slovenia</option>
                                                    <option value="199" data-select2-id="202">Smaller Territories of the UK</option>
                                                    <option value="200" data-select2-id="203">Solomon Islands</option>
                                                    <option value="201" data-select2-id="204">Somalia</option>
                                                    <option value="202" data-select2-id="205">South Africa</option>
                                                    <option value="203" data-select2-id="206">South Georgia</option>
                                                    <option value="204" data-select2-id="207">South Sudan</option>
                                                    <option value="205" data-select2-id="208">Spain</option>
                                                    <option value="206" data-select2-id="209">Sri Lanka</option>
                                                    <option value="207" data-select2-id="210">Sudan</option>
                                                    <option value="208" data-select2-id="211">Suriname</option>
                                                    <option value="209" data-select2-id="212">Svalbard And Jan Mayen Islands</option>
                                                    <option value="210" data-select2-id="213">Swaziland</option>
                                                    <option value="211" data-select2-id="214">Sweden</option>
                                                    <option value="212" data-select2-id="215">Switzerland</option>
                                                    <option value="213" data-select2-id="216">Syria</option>
                                                    <option value="214" data-select2-id="217">Taiwan</option>
                                                    <option value="215" data-select2-id="218">Tajikistan</option>
                                                    <option value="216" data-select2-id="219">Tanzania</option>
                                                    <option value="217" data-select2-id="220">Thailand</option>
                                                    <option value="218" data-select2-id="221">Togo</option>
                                                    <option value="219" data-select2-id="222">Tokelau</option>
                                                    <option value="220" data-select2-id="223">Tonga</option>
                                                    <option value="221" data-select2-id="224">Trinidad And Tobago</option>
                                                    <option value="222" data-select2-id="225">Tunisia</option>
                                                    <option value="223" data-select2-id="226">Turkey</option>
                                                    <option value="224" data-select2-id="227">Turkmenistan</option>
                                                    <option value="225" data-select2-id="228">Turks And Caicos Islands</option>
                                                    <option value="226" data-select2-id="229">Tuvalu</option>
                                                    <option value="227" data-select2-id="230">Uganda</option>
                                                    <option value="228" data-select2-id="231">Ukraine</option>
                                                    <option value="229" data-select2-id="232">United Arab Emirates</option>
                                                    <option value="230" data-select2-id="233">United Kingdom</option>
                                                    <option value="231" data-select2-id="234">United States</option>
                                                    <option value="232" data-select2-id="235">United States Minor Outlying Islands</option>
                                                    <option value="233" data-select2-id="236">Uruguay</option>
                                                    <option value="234" data-select2-id="237">Uzbekistan</option>
                                                    <option value="235" data-select2-id="238">Vanuatu</option>
                                                    <option value="236" data-select2-id="239">Vatican City State (Holy See)</option>
                                                    <option value="237" data-select2-id="240">Venezuela</option>
                                                    <option value="238" data-select2-id="241">Vietnam</option>
                                                    <option value="239" data-select2-id="242">Virgin Islands (British)</option>
                                                    <option value="240" data-select2-id="243">Virgin Islands (US)</option>
                                                    <option value="241" data-select2-id="244">Wallis And Futuna Islands</option>
                                                    <option value="242" data-select2-id="245">Western Sahara</option>
                                                    <option value="243" data-select2-id="246">Yemen</option>
                                                    <option value="244" data-select2-id="247">Yugoslavia</option>
                                                    <option value="245" data-select2-id="248">Zambia</option>
                                                    <option value="246" data-select2-id="249">Zimbabwe</option>
                                                </select>
                                                 
                                            </div>
                                        </div>
                                        <div class="col-md-4 col-12">
                                            <div class="form-group mb-3">
                                                <label class="form-label">State<sub style="color:red">*</sub></label>
           <select  class="form-control"  id="state" name="state" required=""
            data-select2-id="state" tabindex="-1" aria-hidden="true">
            <option value="{{ $company->state }}" data-select2-id="{{ $company->state }}">{{ $company->state }}</option>
            <option value="3805" data-select2-id="327">Aberdeen</option>
            <option value="3806" data-select2-id="328">Aberdeenshire</option>
            <option value="3807" data-select2-id="329">Argyll</option>
            <option value="3808" data-select2-id="330">Armagh</option>
            <option value="3809" data-select2-id="331">Bedfordshire</option>
            <option value="3810" data-select2-id="332">Belfast</option>
            <option value="3811" data-select2-id="333">Berkshire</option>
            <option value="3812" data-select2-id="334">Birmingham</option>
            <option value="3813" data-select2-id="335">Brechin</option>
            <option value="3814" data-select2-id="336">Bridgnorth</option>
            <option value="3815" data-select2-id="337">Bristol</option>
            <option value="3816" data-select2-id="338">Buckinghamshire</option>
            <option value="3817" data-select2-id="339">Cambridge</option>
            <option value="3818" data-select2-id="340">Cambridgeshire</option>
            <option value="3819" data-select2-id="341">Channel Islands</option>
            <option value="3820" data-select2-id="342">Cheshire</option>
            <option value="3821" data-select2-id="343">Cleveland</option>
            <option value="3822" data-select2-id="344">Co Fermanagh</option>
            <option value="3823" data-select2-id="345">Conwy</option>
            <option value="3824" data-select2-id="346">Cornwall</option>
            <option value="3825" data-select2-id="347">Coventry</option>
            <option value="3826" data-select2-id="348">Craven Arms</option>
            <option value="3827" data-select2-id="349">Cumbria</option>
            <option value="3828" data-select2-id="350">Denbighshire</option>
            <option value="3829" data-select2-id="351">Derby</option>
            <option value="3830" data-select2-id="352">Derbyshire</option>
            <option value="3831" data-select2-id="353">Devon</option>
            <option value="3832" data-select2-id="354">Dial Code Dungannon</option>
            <option value="3833" data-select2-id="355">Didcot</option>
            <option value="3834" data-select2-id="356">Dorset</option>
            <option value="3835" data-select2-id="357">Dunbartonshire</option>
            <option value="3836" data-select2-id="358">Durham</option>
            <option value="3837" data-select2-id="359">East Dunbartonshire</option>
            <option value="3838" data-select2-id="360">East Lothian</option>
            <option value="3839" data-select2-id="361">East Midlands</option>
            <option value="3840" data-select2-id="362">East Sussex</option>
            <option value="3841" data-select2-id="363">East Yorkshire</option>
            <option value="3842" data-select2-id="364">England</option>
            <option value="3843" data-select2-id="365">Essex</option>
            <option value="3844" data-select2-id="366">Fermanagh</option>
            <option value="3845" data-select2-id="367">Fife</option>
            <option value="3846" data-select2-id="368">Flintshire</option>
            <option value="3847" data-select2-id="369">Fulham</option>
            <option value="3848" data-select2-id="370">Gainsborough</option>
            <option value="3849" data-select2-id="371">Glocestershire</option>
            <option value="3850" data-select2-id="372">Gwent</option>
            <option value="3851" data-select2-id="373">Hampshire</option>
            <option value="3852" data-select2-id="374">Hants</option>
            <option value="3853" data-select2-id="375">Herefordshire</option>
            <option value="3854" data-select2-id="376">Hertfordshire</option>
            <option value="3855" data-select2-id="377">Ireland</option>
            <option value="3856" data-select2-id="378">Isle Of Man</option>
            <option value="3857" data-select2-id="379">Isle of Wight</option>
            <option value="3858" data-select2-id="380">Kenford</option>
            <option value="3859" data-select2-id="381">Kent</option>
            <option value="3860" data-select2-id="382">Kilmarnock</option>
            <option value="3861" data-select2-id="383">Lanarkshire</option>
            <option value="3862" data-select2-id="384">Lancashire</option>
            <option value="3863" data-select2-id="385">Leicestershire</option>
            <option value="3864" data-select2-id="386">Lincolnshire</option>
            <option value="3865" data-select2-id="387">Llanymynech</option>
            <option value="3866" data-select2-id="388">London</option>
            <option value="3867" data-select2-id="389">Ludlow</option>
            <option value="3868" data-select2-id="390">Manchester</option>
            <option value="3869" data-select2-id="391">Mayfair</option>
            <option value="3870" data-select2-id="392">Merseyside</option>
            <option value="3871" data-select2-id="393">Mid Glamorgan</option>
            <option value="3872" data-select2-id="394">Middlesex</option>
            <option value="3873" data-select2-id="395">Mildenhall</option>
            <option value="3874" data-select2-id="396">Monmouthshire</option>
            <option value="3875" data-select2-id="397">Newton Stewart</option>
            <option value="3876" data-select2-id="398">Norfolk</option>
            <option value="3877" data-select2-id="399">North Humberside</option>
            <option value="3878" data-select2-id="400">North Yorkshire</option>
            <option value="3879" data-select2-id="401">Northamptonshire</option>
            <option value="3880" data-select2-id="402">Northants</option>
            <option value="3881" data-select2-id="403">Northern Ireland</option>
            <option value="3882" data-select2-id="404">Northumberland</option>
            <option value="3883" data-select2-id="405">Nottinghamshire</option>
            <option value="3884" data-select2-id="406">Oxford</option>
            <option value="3885" data-select2-id="407">Powys</option>
            <option value="3886" data-select2-id="408">Roos-shire</option>
            <option value="3888" data-select2-id="409">Sark</option>
            <option value="3889" data-select2-id="410">Scotland</option>
            <option value="3890" data-select2-id="411">Scottish Borders</option>
            <option value="3891" data-select2-id="412">Shropshire</option>
            <option value="3892" data-select2-id="413">Somerset</option>
            <option value="3893" data-select2-id="414">South Glamorgan</option>
            <option value="3894" data-select2-id="415">South Wales</option>
            <option value="3895" data-select2-id="416">South Yorkshire</option>
            <option value="3896" data-select2-id="417">Southwell</option>
            <option value="3897" data-select2-id="418">Staffordshire</option>
            <option value="3898" data-select2-id="419">Strabane</option>
            <option value="3899" data-select2-id="420">Suffolk</option>
            <option value="3900" data-select2-id="421">Surrey</option>
            <option value="3887" data-select2-id="422">SUSSEX</option>
            <option value="3901" data-select2-id="423">Sussex</option>
            <option value="3902" data-select2-id="424">Twickenham</option>
            <option value="3903" data-select2-id="425">Tyne and Wear</option>
            <option value="3904" data-select2-id="426">Tyrone</option>
            <option value="3905" data-select2-id="427">Utah</option>
            <option value="3906" data-select2-id="428">Wales</option>
            <option value="3907" data-select2-id="429">Warwickshire</option>
            <option value="3908" data-select2-id="430">West Lothian</option>
            <option value="3909" data-select2-id="431">West Midlands</option>
            <option value="3910" data-select2-id="432">West Sussex</option>
            <option value="3911" data-select2-id="433">West Yorkshire</option>
            <option value="3912" data-select2-id="434">Whissendine</option>
            <option value="3913" data-select2-id="435">Wiltshire</option>
            <option value="3914" data-select2-id="436">Wokingham</option>
            <option value="3915" data-select2-id="437">Worcestershire</option>
            <option value="3916" data-select2-id="438">Wrexham</option>
            <option value="3917" data-select2-id="439">Wurttemberg</option>
            <option value="3918" data-select2-id="440">Yorkshire</option>
        </select>

                                                
                                                 


                                            </div>
                                        </div>
                                        <div class="col-md-4 col-12">
                                            <div class="form-group mb-3">
                                                <label class="form-label">Post Code</label>
                                                <input class="form-control" type="text" maxlength="15" placeholder="" value="{{ $company->post_code }}" name="post_code" required="">
                                            </div>
                                        </div>

                                        <div class="col-md-4 col-12">
                                            <div class="form-group mb-3">
                                                <label class="form-label">Account Email<sub style="color:red">*</sub></label>
                                                <input class="form-control" type="email" placeholder="" name="account_email" value="{{ $company->account_email }}" required="">
                                            </div>
                                        </div>

                                        <div class="col-md-4 col-12">
                                            <div class="form-group mb-3">
                                                <label class="form-label">Support Email</label>
                                                <input class="form-control" type="email" name="support_email" value="{{ $company->support_email }}" placeholder="" required="">
                                            </div>
                                        </div>

                                        <div class="col-md-4 col-12">
                                            <div class="form-group mb-3">
                                                <label class="form-label">3D Secure Pin</label>
                                                <input class="form-control" type="text" placeholder="" value="{{ $company->secure_pin }}" name="secure_pin" required="">
                                            </div>
                                        </div>

                                        <div class="col-md-4 col-12">
                                            <div class="form-group mb-3">
                                                <label class="form-label">Contact No.<sub style="color:red">*</sub></label>
                                                <input class="form-control" type="text" name="contact_no" value="{{ $company->contact_no }}" maxlength="15" required="" placeholder="">
                                            </div>
                                        </div>

                                        <div class="col-md-4 col-12">
                                            <div class="form-group mb-3">
                                                <label class="form-label">Fax No</label>
                                                <input class="form-control" type="text" name="fax_no" value="{{ $company->fax_no }}" data-toggle="calendar" required="" placeholder="">
                                            </div>
                                        </div>

                                        <div class="col-md-4 col-12">
                                            <div class="form-group mb-3">
                                                <label class="form-label">ATOL No.</label>
                                                <input class="form-control" type="text" name="atol_no" value="{{ $company->atol_no }}" maxlength="15" placeholder="">
                                            </div>
                                        </div>

                                        <div class="col-md-4 col-12">
                                            <div class="form-group mb-3">
                                                <label class="form-label">Website</label>
                                                <input class="form-control" type="text" value="{{ $company->website }}" placeholder="" name="website">
                                            </div>
                                        </div>

                                        <div class="col-md-4 col-12">
                                            <div class="form-group mb-3">
                                                <label class="form-label">ATOL Holder Name</label>
                                                <input class="form-control" type="text" value="{{ $company->atol_holder_name }}" placeholder="" name="atol_holder_name">
                                            </div>
                                        </div>

                                        <div class="col-md-4 col-12">
                                            <div class="form-group mb-3">
                                                <label class="form-label">ABTA No.</label>
                                                <input class="form-control" type="text" value="{{ $company->abta_no }}" placeholder="" name="abta_no">
                                            </div>
                                        </div>

                                        <div class="col-md-4 col-12">
                                            <div class="form-group mb-3">
                                                <label class="form-label">IATA No.</label>
                                                <input class="form-control" type="text" value="{{ $company->iata_no }}" placeholder="" name="iata_no">
                                            </div>
                                        </div>

                                          <div class="col-md-4 col-12">
                                            <div class="form-group mb-3">
                                                <label class="form-label">API Username</label>
                                                <input class="form-control" value="{{ $company->api_username }}" type="text" placeholder="" name="api_username">
                                            </div>
                                        </div>

                                          <div class="col-md-4 col-12">
                                            <div class="form-group mb-3">
                                                <label class="form-label">API password</label>
                                                <input class="form-control" value="{{ $company->api_password }}" type="text" placeholder="" name="api_password">
                                            </div>
                                        </div>

                                          <div class="col-md-4 col-12">
                                            <div class="form-group mb-3">
                                                <label class="form-label">API PCC</label>
                                                <input class="form-control" value="{{ $company->api_pcc }}" type="text" placeholder="" name="api_pcc">
                                            </div>
                                        </div>

                                        <div class="col-md-4 col-12">
                                            <div class="form-group mb-3">
                                                <label class="form-label">Access Queue</label>
                                                <input class="form-control" value="{{ $company->access_queue }}" type="text" placeholder="" name="access_queue">
                                            </div>
                                        </div>

                                        <div class="col-sm-1">
                                            <div class="form-group mb-3">
                                                <label class="form-label">Status</label>
                                                <div class="c-choice c-choice--checkbox">
                                                    <input class="c-choice__input" id="chkCompanyStatus" name="status" type="checkbox" {{ ($company->status =='Y') ? 'checked' :''  }}  value="Y">
                                                    <label class="c-choice__label" for="chkCompanyStatus">Active</label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-sm-2">
                                            <div class="form-group mb-3">
                                                <label class="form-label">Price Breakup</label>
                                                <div class="c-choice c-choice--checkbox">
                                                    <input class="c-choice__input" id="chkPriceBreakUp" {{ ($company->price_breakup =='Y') ? 'checked' :''  }} value="Y" name="price_breakup" type="checkbox">
                                                    <label class="c-choice__label" for="chkPriceBreakUp">ISFlightPricePerPerson</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-group mb-3">
                                                <label class="form-label">Invoice Remarks</label>
                                                <textarea class="form-control" name="invoice_remarks" rows="8" placeholder="">{{ $company->invoice_remarks }}</textarea>
                                            </div>
                                        </div>
                                        <div class="col-md-4 col-12">
                                            <div class="form-group mb-3">
                                                <label class="form-label">Eticket Remarks</label>
                                                <textarea class="form-control" name="eticket_remarks" rows="8" placeholder="">{{ $company->eticket_remarks }}</textarea>
                                            </div>
                                        </div>
                                        <div class="col-md-4 col-12">
                                            <div class="form-group mb-3">
                                                <label class="form-label">Voucher Remarks</label>
                                                <textarea class="form-control" name="voucher_remarks" rows="8" placeholder="">{{ $company->voucher_remarks }}</textarea>
                                            </div>
                                        </div>
                                        <div class="col-sm-12">
                                            <div class="form-group mb-3">
                                                <h4 class="header">Company Logo</h4>
                                                <div class="form-group">
                                                    
                                                    <span class="img-upload-btn" onclick="$('#imgfileUpload').click()"><i class="fa fa-upload"
                                                            style="font-size:45px;float: left; margin-left: 20px;"></i></span>
                                                    <input type="file" name="image" id="imgfileUpload" class="upload-btn" accept="image/*">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-sm-12 mb15">
                                            <div class="btn-panel u-text-right">
                                                <button type="submit" class="c-btn c-btn--success saveUser">Save</button>
                                                <button type="reset" class="c-btn c-btn--danger resetUser">Reset</button>
                                            </div>
                                        </div>
                                
                            </div>
                           </div> 
                           </div>  

                        </div>

                       </form>      

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        function add() {
            $.ajax({
                url: "/supplier/create",
                success: function(data) {
                    $('#lg_modal_content').html(data);
                    $('#lg_modal').modal('show');
                }
            })
        }

        function edit(id) {
            $.ajax({
                url: '/supplier/edit/' + id,
                success: function(data) {
                    $('#lg_modal_content').html(data);
                    $('#lg_modal').modal('show');
                }
            })
        }

        function destroy(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "/supplier/delete",
                        type: 'POST',
                        data: {
                            "_token": "{{ csrf_token() }}",
                            "id": id
                        },
                        success: function(data) {
                            if (data.status == 200) {
                                Swal.fire('Deleted!', data.msg, 'success');
                                window.location.reload(true);
                            } else {
                                Swal.fire('Unable to delete!', data.msg, 'error');
                            }
                        }
                    });
                }
            })
        }

        function changeStatus(id, status) {
            $.ajax({
                type: "POST",
                data: {
                    _token: '{{ csrf_token() }}',
                    'status': status,
                    'id': id
                },
                url: '/supplier/change-status/' + id,
                success: function(data) {
                    Swal.fire({
                        title: 'Good job!',
                        text: 'Status Changed Sucessfully!',
                        icon: 'success',
                        showCancelButton: false,
                        confirmButtonColor: "#3085d6",
                        confirmButtonText: "OK"
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.reload();
                        }
                    });
                }
            });
        }
    </script>
@endsection
