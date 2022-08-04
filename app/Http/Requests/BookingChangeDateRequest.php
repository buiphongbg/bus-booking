<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Class BookingChangeDateRequest
 * @package App\Http\Requests
 * @property string $start_date
 * @property string $seat_id
 * @property string $bus_order_code
 * @property int $route_hour_id
 * @property int $current_order_detail_id
 * @property string $agent_code
 */
class BookingChangeDateRequest extends FormRequest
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
            'start_date' => 'required',
            'seat_id' => 'required',
            'bus_order_code' => 'required',
            'route_hour_id' => 'required',
            'current_order_detail_id' => 'required',
            'agent_code' => 'required'
        ];
    }
}
