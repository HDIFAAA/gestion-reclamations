<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;


class checkAuth extends Controller
{
    public function login(Request $request){
        $email=$request->input('email');
        $password=$request->input('password');

        $user=User::where('email', $email)->first();
        
        
        if($user!= null && Hash::check($password,$user->mot_de_passe)){
            session(['user_id'=>$user->id, 'user_email'=>$user->email]);
            if($user->admin) {
                return redirect('/admin');
            } elseif ($user->agent) {
                return redirect('/agent');
            } elseif ($user->client) {
                return redirect('/client');
            }
        }
    
        return view('front', ['error' => 'Invalid email or password.']);
}

        public function logout()
        {
            session()->forget(['user_id', 'user_email']);
            return redirect('/front');
        }


    }

