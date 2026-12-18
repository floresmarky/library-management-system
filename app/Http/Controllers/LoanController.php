<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LoanController extends Controller
{
    public function index(Request $request)
    {
        $loans = Loan::with(['book', 'issuer'])
            ->when($request->filled('search'), function ($q) use ($request) {
                $term = $request->string('search')->toString();
                $q->where(function ($sub) use ($term) {
                    $sub->where('borrower_name', 'like', "%{$term}%")
                        ->orWhereHas('book', fn ($book) => $book->where('title', 'like', "%{$term}%"));
                });
            })
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->latest()->paginate(12)->withQueryString();
        return view('loans.index', compact('loans'));
    }

    public function create()
    {
        $books = Book::where('available_copies', '>', 0)->orderBy('title')->get();
        return view('loans.create', compact('books'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'book_id' => ['required', 'exists:books,id'],
            'borrower_name' => ['required', 'string', 'max:255'],
            'borrower_contact' => ['nullable', 'string', 'max:100'],
            'borrowed_at' => ['required', 'date'],
            'due_date' => ['required', 'date', 'after_or_equal:borrowed_at'],
        ]);
        DB::transaction(function () use ($data, $request) {
            $book = Book::whereKey($data['book_id'])->lockForUpdate()->firstOrFail();
            if ($book->available_copies < 1) throw \Illuminate\Validation\ValidationException::withMessages(['book_id' => 'This book has no available copies.']);
            $book->decrement('available_copies');
            Loan::create([...$data, 'issued_by' => $request->user()->id, 'status' => 'Borrowed']);
        });
        return redirect()->route('loans.index')->with('success', 'Book issued successfully.');
    }

    public function returnBook(Loan $loan)
    {
        $wasReturned = DB::transaction(function () use ($loan) {
            $lockedLoan = Loan::whereKey($loan->id)->lockForUpdate()->firstOrFail();

            // Do not add inventory twice if a return request is submitted more than once.
            if (strtolower((string) $lockedLoan->status) !== 'borrowed') {
                return false;
            }

            $lockedBook = Book::whereKey($lockedLoan->book_id)->lockForUpdate()->firstOrFail();
            $lockedLoan->update([
                'status' => 'Returned',
                'returned_at' => now()->toDateString(),
            ]);
            $lockedBook->increment('available_copies');

            return true;
        });

        return redirect()->route('loans.index')->with(
            $wasReturned ? 'success' : 'error',
            $wasReturned ? 'Book successfully marked as returned.' : 'This borrowing record has already been returned or is no longer active.'
        );
    }
}
