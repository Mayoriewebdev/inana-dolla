@extends('layouts.app')
@section('title', 'Welcome — inana')

@section('content')
<section class="screen screen--blade welcome-screen" aria-label="Welcome">
  <div class="welcome-top">
    <div class="brand-logo brand-logo--white">
      <img src="{{ asset('assets/inana-logo-black.png') }}" alt="inana" />
    </div>
    <div class="welcome-script">welcome!</div>
  </div>

  <div class="welcome-sheet">
    <img class="welcome-sheet__petals" src="{{ asset('assets/bg-petals-white.png') }}" alt="" aria-hidden="true" style="transform: scaleX(-1);" />
    <div class="welcome-actions">
      @include('partials.flash')

      <a href="{{ route('login') }}" class="welcome-login-link">Login</a>
      <a href="{{ route('register') }}" class="welcome-signup-pill">Signup</a>

      <a href="{{ route('login') }}" class="biometric-btn" title="Sign in securely with email & password" aria-label="Go to login">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
          <path d="M12 11a4 4 0 0 1 4 4c0 2-.5 4-1.5 5.5"/>
          <path d="M8 15a4 4 0 0 1 7.6-1.7"/>
          <path d="M12 7a8 8 0 0 1 8 8c0 1.4-.2 2.8-.6 4"/>
          <path d="M5.5 11.5A8 8 0 0 1 12 7"/>
          <path d="M4.3 16c.1-.7.2-1.3.2-2"/>
          <path d="M12 3a11 11 0 0 1 10.6 8"/>
          <path d="M2.2 10.5A11 11 0 0 1 8 3.8"/>
          <path d="M10.5 21.5a11 11 0 0 0 2-6.5"/>
          <path d="M6.8 19.5c.7-1.4 1.2-3 1.2-4.5"/>
        </svg>
      </a>
      <span class="demo-note" style="margin-top:6px;">Secure Laravel authentication enabled</span>
    </div>
  </div>
</section>
@endsection
