<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    //
    public function userstable(){

        // get all users record in database
        $users = User::all();

        // it will load users and converts $users into ['users' => $users]
        // compact('users') is a shortcut of ['users' => $users]
        return view('users', compact('users'));
    }

}
