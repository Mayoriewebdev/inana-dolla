@extends('layouts.app')
@section('title', 'Home — inana')

@section('content')
<section class="screen screen--blade home-screen" aria-label="Home Dashboard">
  <div class="screen-content">
    <header class="home-header">
      <div class="brand-logo brand-logo--white">
        <img src="{{ asset('assets/inana-logo-black.png') }}" alt="inana" />
      </div>
      <div style="display:flex;align-items:center;gap:10px;">
        <span class="demo-chip-sm">Demo</span>
        <button type="button" class="icon-bell-btn" id="homeBellBtn" aria-label="Notifications">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
            <path d="M12 22a2 2 0 0 0 2-2h-4a2 2 0 0 0 2 2Zm6-6v-5c0-3.07-1.64-5.64-4.5-6.32V4a1.5 1.5 0 0 0-3 0v.68C7.63 5.36 6 7.92 6 11v5l-2 2v1h16v-1l-2-2Z"/>
          </svg>
          @if($unreadNotifications > 0)
            <span class="notif-dot"></span>
          @endif
        </button>
      </div>
    </header>

    <div class="home-hero-zone">
      <div class="home-user-bar">
        <span>Hi, <strong>{{ Str::before($user->name, ' ') }}</strong> · Demo Balance: <strong>${{ number_format((float) $user->demo_balance_usd, 2) }}</strong></span>
        <a href="{{ route('referral.index') }}" class="earn-pill" style="margin-bottom:0;">Earn $50</a>
      </div>

      <div class="home-hero-card">
        <svg class="home-hero-card__petals" viewBox="0 0 360 200" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
          <g fill="rgba(128, 124, 6, 0.25)">
            <ellipse cx="290" cy="28" rx="48" ry="18" transform="rotate(-14 290 28)"/>
            <ellipse cx="332" cy="126" rx="44" ry="18" transform="rotate(-68 332 126)"/>
            <ellipse cx="24" cy="164" rx="40" ry="16" transform="rotate(24 24 164)"/>
            <ellipse cx="145" cy="12" rx="34" ry="13" transform="rotate(20 145 12)"/>
          </g>
        </svg>
        <div class="home-hero-card__content">
          <h2>Get Dollar.</h2>
          <p>Visa Card or Master Card<br />in 20 seconds. <span style="opacity:0.75;font-size:11px;">(Demo)</span></p>
          <div class="home-hero-actions">
            <a href="{{ route('cards.fund', ['mode' => 'deposit']) }}" class="btn btn--purple">Deposit</a>
            <a href="{{ route('cards.intro') }}" class="btn btn--yellow">Create a card</a>
          </div>
        </div>
      </div>
    </div>

    <div class="home-sheet">
      @include('partials.flash')

      <div class="home-section-head">
        <h3>Transactions</h3>
        <a href="{{ route('transactions.index') }}" style="font-family:var(--font-display);font-size:14px;font-weight:800;color:#000;text-decoration:none;">See all</a>
      </div>

      <div class="tx-list">
        @forelse($recentTransactions as $tx)
          @include('partials.tx-row', ['tx' => $tx])
        @empty
          <div class="tx-empty" style="padding:24px 8px;">
            No demonstration transactions yet. Create a demo card or make a simulated deposit above.
          </div>
        @endforelse
      </div>

      <div style="margin-top:auto;padding-top:10px;display:flex;align-items:center;justify-content:space-between;gap:10px;">
        <span class="demo-note" style="text-align:left;">Demo workspace · {{ $cardCount }} card(s) · ${{ number_format($totalCardBalance, 2) }} simulated</span>
      </div>

      <button type="button" class="home-chat-fab" id="homeChatBtn" aria-label="Open support info">
        <svg width="38" height="38" viewBox="0 0 24 24" fill="currentColor">
          <path d="M12 3C6.48 3 2 6.82 2 11.5c0 2.08.88 3.99 2.34 5.47L3 21l4.6-1.5c1.36.64 2.86 1 4.4 1 5.52 0 10-3.82 10-8.5S17.52 3 12 3Z"/>
          <circle cx="8" cy="11.5" r="1.35" fill="#fff"/>
          <circle cx="12" cy="11.5" r="1.35" fill="#fff"/>
          <circle cx="16" cy="11.5" r="1.35" fill="#fff"/>
        </svg>
      </button>
    </div>
  </div>
</section>
@endsection

@section('bottom_nav')
  @include('partials.bottom-nav')
@endsection

@push('scripts')
<script>
  const bellBtn = document.getElementById('homeBellBtn');
  if (bellBtn) {
    bellBtn.addEventListener('click', () => {
      const items = @json($notifications);
      const list = items.length
        ? items.map(n => `
            <div class="notif-item ${n.is_read ? '' : 'is-unread'}">
              <div class="notif-item__dot">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4">
                  <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                  <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                </svg>
              </div>
              <div>
                <div class="notif-item__title">${n.title}</div>
                <div class="notif-item__body">${n.body}</div>
              </div>
            </div>
          `).join('')
        : '<p style="font-size:13px;color:#666;padding:12px 0;">No notifications yet.</p>';

      window.INANA_APP.openModal(`
        <div class="modal-header">
          <h3 class="modal-title">Notifications</h3>
          <button type="button" class="modal-close" data-close-modal aria-label="Close">✕</button>
        </div>
        ${list}
        <form method="POST" action="{{ route('notifications.read-all') }}" style="margin-top:8px;">
          <input type="hidden" name="_token" value="{{ csrf_token() }}" />
          <button type="submit" class="btn btn--black btn--pill">Mark All as Read</button>
        </form>
      `);
    });
  }

  const chatBtn = document.getElementById('homeChatBtn');
  if (chatBtn) {
    chatBtn.addEventListener('click', () => {
      window.INANA_APP.openModal(`
        <div class="modal-header">
          <h3 class="modal-title">Inana Support</h3>
          <button type="button" class="modal-close" data-close-modal aria-label="Close">✕</button>
        </div>
        <div class="chat-messages">
          <div class="chat-bubble chat-bubble--bot">Hi {{ addslashes(Str::before($user->name, ' ')) }}! This Laravel workspace uses simulated balances at <strong>$1 = ₦{{ number_format($financialConfig['exchange_rate']) }}</strong>. Card creation fee is <strong>${{ number_format($financialConfig['card_creation_fee_usd'], 2) }}</strong> and funding fee is <strong>${{ number_format($financialConfig['funding_fee_usd'], 2) }}</strong>.</div>
          <div class="chat-bubble chat-bubble--bot">All payments and transfers are demonstration records only — never send real funds.</div>
        </div>
        <button type="button" class="btn btn--yellow btn--pill" data-close-modal>Got it</button>
      `, true);
    });
  }
</script>
@endpush
