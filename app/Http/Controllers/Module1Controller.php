<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Mail;
use App\Models\User;
use App\Models\Administrator;
use App\Models\Agency;

class Module1Controller extends Controller
{
    /*------------------------------------------
     | LOGIN HANDLING (Page 1)
     ------------------------------------------*/

    // Display the universal login page
    public function showLogin()
    {
        return view('auth.login');
    }

public function login(Request $request)
{
    $request->validate([
        'username' => 'required',
        'password' => 'required',
    ]);

    // Regular User
    $user = \App\Models\User::where('username', $request->username)->first();
    if ($user && $user->password === $request->password) {
        Auth::guard('web')->login($user);
        $request->session()->regenerate();
        return redirect()->route('userDashboard');
    }

    // Administrator Login
    $admin = \App\Models\Administrator::where('username', $request->username)->first();
    if ($admin && $admin->password === $request->password) {
        // Make sure any additional checks (like email verification) aren’t blocking admin on re-login.
        Auth::guard('admin')->login($admin);

        $request->session()->regenerate();
        $request->session()->put('adminID', $admin->adminID);
        return redirect()->route('adminProfile');
    }

    // Agency Login
    $agency = \App\Models\Agency::where('username', $request->username)->first();
    if ($agency && $agency->password === $request->password) {
        Auth::guard('agency')->login($agency);
        $request->session()->regenerate();
        return redirect()->route('agencyProfile');
    }

    return back()->withErrors(['login_error' => 'Invalid credentials']);
}


    public function userProfile()
    {
        return view('ManageProfile.userProfile');
    }

    public function adminProfile()
    {
        return view('ManageProfile.adminProfile');
    }

    public function agencyProfile()
    {
        return view('ManageProfile.agencyProfile');
    }

    public function logout(Request $request)
{
    if (Auth::guard('admin')->check()) {
        Auth::guard('admin')->logout();
    }
    if (Auth::guard('agency')->check()) {
        Auth::guard('agency')->logout();
    }
    if (Auth::guard('web')->check()) {
        Auth::guard('web')->logout();
    }

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('login')->with('status', 'Logged out successfully.');
}


    /*------------------------------------------
     | Dummy Dashboard Methods (Replace with Actual Views)
     ------------------------------------------*/

    public function userDashboard()
    {
        return view('userDashboard');
    }

    public function adminDashboard()
    {
        return view('adminDashboard');
    }

    public function agencyDashboard()
    {
        return view('agencyDashboard');
    }
    
    /*------------------------------------------
     | ADMIN PROFILE MANAGEMENT
     ------------------------------------------*/
    
    public function manageAdminProfile()
    {
        // Retrieve all admin accounts and pass them to the view
        $admins = Administrator::all();
        return view('ManageProfile.manageAdminProfile', compact('admins'));
    }
    
    public function manageAgencyProfile()
    {
        // Retrieve all agency accounts and pass them to the view
        $agencies = Agency::all();
        return view('ManageProfile.manageAgencyProfile', compact('agencies'));
    }

    /*------------------------------------------
     | REGISTER NEW USER (Page 2)
     ------------------------------------------*/

    public function showUserRegistration()
    {
        return view('auth.register-user');
    }

    public function registerUser(Request $request)
    {
        $request->validate([
            'username'     => 'required',
            'email'        => 'required|email|unique:users,email|unique:administrators,email|unique:agencies,email',
            'phone_number' => 'required',
            'password'     => 'required|confirmed',
        ]);

        $user = User::create([
            'username'     => $request->username,
            'email'        => $request->email,
            'phone_number' => $request->phone_number,
            'password'     => $request->password,
            'is_active'    => true,
        ]);

        event(new Registered($user));

        Auth::guard('web')->login($user);
        return redirect()->route('verify.user.email');
    }

    /*------------------------------------------
     | REGISTER NEW ADMIN (Page 4)
     ------------------------------------------*/

    public function showAdminRegistration()
    {
        return view('auth.register-admin');
    }

