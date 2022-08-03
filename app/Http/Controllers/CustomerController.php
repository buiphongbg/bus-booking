<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CustomerController extends Controller
{
    public function __construct()
    {
        //$this->middleware('role_or_permission:admin|customers.index');
    }

    public function index(Request $request)
    {
        $limit = $request->input('limit', 15);
        $customers = Customer::paginate($limit);
        return view('customer.listing', compact('customers', 'limit'));
    }

    public function create()
    {
        return view('customer.create');
    }

    public function store(Request $request)
    {
        $rules = array(
            'name' => 'required',
            'email' => 'required|email',
            'phone' => 'required',
        );
        $validator = Validator::make($request->input(), $rules);

        // process the login
        if ($validator->fails()) {
            return redirect()->back()->withInput()->withErrors($validator);
        } else {
            $customer_data = $request->only(['name', 'email', 'phone']);
            $customer = new Customer($customer_data);
            $customer->save();
            return redirect()->route('customers.index')->withSuccess(__('Create customer successfully.'));
        }
    }

    public function edit(Customer $customer)
    {
        return view('customer.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $rules = array(
            'name' => 'required',
            'email' => 'required|email',
            'phone' => 'required',
        );
        $validator = Validator::make($request->input(), $rules);

        // process the login
        if ($validator->fails()) {
            return redirect()->back()->withInput()->withErrors($validator);
        } else {
            $update_data = $request->only(['name', 'email', 'phone']);
            $customer->update($update_data);
            return redirect(route('customers.index'));
        }
    }

    public function destroy(Customer $customer)
    {
        $customer->delete();
        return redirect()->route('customers.index')->withSuccess(__('Bus type delete successfully.'));
    }

    public function show()
    {

    }

    public function generateVIPCode(Customer $customer)
    {
        if (empty($customer->vip_number)) {
            return date('dmY') . (str_pad($customer->id, 6, '0', STR_PAD_LEFT));
        }
        return false;
    }

    public function getDataForAutoComplete(Request $request): array
    {
        if ($request->input('phone_number')) {
            $customers = Customer::where('phone', 'like', '%' . $request->input('phone') . '%')
                ->select('id', 'name', 'phone', 'email')->get();
            return [
                'success' => true,
                'suggestions' => $customers->map(function ($customer) {
                    return [
                        'data' => $customer->phone,
                        'value' => $customer->phone,
                        'name' => $customer->name,
                        'email' => $customer->email,
                        'vip_number' => $customer->vip_number,
                        'alt_phone' => $customer->alt_phone
                    ];
                })
            ];
        }
        return [
            'success' => false,
            'message' => ''
        ];
    }
}
