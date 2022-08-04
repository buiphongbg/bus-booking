<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Class ConfirmBookingRequest
 * @package App\Http\Requests
 *
 * @property array $book_detail_ids
 * @property array $customer_info
 * @property string $payment_method
 * @property string $booking_id
 * @property string $note
 */
class ConfirmBookingRequest extends FormRequest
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
            'book_detail_ids' => 'required',
            'customer_info' => 'required',
            'booking_id' => 'required'
        ];
    }
}
