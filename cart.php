<?php
$pageTitle = "Shopping Cart & Secure Checkout | Nexcart";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo $pageTitle; ?></title>
  <!-- Bootstrap 5 CSS & Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <!-- Custom NexCart Styles -->
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/responsive.css">
  <style>
    .checkout-grid {
      display: grid;
      grid-template-columns: 1.3fr 0.7fr;
      gap: 32px;
      margin: 40px 0;
      align-items: start;
    }
    .checkout-card {
      background: #ffffff;
      border: 1px solid var(--border-light);
      border-radius: var(--radius-md);
      padding: 28px;
      box-shadow: var(--shadow-sm);
    }
    .checkout-table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 24px;
    }
    .checkout-table th, .checkout-table td {
      padding: 12px 14px;
      border-bottom: 1px solid var(--bg-alt);
      font-size: 14px;
    }
    .checkout-table th {
      background: var(--bg-alt);
      font-weight: 700;
      color: var(--text-muted);
      text-align: left;
    }
    @media (max-width: 900px) {
      .checkout-grid {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>
<body>

  <!-- Announcement Bar -->
  <div class="announcement-bar">
    <div class="container">
      🚚 <span class="highlight">Free Express Doorstep Delivery</span> on All Refurbished Laptops • Cash/UPI on Delivery Available
    </div>
  </div>

  <!-- Header -->
  <header class="main-header">
    <div class="container nav-container">
      <a href="index.php" class="brand-logo">
        <div class="logo-icon">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
            <circle cx="9" cy="21" r="1"></circle>
            <circle cx="20" cy="21" r="1"></circle>
            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
          </svg>
        </div>
        NEXCART<span class="dot">.</span>
      </a>

      <ul class="nav-menu">
        <li><a href="index.php" class="nav-link">Home</a></li>
        <li><a href="shop.php" class="nav-link">Buy Refurbished</a></li>
        <li><a href="sell.php" class="nav-link">Sell Laptop</a></li>
        <li><a href="track.php" class="nav-link">Track Status</a></li>
        <li><a href="contact.php" class="nav-link">Contact</a></li>
        <li><a href="login.php" class="nav-link">👤 Login</a></li>
      </ul>

      <div class="nav-actions">
        <a href="sell.php" class="btn-sell-nav">⚡ Sell Device</a>
        <button class="cart-toggle-btn" aria-label="Shopping Cart">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
            <line x1="3" y1="6" x2="21" y2="6"></line>
            <path d="M16 10a4 4 0 0 1-8 0"></path>
          </svg>
          <span class="cart-badge">0</span>
        </button>
      </div>
    </div>
  </header>

  <!-- Page Title -->
  <section style="background:#0f172a;color:#ffffff;padding:36px 0;text-align:center;">
    <div class="container">
      <h1 style="font-size:28px;font-weight:800;margin-bottom:6px;">Shopping Cart & Checkout</h1>
      <p style="color:#94a3b8;font-size:14px;">Review your certified devices and complete your order.</p>
    </div>
  </section>

  <!-- Checkout Container -->
  <div class="container">
    <div class="checkout-grid">
      <!-- Left: Cart Items & Customer Shipping Details -->
      <div>
        <div class="checkout-card" style="margin-bottom:24px;">
          <h3 style="font-size:18px;font-weight:700;margin-bottom:16px;">1. Review Cart Items</h3>
          <div style="overflow-x:auto;">
            <table class="checkout-table">
              <thead>
                <tr>
                  <th>Product</th>
                  <th>Unit Price</th>
                  <th>Quantity</th>
                  <th>Total</th>
                </tr>
              </thead>
              <tbody id="checkout-items-table">
                <!-- Populated via cart.js -->
              </tbody>
            </table>
          </div>

          <div style="display:flex;gap:10px;max-width:380px;">
            <input type="text" id="coupon-code-input" class="form-control" placeholder="Promo code (e.g. NEXCART1000)" style="text-transform:uppercase;">
            <button type="button" class="btn-secondary" onclick="applyCoupon()" style="color:#0f172a;border-color:#cbd5e1;white-space:nowrap;">
              Apply Promo
            </button>
          </div>
        </div>

        <div class="checkout-card">
          <h3 style="font-size:18px;font-weight:700;margin-bottom:16px;">2. Shipping & Contact Information</h3>
          <form id="order-checkout-form" onsubmit="handleOrderCheckout(event)">
            <div class="form-row">
              <div class="form-group">
                <label>Full Name *</label>
                <input type="text" id="order_name" class="form-control" placeholder="e.g. Rahul Verma" required>
              </div>
              <div class="form-group">
                <label>Phone Number *</label>
                <input type="tel" id="order_phone" class="form-control" placeholder="10-digit mobile number" required>
              </div>
            </div>

            <div class="form-group">
              <label>Email Address</label>
              <input type="email" id="order_email" class="form-control" placeholder="for order invoice (optional)">
            </div>

            <div class="form-group">
              <label>Complete Delivery Address *</label>
              <textarea id="order_address" class="form-control" placeholder="Flat No, Building, Street, City, State, Pincode" required></textarea>
            </div>

            <div class="form-group">
              <label>Select Payment Method</label>
              <div style="background:#f8fafc;padding:14px;border-radius:8px;border:1px solid #e2e8f0;">
                <label style="display:flex;align-items:center;gap:8px;font-size:14px;font-weight:600;cursor:pointer;">
                  <input type="radio" name="payment_method" value="Cash / UPI on Delivery" checked>
                  <span>💵 Cash or UPI on Delivery (Pay after inspecting device)</span>
                </label>
              </div>
            </div>

            <div style="margin-top:24px;">
              <button type="submit" id="btn-place-order" class="btn-primary" style="width:100%;justify-content:center;padding:14px;font-size:15px;">
                Place Order (Pay on Delivery) 🚀
              </button>
            </div>
          </form>
        </div>
      </div>

      <!-- Right: Summary Box -->
      <div class="checkout-card">
        <h3 style="font-size:18px;font-weight:700;margin-bottom:16px;">Order Summary</h3>
        <div style="display:flex;justify-content:space-between;padding:10px 0;border-bottom:1px solid #f1f5f9;font-size:14px;">
          <span style="color:#64748b;">Subtotal:</span>
          <span id="summary-subtotal" style="font-weight:600;">₱0</span>
        </div>
        <div style="display:flex;justify-content:space-between;padding:10px 0;border-bottom:1px solid #f1f5f9;font-size:14px;">
          <span style="color:#64748b;">Promo Discount:</span>
          <span id="summary-discount" style="font-weight:600;color:#16a34a;">-₱0</span>
        </div>
        <div style="display:flex;justify-content:space-between;padding:10px 0;border-bottom:1px solid #f1f5f9;font-size:14px;">
          <span style="color:#64748b;">Doorstep Express Shipping:</span>
          <span style="font-weight:600;color:#16a34a;">FREE</span>
        </div>
        <div style="display:flex;justify-content:space-between;padding:16px 0;font-size:18px;font-weight:800;color:#0f172a;">
          <span>Total Amount:</span>
          <span id="summary-total" style="color:#0071e3;">₱0</span>
        </div>

        <div style="background:#f8fafc;padding:16px;border-radius:8px;font-size:12px;color:#64748b;line-height:1.5;margin-top:16px;">
          🛡️ <strong>Nexcart Assurance:</strong><br>
          • 50+ Quality Point Certified<br>
          • Up to 1-Year Comprehensive Warranty<br>
          • 7-Day Easy Replacement Policy
        </div>
      </div>
    </div>
  </div>

  <!-- Order Success Modal -->
  <div class="modal-overlay" id="order-success-modal">
    <div class="modal-box" id="order-success-details"></div>
  </div>

  <!-- Footer -->
  <footer class="nexcart-footer">
    <div class="container">
      <div class="footer-bottom">
        <div>© 2026 Nexcart Technologies Pvt. Ltd. All rights reserved.</div>
        <div style="display:flex;gap:16px;">
          <a href="index.php">Home</a>
          <a href="shop.php">Shop Laptops</a>
          <a href="sell.php">Sell Laptop</a>
          <a href="track.php">Track Order</a>
          <a href="login.php?admin=1" style="color:#64748b;">Staff Portal</a>
        </div>
      </div>
    </div>
  </footer>

  <!-- Bootstrap 5 JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  <script src="js/main.js"></script>
  <script src="js/valuation.js"></script>
  <script src="js/cart.js"></script>
  <script src="js/tracker.js"></script>
</body>
</html>
