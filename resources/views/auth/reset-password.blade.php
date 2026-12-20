@extends('layouts.app')
@section('title', 'Set New Password — inana')

@section('content')
<section class="screen screen--blade screen--white-petals" aria-label="Set New Password">
  <div class="screen-content auth-light-body">
    <div class="auth-light-header">
      <div class="brand-logo">
        <img src="{{ asset('assets/inana-logo-black.png') }}" alt="inana" />
      </div>
    </div>

    <form method="POST" action="{{ route('password.update') }}" class="reset-form-center" style="justify-content:space-between;">
      @csrf
      <input type="hidden" name="token" value="{{ $token }}" />

      <div style="margin:auto 0;display:flex;flex-direction:column;gap:16px;">
        <h1 class="reset-heading-md">Choose New Password</h1>

        @include('partials.flash')

        <div class="form-group">
          <label class="form-label" for="resetEmail">Email Address</label>
          <input class="input-pill-outline" id="resetEmail" name="email" type="email" value="{{ old('email', $email) }}" required />
        </div>

        <div class="form-group">
          <label class="form-label" for="newPassword">New Password</label>
          <input class="input-pill-outline" id="newPassword" name="password" type="password" placeholder="Min. 8 characters" required />
        </div>

        <div class="form-group">
          <label class="form-label" for="confirmPassword">Confirm New Password</label>
          <input class="input-pill-outline" id="confirmPassword" name="password_confirmation" type="password" placeholder="Repeat password" required />
        </div>
      </div>

      <div class="auth-bottom-action">
        <button type="submit" class="btn btn--black">Confirm</button>
      </div>
    </form>
  </div>
</section>
@endsection
