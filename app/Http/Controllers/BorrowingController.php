<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BorrowingController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', 'all');

        $query = Borrowing::with('book')->orderByDesc('id');

        if ($status === 'borrowed') {
            // Not returned and not yet past due
            $query->whereNull('returned_at')->where('due_date', '>=', today());
        } elseif ($status === 'overdue') {
            $query->whereNull('returned_at')->where('due_date', '<', today());
        } elseif ($status === 'returned') {
            $query->whereNotNull('returned_at');
        }

        $borrowings = $query->get();

        return view('borrowings.index', compact('borrowings', 'status'));
    }

    public function create()
    {
        $books = Book::where('copies_available', '>', 0)
            ->orderBy('title')
            ->get();

        return view('borrowings.create', compact('books'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'book_id' => 'required|exists:books,id',
            'borrower_name' => 'required|string|max:255',
            'borrower_id_number' => 'required|string|max:255',
            'due_date' => 'required|date|after:today',
        ]);

        $book = Book::findOrFail($validated['book_id']);

        if ($book->copies_available < 1) {
            return back()
                ->withInput()
                ->withErrors(['book_id' => 'This book has no copies available.']);
        }

        DB::transaction(function () use ($validated, $book) {
            Borrowing::create([
                'book_id' => $book->id,
                'borrower_name' => $validated['borrower_name'],
                'borrower_id_number' => $validated['borrower_id_number'],
                'borrowed_at' => today(),
                'due_date' => $validated['due_date'],
            ]);

            $book->decrement('copies_available');
        });

        return redirect()->route('borrowings.index')
            ->with('success', 'Book borrowed successfully.');
    }

    public function returnBook(Borrowing $borrowing)
    {
        if ($borrowing->returned_at) {
            return redirect()->route('borrowings.index')
                ->with('error', 'This book has already been returned.');
        }

        DB::transaction(function () use ($borrowing) {
            $borrowing->update(['returned_at' => today()]);
            $borrowing->book->increment('copies_available');
        });

        return redirect()->route('borrowings.index')
            ->with('success', 'Book returned successfully.');
    }
}