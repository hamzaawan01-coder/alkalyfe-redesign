/* ==========================================================================
   AlkaLyfe WordPress & WooCommerce Multi-Page Engine
   ========================================================================== */

const WP_CFG = window.ALKALYFE_WP || {};
const CATALOG = WP_CFG.products || {
  '500ml': {
    wcId: 702,
    bottles: 24,
    name: 'AlkaLyfe 24 × 500ml Case',
    subtitle: '12 Litres · pH 9.0+ Hydrogen-Rich',
    image: './assets/images/real-500ml-tight.webp',
    onetimePrice: 23.99,
    subscribePrice: 21.99,
  },
  '250ml': {
    wcId: 686,
    bottles: 24,
    name: 'AlkaLyfe 24 × 250ml Case',
    subtitle: '6 Litres · pH 9.0+ Hydrogen-Rich',
    image: './assets/images/real-250ml-tight.webp',
    onetimePrice: 22.99,
    subscribePrice: 20.99,
  },
};

const STORAGE_KEY = 'alkalyfe_wp_bag_v2';
function loadSavedBag() {
  try {
    const raw = localStorage.getItem(STORAGE_KEY);
    return raw ? JSON.parse(raw) : [];
  } catch (_e) {
    return [];
  }
}
function saveBag(bag) {
  try {
    localStorage.setItem(STORAGE_KEY, JSON.stringify(bag));
  } catch (_e) {}
}

const state = {
  skuMode: { '500ml': 'subscribe', '250ml': 'subscribe' },
  skuFreq: { '500ml': 'Every 2 weeks', '250ml': 'Every 2 weeks' },
  skuCases: { '500ml': 1, '250ml': 1 },
  bag: loadSavedBag(),
};

const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