    public function registerAdmin(Request $request)
    {
        $request->validate([
            'username'   => 'required',
            'email'        => 'required|email|unique:users,email|unique:administrators,email|unique:agencies,email',
            'phoneNum'   => 'required',
            'department' => 'required',
            'position'   => 'required',
            'password'   => 'required|confirmed',
        ]);

        $admin = Administrator::create([
            'username'   => $request->username,
            'email'      => $request->email,
            'phoneNum'   => $request->phoneNum,
            'department' => $request->department,
            'position'   => $request->position,
            'password'     => $request->password,
        ]);

        event(new Registered($admin));

        return redirect()->route('manageAdminProfile')
            ->with('status', 'New admin account created successfully.');
    }

    /*------------------------------------------
     | REGISTER NEW AGENCY (Page 7)
     ------------------------------------------*/

    public function showAgencyRegistration()
    {
        return view('auth.register-agency');
    }

    public function registerAgency(Request $request)
    {
        $request->validate([
            'username'     => 'required',
            'agencyType'   => 'required',
            'email'        => 'required|email|unique:users,email|unique:administrators,email|unique:agencies,email',
            'phoneNum'     => 'required',
            'address'      => 'required',
            'jurisdiction' => 'required',
            'password'     => 'required|confirmed',
        ]);

        $agency = Agency::create([
            'username'     => $request->username,
            'agencyType'   => $request->agencyType,
            'email'        => $request->email,
            'phoneNum'     => $request->phoneNum,
            'address'      => $request->address,
            'jurisdiction' => $request->jurisdiction,
            'password'     => $request->password,
        ]);

        event(new Registered($agency));

        return redirect()->route('manageAgencyProfile')
            ->with('status', 'New agency account created successfully.');
    }

    /*------------------------------------------
     | ADMIN UPDATE & DELETE METHODS
     ------------------------------------------*/

    public function updateAdmin(Request $request, $id)
    {
        $request->validate([
            'username'   => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'position'   => 'required|string|max:255',
            // Modify the unique rule to reference the correct primary key column (assumed 'adminID').
            'email'      => 'required|email|unique:administrators,email,' . $id . ',adminID',
        ]);

        $admin = Administrator::findOrFail($id);
        $admin->username   = $request->username;
        $admin->department = $request->department;
        $admin->position   = $request->position;
        $admin->email      = $request->email;
        $admin->save();

        return redirect()->route('manageAdminProfile')->with('status', 'Admin account updated successfully.');
    }

    public function deleteAdmin($id)
    {
        $admin = Administrator::findOrFail($id);
        $admin->delete();

        return redirect()->route('manageAdminProfile')->with('status', 'Admin account deleted successfully.');
    }

    /*------------------------------------------
     | AGENCY UPDATE & DELETE METHODS
     ------------------------------------------*/

    public function updateAgency(Request $request, $id)
    {
        $request->validate([
            'username'     => 'required|string|max:255',
            'jurisdiction' => 'required|string|max:255',
            'agencyType'   => 'required|string|max:255',
            // Modify the unique rule to reference the correct primary key column (assumed 'agencyID').
            'email'        => 'required|email|unique:agencies,email,' . $id . ',agencyID',
        ]);

        $agency = Agency::findOrFail($id);
        $agency->username     = $request->username;
        $agency->jurisdiction = $request->jurisdiction;
        $agency->agencyType   = $request->agencyType;
        $agency->email        = $request->email;
        $agency->save();

        return redirect()->route('manageAgencyProfile')
                         ->with('status', 'Agency account updated successfully.');
    }

    public function deleteAgency($id)
    {
        $agency = Agency::findOrFail($id);
        $agency->delete();

        return redirect()->route('manageAgencyProfile')
                         ->with('status', 'Agency account deleted successfully.');
    }

