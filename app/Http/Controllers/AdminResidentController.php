<?php

namespace App\Http\Controllers;

use App\Models\Resident;
use Illuminate\View\View;

class AdminResidentController extends Controller
{
    public function index(): View
    {
        $residents = Resident::query()
            ->select([
                'id',
                'full_name',
                'birth_date',
                'sex',
                'address',
                'contact_number',
                'email',
                'status',
                'created_at',
            ])
            ->where('status', 'Approved')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(8);

        return view('admin.residents.index', compact('residents'));
    }
}
