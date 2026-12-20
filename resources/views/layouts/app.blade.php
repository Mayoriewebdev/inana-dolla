<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <meta name="theme-color" content="#000000" />
  <title>@yield('title', 'inana — Virtual Dollar Cards')</title>

  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,600;0,700;0,800;0,900;1,800;1,900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Sacramento&display=swap"
    rel="stylesheet"
  />

  <link rel="stylesheet" href="{{ asset('css/tokens.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/base.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/components.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/screens.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/laravel.css') }}" />
  @stack('styles')
</head>
<body>
  <div class="stage">
    <div class="desktop-brand-badge">
      <a href="{{ auth()->check() ? route('dashboard') : route('welcome') }}" class="brand-logo brand-logo--white">
        <img src="{{ asset('assets/inana-logo-black.png') }}" alt="inana" />
      </a>
      <span class="demo-pill">Demo Environment</span>
    </div>

    <div class="desktop-controls">
      @auth
        @if(auth()->user()->isAdmin())
          <a href="{{ route('admin.dashboard') }}" class="desktop-btn">Admin Console</a>
        @endif
        <a href="{{ route('profile.edit') }}" class="desktop-btn">Profile</a>
        <form action="{{ route('logout') }}" method="POST" style="display:inline;">
          @csrf
          <button type="submit" class="desktop-btn">Logout</button>
        </form>
      @else
        <a href="{{ route('login') }}" class="desktop-btn">Login</a>
        <a href="{{ route('register') }}" class="desktop-btn">Signup</a>
      @endauth
    </div>

    <main class="app-shell" aria-label="Inana Dollar App">
      <div class="app-viewport" style="display:flex;flex-direction:column;">
        @yield('content')
      </div>

      @hasSection('bottom_nav')
        @yield('bottom_nav')
      @endif

      <div class="modal-overlay" id="appModal" role="dialog" aria-modal="true">
        <div class="modal-sheet" id="appModalContent"></div>
      </div>

      <div class="toast" id="appToast" role="status" aria-live="polite">
        <span class="toast__dot"></span>
        <span id="appToastText">Done</span>
      </div>
    </main>
  </div>

  <script>
    window.INANA_APP = {
      showToast(message, duration = 2400) {
        const el = document.getElementById('appToast');
        const txt = document.getElementById('appToastText');
        if (!el || !txt) return;
        txt.textContent = message;
        el.classList.add('is-visible');
        clearTimeout(window.__inanaToastTimer);
        window.__inanaToastTimer = setTimeout(() => el.classList.remove('is-visible'), duration);
      },
      copyText(value, label = 'Copied to clipboard') {
        if (navigator.clipboard && window.isSecureContext) {
          navigator.clipboard.writeText(value).then(() => this.showToast(label)).catch(() => this.fallbackCopy(value, label));
        } else {
          this.fallbackCopy(value, label);
        }
      },
      fallbackCopy(value, label) {
        const ta = document.createElement('textarea');
        ta.value = value;
        ta.style.position = 'fixed';
        ta.style.left = '-9999px';
        document.body.appendChild(ta);
        ta.select();
        try {
          document.execCommand('copy');
          this.showToast(label);
        } catch (_e) {
          this.showToast('Copy unavailable');
        }
        document.body.removeChild(ta);
      },
      openModal(html, centered = false) {
        const overlay = document.getElementById('appModal');
        const content = document.getElementById('appModalContent');
        if (!overlay || !content) return;
        content.className = centered ? 'modal-sheet modal-sheet--center' : 'modal-sheet';
        content.innerHTML = (centered ? '' : '<div class="modal-handle"></div>') + html;
        overlay.classList.add('is-open');
      },
      closeModal() {
        const overlay = document.getElementById('appModal');
        if (overlay) overlay.classList.remove('is-open');
      }
    };

    document.addEventListener('click', (e) => {
      const copyBtn = e.target.closest('[data-copy-val]');
      if (copyBtn) {
        window.INANA_APP.copyText(copyBtn.dataset.copyVal, copyBtn.dataset.copyMsg || 'Copied!');
        return;
      }
      if (e.target.closest('[data-close-modal]') || e.target.id === 'appModal') {
        window.INANA_APP.closeModal();
        return;
      }
      const pwdToggle = e.target.closest('.password-toggle');
      if (pwdToggle) {
        const inp = document.getElementById(pwdToggle.dataset.target);
        if (inp) inp.type = inp.type === 'password' ? 'text' : 'password';
      }
    });

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') window.INANA_APP.closeModal();
    });
  </script>
  @if(session('status'))
    <script>
      document.addEventListener('DOMContentLoaded', () => {
        window.INANA_APP.showToast(@json(session('status')), 3200);
      });
    </script>
  @endif
  @stack('scripts')
</body>
</html>
