<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name'                  => ['required', 'string', 'max:255'],
            'email'                 => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'mobile'                => ['required', 'string', 'max:20', 'unique:users,mobile'],
            'password'              => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'mobile'   => $validated['mobile'],
            'password' => $validated['password'],
            'status'   => 'inactive', 
        ]);

        event(new Registered($user)); 

        return redirect()
            ->route('verification.notice')
            ->with('status', 'Registration successful. Please check your email to verify your account.');
    }
}
