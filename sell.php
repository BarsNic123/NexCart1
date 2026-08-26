<?php
$pageTitle = "Sell Old Laptop or MacBook for Instant Cash | Nexcart Kolkata";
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
</head>
<body>

  <!-- Top Announcement Bar -->
  <div class="announcement-bar">
    <div class="container">
      ⚡ <span class="highlight">Sell Your Laptop in 3 Easy Steps</span> • Highest Valuation Guaranteed • Free Doorstep Pickup in Kolkata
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

      <div class="header-search">
        <div class="search-input-wrapper">
          <span class="search-icon-btn">🔍</span>
          <input type="text" id="global-search-input" placeholder="Search refurbished laptops...">
        </div>
        <div class="search-dropdown" id="global-search-dropdown"></div>
      </div>

      <ul class="nav-menu">
        <li><a href="index.php" class="nav-link">Home</a></li>
        <li><a href="shop.php" class="nav-link">Buy Refurbished</a></li>
        <li><a href="sell.php" class="nav-link active">Sell Laptop</a></li>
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
        <button class="mobile-menu-btn" aria-label="Toggle Menu">☰</button>
      </div>
    </div>
  </header>

  <!-- Page Hero -->
  <section style="background:#0f172a;color:#ffffff;padding:50px 0 30px;text-align:center;">
    <div class="container">
      <span class="slide-tag" style="margin-bottom:12px;">Instant Payout • 100% Free Doorstep Pickup</span>
      <h1 style="font-size:36px;font-weight:800;margin-bottom:12px;">Sell Old Laptop & MacBook Online</h1>
      <p style="color:#94a3b8;max-width:600px;margin:0 auto 20px;font-size:16px;">
        Get an accurate instant price quote, select your convenient pickup time, and get paid right on the spot via UPI or Cash!
      </p>
    </div>
  </section>

  <!-- Valuation Calculator Section -->
  <section class="valuation-section" id="sell-calculator" style="margin-top:-20px;border-radius:0;">
    <div class="container">
      <div class="valuation-wrapper">
        <!-- Wizard Card -->
        <div class="valuation-card">
          <div class="wizard-steps">
            <div class="step-item active" id="step-ind-1">
              <div class="step-circle">1</div>
              <div class="step-label">Brand & Type</div>
            </div>
            <div class="step-item" id="step-ind-2">
              <div class="step-circle">2</div>
              <div class="step-label">Specs & Model</div>
            </div>
            <div class="step-item" id="step-ind-3">
              <div class="step-circle">3</div>
              <div class="step-label">Condition</div>
            </div>
            <div class="step-item" id="step-ind-4">
              <div class="step-circle">4</div>
              <div class="step-label">Book Pickup</div>
            </div>
          </div>

          <form id="valuation-wizard">
            <!-- Step 1 -->
            <div class="wizard-step-pane" id="step-pane-1">
              <div class="form-group">
                <label>Select Laptop Brand</label>
                <div class="options-grid">
                  <button type="button" class="option-btn val-option selected" data-prop="brand" data-val="Apple">Apple</button>
                  <button type="button" class="option-btn val-option" data-prop="brand" data-val="Dell">Dell</button>
                  <button type="button" class="option-btn val-option" data-prop="brand" data-val="HP">HP</button>
                  <button type="button" class="option-btn val-option" data-prop="brand" data-val="Lenovo">Lenovo</button>
                  <button type="button" class="option-btn val-option" data-prop="brand" data-val="Asus">Asus</button>
                  <button type="button" class="option-btn val-option" data-prop="brand" data-val="Acer">Acer</button>
                </div>
              </div>
              <div style="text-align:right;margin-top:20px;">
                <button type="button" class="btn-primary val-next-btn" data-next="2">Continue to Specs →</button>
              </div>
            </div>

            <!-- Step 2 -->
            <div class="wizard-step-pane" id="step-pane-2" style="display:none;">
              <div class="form-group">
                <label>Select Processor</label>
                <div class="options-grid">
                  <button type="button" class="option-btn val-option selected" data-prop="processor" data-val="Apple M1">Apple M1 / M2</button>
                  <button type="button" class="option-btn val-option" data-prop="processor" data-val="Intel Core i7">Intel Core i7 / i9</button>
                  <button type="button" class="option-btn val-option" data-prop="processor" data-val="Intel Core i5">Intel Core i5</button>
                  <button type="button" class="option-btn val-option" data-prop="processor" data-val="AMD Ryzen 7">AMD Ryzen 7</button>
                  <button type="button" class="option-btn val-option" data-prop="processor" data-val="AMD Ryzen 5">AMD Ryzen 5</button>
                </div>
              </div>

              <div class="form-group">
                <label>RAM & Storage</label>
                <div class="options-grid">
                  <button type="button" class="option-btn val-option selected" data-prop="ram" data-val="8GB">8GB RAM</button>
                  <button type="button" class="option-btn val-option" data-prop="ram" data-val="16GB">16GB RAM</button>
                  <button type="button" class="option-btn val-option" data-prop="storage" data-val="256GB SSD">256GB SSD</button>
                  <button type="button" class="option-btn val-option" data-prop="storage" data-val="512GB SSD">512GB SSD</button>
                  <button type="button" class="option-btn val-option" data-prop="storage" data-val="1TB SSD">1TB SSD</button>
                </div>
              </div>

              <div style="display:flex;justify-content:space-between;margin-top:20px;">
                <button type="button" class="btn-secondary val-prev-btn" data-prev="1" style="color:#0f172a;border-color:#cbd5e1;">← Back</button>
                <button type="button" class="btn-primary val-next-btn" data-next="3">Continue to Condition →</button>
              </div>
            </div>

            <!-- Step 3 -->
            <div class="wizard-step-pane" id="step-pane-3" style="display:none;">
              <div class="form-group">
                <label>Physical Body Condition</label>
                <div class="options-grid">
                  <button type="button" class="option-btn val-option selected" data-prop="condition" data-val="Flawless">Flawless (No scratches)</button>
                  <button type="button" class="option-btn val-option" data-prop="condition" data-val="Good">Good (Minor signs)</button>
                  <button type="button" class="option-btn val-option" data-prop="condition" data-val="Average">Average (Visible wear)</button>
                </div>
              </div>

              <div class="form-group">
                <label>Functional & Screen Status</label>
                <div class="options-grid">
                  <button type="button" class="option-btn val-option selected" data-prop="functional" data-val="Fully Functional">Fully Functional</button>
                  <button type="button" class="option-btn val-option" data-prop="functional" data-val="Minor Defects">Minor Port/Key Issue</button>
                  <button type="button" class="option-btn val-option" data-prop="functional" data-val="Screen/Battery Issue">Screen or Battery Issue</button>
                </div>
              </div>

              <div style="display:flex;justify-content:space-between;margin-top:20px;">
                <button type="button" class="btn-secondary val-prev-btn" data-prev="2" style="color:#0f172a;border-color:#cbd5e1;">← Back</button>
                <button type="button" class="btn-primary val-next-btn" data-next="4">View Valuation & Schedule →</button>
              </div>
            </div>

            <!-- Step 4 -->
            <div class="wizard-step-pane" id="step-pane-4" style="display:none;">
              <form id="pickup-booking-form">
                <div class="form-row">
                  <div class="form-group">
                    <label>Full Name *</label>
                    <input type="text" id="cust_name" class="form-control" placeholder="e.g. Sourav Roy" required>
                  </div>
                  <div class="form-group">
                    <label>Phone Number (for Pickup OTP) *</label>
                    <input type="tel" id="cust_phone" class="form-control" placeholder="10-digit mobile" required>
                  </div>
                </div>

                <div class="form-row">
                  <div class="form-group">
                    <label>City *</label>
                    <input type="text" id="cust_city" class="form-control" value="Kolkata" required>
                  </div>
                  <div class="form-group">
                    <label>Preferred Pickup Date *</label>
                    <input type="date" id="pickup_date" class="form-control" required>
                  </div>
                </div>

                <div class="form-group">
                  <label>Pickup Time Window</label>
                  <select id="pickup_slot" class="form-control">
                    <option value="10:00 AM - 01:00 PM">Morning (10:00 AM - 01:00 PM)</option>
                    <option value="02:00 PM - 05:00 PM">Afternoon (02:00 PM - 05:00 PM)</option>
                    <option value="05:00 PM - 08:00 PM">Evening (05:00 PM - 08:00 PM)</option>
                  </select>
                </div>

                <div class="form-group">
                  <label>Complete Doorstep Address *</label>
                  <textarea id="cust_address" class="form-control" placeholder="Flat No, Tower, Street, Area, Pincode" required></textarea>
                </div>

                <div style="display:flex;justify-content:space-between;align-items:center;margin-top:20px;">
                  <button type="button" class="btn-secondary val-prev-btn" data-prev="3" style="color:#0f172a;border-color:#cbd5e1;">← Back</button>
                  <button type="submit" id="btn-confirm-pickup" class="btn-primary" style="background:#16a34a;">
                    Confirm Free Doorstep Pickup 🚀
                  </button>
                </div>
              </form>
            </div>
          </form>
        </div>

        <!-- Sidebar -->
        <div>
          <div class="quote-display-box">
            <div class="quote-price-label">Estimated Cash Valuation</div>
            <div class="quote-amount" id="live-quote-amount">₱42,000</div>
            <p id="quote-summary-text" style="font-size:13px;color:#94a3b8;margin-bottom:18px;">Apple (Apple M1, 8GB / 256GB SSD) - Flawless</p>
            <div class="quote-perks">
              <div class="quote-perk"><span>✓</span> 100% Free Doorstep Pickup</div>
              <div class="quote-perk"><span>✓</span> Instant UPI / Cash Payout</div>
              <div class="quote-perk"><span>✓</span> Certified Data Wipe</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Modals and Drawer -->
  <div class="cart-drawer-overlay" id="cart-drawer-overlay"></div>
  <div class="cart-drawer" id="cart-drawer">
    <div class="cart-drawer-head">
      <h3>Your Shopping Cart</h3>
      <button class="close-cart-btn" id="close-cart-btn">✕</button>
    </div>
    <div class="cart-items-body" id="cart-items-body"></div>
    <div class="cart-drawer-foot">
      <div class="cart-subtotal-row">
        <span>Subtotal:</span>
        <span id="cart-drawer-subtotal">₱0</span>
      </div>
      <a href="cart.php" class="btn-primary" style="width:100%;justify-content:center;font-size:14px;">Proceed to Checkout →</a>
    </div>
  </div>

  <div class="modal-overlay" id="pickup-success-modal">
    <div class="modal-box" id="pickup-success-details"></div>
  </div>

  <!-- Footer -->
  <footer class="nexcart-footer">
    <div class="container">
      <div class="footer-bottom">
        <div>© 2026 Nexcart Technologies Pvt. Ltd. All rights reserved.</div>
        <div style="display:flex;gap:16px;">
          <a href="index.php">Home</a>
          <a href="shop.php">Buy Laptop</a>
          <a href="track.php">Track Ticket</a>
          <a href="contact.php">Contact</a>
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
