<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class RegisteredUserController extends Controller
{
    public function create(){
        return view('auth.register');
    }

    public function store(Request $req){
        //validate
        $req-> validate([
            'name'=> ['required', 'string'],
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'min:8', 'confirmed']

        ]);

        //store in db
        $user = User::create([
            'name' => $req->name,
            'email' => $req->email,
            'password' => Hash::make($req->password)
        ]);

        //log user in
            Auth::login($user);

        //redirect to welcome page
        return redirect('/dashboard');
    }
}
