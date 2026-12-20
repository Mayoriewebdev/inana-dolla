@extends('layouts.app')
@section('title', 'Cards — inana')

@section('content')
<section class="screen screen--blade screen--white-petals" aria-label="Cards Management">
  <div class="screen-content cards-screen-body">
    <div class="cards-header">
      <span class="brand-mark-crop" aria-hidden="true">
        <img src="{{ asset('assets/inana-logo-black.png') }}" alt="" />
      </span>
      <h2>Cards</h2>
      @if($cards->count() > 1)
        @php
          $idx = $cards->search(fn ($c) => $c->id === $activeCard->id);
          $nextCard = $cards->get(($idx + 1) % $cards->count());
        @endphp
        <a href="{{ route('cards.index', ['card' => $nextCard->id]) }}" class="cards-switcher" style="text-decoration:none;">
          Card {{ $idx + 1 }}/{{ $cards->count() }} ↻
        </a>
      @else
        <a href="{{ route('cards.intro') }}" class="cards-switcher" style="text-decoration:none;">+ New Card</a>
      @endif
    </div>

    @include('partials.flash')

    @if($activeCard)
      @include('partials.virtual-card', [
        'color' => $activeCard->color,
        'network' => $activeCard->network,
        'balance' => $activeCard->balance_usd,
        'holderName' => $activeCard->holder_name,
        'expiry' => $activeCard->expiry,
        'frozen' => $activeCard->is_frozen,
      ])

      <div class="cards-number-caption">Digital Demo Card ••••• {{ $activeCard->last4 }}</div>

      <div class="card-actions-grid">
        <a href="{{ route('cards.fund', ['mode' => 'topup', 'card' => $activeCard->id]) }}" class="card-action-btn" style="text-decoration:none;">
          <span class="card-action-btn__circle">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M12 19V5"></path>
              <polyline points="5 12 12 5 19 12"></polyline>
            </svg>
          </span>
          <span>Topup</span>
        </a>

        <button type="button" class="card-action-btn" id="cardDetailsBtn">
          <span class="card-action-btn__circle">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
              <rect x="2" y="5" width="20" height="14" rx="2"></rect>
              <line x1="2" y1="10" x2="22" y2="10"></line>
              <circle cx="7" cy="15" r="1"></circle>
            </svg>
          </span>
          <span>Card Details</span>
        </button>

        <form method="POST" action="{{ route('cards.freeze', $activeCard) }}" style="margin:0;">
          @csrf
          <button type="submit" class="card-action-btn {{ $activeCard->is_frozen ? 'is-frozen-active' : '' }}">
            <span class="card-action-btn__circle">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round">
                <line x1="12" y1="2" x2="12" y2="22"></line>
                <line x1="2" y1="12" x2="22" y2="12"></line>
                <line x1="4.93" y1="4.93" x2="19.07" y2="19.07"></line>
                <line x1="19.07" y1="4.93" x2="4.93" y2="19.07"></line>
              </svg>
            </span>
            <span>{{ $activeCard->is_frozen ? 'Unfreeze Card' : 'Freeze Card' }}</span>
          </button>
        </form>
      </div>

      <p class="demo-note" style="width:100%;margin-top:8px;">All card numbers and balances are simulated demonstrations.</p>
    @else
      <div class="profile-card" style="text-align:center;padding:34px 20px;">
        <h3 class="profile-card__title" style="font-size:18px;">No Demo Card Yet</h3>
        <p style="font-size:13px;color:#555;line-height:1.5;">Create your first virtual Dollar Card in seconds to explore card controls, top-ups, and freezing.</p>
        <a href="{{ route('cards.intro') }}" class="btn btn--black btn--italic">Create My Card</a>
      </div>
    @endif
  </div>
</section>
@endsection

@section('bottom_nav')
  @include('partials.bottom-nav')
@endsection

@if($activeCard)
@push('scripts')
<script>
  const detailsBtn = document.getElementById('cardDetailsBtn');
  if (detailsBtn) {
    detailsBtn.addEventListener('click', async () => {
      try {
        const res = await fetch(@json(route('cards.details', $activeCard)), {
          headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
        });
        if (!res.ok) throw new Error('Unable to load card details');
        const data = await res.json();
        window.INANA_APP.openModal(`
          <div class="modal-header">
            <h3 class="modal-title">Card Details (Demo)</h3>
            <button type="button" class="modal-close" data-close-modal aria-label="Close">✕</button>
          </div>
          <div class="detail-kv-list">
            <div class="detail-kv-row">
              <span class="detail-kv-row__label">Cardholder</span>
              <span class="detail-kv-row__value">${data.holder_name}</span>
            </div>
            <div class="detail-kv-row">
              <span class="detail-kv-row__label">Card Number</span>
              <span class="detail-kv-row__value">
                <span id="modalCardNum">${data.masked_number}</span>
                <button type="button" class="copy-chip" data-copy-val="${data.full_number.replace(/\s+/g, '')}">Copy</button>
              </span>
            </div>
            <div class="detail-kv-row">
              <span class="detail-kv-row__label">Expiry Date</span>
              <span class="detail-kv-row__value"><span>${data.expiry}</span><button type="button" class="copy-chip" data-copy-val="${data.expiry}">Copy</button></span>
            </div>
            <div class="detail-kv-row">
              <span class="detail-kv-row__label">CVV</span>
              <span class="detail-kv-row__value">
                <span id="modalCardCvv">•••</span>
                <button type="button" class="copy-chip" data-copy-val="${data.cvv}">Copy</button>
              </span>
            </div>
            <div class="detail-kv-row">
              <span class="detail-kv-row__label">Billing Address</span>
              <span class="detail-kv-row__value" style="max-width:64%;font-size:11.5px;">${data.billing_address}</span>
            </div>
          </div>
          <button type="button" class="btn btn--black btn--pill" id="revealToggleModalBtn">Reveal Card Number & CVV</button>
          <p class="demo-note" style="width:100%;margin-top:10px;">Demo virtual card only — cannot be used for real purchases.</p>
        `);
        let shown = false;
        document.getElementById('revealToggleModalBtn').addEventListener('click', (e) => {
          shown = !shown;
          document.getElementById('modalCardNum').textContent = shown ? data.full_number : data.masked_number;
          document.getElementById('modalCardCvv').textContent = shown ? data.cvv : '•••';
          e.currentTarget.textContent = shown ? 'Hide Sensitive Details' : 'Reveal Card Number & CVV';
        });
      } catch (_err) {
        window.INANA_APP.showToast('Unable to load card details');
      }
    });
  }
</script>
@endpush
@endif
