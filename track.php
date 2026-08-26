<?php
$pageTitle = "Track Order & Sell Pickup Status | Nexcart";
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

  <!-- Top Bar -->
  <div class="announcement-bar">
    <div class="container">
      📍 <span class="highlight">Real-Time Status Tracking</span> • Check your Pickup Ticket or Store Order Progress Instantly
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
          <input type="text" id="global-search-input" placeholder="Search refurbished MacBooks, Dell XPS, ThinkPad...">
        </div>
        <div class="search-dropdown" id="global-search-dropdown"></div>
      </div>

      <ul class="nav-menu">
        <li><a href="index.php" class="nav-link">Home</a></li>
        <li><a href="shop.php" class="nav-link">Buy Refurbished</a></li>
        <li><a href="sell.php" class="nav-link">Sell Laptop</a></li>
        <li><a href="track.php" class="nav-link active">Track Status</a></li>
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

  <!-- Tracker Section -->
  <div class="container">
    <div class="tracker-wrapper">
      <div class="tracker-search-box" style="text-align:center;">
        <h1 style="font-size:26px;font-weight:800;margin-bottom:8px;">Track Your Order or Pickup Request</h1>
        <p style="color:#64748b;font-size:14px;margin-bottom:24px;">
          Enter your Order ID (e.g. <code>NEX-ORD-1042</code>), Pickup Ticket (e.g. <code>NEX-SELL-8921</code>), or Phone Number.
        </p>

        <form id="tracker-search-form" style="display:flex;gap:10px;max-width:560px;margin:0 auto;">
          <input type="text" id="tracker-query-input" class="form-control" placeholder="Enter Order ID, Ticket ID, or Phone..." style="height:48px;font-size:15px;" required>
          <button type="submit" class="btn-primary" style="height:48px;padding:0 24px;white-space:nowrap;">
            Track Now 🔍
          </button>
        </form>
      </div>

      <!-- Results Container -->
      <div id="tracker-results-container">
        <div style="text-align:center;padding:40px;background:#ffffff;border-radius:12px;border:1px solid #e2e8f0;color:#64748b;">
          <p style="font-size:15px;font-weight:600;">Ready to track!</p>
          <p style="font-size:13px;margin-top:4px;">Try sample IDs: <code>NEX-SELL-8921</code> or <code>NEX-ORD-1042</code> or search by your phone number.</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Cart Drawer -->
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

  <!-- Footer -->
  <footer class="nexcart-footer">
    <div class="container">
      <div class="footer-bottom">
        <div>© 2026 Nexcart Technologies Pvt. Ltd. All rights reserved.</div>
        <div style="display:flex;gap:16px;">
          <a href="index.php">Home</a>
          <a href="shop.php">Shop Laptops</a>
          <a href="sell.php">Sell Laptop</a>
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
