<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\DocumentRequest;
use App\Models\Resident;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function login()
    {
        return view('admin.login');
    }

    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::guard('admin')->attempt($credentials)) {

            $request->session()->regenerate();

            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors([
            'email' => 'Invalid administrator email or password.',
        ])->onlyInput('email');
    }

    public function dashboard(): View
    {
        // Count approved residents
        $totalResidents = Resident::where('status', 'Approved')->count();

        // Count pending resident requests
        $pendingResidentRegistrations = Resident::where('status', 'Pending')->count();

        $pendingDocumentRequests = DocumentRequest::where('status', DocumentRequest::STATUS_PENDING)->count();

        // Count all announcements
        $totalAnnouncements = Announcement::count();

        // Get the latest pending resident requests
        $pendingResidents = Resident::where('status', 'Pending')
            ->latest()
            ->take(5)
            ->get();

        // Get the latest 3 announcements
        $recentAnnouncements = Announcement::latest()
            ->take(3)
            ->get();

        $recentDocumentRequests = DocumentRequest::with('resident:id,full_name,email')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalResidents',
            'pendingResidentRegistrations',
            'pendingDocumentRequests',
            'totalAnnouncements',
            'pendingResidents',
            'recentAnnouncements',
            'recentDocumentRequests'
        ));
    }

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }

    public function approveResident($id)
    {
        $resident = Resident::findOrFail($id);

        $resident->update([
            'status' => 'Approved',
        ]);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Resident registration approved successfully!');
    }

    public function rejectResident(Resident $resident): RedirectResponse
    {
        abort_unless($resident->status === 'Pending', 404);

        $resident->update([
            'status' => 'Rejected',
        ]);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Resident registration rejected successfully.');
    }
}
