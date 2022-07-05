<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Class BookSeatRequest
 * @package App\Http\Requests
 *
 * @property string $seat_id
 * @property int $order_id
 * @property int $route_hour_id
 * @property int $agent_id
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
            'seat_id' => 'required',
            'order_id' => 'required',
            'agent_id' => 'required'
        ];
    }
}
