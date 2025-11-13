<?php

namespace App\Http\Controllers;

use App\Models\Agent;
use App\Models\Booking;
use App\Models\FlightBooking;
use App\Models\Companies;
use App\Models\AccessQueue;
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
use DateTime;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use setasign\Fpdi\Fpdi;

class BookingController extends Controller
{

    
    public function index()
    {
        $userId = Auth::user()->id;
        $agentId = Agent::Where('id', $userId)->first();
        $bookings = Booking::Where('agent_id', $userId)->where('mode', 'Retrieve Pnr')->With(['folder', 'passengers', 'contact','flightBookingDetails'])->orderBy('id', 'desc')->get();
       // $bookings = Booking::with('folder', 'passengers', 'contact','flightBookingDetails','hotelBookingDetails', 'transportBookingDetails', 'umrahBookingDetails', 'getBookingInvoce')->where('agent_id', $userId)->first();

        // $bookings = Booking::Where('agent_id', $agentId->user_id)->With(['folder', 'passengers', 'contact'])->get();
        $subagentList = SubAgent::Where('agent_id', $agentId->id)->get();
        $employeeList = Employee::Where('agent_id', $agentId->id)->get();
        return view('admin.content.bookings.index', compact('bookings', 'agentId', 'subagentList', 'employeeList'));
    }

     public function bookings_new()
    {
        $userId = Auth::user()->id;
        $agentId = Agent::Where('id', $userId)->first();
      //  $bookings = Booking::Where('agent_id', $userId)->With(['folder', 'passengers', 'contact','flightBookingDetails','hotelBookingDetails', 'transportBookingDetails', 'umrahBookingDetails', 'getBookingInvoce'])->get();
       // $bookings = Booking::with('folder', 'passengers', 'contact','flightBookingDetails','hotelBookingDetails', 'transportBookingDetails', 'umrahBookingDetails', 'getBookingInvoce')->where('agent_id', $userId)->first();

        // $bookings = Booking::Where('agent_id', $agentId->user_id)->With(['folder', 'passengers', 'contact'])->get();
        $subagentList = SubAgent::Where('agent_id', $agentId->id)->get();
        $employeeList = Employee::Where('agent_id', $agentId->id)->get();

         
       // $query = FlightBooking::query();
        // $query->where('agent_id', $userId );

       //  $query->with('bookingInvoices')->orderBy('id', 'desc')->get();
         
      
      //  $bookings = $query->with('bookingInvoices')->orderBy('id', 'desc')->get();

      $bookings =  $query = FlightBooking::join('bookings', 'bookings.id', '=', 'flight_bookings.booking_id')
    ->where('bookings.agent_id', $userId)
    ->select('flight_bookings.*', 'bookings.*')
    ->get();

      $totalRecords = $query->count();


   

        return view('admin.content.bookings-new.index', compact('bookings', 'agentId', 'subagentList', 'employeeList'));
    }

    public function bookings_subagent()
    {
        $userId = Auth::user()->id;
        
        $agentId = Agent::Where('id', $userId)->first();
        
        $agentIds = Agent::Where('agent_id', $userId)->pluck('id');

       

        $bookings = Booking::whereIn('agent_id',  $agentIds)->With(['folder', 'passengers', 'contact'])->get();

//        $bookings = Booking::Where('agent_id', $agentId->user_id)->With(['folder', 'passengers', 'contact'])->get();
        $subagentList = SubAgent::Where('agent_id', $agentId->id)->get();
        $employeeList = Employee::Where('agent_id', $agentId->id)->get();
        return view('admin.content.bookings.subagent', compact('bookings', 'agentId', 'subagentList', 'employeeList'));
    }

    