function initHeroDropEngine() {
  const hero = document.getElementById('hero');
  const canvas = document.getElementById('hero-canvas');
  const replayBtn = document.getElementById('replay-drop-btn');
  if (!hero || !canvas) return;
  const ctx = canvas.getContext('2d');
  let width = 0, height = 0, dpr = Math.min(window.devicePixelRatio || 1, 2);

  function resize() {
    width = hero.clientWidth; height = hero.clientHeight;
    dpr = Math.min(window.devicePixelRatio || 1, 2);
    canvas.width = width * dpr; canvas.height = height * dpr;
    ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
  }
  resize();
  window.addEventListener('resize', resize);

  const bubbles = Array.from({ length: 44 }, () => ({
    x: Math.random(), y: Math.random(), r: 1.2 + Math.random() * 2.8,
    speed: 0.0002 + Math.random() * 0.00048, drift: (Math.random() - 0.5) * 0.00022,
    alpha: 0.22 + Math.random() * 0.42, phase: Math.random() * Math.PI * 2,
  }));

  let dropStartTime = performance.now(), impactTriggered = false, ripples = [], droplets = [];
  function triggerSequence() {
    if (prefersReducedMotion) { hero.classList.add('is-revealed'); return; }
    hero.classList.remove('is-revealed');
    dropStartTime = performance.now(); impactTriggered = false; ripples = []; droplets = [];
  }
  replayBtn?.addEventListener('click', triggerSequence);
  triggerSequence();

  function drawSunlitTeardrop(cx, cy, radius, stretch, alpha) {
    ctx.save(); ctx.translate(cx, cy); ctx.scale(1, stretch);
    const grad = ctx.createRadialGradient(-radius * 0.3, -radius * 0.25, radius * 0.1, 0, 0, radius * 1.45);
    grad.addColorStop(0, `rgba(255, 255, 255, ${0.98 * alpha})`);
    grad.addColorStop(0.55, `rgba(166, 236, 251, ${0.88 * alpha})`);
    grad.addColorStop(1, `rgba(12, 141, 181, ${0.32 * alpha})`);
    ctx.beginPath();
    ctx.moveTo(0, -radius * 1.75);
    ctx.bezierCurveTo(radius * 0.88, -radius * 0.45, radius * 1.05, radius * 0.35, 0, radius);
    ctx.bezierCurveTo(-radius * 1.05, radius * 0.35, -radius * 0.88, -radius * 0.45, 0, -radius * 1.75);
    ctx.closePath();
    ctx.shadowColor = 'rgba(255, 255, 255, 0.85)'; ctx.shadowBlur = 18;
    ctx.fillStyle = grad; ctx.fill();
    ctx.restore();
  }

  function frame(now) {
    ctx.clearRect(0, 0, width, height);
    const elapsed = (now - dropStartTime) / 1000;
    const cx = width * 0.5, targetY = height * 0.5;
    if (!prefersReducedMotion && elapsed < 0.94) {
      const t = Math.min(elapsed / 0.88, 1);
      const y = -36 + (targetY + 36) * (t * t * (2.35 - 1.35 * t));
      drawSunlitTeardrop(cx, y, 14 - t * 2, 1 + Math.sin(t * Math.PI) * 0.48, t > 0.86 ? 1 - (t - 0.86) / 0.14 : 1);
    }
    if (!prefersReducedMotion && !impactTriggered && elapsed >= 0.84) {
      impactTriggered = true;
      hero.classList.add('is-revealed');
      ripples.push(
        { start: now, maxR: Math.min(width, height) * 0.44, duration: 1550, width: 2.6 },
        { start: now + 140, maxR: Math.min(width, height) * 0.34, duration: 1450, width: 1.7 }
      );
      for (let i = 0; i < 18; i++) {
        const angle = -Math.PI * (0.15 + Math.random() * 0.7);
        const speed = 2.6 + Math.random() * 4.2;
        droplets.push({ x: cx + (Math.random() - 0.5) * 32, y: targetY + height * 0.14, vx: Math.cos(angle) * speed, vy: Math.sin(angle) * speed - 1.5, r: 2 + Math.random() * 3.2, life: 1 });
      }
    }
    for (let i = ripples.length - 1; i >= 0; i--) {
      const rp = ripples[i], age = now - rp.start;
      if (age < 0) continue;
      const p = age / rp.duration;
      if (p >= 1) { ripples.splice(i, 1); continue; }
      const rx = 20 + rp.maxR * (1 - Math.pow(1 - p, 3));
      ctx.save(); ctx.beginPath(); ctx.ellipse(cx, targetY + height * 0.16, rx, rx * 0.32, 0, 0, Math.PI * 2);
      ctx.strokeStyle = `rgba(255, 255, 255, ${(1 - p) * 0.72})`; ctx.lineWidth = rp.width * (1 - p * 0.45); ctx.stroke(); ctx.restore();
    }
    for (let i = droplets.length - 1; i >= 0; i--) {
      const d = droplets[i]; d.x += d.vx; d.y += d.vy; d.vy += 0.14; d.life -= 0.022;
      if (d.life <= 0) { droplets.splice(i, 1); continue; }
      ctx.beginPath(); ctx.arc(d.x, d.y, d.r * d.life, 0, Math.PI * 2); ctx.fillStyle = `rgba(255, 255, 255, ${0.85 * d.life})`; ctx.fill();
    }
    if (hero.classList.contains('is-revealed')) {
      for (const b of bubbles) {
        b.y -= b.speed; b.x += b.drift + Math.sin(now * 0.0009 + b.phase) * 0.0001;
        if (b.y < -0.04) { b.y = 1.04; b.x = Math.random(); }
        ctx.beginPath(); ctx.arc(b.x * width, b.y * height, b.r, 0, Math.PI * 2);
        ctx.strokeStyle = `rgba(255, 255, 255, ${b.alpha})`; ctx.lineWidth = 1; ctx.stroke();
      }
    }
    requestAnimationFrame(frame);
  }
  requestAnimationFrame(frame);
}

