/**
 * NexCart - Shopping Cart & Checkout Engine (PHP API + Offline Fallback)
 */

let cart = JSON.parse(localStorage.getItem('nexcart_cart')) || [];
let appliedDiscount = 0;

document.addEventListener('DOMContentLoaded', () => {
  initCartUI();
  renderCartDrawer();
  updateCartBadge();

  if (document.getElementById('checkout-items-table')) {
    renderCheckoutPage();
  }
});

function saveCart() {
  localStorage.setItem('nexcart_cart', JSON.stringify(cart));
  updateCartBadge();
  renderCartDrawer();
  if (document.getElementById('checkout-items-table')) {
    renderCheckoutPage();
  }
}

function updateCartBadge() {
  const count = cart.reduce((total, item) => total + (item.quantity || 1), 0);
  document.querySelectorAll('.cart-badge').forEach(badge => {
    badge.innerText = count;
  });
}

async function addToCart(productId) {
  const products = await loadProductsCache();
  const prod = products.find(p => p.id === productId);
  if (!prod) return;

  const existing = cart.find(item => item.id === productId);
  if (existing) {
    existing.quantity = (existing.quantity || 1) + 1;
  } else {
    cart.push({
      id: prod.id,
      name: prod.name,
      price: prod.price,
      image: prod.image,
      condition: prod.condition,
      warranty: prod.warranty,
      quantity: 1
    });
  }

  saveCart();
  showToast(`Added "${prod.name}" to cart!`);
  openCartDrawer();
}

function updateQuantity(productId, delta) {
  const item = cart.find(i => i.id === productId);
  if (!item) return;

  item.quantity = (item.quantity || 1) + delta;
  if (item.quantity <= 0) {
    removeFromCart(productId);
  } else {
    saveCart();
  }
}

function removeFromCart(productId) {
  cart = cart.filter(i => i.id !== productId);
  saveCart();
  showToast('Item removed from cart.', 'info');
}

function clearCart() {
  cart = [];
  saveCart();
}

/* ==========================================================================
   Mini Cart Drawer UI
   ========================================================================== */
function initCartUI() {
  const toggleBtns = document.querySelectorAll('.cart-toggle-btn');
  const overlay = document.getElementById('cart-drawer-overlay');
  const drawer = document.getElementById('cart-drawer');
  const closeBtn = document.getElementById('close-cart-btn');

  toggleBtns.forEach(btn => {
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      if (overlay && drawer) {
        openCartDrawer();
      } else {
        location.href = typeof nexcartPage === 'function' ? nexcartPage('cart') : 'cart.html';
      }
    });
  });

  if (closeBtn) closeBtn.addEventListener('click', closeCartDrawer);
  if (overlay) overlay.addEventListener('click', closeCartDrawer);
}

function openCartDrawer() {
  const overlay = document.getElementById('cart-drawer-overlay');
  const drawer = document.getElementById('cart-drawer');
  if (overlay && drawer) {
    overlay.classList.add('active');
    drawer.classList.add('active');
    renderCartDrawer();
  }
}

function closeCartDrawer() {
  const overlay = document.getElementById('cart-drawer-overlay');
  const drawer = document.getElementById('cart-drawer');
  if (overlay && drawer) {
    overlay.classList.remove('active');
    drawer.classList.remove('active');
  }
}

function renderCartDrawer() {
  const body = document.getElementById('cart-items-body');
  const subtotalEl = document.getElementById('cart-drawer-subtotal');
  if (!body) return;

  const shopLink = typeof nexcartPage === 'function' ? nexcartPage('shop') : 'shop.html';

  if (cart.length === 0) {
    body.innerHTML = `
      <div style="text-align:center;padding:40px 10px;color:#64748b;">
        <div style="font-size:40px;margin-bottom:12px;">🛒</div>
        <p style="font-weight:600;font-size:15px;">Your cart is empty</p>
        <p style="font-size:13px;margin-top:4px;">Explore our certified refurbished laptops.</p>
        <a href="${shopLink}" class="btn-primary" style="margin-top:20px;font-size:13px;display:inline-block;" onclick="closeCartDrawer()">
          Browse Refurbished Store
        </a>
      </div>
    `;
    if (subtotalEl) subtotalEl.innerText = '₱0';
    return;
  }

  let subtotal = 0;
  body.innerHTML = cart.map(item => {
    const itemTotal = item.price * (item.quantity || 1);
    subtotal += itemTotal;
    return `
      <div class="cart-item-row">
        <img src="${item.image}" alt="${item.name}" class="cart-item-img">
        <div class="cart-item-details">
          <div class="cart-item-title">${item.name}</div>
          <div class="cart-item-price">₱${item.price.toLocaleString('en-PH')}</div>
          <div class="qty-control">
            <button class="qty-btn" onclick="updateQuantity('${item.id}', -1)">-</button>
            <span style="font-size:13px;font-weight:600;min-width:20px;text-align:center;">${item.quantity || 1}</span>
            <button class="qty-btn" onclick="updateQuantity('${item.id}', 1)">+</button>
            <button style="margin-left:auto;background:none;border:none;color:#ef4444;font-size:12px;cursor:pointer;" onclick="removeFromCart('${item.id}')">
              Remove
            </button>
          </div>
        </div>
      </div>
    `;
  }).join('');

  if (subtotalEl) {
    subtotalEl.innerText = `₱${subtotal.toLocaleString('en-PH')}`;
  }
}

