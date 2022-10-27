<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Class BookSeatRequest
 * @package App\Http\Requests
 *
 * @property int $start_location_id
 * @property string $seat_id
 * @property string $order_code
 * @property int $route_hour_id
 * @property string $agent_code
 * @property string $pickup_time
 */
class BookSeatRequest extends FormRequest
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
            'start_location_id' => 'required',
            'pickup_time' => 'required',
            'seat_id' => 'required',
            'order_code' => 'required'
        ];
    }
}
