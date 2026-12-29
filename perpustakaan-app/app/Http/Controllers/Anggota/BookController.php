<?php

namespace App\Http\Controllers\Anggota;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $categoryId = $request->input('category_id');

        $books = Book::with('category')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhere('author', 'like', "%{$search}%");
                });
            })
            ->when($categoryId, function ($query, $categoryId) {
                $query->where('category_id', $categoryId);
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return Inertia::render('Anggota/Books/Index', [
            'books' => $books,
            'categories' => Category::all(),
            'filters' => [
                'search' => $search,
                'category_id' => $categoryId,
            ],
        ]);
    }

    public function borrow(Request $request, Book $book)
    {
        if ($book->stock_available < 1) {
            return back()->with('error', 'Maaf, stok buku ini sedang habis.');
        }

        // Cek apakah user sedang meminjam buku yang sama
        $alreadyBorrowed = Loan::where('user_id', $request->user()->id)
            ->where('book_id', $book->id)
            ->whereIn('status', ['borrowed', 'overdue'])
            ->exists();

        if ($alreadyBorrowed) {
            return back()->with('error', 'Kamu masih meminjam buku ini.');
        }

        DB::transaction(function () use ($request, $book) {
            $lockedBook = Book::lockForUpdate()->findOrFail($book->id);

            Loan::create([
                'user_id' => $request->user()->id,
                'book_id' => $lockedBook->id,
                'loan_date' => now(),
                'due_date' => now()->addDays(7),
                'status' => 'borrowed',
                'fine' => 0,
            ]);

            $lockedBook->decrement('stock_available');
        });

        return back()->with('success', 'Buku berhasil dipinjam! Batas pengembalian 7 hari.');
    }
}