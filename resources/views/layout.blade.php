<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'To Do List')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f1f3f5; }
        .container { max-width: 760px; }
        .card { margin-bottom: 1rem; }
        .field { margin-bottom: 1rem; }
        .field .form-label { display: block; }
        .field .form-control { width: 100%; }
        .actions { display: flex; gap: .5rem; flex-wrap: wrap; }
        .error { color: #dc3545; font-size: .875rem; }
    </style>
</head>
<body>
<div class="container" style="padding-top: 2rem; padding-bottom: 2rem;">
    <div style="display:flex; justify-content:space-between; align-items:center; gap:1rem; margin-bottom:1rem;">
        <h1>@yield('heading', 'To Do List')</h1>
        @auth
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-outline theme-secondary btn-sm">Logout ({{ auth()->user()->name }})</button>
            </form>
        @endauth
    </div>

    @if (session('success'))
        <div class="alert theme-success" role="alert">{{ session('success') }}</div>
    @endif

    @yield('content')
</div>
</body>
</html>
