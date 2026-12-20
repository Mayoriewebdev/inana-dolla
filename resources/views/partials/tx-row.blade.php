<a href="{{ route('transactions.show', $tx) }}" class="tx-row">
  <div class="tx-row__icon-col">
    @if($tx->isIncoming())
      <svg class="tx-row__arrow tx-row__arrow--in" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><line x1="17" y1="7" x2="7" y2="17"/><polyline points="17 17 7 17 7 7"/></svg>
    @else
      <svg class="tx-row__arrow tx-row__arrow--out" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg>
    @endif
    @include('partials.flag', ['code' => $tx->flag, 'size' => 'sm'])
  </div>
  <div class="tx-row__info">
    <span class="tx-row__title">{{ $tx->title }}</span>
    <span class="tx-row__subtitle">{{ $tx->subtitle }}</span>
  </div>
  <div class="tx-row__right">
    <span class="tx-row__amount">{{ $tx->formattedAmount() }}</span>
    @if($tx->status)
      <span class="tx-row__status">{{ $tx->status }}</span>
    @endif
  </div>
</a>
