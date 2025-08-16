<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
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
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }


    /**
     * /**
     *  Get a validator for an incoming login request.
     *
     * @param Request $request
     * @return void
     * @throws \Illuminate\Validation\ValidationException
     */
    protected function validateLogin(Request $request): void
    {
        if (!User::query()->where('email', $request->input('email'))->exists()) {
            throw ValidationException::withMessages([
                'email' => ['چنین ایمیلی وجود ندارد.'],
            ]);
        }

        $messages = [
            'email.required'    => 'ایمیل الزامی است.',
            'email.string'      => 'ایمیل باید معتبر باشد.',
            'email.email'       => 'لطفاً یک ایمیل معتبر وارد کنید.',
            'email.max'         => 'ایمیل نمی‌تواند بیشتر از ۲۵۵ کاراکتر باشد.',

            'password.required' => 'رمز عبور الزامی است.',
            'password.string'   => 'رمز عبور باید معتبر باشد.',
            'password.min'      => 'رمز عبور باید حداقل ۸ کاراکتر باشد.',
        ];

        Validator::make($request->all(), [
            $this->username() => 'required|string|email|max:255',
            'password' => 'required|string|min:8',
        ], $messages)->validate();
    }
}
