/**
 * NexCart - Global UI, Interactive Helpers & Offline Static Fallback Store
 */

// Detect whether we are running in static HTML mode (no XAMPP/PHP) or PHP mode
const NEXCART_PAGE_EXT = (window.location.protocol === 'file:' || window.location.pathname.endsWith('.html')) ? '.html' : '.php';

function nexcartPage(name, query = '') {
  return `${name}${NEXCART_PAGE_EXT}${query}`;
}

/* ==========================================================================
   Offline Fallback Catalog (All 9 Refurbished Products) & Demo Records
   ========================================================================== */
const FALLBACK_PRODUCTS = [
  {
    id: "prod-1",
    name: "Apple MacBook Air M1 (2020)",
    brand: "Apple",
    category: "macbooks",
    processor: "Apple M1 8-Core",
    ram: "8GB Unified Memory",
    storage: "256GB NVMe SSD",
    display: "13.3-inch Retina True Tone",
    condition: "Superb (Grade A+)",
    warranty: "1 Year Nexcart Warranty",
    price: 48999,
    original_price: 92900,
    discount: "47% OFF",
    rating: 4.9,
    reviews_count: 142,
    image: "https://images.unsplash.com/photo-1517336714731-489689fd1ca8?w=600&auto=format&fit=crop&q=80",
    in_stock: true,
    featured: true,
    description: "Certified refurbished Apple MacBook Air M1 with outstanding battery life (up to 18 hours), silent fanless design, and flawless Retina display. Includes original charger and 1-Year Nexcart comprehensive warranty."
  },
  {
    id: "prod-2",
    name: "Dell XPS 13 9310 InfinityEdge",
    brand: "Dell",
    category: "business",
    processor: "Intel Core i7-1185G7 (11th Gen)",
    ram: "16GB LPDDR4x",
    storage: "512GB PCIe M.2 SSD",
    display: "13.4-inch FHD+ 500 nits Anti-Glare",
    condition: "Like New (Grade A)",
    warranty: "1 Year Nexcart Warranty",
    price: 54999,
    original_price: 115000,
    discount: "52% OFF",
    rating: 4.8,
    reviews_count: 98,
    image: "https://images.unsplash.com/photo-1593642632823-8f785ba67e45?w=600&auto=format&fit=crop&q=80",
    in_stock: true,
    featured: true,
    description: "Ultra-slim premium business ultrabook crafted from machined aluminum and carbon fiber. Featuring 11th Gen Core i7, 16GB RAM, and crisp 16:10 display for top tier productivity."
  },
  {
    id: "prod-3",
    name: "Lenovo ThinkPad X1 Carbon Gen 9",
    brand: "Lenovo",
    category: "business",
    processor: "Intel Core i7-1165G7",
    ram: "16GB LPDDR4X",
    storage: "512GB NVMe SSD",
    display: "14.0-inch WUXGA IPS Low Power",
    condition: "Superb (Grade A+)",
    warranty: "1 Year Nexcart Warranty",
    price: 59999,
    original_price: 145000,
    discount: "58% OFF",
    rating: 4.9,
    reviews_count: 112,
    image: "https://images.unsplash.com/photo-1588872657578-7efd1f1555ed?w=600&auto=format&fit=crop&q=80",
    in_stock: true,
    featured: true,
    description: "The gold standard of corporate and developer laptops. Renowned ergonomic spill-resistant keyboard, military-spec durability, rapid charge battery, and enterprise security."
  },
  {
    id: "prod-4",
    name: "HP Pavilion 15 (2022)",
    brand: "HP",
    category: "budget",
    processor: "AMD Ryzen 5 5500U (6 Cores / 12 Threads)",
    ram: "8GB DDR4 (Upgradable)",
    storage: "512GB NVMe SSD",
    display: "15.6-inch Micro-Edge FHD IPS",
    condition: "Excellent (Grade A)",
    warranty: "6 Months Nexcart Warranty",
    price: 31999,
    original_price: 62000,
    discount: "48% OFF",
    rating: 4.7,
    reviews_count: 87,
    image: "https://images.unsplash.com/photo-1544244015-0df4b3ffc6b0?w=600&auto=format&fit=crop&q=80",
    in_stock: true,
    featured: true,
    description: "Versatile all-around laptop perfect for students, home office, and multimedia. Equipped with fast Ryzen 5 processor, B&O audio, and fast charging battery."
  },
  {
    id: "prod-5",
    name: "Lenovo Legion 5 Gaming Beast",
    brand: "Lenovo",
    category: "gaming",
    processor: "AMD Ryzen 7 5800H (8 Cores) + RTX 3060 6GB",
    ram: "16GB DDR4 3200MHz",
    storage: "1TB NVMe PCIe SSD",
    display: "15.6-inch 165Hz FHD 100% sRGB",
    condition: "Superb (Grade A+)",
    warranty: "1 Year Nexcart Warranty",
    price: 74999,
    original_price: 134000,
    discount: "44% OFF",
    rating: 4.9,
    reviews_count: 165,
    image: "https://images.unsplash.com/photo-1603302576837-37561b2e2302?w=600&auto=format&fit=crop&q=80",
    in_stock: true,
    featured: true,
    description: "High-performance powerhouse with RTX 3060 graphics (130W TGP), Coldfront 3.0 dual cooling, RGB TrueStrike keyboard, and ultra-smooth 165Hz color-accurate screen."
  },
  {
    id: "prod-6",
    name: "Acer Nitro 5 Gaming Laptop",
    brand: "Acer",
    category: "gaming",
    processor: "Intel Core i5-12500H + RTX 3050 4GB",
    ram: "16GB DDR4",
    storage: "512GB Gen4 SSD",
    display: "15.6-inch 144Hz IPS FHD",
    condition: "Excellent (Grade A)",
    warranty: "6 Months Nexcart Warranty",
    price: 52999,
    original_price: 89900,
    discount: "41% OFF",
    rating: 4.7,
    reviews_count: 92,
    image: "https://images.unsplash.com/photo-1525547719571-a2d4ac8945e2?w=600&auto=format&fit=crop&q=80",
    in_stock: true,
    featured: true,
    description: "Dominating budget gaming laptop featuring 12th Gen 12-core processor, dedicated NVIDIA RTX graphics, dual fans, and high-refresh 144Hz panel."
  },
  {
    id: "prod-7",
    name: "Apple MacBook Pro 14\" M2 Pro (2023)",
    brand: "Apple",
    category: "macbooks",
    processor: "Apple M2 Pro (10-Core CPU / 16-Core GPU)",
    ram: "16GB Unified Memory",
    storage: "512GB Superfast SSD",
    display: "14.2-inch Liquid Retina XDR 120Hz ProMotion",
    condition: "Flawless / Like New (Grade A+)",
    warranty: "1 Year Nexcart Warranty",
    price: 124999,
    original_price: 199900,
    discount: "37% OFF",
    rating: 5.0,
    reviews_count: 76,
    image: "https://images.unsplash.com/photo-1517336714731-489689fd1ca8?w=600&auto=format&fit=crop&q=80",
    in_stock: true,
    featured: false,
    description: "The ultimate pro machine for video editors, music producers, and power users. Liquid Retina XDR screen with 1000 nits sustained brightness, HDMI, SD slot, and MagSafe 3."
  },
  {
    id: "prod-8",
    name: "Asus ROG Zephyrus G14",
    brand: "Asus",
    category: "gaming",
    processor: "AMD Ryzen 9 5900HS + RTX 3060",
    ram: "16GB 3200MHz",
    storage: "1TB NVMe SSD",
    display: "14-inch QHD 120Hz 100% DCI-P3",
    condition: "Superb (Grade A+)",
    warranty: "1 Year Nexcart Warranty",
    price: 79999,
    original_price: 149000,
    discount: "46% OFF",
    rating: 4.8,
    reviews_count: 83,
    image: "https://images.unsplash.com/photo-1593642632823-8f785ba67e45?w=600&auto=format&fit=crop&q=80",
    in_stock: true,
    featured: false,
    description: "Ultra-portable compact 14-inch gaming titan weighing only 1.6kg. QHD high resolution display, AniMe Matrix lid, and stellar battery efficiency."
  },
  {
    id: "prod-9",
    name: "Dell Inspiron 14 5420",
    brand: "Dell",
    category: "budget",
    processor: "Intel Core i5-1235U (12th Gen)",
    ram: "16GB DDR4",
    storage: "512GB NVMe SSD",
    display: "14.0-inch 2.2K (2240x1400) 16:10 Display",
    condition: "Excellent (Grade A)",
    warranty: "6 Months Nexcart Warranty",
    price: 38999,
    original_price: 74000,
    discount: "47% OFF",
    rating: 4.6,
    reviews_count: 54,
    image: "https://images.unsplash.com/photo-1588872657578-7efd1f1555ed?w=600&auto=format&fit=crop&q=80",
    in_stock: true,
    featured: false,
    description: "Crisp 2.2K display in a modern platinum silver aluminum chassis. Fast 12th gen performance with ExpressCharge technology."
  }
];

