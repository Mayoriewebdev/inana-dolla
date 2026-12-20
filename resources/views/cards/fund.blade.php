@extends('layouts.app')
@section('title', 'Fund Card — inana')

@section('content')
<section class="screen screen--blade screen--white-petals" aria-label="Fund Virtual Card">
  <div class="screen-content">
    <div class="top-nav-row">
      <a href="{{ $mode === 'topup' ? route('cards.index') : ($mode === 'deposit' ? route('dashboard') : route('cards.customize')) }}" class="icon-back-plain" aria-label="Back">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
          <line x1="19" y1="12" x2="5" y2="12"></line>
          <polyline points="12 19 5 12 12 5"></polyline>
        </svg>
      </a>
      <h1 class="top-nav-row__title">
        {{ $mode === 'topup' ? 'Topup My Card' : ($mode === 'deposit' ? 'Deposit Funds' : 'Create My Card') }}
      </h1>
      <span class="demo-chip-sm demo-chip-sm--light">Demo</span>
    </div>

    <form method="POST" action="{{ route('transfers.store') }}" class="fund-card-body">
      @csrf
      <input type="hidden" name="mode" value="{{ $mode }}" />
      <input type="hidden" name="target_card_id" value="{{ $card?->id }}" />
      <input type="hidden" name="holder_name" value="{{ $holderName }}" />
      <input type="hidden" name="card_color" value="{{ $color }}" />
      <input type="hidden" name="card_network" value="{{ $network }}" />

      @include('partials.virtual-card', [
        'color' => $color,
        'network' => $network,
        'holderName' => $holderName,
        'expiry' => $card?->expiry ?? '06/29'
      ])

      @include('partials.flash')

      <div class="form-group">
        <label class="form-label" for="fundAmountInput" style="padding-left:2px;">Amount to fund (USD Demo)</label>
        <div class="input-box-currency">
          @include('partials.flag', ['code' => 'us', 'size' => 'md'])
          <input id="fundAmountInput" name="amount_usd" type="number" min="1" max="5000" step="1" value="{{ old('amount_usd', $mode === 'create' ? 4 : 10) }}" inputmode="decimal" required />
        </div>
      </div>

      <div class="fee-summary-box">
        @if($mode === 'create')
          <div class="fee-row">
            <span>Card Creation Fee</span>
            <strong>${{ number_format($config['card_creation_fee_usd'], 2) }}</strong>
          </div>
        @endif
        <div class="fee-row">
          <span>Rate</span>
          <strong>$1 = ₦{{ number_format($config['exchange_rate']) }}</strong>
        </div>
        <div class="fee-row">
          <span>Funding Fee</span>
          <strong>${{ number_format($config['funding_fee_usd'], 2) }}</strong>
        </div>
      </div>

      <div class="form-group">
        <span class="form-label" style="padding-left:2px;">Paying with (Estimated Server Total)</span>
        <div class="input-box-currency input-box-currency--display">
          <span class="currency-label">
            @include('partials.flag', ['code' => 'ng', 'size' => 'md'])
            NGN
          </span>
          <span class="currency-amount" id="fundNgnPreview">0</span>
        </div>
      </div>

      <button type="submit" class="btn btn--black btn--italic" style="font-size:21px;min-height:58px;margin-top:auto;">
        Continue
      </button>
      <p class="demo-note" style="width:100%;">Totals are recalculated and enforced on the Laravel server.</p>
    </form>
  </div>
</section>
@endsection

@push('scripts')
<script>
  const amtInput = document.getElementById('fundAmountInput');
  const ngnEl = document.getElementById('fundNgnPreview');
  const rate = {{ (float) $config['exchange_rate'] }};
  const creationFee = {{ $mode === 'create' ? (float) $config['card_creation_fee_usd'] : 0 }};
  const fundingFee = {{ (float) $config['funding_fee_usd'] }};

  function refreshEstimate() {
    const usd = Math.max(0, Number(amtInput.value) || 0);
    const totalNgn = Math.round((usd + creationFee + fundingFee) * rate);
    ngnEl.textContent = totalNgn.toLocaleString('en-US');
  }
  amtInput.addEventListener('input', refreshEstimate);
  refreshEstimate();
</script>
@endpush
