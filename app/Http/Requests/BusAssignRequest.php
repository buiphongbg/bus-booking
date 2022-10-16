<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * @property int $bus_order_id
 * @property int $bus_id
 * @property int $bus_driver_1
 * @property int $bus_driver_id_2
 */
class BusAssignRequest extends FormRequest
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
            'bus_order_id' => 'required',
            'bus_id' => 'required',
            'bus_driver_1' => 'required'
        ];
    }
}
