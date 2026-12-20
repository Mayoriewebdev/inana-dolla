@extends('layouts.app')
@section('title', 'Profile & Settings — inana')

@section('content')
<section class="screen screen--blade screen--white-petals" aria-label="User Profile">
  <div class="screen-content" style="padding:30px 22px 24px;gap:16px;">
    <div style="display:flex;align-items:center;justify-content:space-between;">
      <h1 style="font-family:var(--font-display);font-size:24px;font-weight:900;color:#000;">Profile</h1>
      @if($user->hasVerifiedEmail())
        <span class="status-pill status-pill--ok">✓ Verified</span>
      @else
        <span class="status-pill status-pill--warn">Unverified</span>
      @endif
    </div>

    @include('partials.flash')

    <div class="profile-card">
      <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;">
        <div>
          <div style="font-family:var(--font-display);font-size:17px;font-weight:900;color:#000;">{{ $user->name }}</div>
          <div style="font-size:12.5px;color:#555;">{{ $user->email }}</div>
        </div>
        <span class="demo-chip-sm demo-chip-sm--light">{{ ucfirst($user->role) }}</span>
      </div>
      <div style="display:flex;justify-content:space-between;font-size:12px;color:#555;padding-top:8px;border-top:1px solid #ececec;">
        <span>Referral Code: <strong>{{ $user->referral_code }}</strong></span>
        <span>Demo Bal: <strong>${{ number_format((float) $user->demo_balance_usd, 2) }}</strong></span>
      </div>
    </div>

    <form method="POST" action="{{ route('profile.update') }}" class="profile-card">
      @csrf
      @method('PUT')
      <div class="profile-card__title">Account Details</div>

      <div class="form-group">
        <label class="form-label" for="profileName">Full Name</label>
        <input class="input-pill-outline" id="profileName" name="name" type="text" value="{{ old('name', $user->name) }}" required />
      </div>

      <div class="form-group">
        <label class="form-label" for="profilePhone">Phone (Optional)</label>
        <input class="input-pill-outline" id="profilePhone" name="phone" type="text" value="{{ old('phone', $user->phone) }}" placeholder="+234 800 000 0000" />
      </div>

      <button type="submit" class="btn btn--black btn--pill" style="min-height:46px;font-size:14px;">Save Profile</button>
    </form>

    <form method="POST" action="{{ route('profile.password') }}" class="profile-card">
      @csrf
      @method('PUT')
      <div class="profile-card__title">Change Password</div>

      <div class="form-group">
        <label class="form-label" for="currentPassword">Current Password</label>
        <input class="input-pill-outline" id="currentPassword" name="current_password" type="password" required />
      </div>

      <div class="form-group">
        <label class="form-label" for="newProfilePassword">New Password</label>
        <input class="input-pill-outline" id="newProfilePassword" name="password" type="password" required />
      </div>

      <div class="form-group">
        <label class="form-label" for="confirmProfilePassword">Confirm New Password</label>
        <input class="input-pill-outline" id="confirmProfilePassword" name="password_confirmation" type="password" required />
      </div>

      <button type="submit" class="btn btn--yellow btn--pill" style="min-height:46px;font-size:14px;">Update Password</button>
    </form>

    @if($user->isAdmin())
      <a href="{{ route('admin.dashboard') }}" class="btn btn--purple btn--pill" style="min-height:46px;font-size:14px;">Open Admin Console</a>
    @endif

    <form method="POST" action="{{ route('logout') }}">
      @csrf
      <button type="submit" class="btn btn--outline-dark btn--pill" style="min-height:46px;font-size:14px;">Sign Out</button>
    </form>
  </div>
</section>
@endsection

@section('bottom_nav')
  @include('partials.bottom-nav')
@endsection