/* ==========================================================================
   Dedicated Checkout Page
   ========================================================================== */
function renderCheckoutPage() {
  const tableBody = document.getElementById('checkout-items-table');
  const subtotalEl = document.getElementById('summary-subtotal');
  const discountEl = document.getElementById('summary-discount');
  const totalEl = document.getElementById('summary-total');

  if (!tableBody) return;

  const shopLink = typeof nexcartPage === 'function' ? nexcartPage('shop') : 'shop.html';

  if (cart.length === 0) {
    tableBody.innerHTML = `
      <tr>
        <td colspan="4" style="text-align:center;padding:40px;color:#64748b;">
          Your cart is currently empty. <a href="${shopLink}" style="color:#0071e3;font-weight:700;">Continue Shopping</a>
        </td>
      </tr>
    `;
    if (subtotalEl) subtotalEl.innerText = '₱0';
    if (discountEl) discountEl.innerText = '-₱0';
    if (totalEl) totalEl.innerText = '₱0';
    return;
  }

  let subtotal = 0;
  tableBody.innerHTML = cart.map(item => {
    const itemTotal = item.price * (item.quantity || 1);
    subtotal += itemTotal;
    return `
      <tr>
        <td style="display:flex;align-items:center;gap:12px;">
          <img src="${item.image}" alt="${item.name}" style="width:50px;height:50px;border-radius:6px;object-fit:cover;">
          <div>
            <strong>${item.name}</strong>
            <div style="font-size:11px;color:#64748b;">${item.warranty || '1 Year Nexcart Warranty'}</div>
          </div>
        </td>
        <td>₱${item.price.toLocaleString('en-PH')}</td>
        <td>
          <div class="qty-control" style="margin:0;">
            <button class="qty-btn" onclick="updateQuantity('${item.id}', -1)">-</button>
            <span style="padding:0 8px;font-weight:600;">${item.quantity || 1}</span>
            <button class="qty-btn" onclick="updateQuantity('${item.id}', 1)">+</button>
          </div>
        </td>
        <td style="font-weight:700;color:#0071e3;">₱${itemTotal.toLocaleString('en-PH')}</td>
      </tr>
    `;
  }).join('');

  const finalTotal = Math.max(0, subtotal - appliedDiscount);
  if (subtotalEl) subtotalEl.innerText = `₱${subtotal.toLocaleString('en-PH')}`;
  if (discountEl) discountEl.innerText = `-₱${appliedDiscount.toLocaleString('en-PH')}`;
  if (totalEl) totalEl.innerText = `₱${finalTotal.toLocaleString('en-PH')}`;
}

function applyCoupon() {
  const codeInput = document.getElementById('coupon-code-input');
  if (!codeInput) return;
  const code = codeInput.value.trim().toUpperCase();

  if (code === 'NEXCART1000' || code === 'FIRSTBUY') {
    appliedDiscount = 1000;
    showToast('Promo code applied: ₱1,000 Discount!');
    renderCheckoutPage();
  } else {
    showToast('Invalid promo code. Try "NEXCART1000"', 'error');
  }
}