const DEFAULT_ORDERS = [
  {
    id: "NEX-ORD-7021",
    timestamp: "2026-08-26 19:35:44",
    customer_name: "Nicole Ann",
    customer_email: "nicolebaring111@gmail.com",
    customer_phone: "09231600981",
    shipping_address: "CYCLONE VILL PUROK MANGA 2 TAYUD LILOAN CEBU",
    payment_method: "Cash / UPI on Delivery",
    items: [
      {
        id: "prod-2",
        name: "Dell XPS 13 9310 InfinityEdge",
        price: 54999,
        image: "https://images.unsplash.com/photo-1593642632823-8f785ba67e45?w=600&auto=format&fit=crop&q=80",
        condition: "Like New (Grade A)",
        warranty: "1 Year Nexcart Warranty",
        quantity: 1
      }
    ],
    subtotal: 54999,
    shipping_fee: 0,
    discount: 0,
    total_amount: 54999,
    status: "Order Confirmed",
    timeline: [
      { status: "Order Placed & Confirmed", time: "2026-08-26 19:35:44", done: true },
      { status: "50+ Point Quality Inspection", time: "In progress", done: true },
      { status: "Packaging & Dispatch", time: "Estimated in 24 hrs", done: false },
      { status: "Delivered to Doorstep", time: "Estimated 2-3 business days", done: false }
    ]
  },
  {
    id: "NEX-ORD-1042",
    timestamp: "2026-08-20 16:45:12",
    customer_name: "Rahul Verma",
    customer_email: "rahul.v@gmail.com",
    customer_phone: "9876543210",
    shipping_address: "Flat 3A, Park Street Heights, Kolkata - 700016",
    payment_method: "Cash / UPI on Delivery",
    items: [
      {
        id: "prod-1",
        name: "Apple MacBook Air M1 (2020)",
        price: 48999,
        quantity: 1,
        image: "https://images.unsplash.com/photo-1517336714731-489689fd1ca8?w=600&auto=format&fit=crop&q=80"
      }
    ],
    subtotal: 48999,
    shipping_fee: 0,
    discount: 0,
    total_amount: 48999,
    status: "Order Dispatched",
    timeline: [
      { status: "Order Placed", time: "2026-08-20 16:45:12", done: true },
      { status: "50+ Quality Certified", time: "2026-08-21 09:30:00", done: true },
      { status: "Order Dispatched", time: "2026-08-21 14:00:00", done: true },
      { status: "Delivered", time: "Estimated 2026-08-22", done: false }
    ]
  }
];

