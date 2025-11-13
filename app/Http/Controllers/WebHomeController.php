<?php

namespace App\Http\Controllers;

use App\Helpers\CurlHelper;
use App\Models\Agent;
use App\Models\Companies;
use App\Models\Booking;
use App\Models\Employee;
use App\Models\Folder;
use App\Models\Invoice;
use App\Models\InvoiceLog;
use App\Models\Location;
use App\Models\Passenger;
use App\Models\PassengerContact;
use App\Models\SubAgent;
use App\Models\Suppliers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

use function Laravel\Prompts\select;

class WebHomeController extends Controller
{

    public function __construct()
    {


        if(isset(Auth::user()->id))
        {

        
          $agent = Agent::where('id', Auth::user()->id)->first();

          $company = Companies::where('id', $agent->company_id)->first();

            $_SESSION['markup']=$agent->markup;
			$_SESSION['credit_limit']=$agent->credit_limit;
			$_SESSION['agency_name']= $agent->agency_name;
			$_SESSION['company_name']= $company->company_name;
			$_SESSION['company_logo']= $company->logo;
			$_SESSION['company_address']= $company->address;
			$_SESSION['company_country']= $company->country;
			$_SESSION['company_state']= $company->state;
			$_SESSION['company_postal_code']= $company->postal_code;
			$_SESSION['company_email']= $company->account_email;
			$_SESSION['company_contact_no']= $company->contact_no;
			$_SESSION['company_website']= $company->website;
			$_SESSION['company_fax_no']= $company->fax_no;
			$_SESSION['sabre_username']= $company->sabre_username;
			$_SESSION['sabre_password']= $company->sabre_password;
			$_SESSION['sabre_pcc']= $company->sabre_pcc;




            $this->baseURL='https://api.platform.sabre.com';

            $this->authdetail = [
            'user_id' => $company->sabre_username,
            'password' => $company->sabre_password,
            'pcc' => $company->sabre_pcc,
            'baseURL'=> 'https://api.platform.sabre.com'
            ];

           // print_r($this->authdetail);
            // $this->authdetail = [
            // 'user_id' => 'V1:950612:LQ5L:AA',
            // 'password' => 'I1R2A3R4',
            // 'pcc' => 'LQ5L',
            // 'baseURL'=> 'https://api.platform.sabre.com'
            // ];

            $this->PseudoCityCode="'.$company->sabre_pcc.'";
            $this->apikey =$this->getApiAuth();
        }
            
            $adult_passenger = isset($_REQUEST['adults']) ? $_REQUEST['adults'] : 0 ;
            $child_passenger = isset($_REQUEST['children']) ? $_REQUEST['children'] : 0 ;
            $infant_passenger = isset($_REQUEST['infants']) ? $_REQUEST['infants'] : 0 ;

            $this->PassengerCriteria ='';

            if($adult_passenger>0){
            $this->PassengerCriteria .='{
                        "Code": "ADT",
                        "Quantity": '.$adult_passenger.'
                    }';
            }

