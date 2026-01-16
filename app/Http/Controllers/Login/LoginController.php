<?php

namespace App\Http\Controllers\Login;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\RegisteredUsers;
use App\Http\Controllers\Notifications\NotificationController;

class LoginController extends Controller
{
    public function index()
    {
        return view('Login.login');
    }

    public function register()
    {
        return view('Login.register');
    }

    public function store(Request $request)
    {
        // Validate registration form
        $request->validate([
            'fullname'        => 'required|string|max:255|unique:registered_users,fullname',
            'student_no'      => 'required|string|max:20|unique:registered_users,student_no',
            'email'           => 'required|string|email|max:255|unique:registered_users,email',
            'education_level' => 'required|string',
            'year_level'      => 'required|string',
        ]);

        // Save user as pending without password
        $user = new RegisteredUsers();
        $user->fullname       = $request->fullname;
        $user->address        = $request->address ?? null;
        $user->student_no     = $request->student_no;
        $user->email          = $request->email;
        $user->education_level = $request->education_level;
        $user->year_level     = $request->year_level;
        $user->grade_level    = $request->year_level; // Set grade_level to same as year_level
        $user->role           = 'Student';
        $user->account_status = 'Pending';
        $user->save();

        // Assign Spatie role
        $user->assignRole('student');

        // Notify all admins about new user registration
        $admins = RegisteredUsers::whereHas('roles', function($q) {
            $q->where('name', 'super-admin');
        })->get();

        foreach ($admins as $admin) {
            NotificationController::createNotification(
                $admin->id,
                'user_registration',
                'New User Registration',
                $user->fullname . ' (' . $user->student_no . ') has registered and is awaiting approval.',
                $user->id,
                'user_approval'
            );
        }

        return redirect()
            ->route('login.index')
            ->with('success', 'Registration submitted! Please wait for admin approval. You will receive login credentials via email once approved.');
    }

    public function authenticate(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        /**
         * UNIFIED LOGIN BY FULLNAME OR STUDENT/FACULTY ID
         * Check by fullname, student_no, or faculty_no
         */
        $user = RegisteredUsers::where('fullname', $request->username)
            ->orWhere('student_no', $request->username)
            ->orWhere('faculty_no', $request->username)
            ->first();

        if (!$user) {
            return back()->with('error', 'No account found with that name or ID number.');
        }

        // Check account status
        if ($user->account_status !== 'Approved') {
            return back()->with('error', 'Your account is not yet approved. Please wait for admin approval.');
        }

        // Verify password
        if (!Hash::check($request->password, $user->password)) {
            return back()->with('error', 'Invalid password.');
        }

        // Login successful
        Auth::login($user, $request->has('remember'));
        $request->session()->regenerate();

        // Check if first login
        if ($user->first_login) {
            session(['force_password_change' => true]);
        }

        // Determine welcome message based on role
        $welcomeMessage = 'Welcome!';
        if ($user->hasRole('super-admin')) {
            $welcomeMessage = 'Welcome Super Admin!';
        } elseif ($user->hasRole('Faculty')) {
            $welcomeMessage = 'Welcome Faculty!';
        } elseif ($user->hasRole('Student')) {
            $welcomeMessage = 'Welcome Student!';
        }

        return redirect()->route('dashboard.index')
            ->with('success', $welcomeMessage);
    }

    public function forceChangePassword(Request $request)
    {
        $request->validate([
            'new_password' => 'required|string|min:8|confirmed',
        ]);

        $user = Auth::user();
        $user->password = Hash::make($request->new_password);
        $user->first_login = false; // mark as changed
        $user->save();

        session()->forget('force_password_change');

        return redirect()->route('dashboard.index')->with('success', 'Password updated successfully!');
    }


    public function logout(Request $request)
    {
        // Log the user out
        Auth::logout();
        
        // Invalidate the session
        $request->session()->invalidate();
        
        // Regenerate CSRF token
        $request->session()->regenerateToken();
        
        // Redirect to login page with success message
        return redirect()->route('login.index')->with('success', 'You have been logged out successfully.');
    }

}
