<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ResidentAuthController extends Controller
{
    public function login()
    {
        return view('residents.login');
    }

    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (! Auth::guard('resident')->attempt($credentials)) {
            return back()
                ->withErrors([
                    'email' => 'Invalid email or password.',
                ])
                ->onlyInput('email');
        }

        $resident = Auth::guard('resident')->user();

        if ($resident->status !== 'Approved') {
            $message = $resident->status === 'Rejected'
                ? 'Your registration was rejected. Please contact the barangay office for assistance.'
                : 'Your account is still pending approval. Please wait for the barangay admin to approve your registration.';

            Auth::guard('resident')->logout();

            return back()
                ->withErrors([
                    'email' => $message,
                ])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->route('resident.dashboard');
    }

    public function logout(Request $request)
    {
        Auth::guard('resident')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('resident.login')
            ->with('success', 'You have successfully logged out.');
    }
}
