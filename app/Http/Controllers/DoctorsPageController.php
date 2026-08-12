<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class DoctorsPageController extends Controller
{
    /**
     * Public page listing every registered doctor, with a name search box.
     */
    public function index(Request $req)
    {
        $search = $req->query('search');

        $doctors = User::where('role', 1)
            ->when($search, function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%');
            })
            ->orderBy('name')
            ->get();

        return view('websites.doctors', compact('doctors', 'search'));
    }
}
