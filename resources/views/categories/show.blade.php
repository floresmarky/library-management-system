@extends('layouts.app')
@section('title', $category->name . ' Books')
@section('content')
<div class="page-heading category-detail-heading" data-reveal>
    <div>
        <a class="back-link" href="{{ route('categories.index') }}">← All categories</a>
        <span class="eyebrow">CATEGORY COLLECTION</span>
        <h1>{{ $category->name }}</h1>
        <p class="muted">{{ $books->total() }} {{ Str::plural('book', $books->total()) }} in this category.</p>
    </div>
    <a class="btn-secondary" href="{{ route('books.index', ['category_id' => $category->id]) }}">Open in full catalog ↗</a>
</div>
<div class="book-grid">
@forelse($books as $book)
    <article class="book-card" data-reveal>
        <a class="book-art-link" href="{{ route('books.show', $book) }}" aria-label="View {{ $book->title }}">
            @if($book->cover)
                <img class="book-art" src="{{ asset('storage/'.$book->cover) }}" alt="Cover of {{ $book->title }}" loading="lazy">
            @else
                <div class="book-art book-art-fallback"><span>LIBRARY COLLECTION</span><strong>{{ $book->title }}</strong><small>{{ $book->author }}</small></div>
            @endif
            <span class="availability-tag {{ $book->available_copies > 0 ? 'available' : 'unavailable' }}">{{ $book->available_copies > 0 ? 'Available' : 'Checked out' }}</span>
        </a>
        <div class="book-card-body">
            <span class="book-category">{{ $category->name }}</span>
            <h3><a href="{{ route('books.show', $book) }}">{{ $book->title }}</a></h3>
            <p class="book-author">{{ $book->author }}</p>
            <div class="book-card-bottom"><span>{{ $book->year ?? 'Year n/a' }} · {{ $book->available_copies }}/{{ $book->total_copies }} copies</span><div class="card-actions"><a href="{{ route('books.show', $book) }}" title="View details" aria-label="View details">↗</a><a href="{{ route('books.edit', $book) }}" title="Edit book" aria-label="Edit book">✎</a></div></div>
        </div>
    </article>
@empty
    <div class="empty-state catalog-empty"><span class="empty-icon">▧</span><h3>No books in this category yet</h3><p>Add books to this category and they will appear here.</p><a class="btn-primary" href="{{ route('books.create', ['category_id' => $category->id]) }}">＋ Add a book</a></div>
@endforelse
</div>
<div class="pagination-wrap">{{ $books->links() }}</div>
@endsection
