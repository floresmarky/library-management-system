<!doctype html>
<html lang="en" data-theme="light">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#14243b">
    <title>@yield('title', 'LibraryHub') · LibraryHub</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/pico.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/library.css') }}">
</head>
<body>
<header class="topbar">
    <nav class="nav-shell container-fluid" aria-label="Main navigation">
        <a class="brand" href="{{ auth()->check() ? route('dashboard') : route('login') }}">
            <span class="brand-mark" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 5.5c2.8-.9 5.5-.5 8 1.2v12c-2.5-1.7-5.2-2.1-8-1.2zM20 5.5c-2.8-.9-5.5-.5-8 1.2v12c2.5-1.7 5.2-2.1 8-1.2z"/><path d="M12 7v12"/></svg></span>
            <span>Library<span class="brand-light">Hub</span><small>MANAGEMENT PORTAL</small></span>
        </a>
        <button class="mobile-menu-toggle" type="button" aria-label="Toggle navigation" aria-expanded="false" aria-controls="primary-nav"><span></span><span></span><span></span></button>
        <div class="nav-content" id="primary-nav">
            @auth
            <div class="nav-links">
                <a class="{{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Overview</a>
                <a class="{{ request()->routeIs('books.*') ? 'active' : '' }}" href="{{ route('books.index') }}">Book catalog</a>
                <a class="{{ request()->routeIs('loans.*') ? 'active' : '' }}" href="{{ route('loans.index') }}">Borrowing</a>
                <a class="{{ request()->routeIs('categories.*') ? 'active' : '' }}" href="{{ route('categories.index') }}">Categories</a>
            </div>
            <div class="nav-user"><span class="avatar">{{ strtoupper(substr(auth()->user()->name,0,1)) }}</span><span class="user-meta"><strong>{{ auth()->user()->name }}</strong><small>{{ ucfirst(auth()->user()->role) }}</small></span>
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn-quiet" type="submit">Sign out</button></form>
            </div>
            @else
            <div class="nav-links"><a href="{{ route('login') }}">Sign in</a><a class="nav-register" href="{{ route('register') }}">Create account</a></div>
            @endauth
        </div>
    </nav>
</header>
<main class="container page-wrap">
    @if(session('success'))<div class="flash success" role="status"><span class="flash-icon">✓</span><span>{{ session('success') }}</span><button type="button" class="flash-close" aria-label="Dismiss notification">×</button></div>@endif
    @if(session('error'))<div class="flash error" role="alert"><span class="flash-icon">!</span><span>{{ session('error') }}</span><button type="button" class="flash-close" aria-label="Dismiss notification">×</button></div>@endif
    @if($errors->any())<div class="flash error" role="alert"><span class="flash-icon">!</span><div><strong>Please check the following:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div><button type="button" class="flash-close" aria-label="Dismiss notification">×</button></div>@endif
    @yield('content')
</main>
<footer class="site-footer"><div class="container footer-inner"><span>© {{ date('Y') }} LibraryHub</span><span>Thoughtful tools for better libraries.</span></div></footer>
<script>
(() => {
    const toggle = document.querySelector('.mobile-menu-toggle');
    const nav = document.querySelector('.nav-content');
    toggle?.addEventListener('click', () => {
        const open = toggle.getAttribute('aria-expanded') === 'true';
        toggle.setAttribute('aria-expanded', String(!open)); nav?.classList.toggle('is-open', !open);
    });
    document.querySelectorAll('.flash-close').forEach(button => button.addEventListener('click', () => button.closest('.flash')?.remove()));
    document.querySelectorAll('[data-password-toggle]').forEach(button => button.addEventListener('click', () => {
        const input = button.closest('.password-input-wrap')?.querySelector('input');
        if (!input) return;
        const showing = input.type === 'text';
        input.type = showing ? 'password' : 'text';
        button.textContent = showing ? 'Show' : 'Hide';
        button.setAttribute('aria-label', showing ? 'Show password' : 'Hide password');
        button.setAttribute('aria-pressed', String(!showing));
    }));
    document.querySelectorAll('form[data-confirm]').forEach(form => form.addEventListener('submit', event => {
        if (form.dataset.confirmed === 'true') return;
        event.preventDefault();
        if (window.confirm(form.dataset.confirm || 'Are you sure?')) { form.dataset.confirmed = 'true'; form.requestSubmit(); }
    }));
    document.querySelectorAll('form[data-loading]').forEach(form => form.addEventListener('submit', () => {
        const button = form.querySelector('button[type="submit"]');
        if (button && !button.disabled) { button.disabled = true; button.textContent = 'Please wait…'; }
    }));
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver(entries => entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                const counter = entry.target.querySelector('[data-count]');
                if (counter && !counter.dataset.animated) {
                    counter.dataset.animated = 'true';
                    const target = Number(counter.dataset.count || 0);
                    const start = performance.now();
                    const duration = 650;
                    const tick = now => {
                        const progress = Math.min((now - start) / duration, 1);
                        const eased = 1 - Math.pow(1 - progress, 3);
                        counter.textContent = Math.round(target * eased).toLocaleString();
                        if (progress < 1) requestAnimationFrame(tick);
                    };
                    requestAnimationFrame(tick);
                }
                observer.unobserve(entry.target);
            }
        }), { threshold: .08 });
        document.querySelectorAll('[data-reveal]').forEach(el => observer.observe(el));
    } else { document.querySelectorAll('[data-reveal]').forEach(el => el.classList.add('is-visible')); }
})();
</script>
</body></html>
