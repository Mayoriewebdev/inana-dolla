@extends('layouts.admin')
@section('title', 'Manage Users — Inana Admin')
@section('heading', 'Registered Users')

@section('content')
<div class="admin-panel">
  <form method="GET" action="{{ route('admin.users') }}" class="admin-search-form">
    <input type="search" name="q" value="{{ $search }}" placeholder="Search by name, email, or referral code..." />
    <button type="submit" class="btn btn--yellow btn--sm" style="width:auto;">Search</button>
  </form>

  <div class="admin-table-wrap">
    <table class="admin-table">
      <thead>
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>Email</th>
          <th>Role</th>
          <th>Cards</th>
          <th>Txns</th>
          <th>Demo Bal</th>
          <th>Verified</th>
          <th>Status</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        @forelse($users as $u)
          <tr>
            <td>#{{ $u->id }}</td>
            <td>{{ $u->name }}</td>
            <td>{{ $u->email }}</td>
            <td><span class="demo-chip-sm">{{ strtoupper($u->role) }}</span></td>
            <td>{{ $u->virtual_cards_count }}</td>
            <td>{{ $u->demo_transactions_count }}</td>
            <td>${{ number_format((float) $u->demo_balance_usd, 2) }}</td>
            <td>
              @if($u->hasVerifiedEmail())
                <span class="status-pill status-pill--ok">Yes</span>
              @else
                <span class="status-pill status-pill--warn">No</span>
              @endif
            </td>
            <td>
              @if($u->is_active)
                <span class="status-pill status-pill--ok">Active</span>
              @else
                <span class="status-pill status-pill--bad">Suspended</span>
              @endif
            </td>
            <td>
              @if($u->id !== auth()->id())
                <form method="POST" action="{{ route('admin.users.toggle', $u) }}">
                  @csrf
                  <button type="submit" class="btn btn--sm {{ $u->is_active ? 'btn--outline-dark' : 'btn--yellow' }}" style="{{ $u->is_active ? 'color:#fff;border-color:#555;' : '' }}">
                    {{ $u->is_active ? 'Suspend' : 'Activate' }}
                  </button>
                </form>
              @else
                <span style="font-size:11px;color:#888;">Current Admin</span>
              @endif
            </td>
          </tr>
        @empty
          <tr><td colspan="10">No users found.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  @if($users->hasPages())
    <div class="pagination-bar">
      @if($users->previousPageUrl()) <a href="{{ $users->previousPageUrl() }}" style="color:#fff;border-color:#444;">Prev</a> @endif
      <span class="is-current" style="background:var(--color-yellow);color:#000;border-color:var(--color-yellow);">{{ $users->currentPage() }} / {{ $users->lastPage() }}</span>
      @if($users->nextPageUrl()) <a href="{{ $users->nextPageUrl() }}" style="color:#fff;border-color:#444;">Next</a> @endif
    </div>
  @endif
</div>
@endsection
