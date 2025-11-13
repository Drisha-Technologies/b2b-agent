<?php

namespace App\Http\Controllers;

use App\Models\Agent;
use App\Models\Booking;
use App\Models\SubAgent;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use FPDF;

class SubAgentController extends Controller
{
    public function createAgent(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'username' => 'required|unique:agents',
            'agent_name' => 'required|string',
            'agent_id' => 'required',
            'agency_name' => 'required|string',
            'website' => 'nullable|string',
            'password' => 'required',
            'account_email' => 'required|email|unique:agents,account_email',
          //  'password' => 'required|string|min:8|regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&#])[A-Za-z\d@$!%*?&#]+$/',
            'address' => 'required|string',
            'address_line' => 'nullable|string',
            'city' => 'nullable|string',
            'post_code' => 'nullable|string|max:10',
            'state' => 'nullable|string',
            'country' => 'nullable|string',
            'store_manager_name' => 'nullable',
            'store_phone' => 'required|string|max:15',
            'store_email' => 'nullable|email',
            'store_manager_email' => 'nullable|email',
          //  'selling_currency' => 'required|string|max:3',
            'iata_number' => 'nullable|string',
            'store_id' => 'nullable|string',
            'business_id' => 'nullable|string',
              'taxpayer_id' => 'nullable',
            'entity_name' => 'nullable|string',
            'entity_city' => 'nullable|string',
            'entity_address' => 'nullable|string',
            'company_post_code' => 'nullable|string|max:10',
            'markup' => 'nullable',
        ], [
            'password.min' => 'The password must be at least 8 characters.',
            'password.regex' => 'The password must contain at least 1 uppercase, 1 lowercase, 1 number, and 1 special character.',
            'agent_id' => 'Agent ID not found please login again',
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $validated = $validator->validated();

          

        session(['step1' => $validated]);

        $agentInfo  = session('step1');

       

        try {
            // $user = new User;
            // $user->name = $agentInfo['username'];
            // $user->email = $agentInfo['account_email'];
            // $user->password = bcrypt($agentInfo['password']);
            // $save_user = $user->save();
            // if ($save_user) {

             $user = Agent::Where('id', Auth::user()->id)->first();
             $company_id = $user->company_id;

                 

                $latestSubagent = SubAgent::latest()->first();
                if (!$latestSubagent) {
                    $numb = 0;
                } else {
                    $numb = $latestSubagent->id + 1;
                }
                $agent = new SubAgent;
               // $agent->user_id = 1;
                $agent->sub_agent_code = 'CT' . str_pad($numb, 4, '0', STR_PAD_LEFT);
                $agent->company_id = $company_id;
                $agent->agent_id = $agentInfo['agent_id'];
                $agent->username = $agentInfo['username'];
                $agent->password = bcrypt($agentInfo['password']);
                $agent->account_email = $agentInfo['account_email'];
                $agent->agency_name = $agentInfo['agency_name'];
                $agent->first_name = Str::beforeLast($agentInfo['agent_name'], ' ');
                $agent->last_name = Str::afterLast($agentInfo['agent_name'], ' ');
                $agent->address = $agentInfo['address'] . '@@@' . ($agentInfo['address_line'] ?: '');
                $agent->post_code = $agentInfo['post_code'];
                $agent->phone = $agentInfo['store_phone'];
                $agent->website = $agentInfo['website'];
                $agent->agent_type = 'Agency';
                $agent->city = $agentInfo['city'];
                $agent->state = $agentInfo['state'];
                $agent->country = $agentInfo['country'];
                $agent->store_manager_name = $agentInfo['store_manager_name'];
                $agent->store_email = $agentInfo['store_email'];
                $agent->store_manager_email = $agentInfo['store_manager_email'];
            //   /  $agent->selling_currency = $agentInfo['selling_currency'];
                $agent->iata_number = $agentInfo['iata_number'];
                $agent->store_id = $agentInfo['store_id'];
                $agent->business_id = $agentInfo['business_id'];
                $agent->taxpayer_id = $validated['taxpayer_id'];
                $agent->entity_name = $validated['entity_name'];
                $agent->entity_city = $validated['entity_city'];
                $agent->entity_address = $validated['entity_address'];
                $agent->entity_post_code = $validated['company_post_code'];
                $agent->markup = $validated['markup'];
                $agent->status = 'N';
                $agent->type = 'Agency';
                $agent_save =  $agent->save();
          //  }
            if ($agent_save) {
             //   $user->assignRole('subagent');
                return response()->json(['status' => 200, 'message' => 'Sub agent saved successfully', 'mail' => $agent->account_email]);
            
              // return redirect()->back()->with('success', 'Sub agent saved successfully.');
            } else {
                return response()->json(['error' => 'Something went wrong'], 500);
            }
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }


       // return response()->json(['message' => 'Step 1 saved successfully', 'status' => 201]);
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
            $user = new User;
            $user->username = $agentInfo['username'];
            $user->email = $agentInfo['account_email'];
            $user->password = bcrypt($agentInfo['password']);
            $save_user = $user->save();
            if ($save_user) {
                $latestSubagent = SubAgent::latest()->first();
                if (!$latestSubagent) {
                    $numb = 0;
                } else {
                    $numb = $latestSubagent->id + 1;
                }
                $agent = new SubAgent;
                $agent->user_id = $user->id;
                $agent->sub_agent_code = 'CT' . str_pad($numb, 4, '0', STR_PAD_LEFT);
               
                $agent->agency_name = $agentInfo['agency_name'];
                $agent->first_name = Str::beforeLast($agentInfo['agent_name'], ' ');
                $agent->last_name = Str::afterLast($agentInfo['agent_name'], ' ');
                $agent->address = $agentInfo['address'] . '@@@' . ($agentInfo['address_line'] ?: '');
                $agent->post_code = $agentInfo['post_code'];
                $agent->phone = $agentInfo['store_phone'];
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
                $agent_save =  $agent->save();
            }
            if ($agent_save) {
                $user->assignRole('subagent');
                return response()->json(['status' => 200, 'message' => 'Sub agent saved successfully', 'mail' => $agent->account_email]);
            } else {
                return response()->json(['error' => 'Something went wrong'], 500);
            }
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }


