/* ==========================================================================
   inana Client-Side State Store (localStorage optional persistence)
   ========================================================================== */

(function () {
  const STORAGE_KEY = 'inana_demo_state_v1';

  function createDefaultState() {
    const d = window.INANA_DATA;
    return {
      user: { ...d.demoUser },
      cards: d.seedCards.map((c) => ({ ...c })),
      activeCardId: d.seedCards[0].id,
      transactions: d.seedTransactions.map((t) => ({ ...t })),
      referral: { ...d.seedReferral },
      notifications: d.seedNotifications.map((n) => ({ ...n })),
      draftCard: {
        holderName: '',
        color: 'black',
        network: 'Mastercard',
        amountUsd: 4,
        mode: 'create' // 'create' | 'topup' | 'deposit'
      },
      pendingTransfer: {
        amountUsd: 4,
        amountNgn: 10575,
        creationFee: 3.0,
        fundingFee: 0.5,
        mode: 'create'
      },
      cardDetailsRevealed: false,
      txFilter: 'all',
      txSearch: ''
    };
  }

  function loadState() {
    try {
      const raw = window.localStorage.getItem(STORAGE_KEY);
      if (!raw) return createDefaultState();
      const parsed = JSON.parse(raw);
      return { ...createDefaultState(), ...parsed };
    } catch (_err) {
      return createDefaultState();
    }
  }

  const state = loadState();
  const listeners = new Set();

  function save() {
    try {
      window.localStorage.setItem(STORAGE_KEY, JSON.stringify(state));
    } catch (_err) {
      // Ignore storage quota / privacy mode errors
    }
  }

  function notify() {
    listeners.forEach((fn) => fn(state));
  }

  window.INANA_STATE = {
    get() {
      return state;
    },
    getActiveCard() {
      return state.cards.find((c) => c.id === state.activeCardId) || state.cards[0];
    },
    update(mutator) {
      mutator(state);
      save();
      notify();
    },
    reset() {
      const fresh = createDefaultState();
      Object.keys(state).forEach((k) => delete state[k]);
      Object.assign(state, fresh);
      save();
      notify();
    },
    subscribe(fn) {
      listeners.add(fn);
      return () => listeners.delete(fn);
    }
  };
})();
