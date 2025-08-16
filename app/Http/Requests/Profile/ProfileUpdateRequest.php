<?php

namespace App\Http\Requests\Profile;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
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
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore(auth()->user()->id),],
            'password' => ['required', 'string', 'min:8'],
        ];
    }


    public function messages(): array
    {
        return [
            'name.required'     => 'نام الزامی است.',
            'name.string'       => 'نام باید شامل حروف باشد.',
            'name.max'          => 'نام نمی‌تواند بیشتر از ۲۵۵ کاراکتر باشد.',

            'email.required'    => 'ایمیل الزامی است.',
            'email.string'      => 'ایمیل باید معتبر باشد.',
            'email.email'       => 'لطفاً یک ایمیل معتبر وارد کنید.',
            'email.max'         => 'ایمیل نمی‌تواند بیشتر از ۲۵۵ کاراکتر باشد.',
            'email.unique'      => 'این ایمیل قبلاً ثبت شده است.',

            'password.required' => 'رمز عبور الزامی است.',
            'password.string'   => 'رمز عبور باید معتبر باشد.',
            'password.min'      => 'رمز عبور باید حداقل ۸ کاراکتر باشد.',
        ];
    }
}
