<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;

class AuthController extends Controller
{
    /**
     * Show admin login form
     */
    public function login()
    {
        return view('admin.auth.login');
    }

    /**
     * Authenticate admin user
     */
    public function authenticate(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required',
        ]);

        $credentials = $request->only('username', 'password');

        if (Auth::guard('admin')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('admin.dashboard')->with('success', 'Welcome to admin panel');
        }

        return back()->with('error', 'Invalid username or password')->withInput($request->except('password'));
    }

    /**
     * Show change password form
     */
    public function showChangePassword()
    {
        return view('admin.auth.change-password');
    }

    /**
     * Update password
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'old_password' => 'required|string',
            'username' => 'required|string',
            'password' => 'required|confirmed|min:6',
        ]);

        $admin = Auth::guard('admin')->user();
        
        // Verify old password
        if (!Hash::check($request->old_password, $admin->password)) {
            return back()->with('error', 'The old password is incorrect')->withInput($request->except(['password', 'password_confirmation']));
        }
        
        // Update username and password
        $admin->username = $request->username;
        $admin->password = Hash::make($request->password);
        $admin->save();

        return redirect()->route('admin.dashboard')->with('success', 'Username and password updated successfully');
    }

    /**
     * Logout admin user
     */
    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('admin.login')->with('success', 'You have been logged out successfully');
    }
}
