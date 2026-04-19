<?php

namespace App\Http\Controllers;

use App\Models\ToDo;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    //
    public function showRegister() {
        return view('register');
    }

    public function register(Request $request) {

        if(User::where('email', $request->email)->exists()){
            return back()->with('error', 'Email already exists');
        }

        if($request->password !== $request->confirmpassword){
            return back()->with('error', 'Passwords do not match');
        }

        User::create([
            'name' => $request->fullname,
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ]);

        return redirect('/register')->with('success', 'Account successfully created');

    }

    public function showLogin(){
        return view('login');
    }
    
    public function login(Request $request){

        // Checks if user email exists in the database
        // used first() to check if it exists getting the first record found
        $user = User::where('email', $request->email)->first();

        // checks if user is empty or if hashed passwoSrd is incorrect in the db
        if(!$user || !Hash::check($request->password, $user->password)){
            return back()->with('error', 'Invalid credentials');
        }

        session(['user' => $user]);

        return redirect('/dashboard')->with('success', 'Login successful');

    }

    public function showDashboard(){
        $usercount = User::count();
        $todocount = ToDo::count();

        return view('dashboard', compact('usercount', 'todocount'));
    }

    public function logout(){
        session()->forget('user');
        return redirect('/login')->with('success', 'Logged-out successfully');
    }
}