     public function paidcustomer()
    {
        $userId = Auth::user()->id;
        $agentId = Agent::Where('user_id', $userId)->first();
        $bookings = Booking::Where('agent_id', $agentId->user_id)->With(['folder', 'passengers', 'contact'])->get();
      //  $invoice = Booking::Where('id', $bookings->id)->With(['folder', 'passengers', 'contact', 'invoice'])->get();
      //  $invoice = Booking::Where('id', $bookings->id)->With(['folder', 'passengers', 'contact', 'invoice'])->first();
        $subagentList = SubAgent::Where('agent_id', $agentId->id)->get();
        $employeeList = Employee::Where('agent_id', $agentId->id)->get();
        return view('admin.content.subagents.paidcustomer', compact('bookings', 'agentId', 'subagentList', 'employeeList'));
    }

    public function unpaidcustomer()
    {
        $userId = Auth::user()->id;
        $agentId = Agent::Where('user_id', $userId)->first();
        $bookings = Booking::Where('agent_id', $agentId->user_id)->With(['folder', 'passengers', 'contact','booking_unpiadinvoice'])->get();
      //  $invoice = Booking::Where('id', $bookings->id)->With(['folder', 'passengers', 'contact', 'invoice'])->get();
      //  $invoice = Booking::Where('id', $bookings->id)->With(['folder', 'passengers', 'contact', 'invoice'])->first();
        $subagentList = SubAgent::Where('agent_id', $agentId->id)->get();
        $employeeList = Employee::Where('agent_id', $agentId->id)->get();
        return view('admin.content.subagents.unpaidcustomer', compact('bookings', 'agentId', 'subagentList', 'employeeList'));
    }

    public function subagents()
    {
        $user = Agent::Where('id', Auth::user()->id)->first();
        $subagents = SubAgent::Where('agent_id', $user->id)->get();
        return view('admin.content.subagents.index', compact('subagents'));
    }

