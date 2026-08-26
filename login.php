<?php
session_start();
$pageTitle = "Login & Account | Nexcart";

// If already logged in as admin, redirect to admin.php
if (isset($_GET['admin']) && !empty($_SESSION['nexcart_admin_logged_in'])) {
    header('Location: admin.php');
    exit;
}

$isAdminTab = isset($_GET['admin']) || isset($_GET['role']) && $_GET['role'] === 'admin';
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
  <!-- Custom Styles -->
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/responsive.css">
  <style>
    .auth-wrapper {
      min-height: calc(100vh - 200px);
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 40px 15px;
    }
    .auth-card {
      background: #ffffff;
      border: 1px solid var(--border-light);
      border-radius: var(--radius-md);
      box-shadow: var(--shadow-md);
      width: 100%;
      max-width: 480px;
      padding: 32px;
    }
    .auth-tabs .nav-link {
      font-weight: 700;
      font-size: 14px;
      color: var(--text-muted);
      border: none;
      padding: 10px 16px;
      border-radius: var(--radius-sm);
    }
    .auth-tabs .nav-link.active {
      color: #ffffff;
      background: var(--primary);
    }
    .admin-badge-indicator {
      background: #0f172a;
      color: var(--accent-cyan);
      font-size: 11px;
      padding: 4px 8px;
      border-radius: 4px;
      font-weight: 700;
      display: inline-block;
      margin-bottom: 12px;
    }
  </style>
