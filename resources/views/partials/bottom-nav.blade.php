<nav class="bottom-nav" aria-label="Main navigation">
  <a href="{{ route('dashboard') }}" class="bottom-nav__item {{ request()->routeIs('dashboard', 'transactions.*') ? 'is-active' : '' }}">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
      <path d="M3 10.5L12 3l9 7.5V20a1 1 0 0 1-1 1h-5.5v-6.5h-5V21H4a1 1 0 0 1-1-1v-9.5Z"/>
    </svg>
    <span>Home</span>
  </a>

  <a href="{{ route('cards.index') }}" class="bottom-nav__item {{ request()->routeIs('cards.*') ? 'is-active' : '' }}">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
      <rect x="2" y="5" width="20" height="14" rx="2.5"></rect>
      <line x1="2" y1="10" x2="22" y2="10"></line>
      <circle cx="7" cy="14.5" r="0.9" fill="currentColor"></circle>
    </svg>
    <span>Cards</span>
  </a>

  <a href="{{ route('referral.index') }}" class="bottom-nav__item {{ request()->routeIs('referral.*') ? 'is-active' : '' }}">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
      <circle cx="9.5" cy="8.5" r="3.5"></circle>
      <path d="M3 19.5c0-3.3 2.9-5.5 6.5-5.5s6.5 2.2 6.5 5.5"></path>
      <line x1="19" y1="8" x2="19" y2="14"></line>
      <line x1="16" y1="11" x2="22" y2="11"></line>
    </svg>
    <span>Referral</span>
  </a>

  <a href="{{ route('profile.edit') }}" class="bottom-nav__item {{ request()->routeIs('profile.*') ? 'is-active' : '' }}">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
      <circle cx="12" cy="8" r="4"></circle>
      <path d="M4 20c0-3.8 3.6-6.5 8-6.5s8 2.7 8 6.5"></path>
    </svg>
    <span>Profile</span>
  </a>
</nav>
