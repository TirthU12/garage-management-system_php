<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appointment;
use App\Models\Person;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalBookings = Appointment::count();
        $totalCustomers = Person::where('role', 'user')->count();
        $totalSeller=Person::where('role','seller')->count();

        return view('admin', compact('totalBookings', 'totalCustomers','totalSeller'));
    }
}
