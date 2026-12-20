@extends('layouts.app')
@section('title', 'Request Password Reset — inana')

@section('content')
<section class="screen screen--blade screen--white-petals" aria-label="Reset Password Details">
  <div class="screen-content auth-light-body">
    <div class="auth-light-header">
      <a href="{{ route('login') }}" class="brand-logo">
        <img src="{{ asset('assets/inana-logo-black.png') }}" alt="inana" />
      </a>
    </div>

    <form method="POST" action="{{ route('password.email') }}" class="reset-form-center" style="justify-content:space-between;">
      @csrf
      <div style="margin:auto 0;display:flex;flex-direction:column;gap:18px;">
        <h1 class="reset-heading-md">Reset Password</h1>
        <p style="font-size:12.5px;color:#555;text-align:center;margin-top:-8px;">
          Enter your email address and we'll send you a secure reset link.
        </p>

        @include('partials.flash')

        <div class="form-group">
          <label class="form-label" for="resetEmail">Email Address</label>
          <input class="input-pill-outline" id="resetEmail" name="email" type="email" value="{{ old('email') }}" placeholder="you@example.com" required autofocus />
          @error('email') <span class="field-error">{{ $message }}</span> @enderror
        </div>
      </div>

      <div class="auth-bottom-action">
        <button type="submit" class="btn btn--black">Send Reset Link</button>
        <p style="text-align:center;margin-top:12px;">
          <a href="{{ route('login') }}" class="forgot-link">Back to Login</a>
        </p>
      </div>
    </form>
  </div>
</section>
@endsection
