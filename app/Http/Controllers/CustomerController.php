<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Services\CustomerService;
use Carbon\Carbon;
use Carbon\Exceptions\InvalidFormatException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class CustomerController extends Controller
{
    protected $customerService;

    public function __construct(CustomerService $customerService)
    {
        $this->middleware(['role_or_permission:Administrators|customers.index'])->only('index');
        $this->middleware(['role_or_permission:Administrators|customers.create'])->except(['index', 'getDataForAutoComplete', 'show']);

        $this->customerService = $customerService;
    }

    public function index(Request $request)
    {
        $orderItems = [
            'recent_order_at|asc' => __('Recent Order Date (ASC)'),
            'recent_order_at|desc' => __('Recent Order Date (DESC)')
        ];
        $limit = $request->input('limit', 15);
        $filter = [];
        if (!empty($request->input('search_key'))) {
            $search_key = '%' . $request->input('search_key') . '%';
            $filter = [
                [function ($query) use ($search_key) {
                    $query->where('name', 'LIKE', $search_key)
                        ->orWhere('phone', 'LIKE', $search_key)
                        ->orWhere('identity_number', 'LIKE', $search_key);
                }]
            ];
        }
        $query = Customer::where($filter)->with(['statistic', 'statistic.last_book_detail',
            'statistic.last_book_detail.bus_order', 'statistic.last_book_detail.order_details',
            'statistic.last_book_detail.available_order_details', 'recent_route',
            'statistic.last_book_detail.available_order_details.route', 'last_agent']);
        if (!empty($request->input('order_type'))) {
            $orders = explode('|', $request->input('order_type'));
            $query->orderBy($orders[0], $orders[1]);
        }
        $customers = $query->paginate($limit);
        return view('customer.listing', compact('customers', 'limit', 'orderItems'));
    }

    public function create()
    {
        return view('customer.create');
    }

    public function store(Request $request)
    {
        $rules = array(
            'name' => 'required',
            'email' => 'sometimes|nullable|email|unique:customers,email',
            'vip_number' => 'sometimes|nullable|unique:customers,vip_number',
            'phone' => 'required|unique:customers,phone',
        );
        $validator = Validator::make($request->input(), $rules);

        // process the login
        if ($validator->fails()) {
            return redirect()->back()->withInput()->withErrors($validator);
        } else {
            $customer_data = $request->only(['name', 'email', 'phone', 'vip_number', 'booked_count', 'identity_number']);
            try {
                if (!empty($request->input('dob'))) {
                    $customer_data['dob'] = Carbon::createFromFormat('d-m-Y', $request->input('dob'))->toDateString();
                }
            } catch (InvalidFormatException $exception) {
                return redirect()->back()->withInput()->withErrors(['dob' => __('Ngày sinh không đúng định dạng')]);
            }

            $customer = new Customer($customer_data);
            $customer->save();
            $this->customerService->updateCustomerVipNumber($customer);
            $this->customerService->updateStatisticForCreated($customer);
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
            'email' => [
                'sometimes',
                'nullable',
                'email',
                Rule::unique('customers')->ignore($customer->id)
            ],
            'vip_number' => [
                'sometimes',
                Rule::unique('customers')->ignore($customer->id)
            ],
            'phone' => [
                'required',
                Rule::unique('customers')->ignore($customer->id)
            ]
        );
        $validator = Validator::make($request->input(), $rules);

        // process the login
        if ($validator->fails()) {
            return redirect()->back()->withInput()->withErrors($validator);
        } else {
            $update_data = $request->only(['name', 'email', 'phone', 'vip_number', 'booked_count', 'identity_number']);
            try {
                if (!empty($request->input('dob'))) {
                    $update_data['dob'] = Carbon::createFromFormat('d-m-Y', $request->input('dob'))->toDateString();
                }
            } catch (InvalidFormatException $exception) {
                return redirect()->back()->withInput()->withErrors(['dob' => __('Ngày sinh không đúng định dạng')]);
            }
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

    public function getDataForAutoComplete(Request $request): array
    {
        if (!is_null($request->input('phone_number'))) {
            $customers = Customer::where('phone', 'like', '%' . $request->input('phone_number') . '%')
                ->select('id', 'name', 'phone', 'email', 'vip_number', 'alt_phone')->limit(15)->get();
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
            'suggestions' => new \stdClass(),
            'message' => ''
        ];
    }
}
