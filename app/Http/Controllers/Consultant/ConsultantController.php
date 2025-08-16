<?php

namespace App\Http\Controllers\Consultant;

use App\Filters\AppointmentFilter;
use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ConsultantController extends Controller
{
    public function consultantAppointment(Request $request): View
    {
        $consultant_id = auth()->id();
        $filters       = new AppointmentFilter($request->all());
        $appointments  = Appointment::filter($filters)->where('consultant_id' , $consultant_id)->latest("id")->paginate(7);

        return view('consultant.appointments.show', compact('appointments'));
    }
}
