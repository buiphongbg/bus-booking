<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Class ConfirmPaymentBookingRequest
 * @package App\Http\Requests
 * @property string $payment_method
 * @property string $agent_code
 * @property string $note
 * @property array $order_detail_ids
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
            'agent_code' => 'required|exists:agents,code',
            'order_detail_ids' => 'required|array'
        ];
    }

    public function messages()
    {
        return [
            'payment_method.required' => __('Vui lòng chọn phương thức thanh toán'),
            'agent_code.required' => __('Thiếu mã nhân viên, vui lòng kiểm tra lại'),
            'agent_code.exists' => __('Mã nhân viên không đúng, vui lòng kiểm tra lại.'),
            'order_detail_ids.required' => __('Thông tin đặt chỗ chưa đúng, vui lòng kiểm tra lại.'),
            'order_detail_ids.array' => __('Định dạng dữ liệu mã đặt chỗ chưa đúng, vui lòng kiểm tra lại')
        ];
    }
}