async function handleOrderCheckout(e) {
  e.preventDefault();

  if (cart.length === 0) {
    showToast('Your cart is empty!', 'error');
    return;
  }

  const name = document.getElementById('order_name').value.trim();
  const email = document.getElementById('order_email').value.trim();
  const phone = document.getElementById('order_phone').value.trim();
  const address = document.getElementById('order_address').value.trim();
  const payment = document.querySelector('input[name="payment_method"]:checked')?.value || 'Cash / UPI on Delivery';

  if (!name || !phone || !address) {
    showToast('Please fill all required shipping fields.', 'error');
    return;
  }

  const subtotal = cart.reduce((sum, i) => sum + i.price * (i.quantity || 1), 0);
  const totalAmount = Math.max(0, subtotal - appliedDiscount);

  const payload = {
    customer_name: name,
    customer_email: email,
    customer_phone: phone,
    shipping_address: address,
    payment_method: payment,
    items: cart,
    discount: appliedDiscount
  };

  const btn = document.getElementById('btn-place-order');
  if (btn) {
    btn.disabled = true;
    btn.innerText = 'Processing Order...';
  }

  try {
    const res = await fetch('api/order.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload)
    });
    const result = await res.json();

    if (result.success) {
      clearCart();
      showOrderSuccessModal(result);
    } else {
      showToast(result.message || 'Error processing order.', 'error');
    }
  } catch (err) {
    // Offline static fallback (no XAMPP/PHP required)
    const orderId = 'NEX-ORD-' + Math.floor(1000 + Math.random() * 9000);
    const now = typeof NexCartStore !== 'undefined' ? NexCartStore.nowString() : new Date().toLocaleString();
    const newOrder = {
      id: orderId,
      timestamp: now,
      customer_name: name,
      customer_email: email,
      customer_phone: phone,
      shipping_address: address,
      payment_method: payment,
      items: JSON.parse(JSON.stringify(cart)),
      subtotal,
      shipping_fee: 0,
      discount: appliedDiscount,
      total_amount: totalAmount,
      status: 'Order Confirmed',
      timeline: [
        { status: 'Order Placed & Confirmed', time: now, done: true },
        { status: '50+ Point Quality Inspection', time: 'In progress', done: true },
        { status: 'Packaging & Dispatch', time: 'Estimated in 24 hrs', done: false },
        { status: 'Delivered to Doorstep', time: 'Estimated 2-3 business days', done: false }
      ]
    };
    if (typeof NexCartStore !== 'undefined') {
      const orders = NexCartStore.getOrders();
      orders.unshift(newOrder);
      NexCartStore.saveOrders(orders);
    }
    clearCart();
    appliedDiscount = 0;
    document.getElementById('order-checkout-form')?.reset();
    showOrderSuccessModal({ success: true, order_id: orderId, total_amount: totalAmount });
  } finally {
    if (btn) {
      btn.disabled = false;
      btn.innerText = 'Place Order (Pay on Delivery) 🚀';
    }
  }
}

function showOrderSuccessModal(data) {
  const modal = document.getElementById('order-success-modal');
  const body = document.getElementById('order-success-details');
  if (!modal || !body) return;

  const trackLink = typeof nexcartPage === 'function' ? nexcartPage('track', `?q=${encodeURIComponent(data.order_id)}`) : `track.html?q=${encodeURIComponent(data.order_id)}`;
  const shopLink = typeof nexcartPage === 'function' ? nexcartPage('shop') : 'shop.html';

  body.innerHTML = `
    <div style="text-align:center;padding:10px 0;">
      <div style="font-size:48px;margin-bottom:12px;">🎉</div>
      <h2 style="font-size:22px;font-weight:800;color:#0f172a;margin-bottom:6px;">Order Placed Successfully!</h2>
      <p style="color:#64748b;font-size:14px;margin-bottom:20px;">We are preparing your certified refurbished device for doorstep delivery.</p>
      
      <div style="background:#f8fafc;border:1px dashed #0071e3;border-radius:12px;padding:18px;text-align:left;margin-bottom:20px;">
        <div style="display:flex;justify-content:space-between;margin-bottom:8px;">
          <span style="color:#64748b;font-size:13px;">Order Number:</span>
          <span style="font-weight:800;color:#0071e3;font-size:14px;">${data.order_id}</span>
        </div>
        <div style="display:flex;justify-content:space-between;margin-bottom:8px;">
          <span style="color:#64748b;font-size:13px;">Total Amount:</span>
          <span style="font-weight:800;color:#0f172a;font-size:16px;">₱${data.total_amount.toLocaleString('en-PH')}</span>
        </div>
        <div style="display:flex;justify-content:space-between;margin-bottom:8px;">
          <span style="color:#64748b;font-size:13px;">Payment Method:</span>
          <span style="font-weight:600;font-size:13px;">Cash / UPI on Delivery</span>
        </div>
        <div style="display:flex;justify-content:space-between;">
          <span style="color:#64748b;font-size:13px;">Estimated Delivery:</span>
          <span style="font-weight:600;font-size:13px;color:#16a34a;">2-3 Business Days</span>
        </div>
      </div>

      <div style="display:flex;gap:12px;justify-content:center;">
        <a href="${trackLink}" class="btn-primary" style="font-size:14px;">
          Track Order Live
        </a>
        <a href="${shopLink}" class="btn-secondary" style="color:#0f172a;border-color:#cbd5e1;font-size:14px;">
          Continue Shopping
        </a>
      </div>
    </div>
  `;

  modal.classList.add('active');
}
