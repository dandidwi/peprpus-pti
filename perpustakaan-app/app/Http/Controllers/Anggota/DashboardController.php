<?php

namespace App\Http\Controllers\Anggota;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $userId = $request->user()->id;

        $activeLoans = Loan::with('book.category')
            ->where('user_id', $userId)
            ->whereIn('status', ['borrowed', 'overdue'])
            ->orderBy('due_date')
            ->get();

        $stats = [
            'sedang_dipinjam' => $activeLoans->count(),
            'terlambat' => $activeLoans->where('status', 'overdue')->count(),
            'total_riwayat' => Loan::where('user_id', $userId)->count(),
            'total_denda' => (int) Loan::where('user_id', $userId)->sum('fine'),
        ];

        return Inertia::render('Anggota/Dashboard', [
            'stats' => $stats,
            'activeLoans' => $activeLoans,
        ]);
    }
}