            if($child_passenger>0){
            if(!empty($this->PassengerCriteria)) {
                    $this->PassengerCriteria .= ',';
            } 
            $this->PassengerCriteria .='{
                        "Code": "CNN",
                        "Quantity": '.$child_passenger.'
                    }';
            }


            if($infant_passenger>0){
            if(!empty($this->PassengerCriteria)) {
                    $this->PassengerCriteria .= ',';
            }  
            $this->PassengerCriteria .='{
                        "Code": "INF",
                        "Quantity": '.$infant_passenger.'
                    }';
            }

    }

   

    public function index()
    {
        return view('front.content.index');
    }

    public function agentSignup()
    {
        return view('front.content.agent-signup');
    }

    public function travel()
    {
        // $agent = Agent::Where('user_id', Auth::user()->id)->first();
        // $agentsList = Agent::get();
        // $subagentList = SubAgent::Where('agent_id', $agent->id)->get();
        // $employeeList = Employee::Where('agent_id', $agent->id)->get();
        // $locations = Location::select('location', 'code')->get();
        // $suppliers = Suppliers::Where('status', 1)->get();
        // $invoiceLogs = InvoiceLog::orderBy('created_at', 'DESC')->get();
        // return view('admin.content.travel.index', compact('agentsList', 'subagentList', 'employeeList', 'locations', 'suppliers', 'invoiceLogs'));
    
        $agent = Agent::Where('id', Auth::user()->id)->first();
        $agentsList = Agent::get();
        $subagentList = SubAgent::Where('agent_id', $agent->id)->get();
        $employeeList = Employee::Where('agent_id', $agent->id)->get();
        $locations = Location::select('location', 'code')->get();
        $suppliers = Suppliers::Where('status', 1)->get();
        $invoiceLogs = InvoiceLog::orderBy('created_at', 'DESC')->get();
        return view('admin.content.travel.index', compact('agentsList', 'subagentList', 'employeeList', 'locations', 'suppliers', 'invoiceLogs'));
    }

    public function flights()
    {
        $locations = Location::Select('location', 'code')->get();
        return view('flight.content.flights.index', compact('locations'));
    }
    public function flightBooking(Request $request, $id)
    {
        $itenary_id =  $id;
        $flightData = Cache::get('flights');
        $flights = collect($flightData['FlightItinerary']);
        $params = session('params');
        $passengerCounts = [
            'ADT' => $params['adults'] ?? 0,
            'CHD' => $params['children'] ?? 0,
            'INF' => $params['infants'] ?? 0,
        ];
        $flight = $flights->where('ItineraryId', $itenary_id)->first();
        return view('flight.content.flights.booking', compact('flight', 'params', 'passengerCounts'));
    }
    public function flightFlexi()
    {
        return view('flight.content.flights.flexi');
    }
    public function flightListing(Request $request)
    {
        $headers = array(
            "Content-Type: application/json",
            "Accept-Encoding: gzip,deflate",
            "Accept: application/json",
            "M-IPAddress: <>",
            "SearchAccessToken: 7582839b2c904fb3b1c7f279fa84283f",
        );
        $url = 'http://mas.trippro.com/resources/v2/Flights/search';
        $flightData = (CurlHelper::makeCurlRequest('POST', $url, session('postFields'), $headers));
    
        Cache::forever('flights', $flightData);
        $locations = Location::Select('location', 'code')->get();
        $flights = collect($flightData['FlightItinerary']);
        $flight_count = $flights->count();
        $perPage = 10;
        $currentPage = LengthAwarePaginator::resolveCurrentPage();

        $currentItems = $flights instanceof Collection
            ? $flights->slice(($currentPage - 1) * $perPage, $perPage)->values()
            : collect();

        $paginatedFlights = new LengthAwarePaginator(
            $currentItems,
            $flights->count(),
            $perPage,
            $currentPage,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        function convertDurationToMinutes($duration)
        {
            $days = 0;
            $hours = 0;
            $minutes = 0;

            if (preg_match('/(\d+)D/', $duration, $matches)) {
                $days = (int) $matches[1];
            }
            if (preg_match('/(\d+)H/', $duration, $matches)) {
                $hours = (int) $matches[1];
            }
            if (preg_match('/(\d+)M/', $duration, $matches)) {
                $minutes = (int) $matches[1];
            }

            return ($days * 24 * 60) + ($hours * 60) + $minutes;
        }

        $shortestFlight = null;
        $minDuration = PHP_INT_MAX;
        $cheapestFlight = null;
        $leastPrice = PHP_INT_MAX;

        foreach ($flights as $flight) {
            if (isset($flight['Citypairs'][0]['Duration'])) {
                $duration = convertDurationToMinutes($flight['Citypairs'][0]['Duration']);
                if ($duration < $minDuration) {
                    $minDuration = $duration;
                    $shortestFlight = $flight;
                }
            }
            if (isset($flight['Fares'][0]['BaseFare'])) {
                $fare = $flight['Fares'][0]['BaseFare'];
                if ($fare < $leastPrice) {
                    $leastPrice = $fare;
                    $cheapestFlight = $flight;
                }
            }
        }
        $params = session('params');
        return view('flight.content.flights.listing',  ['params' => $params, 'flights' => $paginatedFlights, 'flight_count' => $flight_count, 'shortestFlight' => $shortestFlight, 'cheapestFlight' => $cheapestFlight, 'locations' => $locations]);
    }

    public function flightListingSabre(Request $request)
    {
         $headers = [
            "Content-Type: application/json",
            'Conversation-ID: 12345678',
            'Authorization: Bearer ' . $this->getApiAuth()
          
        ];

        $url = $this->baseURL.'/v5/offers/shop';
        $flightData = (CurlHelper::makeCurlRequest('POST', $url, session('postFields'), $headers));
    
        // echo session('postFields');
        // print_r($flightData);
        // die();
        // Cache::forever('flights', $flightData);
         $locations = Location::Select('location', 'code')->get();
        // $flights = collect($flightData['FlightItinerary']);
        // $flight_count = $flights->count();
        // $perPage = 10;
        // $currentPage = LengthAwarePaginator::resolveCurrentPage();

        // $currentItems = $flights instanceof Collection
        //     ? $flights->slice(($currentPage - 1) * $perPage, $perPage)->values()
        //     : collect();

        // $paginatedFlights = new LengthAwarePaginator(
        //     $currentItems,
        //     $flights->count(),
        //     $perPage,
        //     $currentPage,
        //     ['path' => $request->url(), 'query' => $request->query()]
        // );

        function convertDurationToMinutes($duration)
        {
            $days = 0;
            $hours = 0;
            $minutes = 0;

            if (preg_match('/(\d+)D/', $duration, $matches)) {
                $days = (int) $matches[1];
            }
            if (preg_match('/(\d+)H/', $duration, $matches)) {
                $hours = (int) $matches[1];
            }
            if (preg_match('/(\d+)M/', $duration, $matches)) {
                $minutes = (int) $matches[1];
            }

            return ($days * 24 * 60) + ($hours * 60) + $minutes;
        }

        $shortestFlight = null;
        $minDuration = PHP_INT_MAX;
        $cheapestFlight = null;
        $leastPrice = PHP_INT_MAX;
       
        // foreach ($flights as $flight) {
        //     if (isset($flight['Citypairs'][0]['Duration'])) {
        //         $duration = convertDurationToMinutes($flight['Citypairs'][0]['Duration']);
        //         if ($duration < $minDuration) {
        //             $minDuration = $duration;
        //             $shortestFlight = $flight;
        //         }
        //     }
        //     if (isset($flight['Fares'][0]['BaseFare'])) {
        //         $fare = $flight['Fares'][0]['BaseFare'];
        //         if ($fare < $leastPrice) {
        //             $leastPrice = $fare;
        //             $cheapestFlight = $flight;
        //         }
        //     }
        // }
        // $paginatedFlights=json_decode($flightData ,true);
        $flight_count=1000;
        $shortestFlight=[];
        $cheapestFlight=[];
         $paginatedFlights=$flightData;
        $params = session('params');
        return view('flight.content.flights.listing-sabre',  ['params' => $params, 'flight_data' => $paginatedFlights, 'flight_count' => $flight_count, 'shortestFlight' => $shortestFlight, 'cheapestFlight' => $cheapestFlight, 'locations' => $locations]);
    }

    public function getMoreFlights(Request $request)
    {
        $flightData = Cache::get('flights');
        $flights = collect($flightData['FlightItinerary']);
        $flight_count = $flights->count();
        $perPage = 10;
        $currentPage = LengthAwarePaginator::resolveCurrentPage();

        $currentItems = $flights instanceof Collection
            ? $flights->slice(($currentPage - 1) * $perPage, $perPage)->values()
            : collect();

        $paginatedFlights = new LengthAwarePaginator(
            $currentItems,
            $flights->count(),
            $perPage,
            $currentPage,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        $html = view('flight.parts.flight-listing-ajax', ['flights' => $paginatedFlights])->render();
        return response()->json(['html' => $html, 'status' => 200]);
    }
    public function getFlightDetails(Request $request)
    {
        $itenary_id =  $request->query('id');
        $flightData = Cache::get('flights');
        $flights = collect($flightData['FlightItinerary']);
        $flight = $flights->where('ItineraryId', $itenary_id)->first();
        $params = session('params');
        // dd($flight);
        $html = view('flight.parts.flight-details-ajax', compact('flight', 'params'))->render();
        return response()->json(['html' => $html, 'status' => 200]);
    }
    public function getBookingBanner(Request $request)
    {
        $itenary_id =  $request->query('id');
        $flightData = Cache::get('flights');
        $flights = collect($flightData['FlightItinerary']);
        $flight = $flights->where('ItineraryId', $itenary_id)->first();
        $html = view('flight.parts.flight-banner-ajax', compact('flight'))->render();
        return response()->json(['html' => $html, 'status' => 200]);
    }

    public function paxDetails(Request $request)
    {
        $params = $request->all();
        $paxDetails = [];
        $passengerIndex = 0;

        while (isset($params["passenger_type{$passengerIndex}"])) {
            if ($params["passenger_type{$passengerIndex}"]) {
                $paxDetails[] = [
                    "PaxType" => $params["passenger_type{$passengerIndex}"],
                    "Gender" => $params["title{$passengerIndex}"] == 'Mr.' ? 'M' : 'F',
                    "UserTitle" => $params["title{$passengerIndex}"],
                    "FirstName" => $params["first_name{$passengerIndex}"],
                    "LastName" => $params["last_name{$passengerIndex}"],
                    "DateOfBirth" => $params["dob{$passengerIndex}"],
                    "PassportNumber" => $params["pass_no{$passengerIndex}"] ?? '',
                    "CountryOfIssue" => $params["country_of_issue{$passengerIndex}"] ?? '',
                    "Nationality" => $params["nationality{$passengerIndex}"] ?? '',
                    "PassportIssueDate" => $params["issue_date{$passengerIndex}"] ?? '',
                    "PassportExpiryDate" => $params["expiry_date{$passengerIndex}"] ?? '',
                ];
            }
            $passengerIndex++;
        }

        $jsonData = [
            "ItineraryId" => $params['itenaryId'],
            "BookItineraryPaxDetail" => $paxDetails,
            "BookItineraryPaxContactInfo" => [
                "PhoneNumber" => $params['phone'],
                "AlternatePhoneNumber" => '',
                "Email" => $params['email'],
            ],
            "BookItineraryPaymentDetail" => [
                "PaymentType" => "HOLD"
            ],
            "BookItineraryBillingAddress" => [
                "Name" => $params["first_name0"] . ' ' . $params["last_name0"],
                "Address1" => $params['street'],
                "Address2" => $params['house_number'],
                "ZipCode" => $params['postal_code'],
                "City" => $params['city'],
                "Country" => $params['country'],
            ]
        ];

        $postFields = json_encode($jsonData);

        // dd($postFields);

        $headers = [
            "Content-Type: application/json",
            "Accept-Encoding: gzip,deflate",
            "Accept: application/json",
            "AccessToken: 1b0a77e2d1fd456085fcb659b32906aa",
        ];
        $url = 'https://map.trippro.com/resources/v2/Flights/bookItinerary';

        $flightData = CurlHelper::makeCurlRequest('POST', $url, $postFields, $headers);

        Log::info('API Request to Book Itinerary', [
            'response' => is_string($flightData) ? json_decode($flightData, true) : $flightData
        ]);
        if (is_string($flightData)) {
            $flightResponse = json_decode($flightData, true);
        } else {
            $flightResponse = $flightData;
        }
        // dd($flightData);
        if (isset($flightResponse['errorsList']['empty']) && $flightResponse['errorsList']['empty'] == false) {
            $errorText = $flightResponse['errorsList']['tperror'][0]['errorText'] ?? 'Unknown error';
            return response()->json(['status' => 500, 'message' => $errorText]);
        }
        $lastName = $paxDetails[0]['LastName'];
        $pnr = $flightResponse['PNR'];
        $jsonData = [
            "pnr" => $pnr,
            "lastName" => $lastName,
        ];
        $postFields = json_encode($jsonData);
        $headers = [
            "Content-Type: application/json",
            "Accept-Encoding: gzip,deflate",
            "Accept: application/json",
        ];
        $url = 'https://map.trippro.com/resources/api/v5/readPnrByPnr';

        $pnrData = CurlHelper::makeCurlRequest('POST', $url, $postFields, $headers);

        $user = User::Where('id', Auth::user()->id)->With('roles')->first();
        if ($user->roles[0]->name == 'agent') {
            $agent_id = $user->id;
        } elseif ($user->roles[0]->name == 'subagent') {
            $subagent = SubAgent::Where('user_id', $user->id)->first();
            $agent_id = $subagent->agent_id ?? null;
            $sub_agent_id = $user->id;
        } elseif ($user->roles[0]->name == 'employee') {
            $employee = Employee::Where('user_id', $user->id)->first();
            $agent_id = $employee->agent_id ?? null;
            $employee_id = $user->id;
        }


        $lastFolder = Folder::latest()->first();

        if ($lastFolder) {
            $lastFolderId = (int) substr($lastFolder->folder_no, 2);
            $newFolderId = 'DT' . str_pad($lastFolderId + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $newFolderId = "DT0001";
        }

        $folder = new Folder();
        $folder->folder_no = $newFolderId;
        $folder->save();
        $booking = new Booking;
        $booking->folder_id = $folder->id;
        $booking->order_id = rand(100000, 999999);
        $booking->booked_by = $user->id;
        $booking->agent_id = $agent_id ?? null;
        $booking->sub_agent_id = $sub_agent_id ?? null;
        $booking->employee_id = $employee_id ?? null;
        $booking->mode = 'self';
        // $booking->first_name = $params["first_name0"];
        // $booking->last_name = $params["last_name0"];
        // $booking->pax_info = $postFields;
        $booking->booking_details = json_encode($pnrData);
        $save =  $booking->save();
        if ($save) {
            foreach ($paxDetails as $p) {
                $paxDetail = new Passenger();
                $paxDetail->booking_id = $booking->id;
                $paxDetail->pax_type = $p['PaxType'];
                $paxDetail->gender = $p['Gender'];
                $paxDetail->user_title = $p['UserTitle'];
                $paxDetail->first_name = $p['FirstName'];
                $paxDetail->last_name = $p['LastName'];
                $paxDetail->dob = $p['DateOfBirth'];
                $paxDetail->passport_number = $p['PassportNumber'];
                $paxDetail->country_of_issue = $p['CountryOfIssue'];
                $paxDetail->nationality = $p['Nationality'];
                $paxDetail->passport_issue_date = $p['PassportIssueDate'];
                $paxDetail->Passport_expiry_date = $p['PassportExpiryDate'];
                $paxDetail->save();
            }
            $paxContact = new PassengerContact();
            $paxContact->booking_id = $booking->id;
            $paxContact->phone_number = $params['phone'];
            $paxContact->alternate_phone_number = '';
            $paxContact->email = $params['email'];
            // "BookItineraryBillingAddress" => [
            //     "Name" => $params["first_name0"] . ' ' . $params["last_name0"],
            //     "Address1" => $params['street'],
            //     "Address2" => $params['house_number'],
            //     "ZipCode" => $params['postal_code'],
            //     "City" => $params['city'],
            //     "Country" => $params['country'],
            // ]
            $paxContact->billing_address = $params['street'] . ', ' . $params['house_number'] . ', ' . $params['postal_code'] . ', ' . $params['city'] . ', ' . $params['country'];
            $paxContact->save();

            $log = new InvoiceLog();
            $log->user_id = Auth::user()->id;
            $log->action = 'New booking';
            $log->details = 'New booking created with folder No.:' . $folder->folder_no;
            $log->save();
            return response()->json(['status' => 200, 'message' => 'Booking Successful']);
        } else {
            return response()->json(['status' => 500, 'message' => 'Booking Failed']);
        }
    }

    public function flightMulticityListing()
    {
        return view('flight.content.flights.multicity');
    }
    public function flightSearch()
    {
        return view('flight.content.flights.search');
    }
    public function hotels()
    {
        return view('flight.content.hotels');
    }
    public function flightsHotels()
    {
        return view('flight.content.flights.hotels');
    }
    public function transfer()
    {
        return view('flight.content.transfer');
    }
    public function umrah()
    {
        return view('flight.content.umrah');
    }
    public function contact()
    {
        return view('flight.content.contact');
    }
    public function login()
    {
        return view('flight.content.login');
    }
    public function agentLogin()
    {
        return view('flight.content.agent-login');
    }
    public function signUp()
    {
        return view('flight.content.signup');
    }
    public function newAgentSignUp()
    {
        return view('flight.content.agent-signup');
    }
    public function profile()
    {
        return view('flight.content.profile');
    }
    public function hotelIndex()
    {
        return view('flight.content.hotel.index');
    }
    public function hotelDetails()
    {
        return view('flight.content.hotel.details');
    }
    public function hotelBooking()
    {
        return view('flight.content.hotel.booking');
    }
    public function booking()
    {
        return view('flight.content.booking');
    }

    public function flightList(Request $request)
    {
        $params = $request;
        if ($params['journey_type'] == 'one-way') {
            $jsonData = [
                "CurrencyInfo" => [
                    "CurrencyCode" => "GBP"
                ],
                "PaxDetails" => [
                    "NoOfAdults" => [
                        "count" => $params['adults']
                    ],
                    "NoOfInfants" => [
                        "count" => $params['infants'],
                        "age" => "0"
                    ],
                    "NoOfChildren" => [
                        "count" => $params['children'],
                        "age" => "0"
                    ]
                ],
                "OriginDestination" => [
                    [
                        "DepartureTime" => $params['departure-date'],
                        "DepartureLocationCode" => $params['source'],
                        "ArrivalLocationCode" => $params['destination'],
                        "CabinClass" => $params['seat']
                    ]
                ],
                "Incremental" => "false"
            ];
        } else if ($params['journey_type'] = 'round-trip') {
            $jsonData = [
                "CurrencyInfo" => [
                    "CurrencyCode" => "GBP"
                ],
                "PaxDetails" => [
                    "NoOfAdults" => [
                        "count" => $params['adults']
                    ],
                    "NoOfInfants" => [
                        "count" => $params['infants'],
                        "age" => "0"
                    ],
                    "NoOfChildren" => [
                        "count" => $params['children'],
                        "age" => "0"
                    ]
                ],
                "OriginDestination" => [
                    [
                        "DepartureTime" => $params['departure-date'],
                        "DepartureLocationCode" => $params['source'],
                        "ArrivalLocationCode" => $params['destination'],
                        "CabinClass" => $params['seat']
                    ],
                    [
                        "DepartureTime" => $params['return-date'],
                        "DepartureLocationCode" => $params['destination'],
                        "ArrivalLocationCode" => $params['source'],
                        "CabinClass" => $params['seat']
                    ]
                ],
                "Incremental" => "false"
            ];
        } else if ($params['journey_type'] = 'multi-city') {
            $jsonData = [
                "CurrencyInfo" => [
                    "CurrencyCode" => "GBP"
                ],
                "PaxDetails" => [
                    "NoOfAdults" => [
                        "count" => $params['adults']
                    ],
                    "NoOfInfants" => [
                        "count" => $params['infants'],
                        "age" => "0"
                    ],
                    "NoOfChildren" => [
                        "count" => $params['children'],
                        "age" => "0"
                    ]
                ],
                "OriginDestination" => [
                    [
                        "DepartureTime" => $params['departure-date'],
                        "DepartureLocationCode" => $params['source'],
                        "ArrivalLocationCode" => $params['destination'],
                        "CabinClass" => $params['seat']
                    ],
                    [
                        "DepartureTime" => $params['return-date'],
                        "DepartureLocationCode" => $params['destination'],
                        "ArrivalLocationCode" => $params['source'],
                        "CabinClass" => $params['seat']
                    ]
                ],
                "Incremental" => "false"
            ];
        }

        // dd($jsonData);
        $postFields = json_encode($jsonData);
        // session()->forget('flights');
        // dd($flights);
        $paramFields = $request->only(['adults', 'infants', 'children', 'departure-date', 'source', 'destination', 'seat', 'journey_type', 'direct-flight', 'flexi-flight', 'text']);
        session(['postFields' => $postFields, 'params' => $paramFields]);
        // Cache::put('flights', $flights, 3600);
        return response()->json(['status' => 200, 'url' => '/flight-listing']);
        // return response ('flight.content.flights.listing', compact('flights'));
    }


    public function flightListSabre(Request $request)
    {
        $params = $request;

        $datetime = \DateTime::createFromFormat('d/m/Y', $params['departure-date']);
        $departuredate = $datetime->format('Y-m-d');
        if ($params['journey_type'] == 'one-way') {

            $jsonData = '{
                    "OTA_AirLowFareSearchRQ": {
                        "Version": "5",
                        "POS": {
                            "Source": [
                                {
                                    "PseudoCityCode": "'.$this->PseudoCityCode.'",
                                    "RequestorID": {
                                        "Type": "1",
                                        "ID": "1",
                                        "CompanyName": {
                                            "Code": "TN"
                                        }
                                    }
                                }
                            ]
                        },
                        "OriginDestinationInformation": [
                            {
                                "RPH": "1",
                                "DepartureDateTime": "'.$departuredate.'T00:00:00",
                                "OriginLocation": {
                                    "LocationCode": "'.$params['source'].'"
                                },
                                "DestinationLocation": {
                                    "LocationCode": "'.$params['destination'].'"
                                }
                            }
                        ],
                        "TravelPreferences": {
                            "TPA_Extensions": {
                                "DataSources": {
                                    "NDC": "Disable",
                                    "ATPCO": "Enable",
                                    "LCC": "Enable"
                                }
                            }
                        },
                        "TravelerInfoSummary": {
                            "AirTravelerAvail": [
                                {
                                    "PassengerTypeQuantity": [
                                        '.$this->PassengerCriteria.'
                                    ]
                                }
                            ],
                            "PriceRequestInformation": {
                                "TPA_Extensions": {
                                    "BrandedFareIndicators": {
                                        "MultipleBrandedFares": true
                                    }
                                }
                            }
                        },
                        "TPA_Extensions": {
                            "IntelliSellTransaction": {
                                "RequestType": {
                                    "Name": "200ITINS"
                                }
                            }
                        }
                    }
                }';

           
        } else if ($params['journey_type'] = 'round-trip') {
            $jsonData = [
                "CurrencyInfo" => [
                    "CurrencyCode" => "GBP"
                ],
                "PaxDetails" => [
                    "NoOfAdults" => [
                        "count" => $params['adults']
                    ],
                    "NoOfInfants" => [
                        "count" => $params['infants'],
                        "age" => "0"
                    ],
                    "NoOfChildren" => [
                        "count" => $params['children'],
                        "age" => "0"
                    ]
                ],
                "OriginDestination" => [
                    [
                        "DepartureTime" => $params['departure-date'],
                        "DepartureLocationCode" => $params['source'],
                        "ArrivalLocationCode" => $params['destination'],
                        "CabinClass" => $params['seat']
                    ],
                    [
                        "DepartureTime" => $params['return-date'],
                        "DepartureLocationCode" => $params['destination'],
                        "ArrivalLocationCode" => $params['source'],
                        "CabinClass" => $params['seat']
                    ]
                ],
                "Incremental" => "false"
            ];
        } else if ($params['journey_type'] = 'multi-city') {
            $jsonData = [
                "CurrencyInfo" => [
                    "CurrencyCode" => "GBP"
                ],
                "PaxDetails" => [
                    "NoOfAdults" => [
                        "count" => $params['adults']
                    ],
                    "NoOfInfants" => [
                        "count" => $params['infants'],
                        "age" => "0"
                    ],
                    "NoOfChildren" => [
                        "count" => $params['children'],
                        "age" => "0"
                    ]
                ],
                "OriginDestination" => [
                    [
                        "DepartureTime" => $params['departure-date'],
                        "DepartureLocationCode" => $params['source'],
                        "ArrivalLocationCode" => $params['destination'],
                        "CabinClass" => $params['seat']
                    ],
                    [
                        "DepartureTime" => $params['return-date'],
                        "DepartureLocationCode" => $params['destination'],
                        "ArrivalLocationCode" => $params['source'],
                        "CabinClass" => $params['seat']
                    ]
                ],
                "Incremental" => "false"
            ];
        }

        // dd($jsonData);
        //$postFields = json_encode($jsonData);
          $postFields = $jsonData;
        // session()->forget('flights');
        // dd($flights);
        $paramFields = $request->only(['adults', 'infants', 'children', 'departure-date', 'source', 'destination', 'seat', 'journey_type', 'direct-flight', 'flexi-flight', 'text']);
        session(['postFields' => $postFields, 'params' => $paramFields]);
        // Cache::put('flights', $flights, 3600);
        return response()->json(['status' => 200, 'url' => '/flight-listing-sabre']);
        // return response ('flight.content.flights.listing', compact('flights'));
    }

    
public function getApiAuth()
{

    $accessToken ="";
    $baseURL='https://api.platform.sabre.com';
    $credential = [
        'user_id' => $this->authdetail['user_id'],
        'password' => $this->authdetail['password'],
        'pcc' => $this->authdetail['pcc']
    ];

    // $credential = [
    //     'user_id' => 'V1:950612:LQ5L:AA',
    //     'password' => 'I1R2A3R4',
    //     'pcc' => 'LQ5L'
    // ];
    $PseudoCityCode=$this->authdetail['pcc'];
    
    $saberUrl =$baseURL.'/v2/auth/token';
    $credentials =$credential;

    
        
    $base64EncodeConcat =base64_encode(base64_encode($credentials['user_id']) . ':' . base64_encode($credentials['password']));

    $curl = curl_init($saberUrl);


    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_HTTPHEADER, array(
    'Content-Type: application/x-www-form-urlencoded',
    'Authorization: Basic ' . $base64EncodeConcat
    ));

    curl_setopt($curl, CURLOPT_POSTFIELDS, "grant_type=client_credentials");

    $response = curl_exec($curl);

    curl_close($curl);

    $data = json_decode($response, true);

    if(isset($data['access_token']))
    {
         $accessToken=$data['access_token'];

    }else{
        $accessToken='';
    }
   
 
    return $accessToken;

}

    public function retrievePnr_sabre(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'pnr.*' => 'required|string',
            'last_name.*' => 'required|string',
        ]);
        if ($validator->fails()) {
            return response()->json(['msg' => $validator->errors()], 500);
        }
        $formData = $request->all();
        // $jsonData = [
        //     "pnr" => $formData['pnr'][0],
        //     "lastName" => $formData['last_name'][0],
        // ];

        