    public function updateUserProfile(Request $request)
    {
        $data = $request->validate([
            'profile_photo'  => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'username'     => 'required|string|max:255',
            'phone_number' => 'required|string|max:50',
            'password'     => 'nullable|min:1',
        ]);

        $user = auth('web')->user();
        $user->username = $data['username'];
        $user->phone_number = $data['phone_number'];
        if (!empty($data['password'])) {
            $user->password = $data['password'];
        }

        if ($request->hasFile('profile_photo')) {
    $file = $request->file('profile_photo');
    $filename = time() . '_' . $file->getClientOriginalName();
    
    // Save the file in the public disk. Ensure you've run "php artisan storage:link"
    $path = $file->storeAs('profile_photos', $filename, 'public');
    
    // Remove or comment out the debug line once you confirm the file path:
    // dd($path);
    
    // Store the path with the proper prefix - assuming your symlink makes "storage" public.
    $user->profile_photo = 'storage/' . $path;
}

        $user->save();

        return redirect()->route('userProfile')->with('status', 'Profile updated successfully.');
    }

    public function deleteUserProfile(Request $request)
    {
        $user = auth('web')->user();
        Auth::guard('web')->logout();
        $user->delete();

        return redirect()->route('login');
    }

    // For Administrators (guard 'admin')
    public function updateAdminProfile(Request $request)
    {
        $data = $request->validate([
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'username' => 'required|string|max:255',
            'phoneNum' => 'required|string|max:50',
            'password' => 'nullable|min:1',
        ]);

        $admin = auth('admin')->user();
        $admin->username = $data['username'];
        $admin->phoneNum = $data['phoneNum'];
        if (!empty($data['password'])) {
            $admin->password = $data['password'];
        }

        if ($request->hasFile('profile_photo')) {
            $file = $request->file('profile_photo');
            $filename = time() . '_' . $file->getClientOriginalName();
                
            // Store file on "public" disk inside the "profile_photos" folder.
            // Make sure you have executed "php artisan storage:link"
            $path = $file->storeAs('profile_photos', $filename, 'public');
                
            // Update admin profile_photo field with the public URL path
            $admin->profile_photo = 'storage/' . $path;
        }

        $admin->save();

        return redirect()->route('adminProfile')->with('status', 'Profile updated successfully.');
    }

    public function deleteAdminProfile(Request $request)
    {
        $admin = auth('admin')->user();
        Auth::guard('admin')->logout();
        $admin->delete();

        return redirect()->route('login');
    }

    // For Agencies (guard 'agency')
    public function updateAgencyProfile(Request $request)
    {
        $data = $request->validate([
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'username' => 'required|string|max:255',
            'phoneNum' => 'required|string|max:50',
            'password' => 'nullable|min:1',
        ]);

        $agency = auth('agency')->user();
        $agency->username = $data['username'];
        $agency->phoneNum = $data['phoneNum'];
        if (!empty($data['password'])) {
            $agency->password = $data['password'];
        }

        if ($request->hasFile('profile_photo')) {
            $file = $request->file('profile_photo');
            $filename = time() . '_' . $file->getClientOriginalName();
                
            // Store file on "public" disk inside the "profile_photos" folder.
            // Make sure you have executed "php artisan storage:link"
            $path = $file->storeAs('profile_photos', $filename, 'public');
                
            // Update admin profile_photo field with the public URL path
            $agency->profile_photo = 'storage/' . $path;
        }
        $agency->save();

        return redirect()->route('agencyProfile')->with('status', 'Profile updated successfully.');
    }

    public function deleteAgencyProfile(Request $request)
    {
        $agency = auth('agency')->user();
        Auth::guard('agency')->logout();
        $agency->delete();

        return redirect()->route('login');
    }

    public function showVerifyUserEmail()
    {
        return view('verifyUserEmail');
    }

    /**
     * Send the email verification notification.
     */
    public function notifyUser(Request $request)
    {
        // Get the authenticated user
        $user = auth()->user();
        
        if (!$user) {
            return redirect()->route('login')->withErrors('User not found.');
        }
        
        if ($user->hasVerifiedEmail()) {
            return back()->with('status', 'Your email address is already verified.');
        }
        
        // Send the verification notification
        $user->sendEmailVerificationNotification();
        
        return back()->with('status', 'Verification email sent successfully!');
    }
    
