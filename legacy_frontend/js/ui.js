/* ==========================================================================
   inana Reusable UI Renderers, Modals, Toasts, Clipboard & Timer
   ========================================================================== */

(function () {
  let toastTimer = null;
  let countdownInterval = null;
  let countdownSeconds = window.INANA_DATA.config.transferWindowSeconds;

  const PETAL_CARD_SVG = `
    <svg class="v-card__petals" viewBox="0 0 360 220" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
      <ellipse cx="26" cy="52" rx="44" ry="20" transform="rotate(26 26 52)"/>
      <ellipse cx="18" cy="148" rx="42" ry="20" transform="rotate(-18 18 148)"/>
      <ellipse cx="145" cy="196" rx="46" ry="18" transform="rotate(14 145 196)"/>
      <ellipse cx="272" cy="18" rx="42" ry="17" transform="rotate(-12 272 18)"/>
      <ellipse cx="98" cy="16" rx="34" ry="14" transform="rotate(34 98 16)"/>
      <ellipse cx="332" cy="96" rx="38" ry="16" transform="rotate(-28 332 96)"/>
    </svg>
  `;

  function flagSvg(code, sizeClass = 'flag-icon--sm') {
    if (code === 'ng') {
      return `
        <span class="flag-icon ${sizeClass}" aria-hidden="true">
          <svg viewBox="0 0 24 24">
            <rect width="8" height="24" x="0" y="0" fill="#008753"/>
            <rect width="8" height="24" x="8" y="0" fill="#FFFFFF"/>
            <rect width="8" height="24" x="16" y="0" fill="#008753"/>
          </svg>
        </span>
      `;
    }
    return `
      <span class="flag-icon ${sizeClass}" aria-hidden="true">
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
      </span>
    `;
  }

  function formatNumber(num) {
    return Number(num).toLocaleString('en-US');
  }

  function formatUsdBalance(num) {
    const val = Number(num);
    return Number.isInteger(val) ? `$${val}` : `$${val.toFixed(2)}`;
  }

  function renderVirtualCard(options = {}) {
    const color = options.color === 'gold' ? 'gold' : 'black';
    const network = options.network === 'Visa' ? 'Visa' : 'Mastercard';
    const expiry = options.expiry || '06/29';
    const showBalance = typeof options.balance === 'number';
    const holder = (options.holderName || '').trim().toUpperCase();
    const frozen = Boolean(options.frozen);

    const networkHtml =
      network === 'Visa'
        ? `<span class="visa-mark">VISA</span>`
        : `<span class="mc-circles" aria-label="Mastercard"><span></span><span></span></span>`;

    return `
      <div class="v-card v-card--${color} ${frozen ? 'is-frozen' : ''} ${options.extraClass || ''}">
        ${PETAL_CARD_SVG}
        <div class="v-card__top">
          ${showBalance ? `<span class="v-card__balance">${formatUsdBalance(options.balance)}</span>` : '<span></span>'}
          <div class="v-card__valid">
            <span class="v-card__valid-label">VALID<br/>TILL</span>
            <span class="v-card__valid-date">${expiry}</span>
          </div>
        </div>
        <div class="v-card__center">
          <img src="assets/inana-logo-black.png" alt="inana" />
        </div>
        <div class="v-card__bottom">
          <span class="v-card__holder">${holder ? escapeHtml(holder) : ''}</span>
          <span class="v-card__network">${networkHtml}</span>
        </div>
        <div class="v-card__frozen-overlay">
          <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
            <line x1="12" y1="2" x2="12" y2="22"/><line x1="2" y1="12" x2="22" y2="12"/>
            <line x1="4.93" y1="4.93" x2="19.07" y2="19.07"/><line x1="19.07" y1="4.93" x2="4.93" y2="19.07"/>
          </svg>
          <span>Card Frozen</span>
        </div>
      </div>
    `;
  }

  function escapeHtml(str) {
    return String(str)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#039;');
  }

  function renderTransactionRow(tx, useShortTitle = false) {
    const isIncoming = tx.type === 'received';
    const arrowSvg = isIncoming
      ? `<svg class="tx-row__arrow tx-row__arrow--in" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><line x1="17" y1="7" x2="7" y2="17"/><polyline points="17 17 7 17 7 7"/></svg>`
      : `<svg class="tx-row__arrow tx-row__arrow--out" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg>`;

    const title = useShortTitle && tx.shortTitle ? tx.shortTitle : tx.title;

    return `
      <button type="button" class="tx-row" data-tx-id="${escapeHtml(tx.id)}">
        <div class="tx-row__icon-col">
          ${arrowSvg}
          ${flagSvg(tx.flag, 'flag-icon--sm')}
        </div>
        <div class="tx-row__info">
          <span class="tx-row__title">${escapeHtml(title)}</span>
          <span class="tx-row__subtitle">${escapeHtml(tx.subtitle)}</span>
        </div>
        <div class="tx-row__right">
          <span class="tx-row__amount">${escapeHtml(tx.amountDisplay)}</span>
          ${tx.status ? `<span class="tx-row__status ${tx.status === 'Pending' ? 'tx-row__status--pending' : ''}">${escapeHtml(tx.status)}</span>` : ''}
        </div>
      </button>
    `;
  }

  function showToast(message, duration = 2300) {
    const el = document.getElementById('appToast');
    const txt = document.getElementById('appToastText');
    if (!el || !txt) return;
    txt.textContent = message;
    el.classList.add('is-visible');
    window.clearTimeout(toastTimer);
    toastTimer = window.setTimeout(() => {
      el.classList.remove('is-visible');
    }, duration);
  }

  function copyText(value, label = 'Copied to clipboard') {
    if (navigator.clipboard && window.isSecureContext) {
      navigator.clipboard
        .writeText(value)
        .then(() => showToast(label))
        .catch(() => fallbackCopy(value, label));
    } else {
      fallbackCopy(value, label);
    }
  }

  function fallbackCopy(value, label) {
    const ta = document.createElement('textarea');
    ta.value = value;
    ta.style.position = 'fixed';
    ta.style.left = '-9999px';
    document.body.appendChild(ta);
    ta.select();
    try {
      document.execCommand('copy');
      showToast(label);
    } catch (_err) {
      showToast('Copy unavailable in this browser');
    }
    document.body.removeChild(ta);
  }

  function openModal(html, options = {}) {
    const overlay = document.getElementById('appModal');
    const body = document.getElementById('appModalContent');
    if (!overlay || !body) return;
    body.className = options.centered ? 'modal-sheet modal-sheet--center' : 'modal-sheet';
    body.innerHTML = `${options.centered ? '' : '<div class="modal-handle"></div>'}${html}`;
    overlay.classList.add('is-open');
  }

  function closeModal() {
    const overlay = document.getElementById('appModal');
    if (!overlay) return;
    overlay.classList.remove('is-open');
  }

  function formatCountdown(totalSec) {
    const s = Math.max(0, totalSec);
    const hrs = Math.floor(s / 3600);
    const mins = Math.floor((s % 3600) / 60);
    const secs = s % 60;
    const pad = (n) => String(n).padStart(2, '0');
    return hrs > 0 ? `${pad(hrs)}:${pad(mins)}:${pad(secs)}` : `00:${pad(mins)}:${pad(secs)}`;
  }

  function startTransferCountdown() {
    stopTransferCountdown();
    countdownSeconds = window.INANA_DATA.config.transferWindowSeconds;
    const el = document.getElementById('transferCountdown');
    if (el) el.textContent = formatCountdown(countdownSeconds);
    countdownInterval = window.setInterval(() => {
      countdownSeconds = Math.max(0, countdownSeconds - 1);
      const target = document.getElementById('transferCountdown');
      if (target) target.textContent = formatCountdown(countdownSeconds);
      if (countdownSeconds === 0) {
        stopTransferCountdown();
        showToast('Transfer timer expired — reset to continue');
      }
    }, 1000);
  }

  function stopTransferCountdown() {
    if (countdownInterval) {
      window.clearInterval(countdownInterval);
      countdownInterval = null;
    }
  }

  function generateDarkPetalsSvg() {
    return `
      <svg viewBox="0 0 414 860" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
        <g fill="none" stroke="#2e2e2e" stroke-width="1.3">
          <ellipse cx="18" cy="36" rx="46" ry="20" transform="rotate(64 18 36)"/>
          <ellipse cx="102" cy="84" rx="48" ry="24" transform="rotate(-38 102 84)"/>
          <ellipse cx="288" cy="18" rx="42" ry="18" transform="rotate(14 288 18)"/>
          <ellipse cx="384" cy="44" rx="48" ry="19" transform="rotate(-76 384 44)"/>
          <ellipse cx="26" cy="212" rx="46" ry="18" transform="rotate(-78 26 212)"/>
          <ellipse cx="122" cy="176" rx="46" ry="17" transform="rotate(16 122 176)"/>
          <ellipse cx="364" cy="202" rx="44" ry="18" transform="rotate(-72 364 202)"/>
          <ellipse cx="256" cy="286" rx="52" ry="19" transform="rotate(14 256 286)"/>
          <ellipse cx="64" cy="340" rx="50" ry="22" transform="rotate(28 64 340)"/>
          <ellipse cx="390" cy="410" rx="48" ry="19" transform="rotate(-78 390 410)"/>
          <ellipse cx="24" cy="540" rx="48" ry="20" transform="rotate(-72 24 540)"/>
          <ellipse cx="290" cy="642" rx="48" ry="18" transform="rotate(12 290 642)"/>
          <ellipse cx="366" cy="560" rx="46" ry="19" transform="rotate(-76 366 560)"/>
          <ellipse cx="28" cy="816" rx="52" ry="21" transform="rotate(-74 28 816)"/>
          <ellipse cx="294" cy="792" rx="48" ry="26" transform="rotate(-8 294 792)"/>
          <ellipse cx="386" cy="760" rx="44" ry="18" transform="rotate(-82 386 760)"/>
        </g>
      </svg>
    `;
  }

  window.INANA_UI = {
    flagSvg,
    formatNumber,
    formatUsdBalance,
    escapeHtml,
    renderVirtualCard,
    renderTransactionRow,
    showToast,
    copyText,
    openModal,
    closeModal,
    startTransferCountdown,
    stopTransferCountdown,
    generateDarkPetalsSvg
  };
})();
