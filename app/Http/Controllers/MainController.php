<?php

namespace App\Http\Controllers;



use App\Models\Agent;
use App\Models\Customer;
use Illuminate\Http\Request;

class MainController extends Controller
{
    public function index()
    {
        return view('empty');
    }

    public function start()
    {
        return view('welcome');
    }

    public function dashboard()
    {
        $totalCustomer = Customer::count();
        return view('dashboard', compact('totalCustomer'));
    }

    public function booking(){
        return view('booking.index');
    }

    public function checkAgentCode(Request $request)
    {
        if (!empty($request->input('agent_code'))) {
            if (Agent::where('code', $request->input('agent_code'))->where('status', 1)->count() > 0) {
                return [
                    'success' => true,
                    'message' => '',
                    'url' => route('login')
                ];
            }
        }

        return [
            'success' => false,
            'message' => __('Incorrect code')
        ];
    }
}
