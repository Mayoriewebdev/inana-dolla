@extends('layouts.app')
@section('title', 'Login — inana')

@section('content')
<section class="screen screen--blade screen--white-petals" aria-label="Login">
  <div class="screen-content auth-light-body">
    <div class="auth-light-header">
      <a href="{{ route('welcome') }}" class="brand-logo" aria-label="Back to welcome">
        <img src="{{ asset('assets/inana-logo-black.png') }}" alt="inana" />
      </a>
      <span class="demo-chip-sm demo-chip-sm--light">Demo App</span>
    </div>

    <h1 class="login-title" style="margin-top:26px;margin-bottom:36px;">Login with</h1>

    @include('partials.flash')

    <form method="POST" action="{{ route('login') }}" class="login-fields" style="flex:1;display:flex;flex-direction:column;gap:22px;">
      @csrf

      <div>
        <div class="input-underline-group">
          <input class="input-underline" id="loginEmail" name="email" type="email" value="{{ old('email') }}" placeholder="Email Address" required autocomplete="email" autofocus />
        </div>
        @error('email') <span class="field-error" style="padding-left:0;display:block;margin-top:4px;">{{ $message }}</span> @enderror
      </div>

      <div>
        <div class="input-underline-group">
          <input class="input-underline" id="loginPassword" name="password" type="password" placeholder="Password" required autocomplete="current-password" />
          <button type="button" class="password-toggle" data-target="loginPassword" aria-label="Show or hide password">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
              <circle cx="12" cy="12" r="3"></circle>
            </svg>
          </button>
        </div>

        <div style="display:flex;align-items:center;justify-content:space-between;margin-top:12px;">
          <label class="check-row" style="font-size:12.5px;color:#333;">
            <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }} />
            <span>Remember me</span>
          </label>
          <a href="{{ route('password.intro') }}" class="forgot-link">Forgot Password?</a>
        </div>
      </div>

      <div class="auth-bottom-action">
        <button type="submit" class="btn btn--black">Login</button>
        <p style="text-align:center;font-size:12.5px;color:#555;margin-top:14px;">
          New to Inana? <a href="{{ route('register') }}" style="color:#000;font-weight:800;text-decoration:underline;">Create an account</a>
        </p>
      </div>
    </form>
  </div>
</section>
@endsection
