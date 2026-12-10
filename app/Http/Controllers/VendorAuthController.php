<?php

namespace App\Http\Controllers;

use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VendorAuthController extends Controller
{
    // Vendor Registration
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'business_name' => 'required|string|max:255',
            'email' => 'required|email|unique:vendors,email',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
        ]);

        $data['status'] = 'pending';

        Vendor::create($data);

        return redirect('/vendor/login')
            ->with('success', 'Registration successful. Please wait for Super Admin approval.');
    }

    // Vendor Login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $credentials['status'] = 'approved';

        if (Auth::guard('vendor')->attempt($credentials)) {
            $request->session()->regenerate();

            return redirect('/vendor/dashboard');
        }

        return back()->withErrors([
            'email' => 'Invalid credentials or your account is not approved yet.',
        ])->onlyInput('email');
    }

    // Vendor Logout
    public function logout(Request $request)
    {
        Auth::guard('vendor')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/vendor/login');
    }
}
