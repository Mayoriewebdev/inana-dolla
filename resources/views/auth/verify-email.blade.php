@extends('layouts.app')
@section('title', 'Verify Email — Inana Dollar App')

@section('content')
<section class="screen screen--blade screen--dark-petals" aria-label="Email Verification">
  @include('partials.dark-petals')

  <div class="screen-content verify-otp-layout">
    <header class="verify-otp-header">
      <div class="brand-logo brand-logo--white brand-logo--sm">
        <img src="{{ asset('assets/inana-logo-black.png') }}" alt="inana" />
      </div>
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="verify-signout-link">Sign out</button>
      </form>
    </header>

    <div class="verify-otp-card">
      <div class="verify-icon-ring" aria-hidden="true">
        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
          <polyline points="22,6 12,13 2,6"></polyline>
        </svg>
      </div>

      <h1 class="verify-otp-title">Verify Your Email</h1>

      <p class="verify-otp-sub">
        Enter the 4-digit verification code sent to<br />
        <strong class="verify-email-highlight">{{ $user->email }}</strong>
      </p>

      <div class="verify-alerts">
        @include('partials.flash')

        <div id="expiredBanner" class="flash-alert flash-alert--error" role="alert" style="{{ $isExpired ? '' : 'display:none;' }}">
          <span>Your verification code has expired. Please request a new 4-digit code below.</span>
        </div>

        @if($isExhausted)
          <div class="flash-alert flash-alert--error" role="alert">
            <span>Maximum incorrect attempts reached. Please request a new 4-digit code.</span>
          </div>
        @endif
      </div>

      <form method="POST" action="{{ route('verification.code') }}" id="verifyCodeForm" class="verify-otp-form" novalidate>
        @csrf

        <div class="otp-row verify-otp-row" role="group" aria-label="4-digit verification code">
          @for($i = 0; $i < 4; $i++)
            <input
              type="text"
              name="digits[]"
              inputmode="numeric"
              pattern="[0-9]*"
              maxlength="1"
              class="otp-digit otp-digit--dark"
              aria-label="Verification code digit {{ $i + 1 }}"
              autocomplete="{{ $i === 0 ? 'one-time-code' : 'off' }}"
              {{ $i === 0 ? 'autofocus' : '' }}
              required
            />
          @endfor
        </div>

        <div class="verify-meta-row">
          @if($hasCode && ! $isExhausted && $expiresInSeconds > 0)
            <span class="verify-timer-pill" id="expiryTimerPill">
              <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round">
                <circle cx="12" cy="12" r="9"></circle>
                <polyline points="12 7 12 12 15 14"></polyline>
              </svg>
              <span>Expires in <strong id="expiryCountdown">10:00</strong></span>
            </span>
          @elseif($isExpired)
            <span class="verify-timer-pill verify-timer-pill--expired" id="expiryTimerPill">
              Code expired
            </span>
          @endif

          @if($hasCode && ! $isExhausted && $remainingAttempts < 5)
            <span class="verify-attempts-note">
              {{ $remainingAttempts }} {{ $remainingAttempts === 1 ? 'attempt' : 'attempts' }} left
            </span>
          @endif
        </div>

        <button
          type="submit"
          id="verifySubmitBtn"
          class="btn btn--yellow btn--pill verify-submit-btn"
          {{ $isExpired || $isExhausted || ! $hasCode ? 'disabled' : '' }}
        >
          Verify Email
        </button>
      </form>

      <div class="verify-resend-block">
        <p class="verify-resend-label">Didn't receive the code?</p>
        <form method="POST" action="{{ route('verification.send') }}" id="resendCodeForm">
          @csrf
          <button
            type="submit"
            id="resendBtn"
            class="verify-resend-btn"
            {{ $cooldownSeconds > 0 ? 'disabled' : '' }}
          >
            @if($cooldownSeconds > 0)
              Resend code in <span id="resendCountdown">{{ $cooldownSeconds }}</span>s
            @else
              Resend Code
            @endif
          </button>
        </form>
      </div>

      <p class="verify-security-note">
        For your security, do not share this code with anyone.
      </p>
    </div>
  </div>
</section>
@endsection

@push('scripts')
<script>
  (function () {
    const inputs = Array.from(document.querySelectorAll('#verifyCodeForm .otp-digit'));
    const verifyBtn = document.getElementById('verifySubmitBtn');
    const expiryPill = document.getElementById('expiryTimerPill');
    const expiryText = document.getElementById('expiryCountdown');
    const expiredBanner = document.getElementById('expiredBanner');
    const resendBtn = document.getElementById('resendBtn');

    // Auto-advance, backspace, and paste support across the 4 circular inputs
    inputs.forEach((input, index) => {
      input.addEventListener('input', () => {
        const cleaned = input.value.replace(/\D/g, '');
        if (cleaned.length > 1) {
          cleaned.slice(0, inputs.length).split('').forEach((digit, offset) => {
            if (inputs[offset]) inputs[offset].value = digit;
          });
          const focusIndex = Math.min(cleaned.length, inputs.length) - 1;
          if (inputs[focusIndex]) inputs[focusIndex].focus();
          return;
        }
        input.value = cleaned;
        if (cleaned && index < inputs.length - 1) {
          inputs[index + 1].focus();
        }
      });

      input.addEventListener('keydown', (e) => {
        if (e.key === 'Backspace' && !input.value && index > 0) {
          inputs[index - 1].value = '';
          inputs[index - 1].focus();
        }
      });

      input.addEventListener('paste', (e) => {
        e.preventDefault();
        const pasted = (e.clipboardData || window.clipboardData).getData('text').replace(/\D/g, '');
        if (!pasted) return;
        pasted.slice(0, inputs.length).split('').forEach((digit, offset) => {
          inputs[offset].value = digit;
        });
        const focusIndex = Math.min(pasted.length, inputs.length) - 1;
        if (inputs[focusIndex]) inputs[focusIndex].focus();
      });

      input.addEventListener('focus', () => input.select());
    });

    // 10-minute expiration countdown (only safe remaining seconds from server)
    let expiresRemaining = {{ (int) $expiresInSeconds }};
    function formatMMSS(sec) {
      const m = Math.floor(sec / 60);
      const s = sec % 60;
      return String(m).padStart(2, '0') + ':' + String(s).padStart(2, '0');
    }

    if (expiryText && expiresRemaining > 0) {
      expiryText.textContent = formatMMSS(expiresRemaining);
      const expiryInterval = setInterval(() => {
        expiresRemaining = Math.max(0, expiresRemaining - 1);
        expiryText.textContent = formatMMSS(expiresRemaining);
        if (expiresRemaining <= 0) {
          clearInterval(expiryInterval);
          if (expiryPill) {
            expiryPill.classList.add('verify-timer-pill--expired');
            expiryPill.textContent = 'Code expired';
          }
          if (expiredBanner) expiredBanner.style.display = 'flex';
          if (verifyBtn) verifyBtn.disabled = true;
        }
      }, 1000);
    }

    // 60-second resend cooldown countdown
    let cooldownRemaining = {{ (int) $cooldownSeconds }};
    if (resendBtn && cooldownRemaining > 0) {
      const cooldownInterval = setInterval(() => {
        cooldownRemaining = Math.max(0, cooldownRemaining - 1);
        if (cooldownRemaining <= 0) {
          clearInterval(cooldownInterval);
          resendBtn.disabled = false;
          resendBtn.textContent = 'Resend Code';
        } else {
          resendBtn.innerHTML = 'Resend code in <span id="resendCountdown">' + cooldownRemaining + '</span>s';
        }
      }, 1000);
    }
  })();
</script>
@endpush
