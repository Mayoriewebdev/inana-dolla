/* ==========================================================================
   inana Demo Seed Data — Frontend Only (Zero Backend / Zero Real Credentials)
   ========================================================================== */

window.INANA_DATA = {
  config: {
    exchangeRate: 1410,
    cardCreationFee: 3.0,
    fundingFee: 0.5,
    referralReward: 2.0,
    minReferralsToWithdraw: 5,
    transferWindowSeconds: 30 * 60,
    bankAccount: {
      holder: 'Safehave MFB',
      number: '60211586859'
    },
    referralLink: 'https://InanaDolla/ref/5410'
  },

  demoUser: {
    name: 'Paul John Chima',
    email: 'demo@inana.app',
    isDemoSession: false
  },

  seedCards: [
    {
      id: 'card-1',
      holderName: 'PAUL JOHN CHIMA',
      color: 'black', // 'black' | 'gold'
      network: 'Mastercard', // 'Mastercard' | 'Visa'
      balance: 6.0,
      last4: '3244',
      fullNumber: '5399 4820 7142 3244',
      expiry: '06/29',
      cvv: '482',
      billingAddress: '1209 Orange St, Wilmington, DE 19801, US',
      frozen: false
    }
  ],

  seedTransactions: [
    {
      id: 'TXN-894120',
      title: 'Paul John Chima',
      subtitle: 'Received',
      type: 'received',
      flag: 'ng',
      amountDisplay: '₦452,475',
      amountValue: 452475,
      currency: 'NGN',
      status: '',
      receiptStatus: 'Successful',
      date: '18 Dec 2026, 11:42 AM',
      reference: 'INN-NG-89412093',
      fee: '₦0.00'
    },
    {
      id: 'TXN-894119',
      title: 'Upwork Card Payment',
      shortTitle: 'Upwork',
      subtitle: 'Card Payment',
      type: 'card_payment',
      flag: 'us',
      amountDisplay: '$4,620',
      amountValue: 4620,
      currency: 'USD',
      status: 'Successful',
      receiptStatus: 'Successful',
      date: '17 Dec 2026, 04:18 PM',
      reference: 'INN-US-89411955',
      fee: '$0.00'
    },
    {
      id: 'TXN-894118',
      title: 'Esther John',
      subtitle: 'Received',
      type: 'received',
      flag: 'ng',
      amountDisplay: '₦452,475',
      amountValue: 452475,
      currency: 'NGN',
      status: '',
      receiptStatus: 'Successful',
      date: '16 Dec 2026, 02:05 PM',
      reference: 'INN-NG-89411812',
      fee: '₦0.00'
    },
    {
      id: 'TXN-894117',
      title: 'Netflix',
      subtitle: 'Card Payment',
      type: 'card_payment',
      flag: 'us',
      amountDisplay: '$4,620',
      amountValue: 4620,
      currency: 'USD',
      status: 'Successful',
      receiptStatus: 'Successful',
      date: '15 Dec 2026, 09:30 AM',
      reference: 'INN-US-89411744',
      fee: '$0.50'
    },
    {
      id: 'TXN-894116',
      title: 'Card Funding',
      subtitle: 'Received',
      type: 'received',
      flag: 'ng',
      amountDisplay: '₦452,475',
      amountValue: 452475,
      currency: 'NGN',
      status: '',
      receiptStatus: 'Successful',
      date: '14 Dec 2026, 07:12 PM',
      reference: 'INN-NG-89411608',
      fee: '₦0.00'
    },
    {
      id: 'TXN-894115',
      title: 'Google Pay',
      subtitle: 'Card Payment',
      type: 'card_payment',
      flag: 'us',
      amountDisplay: '$4,620',
      amountValue: 4620,
      currency: 'USD',
      status: 'Successful',
      receiptStatus: 'Successful',
      date: '13 Dec 2026, 01:44 PM',
      reference: 'INN-US-89411521',
      fee: '$0.50'
    },
    {
      id: 'TXN-894114',
      title: 'Card Withdrawal',
      subtitle: 'Received',
      type: 'withdrawal',
      flag: 'ng',
      amountDisplay: '₦452,475',
      amountValue: 452475,
      currency: 'NGN',
      status: '',
      receiptStatus: 'Successful',
      date: '12 Dec 2026, 10:15 AM',
      reference: 'INN-NG-89411490',
      fee: '₦100.00'
    },
    {
      id: 'TXN-894113',
      title: 'Facebook',
      subtitle: 'Card Payment',
      type: 'card_payment',
      flag: 'us',
      amountDisplay: '$4,620',
      amountValue: 4620,
      currency: 'USD',
      status: 'Successful',
      receiptStatus: 'Successful',
      date: '11 Dec 2026, 06:51 PM',
      reference: 'INN-US-89411377',
      fee: '$0.00'
    },
    {
      id: 'TXN-894112',
      title: 'NGN to USD SWAP',
      subtitle: 'Card Payment',
      type: 'swap',
      flag: 'ng',
      amountDisplay: '₦452,475',
      amountValue: 452475,
      currency: 'NGN',
      status: 'Successful',
      receiptStatus: 'Successful',
      date: '10 Dec 2026, 03:22 PM',
      reference: 'INN-SW-89411203',
      fee: '$0.50'
    }
  ],

  seedReferral: {
    totalEarnings: 30,
    referrals: 15,
    totalWithdrawn: 16
  },

  seedNotifications: [
    {
      id: 'notif-1',
      title: 'Welcome to inana Demo!',
      body: 'Explore virtual Dollar Cards, NGN funding checkout, referrals, and transactions — all simulated locally.',
      time: 'Just now',
      unread: true
    },
    {
      id: 'notif-2',
      title: 'Card Payment Successful',
      body: 'Your Upwork Card Payment of $4,620 was completed smoothly.',
      time: '2h ago',
      unread: true
    },
    {
      id: 'notif-3',
      title: 'Earn $2.00 per friend',
      body: 'Share your referral link https://InanaDolla/ref/5410 to earn rewards when friends create a card.',
      time: '1d ago',
      unread: false
    }
  ],

  screensMeta: [
    { group: 'Page 1 — Onboarding', id: 'splash', num: '01', label: 'Logo Animation (Splash)' },
    { group: 'Page 1 — Onboarding', id: 'onboarding', num: '02', label: 'App Display (Secured Payments)' },
    { group: 'Page 1 — Onboarding', id: 'welcome', num: '03', label: 'Signup / Welcome' },
    { group: 'Page 2 — Auth Details', id: 'signup-details', num: '04', label: 'Signup Form (Dark)' },
    { group: 'Page 2 — Auth Details', id: 'signup-otp', num: '05', label: 'Signup OTP Code' },
    { group: 'Page 2 — Auth Details', id: 'login', num: '06', label: 'Login with' },
    { group: 'Page 3 — Reset Password', id: 'reset-intro', num: '07', label: 'Reset Password Intro' },
    { group: 'Page 3 — Reset Password', id: 'reset-form', num: '08', label: 'Reset Password Form' },
    { group: 'Page 3 — Reset Password', id: 'reset-otp', num: '09', label: 'Reset OTP Code' },
    { group: 'Page 4 — Home & Card Intro', id: 'reset-success', num: '10', label: 'Password Reset Successful' },
    { group: 'Page 4 — Home & Card Intro', id: 'home', num: '11', label: 'Home Dashboard' },
    { group: 'Page 4 — Home & Card Intro', id: 'dollar-card', num: '12', label: 'Dollar Card Intro' },
    { group: 'Page 5 — Card & Transfer', id: 'card-customize', num: '13', label: 'Card Customize (Brands)' },
    { group: 'Page 5 — Card & Transfer', id: 'card-fund', num: '14', label: 'Create My Card (Rate Calc)' },
    { group: 'Page 5 — Card & Transfer', id: 'transfer', num: '15', label: 'NGN Bank Transfer' },
    { group: 'Page 6 — Manage & Earn', id: 'cards', num: '16', label: 'Cards Management' },
    { group: 'Page 6 — Manage & Earn', id: 'referral', num: '17', label: 'Refer and Earn' },
    { group: 'Page 6 — Manage & Earn', id: 'transactions', num: '18', label: 'Transactions History' }
  ]
};