function initScrollChoreography() {
  const nav = document.getElementById('site-nav');
  const hero = document.getElementById('hero');
  const wordLeft = document.getElementById('hero-word-left');
  const wordRight = document.getElementById('hero-word-right');
  const bottleWrap = document.getElementById('hero-bottle-wrap');
  const conduitWrap = document.getElementById('drop-conduit');
  const conduitLeft = document.getElementById('conduit-left');
  const conduitRight = document.getElementById('conduit-right');
  const dropLeft = document.getElementById('drop-left');
  const dropRight = document.getElementById('drop-right');
  const card500 = document.getElementById('card-500ml');
  const card250 = document.getElementById('card-250ml');

  let pathLenLeft = 0, pathLenRight = 0;
  if (conduitLeft && conduitRight) {
    pathLenLeft = conduitLeft.getTotalLength();
    pathLenRight = conduitRight.getTotalLength();
    conduitLeft.style.strokeDasharray = `${pathLenLeft}`;
    conduitLeft.style.strokeDashoffset = `${pathLenLeft}`;
    conduitRight.style.strokeDasharray = `${pathLenRight}`;
    conduitRight.style.strokeDashoffset = `${pathLenRight}`;
  } else {
    card500?.classList.add('is-lit');
    card250?.classList.add('is-lit');
  }

  const storySection = document.getElementById('story');
  const manifesto = document.getElementById('story-manifesto');
  const hi = new Set(['AlkaLyfe', 'Manchester', '2016', 'pH', '9.0+,', 'hydrogen-rich', 'recovery,', 'optimal', 'performance']);
  let storyWords = [];
  if (manifesto) {
    const rawWords = manifesto.textContent.trim().split(/\s+/);
    manifesto.textContent = '';
    storyWords = rawWords.map((word, idx) => {
      const span = document.createElement('span');
      span.className = 'story-word' + (hi.has(word) ? ' is-highlight' : '');
      span.textContent = idx === rawWords.length - 1 ? word : `${word} `;
      manifesto.appendChild(span);
      return span;
    });
  }

  function updateOnScroll() {
    const scrollY = window.scrollY, vh = window.innerHeight;
    if (nav && !nav.classList.contains('is-inner-page')) nav.classList.toggle('is-scrolled', scrollY > 48);
    if (!prefersReducedMotion && hero && wordLeft && wordRight && bottleWrap) {
      const hp = Math.min(Math.max(scrollY / vh, 0), 1.2);
      wordLeft.style.transform = `translate3d(${-hp * 110}px, ${hp * 20}px, 0)`;
      wordRight.style.transform = `translate3d(${hp * 110}px, ${hp * 20}px, 0)`;
      if (hero.classList.contains('is-revealed')) bottleWrap.style.transform = `translate3d(0, ${hp * -24}px, 0) scale(${1 + hp * 0.05})`;
    }
    if (conduitWrap && conduitLeft && conduitRight && dropLeft && dropRight) {
      const rect = conduitWrap.getBoundingClientRect();
      const progress = Math.min(Math.max((vh * 0.9 - rect.top) / (vh * 0.58), 0), 1);
      conduitLeft.style.strokeDashoffset = `${pathLenLeft * (1 - progress)}`;
      conduitRight.style.strokeDashoffset = `${pathLenRight * (1 - progress)}`;
      const ptL = conduitLeft.getPointAtLength(pathLenLeft * progress);
      const ptR = conduitRight.getPointAtLength(pathLenRight * progress);
      dropLeft.setAttribute('cx', ptL.x.toFixed(1)); dropLeft.setAttribute('cy', ptL.y.toFixed(1));
      dropRight.setAttribute('cx', ptR.x.toFixed(1)); dropRight.setAttribute('cy', ptR.y.toFixed(1));
      dropLeft.style.opacity = dropRight.style.opacity = (progress > 0.02 && progress < 0.99) ? '1' : '0';
      if (progress > 0.45 || prefersReducedMotion) { card500?.classList.add('is-lit'); setTimeout(() => card250?.classList.add('is-lit'), 120); }
    }
    if (storySection && storyWords.length > 0) {
      const rect = storySection.getBoundingClientRect();
      const progress = Math.min(Math.max(-rect.top / Math.max(rect.height - vh, 1), 0), 1);
      const litCount = Math.floor(Math.min(Math.max(progress * 1.18 + 0.1, 0), 1) * storyWords.length);
      storyWords.forEach((span, idx) => span.classList.toggle('is-lit', prefersReducedMotion || idx <= litCount));
    }
  }
  let ticking = false;
  window.addEventListener('scroll', () => { if (!ticking) { requestAnimationFrame(() => { updateOnScroll(); ticking = false; }); ticking = true; } }, { passive: true });
  updateOnScroll();

  const revealEls = document.querySelectorAll('.reveal-up');
  if ('IntersectionObserver' in window && !prefersReducedMotion) {
    const obs = new IntersectionObserver((entries) => entries.forEach((e) => { if (e.isIntersecting) { e.target.classList.add('is-visible'); obs.unobserve(e.target); } }), { threshold: 0.1 });
    revealEls.forEach((el) => obs.observe(el));
  } else {
    revealEls.forEach((el) => el.classList.add('is-visible'));
  }
}

