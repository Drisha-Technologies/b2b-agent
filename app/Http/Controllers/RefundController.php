<?php

namespace App\Http\Controllers;
use App\Helpers\CurlHelper;
use App\Models\Booking;
use App\Models\Agent;
use App\Models\Companies;
use App\Models\Invoice;
use App\Models\InvoiceLog;
use App\Models\Refund;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class RefundController extends Controller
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
 

            $this->PseudoCityCode="'.$company->sabre_pcc.'";
            $this->apikey =$this->getApiAuth();
        }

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
    public function index()
    {
        $refunds = Booking::whereHas('refund')->with(['invoice', 'refund','folder'])->get();
        return view('admin.content.refunds.index', compact('refunds'));
    }
    public function processRefund(Request $request)
    {
        $refund = Refund::Where('booking_id', $request->booking_id)->first();
        $booking = Booking::Where('id', $request->booking_id)->With('folder')->first();
        if ($refund) {
            if ($request->refundType == 'supplier') {
                $refund->supplier_refund_amt = $request->refund_amt;
                $refund->supplier_refund_type = $request->status;
            } else {
                $refund->customer_refund_amt = $request->refund_amt;
                $refund->customer_refund_type = $request->status;
            }
        } else {
            $refund = new Refund;
            if ($request->refundType == 'supplier') {
                $refund->supplier_refund_amt = $request->refund_amt;
                $refund->supplier_refund_type = $request->status;
            } else {
                $refund->customer_refund_amt = $request->refund_amt;
                $refund->customer_refund_type = $request->status;
            }
            $refund->booking_id = $request->invoice_id;
        }
        $save = $refund->save();
        if ($save) {
            $invoiceLog = new InvoiceLog;
            $invoiceLog->user_id = Auth::user()->id;
            $invoiceLog->action = 'Refund';
//            $invoiceLog->details = 'Refund of ' . $refund->refund_amt . 'processed to ' . $refund->refund_type . ' for folder No.:' . $booking->folder->folder_no . '';
      
            $invoiceLog->details = 'Refund of ' . $refund->refund_amt . 'processed to ' . $refund->refund_type . '';

            $invoiceLog->save();


            $jsonTicketData='{
                "confirmationId": "'.$booking->pnr_number.'",
                "returnOnly":[
                    "TICKETS"
                ]
            }';

                         

            $headers = [
            "Content-Type: application/json",
            'Conversation-ID: 12345678',
            'Authorization: Bearer ' . $this->getApiAuth()
          
           ];

            $url = $this->authdetail['baseURL'].'/v1/trip/orders/getBooking';
    
            $ticketData = CurlHelper::makeCurlRequest('POST', $url, $jsonTicketData, $headers);

          // print_r($ticketData);


            $jsonData='{
            "confirmationId": "'.$booking->pnr_number.'",
            "flightTicketOperation": "VOID",
            "targetPcc": "'.$this->authdetail['pcc'].'",
            "cancelAll": true
            }';

//{
//     "tickets": [
//         {
//             "number": "1607531707951"
//         }
//     ]
// }

            $postFields = $jsonData;

            $headers = [
            "Content-Type: application/json",
            'Conversation-ID: 12345678',
            'Authorization: Bearer ' . $this->getApiAuth()
          
        ];

            $url = $this->authdetail['baseURL'].'/v1/trip/orders/cancelBooking';
    
            $pnrData = CurlHelper::makeCurlRequest('POST', $url, $postFields, $headers);
            Session::put('pnrData', $pnrData);


            return response()->json(['status' => 200, 'msg' => 'Refund Processed successfully']);
        } else {
            return response()->json(['status' => 500, 'msg' => 'Failed to process refund']);
        }
    }
}
