@extends('layouts.app')
@section('title', 'Password Reset Successful — inana')

@section('content')
<section class="screen screen--blade screen--white-petals" aria-label="Password Reset Successful">
  <div class="screen-content auth-light-body">
    <div class="auth-light-header">
      <div class="brand-logo">
        <img src="{{ asset('assets/inana-logo-black.png') }}" alt="inana" />
      </div>
    </div>

    <div class="success-center">
      <div class="success-badge" aria-hidden="true">
        <div class="success-badge__halo"></div>
        <span class="sparkle sparkle--dot-1"></span>
        <span class="sparkle sparkle--dot-2"></span>
        <span class="sparkle sparkle--dia-1"></span>
        <span class="sparkle sparkle--dia-2"></span>
        <div class="success-badge__circle">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.4" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="20 6 9 17 4 12"></polyline>
          </svg>
        </div>
      </div>

      <h1 class="success-title">Password Reset</h1>
      <p class="success-sub">Successful!</p>
    </div>

    <div class="auth-bottom-action">
      <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="btn btn--black">
        {{ auth()->check() ? 'Homepage' : 'Login Now' }}
      </a>
    </div>
  </div>
</section>
@endsection
