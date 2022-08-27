<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBusAssign extends FormRequest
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
            'bus_order_id'      => 'required',
            'bus_id'            => 'required', 
            'bus_driver_id_01'  => 'required', 
            'bus_driver_id_02'  => '', 
            'timer'             => 'required', 
            'hour_start'        => 'required', 
            'created_by'        => 'required',
        ];
    }
}