const DEFAULT_SELL_REQUESTS = [
  {
    id: "NEX-SELL-8921",
    timestamp: "2026-08-20 14:32:10",
    brand: "Apple",
    model: "MacBook Air M1",
    processor: "Apple M1",
    ram_storage: "8GB / 256GB SSD",
    condition: "Good (Minor scratches)",
    functional_status: "Fully Functional",
    estimated_quote: 36500,
    customer_name: "Sourav Mukherjee",
    customer_phone: "9830112233",
    customer_city: "Kolkata",
    customer_address: "Salt Lake Sector V, Block EP & GP",
    pickup_date: "2026-08-22",
    pickup_slot: "10:00 AM - 01:00 PM",
    status: "Pickup Scheduled",
    timeline: [
      { status: "Request Received", time: "2026-08-20 14:32:10", done: true },
      { status: "Pickup Scheduled", time: "2026-08-20 15:10:00", done: true },
      { status: "Quality Inspection", time: "Pending", done: false },
      { status: "Instant Payment Dispatched", time: "Pending", done: false }
    ]
  },
  {
    id: "NEX-SELL-8922",
    timestamp: "2026-08-21 11:15:40",
    brand: "Dell",
    model: "XPS 13",
    processor: "Intel Core i7 10th Gen",
    ram_storage: "16GB / 512GB SSD",
    condition: "Flawless / Like New",
    functional_status: "Fully Functional",
    estimated_quote: 42000,
    customer_name: "Priyanka Roy",
    customer_phone: "9831998877",
    customer_city: "Kolkata",
    customer_address: "Ballygunge Circular Road, Flat 4B",
    pickup_date: "2026-08-23",
    pickup_slot: "02:00 PM - 05:00 PM",
    status: "Executive Dispatched",
    timeline: [
      { status: "Request Received", time: "2026-08-21 11:15:40", done: true },
      { status: "Pickup Scheduled", time: "2026-08-21 12:00:00", done: true },
      { status: "Quality Inspection Passed", time: "2026-08-21 15:30:00", done: true },
      { status: "Instant Payment Dispatched", time: "2026-08-21 16:00:00", done: true }
    ]
  }
];

