<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Mail;
use App\Helpers\CurlHelper;
use App\Models\Agent;
use App\Models\Company;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class AgentController extends Controller
{

    public function createAgent(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'username' => 'required|unique:agents',
            'agent_name' => 'required|string',
            'agency_name' => 'required|string',
            'website' => 'required|string',
            'account_email' => 'required|email|unique:agents,account_email',
            'password' => 'required|string|min:8|regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&#])[A-Za-z\d@$!%*?&#]+$/',
            'address' => 'required|string',
            'address_line' => 'nullable|string',
            'city' => 'required|string',
            'post_code' => 'required|string|max:10',
            'state' => 'required|string',
            'country' => 'required|string',
            'store_manager_name' => 'required|string',
            'store_phone' => 'required|string|max:15',
            'store_email' => 'required|email',
            'store_manager_email' => 'required|email',
            'selling_currency' => 'required|string|max:3',
            'iata_number' => 'required|string',
            'store_id' => 'required|string',
            'business_id' => 'required|string',
        ], [
            'password.min' => 'The password must be at least 8 characters.',
            'password.regex' => 'The password must contain at least 1 uppercase, 1 lowercase, 1 number, and 1 special character.'
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $validated = $validator->validated();

        session(['step1' => $validated]);

        return response()->json(['message' => 'Step 1 saved successfully', 'status' => 201]);
    }

    public function createCompany(Request $request)
    {
       
        $validator = Validator::make($request->all(), [
            'taxpayer_id' => 'required',
            'entity_name' => 'required|string',
            'entity_city' => 'required|string',
            'entity_address' => 'required|string',
            'company_post_code' => 'required|string|max:10',
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        $validated = $validator->validated();

        $agentInfo  = session('step1');

        try {
            // $user = new User;
            // $user->username = $agentInfo['username'];
            // $user->password = bcrypt($agentInfo['password']);
            // $user->email = $agentInfo['account_email'];
            // $save_user = $user->save();
            //  die();
           // if ($save_user) {
                $latestSubagent = Agent::latest()->first();
                if (!$latestSubagent) {
                    $numb = 0;
                } else {
                    $numb = $latestSubagent->id + 1;
                }
                $agent = new Agent;
              //  $agent->user_id = $user->id;
              //  $agent->agent_code = str_pad($numb, 4, '0', STR_PAD_LEFT);
                $agent->agency_name = $agentInfo['agency_name'];
                $agent->first_name = Str::beforeLast($agentInfo['agent_name'], ' ');
                $agent->last_name = Str::afterLast($agentInfo['agent_name'], ' ');
                $agent->address = $agentInfo['address'] . ' ' . ($agentInfo['address_line'] ?: '');
                $agent->post_code = $agentInfo['post_code'];
                $agent->phone = $agentInfo['store_phone'];
                $agent->account_email = $agentInfo['account_email'];
                $agent->username = $agentInfo['username'];
                $agent->password = bcrypt($agentInfo['password']);
                $agent->website = $agentInfo['website'];
                $agent->agent_type = 'Agency';
                $agent->city = $agentInfo['city'];
                $agent->state = $agentInfo['state'];
                $agent->country = $agentInfo['country'];
                $agent->store_manager_name = $agentInfo['store_manager_name'];
                $agent->store_email = $agentInfo['store_email'];
                $agent->store_manager_email = $agentInfo['store_manager_email'];
                $agent->selling_currency = $agentInfo['selling_currency'];
                $agent->iata_number = $agentInfo['iata_number'];
                $agent->store_id = $agentInfo['store_id'];
                $agent->business_id = $agentInfo['business_id'];
                $agent->taxpayer_id = $validated['taxpayer_id'];
                $agent->entity_name = $validated['entity_name'];
                $agent->entity_city = $validated['entity_city'];
                $agent->entity_address = $validated['entity_address'];
                $agent->entity_post_code = $validated['company_post_code'];
                $agent->status = 'N';
                $agent->type = 'Agency';
                $agent_save =  $agent->save();
         //   }
            if ($agent_save) {
                // $user->assignRole('agent');
                // $api_params = collect($user)->merge($agent)->forget([
                //     'updated_at',
                //     'created_at',
                //     'id',
                //     'user_id',
                //     'agent_code'
                // ])->toArray();
                // if (array_key_exists('email', $api_params)) {
                //     $api_params['account_email'] = $api_params['email'];
                //     unset($api_params['email']);
                // }
                // $url = 'https://betabackoffice.sauravsadangi.com/v1/api/createAgent';
                // $postFields = $api_params;
                // $response = CurlHelper::makeCurlRequest('POST', $url, $postFields);
              try {
                $userEmail = $agent->account_email;
                 Mail::raw('Thank you for registering.', function ($message) use ($userEmail) {
                  $message->to($userEmail)->subject('Agent Registration');
                 });
                 } catch (\Exception $e) {
                    echo "Email::".$e->getMessage();    
                }



                if (isset($response['error'])) {
                    return response()->json(['error' => $response['error']], 500);
                } else {
                    return response()->json(['status' => 200, 'message' => 'agent saved successfully', 'mail' => $agent->account_email]);
                }
            }
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

   
}
