<?php

namespace App\Http\Controllers;

use App\Models\Bank;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BankController extends Controller
{
    public function index()
    {
        $banks = Bank::all();
        return view('admin.content.banks.index', compact('banks'));
    }
    public function create()
    {
        return view('admin.content.banks.create');
    }
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string',
            'holder_name' => 'required|string',
            'account_number' => 'required|integer',
            'ifsc_code' => 'required|string',
            'branch' => 'required|string',
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        $validated = $validator->validated();

        $bank = new Bank;
        $bank->name = $validated['name'];
        $bank->holder_name = $validated['holder_name'];
        $bank->account_number = $validated['account_number'];
        $bank->ifsc_code = $validated['ifsc_code'];
        $bank->branch = $validated['branch'];
        $bankSave = $bank->save();
        if (!$bankSave) {
            return response()->json(['status' => 500, 'message' => 'Failed to save the bank']);
        }
        return response()->json(['status' => 200, 'message' => 'Bank saved successfully']);
    }
    public function edit($id)
    {
        $bank = Bank::find($id);
        return view('admin.content.banks.edit', compact('bank'));
    }
    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => "required|string",
            'holder_name' => "required|string",
            'account_number' => "required|integer",
            'ifsc_code' => "required|string",
            'branch' => "required|string",
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        $validated = $validator->validated();

        $bank = Bank::find($request->id);
        $bank->name = $validated['name'];
        $bank->holder_name = $validated['holder_name'];
        $bank->account_number = $validated['account_number'];
        $bank->ifsc_code = $validated['ifsc_code'];
        $bank->branch = $validated['branch'];
        $bankUpdate = $bank->update();
        if (!$bankUpdate) {
            return response()->json(['status' => 500, 'message' => 'Failed to update the bank']);
        }
        return response()->json(['status' => 200, 'message' => 'Bank updated successfully']);
    }
    public function delete(Request $request)
    {
        $bank = Bank::find($request->id);
        $bankDel = $bank->delete();
        if (!$bankDel) {
            return response()->json(['status' => 500, 'message' => 'Failed to delete the bank']);
        }
        return response()->json(['status' => 200, 'message' => 'Bank deleted successfully']);
    }
    public function changeStatus(Request $request)
    {
        $status = $request->status == 1 ? 0 : 1;
        $status = Bank::where('id', $request->id)->update(['status' => $status]);
        if ($status) {
            return response()->json(['success' => 'Status change successfully.']);
        } else {
            return response()->json(['error' => 'Something went wrong.']);
        }
    }
}