const DEFAULT_MESSAGES = [
  {
    id: "MSG-501",
    timestamp: "2026-08-21 09:12:00",
    name: "Arjun Sen",
    email: "arjun.sen@outlook.com",
    phone: "9830554433",
    subject: "Bulk Corporate Laptop Buyback",
    message: "We have 15 ThinkPad T490 laptops for office upgrade. What is the bulk valuation rate and pickup schedule?"
  }
];

const DEFAULT_USERS = [
  {
    id: "USR-101",
    name: "Sourav Mukherjee",
    email: "sourav@example.com",
    phone: "9830112233",
    password: "password123",
    role: "customer"
  },
  {
    id: "USR-102",
    name: "Rahul Verma",
    email: "rahul.v@gmail.com",
    phone: "9876543210",
    password: "password123",
    role: "customer"
  }
];

const NexCartStore = {
  _read(key, fallback) {
    try {
      const raw = localStorage.getItem(key);
      if (raw) return JSON.parse(raw);
    } catch (e) {}
    return JSON.parse(JSON.stringify(fallback));
  },
  _write(key, data) {
    try {
      localStorage.setItem(key, JSON.stringify(data));
    } catch (e) {}
  },
  getOrders() { return this._read('nexcart_orders', DEFAULT_ORDERS); },
  saveOrders(list) { this._write('nexcart_orders', list); },
  getSellRequests() { return this._read('nexcart_sell_requests', DEFAULT_SELL_REQUESTS); },
  saveSellRequests(list) { this._write('nexcart_sell_requests', list); },
  getMessages() { return this._read('nexcart_messages', DEFAULT_MESSAGES); },
  saveMessages(list) { this._write('nexcart_messages', list); },
  getUsers() { return this._read('nexcart_users', DEFAULT_USERS); },
  saveUsers(list) { this._write('nexcart_users', list); },
  nowString() {
    const d = new Date();
    return d.toISOString().replace('T', ' ').substring(0, 19);
  }
};

document.addEventListener('DOMContentLoaded', () => {
  initHeroSlider();
  initFaqAccordion();
  initLiveSearch();
  initMobileMenu();
  initQuickViewModal();
  if (typeof updateCartBadge === 'function') updateCartBadge();
  updateNavUserBadge();
});

function updateNavUserBadge() {
  try {
    const user = JSON.parse(localStorage.getItem('nexcart_current_user') || 'null');
    if (user && user.name) {
      const loginLinks = document.querySelectorAll('.nav-menu a[href^="login."]');
      loginLinks.forEach(a => {
        a.textContent = `👤 ${user.name.split(' ')[0]}`;
      });
    }
  } catch (e) {}
}

/* ==========================================================================
   Hero Slider
   ========================================================================== */
function initHeroSlider() {
  const slides = document.querySelectorAll('.nx-slide');
  const dots = document.querySelectorAll('.dot');
  if (!slides.length) return;

  let currentSlide = 0;
  let slideInterval = setInterval(nextSlide, 5000);

  function showSlide(index) {
    slides.forEach((s, i) => {
      s.classList.toggle('active', i === index);
    });
    dots.forEach((d, i) => {
      d.classList.toggle('active', i === index);
    });
    currentSlide = index;
  }

  function nextSlide() {
    let next = (currentSlide + 1) % slides.length;
    showSlide(next);
  }

  dots.forEach((dot, index) => {
    dot.addEventListener('click', () => {
      clearInterval(slideInterval);
      showSlide(index);
      slideInterval = setInterval(nextSlide, 5000);
    });
  });

  const slider = document.querySelector('.nx-hero-slider');
  if (slider) {
    slider.addEventListener('mouseenter', () => clearInterval(slideInterval));
    slider.addEventListener('mouseleave', () => {
      clearInterval(slideInterval);
      slideInterval = setInterval(nextSlide, 5000);
    });
  }
}

