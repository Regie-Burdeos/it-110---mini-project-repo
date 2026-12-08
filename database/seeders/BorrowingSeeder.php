<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Database\Seeder;

class BorrowingSeeder extends Seeder
{
    public function run(): void
    {
        // [isbn, borrower, id number, borrowed days ago, due (days from today), returned days ago]
        $records = [
            // Returned (4)
            ['9780132350884', 'Maria Santos', '251-00101', 20, -6, 8],
            ['9780061120084', 'Juan Dela Cruz', '251-00102', 18, -4, 5],
            ['9780553380163', 'Ana Reyes', '251-00103', 15, -2, 3],
            ['9780451524935', 'Mark Villanueva', '251-00104', 12, 0, 1],

            // Borrowed, not yet due (3)
            ['9780590353427', 'Grace Lim', '251-00105', 3, 4, null],
            ['9780547928227', 'Paolo Garcia', '251-00106', 2, 5, null],
            ['9780062316097', 'Ella Mendoza', '251-00107', 1, 6, null],

            // Overdue (3)
            ['9780135957059', 'Carlo Ramos', '251-00108', 14, -4, null],
            ['9780345539434', 'Bea Torres', '251-00109', 12, -2, null],
            ['9780743273565', 'Joshua Cruz', '251-00110', 10, -1, null],
        ];

        foreach ($records as [$isbn, $name, $idNumber, $borrowedAgo, $dueIn, $returnedAgo]) {
            $book = Book::where('isbn', $isbn)->first();

            Borrowing::create([
                'book_id' => $book->id,
                'borrower_name' => $name,
                'borrower_id_number' => $idNumber,
                'borrowed_at' => now()->subDays($borrowedAgo),
                'due_date' => now()->addDays($dueIn),
                'returned_at' => $returnedAgo ? now()->subDays($returnedAgo) : null,
            ]);

            // Unreturned copies are out, so reduce stock
            if (! $returnedAgo) {
                $book->decrement('copies_available');
            }
        }
    }
}