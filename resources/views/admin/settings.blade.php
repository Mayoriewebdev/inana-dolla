@extends('layouts.admin')
@section('title', 'Application Settings — Inana Admin')
@section('heading', 'Application Settings')

@section('content')
<div class="admin-panel">
  <h2>Demo Rates, Fees &amp; Checkout Details</h2>
  <form method="POST" action="{{ route('admin.settings.update') }}" style="display:flex;flex-direction:column;gap:18px;">
    @csrf
    @method('PUT')

    <div class="admin-setting-grid">
      @foreach($settings as $setting)
        <div class="form-group">
          <label class="form-label" for="setting_{{ $setting->key }}" style="color:#d4d4d4;padding-left:2px;">{{ $setting->label }}</label>
          <input
            class="input-dark"
            style="border-radius:12px;height:46px;"
            id="setting_{{ $setting->key }}"
            name="{{ $setting->key }}"
            type="text"
            value="{{ old($setting->key, $setting->value) }}"
            required
          />
        </div>
      @endforeach
    </div>

    <div style="display:flex;justify-content:flex-end;">
      <button type="submit" class="btn btn--yellow btn--pill" style="width:auto;min-width:200px;">Save Settings</button>
    </div>
  </form>
</div>
@endsection
