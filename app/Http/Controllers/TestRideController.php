<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TestRide;
use App\Models\Product;

class TestRideController extends Controller
{
    // Show the booking form
    public function create($productId)
    {
        $product = Product::findOrFail($productId);
        return view('book_test_ride', compact('product'));
    }

    // Store the test ride booking
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:product,id',
            'date' => 'required|date|after_or_equal:today',
            'time' => 'required',
        ]);

        $personId = session('person_id');

        if (!$personId) {
            return redirect()->route('user.login')->with('error', 'Please login first.');
        }

        TestRide::create([
            'product_id' => $request->product_id,
            'person_id' => $personId,
            'date' => $request->date,
            'time' => $request->time,
            'status' => 'Pending',
        ]);

        return redirect()->route('test_ride.my')->with('success', 'Test ride booked successfully!');

    }

    // // Show user’s test rides (optional)
    // public function myRides()
    // {
    //     $personId = session('person_id');
    //     $rides = TestRide::where('person_id', $personId)->with('product')->get();

    //     return view('my_test_rides', compact('rides'));
    // }

    // Cancel test ride
    public function cancel($id)
    {
        $ride = TestRide::findOrFail($id);
        $ride->status = 'Cancelled';
        $ride->save();

        return redirect()->back()->with('success', 'Test ride cancelled successfully.');
    }
    public function myRides()
    {
        $personId = session('person_id');

        if (!$personId) {
            return redirect()->route('login.form')->with('error', 'Please login first.');
        }

        $rides = TestRide::where('person_id', $personId)
            ->with('product') // eager load product details
            ->orderBy('date', 'asc')
            ->get();

        return view('my_test_rides', compact('rides'));
    }

    public function adminViewAll()
    {
        // Fetch all test rides with related product and user info
        $testRides = TestRide::with(['product', 'person'])->get();

        return view('admin_test_rides', compact('testRides'));
    }
}