    public function SessionCreateRQ()
    {

           $userId = Auth::user()->id;
           $agentId = Agent::Where('id', $userId)->first();

           $company = Companies::where('id', $agentId->company_id)->first();
           $sabre_username_arr= explode(":",$company->sabre_username);
            
            $curl = curl_init();

            curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://webservices.platform.sabre.com/v2/SessionCreateRQ',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS =>'<SOAP-ENV:Envelope xmlns:SOAP-ENV="http://schemas.xmlsoap.org/soap/envelope/">
                <SOAP-ENV:Header>
                    <MessageHeader xmlns="http://www.ebxml.org/namespaces/messageHeader">
                        <From>
                            <PartyId>Agency</PartyId>
                        </From>
                        <To>
                            <PartyId>Sabre_API</PartyId>
                        </To>
                        <ConversationId>2021.01.DevStudio</ConversationId>
                        <Action>SessionCreateRQ</Action>
                    </MessageHeader>
                    <Security xmlns="http://schemas.xmlsoap.org/ws/2002/12/secext">
                        <UsernameToken>
                            <Username>'.$sabre_username_arr[1].'</Username>
                            <Password>'.$company->sabre_password.'</Password>
                            <Organization>'.$company->sabre_pcc.'</Organization>
                            <Domain>DEFAULT</Domain>
                        </UsernameToken>
                    </Security>
                </SOAP-ENV:Header>
                <SOAP-ENV:Body>
                    <SessionCreateRQ returnContextID="true" Version="1.0.0" xmlns="http://www.opentravel.org/OTA/2002/11"/>
                </SOAP-ENV:Body>
            </SOAP-ENV:Envelope>',
            CURLOPT_HTTPHEADER => array(
                'Content-Type: text/xml'    
            ),
            ));

            $response = curl_exec($curl);

            curl_close($curl);
            //echo $response;
            $xml = simplexml_load_string($response);

             
            $xml->registerXPathNamespace('wsse', 'http://schemas.xmlsoap.org/ws/2002/12/secext');

             
            $token = (string) $xml->xpath('//wsse:BinarySecurityToken')[0];

            return $token;

    }

    public function accessQueue()
    {
         $token = $this->SessionCreateRQ();
      
        $userId = Auth::user()->id;
        $agentId = Agent::Where('id', $userId)->first();

        $company = Companies::where('id', $agentId->company_id)->first();

        //$bookings = Booking::Where('agent_id', $agentId->user_id)->With(['folder', 'passengers', 'contact'])->get();
        $subagentList = SubAgent::Where('agent_id', $agentId->id)->get();
        $employeeList = Employee::Where('agent_id', $agentId->id)->get();

        $curl = curl_init();

        

        curl_setopt_array($curl, array(
        CURLOPT_URL => 'https://webservices.platform.sabre.com/v2/QueueAccessLLSRQ',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS =>'
            <SOAP-ENV:Envelope xmlns:SOAP-ENV="http://schemas.xmlsoap.org/soap/envelope/"> 
            <SOAP-ENV:Header><MessageHeader xmlns="http://www.ebxml.org/namespaces/messageHeader">
            <From><PartyId>Agency</PartyId></From><To><PartyId>SWS</PartyId></To><ConversationId>2021.01.DevStudio</ConversationId>
            <Action>QueueAccessLLSRQ</Action></MessageHeader>
            <Security xmlns="http://schemas.xmlsoap.org/ws/2002/12/secext">
            <BinarySecurityToken EncodingType="Base64Binary" valueType="String">
            '.$token.'
            </BinarySecurityToken></Security></SOAP-ENV:Header><SOAP-ENV:Body>
        
            <QueueAccessRQ ReturnHostCommand="true" Version="2.1.0" xmlns="http://webservices.sabre.com/sabreXML/2011/10">
            <QueueIdentifier Number="88" PseudoCityCode="'.$company->sabre_pcc.'">
                <List Ind="true" PrimaryPassenger="true"/>
            </QueueIdentifier>
        </QueueAccessRQ>
            </SOAP-ENV:Body>
        </SOAP-ENV:Envelope>',
        CURLOPT_HTTPHEADER => array(
            'Content-Type: text/xml' 
        )
        ));

        $response = curl_exec($curl);

        curl_close($curl);

        $xml = simplexml_load_string($response);
 
        $xml->registerXPathNamespace('soap-env', 'http://schemas.xmlsoap.org/soap/envelope/');
        $xml->registerXPathNamespace('q', 'http://webservices.sabre.com/sabreXML/2011/10');
        $lines = $xml->xpath('//q:QueueAccessRS/q:Line');

        $bookings = [];
        foreach ($lines as $line) {
            $passengerName = (string)$line->PassengerName;
            $uniqueID      = (string)$line->UniqueID['ID'];
            $dateTime      = (string)$line->DateTime;
            $agentSine     = (string)$line->POS->Source['AgentSine'];
            $formattedDate = Carbon::parse($dateTime)->format('d-M-Y h:i A'); 

            $passengerName = str_replace("/", " ",  $passengerName);

            $bookings[] = [
                'PassengerName' => $passengerName,
                'UniqueID'      => $uniqueID,
                'AgentSine'     => $agentSine,
                'DateTime'      => $formattedDate
            ];

        // echo "<br>PassengerName: $passengerName | UniqueID: $uniqueID | AgentSine: $agentSine | DateTime: $dateTime\n";

        }

        
       

        
        
        return view('admin.content.bookings.queue', compact('bookings', 'agentId', 'subagentList', 'employeeList'));
    }

    public function filter(Request $request)
    {
        $booked_by = $request->input('booked_by');
        $status = $request->input('status');
        $pay_status = $request->input('pay_status');
        $airline_pnr = $request->input('airline_pnr');
        $folder_no = $request->input('folder_no');
        $order_no = $request->input('order_no');
        $lead_passenger = $request->input('lead_passenger');
        $passenger_email = $request->input('passenger_email');
        $passenger_phone = $request->input('passenger_phone');
        $passenger_post_code = $request->input('passenger_post_code');
        $any_pax = $request->input('any_pax');
        $invoice_no = $request->input('invoice_no');
        $invoice_date_range = $request->input('invoice_date_range');
        $invoice_amt_frm = $request->input('invoice_amt_frm');
        $invoice_amt_to = $request->input('invoice_amt_to');
        $ticket_no = $request->input('ticket_no');
        $customer_name = $request->input('customer_name');
        $dep_date = $request->input('dep_date');
        $your_ref = $request->input('your_ref');
        $creation_date_range = $request->input('creation_date_range');
        $quote_convert_date_range = $request->input('quote_convert_date_range');
        $destination = $request->input('destination');

        $query = Booking::query();

        if ($booked_by) {
            $query->where('booked_by', $booked_by);
        }

        if ($status) {
            // Filter by bookingStatus inside booking_details
            $query->where('status', 'LIKE', '%' . $status . '%');
        }

        if ($pay_status) {
            // Filter by PaymentType inside pax_info
            $query->where('booking_details->ProductStatus', 'LIKE', '%' . $pay_status . '%');
        }
        if ($airline_pnr) {
            // Search for airlinePnr in the deeply nested flightItinerary->Citypairs array
            $query->whereRaw("JSON_UNQUOTE(JSON_EXTRACT(booking_details, '$.Itinerary.Citypairs[*].FlightSegment[*].AirlinePnr')) LIKE ?", ['%' . $airline_pnr . '%']);
        }

        if ($folder_no) {
            $query->whereHas('folder', function ($query) use ($folder_no) {
                $query->where('folder_no', 'LIKE', '%' . $folder_no . '%');
            });
        }

        if ($order_no) {
            $query->where('order_id', 'LIKE', '%' . $order_no . '%');
        }

        if ($lead_passenger) {
            $query->where(function ($query) use ($lead_passenger) {
                $query->orWhereRaw(
                    "JSON_EXTRACT(booking_details, '$.Travellers[0].firstName') LIKE ?",
                    ['%' . $lead_passenger . '%']
                );

                $query->orWhereRaw(
                    "JSON_EXTRACT(booking_details, '$.Travellers[0].lastName') LIKE ?",
                    ['%' . $lead_passenger . '%']
                );

                $query->orWhereRaw(
                    "CONCAT(
                        JSON_EXTRACT(booking_details, '$.Travellers[0].firstName'), ' ',
                        JSON_EXTRACT(booking_details, '$.Travellers[0].lastName')
                    ) LIKE ?",
                    ['%' . $lead_passenger . '%']
                );
            });
        }

        if ($passenger_email) {
            $query->whereHas('contact', function ($query) use ($passenger_email) {
                $query->where('email', 'LIKE', '%' . $passenger_email . '%');
            });
        }

        if ($passenger_phone) {
            // Filter by passenger phone inside pax_info
            $query->whereHas('contact', function ($query) use ($passenger_phone) {
                $query->where('phone_number', 'LIKE', '%' . $passenger_phone . '%');
            });
        }

        if ($passenger_post_code) {
            $query->whereHas('contact', function ($query) use ($passenger_post_code) {
                $query->where('billing_address', 'LIKE', '%' . $passenger_post_code . '%');
            });
        }

        if ($any_pax) {
            $query->whereHas('passengers', function ($subquery) use ($any_pax) {
                $subquery->where('first_name', 'LIKE', '%' . $any_pax . '%')
                    ->orWhere('last_name', 'LIKE', '%' . $any_pax . '%')
                    ->orWhereRaw("CONCAT(first_name, ' ', last_name) LIKE ?", ["%$any_pax%"]);
            });
        }

        if ($invoice_no) {
            $query->whereHas('invoice', function ($query) use ($invoice_no) {
                $query->where('invoice_no', 'LIKE', '%' . $invoice_no . '%');
            });
        }

        // if ($invoice_date_range) {
        //     $dates = explode(' to ', $invoice_date_range);
        //     $query->whereBetween('invoice_date', [$dates[0], $dates[1]]);
        // }

        // if ($invoice_amt_frm && $invoice_amt_to) {
        //     $query->whereBetween('invoice_amt', [$invoice_amt_frm, $invoice_amt_to]);
        // }

        // if ($ticket_no) {
        //     $query->where('ticket_no', 'LIKE', '%' . $ticket_no . '%');
        // }

        if ($customer_name) {
            $query->whereHas('subagent', function ($subq) use ($customer_name) {
                $subq->where(function ($subsubq) use ($customer_name) {
                    $subsubq->where('first_name', 'LIKE', '%' . $customer_name . '%')
                        ->orWhere('last_name', 'LIKE', '%' . $customer_name . '%');
                });
            })
                ->whereNotNull('sub_agent_id'); // Ensure sub_agent_id is not null
        }


        if ($dep_date) {
            $query->where('booking_details->flightItinerary->Citypairs->0->FlightSegment->0->DepartureDateTime', $dep_date);
        }

        // if ($your_ref) {
        //     $query->where('your_ref', 'LIKE', '%' . $your_ref . '%');
        // }

        if ($creation_date_range) {
            $dates = explode(' to ', $creation_date_range);

            if (count($dates) == 2) {
                $start_date = Carbon::parse(trim($dates[0]))->startOfDay();
                $end_date = Carbon::parse(trim($dates[1]))->endOfDay();

                $query->whereBetween('created_at', [$start_date, $end_date]);
            }
        }


        // if ($quote_convert_date_range) {
        //     $dates = explode(' - ', $quote_convert_date_range);
        //     $query->whereBetween('quote_convert_date', [$dates[0], $dates[1]]);
        // }

        if ($destination) {
            $query->whereRaw("JSON_UNQUOTE(JSON_EXTRACT(booking_details, '$.Itinerary.Citypairs[0].FlightSegment[-1].ArrivalLocationCode')) LIKE ?", ['%' . $destination . '%']);
        }

        // Get the filtered results
        $bookings = $query->With(['folder', 'passengers', 'contact'])->get();

        $params = session('params');
        $html = view('admin.parts.filter-bookings', compact('bookings', 'params'))->render();

        return response()->json(['html' => $html, 'status' => 200]);
    }

    
    public function newBookingDetail($id)
    {

        $agent = Agent::Where('id', Auth::user()->id)->first();
     //   $booking = Booking::Where('id', $id)->With(['folder', 'passengers', 'contact', 'invoice'])->first();
     
        $booking =  FlightBooking::join('bookings', 'bookings.id', '=', 'flight_bookings.booking_id')
        ->where('bookings.id',$id)
        ->select('flight_bookings.*', 'bookings.*')
        ->first();

        if (!$booking) {
    die('Booking not found.'.$id);
}

        
        $employee = Employee::Where('id',$booking->employee_id)->first();
        $agentsList = Agent::get();
        $passenger = Passenger::Where('booking_id', $booking->id)->get();
         
        $subagentList = SubAgent::Where('agent_id', $agent->id)->get();
        $employeeList = Employee::Where('agent_id', $agent->id)->get();
        return view('admin.content.bookings-new.detail', compact('booking', 'agent',  'employee', 'subagentList', 'agentsList', 'employeeList','passenger'));
 


    }

    public function bookingDetail($id)
    {
        $agent = Agent::Where('id', Auth::user()->id)->first();
        $booking = Booking::Where('id', $id)->With(['folder', 'passengers', 'contact', 'invoice'])->first();
        //$agent = Agent::Where('user_id', Auth::user()->id)->first();
        $subAgent = SubAgent::Where('id', $booking->sub_agent_id)->first();
        $employee = Employee::Where('id', $booking->employee_id)->first();
        $agentsList = Agent::get();
        $passenger = Passenger::Where('booking_id', $booking->id)->get();
        $subagentList = SubAgent::Where('agent_id', $agent->id)->get();
        $employeeList = Employee::Where('agent_id', $agent->id)->get();
        return view('admin.content.bookings.detail', compact('booking', 'agent', 'subAgent', 'employee', 'subagentList', 'agentsList', 'employeeList','passenger'));
    }

    public function setBookingCustomer(Request $request)
    {
        $booking = Booking::find($request->booking_id);
        $booking->sub_agent_id = $request->id;
        $booking->update();
        return response()->json(['message' => 'Customer set successfully.', 'status' => 200]);
    }
    public function setBookingEmployee(Request $request)
    {
        $booking = Booking::find($request->booking_id);
        $booking->employee_id = $request->id;
        $booking->update();
        return response()->json(['message' => 'Employee set successfully.', 'status' => 200]);
    }

    

    public function editNewBooking($id)
    {
        $agent = Agent::Where('id', Auth::user()->id)->first();
        $booking = Booking::Where('id', $id)->With(['folder', 'passengers', 'contact', 'invoice'])->first();
         $userId = Auth::user()->id;
        $flightbookings  = FlightBooking::join('bookings', 'bookings.id', '=', 'flight_bookings.booking_id')
        ->where('bookings.id', $id)
        ->select('flight_bookings.*', 'bookings.*')
        ->get();

        $bookedBy = Agent::find($booking->booked_by);
        if (!$bookedBy) {
            $bookedBy = SubAgent::find($booking->booked_by);
        }
        if (!$bookedBy) {
            $bookedBy = Employee::find($booking->booked_by);
        }
        $allAgents = Agent::all();
        $allSubagents = SubAgent::all();
        $allEmployees = Employee::all();
        $suppliers = Suppliers::Where('status', 1)->get();
        $customers = SubAgent::Where('status', 1)->Where('agent_id', $agent->id)->get();
        $locations = Location::Select('location', 'code')->get();
        $invoiceLogs = InvoiceLog::orderBy('created_at', 'DESC')->get();
        $passenger = Passenger::Where('booking_id', $booking->id)->get();
         
        // dd($booking);
        return view('admin.content.bookings-new.edit', compact('flightbookings','passenger','booking', 'customers', 'bookedBy', 'allAgents', 'allSubagents', 'allEmployees', 'locations', 'suppliers', 'invoiceLogs'));
    }

    public function editBooking($id)
    {
        $agent = Agent::Where('id', Auth::user()->id)->first();
        $booking = Booking::Where('id', $id)->With(['folder', 'passengers', 'contact', 'invoice'])->first();
        $bookedBy = Agent::find($booking->booked_by);
        if (!$bookedBy) {
            $bookedBy = SubAgent::find($booking->booked_by);
        }
        if (!$bookedBy) {
            $bookedBy = Employee::find($booking->booked_by);
        }
        $allAgents = Agent::all();
        $allSubagents = SubAgent::all();
        $allEmployees = Employee::all();
        $suppliers = Suppliers::Where('status', 1)->get();
        $customers = SubAgent::Where('status', 1)->Where('agent_id', $agent->id)->get();
        $locations = Location::Select('location', 'code')->get();
        $invoiceLogs = InvoiceLog::orderBy('created_at', 'DESC')->get();
        $passenger = Passenger::Where('booking_id', $booking->id)->get();
         
        // dd($booking);
        return view('admin.content.bookings.edit', compact('passenger','booking', 'customers', 'bookedBy', 'allAgents', 'allSubagents', 'allEmployees', 'locations', 'suppliers', 'invoiceLogs'));
    }
    public function retrieveRef($id)
    {
        $agent = Agent::Where('id', Auth::user()->id)->first();
        $booking = Booking::Where('id', $id)->With(['folder', 'passengers', 'contact', 'invoice'])->first();
        $bookedBy = Agent::find($booking->booked_by);
        if (!$bookedBy) {
            $bookedBy = SubAgent::find($booking->booked_by);
        }
        if (!$bookedBy) {
            $bookedBy = Employee::find($booking->booked_by);
        }
        $allAgents = Agent::all();
        $allSubagents = SubAgent::all();
        $allEmployees = Employee::all();
        $suppliers = Suppliers::Where('status', 1)->get();
        $customers = SubAgent::Where('status', 1)->Where('agent_id', $agent->id)->get();
        $locations = Location::Select('location', 'code')->get();
        $invoiceLogs = InvoiceLog::orderBy('created_at', 'DESC')->get();
        $passenger = Passenger::Where('booking_id', $booking->id)->get();
        return view('admin.content.bookings.edit', compact('booking', 'customers', 'bookedBy', 'allAgents', 'allSubagents', 'allEmployees', 'locations', 'suppliers', 'invoiceLogs','passenger'));
    }
    public function saveRef(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'booked_by' => 'required',
            'commission' => 'nullable|numeric',
            'tax' => 'nullable|numeric',
            'total_recievable' => 'nullable|numeric',
            'discount' => 'nullable|numeric',
            'buy' => 'nullable|numeric',
            'already_paid' => 'nullable|numeric',
            'balance' => 'nullable|numeric',
            'other_credit' => 'nullable|numeric',
        ]);
        if ($validator->fails()) {
            return response()->json(['msg' => $validator->errors()], 500);
        }
        $validated = $validator->validated();
        $msg = '';
        $bookingData = Session::get('pnrData');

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

        $folder = new Folder();
        $folder->folder_no = $request->folder;
        $folder->save();

        $booking = new Booking;
        $booking->folder_id = $folder->id;
        $booking->order_id = rand(100000, 999999);
        $booking->booked_by = $request->booked_by;
        $booking->agent_id = $agent_id ?? null;
        $booking->sub_agent_id = $sub_agent_id ?? null;
        $booking->employee_id = $employee_id ?? null;
        $booking->mode = 'Retrieve Pnr';
        $booking->status = $request->status;
        $booking->booking_details = json_encode($bookingData);
        $save =  $booking->save();

        foreach ($bookingData['Travellers'] as $p) {
            $paxDetail = new Passenger();
            $paxDetail->booking_id = $booking->id;
            $paxDetail->pax_type = $p['paxType'];
            $paxDetail->gender = $p['gender'];
            $paxDetail->user_title = $p['title'];
            $paxDetail->first_name = $p['firstName'];
            $paxDetail->last_name = $p['lastName'];
            $paxDetail->dob = $p['dob'];
            $paxDetail->passport_number = $p['passport']['passportNumber'];
            $paxDetail->country_of_issue = $p['passport']['countryOfIssue'];
            $paxDetail->nationality = $p['passport']['nationality'];
            $paxDetail->save();
        }

        $passenger_contact = new PassengerContact();
        $passenger_contact->booking_id = $booking->id;
        $passenger_contact->phone_number = $request->phone[0];
        $passenger_contact->alternate_phone_number;
        $passenger_contact->email = $request->email[0];
        $passenger_contact->billing_address;
        $passenger_contact->save();

        if ($save) {
            $msg = 'Booking saved successfully';
            $log = new InvoiceLog();
            $log->user_id = Auth::user()->id;
            $log->action = 'New Ref';
            $log->details = 'New Ref created with folder No.:' . $folder->folder_no;
            $log->save();
        }

        if (isset($request->buy)) {
            $invoice = new Invoice();
            $invoice->booking_id = $booking->id;
            $invoice->invoice_no = rand(10000, 99999);
            $invoice->branch_id = $request->branch_id;
            $invoice->branch_area = $request->branch_area;
            $invoice->type = $request->type;
            $invoice->description = $request->description;
            $invoice->order_Type = $request->order_Type;
            $invoice->language = $request->language;
            $invoice->currency = $request->currency;
            $invoice->supplier_id = $request->supplier;
            $invoice->buy = $request->buy;
            $invoice->sell = $request->sell;
            $invoice->commission = $request->commission;
            $invoice->tax = $request->tax;
            $invoice->discount = $request->discount;
            $invoice->total_recievable = $request->total_recievable;
            $invoice->already_paid = $request->already_paid;
            $invoice->other_credit = $request->other_credit;
            $invoice->balance = $request->balance;
            if (isset($request->due_date)) {
                $invoice->balance_due_date = DateTime::createFromFormat('d-m-Y', $request->due_date)->format('Y-m-d');
            }
            $invoice->credit_card = $request->credit_card;
            $invoice->save();
            $msg .= ' & Invoice generated.';
            $log = new InvoiceLog();
            $log->user_id = Auth::user()->id;
            $log->action = 'Invoice generated';
            $log->details = 'Folder id: ' . $folder->folder_no . 'updated, Invoice generated: ' . $invoice->invoice_no;
            $log->save();
        }

        return response()->json(['msg' => $msg, 'status' => 200]);
    }


    public function getFolderAjax(Request $request)
    {
        $search = $request->search;
        $folders = Folder::where('folder_no', 'LIKE', '%' . $search . '%')->get();
        $f = [];
        foreach ($folders as $folder) {
            $f[] = $folder->folder_no;
        }
        return response()->json(['folders' => $f]);
    }
    public function invoiceIndex()
    {
        $invoices = Booking::whereHas('invoice')->With(['folder', 'passengers', 'contact', 'invoice'])->orderBy('created_at', 'DESC')->get();
        return view('admin.content.invoice.index', compact('invoices'));
    }
    public function invoiceDetails($id)
    {
        $booking = Booking::Where('id', $id)->With(['folder', 'passengers', 'contact', 'invoice', 'refund'])->first();
        $agent = Agent::Where('id', Auth::user()->id)->first();
        $agentsList = Agent::get();
        $subagentList = SubAgent::Where('agent_id', $agent->id)->get();
        $employeeList = Employee::Where('agent_id', $agent->id)->get();
        $locations = Location::select('location', 'code')->get();
        $suppliers = Suppliers::Where('status', 1)->get();
        $invoiceLogs = InvoiceLog::orderBy('created_at', 'DESC')->get();
        return view('admin.content.invoice.details', compact('booking', 'agent', 'suppliers', 'agentsList', 'subagentList', 'employeeList', 'locations', 'invoiceLogs'));
    }
    public function deleteInvoice($id)
    {
        $invoice = Invoice::find($id);
        $invoice->delete();
    }
    public function downloadInvoice($id)
    {
        $agent = Agent::Where('id', Auth::user()->id)->first();
        $booking = Booking::Where('id', $id)->With(['folder', 'passengers', 'contact', 'invoice'])->first();
       // $agent = Agent::Where('user_id', Auth::user()->id)->first();
        $subAgent = SubAgent::Where('id', $booking->sub_agent_id)->first();
        $employee = Employee::Where('id', $booking->employee_id)->first();

        
        $b = json_decode($booking->booking_details, true);
        // print_r($b);
        // die();
        $bookedByName = ''; // Initialize the variable to an empty string

        $bookedBy = Agent::WHere('id', $booking->booked_by)->first();
        if ($bookedBy) {
            $bookedByName = ucfirst($bookedBy->first_name) . ' ' . ucfirst($bookedBy->last_name);
        }
        if (!$bookedBy) {
            $bookedBy = SubAgent::Where('user_id', $booking->booked_by)->first();
            if ($bookedBy) {
                $bookedByName = ucfirst($bookedBy->first_name) . ' ' . ucfirst($bookedBy->last_name);
            }
        }
        if (!$bookedBy) {
            $bookedBy = Employee::Where('user_id', $booking->booked_by)->first();
            if ($bookedBy) {
                $bookedByName = ucfirst($bookedBy->name);
            }
        }
        $cabinClassMapping = [
            'E' => 'Economy',
            'F' => 'First',
            'P' => 'Premium Economy',
            'B' => 'Business',
        ];

        $pdf = new Fpdi('P', 'mm', array(210, 297));
        $pdf->SetMargins(0, 10, 0);
        $pdf->SetAutoPageBreak(false, 0);
        $pdf->AddPage();
        $pdf->setSourceFile("invoice_blank.pdf");
        $tplId = $pdf->importPage(1);
        $pdf->useTemplate($tplId);
        $pdf->SetAutoPageBreak(true, 2);

        $imagePath = 'assets/images/logo.jpg';
        $pdf->Image($imagePath, 10, 10, 50, 0);

        $pdf->SetFont("arial", 'B', 10);

        if ($subAgent) {
            $pdf->SetXY(35, 54.3);
            $pdf->Write(1, $subAgent->sub_agent_code);

            $pdf->SetXY(25, 60);
            $pdf->Write(1, ucfirst($subAgent->first_name) . ' ' . ucfirst($subAgent->last_name));

            $pdf->SetXY(25, 65);
            $pdf->Write(1, $subAgent->phone);
        }

        $pdf->SetXY(155, 14.3);
        $pdf->Write(1, "Folder : ".$booking->folder_id);

        $pdf->SetXY(155, 21);
        $pdf->Write(1, "Booking Id : ".$booking->order_id);

        $pdf->SetXY(155, 27.5);
        $pdf->Write(1, "Booking Date : ".$booking->created_at->format('d-M-Y'));

        $pdf->SetXY(155, 34);
        $pdf->Write(1, "Booking By : ".$bookedByName);

        $pdf->SetXY(155, 41);
        $pdf->Write(1, "PNR : ".($b['Pnr'] ?? ($b['bookingId'] ?? null)));

        $pdf->SetXY(155, 47);
        $pdf->Write(1,  "Total Passenger : ".(isset($b['Travellers']) ? count($b['Travellers']) : 1));

        $pdf->SetDrawColor('170', '170', '170');

        $pdf->SetXY(12, 60);
        $pdf->SetFillColor('23', '162', '184');
        $pdf->SetTextColor('255', '255', '255');
        $pdf->Cell(192, 10, 'Passenger Details', 1, 1, 'L', true);
        $pdf->SetTextColor('0', '0', '0');

        $pdf->SetFont("arial", 'B', 8);
        $pdf->SetXY(12, 70);
        $pdf->MultiCell('40', '8', 'First Name', 'LBR', 'L');
        $pdf->SetXY(52, 70);
        $pdf->MultiCell('38', '8', 'Last Name', 'LBR', 'L');
        $pdf->SetXY(90, 70);
        $pdf->MultiCell('38', '8', 'Gender', 'LBR', 'L');
        $pdf->SetXY(128, 70);
        $pdf->MultiCell('38', '8', 'Date of Birth', 'LBR', 'L');
        $pdf->SetXY(166, 70);
        $pdf->MultiCell('38', '8', 'E-Ticket Number', 'LBR', 'L');

        $pdf->SetFont("arial", '', 8);
        $y = 78;

        if(isset($b['Travellers']))
        {    
            foreach ($b['Travellers'] as $p) {
                $pdf->SetXY(12, $y);
                $pdf->MultiCell('40', '8', $p['firstName'], 'LBR', 'L');
                $pdf->SetXY(52, $y);
                $pdf->MultiCell('38', '8', $p['lastName'], 'LBR', 'L');
                $pdf->SetXY(90, $y);
                $pdf->MultiCell('38', '8', $p['gender'], 'LBR', 'L');
                $pdf->SetXY(128, $y);
                $pdf->MultiCell('38', '8', $p['dateOfBirth'], 'LBR', 'L');
                $pdf->SetXY(166, $y);
                $pdf->MultiCell('38', '8', 'E-Ticket Number', 'LBR', 'L');
                $y += 8;
            }
        }


         if (!empty($b['request'])){
         
            $pdf->SetXY(12, $y);
                $pdf->MultiCell('40', '8', $b['request']['givenName'], 'LBR', 'L');
                $pdf->SetXY(52, $y);
                $pdf->MultiCell('38', '8', $b['request']['surname'], 'LBR', 'L');
                $pdf->SetXY(90, $y);
                $pdf->MultiCell('38', '8', '', 'LBR', 'L');
                $pdf->SetXY(128, $y);
                $pdf->MultiCell('38', '8', '', 'LBR', 'L');
                $pdf->SetXY(166, $y);
                $pdf->MultiCell('38', '8', 'E-Ticket Number', 'LBR', 'L');
                $y += 8;
        }


        $pdf->SetXY(12, ($y + 10));
        $pdf->SetFont("arial", 'B', 10);
        $pdf->SetFillColor('23', '162', '184');
        $pdf->SetTextColor('255', '255', '255');
        $pdf->Cell(192, 10, 'Flight Details', 1, 1, 'L', true);
        $pdf->SetTextColor('0', '0', '0');
        $pdf->SetFont("arial", '', 8);

        $y = $pdf->getY();

        if(isset($b['Itinerary']['Citypairs'])){
            foreach ($b['Itinerary']['Citypairs'] as $citypair) {
                foreach ($citypair['FlightSegment'] as $segment) {
                    $pdf->SetFont("arial", 'B', 8);
                    $pdf->SetXY(12, $y);
                    $pdf->Cell('192', '8', $segment['DepartureDisplayName'] . '(' . $segment['DepartureLocationCode'] . ') - ' . $segment['DisplayName'] . '(' . $segment['ArrivalLocationCode']  . ')', 'LR', 'L');

                    $pdf->SetXY(12, $y + 8);
                    $pdf->Cell('35', '8', 'Flight Number', 'L', 'L');

                    $pdf->SetFont("arial", '', 8);
                    $pdf->SetXY(47, $y + 8);
                    $pdf->Cell('35', '8',  $segment['FlightNumber'], '', 'L');

                    $pdf->SetFont("arial", 'B', 8);
                    $pdf->SetXY(82, $y + 8);
                    $pdf->Cell('27', '8',  'Class', '', 'L');

                    $pdf->SetFont("arial", '', 8);
                    $pdf->SetXY(109, $y + 8);
                    $cabinClassName = isset($cabinClassMapping[$segment['CabinClass']]) ? $cabinClassMapping[$segment['CabinClass']] : 'Unknown';
                    $pdf->Cell('35', '8', $cabinClassName, '', 'L');

                    $pdf->SetFont("arial", 'B', 8);
                    $pdf->SetXY(144, $y + 8);
                    $pdf->Cell('30', '8',  'Airline PNR', '', 'L');

                    $pdf->SetFont("arial", '', 8);
                    $pdf->SetXY(174, $y + 8);
                    $pdf->Cell('30', '8', $segment['AirlinePnr'], 'R', 'L');

                    $pdf->SetFont("arial", 'B', 8);
                    $pdf->SetXY(12, $y + 16);
                    $pdf->Cell('46', '8', 'Departure Date/Time', 'LB', 'L');

                    $pdf->SetFont("arial", '', 8);
                    $pdf->SetXY(58, $y + 16);
                    $pdf->Cell('50', '8', Carbon::parse($segment['DepartureDateTime'])->format('d-M-Y h:i A'), 'B', 'L');

                    $pdf->SetFont("arial", 'B', 8);
                    $pdf->SetXY(108, $y + 16);
                    $pdf->Cell('46', '8', 'Arrival Date/Time', 'B', 'L');

                    $pdf->SetFont("arial", '', 8);
                    $pdf->SetXY(154, $y + 16);
                    $pdf->Cell('50', '8', Carbon::parse($segment['ArrivalDateTime'])->format('d-M-Y h:i A'), 'BR', 'L');

                    $y += 24;
                }
            }
        }

       
    if(isset($b['flights'])){
        foreach ($b['flights'] as $flight){                                                    
                     
                    $pdf->SetFont("arial", 'B', 8);
                    $pdf->SetXY(12, $y);
                    $pdf->Cell('192', '8', $flight['airlineName'] . '(' . $flight['fromAirportCode'] . ') - ' . $flight['operatingAirlineCode'] . '(' . $flight['toAirportCode']  . ')', 'LR', 'L');

                    $pdf->SetXY(12, $y + 8);
                    $pdf->Cell('35', '8', 'Flight Number', 'L', 'L');

                    $pdf->SetFont("arial", '', 8);
                    $pdf->SetXY(47, $y + 8);
                    $pdf->Cell('35', '8',  ($flight['flightNumber'] ?? ''), '', 'L');

                    $pdf->SetFont("arial", 'B', 8);
                    $pdf->SetXY(82, $y + 8);
                    $pdf->Cell('27', '8',  'Class', '', 'L');

                    $pdf->SetFont("arial", '', 8);
                    $pdf->SetXY(109, $y + 8);
                   
                    $pdf->Cell('35', '8', $flight['cabinTypeName'], '', 'L');

                    $pdf->SetFont("arial", 'B', 8);
                    $pdf->SetXY(144, $y + 8);
                    $pdf->Cell('30', '8',  'Airline PNR', '', 'L');

                    $pdf->SetFont("arial", '', 8);
                    $pdf->SetXY(174, $y + 8);
                    $pdf->Cell('30', '8', $b['bookingId'], 'R', 'L');

                    $pdf->SetFont("arial", 'B', 8);
                    $pdf->SetXY(12, $y + 16);
                    $pdf->Cell('46', '8', 'Departure Date/Time', 'LB', 'L');

                    $pdf->SetFont("arial", '', 8);
                    $pdf->SetXY(58, $y + 16);
                    $pdf->Cell('50', '8', Carbon::parse($flight['departureDate'].' '.$flight['departureTime'])->format('d-M-Y h:i A'), 'B', 'L');

                    $pdf->SetFont("arial", 'B', 8);
                    $pdf->SetXY(108, $y + 16);
                    $pdf->Cell('46', '8', 'Arrival Date/Time', 'B', 'L');

                    $pdf->SetFont("arial", '', 8);
                    $pdf->SetXY(154, $y + 16);
                    $pdf->Cell('50', '8', Carbon::parse($flight['arrivalDate'].' '.$flight['arrivalTime'])->format('d-M-Y h:i A'), 'BR', 'L');

                    $y += 24;

                
        }
    }


        $pdf->SetFillColor('238', '238', '238');
        $pdf->SetDrawColor('0', '0', '0');

        $pdf->SetFont("arial", 'B', 8);
        $pdf->setXY('12', $pdf->getY() + 10);
        $pdf->Cell(45, 10, 'Bank Details', 'LT', 0, 'L', true);

        $pdf->SetFont("arial", '', 8);
        $pdf->setXY('57', $pdf->getY());
        $pdf->Cell(45, 10, '', 'TR', 0, 'L', true);

        $pdf->SetFont("arial", 'B', 8);
        $pdf->setXY('112', $pdf->getY());
        $pdf->Cell(45, 10, 'Total Amount', 'LT', 0, 'L', true);

         $pdf->SetFont("arial", '', 8);
        $pdf->setXY('157', $pdf->getY());
        $pdf->Cell(45, 10, $booking->invoice->total_recievable, 'TR', 1, 'L', true);


        

        $pdf->SetFont("arial", 'B', 8);
        $pdf->setXY('12', $pdf->getY());
        $pdf->Cell(45, 10, 'Account Name', 'L', 0, 'L', true);

        $pdf->SetFont("arial", '', 8);
        $pdf->setXY('57', $pdf->getY());
        $pdf->Cell(45, 10, '', 'R', 0, 'L', true);

        $pdf->SetFont("arial", 'B', 8);
        $pdf->setXY('112', $pdf->getY());
        $pdf->Cell(45, 10, 'Discount', 'L', 0, 'L', true);

        $pdf->SetFont("arial", '', 8);
        $pdf->setXY('157', $pdf->getY());
        $pdf->Cell(45, 10, $booking->invoice->discount, 'R', 1, 'L', true);

        $pdf->SetFont("arial", 'B', 8);
        $pdf->setXY('12', $pdf->getY());
        $pdf->Cell(45, 10, 'DBA', 'L', 0, 'L', true);

        $pdf->SetFont("arial", '', 8);
        $pdf->setXY('57', $pdf->getY());
        $pdf->Cell(45, 10, '', 'R', 0, 'L', true);

        $pdf->SetFont("arial", 'B', 8);
        $pdf->setXY('112', $pdf->getY());
        $pdf->Cell(45, 10, 'Amount Paid', 'L', 0, 'L', true);

        $pdf->SetFont("arial", '', 8);
        $pdf->setXY('157', $pdf->getY());
        $pdf->Cell(45, 10, $booking->invoice->already_paid, 'R', 1, 'L', true);

        $pdf->SetFont("arial", 'B', 8);
        $pdf->setXY('12', $pdf->getY());
        $pdf->Cell(45, 10, 'Account No', 'L', 0, 'L', true);

        $pdf->SetFont("arial", '', 8);
        $pdf->setXY('57', $pdf->getY());
        $pdf->Cell(45, 10, '', 'R', 0, 'L', true);

        $pdf->SetFont("arial", 'B', 8);
        $pdf->setXY('112', $pdf->getY());
        $pdf->Cell(45, 10, 'VAT', 'L', 0, 'L', true);

        $pdf->SetFont("arial", '', 8);
        $pdf->setXY('157', $pdf->getY());
        $pdf->Cell(45, 10, $booking->invoice->vat, 'R', 1, 'L', true);



        $pdf->SetFont("arial", 'B', 8);
        $pdf->setXY('12', $pdf->getY());
        $pdf->Cell(45, 10, 'Routing No', 'L', 0, 'L', true);

        $pdf->SetFont("arial", '', 8);
        $pdf->setXY('57', $pdf->getY());
        $pdf->Cell(45, 10, '', 'R', 0, 'L', true);


        $pdf->SetFont("arial", 'B', 8);
        $pdf->setXY('112', $pdf->getY());
        $pdf->Cell(45, 10, 'Balance Outstanding', 'LB', 0, 'L', true);

        $pdf->SetFont("arial", '', 8);
        $pdf->setXY('157', $pdf->getY());
        $pdf->Cell(45, 10, $booking->invoice->balance, 'BR', 1, 'L', true);


         $pdf->SetFont("arial", 'B', 8);
        $pdf->setXY('12', $pdf->getY());
        $pdf->Cell(45, 10, 'Swift Code', 'LB', 0, 'L', true);

        $pdf->SetFont("arial", '', 8);
        $pdf->setXY('57', $pdf->getY());
        $pdf->Cell(45, 10, '', 'RB', 1, 'L', true);


      

        

       


        $para = 'Verify all the bookings and etickets send with this inovice. Agency is not responsible for any error after 24hrs. All tickets are non-refundable or refundable and changeable with penalties and fare difference. We strongly recommend to get insured this trip. Call us for free quotes. Thank you for booking with Friends Travel. Re confirm your booking 72hrs prior departure with airline including flight time and baggage allowances. Agency is not responsible for last minutes flight cancellation and time changes by Airlines. Extra baggages and pre-assign seat fees are nonrefundable.';



        $pdf->SetXY(12, $pdf->GetY() + 10);
        $pdf->MultiCell(192, 6, $para, 0, 'C', false);

        $para2 = 'This document is your confirmation of booking only. Tickets, car hire vouchers and other travel documentation will follow.
            Please advise if you do not receive travel documents 7 days before departure. You are agree to pay the amount shown in the invoice with our travel
            consultant over phone, by email and in person.';


        $pdf->SetXY(12, $pdf->GetY() + 10);
        $pdf->MultiCell(192, 6, $para2, 'B', 'C', false);
        // $pdf->SetFont("arial", '', 8);
        // $pdf->setXY('52', $pdf->getY());
        // $pdf->Cell(45, 10, 'ff', 'TR', 1, 'L', true);

        // $pdf->SetFont("arial", 'B', 8);
        // $pdf->setXY('12', $pdf->getY());
        // $pdf->Cell(45, 10, 'Discount', 'L', 0, 'L', true);

        // $pdf->SetFont("arial", '', 8);
        // $pdf->setXY('52', $pdf->getY());
        // $pdf->Cell(45, 10, '', 'R', 1, 'L', true);

        // $pdf->SetFont("arial", 'B', 8);
        // $pdf->setXY('12', $pdf->getY());
        // $pdf->Cell(45, 10, 'Amount Paid', 'L', 0, 'L', true);

        // $pdf->SetFont("arial", '', 8);
        // $pdf->setXY('52', $pdf->getY());
        // $pdf->Cell(45, 10, '', 'R', 1, 'L', true);

        // $pdf->SetFont("arial", 'B', 8);
        // $pdf->setXY('12', $pdf->getY());
        // $pdf->Cell(45, 10, 'Balance Outstanding', 'LB', 0, 'L', true);

        // $pdf->SetFont("arial", '', 8);
        // $pdf->setXY('52', $pdf->getY());
        // $pdf->Cell(45, 10, '', 'RB', 1, 'L', true);




        $pdf->SetTitle(($b['Pnr'] ?? ($b['bookingId'] ?? null)) . ' Invoice');
        $output = $pdf->Output('I', 'Invoice');
    }

    public function updateBooking(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'comm' => 'nullable|numeric',
            'tax' => 'nullable|numeric',
            'total_recievable' => 'nullable|numeric',
            'discount' => 'nullable|numeric',
            'buy' => 'nullable|numeric',
            'already_paid' => 'nullable|numeric',
            'balance' => 'nullable|numeric',
            'other_credit' => 'nullable|numeric',
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        $validated = $validator->validated();

        $existingInvoice = Booking::Where('id', $request['booking_id'])->With(['folder', 'passengers', 'contact', 'invoice'])->first();

       // print_r($existingInvoice);
//        $logDetails = 'Folder No.: ' . $existingInvoice->folder->folder_no . ' updated';
        $logDetails = 'Folder No.: ' . $existingInvoice->folder_id . ' updated';

        $existingInvoice->status = $request->status;
        $existingInvoice->booked_by = $request->booked_by;
        $existingInvoice->sub_agent_id = $request->customer_id;
        $saveBooking = $existingInvoice->update();
        if ($existingInvoice->invoice) {
            if ($existingInvoice->invoice?->commission != $request->row_comm) {
                $logDetails .= '. Updated Commission: ' . $request->commission;
            }
            if ($existingInvoice->invoice?->tax != $request->tax) {
                $logDetails .= '. Updated Tax: ' . $request->tax;
            }
            if ($existingInvoice->invoice?->total_recievable != $request->total_recievable) {
                $logDetails .= '. Updated Total Recievable: ' . $request->total_recievable;
            }
            if ($existingInvoice->booked_by != $request->booked_by_id) {
                $logDetails .= '. Updated Booked By: ' . $request->booked_by_id;
            }
            if ($existingInvoice->invoice?->sub_agent_id != $request->customer_id) {
                $logDetails .= '. Updated Sub Agent: ' . $request->customer_id;
            }
            if ($existingInvoice->invoice?->discount != $request->discount) {
                $logDetails .= '. Updated Discount: ' . $request->discount;
            }
            if ($existingInvoice->invoice?->balance != $request->balance) {
                $logDetails .= '. Updated Balance: ' . $request->balance;
            }
            if ($existingInvoice->invoice?->buy != $request->buy) {
                $logDetails .= '. Updated Buy: ' . $request->buy;
            }
            if ($existingInvoice->invoice?->other_credit != $request->other_credit) {
                $logDetails .= '. Updated Other Credit: ' . $request->other_credit;
            }
            if ($existingInvoice->invoice?->already_paid != $request->already_paid) {
                $logDetails .= '. Updated Already Paid: ' . $request->already_paid;
            }
            if ($existingInvoice->invoice?->supplier_id != $request->supplier) {
                $logDetails .= '. Updated Supplier: ' . $request->supplier;
            }

            $existingInvoice->invoice->invoice_no = $request->invoice_no ? $request->invoice_no : rand(10000, 99999);
            $existingInvoice->invoice->branch_id = $request->branch_id;
            $existingInvoice->invoice->branch_area = $request->branch_area;
            $existingInvoice->invoice->order_Type = $request->order_Type;
            $existingInvoice->invoice->language = $request->language;
            $existingInvoice->invoice->currency = $request->currency;
            $existingInvoice->invoice->supplier_id = $request->supplier;
            $existingInvoice->invoice->description = $request->description;
            $existingInvoice->invoice->type = $request->type;
            $existingInvoice->invoice->buy = $request->buy;
            $existingInvoice->invoice->commission = $request->row_comm;
            $existingInvoice->invoice->sell = $request->sell;
            $existingInvoice->invoice->tax = $request->tax;
            $existingInvoice->invoice->vat = $request->vat;
            $existingInvoice->invoice->discount = $request->discount;
            $existingInvoice->invoice->total_recievable = $request->total_recievable;
            $existingInvoice->invoice->already_paid = $request->already_paid;
            $existingInvoice->invoice->other_credit = $request->other_credit;
            $existingInvoice->invoice->balance = $request->balance;
            if ($request->due_date) {
                $existingInvoice->invoice->balance_due_date = DateTime::createFromFormat('d-m-Y', $request->due_date)->format('Y-m-d');
            }
            $saveBooking = $existingInvoice->invoice->update();
        } else {
            $invoice = new Invoice();
            $invoice->booking_id = $existingInvoice->id;
            $invoice->invoice_no = rand(10000, 99999);
            $invoice->branch_id = $request->branch_id;
            $invoice->branch_area = $request->branch_area;
            $invoice->order_Type = $request->order_Type;
            $invoice->language = $request->language;
            $invoice->currency = $request->currency;
            $invoice->supplier_id = $request->supplier;
            $invoice->description = $request->description;
            $invoice->type = $request->type;
            $invoice->buy = $request->buy;
            $invoice->commission = $request->commission;
            $invoice->sell = $request->sell;
            $invoice->tax = $request->tax;
            $invoice->vat = $request->vat;
            $invoice->discount = $request->discount;
            $invoice->total_recievable = $request->total_recievable;
            $invoice->already_paid = $request->already_paid;
            $invoice->other_credit = $request->other_credit;
            $invoice->balance = $request->balance;
            if (isset($request->due_date)) {
                $invoice->balance_due_date = DateTime::createFromFormat('d-m-Y', $request->due_date)->format('Y-m-d');
            }
            $invoice->credit_card = $request->credit_card;
            $invoice->save();
            $logDetails .= '. New Invoice generated: ' . $invoice->invoice_no;
        }
        $invoice = $existingInvoice;
        if ($saveBooking) {
            $invoiceLog = new InvoiceLog;
            $invoiceLog->user_id = Auth::user()->id;
            $invoiceLog->action = 'Update Booking';
            $invoiceLog->details = $logDetails;
            $invoiceLog->save();
        }

        return response()->json(['msg' => 'Invoice saved successfully', 'status' => 200, 'invoice' => $invoice]);
    }


    public function saveNewBooking(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'booked_by' => 'required',
            'commission' => 'nullable|numeric',
            'tax' => 'nullable|numeric',
            'total_recievable' => 'nullable|numeric',
            'discount' => 'nullable|numeric',
            'buy' => 'nullable|numeric',
            'already_paid' => 'nullable|numeric',
            'balance' => 'nullable|numeric',
            'other_credit' => 'nullable|numeric',
        ]);
        if ($validator->fails()) {
            return response()->json(['msg' => $validator->errors()], 500);
        }
        $validated = $validator->validated();
        $msg = '';
        $bookingData = Session::get('pnrData');

        // $user = User::Where('id', Auth::user()->id)->With('roles')->first();
        // if ($user->roles[0]->name == 'agent') {
        //     $agent_id = $user->id;
        // } elseif ($user->roles[0]->name == 'subagent') {
        //     $subagent = SubAgent::Where('user_id', $user->id)->first();
        //     $agent_id = $subagent->agent_id ?? null;
        //     $sub_agent_id = $user->id;
        // } elseif ($user->roles[0]->name == 'employee') {
        //     $employee = Employee::Where('user_id', $user->id)->first();
        //     $agent_id = $employee->agent_id ?? null;
        //     $employee_id = $user->id;
        // }


         $user = Agent::Where('id', Auth::user()->id)->first();
         $agent_id = $user->id;
        
         
          $company = Companies::Where('id',  $user->company_id)->first();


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

        $booking->pnr_number =  $request->pnr[0];
        $booking->amount = $request->payable;
        $booking->total_pax = $request->pax;
        $booking->website = $company->company_name;
        $booking->company_id = $user->company_id;
        //$booking->booking_date= $request->travel_date;

        $booking->booked_by = $request->booked_by;
        $booking->agent_id = $agent_id ?? null;
        $booking->sub_agent_id = $sub_agent_id ?? null;
        $booking->employee_id = $employee_id ?? null;
        $booking->mode = 'Retrieve Pnr';
        $booking->status = $request->status;
        $booking->booking_details = json_encode($bookingData);
        $save =  $booking->save();

        if (!empty($bookingData['Travellers'])) {

            foreach ($bookingData['Travellers'] as $p) {
                $paxDetail = new Passenger();
                $paxDetail->booking_id = $booking->id;
                $paxDetail->pax_type = $p['paxType'];
                $paxDetail->gender = $p['gender'];
                $paxDetail->user_title = $p['title'];
                $paxDetail->first_name = $p['firstName'] ? $p['firstName'] : $request->first_name[0] ;
                $paxDetail->last_name = $p['lastName'];
                $paxDetail->dob = $p['dateOfBirth'];
                $paxDetail->passport_number = $p['passportInfo']['passportNumber'];
                $paxDetail->country_of_issue = $p['passportInfo']['countryOfIssue'];
                $paxDetail->nationality = $p['passportInfo']['nationality'];
                $paxDetail->save();
            }
        }

        if (!empty($bookingData['flights'])) {
         foreach ($bookingData['flights'] as $flight) {
         if (!empty($flight['travelerIndices'])) {
            foreach ($flight['travelerIndices'] as $index) {
                $paxDetail = new Passenger();
                $paxDetail->booking_id = $booking->id;
                $paxDetail->pax_type = 'ADT'; 
                $paxDetail->gender = null; 
                $paxDetail->user_title = 'MR'; 
                $paxDetail->first_name = $bookingData['request']['givenName'] ?  $bookingData['request']['givenName']  : $request->first_name[0];
                $paxDetail->last_name = $bookingData['request']['surname'] ?? '';
                $paxDetail->dob = null; 
                $paxDetail->passport_number = $flight['identityDocuments'][0]['itemId'] ?? null;
                $paxDetail->country_of_issue = null; 
                $paxDetail->nationality = null; 
                $paxDetail->save();
            }
            }
        }
        }


        $passenger_contact = new PassengerContact();
        $passenger_contact->booking_id = $booking->id;
        $passenger_contact->phone_number = $request->phone[0];
        $passenger_contact->alternate_phone_number;
        $passenger_contact->email = $request->email[0];
        $passenger_contact->billing_address;
        $passenger_contact->save();

        if ($save) {
            $msg = 'Booking saved successfully';
            $log = new InvoiceLog();
            $log->user_id = Auth::user()->id;
            $log->action = 'New booking';
            $log->details = 'New booking created with folder No.:' . $folder->folder_no;
            $log->save();
        }

        if (isset($request->buy)) {
            $invoice = new Invoice();
            $invoice->booking_id = $booking->id;
            $invoice->invoice_no = rand(10000, 99999);
            $invoice->branch_id = $request->branch_id;
            $invoice->branch_area = $request->branch_area;
            $invoice->type = $request->type;
            $invoice->description = $request->description;
            $invoice->order_Type = $request->order_Type;
            $invoice->language = $request->language;
            $invoice->currency = $request->currency;
            $invoice->supplier_id = $request->supplier;
            $invoice->buy = $request->buy;
            $invoice->sell = $request->sell;
            $invoice->commission = $request->row_comm;
            $invoice->tax = $request->tax;
            $invoice->vat = $request->vat;
            $invoice->discount = $request->discount;
            $invoice->total_recievable = $request->total_recievable;
            $invoice->already_paid = $request->already_paid;
            $invoice->other_credit = $request->other_credit;
            $invoice->balance = $request->balance;
            if (isset($request->due_date)) {
                $invoice->balance_due_date = DateTime::createFromFormat('d-m-Y', $request->due_date)->format('Y-m-d');
            }
            $invoice->credit_card = $request->credit_card;
            $invoice->save();
            $msg .= ' & Invoice generated.';
            $log = new InvoiceLog();
            $log->user_id = Auth::user()->id;
            $log->action = 'Invoice generated';
            $log->details = 'Folder id: ' . $folder->folder_no . 'updated, Invoice generated: ' . $invoice->invoice_no;
            $log->save();
        }

        return response()->json(['msg' => $msg, 'status' => 200]);
    }

    public function saveBooking(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'booked_by' => 'required',
            'commission' => 'nullable|numeric',
            'tax' => 'nullable|numeric',
            'total_recievable' => 'nullable|numeric',
            'discount' => 'nullable|numeric',
            'buy' => 'nullable|numeric',
            'already_paid' => 'nullable|numeric',
            'balance' => 'nullable|numeric',
            'other_credit' => 'nullable|numeric',
        ]);
        if ($validator->fails()) {
            return response()->json(['msg' => $validator->errors()], 500);
        }
        $validated = $validator->validated();
        $msg = '';
        $bookingData = Session::get('pnrData');

        // $user = User::Where('id', Auth::user()->id)->With('roles')->first();
        // if ($user->roles[0]->name == 'agent') {
        //     $agent_id = $user->id;
        // } elseif ($user->roles[0]->name == 'subagent') {
        //     $subagent = SubAgent::Where('user_id', $user->id)->first();
        //     $agent_id = $subagent->agent_id ?? null;
        //     $sub_agent_id = $user->id;
        // } elseif ($user->roles[0]->name == 'employee') {
        //     $employee = Employee::Where('user_id', $user->id)->first();
        //     $agent_id = $employee->agent_id ?? null;
        //     $employee_id = $user->id;
        // }


         $user = Agent::Where('id', Auth::user()->id)->first();
         $agent_id = $user->id;
        
         
          $company = Companies::Where('id',  $user->company_id)->first();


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

        $booking->pnr_number =  $request->pnr[0];
        $booking->amount = $request->payable;
        $booking->total_pax = $request->pax;
        $booking->website = $company->company_name;
        $booking->company_id = $user->company_id;
        //$booking->booking_date= $request->travel_date;

        $booking->booked_by = $request->booked_by;
        $booking->agent_id = $agent_id ?? null;
        $booking->sub_agent_id = $sub_agent_id ?? null;
        $booking->employee_id = $employee_id ?? null;
        $booking->mode = 'Retrieve Pnr';
        $booking->status = $request->status;
        $booking->booking_details = json_encode($bookingData);
        $save =  $booking->save();

        if (!empty($bookingData['Travellers'])) {

            foreach ($bookingData['Travellers'] as $p) {
                $paxDetail = new Passenger();
                $paxDetail->booking_id = $booking->id;
                $paxDetail->pax_type = $p['paxType'];
                $paxDetail->gender = $p['gender'];
                $paxDetail->user_title = $p['title'];
                $paxDetail->first_name = $p['firstName'] ? $p['firstName'] : $request->first_name[0] ;
                $paxDetail->last_name = $p['lastName'];
                $paxDetail->dob = $p['dateOfBirth'];
                $paxDetail->passport_number = $p['passportInfo']['passportNumber'];
                $paxDetail->country_of_issue = $p['passportInfo']['countryOfIssue'];
                $paxDetail->nationality = $p['passportInfo']['nationality'];
                $paxDetail->save();
            }
        }

        if (!empty($bookingData['flights'])) {
         foreach ($bookingData['flights'] as $flight) {
         if (!empty($flight['travelerIndices'])) {
            foreach ($flight['travelerIndices'] as $index) {
                $paxDetail = new Passenger();
                $paxDetail->booking_id = $booking->id;
                $paxDetail->pax_type = 'ADT'; 
                $paxDetail->gender = null; 
                $paxDetail->user_title = 'MR'; 
                $paxDetail->first_name = $bookingData['request']['givenName'] ?  $bookingData['request']['givenName']  : $request->first_name[0];
                $paxDetail->last_name = $bookingData['request']['surname'] ?? '';
                $paxDetail->dob = null; 
                $paxDetail->passport_number = $flight['identityDocuments'][0]['itemId'] ?? null;
                $paxDetail->country_of_issue = null; 
                $paxDetail->nationality = null; 
                $paxDetail->save();
            }
            }
        }
        }


        $passenger_contact = new PassengerContact();
        $passenger_contact->booking_id = $booking->id;
        $passenger_contact->phone_number = $request->phone[0];
        $passenger_contact->alternate_phone_number;
        $passenger_contact->email = $request->email[0];
        $passenger_contact->billing_address;
        $passenger_contact->save();

        if ($save) {
            $msg = 'Booking saved successfully';
            $log = new InvoiceLog();
            $log->user_id = Auth::user()->id;
            $log->action = 'New booking';
            $log->details = 'New booking created with folder No.:' . $folder->folder_no;
            $log->save();
        }

        if (isset($request->buy)) {
            $invoice = new Invoice();
            $invoice->booking_id = $booking->id;
            $invoice->invoice_no = rand(10000, 99999);
            $invoice->branch_id = $request->branch_id;
            $invoice->branch_area = $request->branch_area;
            $invoice->type = $request->type;
            $invoice->description = $request->description;
            $invoice->order_Type = $request->order_Type;
            $invoice->language = $request->language;
            $invoice->currency = $request->currency;
            $invoice->supplier_id = $request->supplier;
            $invoice->buy = $request->buy;
            $invoice->sell = $request->sell;
            $invoice->commission = $request->row_comm;
            $invoice->tax = $request->tax;
            $invoice->vat = $request->vat;
            $invoice->discount = $request->discount;
            $invoice->total_recievable = $request->total_recievable;
            $invoice->already_paid = $request->already_paid;
            $invoice->other_credit = $request->other_credit;
            $invoice->balance = $request->balance;
            if (isset($request->due_date)) {
                $invoice->balance_due_date = DateTime::createFromFormat('d-m-Y', $request->due_date)->format('Y-m-d');
            }
            $invoice->credit_card = $request->credit_card;
            $invoice->save();
            $msg .= ' & Invoice generated.';
            $log = new InvoiceLog();
            $log->user_id = Auth::user()->id;
            $log->action = 'Invoice generated';
            $log->details = 'Folder id: ' . $folder->folder_no . 'updated, Invoice generated: ' . $invoice->invoice_no;
            $log->save();
        }

        return response()->json(['msg' => $msg, 'status' => 200]);
    }

    public function generateInvoice(Request $request)
    {

        $bookingData = Session::get('pnrData');
        $cabinClassMapping = [
            'E' => 'Economy',
            'F' => 'First',
            'P' => 'Premium Economy',
            'B' => 'Business',
        ];

      //  $existingInvoice = DB::table('bookings')->whereRaw("REPLACE(JSON_EXTRACT(booking_data, '$.Pnr'), '\"', '') = ?", [$bookingData['Pnr']])->first();


       // $existingInvoice = Invoice::Where('booking_data->Pnr', $bookingData['Pnr'])->first();
        $existingInvoice = Booking::Where('booking_data->Pnr', $bookingData['Pnr'])->first();
        
      
    //   $query = Booking::query();

    //     $query->whereRaw("booking_details LIKE ?", ['%' . $bookingData['Pnr'] . '%']);

    //     $existingInvoice = $query->get();

     //   $existingInvoice = Booking::Where('booking_details', $bookingData['Pnr'])->first();
        

        if (!$existingInvoice) {
            $lastBooking = Folder::latest()->first();
            if ($lastBooking) {
                $lastFolderId = (int) substr($lastBooking->folder_no, 2);
                $newFolderId = 'DT' . str_pad($lastFolderId + 1, 4, '0', STR_PAD_LEFT);
            } else {
                $newFolderId = "DT0001";
            }
            // $folder = new Folder();
            // $folder->folder_no = $newFolderId;
            // $folder->debit = $request->buy + $request->tax;
            // $folder->recievable = $request->total_recievable;
            // $folder->credit = $request->already_paid + $request->row_comm;
            // $folder->save();

            $folder = new Folder();
            $folder->folder_no = $newFolderId;
            $folder->save();

            $booking=Booking::Where('folder_id', $folder->id)->first();

            $invoice = new Invoice();
            $invoice->booking_id = $booking->id;
            $invoice->order_id = rand(100000, 999999);
            $invoice->invoice_no = rand(10000, 99999);
            $invoice->commission = $request->commission;
            $invoice->tax = $request->tax;
            $invoice->vat = $request->vat;
            $invoice->branch_id = $request->branch_id;
            $invoice->branch_area = $request->branch_area;
            $invoice->status = $request->status;
            $invoice->language = $request->language;
            $invoice->currency = $request->currency;
            $invoice->order_Type = $request->order_Type;
            $invoice->total_recievable = $request->total_recievable;
            $invoice->booked_by = $request->booked_by_id;
            $invoice->sub_agent_id = $request->customer_id;
            $invoice->discount = $request->discount;
            $invoice->buy = $request->buy;
            if (isset($request->due_date)) {
                $invoice->balance_due_date = DateTime::createFromFormat('d-m-Y', $request->due_date)->format('Y-m-d');
            }
            $invoice->already_paid = $request->already_paid;
            $invoice->balance = $request->balance;
            $invoice->other_credit = $request->other_credit;
            $invoice->supplier_id = $request->supplier;
            $invoice->booking_data = json_encode($bookingData);
            $saveBooking = $invoice->save();
            if ($saveBooking) {
                $invoiceLog = new InvoiceLog;
                $invoiceLog->user_id = Auth::user()->id;
                $invoiceLog->action = 'Save Booking';
                $invoiceLog->details = 'Folder No.:' . $invoice->booking_id . 'created';
                $invoiceLog->save();

                $invoiceGeneratedLog = new InvoiceLog;
                $invoiceGeneratedLog->user_id = Auth::user()->id;
                $invoiceGeneratedLog->action = 'Invoice Generated';
                $invoiceGeneratedLog->details = 'Invoice No.:' . $invoice->invoice_no . 'created';
                $invoiceGeneratedLog->save();
            }
        } else {
            $logDetails = 'Folder No.: ' . $existingInvoice->folder_id . ' updated';
            if ($existingInvoice->folder_id == $request->folder_id) {
                $logDetails .= '. New ref created';
            } else {
                if ($existingInvoice->commission != $request->commission) {
                    $logDetails .= '. Updated Commission: ' . $request->commission;
                }
                if ($existingInvoice->tax != $request->tax) {
                    $logDetails .= '. Updated Tax: ' . $request->tax;
                }
                if ($existingInvoice->total_recievable != $request->total_recievable) {
                    $logDetails .= '. Updated Total Recievable: ' . $request->total_recievable;
                }
                if ($existingInvoice->booked_by != $request->booked_by_id) {
                    $logDetails .= '. Updated Booked By: ' . $request->booked_by_id;
                }
                if ($existingInvoice->sub_agent_id != $request->customer_id) {
                    $logDetails .= '. Updated Sub Agent: ' . $request->customer_id;
                }
                if ($existingInvoice->discount != $request->discount) {
                    $logDetails .= '. Updated Discount: ' . $request->discount;
                }
                if ($existingInvoice->balance != $request->balance) {
                    $logDetails .= '. Updated Balance: ' . $request->balance;
                }
                if ($existingInvoice->buy != $request->buy) {
                    $logDetails .= '. Updated Buy: ' . $request->buy;
                }
                if ($existingInvoice->other_credit != $request->other_credit) {
                    $logDetails .= '. Updated Other Credit: ' . $request->other_credit;
                }
                if ($existingInvoice->already_paid != $request->already_paid) {
                    $logDetails .= '. Updated Already Paid: ' . $request->already_paid;
                }
                if ($existingInvoice->supplier_id != $request->supplier) {
                    $logDetails .= '. Updated Supplier: ' . $request->supplier;
                }
            }
            $folder = Folder::Where('id',   $existingInvoice->folder_id)->first();
            $folder->debit = $request->buy + $request->tax;
            $folder->recievable = $request->total_recievable;
            $folder->credit = $request->already_paid + $request->row_comm;
            $folder->update();
            $existingInvoice->commission = $request->commission;
            $existingInvoice->tax = $request->tax;
            $existingInvoice->vat = $request->vat;
            $existingInvoice->branch_id = $request->branch_id;
            $existingInvoice->branch_area = $request->branch_area;
            $existingInvoice->status = $request->status;
            $existingInvoice->language = $request->language;
            $existingInvoice->currency = $request->currency;
            $existingInvoice->order_Type = $request->order_Type;
            $existingInvoice->total_recievable = $request->total_recievable;
            $existingInvoice->booked_by = $request->booked_by_id;
            $existingInvoice->sub_agent_id = $request->customer_id;
            $existingInvoice->discount = $request->discount;
            $existingInvoice->balance = $request->balance;
            $existingInvoice->buy = $request->buy;
            $existingInvoice->balance_due_date = DateTime::createFromFormat('d-m-Y', $request->due_date)->format('Y-m-d');
            $existingInvoice->other_credit = $request->other_credit;
            $existingInvoice->already_paid = $request->already_paid;
            $existingInvoice->supplier_id = $request->supplier;
            $existingInvoice->booking_data = json_encode($bookingData);
            $saveBooking = $existingInvoice->update();
            $invoice = $existingInvoice;
            if ($saveBooking) {
                $invoiceLog = new InvoiceLog;
                $invoiceLog->user_id = Auth::user()->id;
                $invoiceLog->action = 'Update Booking';
                $invoiceLog->details = $logDetails;
                $invoiceLog->save();
            }
        }

        $subAgent = SubAgent::where('id', $invoice->sub_agent_id)->first();

        $pdf = new Fpdi('P', 'mm', array(210, 297));
        $pdf->SetMargins(0, 10, 0);
        $pdf->SetAutoPageBreak(false, 0);
        $pdf->AddPage();
        $pdf->setSourceFile("invoice_blank.pdf");
        $tplId = $pdf->importPage(1);
        $pdf->useTemplate($tplId);
        $pdf->SetAutoPageBreak(true, 2);
        $pdf->SetFont("arial", 'B', 12);

        $pdf->setXY(12, 8);
        $pdf->Cell(192, 12, 'INVOICE', 0, 1, 'C', False);
        $pdf->Image('assets/images/logo.jpg', 12, 25, 45, 15);

        $pdf->SetFont("arial", '', 10);
        $pdf->setXY(120, 20);
        $pdf->MultiCell(80, 5, "Drisha Technologies\n1200 S.E. Maynard Road, Ste-204\nCary, NC 27511\nTel: 1-877-241-2816\ninfo@drishatechnologies.com\ndrishatechnologies.com", 0, 'R');


        $pdf->SetFont("arial", 'B', 10);
        if ($subAgent) {
            $pdf->SetXY(12, 54);
            $pdf->Write(1, 'Customer ID: ' . $subAgent->sub_agent_code);

            $pdf->SetXY(12, 60);
            $pdf->Write(1, 'Name: ' .  ucfirst($subAgent->first_name) . ' ' . ucfirst($subAgent->last_name));

            $pdf->SetXY(12, 66);
            $pdf->Write(1, 'Mobile: ' . $subAgent->phone);
        }

        $pdf->SetXY(155, 54.3);
        $pdf->Write(1, 'Invoice No: ' .  $invoice->invoice_no);

        $pdf->SetXY(155, 61);
        $pdf->Write(1, 'Booking ID:');

        $pdf->SetXY(155, 67.5);
        $pdf->Write(1, 'Booking Date:' . $invoice->created_at->format('d-M-Y'));

        if ($invoice->booked_by) {
            $pdf->SetXY(155, 74);
            $pdf->Write(1, 'Booked By:' . $invoice->booked_by);
        }

        $b = (array) json_decode($invoice->booking_data);

        $pdf->SetXY(155, 81);
        $pdf->Write(1, 'Pnr:' . $b['Pnr']);

        $pass = $b['Travellers'];

        $pdf->SetXY(155, 87);
        $pdf->Write(1,  'Total Pax:' . count($pass));

        $pdf->SetDrawColor('170', '170', '170');

        $pdf->SetXY(12, 100);
        $pdf->SetFillColor('23', '162', '184');
        $pdf->SetTextColor('255', '255', '255');
        $pdf->Cell(192, 10, 'Passenger Details', 1, 1, 'L', true);
        $pdf->SetTextColor('0', '0', '0');

        $pdf->SetFont("arial", 'B', 8);
        $pdf->SetXY(12, 110);
        $pdf->MultiCell('40', '8', 'First Name', 'LBR', 'L');
        $pdf->SetXY(52, 110);
        $pdf->MultiCell('38', '8', 'Last Name', 'LBR', 'L');
        $pdf->SetXY(90, 110);
        $pdf->MultiCell('38', '8', 'Gender', 'LBR', 'L');
        $pdf->SetXY(128, 110);
        $pdf->MultiCell('38', '8', 'Date of Birth', 'LBR', 'L');
        $pdf->SetXY(166, 110);
        $pdf->MultiCell('38', '8', 'E-Ticket Number', 'LBR', 'L');

        $pdf->SetFont("arial", '', 8);
        $y = 118;
        foreach ($pass as $p) {
            $pdf->SetXY(12, $y);
            $pdf->MultiCell('40', '8', $p->firstName, 'LBR', 'L');
            $pdf->SetXY(52, $y);
            $pdf->MultiCell('38', '8', $p->lastName, 'LBR', 'L');
            $pdf->SetXY(90, $y);
            $pdf->MultiCell('38', '8', $p->gender, 'LBR', 'L');
            $pdf->SetXY(128, $y);
            $pdf->MultiCell('38', '8', $p->dateOfBirth, 'LBR', 'L');
            $pdf->SetXY(166, $y);
            $pdf->MultiCell('38', '8', 'E-Ticket Number', 'LBR', 'L');
            $y += 8;
        }


        $pdf->SetXY(12, ($y + 10));
        $pdf->SetFont("arial", 'B', 10);
        $pdf->SetFillColor('23', '162', '184');
        $pdf->SetTextColor('255', '255', '255');
        $pdf->Cell(192, 10, 'Flight Details', 1, 1, 'L', true);
        $pdf->SetTextColor('0', '0', '0');
        $pdf->SetFont("arial", '', 8);

        $y = $pdf->getY();
        $array_b = json_decode(json_encode($b), true);
        $book = $array_b['Itinerary']['Citypairs'];
        foreach ($book as $citypair) {
            foreach ($citypair['FlightSegment'] as $segment) {
                if ($y + 24 > 297 - 10) { // 10 is the bottom margin
                    $pdf->AddPage();
                    $tplId = $pdf->importPage(1); // Reuse the template for the new page
                    $pdf->useTemplate($tplId);
                    $y = 10; // Reset the Y position to the top after adding a new page
                }
                $pdf->SetFont("arial", 'B', 8);
                $pdf->SetXY(12, $y);
                $pdf->Cell('192', '8', $segment['DepartureDisplayName'] . '(' . $segment['DepartureLocationCode'] . ') - ' . $segment['DisplayName'] . '(' . $segment['ArrivalLocationCode']  . ')', 'LR', 'L');

                $pdf->SetXY(12, $y + 8);
                $pdf->Cell('35', '8', 'Flight Number', 'L', 'L');

                $pdf->SetFont("arial", '', 8);
                $pdf->SetXY(47, $y + 8);
                $pdf->Cell('35', '8',  $segment['FlightNumber'], '', 'L');

                $pdf->SetFont("arial", 'B', 8);
                $pdf->SetXY(82, $y + 8);
                $pdf->Cell('27', '8',  'Class', '', 'L');

                $pdf->SetFont("arial", '', 8);
                $pdf->SetXY(109, $y + 8);
                $cabinClassName = isset($cabinClassMapping[$segment['CabinClass']]) ? $cabinClassMapping[$segment['CabinClass']] : 'Unknown';
                $pdf->Cell('35', '8', $cabinClassName, '', 'L');

                $pdf->SetFont("arial", 'B', 8);
                $pdf->SetXY(144, $y + 8);
                $pdf->Cell('30', '8',  'Airline PNR', '', 'L');

                $pdf->SetFont("arial", '', 8);
                $pdf->SetXY(174, $y + 8);
                $pdf->Cell('30', '8', $segment['AirlinePnr'], 'R', 'L');

                $pdf->SetFont("arial", 'B', 8);
                $pdf->SetXY(12, $y + 16);
                $pdf->Cell('46', '8', 'Departure Date/Time', 'LB', 'L');

                $pdf->SetFont("arial", '', 8);
                $pdf->SetXY(58, $y + 16);
                $pdf->Cell('50', '8', Carbon::parse($segment['DepartureDateTime'])->format('d-M-Y h:i A'), 'B', 'L');

                $pdf->SetFont("arial", 'B', 8);
                $pdf->SetXY(108, $y + 16);
                $pdf->Cell('46', '8', 'Arrival Date/Time', 'B', 'L');

                $pdf->SetFont("arial", '', 8);
                $pdf->SetXY(154, $y + 16);
                $pdf->Cell('50', '8', Carbon::parse($segment['ArrivalDateTime'])->format('d-M-Y h:i A'), 'BR', 'L');

                $y += 24;
            }
        }

        $pdf->SetFillColor('238', '238', '238');
        $pdf->SetDrawColor('0', '0', '0');

        $pdf->SetFont("arial", 'B', 8);
        $pdf->setXY('12', $pdf->getY() + 10);
        $pdf->Cell(45, 10, 'Bank Details', 'LT', 0, 'L', true);

        $pdf->SetFont("arial", '', 8);
        $pdf->setXY('57', $pdf->getY());
        $pdf->Cell(45, 10, '', 'TR', 0, 'L', true);

        $pdf->SetFont("arial", 'B', 8);
        $pdf->setXY('112', $pdf->getY());
        $pdf->Cell(45, 10, 'Total Amount', 'LT', 0, 'L', true);

        $pdf->SetFont("arial", '', 8);
        $pdf->setXY('157', $pdf->getY());
        $pdf->Cell(45, 10, $invoice->total_recievable, 'TR', 1, 'L', true);

        $pdf->SetFont("arial", 'B', 8);
        $pdf->setXY('12', $pdf->getY());
        $pdf->Cell(45, 10, 'Account Name', 'L', 0, 'L', true);

        $pdf->SetFont("arial", '', 8);
        $pdf->setXY('57', $pdf->getY());
        $pdf->Cell(45, 10, '', 'R', 0, 'L', true);

        $pdf->SetFont("arial", 'B', 8);
        $pdf->setXY('112', $pdf->getY());
        $pdf->Cell(45, 10, 'Discount', 'L', 0, 'L', true);

        $pdf->SetFont("arial", '', 8);
        $pdf->setXY('157', $pdf->getY());
        $pdf->Cell(45, 10, $invoice->discount, 'R', 1, 'L', true);

        $pdf->SetFont("arial", 'B', 8);
        $pdf->setXY('12', $pdf->getY());
        $pdf->Cell(45, 10, 'DBA', 'L', 0, 'L', true);

        $pdf->SetFont("arial", '', 8);
        $pdf->setXY('57', $pdf->getY());
        $pdf->Cell(45, 10, '', 'R', 0, 'L', true);

        $pdf->SetFont("arial", 'B', 8);
        $pdf->setXY('112', $pdf->getY());
        $pdf->Cell(45, 10, 'Amount Paid', 'L', 0, 'L', true);

        $pdf->SetFont("arial", '', 8);
        $pdf->setXY('157', $pdf->getY());
        $pdf->Cell(45, 10, $invoice->already_paid, 'R', 1, 'L', true);

        $pdf->SetFont("arial", 'B', 8);
        $pdf->setXY('12', $pdf->getY());
        $pdf->Cell(45, 10, 'Account No', 'L', 0, 'L', true);

        $pdf->SetFont("arial", '', 8);
        $pdf->setXY('57', $pdf->getY());
        $pdf->Cell(45, 10, '', 'R', 0, 'L', true);

        $pdf->SetFont("arial", 'B', 8);
        $pdf->setXY('112', $pdf->getY());
        $pdf->Cell(45, 10, 'Balance Outstanding', 'LB', 0, 'L', true);

        $pdf->SetFont("arial", '', 8);
        $pdf->setXY('157', $pdf->getY());
        $pdf->Cell(45, 10, $invoice->balance, 'BR', 1, 'L', true);

        $pdf->SetFont("arial", 'B', 8);
        $pdf->setXY('12', $pdf->getY());
        $pdf->Cell(45, 10, 'Routing No', 'L', 0, 'L', true);

        $pdf->SetFont("arial", '', 8);
        $pdf->setXY('57', $pdf->getY());
        $pdf->Cell(45, 10, '', 'R', 1, 'L', true);

        $pdf->SetFont("arial", 'B', 8);
        $pdf->setXY('12', $pdf->getY());
        $pdf->Cell(45, 10, 'Swift Code', 'LB', 0, 'L', true);

        $pdf->SetFont("arial", '', 8);
        $pdf->setXY('57', $pdf->getY());
        $pdf->Cell(45, 10, '', 'RB', 1, 'L', true);


        $para = 'Verify all the bookings and etickets send with this inovice. Agency is not responsible for any error after 24hrs. All tickets are non-refundable or refundable and changeable with penalties and fare difference. We strongly recommend to get insured this trip. Call us for free quotes. Thank you for booking with Friends Travel. Re confirm your booking 72hrs prior departure with airline including flight time and baggage allowances. Agency is not responsible for last minutes flight cancellation and time changes by Airlines. Extra baggages and pre-assign seat fees are nonrefundable.';



        $pdf->SetXY(12, $pdf->GetY() + 10);
        $pdf->MultiCell(192, 6, $para, 0, 'C', false);

        $para2 = 'This document is your confirmation of booking only. Tickets, car hire vouchers and other travel documentation will follow.
            Please advise if you do not receive travel documents 7 days before departure. You are agree to pay the amount shown in the invoice with our travel
            consultant over phone, by email and in person.';


        $pdf->SetXY(12, $pdf->GetY() + 10);
        $pdf->MultiCell(192, 6, $para2, 'B', 'C', false);

        $pdf->SetTitle($b['Pnr'] . ' Invoice');
        $output = $pdf->Output('S');
        $pdfUrl = base64_encode($output);

        return response()->json(['status' => 'Success', 'pdfUrl' => 'data:application/pdf;base64,' . $pdfUrl]);
    }
}