function formatGBP(amount) { return `£${Number(amount).toFixed(2)}`; }

async function wpAjax(action, params = {}) {
  const body = new URLSearchParams({ action, nonce: WP_CFG.nonce || '', ...params });
  const res = await fetch(WP_CFG.ajaxUrl, {
    method: 'POST', credentials: 'same-origin',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
    body: body.toString(),
  });
  return res.json();
}

function initShopAndBag() {
  const bagDrawer = document.getElementById('bag-drawer');
  const bagBackdrop = document.getElementById('bag-backdrop');
  const openBagBtn = document.getElementById('open-bag-btn');
  const closeBagBtn = document.getElementById('close-bag-btn');
  const bagCountEl = document.getElementById('nav-bag-count');
  const bagItemsEl = document.getElementById('bag-items');
  const bagSubtotalEl = document.getElementById('bag-subtotal');
  const bagDeliveryEl = document.getElementById('bag-delivery');
  const bagTotalEl = document.getElementById('bag-total');
  const bagShippingText = document.getElementById('bag-shipping-text');
  const bagShippingFill = document.getElementById('bag-shipping-fill');
  const checkoutBtn = document.getElementById('bag-checkout-btn');
  const checkoutToast = document.getElementById('checkout-toast');

  function openBag() { if (!bagDrawer || !bagBackdrop) return; bagBackdrop.hidden = false; bagDrawer.classList.add('is-open'); bagDrawer.setAttribute('aria-hidden', 'false'); document.body.style.overflow = 'hidden'; }
  function closeBag() { if (!bagDrawer || !bagBackdrop) return; bagDrawer.classList.remove('is-open'); bagDrawer.setAttribute('aria-hidden', 'true'); bagBackdrop.hidden = true; document.body.style.overflow = ''; }

  openBagBtn?.addEventListener('click', async () => {
    if (WP_CFG.wcActive && WP_CFG.ajaxUrl) {
      try { const r = await wpAjax('alkalyfe_get_cart'); if (r?.success) { state.bag = r.data.items || []; renderBag(); } } catch (_e) {}
    }
    openBag();
  });
  closeBagBtn?.addEventListener('click', closeBag);
  bagBackdrop?.addEventListener('click', closeBag);
  document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && bagDrawer?.classList.contains('is-open')) closeBag(); });

  function updateSkuDisplay(sku) {
    const product = CATALOG[sku]; if (!product) return;
    const mode = state.skuMode[sku], cases = state.skuCases[sku] || 1;
    const unitCasePrice = mode === 'subscribe' ? Number(product.subscribePrice) : Number(product.onetimePrice);
    const totalPrice = unitCasePrice * cases;
    const perBottle = unitCasePrice / 24;
    document.querySelectorAll(`[data-price-display="${sku}"]`).forEach((el) => { el.textContent = formatGBP(totalPrice); });
    document.querySelectorAll(`[data-price-caption="${sku}"]`).forEach((el) => {
      el.textContent = mode === 'subscribe' ? `£${perBottle.toFixed(2)}/bottle · Free UK delivery` : (cases >= 2 ? `£${perBottle.toFixed(2)}/bottle · Free local delivery` : `£${perBottle.toFixed(2)}/bottle · One-time`);
    });
    document.querySelectorAll(`[data-freq-wrap="${sku}"]`).forEach((el) => { el.hidden = mode !== 'subscribe'; });
    document.querySelectorAll(`[data-add-sku="${sku}"] span`).forEach((el) => {
      const label = sku === '500ml' ? '500ml' : '250ml', plural = cases === 1 ? 'Case' : 'Cases';
      el.textContent = mode === 'subscribe' ? `Subscribe ${cases} × ${label} ${plural} (${formatGBP(totalPrice)})` : `Add ${cases} × ${label} ${plural} to Bag (${formatGBP(totalPrice)})`;
    });
  }

  document.querySelectorAll('.mode-btn').forEach((btn) => {
    btn.addEventListener('click', () => {
      const sku = btn.dataset.sku, mode = btn.dataset.mode;
      state.skuMode[sku] = mode;
      document.querySelectorAll(`.mode-btn[data-sku="${sku}"]`).forEach((b) => { b.classList.toggle('is-active', b.dataset.mode === mode); b.setAttribute('aria-selected', String(b.dataset.mode === mode)); });
      updateSkuDisplay(sku);
    });
  });

  document.querySelectorAll('.pack-qty-btn').forEach((btn) => {
    btn.addEventListener('click', () => {
      const sku = btn.dataset.sku, qty = Number(btn.dataset.cases) || 1;
      state.skuCases[sku] = qty;
      document.querySelectorAll(`.pack-qty-btn[data-sku="${sku}"]`).forEach((b) => b.classList.toggle('is-active', Number(b.dataset.cases) === qty));
      updateSkuDisplay(sku);
    });
  });

  document.querySelectorAll('[data-freq-select]').forEach((s) => s.addEventListener('change', () => { state.skuFreq[s.dataset.freqSelect] = s.value; }));

  async function addItemToBag(sku, mode, freq, qty = 1) {
    const product = CATALOG[sku]; if (!product) return;
    if (WP_CFG.wcActive && WP_CFG.ajaxUrl && product.wcId) {
      try {
        const res = await wpAjax('alkalyfe_add_to_cart', { product_id: String(product.wcId), quantity: String(qty), mode, freq: mode === 'subscribe' ? freq : '' });
        if (res?.success) { state.bag = res.data.items || []; renderBag(); return; }
      } catch (_e) {}
    }
    const key = mode === 'subscribe' ? `${sku}-sub-${freq}` : `${sku}-onetime`;
    const unitPrice = mode === 'subscribe' ? Number(product.subscribePrice) : Number(product.onetimePrice);
    const existing = state.bag.find((i) => i.key === key);
    if (existing) existing.qty += qty;
    else state.bag.push({ key, sku, name: product.name, image: product.image, mode, freq: mode === 'subscribe' ? freq : null, unitPrice, qty });
    saveBag(state.bag);
    if (checkoutToast) checkoutToast.hidden = true;
    renderBag();
  }

  document.querySelectorAll('[data-add-sku]').forEach((btn) => {
    btn.addEventListener('click', async () => {
      const sku = btn.dataset.addSku, span = btn.querySelector('span'), prev = span.textContent;
      span.textContent = 'Adding...';
      await addItemToBag(sku, state.skuMode[sku], state.skuFreq[sku], state.skuCases[sku] || 1);
      btn.classList.add('is-added'); span.textContent = 'Added to Bag';
      setTimeout(() => { btn.classList.remove('is-added'); span.textContent = prev; }, 1000);
      openBag();
    });
  });

  document.querySelectorAll('[data-quick-sub]').forEach((btn) => {
    btn.addEventListener('click', async () => { await addItemToBag(btn.dataset.quickSub, 'subscribe', 'Every 2 weeks', 1); openBag(); });
  });

  async function updateBagQty(key, newQty) {
    if (WP_CFG.wcActive && WP_CFG.ajaxUrl) {
      try { const res = await wpAjax('alkalyfe_update_qty', { cart_key: key, qty: String(Math.max(0, newQty)) }); if (res?.success) { state.bag = res.data.items || []; renderBag(); return; } } catch (_e) {}
    }
    const idx = state.bag.findIndex((i) => i.key === key);
    if (idx !== -1) { if (newQty <= 0) state.bag.splice(idx, 1); else state.bag[idx].qty = newQty; saveBag(state.bag); renderBag(); }
  }

  function renderBag() {
    if (!bagCountEl) return;
    bagCountEl.textContent = String(state.bag.reduce((s, i) => s + i.qty, 0));
    if (!bagItemsEl) return;
    if (state.bag.length === 0) {
      bagItemsEl.innerHTML = `<div class="bag-empty"><span class="eyebrow">Your Bag is Empty</span><p>Choose a 500ml or 250ml case for fresh 9.0+ pH hydrogen-rich hydration.</p></div>`;
      bagSubtotalEl.textContent = '£0.00'; bagDeliveryEl.textContent = '£2.50'; bagTotalEl.textContent = '£0.00';
      bagShippingText.textContent = 'Free UK delivery on orders over £25 or any subscription.'; bagShippingFill.style.width = '0%';
      if (checkoutBtn && checkoutBtn.tagName === 'BUTTON') { checkoutBtn.disabled = true; checkoutBtn.style.opacity = '0.45'; }
      return;
    }
    if (checkoutBtn && checkoutBtn.tagName === 'BUTTON') { checkoutBtn.disabled = false; checkoutBtn.style.opacity = '1'; }
    const subtotal = state.bag.reduce((s, i) => s + i.unitPrice * i.qty, 0);
    const hasSub = state.bag.some((i) => i.mode === 'subscribe');
    const freeDelivery = hasSub || subtotal >= 25;
    const deliveryFee = freeDelivery ? 0 : 2.5;
    bagShippingText.textContent = hasSub ? 'Complimentary UK delivery unlocked with your subscription.' : (subtotal >= 25 ? 'Free local Manchester delivery unlocked (order over £25).' : `Add ${formatGBP(25 - subtotal)} more for Free Local Delivery — or switch to Subscribe.`);
    bagShippingFill.style.width = freeDelivery ? '100%' : `${Math.min((subtotal / 25) * 100, 100)}%`;
    bagSubtotalEl.textContent = formatGBP(subtotal);
    bagDeliveryEl.textContent = freeDelivery ? 'FREE' : formatGBP(deliveryFee);
    bagTotalEl.textContent = formatGBP(subtotal + deliveryFee);

    bagItemsEl.innerHTML = state.bag.map((item) => `
      <div class="bag-item">
        <img src="${item.image}" alt="${item.name}" class="bag-item-img" />
        <div class="bag-item-info">
          <h4>${item.name}</h4>
          <div class="bag-item-meta">${item.mode === 'subscribe' ? `Subscription · ${item.freq || 'Recurring'} · Free Delivery` : 'One-Time Purchase'}</div>
          <div class="bag-item-controls">
            <div class="qty-stepper"><button type="button" data-qty-dec="${item.key}">−</button><span>${item.qty}</span><button type="button" data-qty-inc="${item.key}">+</button></div>
            <span class="bag-item-price">${formatGBP(item.unitPrice * item.qty)}</span>
          </div>
        </div>
      </div>`).join('');

    bagItemsEl.querySelectorAll('[data-qty-inc]').forEach((b) => b.addEventListener('click', () => { const t = state.bag.find((i) => i.key === b.dataset.qtyInc); if (t) updateBagQty(t.key, t.qty + 1); }));
    bagItemsEl.querySelectorAll('[data-qty-dec]').forEach((b) => b.addEventListener('click', () => { const t = state.bag.find((i) => i.key === b.dataset.qtyDec); if (t) updateBagQty(t.key, t.qty - 1); }));
  }

  if (checkoutBtn && checkoutBtn.tagName === 'BUTTON') checkoutBtn.addEventListener('click', () => { if (state.bag.length && checkoutToast) checkoutToast.hidden = false; });
  updateSkuDisplay('500ml'); updateSkuDisplay('250ml');
  if (WP_CFG.wcActive && WP_CFG.ajaxUrl) wpAjax('alkalyfe_get_cart').then((r) => { if (r?.success) { state.bag = r.data.items || []; renderBag(); } }).catch(renderBag);
  else renderBag();
}

