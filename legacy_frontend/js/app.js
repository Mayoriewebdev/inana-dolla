/* ==========================================================================
   inana Main Application Controller — 100% Frontend Vanilla JS
   ========================================================================== */

(function () {
  const { INANA_DATA: DATA, INANA_STATE: STORE, INANA_ROUTER: ROUTER, INANA_UI: UI } = window;
  let splashTimer = null;
  let chatHistory = [
    {
      from: 'bot',
      text: 'Hi! I’m the inana Demo Assistant. Ask me about virtual Dollar Cards, funding rates, referrals, or card freezing.'
    }
  ];

  /* ------------------------------------------------------------------------
     Render Helpers (Synced with State)
     ------------------------------------------------------------------------ */
  function renderHomeTransactions() {
    const container = document.getElementById('homeTxList');
    if (!container) return;
    const txs = STORE.get().transactions.slice(0, 2);
    container.innerHTML = txs.map((t) => UI.renderTransactionRow(t, false)).join('');
  }

  function renderAllTransactions() {
    const container = document.getElementById('allTxList');
    if (!container) return;
    const state = STORE.get();
    const q = state.txSearch.trim().toLowerCase();
    const filter = state.txFilter;

    const filtered = state.transactions.filter((tx) => {
      const matchesFilter =
        filter === 'all' ||
        (filter === 'received' && tx.type === 'received') ||
        (filter === 'card' && (tx.type === 'card_payment' || tx.type === 'swap' || tx.type === 'withdrawal'));
      const matchesSearch =
        !q ||
        tx.title.toLowerCase().includes(q) ||
        tx.subtitle.toLowerCase().includes(q) ||
        tx.amountDisplay.toLowerCase().includes(q) ||
        (tx.reference && tx.reference.toLowerCase().includes(q));
      return matchesFilter && matchesSearch;
    });

    if (filtered.length === 0) {
      container.innerHTML = `<div class="tx-empty">No transactions match “${UI.escapeHtml(q)}”.</div>`;
      return;
    }

    container.innerHTML = filtered.map((t) => UI.renderTransactionRow(t, true)).join('');
  }

  function renderCustomizeCardPreview() {
    const slot = document.getElementById('customizeCardPreview');
    if (!slot) return;
    const { draftCard } = STORE.get();
    slot.innerHTML = UI.renderVirtualCard({
      color: draftCard.color,
      network: draftCard.network,
      holderName: draftCard.holderName,
      expiry: '06/29'
    });
    document.querySelectorAll('.swatch-option').forEach((btn) => {
      btn.classList.toggle('is-selected', btn.dataset.cardColor === draftCard.color);
    });
  }

  function calculateFunding(amountUsd, mode) {
    const amt = Math.max(0, Number(amountUsd) || 0);
    const creationFee = mode === 'create' ? DATA.config.cardCreationFee : 0;
    const fundingFee = DATA.config.fundingFee;
    const rate = DATA.config.exchangeRate;
    const totalUsd = amt + creationFee + fundingFee;
    const totalNgn = Math.round(totalUsd * rate);
    return { amt, creationFee, fundingFee, rate, totalUsd, totalNgn };
  }

  function renderFundScreen() {
    const state = STORE.get();
    const { draftCard } = state;
    const cardSlot = document.getElementById('fundCardPreview');
    const titleEl = document.getElementById('fundScreenTitle');
    const amountInput = document.getElementById('fundAmountInput');
    const creationFeeRow = document.getElementById('creationFeeRow');
    const creationFeeVal = document.getElementById('fundCreationFeeVal');
    const fundingFeeVal = document.getElementById('fundFundingFeeVal');
    const rateVal = document.getElementById('fundRateVal');
    const ngnOutput = document.getElementById('fundNgnAmount');

    if (titleEl) {
      titleEl.textContent =
        draftCard.mode === 'topup'
          ? 'Topup My Card'
          : draftCard.mode === 'deposit'
          ? 'Deposit Funds'
          : 'Create My Card';
    }

    if (cardSlot) {
      const displayCard =
        draftCard.mode === 'topup'
          ? STORE.getActiveCard()
          : {
              color: draftCard.color,
              network: draftCard.network,
              holderName: draftCard.holderName,
              expiry: '06/29'
            };
      cardSlot.innerHTML = UI.renderVirtualCard(displayCard);
    }

    if (amountInput && document.activeElement !== amountInput) {
      amountInput.value = draftCard.amountUsd;
    }

    const calc = calculateFunding(draftCard.amountUsd, draftCard.mode);
    if (creationFeeRow) {
      creationFeeRow.style.display = draftCard.mode === 'create' ? 'flex' : 'none';
    }
    if (creationFeeVal) creationFeeVal.textContent = `$${calc.creationFee.toFixed(2)}`;
    if (fundingFeeVal) fundingFeeVal.textContent = `$${calc.fundingFee.toFixed(1)}`;
    if (rateVal) rateVal.textContent = `$1 = ₦${UI.formatNumber(calc.rate)}`;
    if (ngnOutput) ngnOutput.textContent = UI.formatNumber(calc.totalNgn);
  }

  function renderTransferScreen() {
    const { pendingTransfer } = STORE.get();
    const holderEl = document.getElementById('transferHolderVal');
    const numEl = document.getElementById('transferAccountVal');
    const amtEl = document.getElementById('transferAmountVal');
    const copyAmtBtn = document.getElementById('copyTransferAmtBtn');
    if (holderEl) holderEl.textContent = DATA.config.bankAccount.holder;
    if (numEl) numEl.textContent = DATA.config.bankAccount.number;
    if (amtEl) amtEl.textContent = UI.formatNumber(pendingTransfer.amountNgn);
    if (copyAmtBtn) copyAmtBtn.dataset.copyVal = String(pendingTransfer.amountNgn);
  }

  function renderCardsScreen() {
    const state = STORE.get();
    const card = STORE.getActiveCard();
    const slot = document.getElementById('activeCardPreview');
    const cap = document.getElementById('activeCardCaption');
    const freezeBtn = document.getElementById('freezeCardBtn');
    const freezeLabel = document.getElementById('freezeCardLabel');
    const switcherBtn = document.getElementById('switchCardBtn');

    if (slot) {
      slot.innerHTML = UI.renderVirtualCard({
        color: card.color,
        network: card.network,
        balance: card.balance,
        holderName: card.holderName,
        expiry: card.expiry,
        frozen: card.frozen
      });
    }
    if (cap) cap.textContent = `Digital Card ••••• ${card.last4}`;
    if (freezeBtn) freezeBtn.classList.toggle('is-frozen-active', card.frozen);
    if (freezeLabel) freezeLabel.textContent = card.frozen ? 'Unfreeze Card' : 'Freeze Card';
    if (switcherBtn) {
      switcherBtn.style.display = state.cards.length > 1 ? 'inline-flex' : 'none';
      const idx = state.cards.findIndex((c) => c.id === card.id) + 1;
      switcherBtn.textContent = `Card ${idx}/${state.cards.length} ↻`;
    }
  }

  function renderReferralScreen() {
    const { referral } = STORE.get();
    const earnEl = document.getElementById('refEarningsVal');
    const countEl = document.getElementById('refCountVal');
    const withdrawnEl = document.getElementById('refWithdrawnVal');
    const linkEl = document.getElementById('refLinkText');
    if (earnEl) earnEl.textContent = `$${referral.totalEarnings}`;
    if (countEl) countEl.textContent = `${referral.referrals}`;
    if (withdrawnEl) withdrawnEl.textContent = `$${referral.totalWithdrawn}`;
    if (linkEl) linkEl.textContent = DATA.config.referralLink;
  }

  function renderNotificationDot() {
    const dot = document.getElementById('homeNotifDot');
    if (!dot) return;
    const hasUnread = STORE.get().notifications.some((n) => n.unread);
    dot.style.display = hasUnread ? 'block' : 'none';
  }

  function renderAllDynamic() {
    renderHomeTransactions();
    renderAllTransactions();
    renderCustomizeCardPreview();
    renderFundScreen();
    renderTransferScreen();
    renderCardsScreen();
    renderReferralScreen();
    renderNotificationDot();
  }

  /* ------------------------------------------------------------------------
     Inject Decorative Dark Petal Layers & Screen Jump Drawer
     ------------------------------------------------------------------------ */
  function hydrateStaticDecorations() {
    const petalsMarkup = UI.generateDarkPetalsSvg();
    document.querySelectorAll('.dark-petal-layer').forEach((el) => {
      el.innerHTML = petalsMarkup;
    });

    const dollarDarkSlot = document.getElementById('dollarIntroDarkCard');
    const dollarGoldSlot = document.getElementById('dollarIntroGoldCard');
    if (dollarDarkSlot) {
      dollarDarkSlot.innerHTML = UI.renderVirtualCard({
        color: 'black',
        network: 'Mastercard',
        expiry: '06/29'
      });
    }
    if (dollarGoldSlot) {
      dollarGoldSlot.innerHTML = UI.renderVirtualCard({
        color: 'gold',
        network: 'Mastercard',
        expiry: '06/29'
      });
    }

    buildScreenDrawer();
  }

  function buildScreenDrawer() {
    const container = document.getElementById('screenDrawerList');
    if (!container) return;
    const groups = {};
    DATA.screensMeta.forEach((s) => {
      if (!groups[s.group]) groups[s.group] = [];
      groups[s.group].push(s);
    });

    let html = '';
    Object.keys(groups).forEach((groupName) => {
      html += `<div class="screen-drawer__group"><div class="screen-drawer__group-label">${groupName}</div>`;
      groups[groupName].forEach((s) => {
        html += `<button type="button" class="screen-drawer__item" data-jump="${s.id}"><span>${s.label}</span><span class="num">${s.num}</span></button>`;
      });
      html += `</div>`;
    });
    container.innerHTML = html;

    container.querySelectorAll('.screen-drawer__item').forEach((btn) => {
      btn.addEventListener('click', () => {
        toggleScreenDrawer(false);
        clearSplashTimer();
        ROUTER.navigate(btn.dataset.jump);
      });
    });
  }

  function toggleScreenDrawer(open) {
    const backdrop = document.getElementById('screenDrawerBackdrop');
    const drawer = document.getElementById('screenDrawer');
    if (!backdrop || !drawer) return;
    backdrop.classList.toggle('is-open', open);
    drawer.classList.toggle('is-open', open);
  }

  function clearSplashTimer() {
    if (splashTimer) {
      window.clearTimeout(splashTimer);
      splashTimer = null;
    }
  }

  /* ------------------------------------------------------------------------
     Modals: Card Details, Tx Receipt, Notifications, Support Chat, Payout, Terms
     ------------------------------------------------------------------------ */
  function openCardDetailsModal() {
    const card = STORE.getActiveCard();
    const revealed = STORE.get().cardDetailsRevealed;
    const maskedNum = `•••• •••• •••• ${card.last4}`;

    UI.openModal(`
      <div class="modal-header">
        <h3 class="modal-title">Card Details</h3>
        <button type="button" class="modal-close" data-close-modal aria-label="Close">✕</button>
      </div>
      <div class="detail-kv-list">
        <div class="detail-kv-row">
          <span class="detail-kv-row__label">Cardholder</span>
          <span class="detail-kv-row__value">${UI.escapeHtml(card.holderName)}</span>
        </div>
        <div class="detail-kv-row">
          <span class="detail-kv-row__label">Card Number</span>
          <span class="detail-kv-row__value">
            <span>${revealed ? card.fullNumber : maskedNum}</span>
            <button type="button" class="copy-chip" data-copy-val="${card.fullNumber.replace(/\s+/g, '')}">Copy</button>
          </span>
        </div>
        <div class="detail-kv-row">
          <span class="detail-kv-row__label">Expiry Date</span>
          <span class="detail-kv-row__value">
            <span>${card.expiry}</span>
            <button type="button" class="copy-chip" data-copy-val="${card.expiry}">Copy</button>
          </span>
        </div>
        <div class="detail-kv-row">
          <span class="detail-kv-row__label">CVV</span>
          <span class="detail-kv-row__value">
            <span>${revealed ? card.cvv : '•••'}</span>
            <button type="button" class="copy-chip" data-copy-val="${card.cvv}">Copy</button>
          </span>
        </div>
        <div class="detail-kv-row">
          <span class="detail-kv-row__label">Billing Address</span>
          <span class="detail-kv-row__value" style="max-width:64%;font-size:11.5px;">${UI.escapeHtml(card.billingAddress)}</span>
        </div>
      </div>
      <button type="button" class="btn btn--black btn--pill" id="toggleRevealCardBtn">
        ${revealed ? 'Hide Sensitive Details' : 'Reveal Card Number & CVV'}
      </button>
      <p class="demo-note" style="width:100%;margin-top:10px;">Demo virtual card details — do not use for real payments.</p>
    `);

    const toggleBtn = document.getElementById('toggleRevealCardBtn');
    if (toggleBtn) {
      toggleBtn.addEventListener('click', () => {
        STORE.update((s) => {
          s.cardDetailsRevealed = !s.cardDetailsRevealed;
        });
        openCardDetailsModal();
      });
    }
  }

  function openTransactionReceipt(txId) {
    const tx = STORE.get().transactions.find((t) => t.id === txId);
    if (!tx) return;
    UI.openModal(`
      <div class="modal-header">
        <h3 class="modal-title">Transaction Receipt</h3>
        <button type="button" class="modal-close" data-close-modal aria-label="Close">✕</button>
      </div>
      <div style="text-align:center;margin-bottom:16px;">
        <div style="font-family:var(--font-display);font-size:28px;font-weight:900;color:#000;">${UI.escapeHtml(tx.amountDisplay)}</div>
        <div style="font-size:13px;font-weight:700;color:var(--color-green-success);margin-top:2px;">${UI.escapeHtml(tx.receiptStatus || 'Successful')}</div>
      </div>
      <div class="detail-kv-list">
        <div class="detail-kv-row">
          <span class="detail-kv-row__label">Description</span>
          <span class="detail-kv-row__value">${UI.escapeHtml(tx.title)}</span>
        </div>
        <div class="detail-kv-row">
          <span class="detail-kv-row__label">Category</span>
          <span class="detail-kv-row__value">${UI.escapeHtml(tx.subtitle)}</span>
        </div>
        <div class="detail-kv-row">
          <span class="detail-kv-row__label">Date & Time</span>
          <span class="detail-kv-row__value">${UI.escapeHtml(tx.date || '18 Dec 2026')}</span>
        </div>
        <div class="detail-kv-row">
          <span class="detail-kv-row__label">Fee</span>
          <span class="detail-kv-row__value">${UI.escapeHtml(tx.fee || '$0.00')}</span>
        </div>
        <div class="detail-kv-row">
          <span class="detail-kv-row__label">Reference</span>
          <span class="detail-kv-row__value">
            <span style="font-size:12px;">${UI.escapeHtml(tx.reference || tx.id)}</span>
            <button type="button" class="copy-chip" data-copy-val="${UI.escapeHtml(tx.reference || tx.id)}">Copy</button>
          </span>
        </div>
      </div>
      <button type="button" class="btn btn--yellow btn--pill" id="copyReceiptBtn">Copy Receipt Summary</button>
    `);

    const copyBtn = document.getElementById('copyReceiptBtn');
    if (copyBtn) {
      copyBtn.addEventListener('click', () => {
        UI.copyText(
          `inana Receipt | ${tx.title} | ${tx.amountDisplay} | Ref: ${tx.reference || tx.id} | ${tx.receiptStatus || 'Successful'}`,
          'Receipt copied!'
        );
      });
    }
  }

  function openNotificationsModal() {
    const notifs = STORE.get().notifications;
    const listHtml = notifs
      .map(
        (n) => `
        <div class="notif-item ${n.unread ? 'is-unread' : ''}">
          <div class="notif-item__dot">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4">
              <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
              <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
            </svg>
          </div>
          <div>
            <div class="notif-item__title">${UI.escapeHtml(n.title)}</div>
            <div class="notif-item__body">${UI.escapeHtml(n.body)}</div>
            <div class="notif-item__time">${UI.escapeHtml(n.time)}</div>
          </div>
        </div>
      `
      )
      .join('');

    UI.openModal(`
      <div class="modal-header">
        <h3 class="modal-title">Notifications</h3>
        <button type="button" class="modal-close" data-close-modal aria-label="Close">✕</button>
      </div>
      ${listHtml}
      <button type="button" class="btn btn--black btn--pill" id="markReadBtn" style="margin-top:6px;">Mark All as Read</button>
    `);

    const markBtn = document.getElementById('markReadBtn');
    if (markBtn) {
      markBtn.addEventListener('click', () => {
        STORE.update((s) => {
          s.notifications.forEach((n) => (n.unread = false));
        });
        UI.closeModal();
        UI.showToast('All notifications marked as read');
      });
    }
  }

  function openChatModal() {
    const msgsHtml = chatHistory
      .map(
        (m) => `<div class="chat-bubble chat-bubble--${m.from}">${UI.escapeHtml(m.text)}</div>`
      )
      .join('');

    UI.openModal(`
      <div class="modal-header">
        <h3 class="modal-title">inana Support</h3>
        <button type="button" class="modal-close" data-close-modal aria-label="Close">✕</button>
      </div>
      <div class="chat-messages" id="chatMessages">${msgsHtml}</div>
      <div class="chat-quick-replies">
        <button type="button" class="chat-chip" data-quick="Card fee?">Card fee?</button>
        <button type="button" class="chat-chip" data-quick="Exchange rate">Exchange rate</button>
        <button type="button" class="chat-chip" data-quick="Freeze my card">Freeze my card</button>
      </div>
      <form class="chat-input-row" id="chatForm">
        <input type="text" id="chatInput" placeholder="Type a message..." autocomplete="off" />
        <button type="submit" aria-label="Send message">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
            <line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/>
          </svg>
        </button>
      </form>
    `);

    const msgBox = document.getElementById('chatMessages');
    if (msgBox) msgBox.scrollTop = msgBox.scrollHeight;

    const sendMsg = (text) => {
      if (!text.trim()) return;
      chatHistory.push({ from: 'user', text: text.trim() });
      const q = text.toLowerCase();
      let reply = 'Thanks for reaching out! In this demo, all balances, cards, and transfers are simulated locally.';
      if (q.includes('fee')) {
        reply = 'Virtual card creation costs $3.00 and each funding deposit has a $0.50 demo fee.';
      } else if (q.includes('rate')) {
        reply = `Today’s demo rate is $1 = ₦${UI.formatNumber(DATA.config.exchangeRate)}.`;
      } else if (q.includes('freeze')) {
        reply = 'You can freeze or unfreeze your card anytime from the Cards tab using the Freeze Card button.';
      }
      chatHistory.push({ from: 'bot', text: reply });
      openChatModal();
    };

    document.querySelectorAll('.chat-chip').forEach((chip) => {
      chip.addEventListener('click', () => sendMsg(chip.dataset.quick));
    });

    const form = document.getElementById('chatForm');
    if (form) {
      form.addEventListener('submit', (e) => {
        e.preventDefault();
        const input = document.getElementById('chatInput');
        sendMsg(input ? input.value : '');
      });
    }
  }

  function openPayoutModal() {
    const { referral } = STORE.get();
    const available = Math.max(0, referral.totalEarnings - referral.totalWithdrawn);

    UI.openModal(`
      <div class="modal-header">
        <h3 class="modal-title">Withdraw Referral Bonus</h3>
        <button type="button" class="modal-close" data-close-modal aria-label="Close">✕</button>
      </div>
      <div class="detail-kv-list">
        <div class="detail-kv-row">
          <span class="detail-kv-row__label">Total Earnings</span>
          <span class="detail-kv-row__value">$${referral.totalEarnings}</span>
        </div>
        <div class="detail-kv-row">
          <span class="detail-kv-row__label">Already Withdrawn</span>
          <span class="detail-kv-row__value">$${referral.totalWithdrawn}</span>
        </div>
        <div class="detail-kv-row">
          <span class="detail-kv-row__label">Available to Payout</span>
          <span class="detail-kv-row__value" style="color:var(--color-green-success);">$${available}</span>
        </div>
      </div>
      ${
        available > 0
          ? `<button type="button" class="btn btn--yellow btn--pill" id="confirmPayoutBtn">Confirm Demo Payout ($${available})</button>`
          : `<p style="text-align:center;font-size:13px;color:#666;">Invite more friends to earn withdrawable rewards (+$2.00 each).</p>`
      }
      <p class="demo-note" style="width:100%;margin-top:10px;">Simulated payout only — no real money transferred.</p>
    `);

    const btn = document.getElementById('confirmPayoutBtn');
    if (btn) {
      btn.addEventListener('click', () => {
        STORE.update((s) => {
          s.referral.totalWithdrawn += available;
          s.transactions.unshift({
            id: `TXN-${Date.now()}`,
            title: 'Referral Payout',
            subtitle: 'Received',
            type: 'received',
            flag: 'us',
            amountDisplay: `$${available}`,
            amountValue: available,
            currency: 'USD',
            status: 'Successful',
            receiptStatus: 'Successful',
            date: new Date().toLocaleString('en-US', { day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' }),
            reference: `INN-RF-${String(Date.now()).slice(-6)}`,
            fee: '$0.00'
          });
        });
        UI.closeModal();
        UI.showToast(`$${available} referral payout added to demo history!`);
      });
    }
  }

  /* ------------------------------------------------------------------------
     OTP Input Helpers (auto-advance & backspace)
     ------------------------------------------------------------------------ */
  function bindOtpGroup(groupSelector) {
    const inputs = Array.from(document.querySelectorAll(`${groupSelector} .otp-digit`));
    inputs.forEach((inp, idx) => {
      inp.addEventListener('input', () => {
        inp.value = inp.value.replace(/\D/g, '').slice(0, 1);
        if (inp.value && idx < inputs.length - 1) {
          inputs[idx + 1].focus();
        }
      });
      inp.addEventListener('keydown', (e) => {
        if (e.key === 'Backspace' && !inp.value && idx > 0) {
          inputs[idx - 1].focus();
        }
      });
      inp.addEventListener('focus', () => inp.select());
    });
  }

  /* ------------------------------------------------------------------------
     Event Bindings
     ------------------------------------------------------------------------ */
  function bindEvents() {
    // Delegated navigation attributes
    document.addEventListener('click', (e) => {
      const goBtn = e.target.closest('[data-go]');
      if (goBtn) {
        clearSplashTimer();
        ROUTER.navigate(goBtn.dataset.go);
        return;
      }

      const backBtn = e.target.closest('[data-back]');
      if (backBtn) {
        ROUTER.back(backBtn.dataset.back || 'home');
        return;
      }

      const copyBtn = e.target.closest('[data-copy-val]');
      if (copyBtn) {
        UI.copyText(copyBtn.dataset.copyVal, copyBtn.dataset.copyMsg || 'Copied!');
        return;
      }

      if (e.target.closest('[data-close-modal]') || e.target.id === 'appModal') {
        UI.closeModal();
        return;
      }

      const txRow = e.target.closest('.tx-row[data-tx-id]');
      if (txRow) {
        openTransactionReceipt(txRow.dataset.txId);
        return;
      }
    });

    // Screen drawer toggle & reset demo button
    const openDrawerBtn = document.getElementById('openScreenDrawerBtn');
    const closeDrawerBtn = document.getElementById('closeScreenDrawerBtn');
    const drawerBackdrop = document.getElementById('screenDrawerBackdrop');
    const resetDemoBtn = document.getElementById('resetDemoBtn');

    if (openDrawerBtn) openDrawerBtn.addEventListener('click', () => toggleScreenDrawer(true));
    if (closeDrawerBtn) closeDrawerBtn.addEventListener('click', () => toggleScreenDrawer(false));
    if (drawerBackdrop) drawerBackdrop.addEventListener('click', () => toggleScreenDrawer(false));
    if (resetDemoBtn) {
      resetDemoBtn.addEventListener('click', () => {
        STORE.reset();
        UI.showToast('Demo data reset to defaults');
        ROUTER.navigate('splash', { replace: true });
      });
    }

    // Screen 1: Splash tap to advance immediately
    const splashEl = document.getElementById('screen-splash');
    if (splashEl) {
      splashEl.addEventListener('click', () => {
        clearSplashTimer();
        ROUTER.navigate('onboarding');
      });
    }

    // Screen 2: Onboarding tap to continue
    const onboardingEl = document.getElementById('screen-onboarding');
    if (onboardingEl) {
      onboardingEl.addEventListener('click', () => ROUTER.navigate('welcome'));
    }

    // Screen 3: Biometric fingerprint simulated login
    const bioBtn = document.getElementById('biometricLoginBtn');
    if (bioBtn) {
      bioBtn.addEventListener('click', () => {
        bioBtn.classList.add('is-scanning');
        UI.showToast('Simulating biometric verification...', 1100);
        window.setTimeout(() => {
          bioBtn.classList.remove('is-scanning');
          STORE.update((s) => {
            s.user.isDemoSession = true;
          });
          ROUTER.navigate('home');
          UI.showToast('Demo signed in as Paul John Chima');
        }, 900);
      });
    }

    // Screen 4: Signup form (demo only)
    const signupForm = document.getElementById('signupForm');
    if (signupForm) {
      signupForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const name = document.getElementById('signupName').value.trim();
        const email = document.getElementById('signupEmail').value.trim();
        const pwd = document.getElementById('signupPassword').value;
        const err = document.getElementById('signupError');

        if (!name) {
          err.textContent = 'Please enter a demo name.';
          return;
        }
        if (!email || !email.includes('@')) {
          err.textContent = 'Please enter a valid demo email.';
          return;
        }
        if (pwd.length < 4) {
          err.textContent = 'Enter at least 4 characters (demo only).';
          return;
        }
        err.textContent = '';
        STORE.update((s) => {
          s.user.name = name;
          s.user.email = email;
          s.draftCard.holderName = name;
        });
        ROUTER.navigate('signup-otp');
        UI.showToast('Demo OTP ready: 2682');
      });
    }

    const termsBtn = document.getElementById('openTermsBtn');
    if (termsBtn) {
      termsBtn.addEventListener('click', () => {
        UI.openModal(
          `
          <div class="modal-header">
            <h3 class="modal-title">Demo Disclaimer</h3>
            <button type="button" class="modal-close" data-close-modal aria-label="Close">✕</button>
          </div>
          <p style="font-size:13px;line-height:1.55;color:#444;margin-bottom:14px;">
            This <strong>inana</strong> application is a strictly <strong>frontend-only demonstration</strong> built with HTML5, CSS3, and Vanilla JavaScript.
            No real credentials, bank accounts, or payments are collected or transmitted to any server.
          </p>
          <button type="button" class="btn btn--black btn--pill" data-close-modal>Got It</button>
        `,
          { centered: true }
        );
      });
    }

    // Screen 5: Signup OTP proceed
    bindOtpGroup('#signupOtpGroup');
    const signupOtpBtn = document.getElementById('signupOtpProceedBtn');
    if (signupOtpBtn) {
      signupOtpBtn.addEventListener('click', () => {
        STORE.update((s) => {
          s.user.isDemoSession = true;
        });
        ROUTER.navigate('home');
        UI.showToast('Account verified (demo)!');
      });
    }

    // Screen 6: Login form (demo only)
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
      loginForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const email = document.getElementById('loginEmail').value.trim();
        const pwd = document.getElementById('loginPassword').value;
        const err = document.getElementById('loginError');

        if (!email || !pwd) {
          err.textContent = 'Enter any demo email and password to continue.';
          return;
        }
        err.textContent = '';
        STORE.update((s) => {
          s.user.email = email;
          s.user.isDemoSession = true;
        });
        ROUTER.navigate('home');
        UI.showToast('Signed in to demo workspace');
      });
    }

    // Password eye toggles
    document.querySelectorAll('.password-toggle').forEach((btn) => {
      btn.addEventListener('click', () => {
        const input = document.getElementById(btn.dataset.target);
        if (!input) return;
        input.type = input.type === 'password' ? 'text' : 'password';
      });
    });

    // Screen 8: Reset password form
    const resetForm = document.getElementById('resetForm');
    if (resetForm) {
      resetForm.addEventListener('submit', (e) => {
        e.preventDefault();
        ROUTER.navigate('reset-otp');
        UI.showToast('Demo reset code sent: 2682');
      });
    }

    // Screen 9: Reset OTP
    bindOtpGroup('#resetOtpGroup');
    const resetOtpBtn = document.getElementById('resetOtpConfirmBtn');
    if (resetOtpBtn) {
      resetOtpBtn.addEventListener('click', () => {
        ROUTER.navigate('reset-success');
      });
    }

    // Screen 11: Home Dashboard actions
    const homeDepositBtn = document.getElementById('homeDepositBtn');
    if (homeDepositBtn) {
      homeDepositBtn.addEventListener('click', () => {
        STORE.update((s) => {
          s.draftCard.mode = 'deposit';
          s.draftCard.amountUsd = 10;
        });
        ROUTER.navigate('card-fund');
      });
    }

    const homeCreateCardBtn = document.getElementById('homeCreateCardBtn');
    if (homeCreateCardBtn) {
      homeCreateCardBtn.addEventListener('click', () => {
        STORE.update((s) => {
          s.draftCard.mode = 'create';
          s.draftCard.amountUsd = 4;
        });
        ROUTER.navigate('dollar-card');
      });
    }

    const homeBellBtn = document.getElementById('homeBellBtn');
    if (homeBellBtn) homeBellBtn.addEventListener('click', openNotificationsModal);

    const homeChatBtn = document.getElementById('homeChatBtn');
    if (homeChatBtn) homeChatBtn.addEventListener('click', openChatModal);

    // Screen 13: Card Customize
    const holderInput = document.getElementById('cardHolderInput');
    if (holderInput) {
      holderInput.addEventListener('input', () => {
        STORE.update((s) => {
          s.draftCard.holderName = holderInput.value;
        });
      });
    }

    document.querySelectorAll('.swatch-option').forEach((swatch) => {
      swatch.addEventListener('click', () => {
        const color = swatch.dataset.cardColor;
        const network = swatch.dataset.network;
        STORE.update((s) => {
          s.draftCard.color = color;
          s.draftCard.network = network;
        });
      });
    });

    const customizeContinueBtn = document.getElementById('customizeContinueBtn');
    if (customizeContinueBtn) {
      customizeContinueBtn.addEventListener('click', () => {
        const state = STORE.get();
        if (!state.draftCard.holderName.trim()) {
          STORE.update((s) => {
            s.draftCard.holderName = s.user.name || 'PAUL JOHN CHIMA';
          });
        }
        STORE.update((s) => {
          s.draftCard.mode = 'create';
          s.draftCard.amountUsd = 4;
        });
        ROUTER.navigate('card-fund');
      });
    }

    // Screen 14: Funding calculator
    const fundAmountInput = document.getElementById('fundAmountInput');
    if (fundAmountInput) {
      fundAmountInput.addEventListener('input', () => {
        STORE.update((s) => {
          s.draftCard.amountUsd = Math.max(0, Number(fundAmountInput.value) || 0);
        });
      });
    }

    const fundContinueBtn = document.getElementById('fundContinueBtn');
    if (fundContinueBtn) {
      fundContinueBtn.addEventListener('click', () => {
        const { draftCard } = STORE.get();
        const calc = calculateFunding(draftCard.amountUsd, draftCard.mode);
        if (calc.amt < 1) {
          UI.showToast('Enter at least $1 to fund');
          return;
        }
        STORE.update((s) => {
          s.pendingTransfer = {
            amountUsd: calc.amt,
            amountNgn: calc.totalNgn,
            creationFee: calc.creationFee,
            fundingFee: calc.fundingFee,
            mode: draftCard.mode
          };
        });
        ROUTER.navigate('transfer');
      });
    }

    // Screen 15: Transfer checkout
    const paymentSentBtn = document.getElementById('paymentSentBtn');
    if (paymentSentBtn) {
      paymentSentBtn.addEventListener('click', () => {
        UI.stopTransferCountdown();
        UI.openModal(
          `
          <div style="text-align:center;padding:18px 8px;">
            <div class="loader-spinner"></div>
            <h3 class="modal-title" style="margin-bottom:6px;">Verifying Demo Transfer</h3>
            <p style="font-size:13px;color:#666;">Confirming your simulated NGN transfer of ₦${UI.formatNumber(STORE.get().pendingTransfer.amountNgn)}...</p>
          </div>
        `,
          { centered: true }
        );

        window.setTimeout(() => {
          const txInfo = STORE.get().pendingTransfer;
          const draft = STORE.get().draftCard;
          const randomLast4 = String(Math.floor(1000 + Math.random() * 9000));

          STORE.update((s) => {
            if (txInfo.mode === 'create') {
              const newCard = {
                id: `card-${Date.now()}`,
                holderName: (draft.holderName || s.user.name || 'PAUL JOHN CHIMA').toUpperCase(),
                color: draft.color,
                network: draft.network,
                balance: txInfo.amountUsd,
                last4: randomLast4,
                fullNumber: `${draft.network === 'Visa' ? '4532' : '5399'} 7810 4291 ${randomLast4}`,
                expiry: '06/29',
                cvv: String(Math.floor(100 + Math.random() * 900)),
                billingAddress: '1209 Orange St, Wilmington, DE 19801, US',
                frozen: false
              };
              s.cards.unshift(newCard);
              s.activeCardId = newCard.id;
            } else {
              const active = s.cards.find((c) => c.id === s.activeCardId) || s.cards[0];
              if (active) active.balance = Number((active.balance + txInfo.amountUsd).toFixed(2));
            }

            s.transactions.unshift({
              id: `TXN-${Date.now()}`,
              title: txInfo.mode === 'create' ? 'New Card Funding' : 'Card Funding',
              subtitle: 'Received',
              type: 'received',
              flag: 'ng',
              amountDisplay: `₦${UI.formatNumber(txInfo.amountNgn)}`,
              amountValue: txInfo.amountNgn,
              currency: 'NGN',
              status: 'Successful',
              receiptStatus: 'Successful',
              date: new Date().toLocaleString('en-US', { day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' }),
              reference: `INN-NG-${String(Date.now()).slice(-8)}`,
              fee: `$${txInfo.fundingFee.toFixed(2)}`
            });
          });

          UI.closeModal();
          ROUTER.navigate('cards');
          UI.showToast(
            txInfo.mode === 'create'
              ? `Virtual card created with $${txInfo.amountUsd}!`
              : `Card topped up with $${txInfo.amountUsd}!`
          );
        }, 1250);
      });
    }

    // Screen 16: Cards management actions
    const topupBtn = document.getElementById('topupCardBtn');
    if (topupBtn) {
      topupBtn.addEventListener('click', () => {
        STORE.update((s) => {
          s.draftCard.mode = 'topup';
          s.draftCard.amountUsd = 10;
        });
        ROUTER.navigate('card-fund');
      });
    }

    const detailsBtn = document.getElementById('cardDetailsBtn');
    if (detailsBtn) detailsBtn.addEventListener('click', openCardDetailsModal);

    const freezeBtn = document.getElementById('freezeCardBtn');
    if (freezeBtn) {
      freezeBtn.addEventListener('click', () => {
        let nowFrozen = false;
        STORE.update((s) => {
          const card = s.cards.find((c) => c.id === s.activeCardId) || s.cards[0];
          card.frozen = !card.frozen;
          nowFrozen = card.frozen;
        });
        UI.showToast(nowFrozen ? 'Card frozen successfully' : 'Card unfrozen and active');
      });
    }

    const switchCardBtn = document.getElementById('switchCardBtn');
    if (switchCardBtn) {
      switchCardBtn.addEventListener('click', () => {
        STORE.update((s) => {
          const idx = s.cards.findIndex((c) => c.id === s.activeCardId);
          const next = (idx + 1) % s.cards.length;
          s.activeCardId = s.cards[next].id;
        });
      });
    }

    // Screen 17: Referral payout & copy link
    const payoutBtn = document.getElementById('referralPayoutBtn');
    if (payoutBtn) payoutBtn.addEventListener('click', openPayoutModal);

    const copyRefBtn = document.getElementById('copyReferralLinkBtn');
    if (copyRefBtn) {
      copyRefBtn.addEventListener('click', () => {
        UI.copyText(DATA.config.referralLink, 'Referral link copied!');
      });
    }

    // Screen 18: Transactions search & filter
    const txSearchInput = document.getElementById('txSearchInput');
    if (txSearchInput) {
      txSearchInput.addEventListener('input', () => {
        STORE.update((s) => {
          s.txSearch = txSearchInput.value;
        });
      });
    }

    document.querySelectorAll('.tx-filter-pill').forEach((pill) => {
      pill.addEventListener('click', () => {
        document.querySelectorAll('.tx-filter-pill').forEach((p) => p.classList.remove('is-active'));
        pill.classList.add('is-active');
        STORE.update((s) => {
          s.txFilter = pill.dataset.filter;
        });
      });
    });

    // Bottom Navigation
    document.querySelectorAll('.bottom-nav__item').forEach((btn) => {
      btn.addEventListener('click', () => {
        ROUTER.navigate(btn.dataset.nav);
      });
    });

    // Keyboard ESC closes modal/drawer
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') {
        UI.closeModal();
        toggleScreenDrawer(false);
      }
    });
  }

  /* ------------------------------------------------------------------------
     Lifecycle Hooks
     ------------------------------------------------------------------------ */
  ROUTER.onEnter('splash', () => {
    clearSplashTimer();
    const bar = document.querySelector('.splash-progress__bar');
    if (bar) {
      bar.style.animation = 'none';
      void bar.offsetWidth;
      bar.style.animation = '';
    }
    splashTimer = window.setTimeout(() => {
      if (ROUTER.getCurrent() === 'splash') {
        ROUTER.navigate('onboarding');
      }
    }, 2350);
  });

  ROUTER.onEnter('transfer', () => {
    renderTransferScreen();
    UI.startTransferCountdown();
  });

  ROUTER.onEnter('card-customize', () => {
    const holderInput = document.getElementById('cardHolderInput');
    if (holderInput) holderInput.value = STORE.get().draftCard.holderName;
    renderCustomizeCardPreview();
  });

  ROUTER.onEnter('card-fund', renderFundScreen);
  ROUTER.onEnter('cards', renderCardsScreen);
  ROUTER.onEnter('referral', renderReferralScreen);
  ROUTER.onEnter('transactions', renderAllTransactions);
  ROUTER.onEnter('home', () => {
    UI.stopTransferCountdown();
    renderHomeTransactions();
    renderNotificationDot();
  });

  /* ------------------------------------------------------------------------
     Boot
     ------------------------------------------------------------------------ */
  document.addEventListener('DOMContentLoaded', () => {
    hydrateStaticDecorations();
    STORE.subscribe(renderAllDynamic);
    renderAllDynamic();
    bindEvents();
    ROUTER.init('splash');
  });
})();
