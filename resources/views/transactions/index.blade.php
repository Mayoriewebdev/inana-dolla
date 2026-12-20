@extends('layouts.app')
@section('title', 'Transactions — inana')

@section('content')
<section class="screen screen--blade screen--white-petals" aria-label="Transactions">
  <div class="screen-content transactions-body">
    <form method="GET" action="{{ route('transactions.index') }}" class="search-row">
      <a href="{{ route('dashboard') }}" class="icon-back-plain" aria-label="Back to home">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
          <line x1="19" y1="12" x2="5" y2="12"></line>
          <polyline points="12 19 5 12 12 5"></polyline>
        </svg>
      </a>
      <label class="search-box">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
          <circle cx="11" cy="11" r="7"></circle>
          <line x1="20" y1="20" x2="16.2" y2="16.2"></line>
        </svg>
        <input name="q" type="search" value="{{ $search }}" placeholder="Search transactions" autocomplete="off" />
      </label>
      <input type="hidden" name="filter" value="{{ $filter }}" />
    </form>

    <div class="tx-heading-row">
      <h2>Transactions <span style="font-size:11px;font-weight:700;color:#666;">(Demo)</span></h2>
      <div class="tx-filter-pills">
        <a href="{{ route('transactions.index', ['filter' => 'all', 'q' => $search]) }}" class="tx-filter-pill {{ $filter === 'all' ? 'is-active' : '' }}">All</a>
        <a href="{{ route('transactions.index', ['filter' => 'in', 'q' => $search]) }}" class="tx-filter-pill {{ $filter === 'in' ? 'is-active' : '' }}">In</a>
        <a href="{{ route('transactions.index', ['filter' => 'card', 'q' => $search]) }}" class="tx-filter-pill {{ $filter === 'card' ? 'is-active' : '' }}">Card</a>
      </div>
    </div>

    <div class="tx-list">
      @forelse($transactions as $tx)
        @include('partials.tx-row', ['tx' => $tx])
      @empty
        <div class="tx-empty">
          No demonstration transactions found{{ $search ? " for “{$search}”" : '' }}.
        </div>
      @endforelse
    </div>

    @if($transactions->hasPages())
      <div class="pagination-bar">
        @if($transactions->onFirstPage())
          <span style="opacity:0.4;">Prev</span>
        @else
          <a href="{{ $transactions->previousPageUrl() }}">Prev</a>
        @endif
        <span class="is-current">{{ $transactions->currentPage() }} / {{ $transactions->lastPage() }}</span>
        @if($transactions->hasMorePages())
          <a href="{{ $transactions->nextPageUrl() }}">Next</a>
        @else
          <span style="opacity:0.4;">Next</span>
        @endif
      </div>
    @endif
  </div>
</section>
@endsection

@section('bottom_nav')
  @include('partials.bottom-nav')
@endsection
