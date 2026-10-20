<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Database\Seeder;

class LoanSeeder extends Seeder
{
    public function run(): void
    {
        // Skip kalau udah ada data loan, biar gak dobel saat re-run
        if (Loan::count() > 0) {
            return;
        }

        $anggota = User::where('role', 'anggota')->get();
        $books = Book::where('stock_available', '>', 0)->inRandomOrder()->take(5)->get();

        if ($anggota->isEmpty() || $books->count() < 5) {
            return;
        }

        // 2 loan aktif (belum jatuh tempo)
        foreach ($books->take(2) as $i => $book) {
            Loan::create([
                'user_id' => $anggota[$i]->id,
                'book_id' => $book->id,
                'loan_date' => now()->subDays(3),
                'due_date' => now()->addDays(4),
                'return_date' => null,
                'status' => 'borrowed',
                'fine' => 0,
            ]);
            $book->decrement('stock_available');
        }

        // 1 loan overdue
        $overdueBook = $books[2];
        Loan::create([
            'user_id' => $anggota[2]->id,
            'book_id' => $overdueBook->id,
            'loan_date' => now()->subDays(20),
            'due_date' => now()->subDays(6),
            'return_date' => null,
            'status' => 'overdue',
            'fine' => 6000, // 6 hari x Rp1.000
        ]);
        $overdueBook->decrement('stock_available');

        // 2 loan returned (stok udah balik, gak decrement)
        foreach ($books->slice(3, 2)->values() as $i => $book) {
        Loan::create([
        'user_id' => $anggota[3 + $i]->id,
        'book_id' => $book->id,
        'loan_date' => now()->subDays(15),
        'due_date' => now()->subDays(8),
        'return_date' => now()->subDays(9),
        'status' => 'returned',
        'fine' => 0,
        ]);
    }
    }
}