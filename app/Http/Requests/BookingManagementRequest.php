<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Class BookingManagementRequest
 * @package App\Http\Requests
 * @property string $customer_phone
 * @property string $customer_name
 * @property int $route_id
 * @property string $start_date
 * @property int $from_id
 * @property int $to_id
 */
class BookingManagementRequest extends FormRequest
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
