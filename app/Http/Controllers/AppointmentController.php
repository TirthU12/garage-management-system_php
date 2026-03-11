<?php

namespace App\Http\Controllers;
use App\Models\Appointment;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function create()
    {
        return view('appointment');
    }
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'service' => 'required|string|max:100',
            'date' => 'required|date',
            'time' => 'required|string|max:10',
        ]);


        $userId = session('person_id');

        Appointment::create([
            'user_id' => $userId,
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'service' => $request->service,
            'date' => $request->date,
            'time' => $request->time,
            'status' => 'Scheduled',
        ]);

        return redirect()->route('appointments.my')->with('success', 'Appointment booked successfully!');
    }


    public function allBookings()
    {
        $userId = session('person_id'); // Get the logged-in user's ID from session

        if (!$userId) {
            return redirect()->route('login')->with('error', 'Please login first.');
        }

        // Fetch only appointments for the logged-in user
        $appointments = Appointment::where('user_id', $userId)
            ->orderBy('date', 'desc')
            ->get();

        return view('all', compact('appointments'));
    }

    public function cancel($id)
    {
        $appointment = Appointment::findOrFail($id);
        $appointment->status = 'Cancelled';
        $appointment->save();
        return redirect()->route('appointments.my');
    }


    public function edit($id)
    {
        $appointment = Appointment::findOrFail($id);

        return view('edit', compact('appointment'));
    }

    public function update(Request $request, $id)
    {
        $appointment = Appointment::findOrFail($id);

        $appointment->name = $request->name;
        $appointment->email = $request->email;
        $appointment->phone = $request->phone;
        $appointment->service = $request->service;
        $appointment->date = $request->date;
        $appointment->time = $request->time;

        $appointment->save();

        return redirect()->route('appointments.my')->with('success', 'Appointment updated successfully!');
    }


    public function allBookingsAdmin()
    {
        $appointments = Appointment::all();
        return view('allbookingadmin', compact('appointments'));
    }


    public function markDone($id)
    {
        $appointment = Appointment::findOrFail($id);
        $appointment->status = 'Service Done';
        $appointment->save();

        return redirect()->route('appointments.all')->with('success', 'Appointment marked as done.');
    }
}
