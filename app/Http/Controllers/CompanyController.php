<?php

namespace App\Http\Controllers;

use App\Models\Agent;
use App\Models\Booking;
use App\Models\Employee;
use App\Models\Invoice;
use App\Models\SubAgent;
use App\Models\Suppliers;
use App\Models\Companies;
use DateTime;
use FPDF;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;


class CompanyController extends Controller
{
    public function index()
    {
        $companies = Companies::all();
        return view('admin.content.company.index', compact('companies'));
    }
    public function report()
    {
        $userId = Auth::user()->id;
        $agentId = Agent::Where('user_id', $userId)->first();
        $bookings = Booking::Where('agent_id', $agentId->user_id)->WhereHas('invoice')->With(['folder', 'invoice', 'passengers', 'contact'])->get();
        $suppliers = Suppliers::get();
        return view('admin.content.suppliers.report', compact('bookings', 'suppliers'));
    }
    public function create()
    {
        return view('admin.content.company.create');
    }
    public function store(Request $request)
    {
        // $validator = Validator::make($request->all(), [
        //     'code' => 'required|string|unique:suppliers',
        //     'name' => 'required|string|unique:suppliers',
        //     'email' => 'required|email|max:255|unique:suppliers,email',
        //     'phone' => 'required|digits_between:10,15',
        //     'address' => 'required|string',
        // ]);
        // if ($validator->fails()) {
        //     return response()->json(['errors' => $validator->errors()], 422);
        // }
        // $validated = $validator->validated();

            $request->validate([
            'user_name' => 'required',
            'company_name' => 'required',
            'password' => 'required',
            'address' => 'required',
            'country' => 'required',
            'state' => 'required',
            'post_code' => 'required',
            'account_email' => 'required|email',
            'support_email' => 'nullable|email',
            'contact_no' => 'required',
            ]);

        try {
            $company = new Companies();
            $company->user_name = $request->user_name;
            $company->company_name = $request->company_name;
            $company->access_code = $request->access_code;
            $company->password = Hash::make($request->password);
            $company->currency = $request->currency;
            $company->address = $request->address;
            $company->country = $request->country;
            $company->state = $request->state;
            $company->post_code = $request->post_code;
            $company->account_email = $request->account_email;
            $company->support_email = $request->support_email;
            $company->secure_pin = $request->secure_pin;
            $company->contact_no = $request->contact_no;
            $company->fax_no = $request->fax_no;
            $company->atol_no = $request->atol_no;
            $company->website = $request->website;
            $company->atol_holder_name = $request->atol_holder_name;
            $company->abta_no = $request->abta_no;
            $company->iata_no = $request->iata_no;
            $company->api_username = $request->api_username;
            $company->api_password = $request->api_password;
            $company->api_pcc = $request->api_pcc;
            $company->access_queue = $request->access_queue;
            $company->status = $request->has('status') ? 'Y' : 'N';
            $company->price_breakup = $request->has('price_breakup') ? 'Y' : 'N';
            $company->invoice_remarks = $request->invoice_remarks;

            $save_company = $company->save();
            if ($save_company) {
               // return response()->json(['message' => 'Company added successfully', 'status' => 200]);
                   return redirect()->back()->with('success', 'Company created successfully.');

            } else {
                return response()->json(['message' => 'Something went wrong', 'status' => 500]);
            }
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    public function edit($id)
    {
        $company = Companies::find($id);
        return view('admin.content.company.edit', compact('company'));
    }
    public function update(Request $request)
    {
        // $validator = Validator::make($request->all(), [
        //     'code' => "required|string|unique:suppliers,code,{$request->id}",
        //     'name' => "required|string|unique:suppliers,name,{$request->id}",
        //     'email' => "required|email|max:255|unique:suppliers,email,{$request->id}",
        //     'phone' => 'required|digits_between:10,15',
        //     'address' => 'required|string',
        // ]);

        $request->validate([
            'user_name' => 'required',
            'company_name' => 'required',
            'password' => 'required',
            'address' => 'required',
            'country' => 'required',
            'state' => 'required',
            'post_code' => 'required',
            'account_email' => 'required|email',
            'support_email' => 'nullable|email',
            'contact_no' => 'required',
            ]);

        // if ($validator->fails()) {
        //     return response()->json(['errors' => $validator->errors()], 422);
        // }
        // $validated = $validator->validated();
        try {
            $company = Companies::find($request->id);
            
           
            $company->user_name = $request->user_name;
            $company->company_name = $request->company_name;
            $company->access_code = $request->access_code;
           // $company->password = Hash::make($request->password);
            $company->currency = $request->currency;
            $company->address = $request->address;
            $company->country = $request->country;
            $company->state = $request->state;
            $company->post_code = $request->post_code;
            $company->account_email = $request->account_email;
            $company->support_email = $request->support_email;
            $company->secure_pin = $request->secure_pin;
            $company->contact_no = $request->contact_no;
            $company->fax_no = $request->fax_no;
            $company->atol_no = $request->atol_no;
            $company->website = $request->website;
            $company->atol_holder_name = $request->atol_holder_name;
            $company->abta_no = $request->abta_no;
            $company->iata_no = $request->iata_no;
            $company->api_username = $request->api_username;
            $company->api_password = $request->api_password;
            $company->api_pcc = $request->api_pcc;
            $company->access_queue = $request->access_queue;
            $company->status = $request->has('status') ? 'Y' : 'N';
            $company->price_breakup = $request->has('price_breakup') ? 'Y' : 'N';
            $company->invoice_remarks = $request->invoice_remarks;




            $update_company = $company->update();
            if ($update_company) {
                //return response()->json(['message' => 'Company updated successfully', 'status' => 200]);
                return redirect()->back()->with('success', 'Company updated successfully.');

            } else {
                return response()->json(['message' => 'Something went wrong', 'status' => 500]);
            }
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    public function destroy(Request $request)
    {
        $delete_company = Companies::find($request->id)->delete();
        if ($delete_company) {
            return response()->json(['message' => 'Comapny deleted successfully', 'status' => 200]);
        } else {
            return response()->json(['message' => 'Something went wrong', 'status' => 500]);
        }
    }
    public function changeStatus(Request $request)
    {
        $status = $request->status == 1 ? 0 : 1;
        $status = Suppliers::where('id', $request->id)->update(['status' => $status]);
        if ($status) {
            return response()->json(['success' => 'Status change successfully.']);
        } else {
            return response()->json(['error' => 'Something went wrong.']);
        }
    }
    public function getStatementReport()
    {
        $suppliers = Suppliers::get();
        return view('admin.content.suppliers.get-statement-report', compact('suppliers'));
    }
    public function statementReport(Request $request)
    {
        $dateRange       = $request->input('report_dateRange');
        $balanceDueRange = $request->input('balanceDue_dateRange');
        $folder_no        = $request->input('report_folder_no');
        $reportOrderNo   = $request->input('report_order_no');
        $supplier        = $request->input('supplier');
        $vr_type         = $request->input('vr_type');
        $status          = $request->input('status');
        $supplier_group  = $request->input('supplier_group');
        $doc_no          = $request->input('report_doc_no');
        $business_area   = $request->input('business_area');
        $doc_grp         = $request->input('doc_grp');

        $supplierQuery = Suppliers::query();
        if (!empty($supplier)) {
            $supplierQuery->WhereIn('id', $supplier);
        }
        $filteredSuppliers = $supplierQuery->get();

        $bookingBySuppliers = [];

        foreach ($filteredSuppliers as $supplier) {

            $query = Booking::query();
            $query->whereHas('invoice', function ($query) use ($supplier) {
                $query->where('supplier_id', $supplier->id);
            });
            if ($dateRange) {
                [$startDate, $endDate] = explode(' to ', $dateRange);
                $query->whereBetween('created_at', [$startDate, $endDate]);
            }
            if ($balanceDueRange) {
                [$startDate, $endDate] = explode(' to ', $balanceDueRange);
                $query->whereHas('invoice', function ($query) use ($startDate, $endDate) {
                    $query->whereBetween('balance_due_date', [$startDate, $endDate]);
                });
            }
            if ($folder_no) {
                $query->whereHas('folder', function ($query) use ($folder_no) {
                    $query->whereIn('folder_no', $folder_no);
                });
            }
            if ($reportOrderNo) {
                $query->where('order_id', 'LIKE', '%' . $reportOrderNo . '%');
            }
            if ($status) {
                $query->where('status', 'LIKE', '%' . $status . '%');
            }
            $bookingBySuppliers[$supplier->id] = $query->with(['folder', 'passengers', 'contact'])->get();
        }
        // dd($bookingBySuppliers);
        $html = view('admin.parts.statementReport', compact('filteredSuppliers', 'bookingBySuppliers'))->render();

        return response()->json([
            'html'    => $html,
            'status'  => 200,
            'message' => 'Report Generated Successfully'
        ]);
    }

    public function statementReportPdf(Request $request)
    {
        $filteredSuppliers = $request->input('filteredSuppliers');
        $invoiceBySupplier = $request->input('bookingBySupplier');
        $pdf = new FPDF('L', 'mm', 'A4');
        $pdf->AddPage();
        $pdf->SetMargins(10, 10);

        // Logo
        $pdf->Image('assets/images/logo.jpg', 250, 5, 45, 15);
        $pdf->SetY(8);
        $pdf->SetFont('Arial', '', 10);

        // Date Range
        if (isset($request->report_dateRange)) {
            [$startDate, $endDate] = explode(' to ', $request->report_dateRange);
            $startDate = DateTime::createFromFormat('Y-m-d', $startDate)->format('d-m-Y');
            $endDate = DateTime::createFromFormat('Y-m-d', $endDate)->format('d-m-Y');
            $pdf->Cell(0, 8, 'Date Range: ' . $startDate . ' - ' . $endDate, 0, 1, 'L');
        }

        // Status
        if (isset($request->status)) {
            $pdf->Cell(0, 8, 'Status: ' . $request->status, 0, 1, 'L');
        }

        // Suppliers
        $pdf->Cell(16, 8, 'Suppliers: ', 0, 0, 'L');
        $supplierNames = implode(', ', array_column($filteredSuppliers, 'name'));
        $pdf->Cell(0, 8, $supplierNames, 0, 1, 'L');

        // Section Title
        $pdf->SetY(30);
        $pdf->SetFont('Arial', 'B', 16);
        $pdf->Cell(0, 10, 'Request for Commission', 0, 1, 'C');
        $pdf->SetFont('Arial', '', 10);
        $pdf->MultiCell(0, 6, "According to our records, commission is outstanding for bookings made with you, details shown below.\nPlease remit payment at your earliest convenience.", 0, 'L');

        // Define headers and initialize table with only required columns
        $headers = [
            'Invoice No.',
            'Invoice Date',
            'Folder No.',
            'Lead Passenger',
            'Buy Amount',
            'Comm. Amount',
            'Receivable'
        ];
        $cellWidth = 40;
        $cellHeight = 10;

        // Table Header Row
        $pdf->SetFillColor(220, 220, 220);
        $pdf->SetY(60);
        $pdf->SetFont('Arial', 'B', 8);

        foreach ($headers as $col) {
            $pdf->Cell($cellWidth, $cellHeight, $col, 1, 0, 'C', true);
        }
        $pdf->Ln();

        // Render rows for each supplier
        foreach ($filteredSuppliers as $supplier) {
            $pdf->SetFont('Arial', 'B', 12);
            $pdf->Cell(0, $cellHeight, $supplier['name'], 0, 1, 'L');

            $pdf->SetFont('Arial', '', 8);
            if (!empty($invoiceBySupplier[$supplier['id']])) {
                $buyTotal = 0;
                $dueTotal = 0;
                $commTotal = 0;

                foreach ($invoiceBySupplier[$supplier['id']] as $booking) {
                    $bookingData = json_decode($booking['booking_details'], true);
                    $name = $bookingData['Travellers'][0]['firstName'] . ' ' . $bookingData['Travellers'][0]['lastName'];

                    // Accumulate totals
                    $buyTotal += $booking['invoice']['buy'];
                    $commTotal += $booking['invoice']['commission'];
                    $dueTotal += $booking['invoice']['balance'];

                    // Split the "Lead Passenger" name if it exceeds a certain length
                    $splitName = (strlen($name) > 20) ? wordwrap($name, 20, "\n") : $name;
                    $nameLines = explode("\n", $splitName);
                    $lineCount = max(1, count($nameLines));
                    $rowHeight = $cellHeight * $lineCount;

                    // Render each cell in the row with adjusted height
                    $pdf->Cell($cellWidth, $rowHeight, $booking['invoice']['invoice_no'], 1, 0, 'C');

                    $date = DateTime::createFromFormat('Y-m-d\TH:i:s.u\Z', $booking['created_at']);
                    $pdf->Cell($cellWidth, $rowHeight, $date ? $date->format('d-m-Y') : 'N/A', 1, 0, 'C');

                    $pdf->Cell($cellWidth, $rowHeight, $booking['folder']['folder_no'], 1, 0, 'C');

                    // Lead Passenger cell
                    $xPos = $pdf->GetX();
                    $yPos = $pdf->GetY();
                    $lineCount = count($nameLines);

                    foreach ($nameLines as $index => $line) {
                        $pdf->SetXY($xPos, $yPos);

                        $border = '';
                        if ($index === 0) {
                            $border .= 'T';
                        }
                        if ($index === $lineCount - 1) {
                            $border .= 'B';
                        }

                        // Apply borders and print each line
                        $pdf->Cell($cellWidth, $cellHeight, $line, $border, 2, 'C');
                        $yPos += $cellHeight;
                    }

                    $pdf->SetXY($xPos + $cellWidth, $pdf->GetY() - $rowHeight);

                    // Buy Amount
                    $pdf->Cell($cellWidth, $rowHeight, number_format($booking['invoice']['buy'], 2), 1, 0, 'C');

                    // Comm. Amount
                    $pdf->Cell($cellWidth, $rowHeight, number_format($booking['invoice']['commission'], 2), 1, 0, 'C');

                    // Receivable
                    $pdf->Cell($cellWidth, $rowHeight, number_format($booking['invoice']['balance'], 2), 1, 1, 'C'); // Move to next line after each row
                }

                // Supplier totals row
                $pdf->SetFont('Arial', 'B', 8);
                $pdf->Cell($cellWidth * 4, $cellHeight, 'Totals:', 1, 0, 'R', true);
                $pdf->Cell($cellWidth, $cellHeight, number_format($buyTotal, 2), 1, 0, 'C', true);
                $pdf->Cell($cellWidth, $cellHeight, number_format($commTotal, 2), 1, 0, 'C', true);
                $pdf->Cell($cellWidth, $cellHeight, number_format($dueTotal, 2), 1, 1, 'C', true);
            }
        }

        // Output the PDF
        $pdf->SetTitle('Supplier Outstanding by Folder Balance Report');
        $output = $pdf->Output('S');
        $pdfUrl = base64_encode($output);
        return response()->json(['status' => 'Success', 'pdfUrl' => 'data:application/pdf;base64,' . $pdfUrl]);
    }

    public function getOutstandingByFolderBalance()
    {
        $suppliers = Suppliers::get();

        $agent = Agent::Where('user_id', Auth::user()->id)->first();
        $subagentList = SubAgent::Where('agent_id', $agent->id)->get();

        return view('admin.content.suppliers.get-outstanding-by-folder-balance', compact('suppliers', 'subagentList',));
    }

    public function outstandingByFolderBalance(Request $request)
    {
        $dateRange = $request->input('report_dateRange');
        $selection = $request->input('selection');
        $folder_no = $request->input('report_folder_no');
        $reportDocNo = $request->input('report_doc_no');        // Document number
        $supplier = $request->input('supplier');                // Array of supplier IDs
        $branch = $request->input('branch');                    // Branch (if applicable)
        $customers = $request->input('customers');                    // Status (if applicable)
        $status = $request->input('status');                    // Status (if applicable)

        $supplierQuery = Suppliers::query();
        if (!empty($supplier)) {
            $supplierQuery->Where('id', $supplier);
        }
        $filteredSuppliers = $supplierQuery->get();

        $bookingBySuppliers = [];

        foreach ($filteredSuppliers as $supplier) {

            $query = Booking::query();
            $query->whereHas('invoice', function ($query) use ($supplier) {
                $query->where('supplier_id', $supplier->id);
            });
            if ($dateRange) {
                [$startDate, $endDate] = explode(' to ', $dateRange);
                $query->whereBetween('created_at', [$startDate, $endDate]);
            }
            if ($folder_no) {
                $query->whereHas('folder', function ($query) use ($folder_no) {
                    $query->whereIn('folder_no', $folder_no);
                });
            }
            if ($branch) {
                $query->whereHas('invoice', function ($query) use ($branch) {
                    $query->whereIn('branch_id', $branch);
                });
            }
            if ($customers) {
                $query->whereIn('sub_agent_id', $status);
            }
            if ($status) {
                $query->where('status', 'LIKE', '%' . $status . '%');
            }
            $bookingBySuppliers[$supplier->id] = $query->with(['folder', 'passengers', 'contact'])->get();
        }

        $html = view('admin.parts.outstandingByFolderBalance', compact('filteredSuppliers', 'bookingBySuppliers'))->render();
        return response()->json(['html' => $html, 'status' => 200, 'message' => 'Report Generated Successfully']);
    }
    // public function outstandingByFolderPdf(Request $request)
    // {
    //     $filteredSuppliers = $request->input('filteredSuppliers');
    //     $invoiceBySupplier = $request->input('invoiceBySupplier');
    //     $bookingBySupplier = $request->input('bookingBySupplier');

    //     $pdf = new FPDF('L', 'mm', 'A3');
    //     $pdf->AddPage();
    //     $pdf->SetMargins(10, 10);
    //     $pdf->SetFont('Arial', 'B', 16);

    //     $pdf->Image('assets/images/logo.jpg', 5, 5, 45, 15);
    //     $pdf->setY(8);
    //     $pdf->Cell(0, 10, 'Supplier Outstanding by Folder Balance Report', 0, 1, 'C');

    //     $header = [
    //         'Travel Date',
    //         'Lead Passenger',
    //         'Folder No.',
    //         'Inet Ref',
    //         'Customer',
    //         'Destination',
    //         'Customer Pay Status',
    //         'Status',
    //         'Buy Amount',
    //         'Dep. Due Date',
    //         'Deposit Amt.',
    //         'Bal. Due Date',
    //         'Balance Amt.'
    //     ];

    //     $pdf->SetFillColor(220, 220, 220);
    //     $pdf->setY(30);
    //     $pdf->SetFont('Arial', 'B', 8);

    //     foreach ($header as $col) {
    //         $pdf->Cell(30, 18, $col, 0, 0, 'C', true);
    //     }
    //     $pdf->Ln();

    //     foreach ($filteredSuppliers as $supplier) {
    //         $pdf->SetFont('Arial', 'B', 12);
    //         $pdf->Cell(0, 10, $supplier['name'], 0, 1, 'L');

    //         $pdf->SetFont('Arial', '', 8);
    //         if (!empty($bookingBySupplier[$supplier['id']])) {
    //             foreach ($invoiceBySupplier[$supplier['id']] as $booking) {
    //                 $bookingData = json_decode($booking['booking_data'], true);

    //                 $name = $bookingData['Travellers'][0]['firstName'] . ' ' . $bookingData['Travellers'][0]['lastName'];
    //                 $destination = $bookingData['Itinerary']['Citypairs'][0]['FlightSegment'][count($bookingData['Itinerary']['Citypairs'][0]['FlightSegment']) - 1]['ArrivalLocationCode'];
    //                 $customerName = findUserbyId($booking['sub_agent_id'])?->first_name . ' ' . findUserbyId($booking['sub_agent_id'])?->last_name;

    //                 // Travel Date
    //                 $pdf->Cell(30, 18, \Carbon\Carbon::parse($bookingData['Itinerary']['Citypairs'][0]['FlightSegment'][0]['DepartureDateTime'])->format('d-m-Y'), 0, 0, 'C');

    //                 // Lead Passenger (MultiCell)
    //                 $x = $pdf->GetX();
    //                 $y = $pdf->GetY();
    //                 $pdf->MultiCell(30, 4, $name, 0);
    //                 $pdf->SetXY($x + 30, $y); // Reset X to the right position

    //                 // Folder No.
    //                 $pdf->Cell(30, 18, $booking['folder_id'], 0, 0, 'C');

    //                 // Inet Ref
    //                 $pdf->Cell(30, 18, 'Inet Ref', 0, 0, 'C');

    //                 // Customer (MultiCell)
    //                 $x = $pdf->GetX();
    //                 $y = $pdf->GetY();
    //                 $pdf->MultiCell(30, 4, $customerName, 0);
    //                 $pdf->SetXY($x + 30, $y);

    //                 // Destination
    //                 $pdf->Cell(30, 18, $destination, 0);

    //                 // Customer Pay Status
    //                 $pdf->Cell(30, 18, 'Customer Pay Status', 0, 0, 'C');

    //                 // Status
    //                 $pdf->Cell(30, 18, $booking['status'], 0, 0, 'C');

    //                 // Buy Amount
    //                 $pdf->Cell(30, 18, $booking['buy'], 0, 0, 'C');

    //                 // Dep. Due Date
    //                 $pdf->Cell(30, 18, 'Dep. Due Date', 0, 0, 'C');

    //                 // Deposit Amt.
    //                 $pdf->Cell(30, 18, $booking['already_paid'], 0, 0, 'C');

    //                 // Bal. Due Date
    //                 $pdf->Cell(30, 18, $booking['balance_due_date'] ? \Carbon\Carbon::parse($booking['balance_due_date'])->format('d-m-Y') : '', 0, 0, 'C');

    //                 // Balance Amt.
    //                 $pdf->Cell(30, 18, $booking['balance'], 0, 0, 'C');

    //                 $pdf->Ln();
    //             }
    //         }
    //     }

    //     $pdf->SetTitle('Supplier Outstanding by Folder Balance Report');
    //     $output = $pdf->Output('S');
    //     $pdfUrl = base64_encode($output);
    //     return response()->json(['status' => 'Success', 'pdfUrl' => 'data:application/pdf;base64,' . $pdfUrl]);
    // }
    public function outstandingByFolderBalancePdf(Request $request)
    {
        $filteredSuppliers = $request->input('filteredSuppliers');
        $bookingBySupplier = $request->input('bookingBySupplier');

        $pdf = new FPDF('L', 'mm', 'A3');
        $pdf->AddPage();
        $pdf->SetMargins(10, 10);
        $pdf->SetFont('Arial', 'B', 16);

        $pdf->Image('assets/images/logo.jpg', 5, 5, 45, 15);
        $pdf->setY(8);
        $pdf->Cell(0, 10, 'Supplier Outstanding by Folder Balance Report', 0, 1, 'C');

        $header = [
            'Travel Date',
            'Lead Passenger',
            'Folder No.',
            'Inet Ref',
            'Customer',
            'Destination',
            'Customer Pay Status',
            'Status',
            'Buy Amount',
            'Dep. Due Date',
            'Deposit Amt.',
            'Bal. Due Date',
            'Balance Amt.'
        ];

        $pdf->SetFillColor(220, 220, 220);
        $pdf->setY(30);
        $pdf->SetFont('Arial', 'B', 8);

        foreach ($header as $col) {
            $pdf->Cell(30, 18, $col, 0, 0, 'C', true);
        }
        $pdf->Ln();

        foreach ($filteredSuppliers as $supplier) {
            $pdf->SetFont('Arial', 'B', 12);
            $pdf->Cell(0, 10, $supplier['name'], 0, 1, 'L');

            $pdf->SetFont('Arial', '', 8);
            if (!empty($bookingBySupplier[$supplier['id']])) {
                foreach ($bookingBySupplier[$supplier['id']] as $booking) {
                    $bookingData = json_decode($booking['booking_details'], true);

                    $name = $bookingData['Travellers'][0]['firstName'] . ' ' . $bookingData['Travellers'][0]['lastName'];
                    $destination = $bookingData['Itinerary']['Citypairs'][0]['FlightSegment'][count($bookingData['Itinerary']['Citypairs'][0]['FlightSegment']) - 1]['ArrivalLocationCode'];
                    $customerName = findUserbyId($booking['sub_agent_id'])?->first_name . ' ' . findUserbyId($booking['sub_agent_id'])?->last_name;

                    // Travel Date
                    $pdf->Cell(30, 18, \Carbon\Carbon::parse($bookingData['Itinerary']['Citypairs'][0]['FlightSegment'][0]['DepartureDateTime'])->format('d-m-Y'), 0, 0, 'C');

                    // Lead Passenger (MultiCell)
                    $x = $pdf->GetX();
                    $y = $pdf->GetY();
                    $pdf->MultiCell(30, 4, $name, 0);
                    $pdf->SetXY($x + 30, $y); // Reset X to the right position

                    // Folder No.
                    $pdf->Cell(30, 18, $booking['folder']['folder_no'], 0, 0, 'C');

                    // Inet Ref
                    $pdf->Cell(30, 18, 'Inet Ref', 0, 0, 'C');

                    // Customer (MultiCell)no
                    $x = $pdf->GetX();
                    $y = $pdf->GetY();
                    $pdf->MultiCell(30, 4, $customerName, 0);
                    $pdf->SetXY($x + 30, $y);

                    // Destination
                    $pdf->Cell(30, 18, $destination, 0);

                    // Customer Pay Status
                    $pdf->Cell(30, 18, 'Customer Pay Status', 0, 0, 'C');

                    // Status
                    $pdf->Cell(30, 18, $booking['status'], 0, 0, 'C');

                    // Buy Amount
                    $pdf->Cell(30, 18, $booking['invoice']['buy'], 0, 0, 'C');

                    // Dep. Due Date
                    $pdf->Cell(30, 18, 'Dep. Due Date', 0, 0, 'C');

                    // Deposit Amt.
                    $pdf->Cell(30, 18, $booking['invoice']['already_paid'], 0, 0, 'C');

                    // Bal. Due Date
                    $pdf->Cell(30, 18, $booking['invoice']['balance_due_date'] ? \Carbon\Carbon::parse($booking['invoice']['balance_due_date'])->format('d-m-Y') : '', 0, 0, 'C');

                    // Balance Amt.
                    $pdf->Cell(30, 18, $booking['invoice']['balance'], 0, 0, 'C');

                    $pdf->Ln();
                }
            }
        }

        $pdf->SetTitle('Supplier Outstanding by Folder Balance Report');
        $output = $pdf->Output('S');
        $pdfUrl = base64_encode($output);
        return response()->json(['status' => 'Success', 'pdfUrl' => 'data:application/pdf;base64,' . $pdfUrl]);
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
        $supplier = $request->input('supplier');
        $supplierQuery = Suppliers::query();
        if (!empty($supplier)) {
            $supplierQuery->WhereIn('id', $supplier);
        }
        $filteredSuppliers = $supplierQuery->get();

        $bookingBySuppliers = [];
        foreach ($filteredSuppliers as $supplier) {
            $query = Booking::query();
            $query->whereHas('invoice', function ($query) use ($supplier) {
                $query->where('supplier_id', $supplier->id);
            });
            if ($dateRange) {
                [$startDate, $endDate] = explode(' to ', $dateRange);
                $query->whereBetween('created_at', [$startDate, $endDate]);
            }
            $bookingBySuppliers[$supplier->id] = $query->with(['folder', 'passengers', 'contact'])->get();
        }
        $pdf = new FPDF('L', 'mm', 'A4');
        $pdf->AddPage();
        $pdf->SetMargins(10, 10);
        $pdf->SetFont('Arial', 'B', 16);

        $pdf->Image('assets/images/logo.jpg', 5, 5, 45, 15);
        $pdf->setY(8);
        $pdf->Cell(0, 10, 'Supplier Outstanding by Folder Balance Report', 0, 1, 'C');

        $header = [
            'PNR No.',
            'Name',
            'Supplier',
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

        foreach ($filteredSuppliers as $supplier) {
            $pdf->SetFont('Arial', 'B', 12);
            $pdf->Cell(0, 10, $supplier['name'], 0, 1, 'L');

            $pdf->SetFont('Arial', '', 10);

            // Initialize totals for this supplier
            $totalReceivable = 0;
            $totalReceived = 0;
            $totalPending = 0;

            if (!empty($bookingBySuppliers[$supplier->id])) {
                foreach ($bookingBySuppliers[$supplier->id] as $b) {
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
                    $pdf->Cell(30, $rowHeight, Suppliers::Where('id', $b->invoice->supplier_id)->first()->name, 0, 0, 'C');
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
                $pdf->Cell(170, 10, 'Supplier Totals:', 1, 0, 'L');
                $pdf->Cell(30, 10, number_format($totalReceivable, 2), 1, 0, 'C');
                $pdf->Cell(30, 10, number_format($totalReceived, 2), 1, 0, 'C');
                $pdf->Cell(30, 10, number_format($totalPending, 2), 1, 0, 'C');
                $pdf->Ln(12); // Move to the next line for spacing
            } else {
                // No bookings found for this supplier
                $pdf->Cell(0, 10, 'No bookings found.', 0, 1, 'C');
            }
        }


        $pdf->SetTitle('Supplier  Report');
        $output = $pdf->Output('S');
        $pdfUrl = base64_encode($output);
        return response()->json(['status' => 'Success', 'pdfUrl' => 'data:application/pdf;base64,' . $pdfUrl]);
    }
}
