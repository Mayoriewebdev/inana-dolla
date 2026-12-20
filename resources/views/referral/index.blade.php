@extends('layouts.app')
@section('title', 'Refer and Earn — inana')

@section('content')
<section class="screen screen--blade screen--white-petals" aria-label="Refer and Earn">
  <div class="screen-content referral-screen-body">
    <img class="ref-coin-top" src="{{ asset('assets/coin-blue-3d.png') }}" alt="Blue dollar coin" />
    <img class="ref-coin-bottom" src="{{ asset('assets/coin-blue-3d.png') }}" alt="" aria-hidden="true" />

    <h1 class="referral-title">Refer and Earn</h1>
    <p class="referral-sub">With Inana referral link on each person you refer, when they Create a card <span style="font-weight:700;">(Demo)</span></p>

    @include('partials.flash')

    <div class="referral-yellow-box">
      <div class="ref-stat-row">
        <span>Total Earnings</span>
        <span>${{ number_format($stats['total_earnings'], fmod($stats['total_earnings'], 1.0) === 0.0 ? 0 : 2) }}</span>
      </div>
      <div class="ref-stat-row">
        <span>Referrals</span>
        <span>{{ $stats['count'] }}</span>
      </div>
      <div class="ref-stat-row">
        <span>Total Withdrawn</span>
        <span>${{ number_format($stats['total_withdrawn'], fmod($stats['total_withdrawn'], 1.0) === 0.0 ? 0 : 2) }}</span>
      </div>

      <form method="POST" action="{{ route('referral.payout') }}" style="margin-top:6px;">
        @csrf
        <button type="submit" class="btn btn--black referral-payout-btn">Payout</button>
      </form>
      <div class="referral-withdraw-note">Invite {{ $stats['min_referrals'] }} friends to withdraw · Available: ${{ number_format($stats['available'], 2) }}</div>
    </div>

    <div class="referral-rate-highlight">
      <span class="big">+${{ number_format($stats['reward_per_friend'], 2) }}</span>
      <span class="small">Per Invited<br />Friend</span>
    </div>

    <div class="referral-link-box">
      <div class="referral-link-text">{{ $referralLink }}</div>
      <button type="button" class="referral-copy-btn" data-copy-val="{{ $referralLink }}" data-copy-msg="Referral link copied!">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
          <rect x="9" y="9" width="11" height="11" rx="2"/>
          <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1" fill="none" stroke="currentColor" stroke-width="2.2"/>
        </svg>
        <span>copy</span>
      </button>
    </div>

    @if($recentPayouts->count() > 0)
      <div class="profile-card" style="position:relative;z-index:2;">
        <div class="profile-card__title">Recent Demo Payouts</div>
        @foreach($recentPayouts as $payout)
          <div style="display:flex;justify-content:space-between;font-size:12.5px;">
            <span>{{ $payout->reference }}</span>
            <strong>${{ number_format((float) $payout->amount_usd, 2) }}</strong>
          </div>
        @endforeach
      </div>
    @endif
  </div>
</section>
@endsection

@section('bottom_nav')
  @include('partials.bottom-nav')
@endsection
