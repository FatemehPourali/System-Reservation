<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return RedirectResponse|View
     */
    public function index(): RedirectResponse|View
    {
        $role = auth()->user()->role_id;

        if ($role == User::User) {
            return redirect()->route('user.dashboard')->with('success' , '.به پنل خوش آمدید');
        } elseif ($role == User::Consultant) {
            return redirect()->route('consultant.dashboard')->with('success' , '.به پنل خوش آمدید');
        }

        return view('home');
    }

}
