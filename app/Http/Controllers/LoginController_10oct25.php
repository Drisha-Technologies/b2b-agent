<?php

namespace App\Http\Controllers;

use App\Models\Agent;
use App\Models\Employee;
use App\Models\SubAgent;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLogin()
    {
        return view('front.content.agent-login');
    }

    // public function login(Request $request)
    // {
    //     $credentials = $request->only('account_email', 'password');
    //     if (Auth::guard('agent')->attempt($credentials)) {
    //         return response()->json(['status' => 200, 'message' => 'Login successful', 'url' => '/dashboard']);
    //     }
    //     if (Auth::guard('subagent')->attempt($credentials)) {
    //         return response()->json(['status' => 200, 'message' => 'Login successful', 'url' => '/dashboard']);
    //     }
    //     return response()->json(['status' => 401, 'message' => 'Invalid credentials']);
    // }
    // public function logout(Request $request)
    // {
    //     if (Auth::guard('agent')->check()) {
    //         Auth::guard('agent')->logout();
    //     } elseif (Auth::guard('subagent')->check()) {
    //         Auth::guard('subagent')->logout();
    //     }

    //     $request->session()->invalidate();
    //     $request->session()->regenerateToken();

    //     return redirect('/');
    // }

    public function dashboard()
    {
        // $user = User::Where('id', Auth::user()->id)->With('roles')->first();
        
        // if ($user->roles[0]->name == 'agent') {
        //     $details = Agent::Where('user_id', $user->id)->first();
        // } elseif ($user->roles[0]->name == 'subagent') {
        //     $details = SubAgent::Where('user_id', $user->id)->first();
        // } elseif ($user->roles[0]->name == 'employee') {
        //     $details = Employee::Where('user_id', $user->id)->first();
        // }

        
        $user = Agent::Where('id', Auth::user()->id)->first();
        
        $details = Agent::Where('id', Auth::user()->id)->first();

        return view('admin.content.dashboard', compact('user', 'details'));
    }

    public function dashboard_old()
    {
        $user = User::Where('id', Auth::user()->id)->With('roles')->first();
        if ($user->roles[0]->name == 'agent') {
            $details = Agent::Where('user_id', $user->id)->first();
        } elseif ($user->roles[0]->name == 'subagent') {
            $details = SubAgent::Where('user_id', $user->id)->first();
        } elseif ($user->roles[0]->name == 'employee') {
            $details = Employee::Where('user_id', $user->id)->first();
        }
        return view('admin.content.dashboard', compact('user', 'details'));
    }

}