    public function createSubagent()
    {
        $user = Agent::Where('id', Auth::user()->id)->first();
        $agent_id = $user->id;
        return view('admin.content.subagents.create', compact('agent_id'));
    }

    public function storeSubagent()
    {
        //
    }

    public function editSubagent($id)
    {
        $subagent = SubAgent::find($id);
        return view('admin.content.subagents.edit', compact('subagent'));
    }

    public function updateSubagent(Request $request)
    {
        $validator = Validator::make($request->all(), [
          //  'username' => 'required',
            'agent_name' => 'required|string',
            'agent_id' => 'required',
            'agency_name' => 'required|string',
            'website' => 'nullable|string',
            'password' => 'required',
           // 'account_email' => 'required|email|unique:sub_agents,account_email',
           // 'password' => 'nullable|string|min:8|regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&#])[A-Za-z\d@$!%*?&#]+$/',
            'address' => 'required|string',
            'address_line' => 'nullable|string',
            'city' => 'nullable|string',
            'post_code' => 'nullable|string|max:10',
            'state' => 'nullable|string',
            'country' => 'nullable|string',
            'store_manager_name' => 'nullable|string',
            'store_phone' => 'nullable|string|max:15',
            'store_email' => 'nullable|email',
            'store_manager_email' => 'nullable|email',
            'selling_currency' => 'nullable|string|max:3',
            'iata_number' => 'nullable|string',
            'store_id' => 'nullable|string',
            'business_id' => 'nullable|string',
            'taxpayer_id' => 'nullable',
            'id' => 'required',
            'entity_name' => 'nullable|string',
            'entity_city' => 'nullable|string',
            'entity_address' => 'nullable|string',
            'company_post_code' => 'nullable|string|max:10',
            'markup' => 'nullable',
        ], [
            'password.min' => 'The password must be at least 8 characters.',
            'password.regex' => 'The password must contain at least 1 uppercase, 1 lowercase, 1 number, and 1 special character.',
            'agent_id' => 'Agent ID not found please login again',
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $validated = $validator->validated();

        session(['update1' => $validated]);
        $agentInfo  = session('update1');

        try {
            
                      
            $agent = SubAgent::Where('id', $validated['id'])->first();
           // $agent->username = $agentInfo['username'];
          //  $agent->agent_id = $agentInfo['agent_id'];
            $agent->agency_name = $agentInfo['agency_name'];
            $agent->first_name = Str::beforeLast($agentInfo['agent_name'], ' ');
            $agent->last_name = Str::afterLast($agentInfo['agent_name'], ' ');
            $agent->address = $agentInfo['address'] . '@@@' . ($agentInfo['address_line'] ?: '');
            $agent->post_code = $agentInfo['post_code'];
           // $agent->account_email = $agentInfo['account_email'];
            $agent->phone = $agentInfo['store_phone'];
            $agent->website = $agentInfo['website'];
            $agent->agent_type = 'Agency';
            $agent->password = $agentInfo['password'] != null ?  bcrypt($agentInfo['password']) : $agent->password;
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
            $agent->markup = $validated['markup'];
            $agent_save =  $agent->update();
            if ($agent_save) {
               // return response()->json(['status' => 200, 'message' => 'Sub agent updated successfully', 'mail' => $agent->account_email]);
                 return redirect()->back()->with('success', 'Sub agent saved successfully.');
            } else {
                return response()->json(['error' => 'Something went wrong'], 500);
            }
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }


       // return response()->json(['message' => 'Subagent saved successfully', 'status' => 201]);
    }
    public function updateSubagentCompany(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'taxpayer_id' => 'required',
            'id' => 'required',
            'entity_name' => 'required|string',
            'entity_city' => 'required|string',
            'entity_address' => 'required|string',
            'company_post_code' => 'required|string|max:10',
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        $validated = $validator->validated();

        $agentInfo  = session('update1');

        try {
            $agent = SubAgent::Where('id', $validated['id'])->first();
            $agent->username = $agentInfo['username'];
            $agent->agent_id = $agentInfo['agent_id'];
            $agent->agency_name = $agentInfo['agency_name'];
            $agent->first_name = Str::beforeLast($agentInfo['agent_name'], ' ');
            $agent->last_name = Str::afterLast($agentInfo['agent_name'], ' ');
            $agent->address = $agentInfo['address'] . '@@@' . ($agentInfo['address_line'] ?: '');
            $agent->post_code = $agentInfo['post_code'];
            $agent->account_email = $agentInfo['account_email'];
            $agent->phone = $agentInfo['store_phone'];
            $agent->website = $agentInfo['website'];
            $agent->agent_type = 'Agency';
            $agent->password = $agentInfo['password'] != null ?  bcrypt($agentInfo['password']) : $agent->password;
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
            $agent_save =  $agent->update();
            if ($agent_save) {
                return response()->json(['status' => 200, 'message' => 'Sub agent updated successfully', 'mail' => $agent->account_email]);
            } else {
                return response()->json(['error' => 'Something went wrong'], 500);
            }
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    public function deleteSubagent(Request $request)
    {
        $sub = SubAgent::findOrFail($request->id);
        if ($sub) {
            $sub->delete();
            return response()->json(['status' => 200, 'message' => 'Sub agent deleted successfully']);
        }
    }

    public function changeStatus(Request $request)
    {
        $status = $request->status == 1 ? 0 : 1;
        $status = SubAgent::where('id', $request->id)->update(['status' => $status]);
        if ($status) {
            return response()->json(['success' => 'Status change successfully.']);
        } else {
            return response()->json(['error' => 'Something went wrong.']);
        }
    }

    public function report(Request $request)
    {
        $userId = Auth::user()->id;
        $agentId = Agent::Where('user_id', $userId)->first();
        $subagentUserIds = SubAgent::pluck('user_id');
        $bookings = Booking::Where('agent_id', $agentId->user_id)
            ->Where(function ($query) use ($subagentUserIds) {
                $query->WhereHas('invoice')->whereIn('booked_by', $subagentUserIds);
            })->With(['folder', 'invoice', 'passengers', 'contact'])->get();
        $subagents = SubAgent::get();
        return view('admin.content.subagents.report', compact('subagents', 'bookings'));
    }
    private function calculateLineCount($text, $cellWidth, $pdf)
    {
        $lineCount = 1; // Start with one line
        $words = explode(' ', $text); // Split text into words
        $currentLineWidth = 0;

        foreach ($words as $word) {
            $wordWidth = $pdf->GetStringWidth($word . ' '); // Get word width with a space
            if ($currentLineWidth + $wordWidth > $cellWidth) {
                // If adding this word exceeds the cell width, start a new line
                $lineCount++;
                $currentLineWidth = $wordWidth; // Start new line with the current word's width
            } else {
                $currentLineWidth += $wordWidth; // Add word width to the current line
            }
        }

        return $lineCount;
    }
    public function reportPdf(Request $request)
    {
        $dateRange = $request->input('report_dateRange');
        $customer = $request->input('customer');
        $customerQuery = SubAgent::query();
        if (!empty($customer)) {
            $customerQuery->WhereIn('id', $customer);
        }
        $filteredCustomers = $customerQuery->get();

        $bookingByCustomers = [];
        foreach ($filteredCustomers as $customer) {
            $query = Booking::query();
            $query->where('booked_by', $customer->user_id)->whereHas('invoice');
            if ($dateRange) {
                [$startDate, $endDate] = explode(' to ', $dateRange);
                $query->whereBetween('created_at', [$startDate, $endDate]);
            }
            $bookingByCustomers[$customer->id] = $query->with(['folder', 'passengers', 'contact'])->get();
        }
        $pdf = new FPDF('L', 'mm', 'A4');
        $pdf->AddPage();
        $pdf->SetMargins(10, 10);
        $pdf->SetFont('Arial', 'B', 16);

        $pdf->Image('assets/images/logo.jpg', 5, 5, 45, 15);
        $pdf->setY(8);
        $pdf->Cell(0, 10, 'Customer Report', 0, 1, 'C');

        $header = [
            'PNR No.',
            'Name',
            'Customer',
            'Booking Date',
            'Payment Status',
            'Total Recievable',
            'Recieved Payment',
            'Pending Amt',
        ];

        $pdf->SetFillColor(220, 220, 220);
        $pdf->setY(30);
        $pdf->SetFont('Arial', 'B', 8);

        foreach ($header as $col) {
            if ($col == 'Name') {
                $pdf->Cell(50, 18, $col, 0, 0, 'C', true);
            } else {
                $pdf->Cell(30, 18, $col, 0, 0, 'C', true);
            }
        }
        $pdf->Ln();

        foreach ($filteredCustomers as $supplier) {
            $pdf->SetFont('Arial', 'B', 12);
            $pdf->Cell(0, 10, $supplier['first_name'].$supplier['last_name'], 0, 1, 'L');

            $pdf->SetFont('Arial', '', 10);

            // Initialize totals for this supplier
            $totalReceivable = 0;
            $totalReceived = 0;
            $totalPending = 0;

            if (!empty($bookingByCustomers[$supplier->id])) {
                foreach ($bookingByCustomers[$supplier->id] as $b) {
                    $bookingDetails = json_decode($b->booking_details, true);

                    // Extract data
                    $pnr = $bookingDetails['Pnr'];
                    $name = $b->passengers->first()?->first_name . ' ' . $b->passengers->first()?->last_name;

                    // Calculate line count and row height
                    $pdf->SetFont('Arial', '', 10);
                    $cellWidth = 50; // Width for the name cell
                    $lineHeight = 5; // Height of a single line
                    $nameLineCount = $this->calculateLineCount($name, $cellWidth, $pdf);
                    $rowHeight = max($lineHeight, $nameLineCount * $lineHeight);

                    // Output booking details
                    $pdf->Cell(30, $rowHeight, $pnr, 0, 0, 'C');
                    $x = $pdf->GetX();
                    $y = $pdf->GetY();
                    $pdf->MultiCell($cellWidth, $lineHeight, $name, 0, 'L', false);
                    $pdf->SetXY($x + $cellWidth, $y);
                    $pdf->Cell(30, $rowHeight, SubAgent::Where('user_id', $b->booked_by)->first()->first_name . ' ' . SubAgent::Where('user_id', $b->booked_by)->first()->last_name, 0, 0, 'C');
                    $pdf->Cell(30, $rowHeight, $b->created_at->format('d-m-Y'), 0, 0, 'C');
                    $pdf->Cell(30, $rowHeight, $b->invoice->already_paid ? ($b->invoice->already_paid == $b->invoice->total_payable ? 'Paid' : 'Partially Paid') : 'Unpaid', 0, 0, 'C');
                    $pdf->Cell(30, $rowHeight, $b->invoice->total_recievable - $b->invoice->discount, 0, 0, 'C');
                    $pdf->Cell(30, $rowHeight, $b->invoice->already_paid, 0, 0, 'C');
                    $pdf->Cell(30, $rowHeight, $b->invoice->balance, 0, 0, 'C');

                    $pdf->Ln($rowHeight + 2); // Move to the next row

                    // Update totals
                    $totalReceivable += $b->invoice->total_recievable - $b->invoice->discount;
                    $totalReceived += $b->invoice->already_paid;
                    $totalPending += $b->invoice->balance;
                }

                // Output supplier totals
                $pdf->SetFont('Arial', 'B', 10);
                $pdf->Cell(170, 10, 'Totals:', 1, 0, 'L');
                $pdf->Cell(30, 10, number_format($totalReceivable, 2), 1, 0, 'C');
                $pdf->Cell(30, 10, number_format($totalReceived, 2), 1, 0, 'C');
                $pdf->Cell(30, 10, number_format($totalPending, 2), 1, 0, 'C');
                $pdf->Ln(12); // Move to the next line for spacing
            } else {
                // No bookings found for this supplier
                $pdf->Cell(0, 10, 'No bookings found.', 0, 1, 'C');
            }
        }


        $pdf->SetTitle('Customer  Report');
        $output = $pdf->Output('S');
        $pdfUrl = base64_encode($output);
        return response()->json(['status' => 'Success', 'pdfUrl' => 'data:application/pdf;base64,' . $pdfUrl]);
    }
}
