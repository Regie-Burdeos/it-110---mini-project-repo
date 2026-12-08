<?php

namespace Database\Factories;

use App\Models\Book;
use Illuminate\Database\Eloquent\Factories\Factory;

class BorrowingFactory extends Factory
{
    public function definition(): array
    {
        return [
            'book_id' => Book::factory(),
            'borrower_name' => fake()->name(),
            'borrower_id_number' => fake()->numerify('###-#####'),
            'borrowed_at' => now()->subDays(5),
            'due_date' => now()->addDays(7),
            'returned_at' => null,
        ];
    }
}