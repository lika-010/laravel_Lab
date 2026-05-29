<?php

namespace App\Http\Controllers;

use App\Models\Gender;
use App\Models\Student;

class DashboardController extends Controller
{
    public function index()
    {
        return view('pages.dashboard.index', [

            'totalStudents' => Student::count(),
            'totalGenders' => Gender::count(),
            // add these variables
            'maleStudents' => Student::where('gender_id', 1)->count(),
            'femaleStudents' => Student::where('gender_id', 2)->count(),
            'activeStudents' => Student::where('status', 'active')->count(),
            'latestStudents' => Student::with('gender')
                ->latest()
                ->take(5)
                ->get(),
        ]);
    }
}