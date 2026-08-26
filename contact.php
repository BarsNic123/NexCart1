<?php
$pageTitle = "Contact Us & Support | Nexcart Kolkata";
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
      💬 <span class="highlight">Customer First Support</span> • Dedicated Technical Help & Inquiries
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
        <li><a href="contact.php" class="nav-link active">Contact</a></li>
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

  <!-- Page Header -->
  <section style="background:#0f172a;color:#ffffff;padding:40px 0;text-align:center;">
    <div class="container">
      <h1 style="font-size:32px;font-weight:800;margin-bottom:8px;">Get in Touch with Nexcart</h1>
      <p style="color:#94a3b8;font-size:15px;">We are here to assist with valuation, warranty, bulk corporate orders, and recycling.</p>
    </div>
  </section>

  <!-- Contact Form & Info -->
  <div class="container" style="margin:40px auto;">
    <div style="display:grid;grid-template-columns:1fr 1.2fr;gap:36px;align-items:start;">
      <!-- Contact Info Card -->
      <div style="background:#ffffff;padding:32px;border-radius:14px;border:1px solid #e2e8f0;box-shadow:var(--shadow-sm);">
        <h3 style="font-size:20px;font-weight:700;margin-bottom:20px;color:#0f172a;">Contact Information</h3>

        <div style="margin-bottom:20px;">
          <div style="font-size:13px;font-weight:700;color:#64748b;text-transform:uppercase;">📍 Headquarters & Testing Lab</div>
          <div style="font-size:14px;font-weight:600;margin-top:4px;color:#0f172a;">
            Nexcart Technologies, Sector V, Salt Lake City, Kolkata, West Bengal - 700091
          </div>
        </div>

        <div style="margin-bottom:20px;">
          <div style="font-size:13px;font-weight:700;color:#64748b;text-transform:uppercase;">📞 Support Helpline</div>
          <div style="font-size:15px;font-weight:700;margin-top:4px;color:#0071e3;">
            +91 98301 12233
          </div>
          <div style="font-size:12px;color:#64748b;">Mon - Sat (10:00 AM to 08:00 PM IST)</div>
        </div>

        <div style="margin-bottom:20px;">
          <div style="font-size:13px;font-weight:700;color:#64748b;text-transform:uppercase;">✉️ Email Support</div>
          <div style="font-size:14px;font-weight:600;margin-top:4px;">
            support@nexcart.in / business@nexcart.in
          </div>
        </div>

        <div style="background:#f8fafc;padding:16px;border-radius:8px;font-size:13px;color:#64748b;">
          💡 <strong>Corporate & Bulk Inquiries:</strong> Looking to sell 5+ office laptops or need refurbished inventory for your startup team? Drop an inquiry for priority wholesale rates.
        </div>
      </div>

      <!-- Contact Form -->
      <div style="background:#ffffff;padding:32px;border-radius:14px;border:1px solid #e2e8f0;box-shadow:var(--shadow-sm);">
        <h3 style="font-size:20px;font-weight:700;margin-bottom:20px;color:#0f172a;">Send us a Message</h3>
        
        <form id="contact-form" onsubmit="handleContactSubmit(event)">
          <div class="form-row">
            <div class="form-group">
              <label>Your Name *</label>
              <input type="text" id="msg_name" class="form-control" placeholder="e.g. Arjun Sen" required>
            </div>
            <div class="form-group">
              <label>Phone Number *</label>
              <input type="tel" id="msg_phone" class="form-control" placeholder="10-digit mobile" required>
            </div>
          </div>

          <div class="form-group">
            <label>Email Address</label>
            <input type="email" id="msg_email" class="form-control" placeholder="name@example.com">
          </div>

          <div class="form-group">
            <label>Subject</label>
            <select id="msg_subject" class="form-control">
              <option value="General Inquiry">General Inquiry</option>
              <option value="Sell Request Help">Sell Request & Pickup Help</option>
              <option value="Warranty / Replacement">Warranty or Replacement Support</option>
              <option value="Bulk Corporate Buyback">Bulk Corporate Buyback</option>
              <option value="Device Recycling">Device Recycling</option>
            </select>
          </div>

          <div class="form-group">
            <label>Message *</label>
            <textarea id="msg_message" class="form-control" style="height:110px;" placeholder="How can we help you today?" required></textarea>
          </div>

          <button type="submit" id="btn-contact-submit" class="btn-primary" style="width:100%;justify-content:center;padding:12px;font-size:15px;">
            Send Inquiry ✉️
          </button>
        </form>
      </div>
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
          <a href="track.php">Track Status</a>
          <a href="login.php?admin=1" style="color:#64748b;">Staff Portal</a>
        </div>
      </div>
    </div>
  </footer>

  <!-- Bootstrap 5 JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  <script src="js/main.js"></script>
  <script src="js/cart.js"></script>
  <script>
    async function handleContactSubmit(e) {
      e.preventDefault();
      const name = document.getElementById('msg_name').value.trim();
      const phone = document.getElementById('msg_phone').value.trim();
      const email = document.getElementById('msg_email').value.trim();
      const subject = document.getElementById('msg_subject').value;
      const message = document.getElementById('msg_message').value.trim();

      const btn = document.getElementById('btn-contact-submit');
      btn.disabled = true;
      btn.innerText = 'Sending...';

      try {
        const res = await fetch('api/contact.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ name, phone, email, subject, message })
        });
        const data = await res.json();
        if (data.success) {
          showToast(data.message);
          document.getElementById('contact-form').reset();
        } else {
          showToast(data.message, 'error');
        }
      } catch (err) {
        showToast('Error sending message.', 'error');
      } finally {
        btn.disabled = false;
        btn.innerText = 'Send Inquiry ✉️';
      }
    }
  </script>
</body>
</html>
