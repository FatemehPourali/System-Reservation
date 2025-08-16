<?php

namespace App\Http\Requests\User\Appointment;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class AppointmentStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'consultant_id' => 'required|exists:users,id',
            'user_id'       => 'required|exists:users,id',
            'start_date'    => 'required|date',
            'start_time'    => 'required|string',
        ];
    }


    public function messages(): array
    {
        return [
            'consultant_id.required' => 'انتخاب مشاور الزامی است.',
            'consultant_id.exists'   => 'مشاور انتخاب شده معتبر نیست.',

            'user_id.required'       => 'انتخاب کاربر الزامی است.',
            'user_id.exists'         => 'کاربر انتخاب شده معتبر نیست.',

            'start_date.required'    => 'تاریخ شروع الزامی است.',
            'start_date.date'        => 'تاریخ شروع باید یک تاریخ معتبر باشد.',

            'start_time.required'    => 'ساعت شروع الزامی است.',
            'start_time.string'      => 'ساعت شروع باید به فرمت صحیح وارد شود.',
        ];
    }
}
