<?php

namespace App\Http\Controllers\User;

use App\Filters\AppointmentFilter;
use App\Http\Controllers\Controller;
use App\Http\Requests\User\Appointment\AppointmentStoreRequest;
use App\Models\Appointment;
use App\Models\User;
use Carbon\Carbon;
use Hekmatinasser\Verta\Facades\Verta;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AppointmentController extends Controller
{

    /**
     * @return View
     */
    public function listConsultants(): View
    {
        $consultants = User::query()->where('role_id', User::Consultant)->get();
        return view('consultants.index', compact('consultants'));
    }


    /**
     * @param  Request $request
     * @param  string $id
     * @return View
     */
    public function showConsultant(Request $request , string $id): View
    {
        $today        = Carbon::now();
        $filters      = new AppointmentFilter($request->all());

        $consultant   = User::query()->findOrFail((int) $id);
        $appointments = $consultant->consultantAppointments()->filter($filters)->where('status', Appointment::Reserved)
            ->where('start_time' , '>=' , $today)
            ->paginate(7);

        return view('user.consultants.show', compact('consultant', 'appointments'));
    }


    /**
     * @param  string $id
     * @return View
     */
    public function showAppointment(string $id): View
    {
        $consultant   = User::query()->findOrFail((int) $id);

        return view('user.consultants.appointment', compact('consultant'));
    }


    /**
     * @param  AppointmentStoreRequest $request
     * @return RedirectResponse
     */
    public function book(AppointmentStoreRequest $request): RedirectResponse
    {
        $start_time = Verta::parse($request->input('start_date') . ' ' . $request->input('start_time'))->toCarbon();
        $end_time   = (clone $start_time)->addHour();

        // Check overlapping appointments
        $conflict = Appointment::query()
            ->where('consultant_id' , $request->input('consultant_id'))
            ->where('status'        , Appointment::Reserved)
            ->where(function ($q) use ($start_time , $end_time)
            {
                  $q->whereBetween('start_time', [$start_time , $end_time])
                    ->orWhereBetween('end_time', [$start_time , $end_time]);
            })->exists();

        if ($conflict) {
            return back()->with('error', 'زمان انتخاب شده قبلاً رزرو شده است.');
        }

        $appointment = new Appointment();
            $appointment->user_id       = auth()->id();
            $appointment->consultant_id = $request->input("consultant_id");
            $appointment->start_time    = $start_time;
            $appointment->end_time      = $end_time;
            $appointment->status        = Appointment::Reserved;

            $appointment->save();

        return redirect()->route('consultants.show' , $request->input("consultant_id"))->with('success', '.رزرو با موفقیت انجام شد');
    }


    /**
     * @param  string $id
     * @return RedirectResponse
     */
    public function cancel(string $id): RedirectResponse
    {
        $appointment = Appointment::query()->findOrFail((int) $id);
        if (auth()->id() !== $appointment->user_id && auth()->id() !== $appointment->consultant_id) {
            abort(403);
        }

        $appointment->update(['status' => Appointment::Canceled]);
        return back()->with('success', 'جلسه لغو شد.');
    }
}
