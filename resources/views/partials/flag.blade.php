@php $fSize = $size ?? 'sm'; @endphp
<span class="flag-icon flag-icon--{{ $fSize }}" aria-hidden="true">
  @if(($code ?? 'ng') === 'ng')
    <svg viewBox="0 0 24 24">
      <rect width="8" height="24" x="0" y="0" fill="#008753"/>
      <rect width="8" height="24" x="8" y="0" fill="#FFFFFF"/>
      <rect width="8" height="24" x="16" y="0" fill="#008753"/>
    </svg>
  @else
    <svg viewBox="0 0 24 24">
      <rect width="24" height="24" fill="#FFFFFF"/>
      <rect width="24" height="3" y="0" fill="#B22234"/>
      <rect width="24" height="3" y="6" fill="#B22234"/>
      <rect width="24" height="3" y="12" fill="#B22234"/>
      <rect width="24" height="3" y="18" fill="#B22234"/>
      <rect width="11" height="12" fill="#3C3B6E"/>
      <circle cx="3" cy="3" r="0.9" fill="#FFF"/>
      <circle cx="7" cy="3" r="0.9" fill="#FFF"/>
      <circle cx="5" cy="6" r="0.9" fill="#FFF"/>
      <circle cx="3" cy="9" r="0.9" fill="#FFF"/>
      <circle cx="7" cy="9" r="0.9" fill="#FFF"/>
    </svg>
  @endif
</span>