function initInteractiveHelpers() {
  document.querySelectorAll('.faq-item').forEach((item) => {
    const btn = item.querySelector('.faq-trigger'), panel = item.querySelector('.faq-panel');
    if (!btn || !panel) return;
    btn.addEventListener('click', () => {
      const open = item.classList.contains('is-open');
      item.closest('.faq-list')?.querySelectorAll('.faq-item').forEach((o) => { o.classList.remove('is-open'); o.querySelector('.faq-trigger')?.setAttribute('aria-expanded', 'false'); const op = o.querySelector('.faq-panel'); if (op) op.style.maxHeight = '0px'; });
      if (!open) { item.classList.add('is-open'); btn.setAttribute('aria-expanded', 'true'); panel.style.maxHeight = `${panel.scrollHeight}px`; }
    });
  });
  const menuBtn = document.getElementById('mobile-menu-btn'), drawer = document.getElementById('mobile-nav-drawer');
  menuBtn?.addEventListener('click', () => { const open = drawer.classList.toggle('is-open'); menuBtn.setAttribute('aria-expanded', String(open)); });
  drawer?.querySelectorAll('a').forEach((a) => a.addEventListener('click', () => { drawer.classList.remove('is-open'); menuBtn?.setAttribute('aria-expanded', 'false'); }));

  const contactForm = document.getElementById('contact-enquiry-form'), contactStatus = document.getElementById('contact-form-status');
  contactForm?.addEventListener('submit', (e) => {
    e.preventDefault();
    if (contactStatus) { contactStatus.hidden = false; contactStatus.textContent = 'Thank you — your enquiry is ready. Connect WPForms / Contact Form 7 or email info@alkalyfe.co.uk (Mon–Fri, 9:00–17:30).'; }
    contactForm.reset();
  });
}

