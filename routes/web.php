<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\DoctorsPageController;
use App\Http\Controllers\AdminController;
use App\Models\DocCaseTypeModel;
use App\Models\User;
use App\Models\Appointment;

Route::get('/', function (Request $request) {
    $types = DocCaseTypeModel::where('status', 'active')->get();

    $selectedDoctor = null;
    if ($request->query('doctor_id')) {
        $selectedDoctor = User::where('id', $request->query('doctor_id'))->where('role', 1)->first();
    }

    $myAppointments = collect();
    if (Auth::check() && Auth::user()->role == '0') {
        $myAppointments = Appointment::where('patient_id', Auth::id())
                                ->with(['doctor', 'caseType'])
                                ->orderBy('created_at', 'desc')
                                ->get();
    }

    return view('websites.index', compact('types', 'selectedDoctor', 'myAppointments'));
});

Route::get('/about', function () {
    return view('websites.about');
});

// Public doctor directory + search
Route::get('/doctors', [DoctorsPageController::class, 'index'])->name('doctors.index');


Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function (Request $request) {
        if(Auth::id()){
               if(Auth::User()->role == "0"){    // 0 = patient
                    $types = DocCaseTypeModel::where('status', 'active')->get();

                    $selectedDoctor = null;
                    if ($request->query('doctor_id')) {
                        $selectedDoctor = User::where('id', $request->query('doctor_id'))->where('role', 1)->first();
                    }

                    $myAppointments = Appointment::where('patient_id', Auth::id())
                                            ->with(['doctor', 'caseType'])
                                            ->orderBy('created_at', 'desc')
                                            ->get();

                    return view('websites.index', compact('types', 'selectedDoctor', 'myAppointments'));
               }
               else if(Auth::User()->role == "2"){  // 2 = admin
                  return app(AdminController::class)->index();
               }else{
                 return app(DoctorController::class)->dashboard($request);  // doctor
               }
        }
        else{
            return redirect()->back();
        }

    })->name('dashboard');

    // Patient - book appointment from the website (only logged-in patients can submit)
    Route::post('/appointment', [AppointmentController::class,'store'])->name('appointment.store');

    // Doctor - appointments booked directly with them + accept action
    Route::get('/doctor/my-appointments', [DoctorController::class,'myAppointments'])->name('doctor.myAppointments');
    Route::post('/doctor/appointments/{id}/accept', [DoctorController::class,'accept'])->name('doctor.accept');
    Route::get('/doctor/my-appointments/export', [DoctorController::class,'exportMyAppointments'])->name('doctor.myAppointments.export');
});

// Admin panel - only logged in admins (role 2) can reach these
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
    'admin',
])->group(function () {
    Route::get('/admin', [AdminController::class, 'index']);
    Route::get('/doctype',[DoctorController::class,'docstore']);
    Route::post('/doctype',[DoctorController::class,'Typestore']);
    Route::get('/docregisteration',[DoctorController::class,'docregisteration']);
    Route::post('/docregisteration',[DoctorController::class,'docregisterationstore']);
    Route::get('/cases',[DoctorController::class,'Cases']);
    Route::get('/doctor',[DoctorController::class,'Doctors']);
    Route::get('/patient',[DoctorController::class,'Patients']);

    // Excel/CSV downloads
    Route::get('/doctor/export', [DoctorController::class,'exportDoctors'])->name('admin.doctors.export');
    Route::get('/patient/export', [DoctorController::class,'exportPatients'])->name('admin.patients.export');
    Route::get('/cases/export', [DoctorController::class,'exportCases'])->name('admin.cases.export');
});
