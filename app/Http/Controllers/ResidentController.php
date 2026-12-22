<?php

namespace App\Http\Controllers;

use App\Models\Resident;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ResidentController extends Controller
{
    // Display registration form
    public function create()
    {
        return view('residents.register');
    }

    // Process resident registration
    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => [
                'required',
                'string',
                'max:255',
            ],

            'birth_date' => [
                'required',
                'date',
                'before:today',
            ],

            'sex' => [
                'required',
                Rule::in(['Male', 'Female']),
            ],

            'address' => [
                'required',
                'string',
                'max:1000',
            ],

            'contact_number' => [
                'required',
                'string',
                'max:20',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                'unique:residents,email',
            ],

            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],
        ]);

        // Create resident account
        Resident::create([
            'full_name' => $validated['full_name'],
            'birth_date' => $validated['birth_date'],
            'sex' => $validated['sex'],
            'address' => $validated['address'],
            'contact_number' => $validated['contact_number'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'status' => 'Pending',
        ]);

        return redirect()
            ->route('residents.register')
            ->with('success', 'Your resident registration has been submitted successfully! Your account is now pending verification.');
    }
}