function initPostcodeChecker() {
  const form = document.getElementById('postcode-form'), input = document.getElementById('postcode-input'), result = document.getElementById('postcode-result');
  if (!form || !input || !result) return;
  const localPrefixes = [/^M\d/, /^BL[0-9]/, /^OL[1-9]/, /^SK[1-9]/, /^WA(1[3-5]|3)/, /^WN[2-7]/];
  const ukPostcodePattern = /^[A-Z]{1,2}\d[A-Z\d]?\s*\d?[A-Z]{0,2}$/;
  form.addEventListener('submit', (e) => {
    e.preventDefault();
    const raw = input.value.trim().toUpperCase();
    if (!raw || !ukPostcodePattern.test(raw)) {
      result.innerHTML = `<span class="postcode-badge">Enter a valid UK postcode</span><p class="postcode-detail">Try a postcode like <strong>M1 1AE</strong>, <strong>BL9 5BJ</strong>, or <strong>SW1A 1AA</strong>.</p>`;
      return;
    }
    if (localPrefixes.some((rx) => rx.test(raw))) {
      result.innerHTML = `<span class="postcode-badge">Greater Manchester Local Zone · ${raw}</span><p class="postcode-detail"><strong>Local Van Delivery (Tue &amp; Fri):</strong> Order before 4:00 PM day prior. <strong>FREE over £25</strong> &amp; free on all subscriptions.<br/><strong>48hr Tracked FedEx (£2.50):</strong> Order before 12:00 PM noon.</p>`;
    } else {
      result.innerHTML = `<span class="postcode-badge">UK-Wide Tracked Delivery · ${raw}</span><p class="postcode-detail"><strong>FedEx Tracked (£2.50):</strong> Dispatched within 48 hours (up to <strong>2 working days</strong>) with SMS/email tracking. <strong>FREE on all subscriptions.</strong></p>`;
    }
  });
}

document.addEventListener('DOMContentLoaded', () => {
  initHeroDropEngine();
  initScrollChoreography();
  initShopAndBag();
  initInteractiveHelpers();
  initPostcodeChecker();
});
