<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function index_login()
    {
        return view('auth_baru.login.index');
    }

    public function login_auth(Request $request)
    {
        $request->validate([
            'email' => 'required|email|max:2560',
            'password' => 'required|string|max:2560'
        ]);

        if(Auth::attempt(['email' => $request->email, 'password' => $request->password]))
        {
            $request->session()->regenerate();
            return redirect()->route('dashboard');
        };

        return Redirect::back()->with('sweetAlertCall','failedCustom')->with('failedCustom','Akaun tidak sah!');


    }

    public function index_register()
    {
        return view('auth_baru.register.index');
    }

    public function register_auth(Request $request)
    {
        $credentials = $request->validate([
            'fullname' => 'required|string|max:2560',
            'email' => 'required|email|max:2560',
            'password' => 'required|string|max:2560'
        ]);

        User::create([
            'id' => Str::uuid(),
            'name' => $request->fullname,
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ]);


        return redirect()->route('login')->with('sweetAlertCall', 'successCipta');

    }
}