$jsonData='{
  "confirmationId": "'.$formData['pnr'][0].'",
  "bookingSource": "SABRE",
  "targetPcc": "LQ5L",
  "givenName": "",
  "middleName": "",
  "surname": "'.$formData['last_name'][0].'",
  "returnOnly": [
    "FLIGHTS"
  ],
  "extraFeatures": {
    "returnFrequentRenter": false,
    "returnWalletFormsOfPayment": false,
    "returnFiscalId": false,
    "returnEmptySeatObjects": true
  },
  "unmaskPaymentCardNumbers": false
}';


$jsonData='{
  "confirmationId": "JCEMGM",
  "bookingSource": "SABRE",
  "targetPcc": "LQ5L",
  "givenName": "",
  "middleName": "",
  "surname": "AHMED",
  "returnOnly": [
    "FLIGHTS"
  ],
  "extraFeatures": {
    "returnFrequentRenter": false,
    "returnWalletFormsOfPayment": false,
    "returnFiscalId": false,
    "returnEmptySeatObjects": true
  },
  "unmaskPaymentCardNumbers": false
}';

        // $postFields = json_encode($jsonData);

         $postFields = $jsonData;
        // $headers = [
        //     "Content-Type: application/json",
        //     "Accept-Encoding: gzip,deflate",
        //     'Authorization: Bearer ' . $this->getApiAuth(),
          
        // ];

         $headers = [
            "Content-Type: application/json",
            'Conversation-ID: 12345678',
            'Authorization: Bearer ' . $this->getApiAuth()
          
        ];

        $url = 'https://api.platform.sabre.com/v1/trip/orders/getBooking';
     //   echo $this->getApiAuth();
        $pnrData = CurlHelper::makeCurlRequest('POST', $url, $postFields, $headers);
        Session::put('pnrData', $pnrData);
        //$existingBooking = Booking::Where('booking_details->PNR',$formData['pnr'][0])->first();
       $existingBooking ='';
        if ($existingBooking) {
            return response()->json(['status' => 200, 'msg' => 'Booking Already Exists', 'pnrData' => $pnrData]);
        } else {
            return response()->json(['status' => 200, 'msg' => 'New Booking '.json_encode($pnrData), 'pnrData' => $pnrData]);
        }
    }

    

     public function voidBooking(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'pnr.*' => 'required|string'
             
        ]);
        if ($validator->fails()) {
            return response()->json(['msg' => $validator->errors()], 500);
        }
        $formData = $request->all();

        

        if($formData['supplier_type'][0]=='Mondee'){

          

        }else{
                

        $jsonData='{
        "confirmationId": "'.$formData['pnr'][0].'",
        "bookingSource": "SABRE",
        "targetPcc": "'.$this->authdetail['pcc'].'",
        "cancelAll": true         
         }';


        // $postFields = json_encode($jsonData);

          $postFields = $jsonData;
         

         $headers = [
            "Content-Type: application/json",
            'Conversation-ID: 12345678',
            'Authorization: Bearer ' . $this->getApiAuth()
          
        ];

        $url = $this->authdetail['baseURL'].'/v1/trip/orders/cancelBooking';
    
        $pnrData = CurlHelper::makeCurlRequest('POST', $url, $postFields, $headers);
        Session::put('pnrData', $pnrData);
        
        $existingBooking ='';
        if ($existingBooking) {
            return response()->json(['status' => 200, 'supplier_type'=>'Sabre', 'msg' => 'Booking Already Exists', 'pnrData' => $pnrData]);
        } else {
           // return response()->json(['status' => 200, 'supplier_type'=>'Sabre', 'msg' => 'New Booking '.json_encode($pnrData), 'pnrData' => $pnrData]);
           if(isset($pnrData['errors']))
           {
                return response()->json(['status' => 200, 'supplier_type'=>'Sabre', 'msg' => $pnrData['errors'][0]['type'], 'pnrData' => $pnrData]);

           }else{

             
                return response()->json(['status' => 200, 'supplier_type'=>'Sabre', 'msg' => 'Booking is cancelled successfully.'.isset($pnrData['status']) ?? '', 'pnrData' => $pnrData]);
           }
            

        }


        }

        


    }


    public function retrievePnr(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'pnr.*' => 'required|string',
            'last_name.*' => 'required|string',
        ]);
        if ($validator->fails()) {
            return response()->json(['msg' => $validator->errors()], 500);
        }
        $formData = $request->all();

        $jsonData = [
            "supplierType" => $formData['supplier_type'][0],
            "pnr" => $formData['pnr'][0],
            "lastName" => $formData['last_name'][0],
        ];
        $postFields = json_encode($jsonData);

        if($formData['supplier_type'][0]=='Mondee'){

            $headers = [
                "Content-Type: application/json",
                "Accept-Encoding: gzip,deflate",
                "Accept: application/json",
            ];
            $url = 'https://map.trippro.com/resources/api/v5/readPnrByPnr';

            $pnrData = CurlHelper::makeCurlRequest('POST', $url, $postFields, $headers);
            Session::put('pnrData', $pnrData);
        // $existingBooking = Booking::Where('booking_details->PNR', $pnrData['Pnr'])->first();
            $existingBooking =   Booking::Where('booking_details', 'like', '%"PNR":"'.$pnrData['Pnr'].'"%')->first();
            if ($existingBooking) {
                return response()->json(['status' => 200, 'supplier_type'=>'Mondee', 'msg' => 'Booking Already Exists', 'pnrData' => $pnrData]);
            } else {
                return response()->json(['status' => 200, 'supplier_type'=>'Mondee', 'msg' => 'New Booking', 'pnrData' => $pnrData]);
            }

        }else{

                 

        $jsonData='{
        "confirmationId": "'.$formData['pnr'][0].'",
        "bookingSource": "SABRE",
        "targetPcc": "'.$this->authdetail['pcc'].'",
        "givenName": "",
        "middleName": "",
        "surname": "'.$formData['last_name'][0].'",
        "returnOnly": [
          "FLIGHTS"
        ],
        "extraFeatures": {
          "returnFrequentRenter": false,
          "returnWalletFormsOfPayment": false,
          "returnFiscalId": false,
          "returnEmptySeatObjects": true
        },
        "unmaskPaymentCardNumbers": false
      }';


        // $postFields = json_encode($jsonData);

          $postFields = $jsonData;
         

         $headers = [
            "Content-Type: application/json",
            'Conversation-ID: 12345678',
            'Authorization: Bearer ' . $this->getApiAuth()
          
        ];

        $url = $this->authdetail['baseURL'].'/v1/trip/orders/getBooking';
    
        $pnrData = CurlHelper::makeCurlRequest('POST', $url, $postFields, $headers);
        Session::put('pnrData', $pnrData);
        
        $existingBooking ='';
        if ($existingBooking) {
            return response()->json(['status' => 200, 'supplier_type'=>'Sabre', 'msg' => 'Booking Already Exists', 'pnrData' => $pnrData]);
        } else {
           // return response()->json(['status' => 200, 'supplier_type'=>'Sabre', 'msg' => 'New Booking '.json_encode($pnrData), 'pnrData' => $pnrData]);
           if(isset($pnrData['errors']))
           {
                return response()->json(['status' => 200, 'supplier_type'=>'Sabre', 'msg' => $pnrData['errors'][0]['type'], 'pnrData' => $pnrData]);

           }else{

             
                return response()->json(['status' => 200, 'supplier_type'=>'Sabre', 'msg' => 'New Booking '.isset($pnrData['status']) ?? '', 'pnrData' => $pnrData]);
           }
            

        }


        }

        


    }
}
