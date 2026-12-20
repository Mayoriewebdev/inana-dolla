/* ==========================================================================
   inana Client-Side Screen Router
   ========================================================================== */

(function () {
  const NAV_SCREENS = new Set(['home', 'cards', 'referral', 'transactions']);
  const NAV_ACTIVE_MAP = {
    home: 'home',
    cards: 'cards',
    referral: 'referral',
    transactions: 'home'
  };

  let currentScreen = 'splash';
  const historyStack = [];
  const onEnterHandlers = {};

  function updateBottomNav(screenId) {
    const nav = document.getElementById('bottomNav');
    if (!nav) return;
    if (NAV_SCREENS.has(screenId)) {
      nav.classList.remove('is-hidden');
      const targetTab = NAV_ACTIVE_MAP[screenId] || 'home';
      nav.querySelectorAll('.bottom-nav__item').forEach((btn) => {
        btn.classList.toggle('is-active', btn.dataset.nav === targetTab);
      });
    } else {
      nav.classList.add('is-hidden');
    }
  }

  function updateDrawerActive(screenId) {
    document.querySelectorAll('.screen-drawer__item').forEach((item) => {
      item.classList.toggle('is-current', item.dataset.jump === screenId);
    });
  }

  function navigate(screenId, options = {}) {
    const target = document.getElementById(`screen-${screenId}`);
    if (!target || screenId === currentScreen) {
      if (target && options.forceCallback && onEnterHandlers[screenId]) {
        onEnterHandlers[screenId]();
      }
      return;
    }

    const prev = document.getElementById(`screen-${currentScreen}`);
    if (prev) {
      prev.classList.remove('is-active');
      prev.classList.add('is-leaving');
      window.setTimeout(() => prev.classList.remove('is-leaving'), 300);
    }

    if (!options.replace && currentScreen) {
      historyStack.push(currentScreen);
      if (historyStack.length > 24) historyStack.shift();
    }

    currentScreen = screenId;
    target.scrollTop = 0;
    target.classList.add('is-active');

    updateBottomNav(screenId);
    updateDrawerActive(screenId);

    if (window.location.hash !== `#${screenId}`) {
      try {
        window.history.replaceState(null, '', `#${screenId}`);
      } catch (_e) {
        // Ignore on restricted file:// contexts
      }
    }

    if (onEnterHandlers[screenId]) {
      onEnterHandlers[screenId]();
    }
  }

  function back(fallback = 'home') {
    const prev = historyStack.pop();
    if (prev && document.getElementById(`screen-${prev}`)) {
      navigate(prev, { replace: true });
    } else {
      navigate(fallback, { replace: true });
    }
  }

  window.INANA_ROUTER = {
    getCurrent() {
      return currentScreen;
    },
    navigate,
    back,
    onEnter(screenId, fn) {
      onEnterHandlers[screenId] = fn;
    },
    init(initialScreen) {
      const hash = window.location.hash.replace('#', '');
      const start = hash && document.getElementById(`screen-${hash}`) ? hash : initialScreen;
      document.querySelectorAll('.screen').forEach((el) => el.classList.remove('is-active'));
      const firstEl = document.getElementById(`screen-${start}`);
      if (firstEl) firstEl.classList.add('is-active');
      currentScreen = start;
      updateBottomNav(start);
      updateDrawerActive(start);
      if (onEnterHandlers[start]) onEnterHandlers[start]();
    }
  };
})();
