<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appointment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Mail\AppointmentBookedMail;
use App\Mail\AppointmentAssignedMail;

class AppointmentController extends Controller
{
    /**
     * Save the patient's appointment request (submitted from the home page form).
     * The 'auth' middleware already makes sure the user is logged in before
     * reaching this method - guests get redirected to the login page.
     */
    public function store(Request $req)
    {
        if (Auth::user()->role != '0') {
            return redirect()->route('dashboard')->with('error', 'Only patients can book an appointment.');
        }

        $req->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'age' => 'nullable|integer|min:0|max:150',
            'gender' => 'nullable|string',
            'doc_case_type_id' => 'required|exists:doc_case_type_models,id',
            'doctor_id' => 'nullable|exists:users,id',
            'preferred_date' => 'nullable|date',
            'message' => 'nullable|string',
        ]);

        $appointment = new Appointment();
        $appointment->patient_id = Auth::id();
        $appointment->doc_case_type_id = $req->doc_case_type_id;
        $appointment->doctor_id = $req->doctor_id;
        $appointment->name = $req->name;
        $appointment->phone = $req->phone;
        $appointment->email = $req->email;
        $appointment->age = $req->age;
        $appointment->gender = $req->gender;
        $appointment->preferred_date = $req->preferred_date;
        $appointment->message = $req->message;
        $appointment->status = 'pending';
        $appointment->save();

        // Email the patient a confirmation, and the doctor too if this was booked directly with them.
        try {
            $patientEmail = $appointment->email ?: Auth::user()->email;
            if ($patientEmail) {
                Mail::to($patientEmail)->send(new AppointmentBookedMail($appointment));
            }
            if ($appointment->doctor_id && $appointment->doctor && $appointment->doctor->email) {
                Mail::to($appointment->doctor->email)->send(new AppointmentAssignedMail($appointment));
            }
        } catch (\Exception $e) {
            Log::error('Appointment email failed: ' . $e->getMessage());
        }

        return back()->with('success', 'Your appointment request has been sent. A doctor will accept it shortly.');
    }
}
