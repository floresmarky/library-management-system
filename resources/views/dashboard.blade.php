@extends('layouts.app')
@section('title','Overview')
@section('content')
<section class="welcome-hero" data-reveal>
    <div><span class="eyebrow">LIBRARY OVERVIEW · {{ now()->format('l, F j, Y') }}</span><h1>Good {{ now()->hour < 12 ? 'morning' : (now()->hour < 18 ? 'afternoon' : 'evening') }}, {{ explode(' ', auth()->user()->name)[0] }}.</h1><p>Your library at a glance. Here's what's happening today.</p>
        <div class="hero-actions"><a class="btn-primary" href="{{ route('loans.create') }}"><span>＋</span> Issue a book</a><a class="btn-glass" href="{{ route('books.create') }}">Add to catalog <span>↗</span></a></div>
    </div>
    <div class="hero-art" aria-hidden="true"><span class="hero-orbit orbit-one"></span><span class="hero-orbit orbit-two"></span><span class="hero-book book-one"></span><span class="hero-book book-two"></span><span class="hero-book book-three"></span></div>
</section>
<div class="stat-grid">
@foreach([['Book titles',$stats['books'],'▤','stat-blue'],['Total copies',$stats['copies'],'▥','stat-violet'],['Available now',$stats['available'],'✓','stat-green'],['Currently borrowed',$stats['borrowed'],'↗','stat-amber'],['Overdue loans',$stats['overdue'],'!','stat-red'],['Categories',$stats['categories'],'◈','stat-slate']] as [$label,$value,$icon,$tone])
<article class="stat-card" data-reveal><div class="stat-top"><span>{{ $label }}</span><span class="stat-icon {{ $tone }}">{{ $icon }}</span></div><strong class="count-up" data-count="{{ $value }}">{{ number_format($value) }}</strong><small>{{ $label === 'Overdue loans' ? 'Needs attention' : 'Across your library' }}</small></article>
@endforeach
</div>
<div class="dashboard-grid">
<section class="panel activity-panel" data-reveal><div class="section-heading"><div><span class="eyebrow">LATEST UPDATES</span><h2>Recent borrowing</h2></div><a class="text-link" href="{{ route('loans.index') }}">View all <span>→</span></a></div>
@if($recentLoans->isEmpty())<div class="empty-state"><span class="empty-icon">▤</span><h3>No borrowing activity yet</h3><p>When a book is issued, its details will appear here.</p><a class="btn-primary" href="{{ route('loans.create') }}">Issue the first book</a></div>@else
<div class="activity-list">@foreach($recentLoans as $loan)<div class="activity-row"><div class="activity-cover">{{ strtoupper(substr($loan->book->title,0,1)) }}</div><div class="activity-info"><strong>{{ $loan->borrower_name }}</strong><span>{{ $loan->book->title }}</span><small>Due {{ $loan->due_date->format('M d, Y') }}</small></div><span class="status-pill {{ $loan->status==='Returned'?'status-green':($loan->is_overdue?'status-red':'status-amber') }}">{{ $loan->is_overdue?'Overdue':$loan->status }}</span></div>@endforeach</div>@endif
</section>
<section class="panel popular-panel" data-reveal><div class="section-heading"><div><span class="eyebrow">READER FAVORITES</span><h2>Popular books</h2></div><a class="text-link" href="{{ route('books.index') }}">Browse catalog <span>→</span></a></div>
@if($popularBooks->isEmpty())<div class="empty-state"><span class="empty-icon">▣</span><h3>Your catalog is waiting</h3><p>Add books to start building your collection.</p></div>@else
<div class="popular-list">@foreach($popularBooks as $index=>$book)<a class="popular-book" href="{{ route('books.show',$book) }}"><span class="rank">{{ str_pad($index+1,2,'0',STR_PAD_LEFT) }}</span>@if($book->cover)<img src="{{ asset('storage/'.$book->cover) }}" alt="{{ $book->title }} cover">@else<span class="popular-placeholder">▤</span>@endif<div><strong>{{ $book->title }}</strong><small>{{ $book->author }}</small></div><span class="borrow-count">{{ $book->loans_count }} <small>loans</small></span></a>@endforeach</div>@endif
</section>
</div>
@endsection