/* ==========================================================================
   FAQ Accordion & Tab Switcher
   ========================================================================== */
function initFaqAccordion() {
  const tabBtns = document.querySelectorAll('.faq-tab-btn');
  const faqGroups = document.querySelectorAll('.faq-group');

  tabBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      tabBtns.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');

      const targetTab = btn.dataset.tab;
      faqGroups.forEach(group => {
        if (group.id === `faq-${targetTab}`) {
          group.style.display = 'block';
        } else {
          group.style.display = 'none';
        }
      });
    });
  });

  document.querySelectorAll('.faq-question').forEach(q => {
    q.addEventListener('click', () => {
      const item = q.closest('.faq-item');
      const isOpen = item.classList.contains('open');

      const parent = item.parentElement;
      parent.querySelectorAll('.faq-item').forEach(i => i.classList.remove('open'));

      if (!isOpen) {
        item.classList.add('open');
      }
    });
  });
}

/* ==========================================================================
   Live Search Bar (Works with PHP API + Offline Fallback!)
   ========================================================================== */
function initLiveSearch() {
  const searchInput = document.getElementById('global-search-input');
  const dropdown = document.getElementById('global-search-dropdown');
  if (!searchInput || !dropdown) return;

  let debounceTimer;

  searchInput.addEventListener('input', (e) => {
    clearTimeout(debounceTimer);
    const query = e.target.value.trim();

    if (query.length < 2) {
      dropdown.classList.remove('active');
      dropdown.innerHTML = '';
      return;
    }

    debounceTimer = setTimeout(async () => {
      let matches = [];
      try {
        const res = await fetch(`api/products.php?q=${encodeURIComponent(query)}`);
        const json = await res.json();
        if (json.success) matches = json.data;
      } catch (err) {
        const allProds = await loadProductsCache();
        const lower = query.toLowerCase();
        matches = allProds.filter(p =>
          p.name.toLowerCase().includes(lower) ||
          p.brand.toLowerCase().includes(lower) ||
          p.category.toLowerCase().includes(lower) ||
          p.processor.toLowerCase().includes(lower)
        );
      }

      if (matches.length > 0) {
        dropdown.innerHTML = matches.slice(0, 5).map(prod => `
          <div class="search-result-item" onclick="openProductModal('${prod.id}')">
            <img src="${prod.image}" alt="${prod.name}">
            <div class="info">
              <h4>${prod.name}</h4>
              <p>₱${prod.price.toLocaleString('en-PH')} <span style="color:#64748b;font-weight:normal;font-size:11px;">(${prod.condition})</span></p>
            </div>
          </div>
        `).join('');
        dropdown.classList.add('active');
      } else {
        dropdown.innerHTML = `<div style="padding:16px;text-align:center;font-size:13px;color:#64748b;">No matching refurbished laptops found.</div>`;
        dropdown.classList.add('active');
      }
    }, 200);
  });

  document.addEventListener('click', (e) => {
    if (!searchInput.contains(e.target) && !dropdown.contains(e.target)) {
      dropdown.classList.remove('active');
    }
  });
}

/* ==========================================================================
   Mobile Menu Toggle
   ========================================================================== */
function initMobileMenu() {
  const toggleBtn = document.querySelector('.mobile-menu-btn');
  const navMenu = document.querySelector('.nav-menu');
  if (toggleBtn && navMenu) {
    toggleBtn.addEventListener('click', () => {
      navMenu.classList.toggle('mobile-open');
    });
  }
}

/* ==========================================================================
   Product Cache & Quick View Modal
   ========================================================================== */
let allLoadedProducts = [];

