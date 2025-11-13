<?php

namespace App\Http\Controllers;

use App\Models\Agent;
use App\Models\Booking;
use App\Models\Employee;
use App\Models\SubAgent;
use App\Models\User;
use App\Models\UserEmployee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use FPDF;

class EmployeeController extends Controller
{
    public function index()
    {
        $user = Agent::Where('id', Auth::user()->id)->first();
//        $employees = Employee::select('employees.*','employees.name as name', 'users.name as username', 'users.email')->Where('agent_id', '=', $user->id)->join('users', 'users.id', '=', 'employees.user_id')->get();
          $employees = Employee::select('employees.*','employees.name as name', 'agents.username as username', 'agents.account_email as email')->Where('employees.agent_id', '=', $user->id)->leftjoin('agents', 'agents.id', '=', 'employees.user_id')->get();
 
        return view('admin.content.employee.index', compact('employees'));
    }

    public function createEmployee()
    {
        $user = Agent::Where('id', Auth::user()->id)->first();
        $agent_id = $user->id;
        return view('admin.content.employee.create', compact('agent_id'));
    }

    public function storeEmployee(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string',
            'username' => 'required|unique:agents',           
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required',
           // 'email' => 'required|email|max:255|unique:agents,account_email',
            'phone' => 'required|digits_between:10,15',
            'current_address' => 'required|string',
            'permanent_address' => 'required|string',
            'joining_date' => 'required',
            'photo' => 'required|image|mimes:jpeg,png,webp|max:1024',
            'id_number' => 'required|string|unique:employees,id_number',
            'id_photo' => 'required|image|mimes:jpeg,png,webp|max:1024',
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        $validated = $validator->validated();
        try {


             $user = SubAgent::Where('id', Auth::user()->id)->first();
             $company_id = $user->company_id;
            $latestSubagent = SubAgent::latest()->first();
            if (!$latestSubagent) {
                $numb = 0;
            } else {
                $numb = $latestSubagent->id + 1;
            }
            $agent = new SubAgent;

            $agent->sub_agent_code = 'CT' . str_pad($numb, 4, '0', STR_PAD_LEFT);
            $agent->company_id = $user->company_id;
            $agent->agent_id = $user->id;
            $agent->username = $validated['username'];
            $agent->password = bcrypt($validated['password']);
            $agent->account_email = $validated['email'];
            
            $agent->agency_name = $validated['name'];
            $agent->first_name = Str::beforeLast($validated['name'], ' ');
            $agent->last_name = Str::afterLast($validated['name'], ' ');

            
            $agent->address = $validated['current_address'];
            
            $agent->phone = $validated['phone'];    
            $agent->post_code =' ';
            $agent->website =' ';
            $agent->status = 'N';
            $agent->type = 'Employee';
            $agent_save =  $agent->save();

            // $user = new UserEmployee;
            // $user->name = Str::of($validated['name'])->camel();
            // $user->password = bcrypt($validated['phone']);
            // $user->email = $validated['email'];
            // $user->user_id = 0;
            // $user->user_role=3;
            // $user->account_email = $validated['email'];
            // $user->agency_name = $validated['name'];
            // $user->type = 'Employee';
           // $save_user = $user->save();
           
           // if ($save_user) {
                $employee = new Employee;
                //$employee->user_id = $user->id;

                $employee->user_id = $agent->id;
                
               // $employee->agent_id = $agent->id;
                $employee->agent_id = $request['agent_id'];
                $employee->name = $validated['name'];
                $employee->phone = $validated['phone'];
                $employee->current_address = $validated['current_address'];
                $employee->permanent_address = $validated['permanent_address'];
                $employee->joining_date = $validated['joining_date'];
                if ($request->file('photo')) {
                    $file = $request->file('photo');
                    $name = Str::slug($request['name']) . '_pic' . '.' . $file->getClientOriginalExtension();
                    $file->move(public_path() . '/uploads/employees/', $name);
                    $employee->photo = 'uploads/employees/' . $name;
                }
                $employee->id_number = $validated['id_number'];
                if ($request->file('id_photo')) {
                    $file = $request->file('id_photo');
                    $name = Str::slug($request['name']) . '_id' . '.' . $file->getClientOriginalExtension();
                    $file->move(public_path() . '/uploads/employees/', $name);
                    $employee->id_photo = 'uploads/employees/' . $name;
                }
                $employee->save();
               // $user->assignRole('employee');
           // }
            return response()->json(['message' => 'Employee added successfully', 'status' => 200]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    public function changeStatus(Request $request)
    {
        $status = $request->status == 1 ? 0 : 1;
        $status = Employee::where('id', $request->id)->update(['status' => $status]);
        if ($status) {
            return response()->json(['success' => 'Status change successfully.']);
        } else {
            return response()->json(['error' => 'Something went wrong.']);
        }
    }

    public function editEmployee($id)
    {
       // $emp = Employee::find($id);
                  $emp = Employee::select('employees.*','employees.name as name', 'agents.username as username', 'agents.account_email as email')->Where('employees.id', '=', $id)->leftjoin('agents', 'agents.id', '=', 'employees.user_id')->first();

        return view('admin.content.employee.edit', compact('emp'));
    }

    public function updateEmployee(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string',
            'email' => 'required|email|max:255',
            'phone' => 'required|digits_between:10,15',
            'current_address' => 'required|string',
            'permanent_address' => 'required|string',
            'joining_date' => 'required',
            'photo' => 'nullable|image|mimes:jpeg,png,webp|max:1024',
            'id_number' => 'required|string',
            'id_photo' => 'nullable|image|mimes:jpeg,png,webp|max:1024',
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        $validated = $validator->validated();
        try {
            $employee = Employee::Where('id', $request['id'])->first();
            $employee->agent_id = Auth::User()->id;
            $employee->name = $validated['name'];
          //  $employee->email = $validated['email'];
            $employee->phone = $validated['phone'];
            $employee->current_address = $validated['current_address'];
            $employee->permanent_address = $validated['permanent_address'];
            $employee->joining_date = $validated['joining_date'];
            if ($request->file('photo')) {
                $old = $employee->photo;
                if (file_exists(public_path() . '/' . ($old))) {
                    unlink(public_path() . '/' . ($old));
                }
                $file = $request->file('photo');
                $name = Str::slug($request['name']) . '_pic' . '.' . $file->getClientOriginalExtension();
                $file->move(public_path() . '/uploads/employees/', $name);
                $employee->photo = 'uploads/employees/' . $name;
            }
            $employee->id_number = $validated['id_number'];
            if ($request->file('id_photo')) {
                $old = $employee->id_photo;
                if (file_exists(public_path() . '/' . ($old))) {
                    unlink(public_path() . '/' . ($old));
                }
                $file = $request->file('id_photo');
                $name = Str::slug($request['name']) . '_id' . '.' . $file->getClientOriginalExtension();
                $file->move(public_path() . '/uploads/employees/', $name);
                $employee->id_photo = 'uploads/employees/' . $name;
            }
           // $employee->username = Str::of($validated['name'])->camel();
           // $employee->password = bcrypt($validated['phone']);
            $employee->update();
            return response()->json(['message' => 'Employee update successfully', 'status' => 200]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function deleteEmployee(Request $request)
    {
        $emp = Employee::findOrFail($request->id);
        if ($emp) {
            $emp_del = $emp->delete();
            if ($emp_del) {
                if (file_exists(public_path() . '/' . ($emp->photo))) {
                    unlink(public_path() . '/' . ($emp->photo));
                }
                if (file_exists(public_path() . '/' . ($emp->id_photo))) {
                    unlink(public_path() . '/' . ($emp->id_photo));
                }
                return response()->json(['status' => 200, 'message' => 'Employee deleted successfully']);
            }
        }
    }
    public function report(Request $request)
    {
        $userId = Auth::user()->id;
        $agentId = Agent::Where('user_id', $userId)->first();
        $empUserIds = Employee::pluck('user_id');
        $bookings = Booking::Where('agent_id', $agentId->user_id)
            ->Where(function ($query) use ($empUserIds) {
                $query->WhereHas('invoice')->whereIn('booked_by', $empUserIds);
            })->With(['folder', 'invoice', 'passengers', 'contact'])->get();
        $employees = Employee::get();
        return view('admin.content.employee.report', compact('employees', 'bookings'));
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
        $customer = $request->input('employee');
        $customerQuery = Employee::query();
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
        $pdf->Cell(0, 10, 'Employee Report', 0, 1, 'C');

        $header = [
            'PNR No.',
            'Name',
            'Employee',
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
            $pdf->Cell(0, 10, $supplier['name'], 0, 1, 'L');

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
                    $pdf->Cell(30, $rowHeight, Employee::Where('user_id', $b->booked_by)->first()->name, 0, 0, 'C');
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


        $pdf->SetTitle('Employee  Report');
        $output = $pdf->Output('S');
        $pdfUrl = base64_encode($output);
        return response()->json(['status' => 'Success', 'pdfUrl' => 'data:application/pdf;base64,' . $pdfUrl]);
    }
}
