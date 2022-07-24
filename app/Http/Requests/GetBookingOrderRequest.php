<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Class GetBookingOrderRequest
 * @package App\Http\Requests
 * @property int $from_id
 * @property int $to_id
 * @property int $bus_type_id
 * @property string $pickup_date
 * @property string $route_hour_id
 * @property string $agent_code
 */
class GetBookingOrderRequest extends FormRequest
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
            'from_id' => 'required',
            'to_id' => 'required',
            'bus_type_id' => 'required',
            'pickup_date' => 'required',
            'route_hour_id' => 'required'
        ];
    }
}
