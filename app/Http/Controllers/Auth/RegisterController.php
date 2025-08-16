<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = '/home';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role_id'  => ['required', 'in:1,2'],
        ] ,
        [
                'name.required'     => 'وارد کردن نام الزامی است.',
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
                'password.confirmed'=> 'رمز عبور با تکرار آن مطابقت ندارد.',

                'role_id.required'  => 'انتخاب نقش الزامی است.',
                'role_id.in'        => 'نقش انتخاب شده معتبر نیست.',
        ]);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return User
     */
    protected function create(array $data)
    {
        return User::create([
            'name'      => $data['name'],
            'email'     => $data['email'],
            'password'  => Hash::make($data['password']),
            'role_id'   => $data['role_id'],
        ]);
    }
}
