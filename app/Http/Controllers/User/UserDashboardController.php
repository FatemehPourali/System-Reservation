<?php

namespace App\Http\Controllers\User;

use App\Filters\ConsultantFilter;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserDashboardController extends Controller
{

    public function index(Request $request): View
    {
        $filters     = new ConsultantFilter($request->all());
        $consultants = User::filter($filters)->where('role_id' , User::Consultant)->latest('id')->paginate(7);

        return view("user.dashboard" , compact("consultants"));
    }
}
