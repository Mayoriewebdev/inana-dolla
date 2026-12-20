@extends('layouts.admin')
@section('title', 'Demo Transactions — Inana Admin')
@section('heading', 'Demonstration Transactions')

@section('content')
<div class="admin-panel">
  <form method="GET" action="{{ route('admin.transactions') }}" class="admin-search-form">
    <input type="search" name="q" value="{{ $search }}" placeholder="Search by reference, title, or user email..." />
    <button type="submit" class="btn btn--yellow btn--sm" style="width:auto;">Search</button>
  </form>

  <div class="admin-table-wrap">
    <table class="admin-table">
      <thead>
        <tr>
          <th>Reference</th>
          <th>User</th>
          <th>Type</th>
          <th>Title</th>
          <th>Amount</th>
          <th>Fee</th>
          <th>Status</th>
          <th>Created</th>
        </tr>
      </thead>
      <tbody>
        @forelse($transactions as $tx)
          <tr>
            <td>{{ $tx->reference }}</td>
            <td>{{ $tx->user?->email ?? 'Deleted User' }}</td>
            <td>{{ $tx->type }}</td>
            <td>{{ $tx->title }}</td>
            <td>{{ $tx->formattedAmount() }}</td>
            <td>{{ $tx->formattedFee() }}</td>
            <td><span class="status-pill status-pill--ok">{{ $tx->status }}</span></td>
            <td>{{ $tx->created_at->format('d M Y, H:i') }}</td>
          </tr>
        @empty
          <tr><td colspan="8">No demonstration transactions found.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  @if($transactions->hasPages())
    <div class="pagination-bar">
      @if($transactions->previousPageUrl()) <a href="{{ $transactions->previousPageUrl() }}" style="color:#fff;border-color:#444;">Prev</a> @endif
      <span class="is-current" style="background:var(--color-yellow);color:#000;border-color:var(--color-yellow);">{{ $transactions->currentPage() }} / {{ $transactions->lastPage() }}</span>
      @if($transactions->nextPageUrl()) <a href="{{ $transactions->nextPageUrl() }}" style="color:#fff;border-color:#444;">Next</a> @endif
    </div>
  @endif
</div>
@endsection
