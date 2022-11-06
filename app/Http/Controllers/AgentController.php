<?php

namespace App\Http\Controllers;

use App\Models\Location;
use Carbon\Carbon;
use Carbon\Exceptions\InvalidFormatException;
use Illuminate\Http\Request;
use App\Models\Agent;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use JetBrains\PhpStorm\ArrayShape;

class AgentController extends Controller
{
    public function __construct()
    {
        $this->middleware(['role_or_permission:Administrators|agents.index'])->only('index');
        $this->middleware(['role_or_permission:Administrators|agents.create'])->except(['index']);
    }

    public function index(Request $request)
    {
        $filter = [];
        if (!empty($request->input('search_key'))) {
            $search_key = '%' . $request->input('search_key') . '%';
            $filter = [
                [function ($query) use ($search_key) {
                    $query->where('name', 'LIKE', $search_key)
                        ->orWhere('phone', 'LIKE', $search_key);
                }]
            ];
        }
        if (!empty($request->input('location_id'))) {
            $filter[] = ['location_id', $request->input('location_id')];
        }
        $locations = Location::all();
        $agents = Agent::with('location')->where($filter)->paginate(15);
        return view('agent.index', compact('agents', 'locations'));
    }

    public function create()
    {
        $locations = Location::all();
        $agent_code = $this->_getAgentCode();
        return view('agent.create', compact('locations', 'agent_code'));
    }

    public function store(Request $request)
    {
        $rules = array(
            'code' => 'required|unique:agents,code',
            'name' => 'required',
            'dob' => 'required',
            'identity_number' => 'required',
            'phone' => 'required|unique:agents,phone',
            'location_id' => 'required',
            'status' => 'required'
        );
        $validator = Validator::make($request->input(), $rules);

        if ($validator->fails()) {
            return redirect()->back()->withInput()->withErrors($validator);
        } else {
            $agent_data = $request->only(['name', 'nickname', 'code', 'dob', 'identity_number', 'phone', 'location_id',
                'status', 'emergency_contact', 'address', 'start_date']);

            try {
                if (!empty($agent_data['dob'])) {
                    $agent_data['dob'] = Carbon::createFromFormat('d-m-Y', $agent_data['dob'])->toDateString();
                }
                if (!empty($agent_data['start_date'])) {
                    $agent_data['start_date'] = Carbon::createFromFormat('d-m-Y', $agent_data['start_date'])->toDateString();
                }
            } catch (InvalidFormatException $exception) {
                return redirect()->back()->withInput()->withErrors($exception->getMessage());
            }
            $agent = new Agent($agent_data);
            $agent->save();

            return redirect()->route('agents.index')->withSuccess(__('Create agent successfully.'));
        }
    }

    public function edit(Agent $agent)
    {
        $locations = Location::all();
        return view('agent.edit', compact('agent', 'locations'));
    }

    public function update(Request $request, Agent $agent)
    {
        $rules = array(
            'code' => [
                'required',
                Rule::unique('agents')->ignore($agent->id)
            ],
            'name' => 'required',
            'dob' => 'required',
            'identity_number' => 'required',
            'phone' => [
                'required',
                Rule::unique('agents')->ignore($agent->id)
            ],
            'location_id' => 'required',
            'status' => 'required'
        );
        $validator = Validator::make($request->input(), $rules);

        if ($validator->fails()) {
            return redirect()->back()->withInput()->withErrors($validator);
        } else {
            $update_data = $request->only(['code', 'name', 'nickname', 'dob', 'identity_number', 'phone', 'location_id',
                'status', 'emergency_contact', 'address', 'start_date']);

            try {
                if (!empty($update_data['dob'])) {
                    $update_data['dob'] = Carbon::createFromFormat('d-m-Y', $update_data['dob'])->toDateString();
                }
                if (!empty($update_data['start_date'])) {
                    $update_data['start_date'] = Carbon::createFromFormat('d-m-Y', $update_data['start_date'])->toDateString();
                }
            } catch (InvalidFormatException $exception) {
                return redirect()->back()->withInput()->withErrors($exception->getMessage());
            }

            $agent->update($update_data);

            return redirect(route('agents.index'));
        }
    }

    public function destroy(Agent $agent)
    {
        $agent->delete();
        return redirect()->route('agents.index')->withSuccess(__('Agent delete successfully.'));
    }

    #[ArrayShape(['success' => "bool", 'code' => "int|string"])]
    public function getCode()
    {
        return [
            'success' => true,
            'code' => $this->_getAgentCode()
        ];
    }

    private function _getAgentCode()
    {
        $used_codes = Agent::pluck('code')->toArray();
        $valid = false;
        while (!$valid) {
            $code = rand(1000, 9999);
            if (!in_array($code, $used_codes)) {
                $valid = true;
            }
        }
        return $code ?? '';
    }
}