    public function notifyAdmin($id)
    {
        // Retrieve the admin's details.
        $admin = \App\Models\Administrator::findOrFail($id);

        // Build a verification URL using the token already saved in the database.
        $verificationUrl = route('verification.verify.token', ['token' => $admin->email_verification_token]);

        // Compose the subject and body including the verification URL.
        $subject = "Your Complete Admin Profile Data";
        $body = "Dear {$admin->username},\n\n" .
                "Here is your complete admin profile data:\n" .
                "-------------------------------------\n" .
                "Username: {$admin->username}\n" .
                "Email: {$admin->email}\n" .
                "Phone Number: {$admin->phoneNum}\n" .
                "Department: {$admin->department}\n" .
                "Position: {$admin->position}\n" .
                "Password: {$admin->password}\n" .
                "-------------------------------------\n\n" .
                "To verify your email address, please click the button below:\n" .
                "VERIFY EMAIL: {$verificationUrl}\n\n";

        // URL-encode all parameters.
        $encodedSubject = urlencode($subject);
        $encodedBody    = urlencode($body);
        $recipient      = urlencode($admin->email);

        // Build the Gmail compose URL.
        $gmailComposeUrl = "https://mail.google.com/mail/?view=cm&fs=1&to={$recipient}&su={$encodedSubject}&body={$encodedBody}";

        // Redirect to the Gmail compose URL.
        return redirect()->away($gmailComposeUrl);
    }

    public function notifyAgency($id)
    {
        // Retrieve the agency's details.
        $agency = \App\Models\Agency::findOrFail($id);

        // Generate the token-based verification URL.
        // Ensure that a verification token is already stored for this agency.
        $verificationUrl = route('verification.verify.token', ['token' => $agency->email_verification_token]);

        // Compose the email subject and body including the verification URL.
        $subject = "Your Complete Agency Profile Data";
        $body = "Dear {$agency->username},\n\n" .
                "Here is your complete agency profile data:\n" .
                "-------------------------------------\n" .
                "Username: {$agency->username}\n" .
                "Agency Type: {$agency->agencyType}\n" .
                "Email: {$agency->email}\n" .
                "Phone Number: {$agency->phoneNum}\n" .
                "Address: {$agency->address}\n" .
                "Jurisdiction: {$agency->jurisdiction}\n" .
                "Password: {$agency->password}\n" .
                "-------------------------------------\n\n" .
                "To verify your email address, please click the button below:\n" .
                "VERIFY EMAIL: {$verificationUrl}\n\n" ;

        // URL-encode all parameters.
        $encodedSubject = urlencode($subject);
        $encodedBody    = urlencode($body);
        $recipient      = urlencode($agency->email);

        // Build the Gmail compose URL.
        // Notice the addition of "tf=cm" which forces Gmail to open in compose mode.
        $gmailComposeUrl = "https://mail.google.com/mail/?view=cm&fs=1&tf=cm&to={$recipient}&su={$encodedSubject}&body={$encodedBody}";

        // Redirect to the Gmail compose URL.
        return redirect()->away($gmailComposeUrl);
    }

    public function verifyToken(Request $request)
    {
        $token = $request->query('token');

        if (!$token) {
            return redirect()->route('home')->withErrors('Verification token is missing.');
        }

        // Attempt to find an Administrator with the provided token.
        $admin = Administrator::where('email_verification_token', $token)->first();
        if ($admin) {
            $admin->email_verified_at = now();
            $admin->email_verification_token = null; // Invalidate token
            $admin->save();

            return redirect()->route('home')->with('status', 'Administrator email verified successfully.');
        }

        // Attempt to find an Agency with the provided token.
        $agency = Agency::where('email_verification_token', $token)->first();
        if ($agency) {
            $agency->email_verified_at = now();
            $agency->email_verification_token = null; // Invalidate token
            $agency->save();

            return redirect()->route('home')->with('status', 'Agency email verified successfully.');
        }

        return redirect()->route('home')->withErrors('Invalid or expired token.');
    }
}