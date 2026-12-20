@extends('layouts.app')
@section('title', 'Customize Card — inana')

@section('content')
<section class="screen screen--blade card-customize-screen" aria-label="Customize Card">
  <div class="screen-content">
    <div class="brand-wall-wrap">
      <a href="{{ route('cards.intro') }}" class="card-customize-back" aria-label="Back">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round">
          <line x1="19" y1="12" x2="5" y2="12"></line>
          <polyline points="12 19 5 12 12 5"></polyline>
        </svg>
      </a>

      <div class="brand-wall" aria-hidden="true">
        <div class="brand-wall-row">
          <span class="brand-logo-chip" style="font-size:13px;color:#001e36;"><span style="background:#001e36;color:#31a8ff;padding:2px 5px;border-radius:4px;font-weight:900;">Ps</span> Photoshop</span>
          <span class="brand-logo-chip" style="color:#14a800;font-weight:900;letter-spacing:-0.04em;">upwork</span>
        </div>
        <div class="brand-wall-row">
          <span class="brand-logo-chip" style="font-size:18px;color:#000;position:relative;">amazon<span style="display:block;position:absolute;bottom:-3px;left:10px;right:8px;height:3px;border-bottom:2.5px solid #ff9900;border-radius:50%;"></span></span>
          <span class="brand-logo-chip" style="color:#1dbf73;font-size:20px;font-weight:900;">fiverr.</span>
          <span class="brand-logo-chip" style="font-size:12px;background:linear-gradient(45deg,#f09433,#dc2743,#bc1888);-webkit-background-clip:text;color:transparent;font-weight:800;">
            <span style="display:inline-block;width:16px;height:16px;border-radius:5px;background:linear-gradient(45deg,#f09433,#e6683c,#dc2743,#bc1888);"></span>
            Instagram
          </span>
        </div>
        <div class="brand-wall-row">
          <span class="brand-logo-chip" style="color:#10a37f;">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1">
              <circle cx="12" cy="12" r="8"/><path d="M12 4v16M4 12h16M6.3 6.3l11.4 11.4M17.7 6.3L6.3 17.7"/>
            </svg>
          </span>
          <span class="brand-logo-chip" style="color:#e50914;font-size:20px;font-weight:900;letter-spacing:0.04em;">NETFLIX</span>
          <span class="brand-logo-chip" style="color:#0a2c7a;font-size:17px;font-style:italic;font-weight:900;">Disney+</span>
          <span class="brand-logo-chip" style="color:#00a8e1;font-size:14px;font-weight:800;">prime video</span>
        </div>
        <div class="brand-wall-row">
          <span class="brand-logo-chip" style="font-size:15px;"><span style="background:#ff0000;color:#fff;padding:2px 6px;border-radius:4px;font-size:10px;">▶</span> Premium</span>
          <span class="brand-logo-chip" style="color:#111;font-size:17px;"><span style="background:#fa0f00;color:#fff;padding:1px 5px;border-radius:3px;font-weight:900;">A</span> Adobe</span>
          <span class="brand-logo-chip" style="color:#1db954;font-size:17px;"><span style="display:inline-block;width:16px;height:16px;border-radius:50%;background:#1db954;"></span> Spotify</span>
        </div>
        <div class="brand-wall-row">
          <span class="brand-logo-chip" style="font-size:22px;font-weight:900;">𝕏</span>
          <span class="brand-logo-chip" style="color:#0668e1;font-size:17px;font-weight:800;">∞ Meta</span>
          <span class="brand-logo-chip" style="flex-direction:column;gap:1px;">
            <span class="mc-circles"><span style="width:18px;height:18px;"></span><span style="width:18px;height:18px;"></span></span>
            <span style="font-size:8px;">mastercard</span>
          </span>
          <span class="brand-logo-chip" style="color:#252525;font-size:14px;"><span style="display:inline-block;width:12px;height:12px;border-radius:50%;border:2.5px solid #ff4800;"></span> Payoneer</span>
        </div>
        <div class="brand-wall-row">
          <span class="brand-logo-chip" style="color:#003087;font-style:italic;font-size:16px;">Pay<span style="color:#0079c1;">Pal</span></span>
          <span class="brand-logo-chip" style="color:#1a1f71;font-style:italic;font-size:22px;font-weight:900;">VISA</span>
          <span class="brand-logo-chip" style="font-size:17px;font-weight:900;">♪ TikTok</span>
          <span class="brand-logo-chip" style="color:#0a2c7a;font-size:15px;font-style:italic;font-weight:900;">Disney+</span>
        </div>
      </div>
    </div>

    <form method="GET" action="{{ route('cards.fund') }}" class="card-customize-body">
      <input type="hidden" name="mode" value="create" />
      <input type="hidden" name="color" id="selectedColor" value="black" />
      <input type="hidden" name="network" id="selectedNetwork" value="Mastercard" />

      @include('partials.virtual-card', [
        'id' => 'previewCard',
        'color' => 'black',
        'network' => 'Mastercard',
        'holderName' => $defaultHolder,
        'expiry' => '06/29'
      ])

      <div class="form-group">
        <label class="form-label" for="cardHolderInput" style="padding-left:2px;">Card holders name</label>
        <input class="input-rect-soft" id="cardHolderInput" name="holder" type="text" value="{{ $defaultHolder }}" placeholder="Enter Card holders name" maxlength="26" required />
      </div>

      <div>
        <div style="font-family:var(--font-display);font-size:18px;font-weight:900;color:#000;margin-bottom:10px;">Card Color</div>
        <div class="swatch-row">
          <button type="button" class="swatch-option is-selected" data-card-color="black" data-network="Mastercard">
            <span class="swatch-circle-wrap"><span class="swatch-circle swatch-circle--black"></span></span>
            <span class="swatch-label">Master</span>
          </button>
          <button type="button" class="swatch-option" data-card-color="gold" data-network="Visa">
            <span class="swatch-circle-wrap"><span class="swatch-circle swatch-circle--gold"></span></span>
            <span class="swatch-label">Visa</span>
          </button>
        </div>
      </div>

      <button type="submit" class="btn btn--black btn--italic" style="margin-top:auto;">Continue</button>
    </form>
  </div>
</section>
@endsection

@push('scripts')
<script>
  const cardEl = document.getElementById('previewCard');
  const holderEl = cardEl.querySelector('[data-card-holder]');
  const networkEl = cardEl.querySelector('[data-card-network]');
  const inputEl = document.getElementById('cardHolderInput');
  const colorField = document.getElementById('selectedColor');
  const networkField = document.getElementById('selectedNetwork');

  inputEl.addEventListener('input', () => {
    holderEl.textContent = inputEl.value.toUpperCase();
  });

  document.querySelectorAll('.swatch-option').forEach((btn) => {
    btn.addEventListener('click', () => {
      document.querySelectorAll('.swatch-option').forEach((b) => b.classList.remove('is-selected'));
      btn.classList.add('is-selected');
      const color = btn.dataset.cardColor;
      const network = btn.dataset.network;
      colorField.value = color;
      networkField.value = network;
      cardEl.classList.toggle('v-card--black', color === 'black');
      cardEl.classList.toggle('v-card--gold', color === 'gold');
      networkEl.innerHTML = network === 'Visa'
        ? '<span class="visa-mark">VISA</span>'
        : '<span class="mc-circles" aria-label="Mastercard"><span></span><span></span></span>';
    });
  });
</script>
@endpush
