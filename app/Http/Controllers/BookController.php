<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookRequest;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $books = Book::with('category')
            ->when($request->filled('search'), function ($query) use ($request) {
                $term = $request->string('search')->toString();
                $query->where(function ($q) use ($term) {
                    $q->where('title', 'like', "%{$term}%")
                      ->orWhere('author', 'like', "%{$term}%")
                      ->orWhere('isbn', 'like', "%{$term}%");
                });
            })
            ->when($request->filled('category_id'), fn ($q) => $q->where('category_id', $request->integer('category_id')))
            ->when($request->availability === 'available', fn ($q) => $q->where('available_copies', '>', 0))
            ->when($request->availability === 'unavailable', fn ($q) => $q->where('available_copies', 0))
            ->when($request->sort === 'newest', fn ($q) => $q->orderByDesc('year'))
            ->when($request->sort === 'oldest', fn ($q) => $q->orderBy('year'))
            ->when(! in_array($request->sort, ['newest', 'oldest'], true), fn ($q) => $q->orderBy('title'))
            ->paginate(12)->withQueryString();
        $categories = Category::orderBy('name')->get();
        return view('books.index', compact('books', 'categories'));
    }

    public function create() { $categories = Category::orderBy('name')->get(); return view('books.create', compact('categories')); }

    public function store(StoreBookRequest $request)
    {
        $data = $request->validated();
        $data['available_copies'] = $data['total_copies'];
        if ($request->hasFile('cover')) $data['cover'] = $request->file('cover')->store('covers', 'public');
        Book::create($data);
        return redirect()->route('books.index')->with('success', 'Book added to the catalog.');
    }

    public function show(Book $book) { $book->load('category'); return view('books.show', compact('book')); }
    public function edit(Book $book) { $categories = Category::orderBy('name')->get(); return view('books.edit', compact('book', 'categories')); }

    public function update(StoreBookRequest $request, Book $book)
    {
        $data = $request->validated();
        $borrowed = $book->total_copies - $book->available_copies;
        if ($data['total_copies'] < $borrowed) return back()->withInput()->withErrors(['total_copies' => "There are currently {$borrowed} copies borrowed. Total copies cannot be lower than that."]);
        $data['available_copies'] = $data['total_copies'] - $borrowed;
        if ($request->hasFile('cover')) {
            if ($book->cover) Storage::disk('public')->delete($book->cover);
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        } else unset($data['cover']);
        $book->update($data);
        return redirect()->route('books.index')->with('success', 'Book details updated.');
    }

    public function destroy(Book $book)
    {
        if ($book->loans()->exists()) return back()->with('error', 'This book has loan history and cannot be deleted.');
        if ($book->cover) Storage::disk('public')->delete($book->cover);
        $book->delete();
        return redirect()->route('books.index')->with('success', 'Book deleted.');
    }
}
