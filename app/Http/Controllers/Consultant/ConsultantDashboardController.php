<?php

namespace App\Http\Controllers\Consultant;

use App\Filters\AppointmentFilter;
use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ConsultantDashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user         = auth()->user()->id;
        $today        = Carbon::now();
        $filters      = new AppointmentFilter($request->all());

        $appointments = Appointment::filter($filters)->where('consultant_id' , $user)
            ->where("status", Appointment::Reserved)
            ->where('start_time' , '>=' , $today)
            ->latest("id")->paginate(7);

        return view("consultant.dashboard" , compact("appointments"));
    }
}
