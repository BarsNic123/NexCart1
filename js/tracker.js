/**
 * NexCart - Order & Pickup Ticket Real-Time Tracker (PHP API + Offline Fallback)
 */

document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('tracker-search-form');
  if (form) {
    form.addEventListener('submit', (e) => {
      e.preventDefault();
      const q = document.getElementById('tracker-query-input').value.trim();
      if (q) performTracking(q);
    });
  }

  const urlParams = new URLSearchParams(window.location.search);
  const initialQ = urlParams.get('q');
  if (initialQ) {
    const input = document.getElementById('tracker-query-input');
    if (input) input.value = initialQ;
    performTracking(initialQ);
  }
});

async function performTracking(query) {
  const container = document.getElementById('tracker-results-container');
  if (!container) return;

  container.innerHTML = `
    <div style="text-align:center;padding:40px;color:#64748b;">
      <div style="font-size:24px;margin-bottom:8px;">🔍</div>
      <p>Searching records for "<strong>${query}</strong>"...</p>
    </div>
  `;

  let data = null;

  try {
    const res = await fetch(`api/track.php?q=${encodeURIComponent(query)}`);
    data = await res.json();
  } catch (err) {
    // Offline static fallback using NexCartStore (localStorage + demo records)
    const qLower = query.toLowerCase();
    const allOrders = typeof NexCartStore !== 'undefined' ? NexCartStore.getOrders() : [];
    const allSells = typeof NexCartStore !== 'undefined' ? NexCartStore.getSellRequests() : [];

    const matchedOrders = allOrders.filter(o =>
      (o.id || '').toLowerCase().includes(qLower) ||
      (o.customer_phone || '').toLowerCase().includes(qLower) ||
      (o.customer_name || '').toLowerCase().includes(qLower)
    );
    const matchedSells = allSells.filter(s =>
      (s.id || '').toLowerCase().includes(qLower) ||
      (s.customer_phone || '').toLowerCase().includes(qLower) ||
      (s.customer_name || '').toLowerCase().includes(qLower)
    );

    if (matchedOrders.length > 0 || matchedSells.length > 0) {
      data = { success: true, orders: matchedOrders, sell_requests: matchedSells };
    } else {
      data = {
        success: false,
        message: `No order or pickup ticket matched "${query}". Try sample IDs like NEX-ORD-1042 or NEX-SELL-8921.`
      };
    }
  }

  if (!data || !data.success) {
    container.innerHTML = `
      <div style="background:#fef2f2;border:1px solid #fecaca;color:#991b1b;padding:24px;border-radius:12px;text-align:center;">
        <h3 style="font-size:16px;font-weight:700;margin-bottom:6px;">No Records Found</h3>
        <p style="font-size:14px;">${data?.message || 'Unable to find matching records.'}</p>
      </div>
    `;
    return;
  }

  let html = '';
  if (data.orders && data.orders.length > 0) {
    data.orders.forEach(order => { html += renderOrderCard(order); });
  }
  if (data.sell_requests && data.sell_requests.length > 0) {
    data.sell_requests.forEach(sell => { html += renderSellCard(sell); });
  }
  container.innerHTML = html;
}

