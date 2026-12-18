@extends('layouts.app')
@section('title','Book Catalog')
@section('content')
<div class="page-heading" data-reveal><div><span class="eyebrow">YOUR COLLECTION</span><h1>Book catalog</h1><p class="muted">Discover, organize, and manage every title on your shelves.</p></div><a class="btn-primary" href="{{ route('books.create') }}"><span>＋</span> Add a book</a></div>
<form class="catalog-filters" method="GET" action="{{ route('books.index') }}" data-reveal>
    <label class="search-field"><span>⌕</span><input name="search" value="{{ request('search') }}" placeholder="Search title, author, or ISBN…" aria-label="Search books"></label>
    <label><span class="sr-only">Category</span><select name="category_id"><option value="">All categories</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(request('category_id')==$category->id)>{{ $category->name }}</option>@endforeach</select></label>
    <label><span class="sr-only">Availability</span><select name="availability"><option value="">Any availability</option><option value="available" @selected(request('availability')==='available')>Available</option><option value="unavailable" @selected(request('availability')==='unavailable')>Out of stock</option></select></label>
    <label><span class="sr-only">Sort</span><select name="sort"><option value="title" @selected(request('sort')==='title')>Title A–Z</option><option value="newest" @selected(request('sort')==='newest')>Newest first</option><option value="oldest" @selected(request('sort')==='oldest')>Oldest first</option></select></label>
    <button class="btn-filter" type="submit">Filter books</button><a class="btn-reset" href="{{ route('books.index') }}">Reset</a>
</form>
<div class="catalog-summary" data-reveal><span><strong>{{ $books->total() }}</strong> {{ Str::plural('title',$books->total()) }} in this view</span><span class="catalog-note"><i></i> Collection updated as books are added or returned</span></div>
<div class="book-grid">
@forelse($books as $book)
<article class="book-card" data-reveal>
    <a class="book-art-link" href="{{ route('books.show',$book) }}" aria-label="View {{ $book->title }}">
        @if($book->cover)<img class="book-art" src="{{ asset('storage/'.$book->cover) }}" alt="Cover of {{ $book->title }}" loading="lazy">@else<div class="book-art book-art-fallback"><span>LIBRARY COLLECTION</span><strong>{{ $book->title }}</strong><small>{{ $book->author }}</small></div>@endif
        <span class="availability-tag {{ $book->available_copies > 0 ? 'available' : 'unavailable' }}">{{ $book->available_copies > 0 ? 'Available' : 'Checked out' }}</span>
    </a>
    <div class="book-card-body"><span class="book-category">{{ $book->category?->name ?? 'Uncategorized' }}</span><h3><a href="{{ route('books.show',$book) }}">{{ $book->title }}</a></h3><p class="book-author">{{ $book->author }}</p><div class="book-card-bottom"><span>{{ $book->year ?? 'Year n/a' }} <i>·</i> {{ $book->available_copies }}/{{ $book->total_copies }} copies</span><div class="card-actions"><a href="{{ route('books.show',$book) }}" title="View details" aria-label="View details">↗</a><a href="{{ route('books.edit',$book) }}" title="Edit book" aria-label="Edit book">✎</a>@if(auth()->user()->isAdmin())<form method="POST" action="{{ route('books.destroy',$book) }}" data-confirm="Delete '{{ $book->title }}'? This cannot be undone.">@csrf @method('DELETE')<button type="submit" title="Delete book" aria-label="Delete book">×</button></form>@endif</div></div></div>
</article>
@empty
<div class="empty-state catalog-empty"><span class="empty-icon">⌕</span><h3>No books match your search</h3><p>Try a different title, author, category, or availability filter.</p><a class="btn-secondary" href="{{ route('books.index') }}">Clear filters</a></div>
@endforelse
</div>
<div class="pagination-wrap">{{ $books->links() }}</div>
@endsection
