<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function listConsultants() {
        $consultants = User::where('role', 'consultant')->get();
        return view('consultants.index', compact('consultants'));
    }

    public function showConsultant($id) {
        $consultant = User::findOrFail($id);
        $appointments = $consultant->consultantAppointments()->where('status', 'reserved')->get();
        return view('consultants.show', compact('consultant', 'appointments'));
    }

    public function book(Request $request) {
        $request->validate([
                               'consultant_id' => 'required|exists:users,id',
                               'start_time' => 'required|date',
                               'end_time' => 'required|date|after:start_time',
                           ]);

        // Check overlapping appointments
        $conflict = Appointment::where('consultant_id', $request->consultant_id)
            ->where('status', 'reserved')
            ->where(function ($q) use ($request) {
                $q->whereBetween('start_time', [$request->start_time, $request->end_time])
                    ->orWhereBetween('end_time', [$request->start_time, $request->end_time]);
            })->exists();

        if ($conflict) {
            return back()->with('error', 'زمان انتخاب شده قبلاً رزرو شده است.');
        }

        Appointment::create([
                                'user_id' => auth()->id(),
                                'consultant_id' => $request->consultant_id,
                                'start_time' => $request->start_time,
                                'end_time' => $request->end_time,
                                'status' => 'reserved',
                            ]);

        return redirect()->route('dashboard')->with('success', 'رزرو با موفقیت انجام شد.');
    }

    public function cancel($id) {
        $appointment = Appointment::findOrFail($id);
        if (auth()->id() !== $appointment->user_id && auth()->id() !== $appointment->consultant_id) {
            abort(403);
        }
        $appointment->update(['status' => 'canceled']);
        return back()->with('success', 'جلسه لغو شد.');
    }
}