</head>
<body>

  <!-- Top Announcement Bar -->
  <div class="announcement-bar">
    <div class="container">
      🔒 <span class="highlight">NexCart Secure Authentication</span> • Instant Payouts & Certified Refurbished Warranty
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
        <li><a href="login.php" class="nav-link active">👤 Login</a></li>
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

  <!-- Login Main Section -->
  <div class="auth-wrapper">
    <div class="auth-card">
      <div class="text-center mb-4">
        <div style="font-size:36px;margin-bottom:6px;">⚡</div>
        <h2 style="font-size:24px;font-weight:800;color:#0f172a;">Welcome to Nexcart</h2>
        <p style="color:#64748b;font-size:13px;">Manage your refurbished orders and pickup tickets</p>
      </div>

      <!-- Auth Navigation Tabs -->
      <ul class="nav nav-pills auth-tabs nav-fill mb-4" id="authTab" role="tablist">
        <li class="nav-item" role="presentation">
          <button class="nav-link <?php echo !$isAdminTab ? 'active' : ''; ?>" id="customer-login-tab" data-bs-toggle="pill" data-bs-target="#customer-login" type="button" role="tab">Customer Login</button>
        </li>
        <li class="nav-item" role="presentation">
          <button class="nav-link" id="register-tab" data-bs-toggle="pill" data-bs-target="#register" type="button" role="tab">Sign Up</button>
        </li>
        <li class="nav-item" role="presentation">
          <button class="nav-link <?php echo $isAdminTab ? 'active' : ''; ?>" id="admin-login-tab" data-bs-toggle="pill" data-bs-target="#admin-login" type="button" role="tab">Admin Portal</button>
        </li>
      </ul>

      <div class="tab-content" id="authTabContent">
        <!-- 1. Customer Login -->
        <div class="tab-pane fade <?php echo !$isAdminTab ? 'show active' : ''; ?>" id="customer-login" role="tabpanel">
          <form id="customer-login-form" onsubmit="handleCustomerLogin(event)">
            <div class="form-group mb-3">
              <label class="form-label" style="font-size:13px;font-weight:600;">Email or Phone Number</label>
              <input type="text" id="cust_email_phone" class="form-control" placeholder="e.g. sourav@example.com" required>
            </div>
            <div class="form-group mb-3">
              <div class="d-flex justify-content-between">
                <label class="form-label" style="font-size:13px;font-weight:600;">Password</label>
                <a href="#" style="font-size:12px;color:#0071e3;" onclick="showToast('Password reset link sent to registered email!')">Forgot?</a>
              </div>
              <input type="password" id="cust_password" class="form-control" placeholder="••••••••" required>
            </div>
            <button type="submit" id="btn-cust-login" class="btn-primary w-100 justify-content-center py-2 mb-3">
              Sign In to Nexcart →
            </button>
            <div style="background:#f8fafc;padding:10px;border-radius:6px;font-size:12px;color:#64748b;text-align:center;">
              💡 <em>Demo User:</em> <code>sourav@example.com</code> / <code>password123</code>
            </div>
          </form>
        </div>

        <!-- 2. Customer Registration -->
        <div class="tab-pane fade" id="register" role="tabpanel">
          <form id="customer-register-form" onsubmit="handleCustomerRegister(event)">
            <div class="form-group mb-3">
              <label class="form-label" style="font-size:13px;font-weight:600;">Full Name *</label>
              <input type="text" id="reg_name" class="form-control" placeholder="e.g. Ananya Sen" required>
            </div>
            <div class="form-group mb-3">
              <label class="form-label" style="font-size:13px;font-weight:600;">Email Address *</label>
              <input type="email" id="reg_email" class="form-control" placeholder="name@example.com" required>
            </div>
            <div class="form-group mb-3">
              <label class="form-label" style="font-size:13px;font-weight:600;">Phone Number *</label>
              <input type="tel" id="reg_phone" class="form-control" placeholder="10-digit mobile" required>
            </div>
            <div class="form-group mb-3">
              <label class="form-label" style="font-size:13px;font-weight:600;">Create Password *</label>
              <input type="password" id="reg_password" class="form-control" placeholder="At least 6 characters" required>
            </div>
            <button type="submit" id="btn-cust-register" class="btn-primary w-100 justify-content-center py-2">
              Create My Account 🚀
            </button>
          </form>
        </div>

        <!-- 3. Admin / Staff Portal -->
        <div class="tab-pane fade <?php echo $isAdminTab ? 'show active' : ''; ?>" id="admin-login" role="tabpanel">
          <div class="text-center">
            <span class="admin-badge-indicator">🛡️ Restricted Founder & Staff Access</span>
          </div>
          <p style="font-size:12px;color:#64748b;margin-bottom:16px;text-align:center;">
            This area is restricted to Nexcart operations staff and administrators.
          </p>
          <form id="admin-login-form" onsubmit="handleAdminLogin(event)">
            <div class="form-group mb-3">
              <label class="form-label" style="font-size:13px;font-weight:600;">Admin Username / Email</label>
              <input type="text" id="admin_user" class="form-control" placeholder="admin" required>
            </div>
            <div class="form-group mb-3">
              <label class="form-label" style="font-size:13px;font-weight:600;">Admin Password</label>
              <input type="password" id="admin_pass" class="form-control" placeholder="••••••••" required>
            </div>
            <button type="submit" id="btn-admin-login" class="btn-primary w-100 justify-content-center py-2 mb-3" style="background:#0f172a;">
              Unlock Admin Dashboard 🔑
            </button>
            <div style="background:#f8fafc;padding:10px;border-radius:6px;font-size:12px;color:#64748b;text-align:center;">
              🔑 <em>Startup Founder Credentials:</em> <code>admin</code> / <code>admin123</code>
            </div>
          </form>
        </div>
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
          <a href="login.php?admin=1" style="color:#64748b;font-size:12px;">Staff Portal</a>
        </div>
      </div>
    </div>
  </footer>

  <!-- Bootstrap 5 JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  <script src="js/main.js"></script>
  <script>
    async function handleCustomerLogin(e) {
      e.preventDefault();
      const email_or_phone = document.getElementById('cust_email_phone').value.trim();
      const password = document.getElementById('cust_password').value;

      const btn = document.getElementById('btn-cust-login');
      btn.disabled = true;
      btn.innerText = 'Signing in...';

      try {
        const res = await fetch('api/auth.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ action: 'login', email_or_phone, password })
        });
        const data = await res.json();
        if (data.success) {
          showToast(data.message);
          setTimeout(() => location.href = data.redirect || 'index.php', 1000);
        } else {
          showToast(data.message, 'error');
        }
      } catch (err) {
        showToast('Login failed. Please try again.', 'error');
      } finally {
        btn.disabled = false;
        btn.innerText = 'Sign In to Nexcart →';
      }
    }

    async function handleCustomerRegister(e) {
      e.preventDefault();
      const name = document.getElementById('reg_name').value.trim();
      const email = document.getElementById('reg_email').value.trim();
      const phone = document.getElementById('reg_phone').value.trim();
      const password = document.getElementById('reg_password').value;

      const btn = document.getElementById('btn-cust-register');
      btn.disabled = true;
      btn.innerText = 'Creating account...';

      try {
        const res = await fetch('api/auth.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ action: 'register', name, email, phone, password })
        });
        const data = await res.json();
        if (data.success) {
          showToast(data.message);
          setTimeout(() => location.href = data.redirect || 'index.php', 1000);
        } else {
          showToast(data.message, 'error');
        }
      } catch (err) {
        showToast('Registration failed. Please try again.', 'error');
      } finally {
        btn.disabled = false;
        btn.innerText = 'Create My Account 🚀';
      }
    }

    async function handleAdminLogin(e) {
      e.preventDefault();
      const username = document.getElementById('admin_user').value.trim();
      const password = document.getElementById('admin_pass').value;

      const btn = document.getElementById('btn-admin-login');
      btn.disabled = true;
      btn.innerText = 'Authenticating...';

      try {
        const res = await fetch('api/auth.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ action: 'admin_login', username, password })
        });
        const data = await res.json();
        if (data.success) {
          showToast(data.message);
          setTimeout(() => location.href = data.redirect || 'admin.php', 1000);
        } else {
          showToast(data.message, 'error');
        }
      } catch (err) {
        showToast('Admin authentication failed.', 'error');
      } finally {
        btn.disabled = false;
        btn.innerText = 'Unlock Admin Dashboard 🔑';
      }
    }
  </script>
</body>
</html>
