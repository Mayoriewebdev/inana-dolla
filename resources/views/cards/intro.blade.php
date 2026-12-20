@extends('layouts.app')
@section('title', 'Dollar Card — inana')

@section('content')
<section class="screen screen--blade screen--white-petals" aria-label="Dollar Card">
  <div class="screen-content dollar-intro-body">
    <div style="width:100%;display:flex;align-items:center;justify-content:space-between;">
      <a href="{{ route('dashboard') }}" class="icon-back-plain" aria-label="Back to home">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
          <line x1="19" y1="12" x2="5" y2="12"></line>
          <polyline points="12 19 5 12 12 5"></polyline>
        </svg>
      </a>
      <h1 class="dollar-intro-title">Dollar Card</h1>
      <span class="demo-chip-sm demo-chip-sm--light">Demo</span>
    </div>

    <div class="card-stack-hero">
      <img class="stack-coin stack-coin--top" src="{{ asset('assets/coin-gold-3d.png') }}" alt="Gold dollar coin" />
      <div class="stack-card stack-card--dark">
        @include('partials.virtual-card', ['color' => 'black', 'network' => 'Mastercard', 'expiry' => '06/29'])
      </div>
      <div class="stack-card stack-card--gold">
        @include('partials.virtual-card', ['color' => 'gold', 'network' => 'Mastercard', 'expiry' => '06/29'])
      </div>
      <img class="stack-coin stack-coin--bottom" src="{{ asset('assets/coin-gold-3d.png') }}" alt="Gold dollar coin" />
    </div>

    <a href="{{ route('cards.customize') }}" class="btn btn--black btn--italic" style="font-size:21px;min-height:58px;">
      Create My Card
    </a>
  </div>
</section>
@endsection
