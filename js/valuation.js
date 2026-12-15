/**
 * NexCart - Interactive Laptop Valuation Engine & Pickup Scheduler (PHP API + Offline Fallback)
 */

let valuationState = {
  step: 1,
  brand: 'Apple',
  processor: 'Apple M1',
  ram: '8GB',
  storage: '256GB SSD',
  condition: 'Flawless',
  functional: 'Fully Functional',
  calculatedQuote: 42000
};

const BASE_PRICES = {
  'Apple': { 'Apple M1': 42000, 'Apple M2': 58000, 'Intel Core i7': 28000, 'Intel Core i5': 22000 },
  'Dell': { 'Intel Core i7': 34000, 'Intel Core i5': 24000, 'AMD Ryzen 7': 30000, 'AMD Ryzen 5': 21000 },
  'HP': { 'Intel Core i7': 31000, 'Intel Core i5': 22000, 'AMD Ryzen 7': 28000, 'AMD Ryzen 5': 19500 },
  'Lenovo': { 'Intel Core i7': 33000, 'Intel Core i5': 23500, 'AMD Ryzen 7': 31000, 'AMD Ryzen 5': 20500 },
  'Asus': { 'Intel Core i7': 35000, 'Intel Core i5': 23000, 'AMD Ryzen 7': 32000, 'AMD Ryzen 5': 20000 },
  'Acer': { 'Intel Core i7': 29000, 'Intel Core i5': 21000, 'AMD Ryzen 7': 27000, 'AMD Ryzen 5': 18500 },
  'Other': { 'Intel Core i7': 25000, 'Intel Core i5': 18000, 'AMD Ryzen 7': 23000, 'AMD Ryzen 5': 16000 }
};

document.addEventListener('DOMContentLoaded', () => {
  initValuationWizard();
});

function initValuationWizard() {
  const wizardForm = document.getElementById('valuation-wizard');
  if (!wizardForm) return;

  // Handle Option Clicks
  document.querySelectorAll('.val-option').forEach(btn => {
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      const parent = btn.closest('.options-grid');
      const prop = btn.dataset.prop;
      const value = btn.dataset.val;

      parent.querySelectorAll(`.val-option[data-prop="${prop}"]`).forEach(b => b.classList.remove('selected'));
      btn.classList.add('selected');

      valuationState[prop] = value;
      recalculateQuote();
    });
  });

  // Handle Step Navigation
  document.querySelectorAll('.val-next-btn').forEach(btn => {
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      const nextStep = parseInt(btn.dataset.next, 10);
      goToStep(nextStep);
    });
  });

  document.querySelectorAll('.val-prev-btn').forEach(btn => {
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      const prevStep = parseInt(btn.dataset.prev, 10);
      goToStep(prevStep);
    });
  });

  // Handle Pickup Booking Submission
  const bookingForm = document.getElementById('pickup-booking-form');
  if (bookingForm) {
    bookingForm.addEventListener('submit', handlePickupBooking);
  }
  const confirmBtn = document.getElementById('btn-confirm-pickup');
  if (confirmBtn) {
    confirmBtn.addEventListener('click', (e) => {
      e.preventDefault();
      handlePickupBooking(e);
    });
  }

  // Pre-fill tomorrow's date
  const dateInput = document.getElementById('pickup_date');
  if (dateInput) {
    const tomorrow = new Date();
    tomorrow.setDate(tomorrow.getDate() + 1);
    dateInput.value = tomorrow.toISOString().split('T')[0];
    dateInput.min = tomorrow.toISOString().split('T')[0];
  }

  // Support ?brand= URL param (e.g. from Sell MacBook button)
  const params = new URLSearchParams(window.location.search);
  const preBrand = params.get('brand');
  if (preBrand) {
    const matchBtn = document.querySelector(`.val-option[data-prop="brand"][data-val="${preBrand}"]`);
    if (matchBtn) {
      matchBtn.closest('.options-grid').querySelectorAll('.val-option').forEach(b => b.classList.remove('selected'));
      matchBtn.classList.add('selected');
      valuationState.brand = preBrand;
    }
  }

  recalculateQuote();
}

