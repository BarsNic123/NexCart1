<?php
$pageTitle = "Buy Certified Refurbished Laptops & MacBooks | Nexcart Store";
$productsFile = __DIR__ . '/data/products.json';
$products = file_exists($productsFile) ? json_decode(file_get_contents($productsFile), true) ?: [] : [];

$selectedCat = isset($_GET['category']) ? $_GET['category'] : 'all';
$selectedBrand = isset($_GET['brand']) ? $_GET['brand'] : 'all';

if ($selectedCat !== 'all') {
  $products = array_values(array_filter($products, function ($product) use ($selectedCat) {
    return isset($product['category']) && $product['category'] === $selectedCat;
  }));
}

if ($selectedBrand !== 'all') {
  $products = array_values(array_filter($products, function ($product) use ($selectedBrand) {
    return isset($product['brand']) && strcasecmp($product['brand'], $selectedBrand) === 0;
  }));
}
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
      🛡️ <span class="highlight">100% Tested Refurbished Laptops</span> • Up to 1 Year Warranty • 7-Day Replacement Guarantee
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
        <li><a href="shop.php" class="nav-link active">Buy Refurbished</a></li>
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
        <button class="mobile-menu-btn" aria-label="Toggle Menu">☰</button>
      </div>
    </div>
  </header>

  <!-- Shop Header Banner -->
  <section style="background:#0f172a;color:#ffffff;padding:40px 0 24px;text-align:center;">
    <div class="container">
      <h1 style="font-size:32px;font-weight:800;margin-bottom:8px;">Certified Refurbished Laptops & MacBooks</h1>
      <p style="color:#94a3b8;font-size:15px;max-width:600px;margin:0 auto;">
        Save up to 70% compared to new retail prices. Every device is tested, cleaned, certified, and covered under Nexcart Warranty.
      </p>
    </div>
  </section>

  <!-- Shop Filter & Catalog -->
  <section class="store-section">
    <div class="container">
      <!-- Filter Bar -->
      <div class="store-filter-bar">
        <div class="category-tabs" id="shop-category-tabs">
          <button class="cat-tab <?php echo $selectedCat === 'all' ? 'active' : ''; ?>" data-category="all">All Laptops</button>
          <button class="cat-tab <?php echo $selectedCat === 'macbooks' ? 'active' : ''; ?>" data-category="macbooks">Apple MacBooks</button>
          <button class="cat-tab <?php echo $selectedCat === 'gaming' ? 'active' : ''; ?>" data-category="gaming">Gaming Laptops</button>
          <button class="cat-tab <?php echo $selectedCat === 'business' ? 'active' : ''; ?>" data-category="business">Business & Ultrabooks</button>
          <button class="cat-tab <?php echo $selectedCat === 'budget' ? 'active' : ''; ?>" data-category="budget">Budget Friendly</button>
        </div>

        <div style="display:flex;gap:12px;align-items:center;">
          <select id="brand-filter-select" class="form-control" style="width:160px;height:38px;padding:0 10px;font-size:13px;">
            <option value="all" <?php echo $selectedBrand === 'all' ? 'selected' : ''; ?>>All Brands</option>
            <option value="Apple" <?php echo $selectedBrand === 'Apple' ? 'selected' : ''; ?>>Apple</option>
            <option value="Dell" <?php echo $selectedBrand === 'Dell' ? 'selected' : ''; ?>>Dell</option>
            <option value="HP" <?php echo $selectedBrand === 'HP' ? 'selected' : ''; ?>>HP</option>
            <option value="Lenovo" <?php echo $selectedBrand === 'Lenovo' ? 'selected' : ''; ?>>Lenovo</option>
            <option value="Asus" <?php echo $selectedBrand === 'Asus' ? 'selected' : ''; ?>>Asus</option>
            <option value="Acer" <?php echo $selectedBrand === 'Acer' ? 'selected' : ''; ?>>Acer</option>
            <option value="MSI" <?php echo $selectedBrand === 'MSI' ? 'selected' : ''; ?>>MSI</option>
          </select>

          <select id="sort-select" class="form-control" style="width:180px;height:38px;padding:0 10px;font-size:13px;">
            <option value="featured">Sort by: Featured</option>
            <option value="price_asc">Price: Low to High</option>
            <option value="price_desc">Price: High to Low</option>
            <option value="rating">Highest Rated</option>
          </select>
        </div>
      </div>

      <!-- Products Grid -->
      <div class="products-grid" id="shop-products-grid">
        <?php foreach ($products as $p): ?>
          <div class="product-card" data-cat="<?php echo htmlspecialchars($p['category']); ?>" data-brand="<?php echo htmlspecialchars($p['brand']); ?>">
            <div class="product-badge-group">
              <span class="badge-discount"><?php echo htmlspecialchars($p['discount']); ?></span>
              <span class="badge-condition"><?php echo htmlspecialchars($p['condition']); ?></span>
            </div>
            <div class="product-img-wrapper">
              <img src="<?php echo htmlspecialchars($p['image']); ?>" alt="<?php echo htmlspecialchars($p['name']); ?>" loading="lazy">
            </div>
            <h3 class="product-title"><?php echo htmlspecialchars($p['name']); ?></h3>
            <div class="product-specs">
              <span class="spec-pill"><?php echo htmlspecialchars($p['processor']); ?></span>
              <span class="spec-pill"><?php echo htmlspecialchars($p['ram']); ?></span>
              <span class="spec-pill"><?php echo htmlspecialchars($p['storage']); ?></span>
            </div>
            <div class="product-rating">
              ★ <?php echo htmlspecialchars($p['rating']); ?> <span style="color:#64748b;font-weight:normal;">(<?php echo $p['reviews_count']; ?> reviews)</span>
            </div>
            <div class="product-pricing">
              <div>
                <span class="current-price">₱<?php echo number_format($p['price']); ?></span>
                <span class="original-price">₱<?php echo number_format($p['original_price']); ?></span>
              </div>
              <span style="font-size:11px;color:#16a34a;font-weight:700;">Free Express Delivery</span>
            </div>
            <div class="card-actions">
              <button class="btn-add-cart" onclick="addToCart('<?php echo $p['id']; ?>')">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                  <line x1="3" y1="6" x2="21" y2="6"></line>
                </svg>
                Add to Cart
              </button>
              <button class="btn-quick-view" onclick="openProductModal('<?php echo $p['id']; ?>')" title="Quick View">
                🔍
              </button>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- Slide-out Cart Drawer -->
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

  <!-- Product Quick View Modal -->
  <div class="modal-overlay" id="product-modal">
    <div class="modal-box">
      <button class="modal-close-btn" onclick="closeModal('product-modal')">✕</button>
      <div id="product-modal-content"></div>
    </div>
  </div>

  <!-- Footer -->
  <footer class="nexcart-footer">
    <div class="container">
      <div class="footer-bottom">
        <div>© 2026 Nexcart Technologies Pvt. Ltd. All rights reserved.</div>
        <div style="display:flex;gap:16px;">
          <a href="index.php">Home</a>
          <a href="sell.php">Sell Old Laptop</a>
          <a href="track.php">Track Order</a>
          <a href="contact.php">Support</a>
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
  <script>
    // Shop Filtering Script
    document.addEventListener('DOMContentLoaded', () => {
      const catTabs = document.querySelectorAll('#shop-category-tabs .cat-tab');
      const brandSelect = document.getElementById('brand-filter-select');
      const sortSelect = document.getElementById('sort-select');

      let currentCat = '<?php echo $selectedCat; ?>';
      let currentBrand = '<?php echo $selectedBrand; ?>';
      let currentSort = 'featured';

      async function applyShopFilters() {
        try {
          const url = `api/products.php?category=${encodeURIComponent(currentCat)}&brand=${encodeURIComponent(currentBrand)}&sort=${encodeURIComponent(currentSort)}`;
          const res = await fetch(url);
          const data = await res.json();

          const grid = document.getElementById('shop-products-grid');
          if (!grid) return;

          if (data.data.length === 0) {
            grid.innerHTML = `<div style="grid-column:1/-1;text-align:center;padding:60px 20px;color:#64748b;">
              <h3>No laptops matching selected filters</h3>
              <p style="margin-top:6px;">Try selecting another category or brand.</p>
            </div>`;
            return;
          }

          grid.innerHTML = data.data.map(p => `
            <div class="product-card" data-cat="${p.category}" data-brand="${p.brand}">
              <div class="product-badge-group">
                <span class="badge-discount">${p.discount}</span>
                <span class="badge-condition">${p.condition}</span>
              </div>
              <div class="product-img-wrapper">
                <img src="${p.image}" alt="${p.name}" loading="lazy">
              </div>
              <h3 class="product-title">${p.name}</h3>
              <div class="product-specs">
                <span class="spec-pill">${p.processor}</span>
                <span class="spec-pill">${p.ram}</span>
                <span class="spec-pill">${p.storage}</span>
              </div>
              <div class="product-rating">
                ★ ${p.rating} <span style="color:#64748b;font-weight:normal;">(${p.reviews_count} reviews)</span>
              </div>
              <div class="product-pricing">
                <div>
                  <span class="current-price">₱${p.price.toLocaleString('en-PH')}</span>
                  <span class="original-price">₱${p.original_price.toLocaleString('en-PH')}</span>
                </div>
                <span style="font-size:11px;color:#16a34a;font-weight:700;">Free Express Delivery</span>
              </div>
              <div class="card-actions">
                <button class="btn-add-cart" onclick="addToCart('${p.id}')">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                    <line x1="3" y1="6" x2="21" y2="6"></line>
                  </svg>
                  Add to Cart
                </button>
                <button class="btn-quick-view" onclick="openProductModal('${p.id}')" title="Quick View">
                  🔍
                </button>
              </div>
            </div>
          `).join('');
        } catch (e) {
          console.error(e);
        }
      }

      catTabs.forEach(tab => {
        tab.addEventListener('click', () => {
          catTabs.forEach(t => t.classList.remove('active'));
          tab.classList.add('active');
          currentCat = tab.dataset.category;
          applyShopFilters();
        });
      });

      if (brandSelect) {
        brandSelect.addEventListener('change', (e) => {
          currentBrand = e.target.value;
          applyShopFilters();
        });
      }

      if (sortSelect) {
        sortSelect.addEventListener('change', (e) => {
          currentSort = e.target.value;
          applyShopFilters();
        });
      }
    });
  </script>
</body>
</html>
