@extends('layouts.app')
@section('title', 'inana — Virtual Dollar Cards')

@section('content')
<a href="{{ route('onboarding') }}" class="screen screen--blade screen--white-petals splash-screen" style="text-decoration:none;">
  <div class="splash-logo-wrap">
    <img src="{{ asset('assets/inana-logo-black.png') }}" alt="inana logo" />
  </div>
  <div class="splash-progress" aria-hidden="true">
    <div class="splash-progress__bar"></div>
  </div>
  <span class="splash-hint">Tap anywhere to continue</span>
</a>
@endsection

@push('scripts')
<script>
  setTimeout(() => {
    window.location.href = @json(route('onboarding'));
  }, 2200);
</script>
@endpush
