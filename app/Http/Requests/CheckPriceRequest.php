<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Class CheckPriceRequest
 * @package App\Http\Requests
 * @property int $route_hour_id
 * @property int $bus_type_id
 * @property string $pickup_date
 */
class CheckPriceRequest extends FormRequest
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
            'route_hour_id' => 'required',
            'bus_type_id' => 'required',
            'pickup_date' => 'required'
        ];
    }
}
