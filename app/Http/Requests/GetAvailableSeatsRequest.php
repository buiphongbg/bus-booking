<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Class GetAvailableSeatsRequest
 * @package App\Http\Requests
 * @property string $bus_order_code
 * @property int $route_hour_id
 * @property string $start_time
 */
class GetAvailableSeatsRequest extends FormRequest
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
            'bus_order_code' => 'required',
            'route_hour_id' => 'required',
            'start_time' => 'required'
        ];
    }
}
