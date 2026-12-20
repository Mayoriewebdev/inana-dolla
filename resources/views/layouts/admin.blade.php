<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>@yield('title', 'Admin Console — Inana Dollar App')</title>

  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
    rel="stylesheet"
  />

  <link rel="stylesheet" href="{{ asset('css/tokens.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/base.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/components.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/laravel.css') }}" />
</head>
<body class="admin-body">
  <div class="admin-shell">
    <aside class="admin-sidebar">
      <a href="{{ route('admin.dashboard') }}" style="display:flex;align-items:center;gap:10px;text-decoration:none;">
        <img src="{{ asset('assets/inana-logo-black.png') }}" alt="inana" />
      </a>
      <span class="demo-chip-sm" style="align-self:flex-start;">Admin Console</span>

      <nav class="admin-nav" aria-label="Admin Navigation">
        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}">Overview</a>
        <a href="{{ route('admin.users') }}" class="{{ request()->routeIs('admin.users') ? 'is-active' : '' }}">Users</a>
        <a href="{{ route('admin.transactions') }}" class="{{ request()->routeIs('admin.transactions') ? 'is-active' : '' }}">Demo Transactions</a>
        <a href="{{ route('admin.settings') }}" class="{{ request()->routeIs('admin.settings') ? 'is-active' : '' }}">Settings</a>
        <a href="{{ route('dashboard') }}">User App View</a>
        <form action="{{ route('logout') }}" method="POST">
          @csrf
          <button type="submit">Logout</button>
        </form>
      </nav>
    </aside>

    <main class="admin-main">
      <header class="admin-header">
        <div>
          <h1>@yield('heading', 'Admin Dashboard')</h1>
          <p style="font-size:13px;color:#a3a3a3;margin-top:4px;">Signed in as {{ auth()->user()->email }}</p>
        </div>
        <span class="demo-chip-sm">Simulated / Demo Ledger</span>
      </header>

      @include('partials.flash')

      @yield('content')
    </main>
  </div>
</body>
</html>
