@extends('layouts.app')
@section('title', 'Secured Payments — inana')

@section('content')
<section class="screen screen--blade screen--dark-petals" aria-label="Secured Payments">
  @include('partials.dark-petals')
  <div class="screen-content onboarding-body" onclick="window.location.href='{{ route('welcome') }}'">
    <div class="onboarding-showcase">
      <div class="showcase-frame">
        <div class="showcase-circle">
          <div class="showcase-top">
            <img src="{{ asset('assets/inana-logo-black.png') }}" alt="inana" />
            <span class="showcase-bell" aria-hidden="true">
              <svg width="10" height="10" viewBox="0 0 24 24" fill="currentColor">
                <path d="M12 22a2 2 0 0 0 2-2h-4a2 2 0 0 0 2 2Zm6-6v-5c0-3.07-1.64-5.64-4.5-6.32V4a1.5 1.5 0 0 0-3 0v.68C7.63 5.36 6 7.92 6 11v5l-2 2v1h16v-1l-2-2Z"/>
              </svg>
            </span>
          </div>
          <span class="showcase-earn">Earn $50</span>
          <div class="showcase-mini-card">
            <h4>Get Dollar.</h4>
            <p>Visa Card or Master Card<br />in 20 seconds.</p>
            <div class="showcase-mini-btns">
              <span class="s-dep">Deposit</span>
              <span class="s-cre">Create a card</span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="onboarding-copy">
      <h1 class="onboarding-title">Secured<span>Payments</span></h1>
      <a href="{{ route('welcome') }}" class="onboarding-next-btn" aria-label="Continue to welcome screen">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round">
          <line x1="5" y1="12" x2="19" y2="12"></line>
          <polyline points="12 5 19 12 12 19"></polyline>
        </svg>
      </a>
    </div>
  </div>
</section>
@endsection