function selectBrandQuick(brandName) {
  valuationState.brand = brandName;
  const brandOption = document.querySelector(`.val-option[data-prop="brand"][data-val="${brandName}"]`);
  if (brandOption) {
    const parent = brandOption.closest('.options-grid');
    parent.querySelectorAll('.val-option').forEach(b => b.classList.remove('selected'));
    brandOption.classList.add('selected');
  }
  recalculateQuote();
  goToStep(2);
  const valSection = document.getElementById('sell-calculator');
  if (valSection) {
    valSection.scrollIntoView({ behavior: 'smooth' });
  }
}

function goToStep(stepNum) {
  valuationState.step = stepNum;

  document.querySelectorAll('.step-item').forEach((item, idx) => {
    const s = idx + 1;
    item.classList.remove('active', 'completed');
    if (s === stepNum) {
      item.classList.add('active');
    } else if (s < stepNum) {
      item.classList.add('completed');
    }
  });

  document.querySelectorAll('.wizard-step-pane').forEach(pane => {
    pane.style.display = 'none';
  });

  const activePane = document.getElementById(`step-pane-${stepNum}`);
  if (activePane) {
    activePane.style.display = 'block';
  }

  recalculateQuote();
}

function recalculateQuote() {
  const brandObj = BASE_PRICES[valuationState.brand] || BASE_PRICES['Other'];
  let base = brandObj[valuationState.processor] || 25000;

  if (valuationState.ram === '16GB' || valuationState.ram === '32GB') base += 5000;
  if (valuationState.storage === '512GB SSD') base += 3500;
  if (valuationState.storage === '1TB SSD') base += 7000;

  if (valuationState.condition === 'Flawless') base *= 1.0;
  else if (valuationState.condition === 'Good') base *= 0.88;
  else if (valuationState.condition === 'Average') base *= 0.72;

  if (valuationState.functional === 'Minor Defects') base *= 0.80;
  else if (valuationState.functional === 'Screen/Battery Issue') base *= 0.60;

  const finalQuote = Math.round(base / 100) * 100;
  valuationState.calculatedQuote = finalQuote;

  const quoteDisplay = document.getElementById('live-quote-amount');
  if (quoteDisplay) {
    quoteDisplay.innerText = `₱${finalQuote.toLocaleString('en-PH')}`;
  }

  const quoteSummary = document.getElementById('quote-summary-text');
  if (quoteSummary) {
    quoteSummary.innerText = `${valuationState.brand} (${valuationState.processor}, ${valuationState.ram}/${valuationState.storage}) - ${valuationState.condition}`;
  }
}

