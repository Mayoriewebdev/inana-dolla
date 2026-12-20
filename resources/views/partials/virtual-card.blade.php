@php
  $vColor = ($color ?? 'black') === 'gold' ? 'gold' : 'black';
  $vNetwork = ($network ?? 'Mastercard') === 'Visa' ? 'Visa' : 'Mastercard';
  $vExpiry = $expiry ?? '06/29';
  $vHolder = strtoupper(trim((string) ($holderName ?? '')));
  $vFrozen = (bool) ($frozen ?? false);
  $vBalance = $balance ?? null;
@endphp

<div class="v-card v-card--{{ $vColor }} {{ $vFrozen ? 'is-frozen' : '' }}" id="{{ $id ?? '' }}">
  <svg class="v-card__petals" viewBox="0 0 360 220" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
    <ellipse cx="26" cy="52" rx="44" ry="20" transform="rotate(26 26 52)"/>
    <ellipse cx="18" cy="148" rx="42" ry="20" transform="rotate(-18 18 148)"/>
    <ellipse cx="145" cy="196" rx="46" ry="18" transform="rotate(14 145 196)"/>
    <ellipse cx="272" cy="18" rx="42" ry="17" transform="rotate(-12 272 18)"/>
    <ellipse cx="98" cy="16" rx="34" ry="14" transform="rotate(34 98 16)"/>
    <ellipse cx="332" cy="96" rx="38" ry="16" transform="rotate(-28 332 96)"/>
  </svg>

  <div class="v-card__top">
    @if($vBalance !== null)
      <span class="v-card__balance">{{ fmod((float) $vBalance, 1.0) === 0.0 ? '$' . number_format((float) $vBalance, 0) : '$' . number_format((float) $vBalance, 2) }}</span>
    @else
      <span></span>
    @endif
    <div class="v-card__valid">
      <span class="v-card__valid-label">VALID<br/>TILL</span>
      <span class="v-card__valid-date">{{ $vExpiry }}</span>
    </div>
  </div>

  <div class="v-card__center">
    <img src="{{ asset('assets/inana-logo-black.png') }}" alt="inana" />
  </div>

  <div class="v-card__bottom">
    <span class="v-card__holder" data-card-holder>{{ $vHolder }}</span>
    <span class="v-card__network" data-card-network>
      @if($vNetwork === 'Visa')
        <span class="visa-mark">VISA</span>
      @else
        <span class="mc-circles" aria-label="Mastercard"><span></span><span></span></span>
      @endif
    </span>
  </div>

  <div class="v-card__frozen-overlay">
    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
      <line x1="12" y1="2" x2="12" y2="22"/><line x1="2" y1="12" x2="22" y2="12"/>
      <line x1="4.93" y1="4.93" x2="19.07" y2="19.07"/><line x1="19.07" y1="4.93" x2="4.93" y2="19.07"/>
    </svg>
    <span>Card Frozen</span>
  </div>
</div>
