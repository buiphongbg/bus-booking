<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Class ReportFilterRequest
 * @package App\Http\Requests
 * @property string $start_date
 * @property int $route_id
 * @property string $route_hour_id
 * @property int $bus_type_id
 * @property int $bus_order_id
 * @property int $agent_id
 * @property array $statuses
 */
class ReportFilterRequest extends FormRequest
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