async function loadProductsCache() {
  if (allLoadedProducts.length > 0) return allLoadedProducts;
  try {
    const res = await fetch('api/products.php');
    const json = await res.json();
    if (json.success && json.data.length > 0) {
      allLoadedProducts = json.data;
      return allLoadedProducts;
    }
  } catch (e) {}
  try {
    const res = await fetch('data/products.json');
    const data = await res.json();
    if (Array.isArray(data) && data.length > 0) {
      allLoadedProducts = data;
      return allLoadedProducts;
    }
  } catch (e) {}
  allLoadedProducts = FALLBACK_PRODUCTS;
  return allLoadedProducts;
}

async function openProductModal(productId) {
  const products = await loadProductsCache();
  const prod = products.find(p => p.id === productId);
  if (!prod) return;

  let modalOverlay = document.getElementById('product-modal');
  let modalContent = document.getElementById('product-modal-content');
  if (!modalOverlay) {
    modalOverlay = document.createElement('div');
    modalOverlay.className = 'modal-overlay';
    modalOverlay.id = 'product-modal';
    modalOverlay.innerHTML = `
      <div class="modal-box">
        <button class="modal-close-btn" onclick="closeModal('product-modal')">✕</button>
        <div id="product-modal-content"></div>
      </div>
    `;
    modalOverlay.addEventListener('click', (e) => {
      if (e.target === modalOverlay) modalOverlay.classList.remove('active');
    });
    document.body.appendChild(modalOverlay);
    modalContent = document.getElementById('product-modal-content');
  }

  modalContent.innerHTML = `
    <div style="display:grid;grid-template-columns:1fr 1.2fr;gap:24px;align-items:center;">
      <div style="background:#f5f5f7;border-radius:12px;padding:20px;text-align:center;">
        <img src="${prod.image}" alt="${prod.name}" style="max-height:220px;margin:0 auto;object-fit:contain;">
      </div>
      <div>
        <span class="badge-condition" style="display:inline-block;margin-bottom:8px;">${prod.condition}</span>
        <h2 style="font-size:20px;font-weight:800;margin-bottom:8px;">${prod.name}</h2>
        <div style="font-size:13px;color:#0071e3;font-weight:600;margin-bottom:12px;">🛡️ ${prod.warranty}</div>
        <p style="font-size:13px;color:#64748b;margin-bottom:16px;line-height:1.5;">${prod.description}</p>
        
        <div style="background:#f8fafc;padding:12px;border-radius:8px;font-size:12px;margin-bottom:18px;">
          <div><strong>Processor:</strong> ${prod.processor}</div>
          <div><strong>RAM & Storage:</strong> ${prod.ram} / ${prod.storage}</div>
          <div><strong>Display:</strong> ${prod.display}</div>
        </div>

        <div style="display:flex;align-items:baseline;gap:12px;margin-bottom:20px;">
          <span style="font-size:24px;font-weight:800;color:#0f172a;">₱${prod.price.toLocaleString('en-PH')}</span>
          <span style="font-size:14px;color:#94a3b8;text-decoration:line-through;">₱${prod.original_price.toLocaleString('en-PH')}</span>
          <span style="color:#ef4444;font-weight:700;font-size:12px;">${prod.discount}</span>
        </div>

        <div style="display:flex;gap:10px;">
          <button class="btn-primary" onclick="addToCart('${prod.id}'); closeModal('product-modal');" style="flex:1;justify-content:center;">
            Add to Cart
          </button>
        </div>
      </div>
    </div>
  `;

  modalOverlay.classList.add('active');
}

function closeModal(modalId) {
  const modal = document.getElementById(modalId);
  if (modal) modal.classList.remove('active');
}

function initQuickViewModal() {
  document.querySelectorAll('.modal-overlay').forEach(modal => {
    modal.addEventListener('click', (e) => {
      if (e.target === modal) {
        modal.classList.remove('active');
      }
    });
  });
}

/* ==========================================================================
   Toast Notification Helper
   ========================================================================== */
function showToast(message, type = 'success') {
  let toast = document.getElementById('global-toast');
  if (!toast) {
    toast = document.createElement('div');
    toast.id = 'global-toast';
    toast.className = 'toast-message';
    document.body.appendChild(toast);
  }

  const icon = type === 'success' ? '✅' : type === 'error' ? '⚠️' : 'ℹ️';
  toast.innerHTML = `<span>${icon}</span><span>${message}</span>`;
  toast.classList.add('show');

  setTimeout(() => {
    toast.classList.remove('show');
  }, 3500);
}
