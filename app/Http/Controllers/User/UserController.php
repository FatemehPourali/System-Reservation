<?php

namespace App\Http\Controllers\User;

use App\Filters\AppointmentFilter;
use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * @param  Request $request
     * @return View
     */
    public function userAppointment(Request $request): View
    {
        $user_id      = auth()->id();
        $filters      = new AppointmentFilter($request->all());
        $appointments = Appointment::filter($filters)->where('user_id' , $user_id)->latest("id")->paginate(7);

        return view('user.appointments.show', compact('appointments'));
    }
}
