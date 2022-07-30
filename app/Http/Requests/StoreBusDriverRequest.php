<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBusDriverRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name'          => 'required', 
            'dob'           => 'required', 
            'personal_id'   => 'required', 
            'license'       => 'required', 
            'license_exp'   => 'required',
            'start_date'    => '',
            'phone'         => '', 
            'phone_alt'     => '', 
            'address'       => '', 
            'last_location' => 'required',
            'work_status'   => 'required', 
            'status'        => 'required'
        ];
    }
}
