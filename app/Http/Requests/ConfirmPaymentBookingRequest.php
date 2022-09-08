<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Class ConfirmPaymentBookingRequest
 * @package App\Http\Requests
 * @property string $payment_method
 * @property string $agent_code
 * @property string $note
 */
class ConfirmPaymentBookingRequest extends FormRequest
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
            'payment_method' => 'required',
            'agent_code' => 'required'
        ];
    }
}
