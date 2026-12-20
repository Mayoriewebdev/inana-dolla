@extends('layouts.admin')
@section('title', 'Admin Overview — Inana Dollar App')
@section('heading', 'Overview')

@section('content')
<div class="admin-stats-grid">
  <div class="admin-stat-card">
    <span>Registered Users</span>
    <strong>{{ number_format($metrics['users']) }}</strong>
  </div>
  <div class="admin-stat-card">
    <span>Verified Emails</span>
    <strong>{{ number_format($metrics['verified_users']) }}</strong>
  </div>
  <div class="admin-stat-card">
    <span>Demo Cards</span>
    <strong>{{ number_format($metrics['cards']) }}</strong>
  </div>
  <div class="admin-stat-card">
    <span>Demo Transactions</span>
    <strong>{{ number_format($metrics['transactions']) }}</strong>
  </div>
  <div class="admin-stat-card">
    <span>Pending Transfers</span>
    <strong>{{ number_format($metrics['pending_transfers']) }}</strong>
  </div>
  <div class="admin-stat-card">
    <span>Total Card USD (Demo)</span>
    <strong>${{ number_format($metrics['total_demo_card_usd'], 2) }}</strong>
  </div>
</div>

<div class="admin-panel">
  <h2>Recent Registered Users</h2>
  <div class="admin-table-wrap">
    <table class="admin-table">
      <thead>
        <tr>
          <th>Name</th>
          <th>Email</th>
          <th>Role</th>
          <th>Verified</th>
          <th>Status</th>
          <th>Joined</th>
        </tr>
      </thead>
      <tbody>
        @forelse($recentUsers as $u)
          <tr>
            <td>{{ $u->name }}</td>
            <td>{{ $u->email }}</td>
            <td><span class="demo-chip-sm">{{ strtoupper($u->role) }}</span></td>
            <td>
              @if($u->hasVerifiedEmail())
                <span class="status-pill status-pill--ok">Verified</span>
              @else
                <span class="status-pill status-pill--warn">Pending</span>
              @endif
            </td>
            <td>
              @if($u->is_active)
                <span class="status-pill status-pill--ok">Active</span>
              @else
                <span class="status-pill status-pill--bad">Suspended</span>
              @endif
            </td>
            <td>{{ $u->created_at->format('d M Y') }}</td>
          </tr>
        @empty
          <tr><td colspan="6">No users yet.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

<div class="admin-panel">
  <h2>Latest Demonstration Transactions</h2>
  <div class="admin-table-wrap">
    <table class="admin-table">
      <thead>
        <tr>
          <th>Reference</th>
          <th>User</th>
          <th>Title</th>
          <th>Amount</th>
          <th>Status</th>
          <th>Date</th>
        </tr>
      </thead>
      <tbody>
        @forelse($recentTransactions as $tx)
          <tr>
            <td>{{ $tx->reference }}</td>
            <td>{{ $tx->user?->email ?? 'N/A' }}</td>
            <td>{{ $tx->title }}</td>
            <td>{{ $tx->formattedAmount() }}</td>
            <td><span class="status-pill status-pill--ok">{{ $tx->status }}</span></td>
            <td>{{ $tx->created_at->format('d M Y, H:i') }}</td>
          </tr>
        @empty
          <tr><td colspan="6">No demonstration transactions yet.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
