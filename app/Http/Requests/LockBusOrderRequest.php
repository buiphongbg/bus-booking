<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Class LockBusOrderRequest
 * @package App\Http\Requests
 * @property int $bus_route_id
 * @property int $route_hour_id
 * @property int $bus_index
 * @property int $bus_type_id
 * @property string $date_to_start
 * @property int $lock
 */
class LockBusOrderRequest extends FormRequest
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
            //
        ];
    }
}
