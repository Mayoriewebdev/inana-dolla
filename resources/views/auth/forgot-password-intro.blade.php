@extends('layouts.app')
@section('title', 'Reset Password — inana')

@section('content')
<section class="screen screen--blade screen--white-petals" aria-label="Reset Password">
  <div class="screen-content auth-light-body">
    <div class="auth-light-header">
      <a href="{{ route('login') }}" class="brand-logo">
        <img src="{{ asset('assets/inana-logo-black.png') }}" alt="inana" />
      </a>
    </div>

    <div class="reset-intro-center">
      <img class="reset-shield-img" src="{{ asset('assets/shield-key-3d.png') }}" alt="Security shield with key" />
      <h1 class="reset-heading-lg">Reset Password</h1>
      <p class="reset-subtitle">Let's change your password by confirming your details</p>
    </div>

    <div class="auth-bottom-action">
      <a href="{{ route('password.request') }}" class="btn btn--black">Next</a>
    </div>
  </div>
</section>
@endsection
