<?php
// NexCart Homepage
$pageTitle = "Nexcart - Sell & Buy Used Laptops in Kolkata | Instant Cash & Warranty";
$productsFile = __DIR__ . '/data/products.json';
$products = file_exists($productsFile) ? json_decode(file_get_contents($productsFile), true) ?: [] : [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo $pageTitle; ?></title>
  <meta name="description" content="Sell your old laptop for instant cash or buy premium refurbished laptops with warranty in Kolkata & Pan-India. Free doorstep pickup, fast payment.">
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
      🚀 <span class="highlight">Get Best Cash for Old Laptops & MacBooks</span> • 1 Year Warranty on Refurbished Devices • 📍 Free Doorstep Pickup in Kolkata & Pan-India
    </div>
  </div>

  <!-- Main Header / Navigation -->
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

      <!-- Global Live Search -->
      <div class="header-search">
        <div class="search-input-wrapper">
          <span class="search-icon-btn">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <circle cx="11" cy="11" r="8"></circle>
              <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
            </svg>
          </span>
          <input type="text" id="global-search-input" placeholder="Search refurbished MacBooks, Dell XPS, ThinkPad...">
        </div>
        <div class="search-dropdown" id="global-search-dropdown"></div>
      </div>

      <!-- Navigation Links -->
      <ul class="nav-menu">
        <li><a href="index.php" class="nav-link active">Home</a></li>
        <li><a href="shop.php" class="nav-link">Buy Refurbished</a></li>
        <li><a href="sell.php" class="nav-link">Sell Laptop</a></li>
        <li><a href="track.php" class="nav-link">Track Status</a></li>
        <li><a href="contact.php" class="nav-link">Contact</a></li>
        <li><a href="login.php" class="nav-link">👤 Login</a></li>
      </ul>

      <!-- Action Buttons -->
      <div class="nav-actions">
        <a href="sell.php" class="btn-sell-nav">
          <span>⚡ Sell Device</span>
        </a>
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

    <!-- 82235 - FREE ELECTIVE 4 | FREISM - 4B Showcase -->
  <section class="freism-showcase" id="freism-team">
    <div class="freism-bg-orb orb-1"></div>
    <div class="freism-bg-orb orb-2"></div>

    <div class="container freism-container">
      <div class="freism-header">
        <span class="freism-pill-badge">
          <i class="bi bi-cpu-fill"></i> FREISM - 4B • OFFICIAL DEPLOYMENT
        </span>
        <h1 class="freism-course-title">82235 - FREE ELECTIVE 4</h1>
        <h2 class="freism-section-title">FREISM - 4B</h2>
        <div class="freism-divider"></div>
        <h3 class="freism-members-heading">GROUP MEMBERS</h3>
        <p class="freism-subtitle">Click any member card for a fun status check! 🚀</p>
      </div>

      <div class="freism-members-grid">

        <!-- Member 1: Nicole Ann Baring -->
        <div class="freism-member-card" onclick="celebrateMember(this, 'Running on 98% iced coffee & 2% Wi-Fi ☕')">
          <div class="member-avatar-ring">
            <img src="images/nicole.jpg" alt="Nicole Ann Baring" class="member-photo"
                 onerror="this.src='https://ui-avatars.com/api/?name=Nicole+Ann+Baring&background=0071e3&color=fff&size=256'">
            <span class="member-status-dot" title="Online"></span>
          </div>
          <span class="member-number">Member 1</span>
          <h4 class="member-name">Nicole Ann Baring</h4>
          <span class="member-fun-tag">⚡ Chief Code &amp; Coffee Officer</span>
          <p class="member-toast-msg"></p>
        </div>

        <!-- Member 2: Joshua Gregory Mercado -->
        <div class="freism-member-card" onclick="celebrateMember(this, 'It worked on my machine! 💻')">
          <div class="member-avatar-ring">
            <img src="images/joshua.jpg" alt="Joshua Gregory Mercado" class="member-photo"
                 onerror="this.src='https://ui-avatars.com/api/?name=Joshua+Gregory+Mercado&background=00bfff&color=fff&size=256'">
            <span class="member-status-dot" title="Online"></span>
          </div>
          <span class="member-number">Member 2</span>
          <h4 class="member-name">Joshua Gregory Mercado</h4>
          <span class="member-fun-tag">🎨 CSS Alignment Wizard</span>
          <p class="member-toast-msg"></p>
        </div>

        <!-- Member 3: Roxette Anne Samarinta -->
        <div class="freism-member-card" onclick="celebrateMember(this, 'git push and pray 🙏')">
          <div class="member-avatar-ring">
            <img src="images/roxette.jpg" alt="Roxette Anne Samarinta" class="member-photo"
                 onerror="this.src='https://ui-avatars.com/api/?name=Roxette+Anne+Samarinta&background=6366f1&color=fff&size=256'">
            <span class="member-status-dot" title="Online"></span>
          </div>
          <span class="member-number">Member 3</span>
          <h4 class="member-name">Roxette Anne Samarinta</h4>
          <span class="member-fun-tag">🐛 Certified Bug Squasher</span>
          <p class="member-toast-msg"></p>
        </div>

        <!-- Member 4: Dane Antonie Undang -->
        <div class="freism-member-card" onclick="celebrateMember(this, 'Deadline? More like adrenaline! ⚡')">
          <div class="member-avatar-ring">
            <img src="images/dane.jpg" alt="Dane Antonie Undang" class="member-photo"
                 onerror="this.src='https://ui-avatars.com/api/?name=Dane+Antonie+Undang&background=f97316&color=fff&size=256'">
            <span class="member-status-dot" title="Online"></span>
          </div>
          <span class="member-number">Member 4</span>
          <h4 class="member-name">Dane Antonie Undang</h4>
          <span class="member-fun-tag">🚀 Deployment Captain</span>
          <p class="member-toast-msg"></p>
        </div>

      </div>

      <div class="freism-actions">
        <button type="button" class="freism-hype-btn" onclick="triggerTeamHype()">
          🎉 Boost FREISM - 4B Energy (<span id="hype-counter">100</span>%)
        </button>
      </div>
    </div>
  </section>

    <!-- 82235 - FREE ELECTIVE 4 | FREISM - 4B Showcase -->
  <section class="freism-showcase" id="freism-team">
    <div class="freism-bg-orb orb-1"></div>
    <div class="freism-bg-orb orb-2"></div>

    <div class="container freism-container">
      <div class="freism-header">
        <span class="freism-pill-badge">
          <i class="bi bi-cpu-fill"></i> FREISM - 4B • OFFICIAL DEPLOYMENT
        </span>
        <h1 class="freism-course-title">82235 - FREE ELECTIVE 4</h1>
        <h2 class="freism-section-title">FREISM - 4B</h2>
        <div class="freism-divider"></div>
        <h3 class="freism-members-heading">GROUP MEMBERS</h3>
        <p class="freism-subtitle">Click any member card for a fun status check! 🚀</p>
      </div>

      <div class="freism-members-grid">

        <!-- Member 1: Nicole Ann Baring -->
        <div class="freism-member-card" onclick="celebrateMember(this, 'Running on 98% iced coffee & 2% Wi-Fi ☕')">
          <div class="member-avatar-ring">
            <img src="images/nicole.jpg" alt="Nicole Ann Baring" class="member-photo"
                 onerror="this.src='https://ui-avatars.com/api/?name=Nicole+Ann+Baring&background=0071e3&color=fff&size=256'">
            <span class="member-status-dot" title="Online"></span>
          </div>
          <span class="member-number">Member 1</span>
          <h4 class="member-name">Nicole Ann Baring</h4>
          <span class="member-fun-tag">⚡ Chief Code &amp; Coffee Officer</span>
          <p class="member-toast-msg"></p>
        </div>

        <!-- Member 2: Joshua Gregory Mercado -->
        <div class="freism-member-card" onclick="celebrateMember(this, 'It worked on my machine! 💻')">
          <div class="member-avatar-ring">
            <img src="images/joshua.jpg" alt="Joshua Gregory Mercado" class="member-photo"
                 onerror="this.src='https://ui-avatars.com/api/?name=Joshua+Gregory+Mercado&background=00bfff&color=fff&size=256'">
            <span class="member-status-dot" title="Online"></span>
          </div>
          <span class="member-number">Member 2</span>
          <h4 class="member-name">Joshua Gregory Mercado</h4>
          <span class="member-fun-tag">🎨 CSS Alignment Wizard</span>
          <p class="member-toast-msg"></p>
        </div>

        <!-- Member 3: Roxette Anne Samarinta -->
        <div class="freism-member-card" onclick="celebrateMember(this, 'git push and pray 🙏')">
          <div class="member-avatar-ring">
            <img src="images/roxette.jpg" alt="Roxette Anne Samarinta" class="member-photo"
                 onerror="this.src='https://ui-avatars.com/api/?name=Roxette+Anne+Samarinta&background=6366f1&color=fff&size=256'">
            <span class="member-status-dot" title="Online"></span>
          </div>
          <span class="member-number">Member 3</span>
          <h4 class="member-name">Roxette Anne Samarinta</h4>
          <span class="member-fun-tag">🐛 Certified Bug Squasher</span>
          <p class="member-toast-msg"></p>
        </div>

        <!-- Member 4: Dane Antonie Undang -->
        <div class="freism-member-card" onclick="celebrateMember(this, 'Deadline? More like adrenaline! ⚡')">
          <div class="member-avatar-ring">
            <img src="images/dane.jpg" alt="Dane Antonie Undang" class="member-photo"
                 onerror="this.src='https://ui-avatars.com/api/?name=Dane+Antonie+Undang&background=f97316&color=fff&size=256'">
            <span class="member-status-dot" title="Online"></span>
          </div>
          <span class="member-number">Member 4</span>
          <h4 class="member-name">Dane Antonie Undang</h4>
          <span class="member-fun-tag">🚀 Deployment Captain</span>
          <p class="member-toast-msg"></p>
        </div>

      </div>

      <div class="freism-actions">
        <button type="button" class="freism-hype-btn" onclick="triggerTeamHype()">
          🎉 Boost FREISM - 4B Energy (<span id="hype-counter">100</span>%)
        </button>
      </div>
    </div>
  </section>

    <!-- 82235 - FREE ELECTIVE 4 | FREISM - 4B Showcase -->
  <section class="freism-showcase" id="freism-team">
    <div class="freism-bg-orb orb-1"></div>
    <div class="freism-bg-orb orb-2"></div>

    <div class="container freism-container">
      <div class="freism-header">
        <span class="freism-pill-badge">
          <i class="bi bi-cpu-fill"></i> FREISM - 4B • OFFICIAL DEPLOYMENT
        </span>
        <h1 class="freism-course-title">82235 - FREE ELECTIVE 4</h1>
        <h2 class="freism-section-title">FREISM - 4B</h2>
        <div class="freism-divider"></div>
        <h3 class="freism-members-heading">GROUP MEMBERS</h3>
        <p class="freism-subtitle">Click any member card for a fun status check! 🚀</p>
      </div>

      <div class="freism-members-grid">

        <!-- Member 1: Nicole Ann Baring -->
        <div class="freism-member-card" onclick="celebrateMember(this, 'Running on 98% iced coffee & 2% Wi-Fi ☕')">
          <div class="member-avatar-ring">
            <img src="images/nicole.jpg" alt="Nicole Ann Baring" class="member-photo"
                 onerror="this.src='https://ui-avatars.com/api/?name=Nicole+Ann+Baring&background=0071e3&color=fff&size=256'">
            <span class="member-status-dot" title="Online"></span>
          </div>
          <span class="member-number">Member 1</span>
          <h4 class="member-name">Nicole Ann Baring</h4>
          <span class="member-fun-tag">⚡ Chief Code &amp; Coffee Officer</span>
          <p class="member-toast-msg"></p>
        </div>

        <!-- Member 2: Joshua Gregory Mercado -->
        <div class="freism-member-card" onclick="celebrateMember(this, 'It worked on my machine! 💻')">
          <div class="member-avatar-ring">
            <img src="images/joshua.jpg" alt="Joshua Gregory Mercado" class="member-photo"
                 onerror="this.src='https://ui-avatars.com/api/?name=Joshua+Gregory+Mercado&background=00bfff&color=fff&size=256'">
            <span class="member-status-dot" title="Online"></span>
          </div>
          <span class="member-number">Member 2</span>
          <h4 class="member-name">Joshua Gregory Mercado</h4>
          <span class="member-fun-tag">🎨 CSS Alignment Wizard</span>
          <p class="member-toast-msg"></p>
        </div>

        <!-- Member 3: Roxette Anne Samarinta -->
        <div class="freism-member-card" onclick="celebrateMember(this, 'git push and pray 🙏')">
          <div class="member-avatar-ring">
            <img src="images/roxette.jpg" alt="Roxette Anne Samarinta" class="member-photo"
                 onerror="this.src='https://ui-avatars.com/api/?name=Roxette+Anne+Samarinta&background=6366f1&color=fff&size=256'">
            <span class="member-status-dot" title="Online"></span>
          </div>
          <span class="member-number">Member 3</span>
          <h4 class="member-name">Roxette Anne Samarinta</h4>
          <span class="member-fun-tag">🐛 Certified Bug Squasher</span>
          <p class="member-toast-msg"></p>
        </div>

        <!-- Member 4: Dane Antonie Undang -->
        <div class="freism-member-card" onclick="celebrateMember(this, 'Deadline? More like adrenaline! ⚡')">
          <div class="member-avatar-ring">
            <img src="images/dane.jpg" alt="Dane Antonie Undang" class="member-photo"
                 onerror="this.src='https://ui-avatars.com/api/?name=Dane+Antonie+Undang&background=f97316&color=fff&size=256'">
            <span class="member-status-dot" title="Online"></span>
          </div>
          <span class="member-number">Member 4</span>
          <h4 class="member-name">Dane Antonie Undang</h4>
          <span class="member-fun-tag">🚀 Deployment Captain</span>
          <p class="member-toast-msg"></p>
        </div>

      </div>

      <div class="freism-actions">
        <button type="button" class="freism-hype-btn" onclick="triggerTeamHype()">
          🎉 Boost FREISM - 4B Energy (<span id="hype-counter">100</span>%)
        </button>
      </div>
    </div>
  </section>

  <!-- Orange % Sale Banner -->
  <div class="alert alert-warning text-center fw-bold py-3 m-0 shadow-sm" style="background: linear-gradient(90deg, #ff9900, #ff5500); color: #fff; font-size: 1.1rem; border: none;">
    🎉 SPECIAL OFFER: Get Up to 20% Extra Payout on MacBook Trade-ins This Week!
  </div>

  <!-- Hero Slider Section -->
  <section class="hero-slider-section">
    <div class="container">
      <div class="nx-hero-slider">
        <!-- Slide 1 -->
        <div class="nx-slide active">
          <img src="https://images.unsplash.com/photo-1517336714731-489689fd1ca8?w=1400&auto=format&fit=crop&q=80" alt="Sell Old Laptop" class="nx-slide-bg">
          <div class="nx-slide-content">
            <div class="slide-tag">Instant Cash & Free Doorstep Pickup</div>
            <h1>Sell Your Old Laptop or MacBook at Best Price</h1>
            <p>Get an instant valuation quote in 60 seconds. Free doorstep inspection and immediate UPI / bank payment with complete data wipe guarantee.</p>
            <div class="slide-actions">
              <a href="#sell-calculator" class="btn-primary">Calculate Valuation Now</a>
              <a href="shop.php" class="btn-secondary">Explore Refurbished Laptops</a>
            </div>
          </div>
        </div>

        <!-- Slide 2 -->
        <div class="nx-slide">
          <img src="https://images.unsplash.com/photo-1593642632823-8f785ba67e45?w=1400&auto=format&fit=crop&q=80" alt="Refurbished Laptops" class="nx-slide-bg">
          <div class="nx-slide-content">
            <div class="slide-tag">Certified Quality Check</div>
            <h1>Premium Refurbished Laptops Up to 70% Off</h1>
            <p>Every device passes 50+ rigorous quality checks. Backed by up to 1-Year comprehensive warranty, 7-day replacement, and free express shipping.</p>
            <div class="slide-actions">
              <a href="shop.php" class="btn-primary">Shop Refurbished Store</a>
              <a href="sell.php" class="btn-secondary">Sell Old Device</a>
            </div>
          </div>
        </div>

        <!-- Slide 3 -->
        <div class="nx-slide">
          <img src="https://images.unsplash.com/photo-1603302576837-37561b2e2302?w=1400&auto=format&fit=crop&q=80" alt="Gaming & MacBooks" class="nx-slide-bg">
          <div class="nx-slide-content">
            <div class="slide-tag">High Performance Gaming & Workstations</div>
            <h1>MacBooks & Gaming Powerhouses Tested & Ready</h1>
            <p>Lenovo Legion, Asus ROG, Dell XPS, and Apple Silicon MacBooks available at unbeatable startup prices.</p>
            <div class="slide-actions">
              <a href="shop.php?category=gaming" class="btn-primary">View Gaming Laptops</a>
              <a href="shop.php?category=macbooks" class="btn-secondary">View MacBooks</a>
            </div>
          </div>
        </div>

        <!-- Slider Dots -->
        <div class="slider-dots">
          <span class="dot active"></span>
          <span class="dot"></span>
          <span class="dot"></span>
        </div>
      </div>
    </div>
  </section>

  <!-- Luxury brand strip -->
  <section class="luxury-brand-strip" aria-label="Certified laptop brands">
    <div class="container luxury-brand-strip-inner">
      <p class="luxury-brand-kicker">Certified brands</p>
      <div class="luxury-brand-row">
        <a class="luxury-brand-chip" href="shop.php?brand=Apple">Apple</a>
        <a class="luxury-brand-chip" href="shop.php?brand=Dell">Dell</a>
        <a class="luxury-brand-chip" href="shop.php?brand=HP">HP</a>
        <a class="luxury-brand-chip" href="shop.php?brand=Lenovo">Lenovo</a>
        <a class="luxury-brand-chip" href="shop.php?brand=Asus">Asus</a>
        <a class="luxury-brand-chip" href="shop.php?brand=Acer">Acer</a>
        <a class="luxury-brand-chip" href="shop.php?brand=MSI">MSI</a>
      </div>
    </div>
  </section>

  <!-- Our Services Grid (Matching nexcart.in) -->
  <section class="services-section">
    <div class="container">
      <div class="section-header">
        <div>
          <h2>Our Services</h2>
          <p>Buy, sell, repair, and recycle tech devices with confidence</p>
        </div>
      </div>
      <div class="services-grid">
        <div class="service-card" onclick="location.href='sell.php'">
          <div class="service-box">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#0071e3" stroke-width="2">
              <rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect>
              <line x1="8" y1="21" x2="16" y2="21"></line>
              <line x1="12" y1="17" x2="12" y2="21"></line>
            </svg>
          </div>
          <div class="service-title">Sell Laptop</div>
        </div>

        <div class="service-card" onclick="location.href='shop.php'">
          <div class="service-box">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#0071e3" stroke-width="2">
              <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
              <line x1="3" y1="6" x2="21" y2="6"></line>
              <path d="M16 10a4 4 0 0 1-8 0"></path>
            </svg>
          </div>
          <div class="service-title">Buy Laptop</div>
        </div>

        <div class="service-card" onclick="location.href='sell.php?brand=Apple'">
          <div class="service-box">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#0071e3" stroke-width="2">
              <rect x="4" y="4" width="16" height="12" rx="2"></rect>
              <path d="M2 18h20"></path>
            </svg>
          </div>
          <div class="service-title">Sell MacBook</div>
        </div>

        <div class="service-card" onclick="location.href='shop.php?category=macbooks'">
          <div class="service-box">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#0071e3" stroke-width="2">
              <path d="M12 2a10 10 0 1 0 10 10A10 10 0 0 0 12 2zm1 14.5V13h2v-2h-2V7.5L9.5 11H8v2h1.5l3.5 3.5z"></path>
            </svg>
          </div>
          <div class="service-title">Buy MacBook</div>
        </div>

        <div class="service-card" onclick="location.href='sell.php?category=desktop'">
          <div class="service-box">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#0071e3" stroke-width="2">
              <rect x="2" y="2" width="20" height="14" rx="2"></rect>
              <line x1="12" y1="16" x2="12" y2="20"></line>
              <line x1="8" y1="20" x2="16" y2="20"></line>
            </svg>
          </div>
          <div class="service-title">Sell iMac / Desktop</div>
        </div>

        <div class="service-card" onclick="location.href='shop.php?category=business'">
          <div class="service-box">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#0071e3" stroke-width="2">
              <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"></path>
            </svg>
          </div>
          <div class="service-title">Business Tech</div>
        </div>

        <div class="service-card" onclick="location.href='contact.php?topic=recycle'">
          <div class="service-box">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#0071e3" stroke-width="2">
              <polyline points="23 4 23 10 17 10"></polyline>
              <polyline points="1 20 1 14 7 14"></polyline>
              <path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"></path>
            </svg>
          </div>
          <div class="service-title">Recycle Devices</div>
        </div>
      </div>
    </div>
  </section>

  <!-- Quick Sell By Brand -->
  <section class="container">
    <div class="brands-quick-section">
      <h3>⚡ Sell Now by Brand for Instant Payout</h3>
      <div class="brands-grid">
        <div class="brand-tile" onclick="selectBrandQuick('Apple')">
          <div class="brand-name">Apple</div>
          <div class="brand-desc">MacBook Air & Pro</div>
        </div>
        <div class="brand-tile" onclick="selectBrandQuick('Dell')">
          <div class="brand-name">Dell</div>
          <div class="brand-desc">XPS, Inspiron, Vostro</div>
        </div>
        <div class="brand-tile" onclick="selectBrandQuick('HP')">
          <div class="brand-name">HP</div>
          <div class="brand-desc">Pavilion, Envy, Omen</div>
        </div>
        <div class="brand-tile" onclick="selectBrandQuick('Lenovo')">
          <div class="brand-name">Lenovo</div>
          <div class="brand-desc">ThinkPad, Legion, IdeaPad</div>
        </div>
        <div class="brand-tile" onclick="selectBrandQuick('Asus')">
          <div class="brand-name">Asus</div>
          <div class="brand-desc">ROG, ZenBook, TUF</div>
        </div>
        <div class="brand-tile" onclick="selectBrandQuick('Acer')">
          <div class="brand-name">Acer</div>
          <div class="brand-desc">Nitro, Predator, Swift</div>
        </div>
        <div class="brand-tile" onclick="selectBrandQuick('MSI')">
          <div class="brand-name">MSI</div>
          <div class="brand-desc">Gaming & Creator</div>
        </div>
        <div class="brand-tile" onclick="selectBrandQuick('Other')">
          <div class="brand-name">All Other</div>
          <div class="brand-desc">Samsung, Mi & More</div>
        </div>
      </div>
    </div>
  </section>

  <!-- FEATURE 1: Interactive Valuation Engine & Pickup Scheduler -->
  <section class="valuation-section" id="sell-calculator">
    <div class="container">
      <div class="section-header" style="text-align:center;display:block;margin-bottom:36px;">
        <h2>Instant Device Valuation & Free Pickup</h2>
        <p>Answer 3 simple questions to calculate your exact laptop value</p>
      </div>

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
            <!-- Step 1: Brand Selection -->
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

            <!-- Step 2: Processor & Specs -->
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

            <!-- Step 3: Physical Condition -->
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

            <!-- Step 4: Schedule Free Doorstep Pickup -->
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
                  <label>Complete Doorstep Pickup Address *</label>
                  <textarea id="cust_address" class="form-control" placeholder="Apartment / Flat number, Street, Landmark, Pincode" required></textarea>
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

        <!-- Live Quote Display Sidebar -->
        <div>
          <div class="quote-display-box">
            <div class="quote-price-label">Estimated Cash Valuation</div>
            <div class="quote-amount" id="live-quote-amount">₱42,000</div>
            <p id="quote-summary-text" style="font-size:13px;color:#94a3b8;margin-bottom:18px;">Apple (Apple M1, 8GB / 256GB SSD) - Flawless</p>
            <div class="quote-perks">
              <div class="quote-perk"><span>✓</span> 100% Free Pickup</div>
              <div class="quote-perk"><span>✓</span> Instant UPI Payment</div>
              <div class="quote-perk"><span>✓</span> Safe Data Wipe</div>
            </div>
            <div style="background:rgba(255,255,255,0.06);padding:14px;border-radius:8px;font-size:12px;color:#cbd5e1;text-align:left;">
              💡 <strong>Nexcart Guarantee:</strong> Our verified technician tests the laptop on spot. If the condition matches, get paid instantly before handing over the device!
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- FEATURE 2: Refurbished Laptops Store / Showcase -->
  <section class="store-section">
    <div class="container">
      <div class="section-header">
        <div>
          <h2>Certified Refurbished Laptops</h2>
          <p>50+ Quality Checks • Up to 1-Year Nexcart Warranty • Instant Doorstep Delivery</p>
        </div>
        <a href="shop.php" class="view-all-link">Browse All Laptops →</a>
      </div>

      <div class="products-grid" id="homepage-products-grid">
        <?php foreach (array_slice($products, 0, 6) as $p): ?>
          <div class="product-card">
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
              <span style="font-size:11px;color:#16a34a;font-weight:700;">Free Shipping</span>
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

  <!-- Trust Section (Dark Luxury Section replicating nexcart.in) -->
  <section class="container">
    <div class="trust-section">
      <div class="trust-head">
        <h2>The New Standard for Refurbished Tech</h2>
        <p>Nexcart lets you buy certified refurbished laptops and sell old laptops at fair prices with complete transparency.</p>
      </div>

      <div class="stats-row">
        <div class="stat-card">
          <div class="stat-number">50+</div>
          <div class="stat-label">Quality Checkpoints</div>
        </div>
        <div class="stat-card">
          <div class="stat-number">1 Year</div>
          <div class="stat-label">Full Warranty Coverage</div>
        </div>
        <div class="stat-card">
          <div class="stat-number">15,000+</div>
          <div class="stat-label">Satisfied Customers</div>
        </div>
        <div class="stat-card">
          <div class="stat-number">100%</div>
          <div class="stat-label">Data Sanitization</div>
        </div>
      </div>

      <div class="trust-cards-grid" style="padding:0 30px;">
        <div class="trust-item">
          <div class="trust-icon">🔍</div>
          <h3>Certified Quality Checks</h3>
          <p>Every laptop undergoes thorough diagnostic testing across display, keyboard, battery cycles, thermals, and motherboard.</p>
        </div>
        <div class="trust-item">
          <div class="trust-icon">💰</div>
          <h3>Fair & Transparent Pricing</h3>
          <p>Zero hidden pickup fees or last minute deductions. Get exact market valuation and genuine discounts on refurbished tech.</p>
        </div>
        <div class="trust-item">
          <div class="trust-icon">✨</div>
          <h3>Clean, Optimized & Ready</h3>
          <p>Professionally sanitized, cleaned internals, new thermal paste applied, and genuine fresh OS installation ready to use.</p>
        </div>
        <div class="trust-item">
          <div class="trust-icon">🛡️</div>
          <h3>Warranty & Support</h3>
          <p>Peace of mind with dedicated after-sale technical support, 7-day hassle-free replacement, and warranty coverage.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- How It Works Section -->
  <section class="how-it-works-section">
    <div class="container">
      <div class="section-header" style="text-align:center;display:block;margin-bottom:40px;">
        <h2>How Nexcart Works</h2>
        <p>Simple, smooth, and secure experience from start to finish</p>
      </div>

      <div class="process-grid">
        <div class="process-card">
          <div class="step-badge">1</div>
          <h3>Get Instant Valuation Quote</h3>
          <p>Select your laptop model, processor, and physical condition to receive an immediate market quote in under 60 seconds.</p>
        </div>
        <div class="process-card">
          <div class="step-badge">2</div>
          <h3>Free Doorstep Inspection</h3>
          <p>Choose a convenient date and time. Our verified executive visits your location for quick on-spot testing.</p>
        </div>
        <div class="process-card">
          <div class="step-badge">3</div>
          <h3>Instant Payment & Handover</h3>
          <p>Receive immediate cash or direct UPI/Bank transfer on the spot before handing over your device. 100% safe.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Customer Testimonials -->
  <section class="container">
    <div class="testimonials-section" style="padding:50px 30px;">
      <div class="section-header" style="text-align:center;display:block;margin-bottom:36px;">
        <h2 style="color:#ffffff;">What Our Customers Say</h2>
        <p style="color:#94a3b8;">Real experiences from buyers and sellers across Kolkata</p>
      </div>

      <div class="test-slider-container">
        <div class="test-card">
          <div class="test-rating">★★★★★</div>
          <p class="test-text">"Sold my MacBook Air easily. The executive came to my office in Sector V, checked the laptop, and transferred the money via UPI instantly. Smooth process!"</p>
          <div class="test-user">
            <div class="test-user-avatar">RV</div>
            <div>
              <div class="test-user-name">Rahul Verma</div>
              <div class="test-user-loc">Salt Lake, Kolkata</div>
            </div>
          </div>
        </div>

        <div class="test-card">
          <div class="test-rating">★★★★★</div>
          <p class="test-text">"Bought a refurbished ThinkPad X1 Carbon for my startup coding work. The machine looks brand new, battery health is 96%, and saved over ₱60,000!"</p>
          <div class="test-user">
            <div class="test-user-avatar">SR</div>
            <div>
              <div class="test-user-name">Suman Roy</div>
              <div class="test-user-loc">Ballygunge, Kolkata</div>
            </div>
          </div>
        </div>

        <div class="test-card">
          <div class="test-rating">★★★★★</div>
          <p class="test-text">"Transparent pricing with no last-minute bargaining. Nexcart gave the highest quote compared to other platforms. Highly recommended!"</p>
          <div class="test-user">
            <div class="test-user-avatar">NG</div>
            <div>
              <div class="test-user-name">Neha Gupta</div>
              <div class="test-user-loc">New Town, Kolkata</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Trending Tech Articles & Guides -->
  <section class="blog-section">
    <div class="container">
      <div class="section-header">
        <div>
          <h2>Trending Articles & Guides</h2>
          <p>Expert tips on buying refurbished tech and selling devices securely</p>
        </div>
      </div>

      <div class="blog-grid">
        <div class="blog-card">
          <img src="https://images.unsplash.com/photo-1588872657578-7efd1f1555ed?w=600&auto=format&fit=crop&q=80" alt="Data Wipe Guide" class="blog-img">
          <div class="blog-body">
            <span class="blog-tag">Security & Privacy</span>
            <h3>How to Securely Wipe Your Laptop Before Selling</h3>
            <p>Step-by-step guide to removing personal data, unlinking Apple iCloud and Microsoft accounts, and factory resetting.</p>
          </div>
        </div>

        <div class="blog-card">
          <img src="https://images.unsplash.com/photo-1517336714731-489689fd1ca8?w=600&auto=format&fit=crop&q=80" alt="MacBook Guide" class="blog-img">
          <div class="blog-body">
            <span class="blog-tag">Buying Guide</span>
            <h3>Top 5 Refurbished MacBooks for Students & Developers</h3>
            <p>Why the M1 and M2 MacBook Air continue to be the highest value laptops in 2026 for programming and creative tasks.</p>
          </div>
        </div>

        <div class="blog-card">
          <img src="https://images.unsplash.com/photo-1544244015-0df4b3ffc6b0?w=600&auto=format&fit=crop&q=80" alt="Eco Tech" class="blog-img">
          <div class="blog-body">
            <span class="blog-tag">Sustainability</span>
            <h3>Why Buying Refurbished Helps Fight E-Waste</h3>
            <p>Extending device lifecycle saves up to 80% carbon footprint compared to manufacturing new electronic hardware.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Tabbed FAQ Accordion (Buy vs Sell) -->
  <section class="faq-section">
    <div class="container">
      <div class="section-header" style="text-align:center;display:block;margin-bottom:30px;">
        <h2>Frequently Asked Questions</h2>
        <p>Everything you need to know about buying and selling on Nexcart</p>
      </div>

      <div class="faq-tabs">
        <button class="faq-tab-btn active" data-tab="sell">Selling Questions</button>
        <button class="faq-tab-btn" data-tab="buy">Buying Questions</button>
      </div>

      <div class="faq-container">
        <!-- Sell FAQs -->
        <div class="faq-group" id="faq-sell">
          <div class="faq-item open">
            <div class="faq-question">
              <span>How does the doorstep pickup and payment process work?</span>
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"></polyline></svg>
            </div>
            <div class="faq-answer">
              After you book a free pickup, our verified technician visits your address at the scheduled slot. They perform a 5-minute functional check. Once verified, the exact quote is paid directly to your UPI ID or Bank account before you hand over the laptop.
            </div>
          </div>

          <div class="faq-item">
            <div class="faq-question">
              <span>Is the doorstep pickup really 100% free?</span>
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"></polyline></svg>
            </div>
            <div class="faq-answer">
              Yes, doorstep inspection and pickup are completely free. If you decide not to sell after the inspection, there are zero cancellation fees.
            </div>
          </div>

          <div class="faq-item">
            <div class="faq-question">
              <span>Do I need the original box and invoice to sell?</span>
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"></polyline></svg>
            </div>
            <div class="faq-answer">
              Having the original charger is recommended for best valuation. The original invoice and box can fetch a small bonus, but you can still sell without them as long as you provide valid government ID proof.
            </div>
          </div>
        </div>

        <!-- Buy FAQs -->
        <div class="faq-group" id="faq-buy" style="display:none;">
          <div class="faq-item">
            <div class="faq-question">
              <span>What warranty is included with refurbished laptops?</span>
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"></polyline></svg>
            </div>
            <div class="faq-answer">
              All refurbished laptops sold by Nexcart include 6-Month to 1-Year comprehensive warranty, covering motherboard, display, and hardware components, plus a 7-Day replacement guarantee.
            </div>
          </div>

          <div class="faq-item">
            <div class="faq-question">
              <span>What are the cosmetic condition grades (Grade A / A+)?</span>
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"></polyline></svg>
            </div>
            <div class="faq-answer">
              Grade A+ indicates like-new condition with near zero cosmetic flaws. Grade A indicates excellent condition with minor microscopic handling signs. All grades are 100% fully functional with healthy batteries.
            </div>
          </div>
        </div>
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
      <a href="cart.php" class="btn-primary" style="width:100%;justify-content:center;font-size:14px;">
        Proceed to Checkout →
      </a>
    </div>
  </div>

  <!-- Product Detail / Quick View Modal -->
  <div class="modal-overlay" id="product-modal">
    <div class="modal-box">
      <button class="modal-close-btn" onclick="closeModal('product-modal')">✕</button>
      <div id="product-modal-content"></div>
    </div>
  </div>

  <!-- Pickup Success Confirmation Modal -->
  <div class="modal-overlay" id="pickup-success-modal">
    <div class="modal-box" id="pickup-success-details"></div>
  </div>

  <!-- Nexcart Footer -->
  <footer class="nexcart-footer">
    <div class="container">
      <div class="footer-top-grid">
        <div class="footer-brand">
          <h2>NEXCART</h2>
          <p>Smart, transparent way to buy certified refurbished laptops and sell old devices for instant cash.</p>
          <div style="font-size:13px;color:#cbd5e1;">
            📍 Hub: Sector V, Salt Lake City, Kolkata, West Bengal - 700091<br>
            📞 Support: +91 98301 12233 | ✉️ support@nexcart.in
          </div>
        </div>

        <div class="footer-col">
          <h4>Services</h4>
          <ul>
            <li><a href="sell.php">Sell Laptop</a></li>
            <li><a href="shop.php">Buy Laptop</a></li>
            <li><a href="sell.php?brand=Apple">Sell MacBook</a></li>
            <li><a href="shop.php?category=macbooks">Buy MacBook</a></li>
            <li><a href="contact.php?topic=recycle">Recycle Tech</a></li>
          </ul>
        </div>

        <div class="footer-col">
          <h4>Explore</h4>
          <ul>
            <li><a href="shop.php?category=gaming">Gaming Laptops</a></li>
            <li><a href="shop.php?category=business">Business Laptops</a></li>
            <li><a href="sell.php">Instant Valuation</a></li>
            <li><a href="track.php">Track Status</a></li>
            <li><a href="login.php">My Account</a></li>
          </ul>
        </div>

        <div class="footer-col">
          <h4>Help & Support</h4>
          <ul>
            <li><a href="contact.php">Contact Us</a></li>
            <li><a href="track.php">Track Order / Pickup</a></li>
            <li><a href="contact.php?topic=warranty">Warranty Policy</a></li>
            <li><a href="contact.php?topic=terms">Terms & Conditions</a></li>
          </ul>
        </div>

        <div class="footer-col">
          <h4>Newsletter</h4>
          <p style="font-size:12px;color:#94a3b8;margin-bottom:10px;">Get exclusive discount drops on refurbished MacBooks.</p>
          <input type="email" placeholder="Your email address" style="width:100%;height:38px;border-radius:4px;border:1px solid #334155;background:#0f172a;color:#ffffff;padding:0 10px;font-size:12px;margin-bottom:8px;">
          <button class="btn-primary" style="width:100%;padding:8px;font-size:12px;justify-content:center;" onclick="showToast('Subscribed to Nexcart drops!')">Subscribe</button>
        </div>
      </div>

      <div class="footer-bottom">
        <div>© <?php echo date('Y'); ?> Nexcart Technologies Pvt. Ltd. All rights reserved.</div>
        <div style="display:flex;gap:16px;">
          <a href="contact.php">Privacy Policy</a>
          <a href="contact.php">Terms of Service</a>
          <a href="contact.php">Security Guarantee</a>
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
    <!-- FREISM - 4B Interactive Script -->
  <script>
    function celebrateMember(card, message) {
      card.classList.remove('popped');
      void card.offsetWidth;
      card.classList.add('popped');
      const msgEl = card.querySelector('.member-toast-msg');
      if (msgEl) msgEl.textContent = message;
    }

    let freismHype = 100;
    function triggerTeamHype() {
      freismHype += 10;
      const counter = document.getElementById('hype-counter');
      if (counter) counter.textContent = freismHype;

      document.querySelectorAll('.freism-member-card').forEach((card, i) => {
        setTimeout(() => {
          card.classList.remove('popped');
          void card.offsetWidth;
          card.classList.add('popped');
        }, i * 100);
      });
    }
  </script>
</body>
</html>
