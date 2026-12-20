@extends('layouts.app')
@section('title', 'Transaction Receipt — inana')

@section('content')
<section class="screen screen--blade screen--white-petals" aria-label="Transaction Receipt">
  <div class="screen-content auth-light-body">
    <div class="top-nav-row" style="padding:0 0 18px;">
      <a href="{{ route('transactions.index') }}" class="icon-back-plain" aria-label="Back to transactions">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
          <line x1="19" y1="12" x2="5" y2="12"></line>
          <polyline points="12 19 5 12 12 5"></polyline>
        </svg>
      </a>
      <h1 class="top-nav-row__title">Receipt</h1>
      <span class="demo-chip-sm demo-chip-sm--light">Demo</span>
    </div>

    <div style="text-align:center;margin:18px 0 26px;">
      <div style="font-family:var(--font-display);font-size:32px;font-weight:900;color:#000;">{{ $transaction->formattedAmount() }}</div>
      <div style="font-size:13.5px;font-weight:700;color:var(--color-green-success);margin-top:4px;">{{ $transaction->status }}</div>
    </div>

    <div class="detail-kv-list">
      <div class="detail-kv-row">
        <span class="detail-kv-row__label">Description</span>
        <span class="detail-kv-row__value">{{ $transaction->title }}</span>
      </div>
      <div class="detail-kv-row">
        <span class="detail-kv-row__label">Category</span>
        <span class="detail-kv-row__value">{{ $transaction->subtitle }}</span>
      </div>
      <div class="detail-kv-row">
        <span class="detail-kv-row__label">Date &amp; Time</span>
        <span class="detail-kv-row__value">{{ $transaction->created_at->format('d M Y, h:i A') }}</span>
      </div>
      <div class="detail-kv-row">
        <span class="detail-kv-row__label">Fee</span>
        <span class="detail-kv-row__value">{{ $transaction->formattedFee() }}</span>
      </div>
      <div class="detail-kv-row">
        <span class="detail-kv-row__label">Reference</span>
        <span class="detail-kv-row__value">
          <span style="font-size:11.5px;">{{ $transaction->reference }}</span>
          <button type="button" class="copy-chip" data-copy-val="{{ $transaction->reference }}" data-copy-msg="Reference copied!">Copy</button>
        </span>
      </div>
    </div>

    <div class="auth-bottom-action">
      <button type="button" class="btn btn--yellow btn--pill" data-copy-val="Inana Demo Receipt | {{ $transaction->title }} | {{ $transaction->formattedAmount() }} | Ref: {{ $transaction->reference }} | {{ $transaction->status }}" data-copy-msg="Receipt summary copied!">
        Copy Receipt Summary
      </button>
      <p class="demo-note" style="width:100%;margin-top:10px;">Demonstration record only — not a real bank receipt.</p>
    </div>
  </div>
</section>
@endsection
