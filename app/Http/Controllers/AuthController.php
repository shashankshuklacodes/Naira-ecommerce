<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Show signup page
    // public function showregister()
    // {
    //     return view('frontend.auth.register.register');
    // }

    // Process register form
    public function processregister(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'mobile_number' => 'required|digits:10',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'mobile_number' => $request->mobile_number,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Auth::login($user);
        $token = $user->createToken('user-token')->plainTextToken;

        // return redirect()->route('home')->with('success', 'Signup successful! Welcome to Zen-X 🎉');
        return response()->json([
            'status' => true,
            'message'=>'Signup successful',
            'token'=>$token,
            'user'=> $user
        ]);
    }

    // Show login page
    // public function showLogin()
    // {
    //     return view('frontend.auth.login.login');
    // }

    // Process login form
    // public function processLogin(Request $request)
    // {
    //     $request->validate([
    //         'email' => 'required|email',
    //         'password' => 'required',
    //     ]);

    //     if (Auth::attempt($request->only('email', 'password'))) {
    //         return redirect()->route('home')->with('success', 'Welcome back to Zen-X 🚀');
    //     }

    //     return back()->withErrors(['email' => 'Invalid email or password']);
    // }
    

    public function processLogin(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    if (!Auth::attempt($request->only('email','password'))) {
        return response()->json([
            'status' => false,
            'message' => 'Invalid credentials'
        ],401);
    }

    $user = Auth::user();

    $token = $user->createToken('user-token')->plainTextToken;

    return response()->json([
        'status' => true,
        'message' => 'Login successful',
        'token' => $token,
        'user' => $user
    ]);
}


    public function addAddress(Request $request)
    {
        $request->validate([
            'address_line1' => 'required|string|max:255',
            'address_line2' => 'nullable|string|max:255',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'pincode' => 'required|digits:6',
        ]);

        // GET LOGGED IN USER
        $user = Auth::user();

        // return $user;

        // UPDATE ADDRESS COLUMNS
        $user->address_line1 = $request->address_line1;
        $user->address_line2 = $request->address_line2;
        $user->city = $request->city;
        $user->state = $request->state;
        $user->pincode = $request->pincode;

        $user->save();

        // return back()->with('success', 'Address updated successfully!');
        return response()->json([
            'status' => true,
            'message' =>'Address updated successfully ',
            'user' => $user
        ]);

    }

    // public function logout()
    // {
    //     Auth::logout();
    //     session()->invalidate();
    //     session()->regenerateToken();

    //     return redirect()->route('home')->with('success', 'You have logged out successfully.');
    // }

    public function logout(Request $request)
{
    $request->user()->currentAccessToken()->delete();

    return response()->json([
        'status' => true,
        'message' => 'Logged out successfully'
    ]);
}
}
