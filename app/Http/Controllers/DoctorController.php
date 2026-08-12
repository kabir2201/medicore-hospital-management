<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DocCaseTypeModel;
use App\Models\User;
use App\Models\Appointment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Mail\AppointmentAcceptedMail;
use App\Mail\DoctorCredentialsMail;


class DoctorController extends Controller
{
    /**
     * Doctor's own dashboard - shows doctor info at top plus a disease dropdown.
     * Selecting a disease from the dropdown shows the pending patients for that disease.
     */
    public function dashboard(Request $req){
        $doctor = Auth::user();
        $types = DocCaseTypeModel::where('status','active')->get();

        $selectedType = $req->query('doc_case_type_id');
        $appointments = collect();

        if ($selectedType) {
            $appointments = Appointment::where('doc_case_type_id', $selectedType)
                                ->where('status', 'pending')
                                ->orderBy('created_at', 'desc')
                                ->get();
        }

        $pendingCount = Appointment::where('doctor_id', $doctor->id)->where('status', 'pending')->count();

        return view('doctor.index', compact('doctor', 'types', 'selectedType', 'appointments', 'pendingCount'));
    }

    /**
     * Appointments booked directly with this doctor (from the public doctors page),
     * plus anything this doctor has already accepted.
     */
    public function myAppointments(){
        $doctor = Auth::user();

        if ($doctor->role == '0' || $doctor->role == '2') {
            return redirect()->route('dashboard');
        }

        $appointments = Appointment::where('doctor_id', $doctor->id)
                            ->orderBy('created_at', 'desc')
                            ->get();

        $pendingCount = $appointments->where('status', 'pending')->count();

        return view('doctor.appointments', compact('doctor', 'appointments', 'pendingCount'));
    }

    /**
     * Download this doctor's own appointments as a CSV (opens fine in Excel).
     */
    public function exportMyAppointments(){
        $appointments = Appointment::where('doctor_id', Auth::id())->orderBy('created_at','desc')->get();

        return response()->streamDownload(function() use ($appointments) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['ID','Patient','Phone','Email','Age','Gender','Preferred Date','Scheduled Time','Message','Status']);
            foreach ($appointments as $a) {
                fputcsv($out, [$a->id, $a->name, $a->phone, $a->email, $a->age, $a->gender, $a->preferred_date, $a->scheduled_time, $a->message, $a->status]);
            }
            fclose($out);
        }, 'my-appointments.csv', ['Content-Type' => 'text/csv']);
    }

    /**
     * Doctor accepts an appointment - status becomes accepted and it
     * disappears from every other doctor's pending list.
     */
    public function accept(Request $req, $id){
        if (Auth::user()->role != '1') {
            return redirect()->route('dashboard');
        }

        $req->validate([
            'scheduled_time' => 'required|date',
        ]);

        $appointment = Appointment::where('id', $id)->where('status', 'pending')->first();

        // Only accept if it's unassigned, or already assigned to this doctor
        if ($appointment && ($appointment->doctor_id === null || $appointment->doctor_id == Auth::id())) {
            $appointment->status = 'accepted';
            $appointment->doctor_id = Auth::id();
            $appointment->scheduled_time = $req->scheduled_time;
            $appointment->save();

            try {
                $patientEmail = $appointment->email ?: optional($appointment->patient)->email;
                if ($patientEmail) {
                    Mail::to($patientEmail)->send(new AppointmentAcceptedMail($appointment));
                }
            } catch (\Exception $e) {
                Log::error('Appointment accepted email failed: ' . $e->getMessage());
            }
        }

        return back();
    }

    public function docstore(){
        return view("admin.doctypeform");
    }

    public function Typestore(Request $req){
        $type = new DocCaseTypeModel();
        $type->doc_type =$req->doctype;
        $type->doc_decription=$req->desc;
        $type->save();
        return back();
    }

    public function Cases(){
        $type = DocCaseTypeModel::all();
        return view("admin.Cases",compact("type"));
    }
       public function Doctors(){
        $type = User::where('role',1)->get();
        return view("admin.Doctors",compact("type"));
    }

       public function Patients(){
           $type = User::where('role',0)->get();
        return view("admin.Patients",compact("type"));
    }

    public function exportDoctors(){
        $type = User::where('role',1)->get();
        return response()->streamDownload(function() use ($type) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['ID','Name','Email','Phone','Address']);
            foreach ($type as $t) {
                fputcsv($out, [$t->id, $t->name, $t->email, $t->phone, $t->address]);
            }
            fclose($out);
        }, 'doctors.csv', ['Content-Type' => 'text/csv']);
    }

    public function exportPatients(){
        $type = User::where('role',0)->get();
        return response()->streamDownload(function() use ($type) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['ID','Name','Email','Phone','Address']);
            foreach ($type as $t) {
                fputcsv($out, [$t->id, $t->name, $t->email, $t->phone, $t->address]);
            }
            fclose($out);
        }, 'patients.csv', ['Content-Type' => 'text/csv']);
    }

    public function exportCases(){
        $type = DocCaseTypeModel::all();
        return response()->streamDownload(function() use ($type) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['ID','Disease Type','Description','Status']);
            foreach ($type as $t) {
                fputcsv($out, [$t->id, $t->doc_type, $t->doc_decription, $t->status]);
            }
            fclose($out);
        }, 'cases.csv', ['Content-Type' => 'text/csv']);
    }


public function docregisteration(){
        return view("admin.doctionregister");
    }

    public function docregisterationstore(Request $req){
        $type = new User();
        $type->name = $req->name;
         $type->email = $req->email;
          $type->password = "Doctor@123";
          $type->role = 1;

           $type->address = $req->address;
           $type->phone = $req->phone;

        $type->save();

        try {
            Mail::to($type->email)->send(new DoctorCredentialsMail($type, 'Doctor@123'));
        } catch (\Exception $e) {
            Log::error('Doctor credentials email failed: ' . $e->getMessage());
        }

        return back();
    }

    // public function doctor(){
    //     $type = DocCaseTypeModel::all();
    //     return view("admin.doctorinsert",compact("type"));
    // }

    
}
