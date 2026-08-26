<?php
session_start();

// Security Check: Block unauthorized visitors / customers
if (empty($_SESSION['nexcart_admin_logged_in']) || $_SESSION['nexcart_admin_logged_in'] !== true) {
    header('Location: login.php?admin=1');
    exit;
}

$pageTitle = "Nexcart Operations & Admin Panel";

$sellFile = __DIR__ . '/data/sell_requests.json';
$orderFile = __DIR__ . '/data/orders.json';
$msgFile = __DIR__ . '/data/messages.json';

$sellRequests = file_exists($sellFile) ? json_decode(file_get_contents($sellFile), true) ?: [] : [];
$orders = file_exists($orderFile) ? json_decode(file_get_contents($orderFile), true) ?: [] : [];
$messages = file_exists($msgFile) ? json_decode(file_get_contents($msgFile), true) ?: [] : [];

$totalOrderRevenue = array_reduce($orders, fn($sum, $o) => $sum + ($o['total_amount'] ?? 0), 0);
$totalSellValuation = array_reduce($sellRequests, fn($sum, $s) => $sum + ($s['estimated_quote'] ?? 0), 0);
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
<body style="background:#f1f5f9;">

  <!-- Admin Header -->
  <div class="admin-header">
    <div class="container" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;">
      <div>
        <div class="d-flex align-items-center gap-2">
          <h1 style="font-size:22px;font-weight:800;margin:0;">⚡ NEXCART Operations Dashboard</h1>
          <span class="badge bg-success" style="font-size:11px;">Admin Logged In</span>
        </div>
        <div style="font-size:12px;color:#94a3b8;margin-top:2px;">Manage doorstep pickups, store orders, and customer inquiries</div>
      </div>
      <div class="d-flex gap-2 align-items-center">
        <a href="index.php" class="btn-secondary" style="font-size:13px;padding:8px 16px;">← View Website</a>
        <a href="logout.php" class="btn btn-sm btn-outline-danger" style="font-size:13px;padding:6px 14px;">Sign Out 🚪</a>
      </div>
    </div>
  </div>

  <div class="container" style="margin-bottom:60px;">
    <!-- Key Metrics Stats -->
    <div class="admin-stats-grid">
      <div class="admin-stat-card">
        <div style="font-size:12px;font-weight:700;color:#64748b;text-transform:uppercase;">Sell Pickup Requests</div>
        <div class="val"><?php echo count($sellRequests); ?></div>
        <div style="font-size:12px;color:#64748b;margin-top:4px;">₱<?php echo number_format($totalSellValuation); ?> pipeline</div>
      </div>

      <div class="admin-stat-card">
        <div style="font-size:12px;font-weight:700;color:#64748b;text-transform:uppercase;">Store Orders</div>
        <div class="val"><?php echo count($orders); ?></div>
        <div style="font-size:12px;color:#16a34a;margin-top:4px;font-weight:600;">₱<?php echo number_format($totalOrderRevenue); ?> total sales</div>
      </div>

      <div class="admin-stat-card">
        <div style="font-size:12px;font-weight:700;color:#64748b;text-transform:uppercase;">Customer Inquiries</div>
        <div class="val" style="color:#f59e0b;"><?php echo count($messages); ?></div>
        <div style="font-size:12px;color:#64748b;margin-top:4px;">Messages logged</div>
      </div>

      <div class="admin-stat-card">
        <div style="font-size:12px;font-weight:700;color:#64748b;text-transform:uppercase;">Kolkata Hub Status</div>
        <div class="val" style="color:#16a34a;font-size:22px;margin-top:12px;">Active & Operational</div>
        <div style="font-size:12px;color:#64748b;margin-top:4px;">Salt Lake & Pan-India</div>
      </div>
    </div>

    <!-- Section 1: Recent Sell Pickup Requests -->
    <div style="background:#ffffff;padding:24px;border-radius:14px;border:1px solid #e2e8f0;margin-bottom:30px;box-shadow:var(--shadow-sm);">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
        <h2 style="font-size:18px;font-weight:800;">📦 Old Laptop Sell Requests (Pickup Tickets)</h2>
        <span style="font-size:12px;color:#64748b;">Auto-synced with valuation engine</span>
      </div>

      <div style="overflow-x:auto;">
        <table class="data-table">
          <thead>
            <tr>
              <th>Ticket ID</th>
              <th>Customer</th>
              <th>Device & Specs</th>
              <th>Est. Quote</th>
              <th>Pickup Slot</th>
              <th>Address</th>
              <th>Status</th>
              <th>Update Status</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($sellRequests)): ?>
              <tr><td colspan="8" style="text-align:center;padding:20px;color:#64748b;">No sell requests yet.</td></tr>
            <?php else: ?>
              <?php foreach ($sellRequests as $s): ?>
                <tr>
                  <td><strong><?php echo htmlspecialchars($s['id']); ?></strong></td>
                  <td>
                    <div><strong><?php echo htmlspecialchars($s['customer_name']); ?></strong></div>
                    <div style="font-size:11px;color:#64748b;"><?php echo htmlspecialchars($s['customer_phone']); ?></div>
                  </td>
                  <td>
                    <div><strong><?php echo htmlspecialchars($s['brand'] . ' ' . $s['model']); ?></strong></div>
                    <div style="font-size:11px;color:#64748b;"><?php echo htmlspecialchars($s['processor'] . ' • ' . $s['ram_storage']); ?></div>
                    <div style="font-size:11px;color:#0284c7;"><?php echo htmlspecialchars($s['condition']); ?></div>
                  </td>
                  <td style="font-weight:700;color:#16a34a;">₱<?php echo number_format($s['estimated_quote']); ?></td>
                  <td>
                    <div><?php echo htmlspecialchars($s['pickup_date']); ?></div>
                    <div style="font-size:11px;color:#64748b;"><?php echo htmlspecialchars($s['pickup_slot']); ?></div>
                  </td>
                  <td style="max-width:200px;font-size:12px;"><?php echo htmlspecialchars($s['customer_address'] . ', ' . $s['customer_city']); ?></td>
                  <td>
                    <span class="status-badge scheduled"><?php echo htmlspecialchars($s['status']); ?></span>
                  </td>
                  <td>
                    <select onchange="updateStatus('sell', '<?php echo $s['id']; ?>', this.value)" style="font-size:12px;padding:4px 8px;border-radius:4px;border:1px solid #cbd5e1;">
                      <option value="">Change...</option>
                      <option value="Pickup Scheduled">Pickup Scheduled</option>
                      <option value="Executive Dispatched">Executive Dispatched</option>
                      <option value="Inspection Completed">Inspection Completed</option>
                      <option value="Payment Dispatched">Payment Dispatched</option>
                    </select>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Section 2: Store Orders -->
    <div style="background:#ffffff;padding:24px;border-radius:14px;border:1px solid #e2e8f0;margin-bottom:30px;box-shadow:var(--shadow-sm);">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
        <h2 style="font-size:18px;font-weight:800;">🛍️ Refurbished Store Orders</h2>
        <span style="font-size:12px;color:#64748b;">Direct customer purchases</span>
      </div>

      <div style="overflow-x:auto;">
        <table class="data-table">
          <thead>
            <tr>
              <th>Order ID</th>
              <th>Customer</th>
              <th>Items Ordered</th>
              <th>Total Amount</th>
              <th>Payment</th>
              <th>Shipping Address</th>
              <th>Status</th>
              <th>Update Status</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($orders)): ?>
              <tr><td colspan="8" style="text-align:center;padding:20px;color:#64748b;">No store orders yet.</td></tr>
            <?php else: ?>
              <?php foreach ($orders as $o): ?>
                <tr>
                  <td><strong><?php echo htmlspecialchars($o['id']); ?></strong></td>
                  <td>
                    <div><strong><?php echo htmlspecialchars($o['customer_name']); ?></strong></div>
                    <div style="font-size:11px;color:#64748b;"><?php echo htmlspecialchars($o['customer_phone']); ?></div>
                  </td>
                  <td>
                    <?php foreach ($o['items'] as $item): ?>
                      <div style="font-size:12px;font-weight:600;"><?php echo htmlspecialchars($item['name']); ?> (x<?php echo $item['quantity'] ?? 1; ?>)</div>
                    <?php endforeach; ?>
                  </td>
                  <td style="font-weight:700;color:#0071e3;">₱<?php echo number_format($o['total_amount']); ?></td>
                  <td style="font-size:12px;"><?php echo htmlspecialchars($o['payment_method']); ?></td>
                  <td style="max-width:200px;font-size:12px;"><?php echo htmlspecialchars($o['shipping_address']); ?></td>
                  <td>
                    <span class="status-badge completed"><?php echo htmlspecialchars($o['status']); ?></span>
                  </td>
                  <td>
                    <select onchange="updateStatus('order', '<?php echo $o['id']; ?>', this.value)" style="font-size:12px;padding:4px 8px;border-radius:4px;border:1px solid #cbd5e1;">
                      <option value="">Change...</option>
                      <option value="Order Confirmed">Order Confirmed</option>
                      <option value="Quality Inspection Passed">Quality Inspection Passed</option>
                      <option value="Order Dispatched">Order Dispatched</option>
                      <option value="Delivered">Delivered</option>
                    </select>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Section 3: Messages & Inquiries -->
    <div style="background:#ffffff;padding:24px;border-radius:14px;border:1px solid #e2e8f0;box-shadow:var(--shadow-sm);">
      <h2 style="font-size:18px;font-weight:800;margin-bottom:16px;">✉️ Customer Messages & Corporate Leads</h2>
      <div style="overflow-x:auto;">
        <table class="data-table">
          <thead>
            <tr>
              <th>ID</th>
              <th>Date</th>
              <th>Name & Contact</th>
              <th>Subject</th>
              <th>Message</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($messages)): ?>
              <tr><td colspan="5" style="text-align:center;padding:20px;color:#64748b;">No messages received yet.</td></tr>
            <?php else: ?>
              <?php foreach ($messages as $m): ?>
                <tr>
                  <td><?php echo htmlspecialchars($m['id']); ?></td>
                  <td style="font-size:11px;color:#64748b;"><?php echo htmlspecialchars($m['timestamp']); ?></td>
                  <td>
                    <div><strong><?php echo htmlspecialchars($m['name']); ?></strong></div>
                    <div style="font-size:11px;color:#64748b;"><?php echo htmlspecialchars($m['phone'] . ' | ' . $m['email']); ?></div>
                  </td>
                  <td><span class="status-badge scheduled"><?php echo htmlspecialchars($m['subject']); ?></span></td>
                  <td style="font-size:12px;max-width:300px;"><?php echo htmlspecialchars($m['message']); ?></td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Bootstrap 5 JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  <script src="js/main.js"></script>
  <script>
    async function updateStatus(type, id, status) {
      if (!status) return;
      try {
        const res = await fetch('api/admin_action.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ type, id, status })
        });
        const data = await res.json();
        if (data.success) {
          showToast(data.message);
          setTimeout(() => location.reload(), 1000);
        } else {
          showToast(data.message, 'error');
        }
      } catch (e) {
        showToast('Error updating status.', 'error');
      }
    }
  </script>
</body>
</html>
