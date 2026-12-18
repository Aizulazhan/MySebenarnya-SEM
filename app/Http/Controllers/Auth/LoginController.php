<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Agency;
use App\Models\Administrator;   // Added for admin DB login
use Illuminate\Foundation\Auth\AuthenticatesUsers;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    protected $redirectTo = '/userDashboard';

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    public function login(Request $request)
    {
        $request->validate([
            'identifier' => 'required|string',
            'password' => 'required|string',
        ]);

        $identifier = $request->input('identifier');
        $password = $request->input('password');

        logger("Attempt login with identifier: $identifier");

        // 1. Normal User login (by email)
        $user = User::where('email', $identifier)->first();
        if ($user && Hash::check($password, $user->password)) {
            logger("User login success: " . $user->email);
            Auth::login($user);
            session(['user_type' => 'user']);
            return redirect($this->redirectTo);
        }

        // 2. Administrator login from database (by name or email)
        $admin = Administrator::where('name', $identifier)->first();
        if ($admin && Hash::check($password, $admin->password)) {
            logger("Admin DB login success: " . $admin->name);
            Auth::login($admin);
            session([
                'user_type' => 'administrator',
                'admin_id' => $admin->adminID,
                'admin_name' => $admin->name,
            ]);
            return redirect('/adminDashboard');
        }

        // 3. Fixed Admin login (from .env, no DB)
        $fixedAdminID = env('ADMIN_ID');
        $fixedAdminPassword = env('ADMIN_PASSWORD');

        if ($identifier === $fixedAdminID && $password === $fixedAdminPassword) {
            logger("Fixed admin login success: $identifier");
            session([
                'admin_id' => $fixedAdminID,
                'admin_name' => 'Fixed Admin',
                'user_type' => 'administrator',
            ]);
            return redirect('/adminDashboard');
        }

        // 4. Agency login (by email)
        $agency = Agency::where('email', $identifier)->first();
        if ($agency && Hash::check($password, $agency->password)) {
            logger("Agency login success: " . $agency->email);
            Auth::login($agency);
            session(['user_type' => 'agency']);
            return redirect('/agencyDashboard');
        }

        logger("Login failed for identifier: $identifier");
        return back()->withErrors(['login_error' => 'Invalid credentials.']);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        session()->flush();
        return redirect('/login');
    }
}
