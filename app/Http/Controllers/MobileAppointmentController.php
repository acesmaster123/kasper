<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Appointment;
use Carbon\Carbon;

class MobileAppointmentController extends Controller
{
    public function store(Request $request)
    {
        // validation
        $request->validate([
            'patient_name' => 'required|string',
            'department' => 'required|string',
            'appointment_time' => 'required',
        ]);

        $appointment = Appointment::create([
            'patient_name' => $request->patient_name,
            'department' => $request->department,
            'appointment_time' => Carbon::parse($request->appointment_time),
            'contact_number' => $request->contact_number,
            'email' => $request->email,
            'notes' => $request->notes,
            'status' => 'scheduled',
            'is_mobile' => true,
            'source' => 'mobile',
        ]);

        return response()->json([
            'success' => true,
            'data' => $appointment
        ], 200);
    }
}