<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class LoanController extends Controller
{
    public function index()
    {
        $loans = Loan::with(['user', 'book'])->latest()->paginate(10);
        $members = User::where('role', 'anggota')->get();
        $books = Book::where('stock_available', '>', 0)->get();

        return Inertia::render('Admin/Loans/Index', [
            'loans' => $loans,
            'members' => $members,
            'books' => $books,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'book_id' => 'required|exists:books,id',
        ]);

        DB::transaction(function () use ($validated) {
            $book = Book::lockForUpdate()->findOrFail($validated['book_id']);
            
            if ($book->stock_available < 1) {
                throw new \Exception('Stok buku habis.');
            }

            $book->decrement('stock_available');

            Loan::create([
                'user_id' => $validated['user_id'],
                'book_id' => $book->id,
                'loan_date' => now(),
                'due_date' => now()->addDays(7), // Default 7 hari
                'status' => 'borrowed',
            ]);
        });

        return redirect()->back()->with('success', 'Buku berhasil dipinjamkan.');
    }

    public function returnBook(Loan $loan)
    {
        if ($loan->status === 'returned') {
            return redirect()->back()->with('error', 'Buku sudah dikembalikan.');
        }

        DB::transaction(function () use ($loan) {
            $loan->update([
                'return_date' => now(),
                'status' => 'returned',
            ]);
            $loan->book->increment('stock_available');
        });

        return redirect()->back()->with('success', 'Buku berhasil dikembalikan.');
    }
}