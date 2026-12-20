@extends('layouts.app')
@section('title', 'NGN Bank Transfer — inana')

@section('content')
<section class="screen screen--blade screen--white-petals" aria-label="NGN Bank Transfer">
  <div class="screen-content transfer-body">
    <div class="transfer-top">
      <div>
        <div class="pay-within-label">Pay within</div>
        <div class="pay-countdown" id="transferCountdown">
          @if($transfer->status === 'completed')
            PAID
          @elseif($transfer->status === 'expired')
            EXPIRED
          @else
            30:00
          @endif
        </div>
      </div>
      <a href="{{ route('dashboard') }}" class="icon-back-plain" aria-label="Back">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
          <line x1="19" y1="12" x2="5" y2="12"></line>
          <polyline points="12 19 5 12 12 5"></polyline>
        </svg>
      </a>
    </div>

    @include('partials.flash')

    <div class="transfer-yellow-card">
      <div class="transfer-card-head">
        @include('partials.flag', ['code' => 'ng', 'size' => 'md'])
        <span>NGN Account Details (Demo)</span>
      </div>

      <div class="transfer-field">
        <div>
          <div class="transfer-field__label">Account Holder</div>
          <div class="transfer-field__val">{{ $transfer->bank_holder }}</div>
        </div>
        <button type="button" class="copy-square-btn" data-copy-val="{{ $transfer->bank_holder }}" data-copy-msg="Account holder copied!" aria-label="Copy account holder">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
            <rect x="9" y="9" width="11" height="11" rx="2"/>
            <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1" fill="none" stroke="currentColor" stroke-width="2.2"/>
          </svg>
          <span>COPY</span>
        </button>
      </div>

      <div class="transfer-field">
        <div>
          <div class="transfer-field__label">Account Number</div>
          <div class="transfer-field__val">{{ $transfer->bank_number }}</div>
        </div>
        <button type="button" class="copy-square-btn" data-copy-val="{{ $transfer->bank_number }}" data-copy-msg="Account number copied!" aria-label="Copy account number">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
            <rect x="9" y="9" width="11" height="11" rx="2"/>
            <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1" fill="none" stroke="currentColor" stroke-width="2.2"/>
          </svg>
          <span>COPY</span>
        </button>
      </div>

      <div class="transfer-field transfer-field--no-border">
        <div>
          <div class="transfer-field__label">Amount (₦ · ${{ number_format((float) $transfer->amount_usd, 2) }} Demo)</div>
          <div class="transfer-field__val">{{ number_format((float) $transfer->total_ngn, 0) }}</div>
        </div>
        <button type="button" class="copy-square-btn" data-copy-val="{{ (int) round((float) $transfer->total_ngn) }}" data-copy-msg="Amount copied!" aria-label="Copy amount">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
            <rect x="9" y="9" width="11" height="11" rx="2"/>
            <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1" fill="none" stroke="currentColor" stroke-width="2.2"/>
          </svg>
          <span>COPY</span>
        </button>
      </div>

      <p class="transfer-card-foot">Ref: <strong>{{ $transfer->reference }}</strong> · Simulated checkout — do not send real money.</p>
    </div>

    <div style="margin-top:auto;display:flex;flex-direction:column;gap:10px;">
      @if($transfer->status === 'pending')
        <form method="POST" action="{{ route('transfers.confirm', $transfer) }}">
          @csrf
          <button type="submit" class="btn btn--black btn--italic" style="font-size:21px;min-height:58px;">
            Payment sent
          </button>
        </form>
      @else
        <a href="{{ route('cards.index') }}" class="btn btn--black btn--italic" style="font-size:20px;min-height:56px;">
          Go to My Cards
        </a>
      @endif
      <p class="demo-note" style="width:100%;">Simulated checkout — no real bank transfer is performed.</p>
    </div>
  </div>
</section>
@endsection

@if($transfer->status === 'pending')
@push('scripts')
<script>
  const expiresAt = {{ $transfer->expires_at->timestamp }} * 1000;
  const cdEl = document.getElementById('transferCountdown');

  function updateCountdown() {
    const remaining = Math.max(0, Math.floor((expiresAt - Date.now()) / 1000));
    const hrs = Math.floor(remaining / 3600);
    const mins = Math.floor((remaining % 3600) / 60);
    const secs = remaining % 60;
    const pad = (n) => String(n).padStart(2, '0');
    cdEl.textContent = hrs > 0 ? `${pad(hrs)}:${pad(mins)}:${pad(secs)}` : `00:${pad(mins)}:${pad(secs)}`;
  }

  updateCountdown();
  setInterval(updateCountdown, 1000);
</script>
@endpush
@endif
