<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/home';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function username()
    {
        return 'username';
    }

    /**
     * Handle a login request to the application.
     * This checks for hardcoded credentials without database validation.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function login(\Illuminate\Http\Request $request)
    {
        // Validate that fields are filled
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        // Check hardcoded credentials
        if ($request->username !== 'aldmic' || $request->password !== '123abc123') {
            return back()->withErrors([
                'username' => 'Invalid credentials.',
            ])->withInput($request->only('username', 'remember'));
        }

        // Get the first user from database (or create a default one if none exists)
        $user = \App\User::first();
        
        if (!$user) {
            // Create a default user if none exists
            $user = \App\User::create([
                'name' => 'Default User',
                'username' => 'aldmic',
                'email' => 'user@example.com',
                'password' => bcrypt('123abc123'),
            ]);
        }

        // Log in the user
        \Auth::login($user, $request->filled('remember'));

        return redirect()->intended($this->redirectPath());
    }
}