async function handlePickupBooking(e) {
  if (e && e.preventDefault) e.preventDefault();

  const name = document.getElementById('cust_name').value.trim();
  const phone = document.getElementById('cust_phone').value.trim();
  const city = document.getElementById('cust_city').value.trim() || 'Kolkata';
  const address = document.getElementById('cust_address').value.trim();
  const date = document.getElementById('pickup_date').value;
  const slot = document.getElementById('pickup_slot').value;

  if (!name || !phone || !address) {
    showToast('Please fill out all required booking fields.', 'error');
    return;
  }

  const payload = {
    brand: valuationState.brand,
    model: `${valuationState.brand} Laptop`,
    processor: valuationState.processor,
    ram_storage: `${valuationState.ram} / ${valuationState.storage}`,
    condition: valuationState.condition,
    functional_status: valuationState.functional,
    estimated_quote: valuationState.calculatedQuote,
    customer_name: name,
    customer_phone: phone,
    customer_city: city,
    customer_address: address,
    pickup_date: date,
    pickup_slot: slot
  };

  const submitBtn = document.getElementById('btn-confirm-pickup');
  if (submitBtn) {
    submitBtn.disabled = true;
    submitBtn.innerText = 'Scheduling Pickup...';
  }

  try {
    const res = await fetch('api/sell_request.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload)
    });
    const result = await res.json();

    if (result.success) {
      showPickupConfirmation(result);
      document.getElementById('pickup-booking-form')?.reset();
    } else {
      showToast(result.message || 'Error booking pickup. Please try again.', 'error');
    }
  } catch (err) {
    // Offline static fallback (no XAMPP/PHP required)
    const ticketId = 'NEX-SELL-' + Math.floor(1000 + Math.random() * 9000);
    const now = typeof NexCartStore !== 'undefined' ? NexCartStore.nowString() : new Date().toLocaleString();
    const newSell = {
      id: ticketId,
      timestamp: now,
      ...payload,
      status: 'Pickup Scheduled',
      timeline: [
        { status: 'Request Received', time: now, done: true },
        { status: 'Pickup Scheduled', time: `${date} (${slot})`, done: true },
        { status: 'Quality Inspection', time: 'Pending', done: false },
        { status: 'Instant Payment Dispatched', time: 'Pending', done: false }
      ]
    };
    if (typeof NexCartStore !== 'undefined') {
      const list = NexCartStore.getSellRequests();
      list.unshift(newSell);
      NexCartStore.saveSellRequests(list);
    }
    showPickupConfirmation({
      success: true,
      ticket_id: ticketId,
      estimated_quote: payload.estimated_quote,
      pickup_date: date,
      pickup_slot: slot
    });
    document.getElementById('cust_name').value = '';
    document.getElementById('cust_phone').value = '';
    document.getElementById('cust_address').value = '';
  } finally {
    if (submitBtn) {
      submitBtn.disabled = false;
      submitBtn.innerText = 'Confirm Free Doorstep Pickup 🚀';
    }
  }
}

function showPickupConfirmation(data) {
  const modal = document.getElementById('pickup-success-modal');
  const body = document.getElementById('pickup-success-details');
  if (!modal || !body) return;

  const trackLink = typeof nexcartPage === 'function' ? nexcartPage('track', `?q=${encodeURIComponent(data.ticket_id)}`) : `track.html?q=${encodeURIComponent(data.ticket_id)}`;

  body.innerHTML = `
    <div style="text-align:center;padding:10px 0;">
      <div style="font-size:48px;margin-bottom:12px;">🎉</div>
      <h2 style="font-size:22px;font-weight:800;color:#0f172a;margin-bottom:6px;">Pickup Scheduled Successfully!</h2>
      <p style="color:#64748b;font-size:14px;margin-bottom:20px;">Your ticket reference is ready. Our executive will arrive at your address.</p>
      
      <div style="background:#f8fafc;border:1px dashed #0071e3;border-radius:12px;padding:18px;text-align:left;margin-bottom:20px;">
        <div style="display:flex;justify-content:space-between;margin-bottom:8px;">
          <span style="color:#64748b;font-size:13px;">Ticket Reference:</span>
          <span style="font-weight:800;color:#0071e3;font-size:14px;">${data.ticket_id}</span>
        </div>
        <div style="display:flex;justify-content:space-between;margin-bottom:8px;">
          <span style="color:#64748b;font-size:13px;">Estimated Payout:</span>
          <span style="font-weight:800;color:#16a34a;font-size:16px;">₱${data.estimated_quote.toLocaleString('en-PH')}</span>
        </div>
        <div style="display:flex;justify-content:space-between;margin-bottom:8px;">
          <span style="color:#64748b;font-size:13px;">Pickup Date & Time:</span>
          <span style="font-weight:600;font-size:13px;">${data.pickup_date} (${data.pickup_slot})</span>
        </div>
        <div style="display:flex;justify-content:space-between;">
          <span style="color:#64748b;font-size:13px;">Payment Method:</span>
          <span style="font-weight:600;font-size:13px;color:#0f172a;">Instant UPI / Bank Transfer</span>
        </div>
      </div>

      <div style="display:flex;gap:12px;justify-content:center;">
        <a href="${trackLink}" class="btn-primary" style="font-size:14px;">
          Track Ticket Status
        </a>
        <button class="btn-secondary" onclick="closeModal('pickup-success-modal')" style="color:#0f172a;border-color:#cbd5e1;font-size:14px;">
          Close
        </button>
      </div>
    </div>
  `;

  modal.classList.add('active');
}
