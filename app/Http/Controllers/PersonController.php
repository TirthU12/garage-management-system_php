<?php

namespace App\Http\Controllers;
use App\Models\Person;
use App\Models\Product;
use Illuminate\Support\Facades\Hash;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class PersonController extends Controller
{

    public function showLoginForm()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:6',
        ]);

        $person = Person::where('email', $request->email)->first();

        if (!$person) {
            return back()->withErrors(['email' => 'Invalid email or password.'])->withInput();
        }


        if (in_array($person->role, ['admin', 'seller'])) {
            if ($person->password === $request->password) {
                session([
                    'person_id' => $person->id,
                    'person_name' => $person->name,
                    'person_role' => $person->role,
                ]);

                if ($person->role === 'admin') {
                    return redirect()->route('admin.dashboard')->with('success', 'Login successful!');
                } else {
                    return redirect()->route('seller.dashboard')->with('success', 'Login successful!');
                }
            }
        } else {
            // Normal user: hashed password
            if (Hash::check($request->password, $person->password)) {
                session([
                    'person_id' => $person->id,
                    'person_name' => $person->name,
                    'person_role' => $person->role,
                ]);

                return redirect()->route('home')->with('success', 'Login successful!');
            }
        }

        return back()->withErrors(['email' => 'Invalid email or password.'])->withInput();
    }

    public function registration()
    {
        return view('registration');
    }


    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'number' => 'nullable|string|max:20',
            'email' => 'required|email|unique:people,email',
            'password' => 'required|string|min:6',
        ]);

        Person::create([
            'name' => $request->name,
            'number' => $request->number,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user',
        ]);

        return redirect()->route('register.form')->with('success', 'Registration successful!');
    }

    public function home()
    {
        return view('home');
    }

    public function allCustomers()
    {
        $customers = Person::where('role', 'user')->get(); // Only users, not admin
        return view('allCustomersAdmin', compact('customers'));
    }

    public function allSellers()
    {
        $sellers = Person::where('role', 'seller')->get(); // Fetch all sellers
        return view('allSellerAdmin', compact('sellers'));
    }

    public function dashboard()
    {
        $sellerId = Session::get('person_id');

        $totalProducts = Product::where('seller_id', $sellerId)->count();
        $productsSold = Product::where('seller_id', $sellerId)->where('sold', true)->count();

        return view('seller',compact('totalProducts','productsSold'));
    }

    public function logout()
    {
        // Clear all session data
        session()->flush();

        // Redirect to login page
        return redirect()->route('login')->with('success', 'Logged out successfully!');
    }
}
