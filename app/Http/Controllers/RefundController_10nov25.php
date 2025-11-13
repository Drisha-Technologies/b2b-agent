<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Invoice;
use App\Models\InvoiceLog;
use App\Models\Refund;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RefundController extends Controller
{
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
            $refund->booking_id = $request->booking_id;
        }
        $save = $refund->save();
        if ($save) {
            $invoiceLog = new InvoiceLog;
            $invoiceLog->user_id = Auth::user()->id;
            $invoiceLog->action = 'Refund';
            $invoiceLog->details = 'Refund of ' . $refund->refund_amt . 'processed to ' . $refund->refund_type . ' for folder No.:' . $booking->folder->folder_no . '';
            $invoiceLog->save();
            return response()->json(['status' => 200, 'msg' => 'Refund Processed successfully']);
        } else {
            return response()->json(['status' => 500, 'msg' => 'Failed to process refund']);
        }
    }
}
