<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function login(Request $request){
     $incomingFields=$request->validate([
        'loginemail'=>'required',
        'loginpassword'=>'required'

     ]);
     if(Auth::attempt(['email'=>$incomingFields['loginemail'],'password'=>$incomingFields['loginpassword']])){
        $request->session()->regenerate();
        return redirect('/');
     }
       return back()->withErrors([
        'loginerror' => 'Invalid email or password'
    ])->withInput();
    }

    public function register(Request $request){
        $incomingFields=$request->validate([
            'name'=>'required',
            'email'=>'required',
            'password'=>'required'
        ]);

        $incomingFields['password']=bcrypt($incomingFields['password']);
        $user=User::create($incomingFields);
        // Auth::login($user);
        return redirect('/');
    }

    public function logout(Request $request){
        Auth::logout();
        $request->session()->forget('user_id');
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');

    }
}

