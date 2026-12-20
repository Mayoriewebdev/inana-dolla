@extends('layouts.app')
@section('title', 'Signup — inana')

@section('content')
<section class="screen screen--blade screen--dark-petals" aria-label="Create Account">
  @include('partials.dark-petals')
  <div class="screen-content signup-details-body">
    <div style="display:flex;align-items:center;justify-content:space-between;">
      <a href="{{ route('welcome') }}" class="icon-back-yellow" aria-label="Back">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round">
          <line x1="19" y1="12" x2="5" y2="12"></line>
          <polyline points="12 19 5 12 12 5"></polyline>
        </svg>
      </a>
      <span class="demo-chip-sm">Demo App</span>
    </div>

    <h1 class="signup-details-title" style="margin-top:6px;margin-bottom:4px;">Signup</h1>

    @include('partials.flash')

    <form class="signup-form" method="POST" action="{{ route('register') }}" style="gap:12px;">
      @csrf
      @if(!empty($referralCode))
        <input type="hidden" name="referral_code" value="{{ $referralCode }}" />
      @endif

      <div class="form-group">
        <label class="form-label form-label--light" for="signupName">Full Name</label>
        <input class="input-dark" id="signupName" name="name" type="text" value="{{ old('name') }}" placeholder="Paul John Chima" required autocomplete="name" />
        @error('name') <span class="field-error">{{ $message }}</span> @enderror
      </div>

      <div class="form-group">
        <label class="form-label form-label--light" for="signupEmail">Email Address</label>
        <input class="input-dark" id="signupEmail" name="email" type="email" value="{{ old('email') }}" placeholder="you@example.com" required autocomplete="email" />
        @error('email') <span class="field-error">{{ $message }}</span> @enderror
      </div>

      <div class="form-group">
        <label class="form-label form-label--light" for="signupPassword">Password</label>
        <input class="input-dark" id="signupPassword" name="password" type="password" placeholder="Min. 8 characters" required autocomplete="new-password" />
        @error('password') <span class="field-error">{{ $message }}</span> @enderror
      </div>

      <div class="form-group">
        <label class="form-label form-label--light" for="signupPasswordConfirm">Confirm Password</label>
        <input class="input-dark" id="signupPasswordConfirm" name="password_confirmation" type="password" placeholder="Repeat password" required autocomplete="new-password" />
      </div>

      <label class="check-row" style="padding:2px 8px;">
        <input type="checkbox" name="terms" value="1" {{ old('terms') ? 'checked' : '' }} required />
        <span>I agree to the <button type="button" onclick="window.INANA_APP.openModal('<div class=&quot;modal-header&quot;><h3 class=&quot;modal-title&quot;>Terms & Demo Notice</h3><button type=&quot;button&quot; class=&quot;modal-close&quot; data-close-modal>✕</button></div><p style=&quot;font-size:13px;line-height:1.55;color:#444;margin-bottom:14px;&quot;>This Inana Dollar App uses real Laravel authentication, database accounts, and email verification. Financial balances, deposits, virtual cards, and transfers are clearly labelled <strong>demonstrations</strong> — no real money is processed.</p><button type=&quot;button&quot; class=&quot;btn btn--black btn--pill&quot; data-close-modal>Close</button>', true)" style="color:var(--color-yellow);text-decoration:underline;font-size:12px;">terms &amp; conditions</button> and understand financial balances are simulated.</span>
      </label>
      @error('terms') <span class="field-error">{{ $message }}</span> @enderror

      <button type="submit" class="btn btn--yellow" style="margin-top:4px;">Continue</button>

      <p class="signup-terms">
        Already have an account?
        <a href="{{ route('login') }}" style="color:var(--color-yellow);font-weight:700;text-decoration:underline;">Login</a>
      </p>
    </form>
  </div>
</section>
@endsection
