<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\DocCaseTypeModel;
use App\Models\Appointment;

class AdminController extends Controller
{
    public function index()
    {
        $totalDoctors = User::where('role', 1)->count();
        $totalPatients = User::where('role', 0)->count();
        $totalCases = DocCaseTypeModel::count();
        $pendingAppointments = Appointment::where('status', 'pending')->count();
        $acceptedAppointments = Appointment::where('status', 'accepted')->count();
        $recentAppointments = Appointment::with(['caseType', 'doctor'])->orderBy('created_at', 'desc')->take(8)->get();

        return view('admin.index', compact(
            'totalDoctors',
            'totalPatients',
            'totalCases',
            'pendingAppointments',
            'acceptedAppointments',
            'recentAppointments'
        ));
    }
}
