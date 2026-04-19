<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    //
    public function showProfile(){
        return view('profile');
    }

    public function profile(Request $request){

        $user = User::find(session('user')->id);

        // Upload Image if there is a value
        if($request->hasFile('profile')){ // Checks if the input has a file

            // Gets the uploaded file and passes it to $file
            $file = $request->file('profile'); 

            // Creates a unique file name using the time() and passes it to $filename
            $filename = time() . '.' . $file->getClientOriginalExtension();

            // Moves file to folder 'uploads' in public folder
            $file->move(public_path('uploads'), $filename);

            // Saves filename to database
            $user->profile_pic = $filename;
        }

        // Updates name and email in the database
        $user->name = $request->name;
        $user->email = $request->email;

        // Saves to database or apply all changes to database
        $user->save();

        // refresh session to display the updated data
        session(['user' => $user]); // update session

        // Go back to same page with success message
        return back()->with('success', 'Profile updated successfully');
    }
}
