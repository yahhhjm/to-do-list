<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    //====================== register==================================
    public function register() //ito yun class
    {
        return view('welcome');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
        ]);

        try {
            // ✅ Save the new user and store it in $user
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
            ]);

            // ✅ Now we can log in the user
            Auth::login($user);

            return redirect()->route('task.show')->with('success', 'Registration successful!');
        } catch (\Exception $e) {
            return redirect()->route('welcome')->withInput()->withErrors(['error' => 'Something went wrong. Please try again.']);
        }
    }

    //====================== login==================================

    public function showLoginForm()
{
    return view('welcome'); // Ensure you have a 'login' view
}


               public function login(Request $request)
              {
                    $request->validate([
                        'email' => 'required|email',
                        'password' => 'required'
                  ]);



                  $user = User::where('email', $request->email)->first();

                  if ($user && Hash::check($request->password, $user->password)) {
                      Auth::login($user);
                      return redirect()->intended(route('dashboard.show')); // Redirect to intended page


                  }

                  return redirect('login')->withInput()->withErrors([
                      'email' => 'Invalid email or password.'
                  ]);
              }



   //====================== log out==================================

            public function logout()
            {
                Auth::logout();
                return redirect()->route('welcome');
            }


}
