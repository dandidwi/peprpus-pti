<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $books = [
            // Fiksi
            ['cat' => 'Fiksi', 'title' => 'Laskar Pelangi', 'author' => 'Andrea Hirata', 'publisher' => 'Bentang Pustaka', 'year' => 2005, 'isbn' => '9789793062792'],
            ['cat' => 'Fiksi', 'title' => 'Bumi Manusia', 'author' => 'Pramoedya Ananta Toer', 'publisher' => 'Hasta Mitra', 'year' => 1980, 'isbn' => '9789799731234'],
            ['cat' => 'Fiksi', 'title' => 'Cantik Itu Luka', 'author' => 'Eka Kurniawan', 'publisher' => 'Gramedia', 'year' => 2002, 'isbn' => '9789792240337'],
            ['cat' => 'Fiksi', 'title' => 'Perahu Kertas', 'author' => 'Dee Lestari', 'publisher' => 'Bentang Pustaka', 'year' => 2009, 'isbn' => '9786028811217'],
            // Non-Fiksi
            ['cat' => 'Non-Fiksi', 'title' => 'Sapiens', 'author' => 'Yuval Noah Harari', 'publisher' => 'Kepustakaan Populer Gramedia', 'year' => 2011, 'isbn' => '9786024241803'],
            ['cat' => 'Non-Fiksi', 'title' => 'Atomic Habits', 'author' => 'James Clear', 'publisher' => 'Gramedia', 'year' => 2018, 'isbn' => '9786020633176'],
            ['cat' => 'Non-Fiksi', 'title' => 'Thinking, Fast and Slow', 'author' => 'Daniel Kahneman', 'publisher' => 'Farrar, Straus and Giroux', 'year' => 2011, 'isbn' => '9780374533557'],
            ['cat' => 'Non-Fiksi', 'title' => 'Homo Deus', 'author' => 'Yuval Noah Harari', 'publisher' => 'Kepustakaan Populer Gramedia', 'year' => 2016, 'isbn' => '9786024241800'],
            // Sains
            ['cat' => 'Sains', 'title' => 'Cosmos', 'author' => 'Carl Sagan', 'publisher' => 'Random House', 'year' => 1980, 'isbn' => '9780345539434'],
            ['cat' => 'Sains', 'title' => 'A Brief History of Time', 'author' => 'Stephen Hawking', 'publisher' => 'Bantam Books', 'year' => 1988, 'isbn' => '9780553380163'],
            ['cat' => 'Sains', 'title' => 'The Selfish Gene', 'author' => 'Richard Dawkins', 'publisher' => 'Oxford University Press', 'year' => 1976, 'isbn' => '9780198788607'],
            ['cat' => 'Sains', 'title' => 'The Origin of Species', 'author' => 'Charles Darwin', 'publisher' => 'John Murray', 'year' => 1859, 'isbn' => '9780451529060'],
            // Sejarah
            ['cat' => 'Sejarah', 'title' => 'Sejarah Indonesia Modern', 'author' => 'M.C. Ricklefs', 'publisher' => 'Serambi', 'year' => 2008, 'isbn' => '9789791116896'],
            ['cat' => 'Sejarah', 'title' => 'Nusantara: Sejarah Indonesia', 'author' => 'Bernard H.M. Vlekke', 'publisher' => 'Kepustakaan Populer Gramedia', 'year' => 2008, 'isbn' => '9789799101248'],
            ['cat' => 'Sejarah', 'title' => 'Guns, Germs, and Steel', 'author' => 'Jared Diamond', 'publisher' => 'W. W. Norton', 'year' => 1997, 'isbn' => '9780393317558'],
            ['cat' => 'Sejarah', 'title' => 'Api Sejarah', 'author' => 'Ahmad Mansur Suryanegara', 'publisher' => 'Salamadani', 'year' => 2009, 'isbn' => '9786029504018'],
            // Teknologi
            ['cat' => 'Teknologi', 'title' => 'Clean Code', 'author' => 'Robert C. Martin', 'publisher' => 'Prentice Hall', 'year' => 2008, 'isbn' => '9780132350884'],
            ['cat' => 'Teknologi', 'title' => 'The Pragmatic Programmer', 'author' => 'Andrew Hunt & David Thomas', 'publisher' => 'Addison-Wesley', 'year' => 1999, 'isbn' => '9780201616224'],
            ['cat' => 'Teknologi', 'title' => 'Refactoring', 'author' => 'Martin Fowler', 'publisher' => 'Addison-Wesley', 'year' => 2018, 'isbn' => '9780134757599'],
            ['cat' => 'Teknologi', 'title' => 'Design Patterns', 'author' => 'Erich Gamma dkk', 'publisher' => 'Addison-Wesley', 'year' => 1994, 'isbn' => '9780201633610'],
        ];

        foreach ($books as $data) {
            $category = Category::where('name', $data['cat'])->first();
            if (!$category) continue;

            $stock = rand(2, 6);
            Book::updateOrCreate(
                ['isbn' => $data['isbn']],
                [
                    'category_id' => $category->id,
                    'title' => $data['title'],
                    'author' => $data['author'],
                    'publisher' => $data['publisher'],
                    'year' => $data['year'],
                    'description' => "Buku {$data['title']} karya {$data['author']}.",
                    'cover_image' => null,
                    'stock_total' => $stock,
                    'stock_available' => $stock,
                ]
            );
        }
    }
}