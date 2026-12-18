<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\Loan;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'books' => Book::count(),
            'copies' => Book::sum('total_copies'),
            'available' => Book::sum('available_copies'),
            'borrowed' => Loan::where('status', 'Borrowed')->count(),
            'overdue' => Loan::where('status', 'Borrowed')->whereDate('due_date', '<', today())->count(),
            'categories' => Category::count(),
        ];
        $recentLoans = Loan::with(['book', 'issuer'])->latest()->take(6)->get();
        $popularBooks = Book::withCount('loans')->orderByDesc('loans_count')->take(5)->get();
        return view('dashboard', compact('stats', 'recentLoans', 'popularBooks'));
    }
}
