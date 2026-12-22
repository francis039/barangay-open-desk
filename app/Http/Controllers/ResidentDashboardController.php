<?php

namespace App\Http\Controllers;

use App\Models\DocumentRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ResidentDashboardController extends Controller
{
    public function index(): View
    {
        // Get the currently logged-in resident
        $resident = Auth::guard('resident')->user();

        // Get only this resident's requests
        $requests = $resident->documentRequests();

        // Dashboard statistics
        $totalRequests = (clone $requests)->count();

        $pendingRequests = (clone $requests)
            ->where('status', DocumentRequest::STATUS_PENDING)
            ->count();

        $processingRequests = (clone $requests)->where('status', DocumentRequest::STATUS_PROCESSING)->count();

        $readyForPickupRequests = (clone $requests)->where('status', DocumentRequest::STATUS_READY_FOR_PICKUP)->count();

        $completedRequests = (clone $requests)->where('status', DocumentRequest::STATUS_RELEASED)->count();

        // Get the five most recent requests
        $recentRequests = (clone $requests)
            ->latest()
            ->take(5)
            ->get();

        return view('residents.dashboard', compact(
            'resident',
            'totalRequests',
            'pendingRequests',
            'processingRequests',
            'readyForPickupRequests',
            'completedRequests',
            'recentRequests'
        ));
    }
}
