<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Class LoadSeatLayoutRequest
 * @package App\Http\Requests
 * @property string $booking_code
 * @property int $route_hour_id
 * @property string $start_time
 */
class LoadSeatLayoutRequest extends FormRequest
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
            'booking_code' => 'required',
            'route_hour_id' => 'required',
            'start_time' => 'required'
        ];
    }
}