function renderOrderCard(order) {
  const itemsHtml = order.items.map(item => `
    <div style="display:flex;align-items:center;gap:10px;margin-top:6px;">
      <img src="${item.image}" alt="${item.name}" style="width:36px;height:36px;border-radius:4px;object-fit:cover;">
      <span style="font-size:13px;font-weight:600;">${item.name} (x${item.quantity || 1})</span>
    </div>
  `).join('');

  return `
    <div class="timeline-container" style="margin-bottom:24px;">
      <div style="display:flex;justify-content:space-between;align-items:flex-start;border-bottom:1px solid #f1f5f9;padding-bottom:16px;margin-bottom:20px;flex-wrap:wrap;gap:10px;">
        <div>
          <span class="status-badge scheduled" style="background:#e0f2fe;color:#0284c7;margin-bottom:6px;">🛍️ Product Purchase Order</span>
          <h3 style="font-size:18px;font-weight:800;color:#0f172a;">${order.id}</h3>
          <div style="font-size:12px;color:#64748b;">Placed on: ${order.timestamp}</div>
        </div>
        <div style="text-align:right;">
          <div style="font-size:12px;color:#64748b;">Total Amount</div>
          <div style="font-size:20px;font-weight:800;color:#0071e3;">₱${order.total_amount.toLocaleString('en-PH')}</div>
        </div>
      </div>

      <div style="display:grid;grid-template-columns:1.2fr 1fr;gap:24px;margin-bottom:24px;">
        <div>
          <h4 style="font-size:13px;font-weight:700;color:#64748b;text-transform:uppercase;margin-bottom:8px;">Ordered Items</h4>
          ${itemsHtml}
        </div>
        <div style="font-size:13px;background:#f8fafc;padding:12px;border-radius:8px;">
          <div><strong>Recipient:</strong> ${order.customer_name} (${order.customer_phone})</div>
          <div style="margin-top:4px;"><strong>Shipping Address:</strong> ${order.shipping_address}</div>
          <div style="margin-top:4px;"><strong>Payment Method:</strong> ${order.payment_method}</div>
        </div>
      </div>

      <h4 style="font-size:14px;font-weight:700;margin-bottom:16px;">Tracking Timeline</h4>
      <div class="timeline-steps">
        ${renderTimelineSteps(order.timeline)}
      </div>
    </div>
  `;
}

function renderSellCard(sell) {
  return `
    <div class="timeline-container" style="margin-bottom:24px;">
      <div style="display:flex;justify-content:space-between;align-items:flex-start;border-bottom:1px solid #f1f5f9;padding-bottom:16px;margin-bottom:20px;flex-wrap:wrap;gap:10px;">
        <div>
          <span class="status-badge scheduled" style="background:#fef3c7;color:#b45309;margin-bottom:6px;">📦 Old Device Sell Ticket</span>
          <h3 style="font-size:18px;font-weight:800;color:#0f172a;">${sell.id}</h3>
          <div style="font-size:12px;color:#64748b;">Submitted on: ${sell.timestamp}</div>
        </div>
        <div style="text-align:right;">
          <div style="font-size:12px;color:#64748b;">Estimated Payout</div>
          <div style="font-size:20px;font-weight:800;color:#16a34a;">₱${sell.estimated_quote.toLocaleString('en-PH')}</div>
        </div>
      </div>

      <div style="display:grid;grid-template-columns:1.2fr 1fr;gap:24px;margin-bottom:24px;">
        <div>
          <h4 style="font-size:13px;font-weight:700;color:#64748b;text-transform:uppercase;margin-bottom:8px;">Device Details</h4>
          <div style="font-size:14px;font-weight:700;color:#0f172a;">${sell.brand} ${sell.model}</div>
          <div style="font-size:12px;color:#64748b;margin-top:2px;">Specs: ${sell.processor} • ${sell.ram_storage}</div>
          <div style="font-size:12px;color:#64748b;margin-top:2px;">Condition: ${sell.condition} (${sell.functional_status})</div>
        </div>
        <div style="font-size:13px;background:#f8fafc;padding:12px;border-radius:8px;">
          <div><strong>Customer:</strong> ${sell.customer_name} (${sell.customer_phone})</div>
          <div style="margin-top:4px;"><strong>Pickup Date:</strong> ${sell.pickup_date} (${sell.pickup_slot})</div>
          <div style="margin-top:4px;"><strong>Pickup Address:</strong> ${sell.customer_address}, ${sell.customer_city}</div>
        </div>
      </div>

      <h4 style="font-size:14px;font-weight:700;margin-bottom:16px;">Pickup Status Timeline</h4>
      <div class="timeline-steps">
        ${renderTimelineSteps(sell.timeline)}
      </div>
    </div>
  `;
}

function renderTimelineSteps(timeline) {
  if (!timeline || !Array.isArray(timeline)) return '';
  return timeline.map((step, idx) => {
    const isDone = step.done === true;
    const isCurrent = !isDone && (idx === 0 || timeline[idx - 1]?.done === true);
    const cls = isDone ? 'timeline-step done' : isCurrent ? 'timeline-step current' : 'timeline-step';
    const icon = isDone ? '✓' : idx + 1;

    return `
      <div class="${cls}">
        <div class="step-marker">${icon}</div>
        <div class="step-content">
          <h4>${step.status}</h4>
          <p>${step.time}</p>
        </div>
      </div>
    `;
  }).join('');
}
