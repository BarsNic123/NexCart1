/**
 * NexCart - Global UI & Interactive Helpers
 */

document.addEventListener('DOMContentLoaded', () => {
  initHeroSlider();
  initFaqAccordion();
  initLiveSearch();
  initMobileMenu();
  initQuickViewModal();
  updateCartBadge();
});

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
  // Tab switcher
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

  // Accordion open/close
  document.querySelectorAll('.faq-question').forEach(q => {
    q.addEventListener('click', () => {
      const item = q.closest('.faq-item');
      const isOpen = item.classList.contains('open');

      // Close other items in group
      const parent = item.parentElement;
      parent.querySelectorAll('.faq-item').forEach(i => i.classList.remove('open'));

      if (!isOpen) {
        item.classList.add('open');
      }
    });
  });
}

/* ==========================================================================
   Live Search Bar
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
      try {
        const res = await fetch(`api/products.php?q=${encodeURIComponent(query)}`);
        const json = await res.json();
        
        if (json.success && json.data.length > 0) {
          dropdown.innerHTML = json.data.slice(0, 5).map(prod => `
            <div class="search-result-item" onclick="openProductModal('${prod.id}')">
              <img src="${prod.image}" alt="${prod.name}">
              <div class="info">
                <h4>${prod.name}</h4>
                <p>₹${prod.price.toLocaleString('en-IN')} <span style="color:#64748b;font-weight:normal;font-size:11px;">(${prod.condition})</span></p>
              </div>
            </div>
          `).join('');
          dropdown.classList.add('active');
        } else {
          dropdown.innerHTML = `<div style="padding:16px;text-align:center;font-size:13px;color:#64748b;">No matching refurbished laptops found.</div>`;
          dropdown.classList.add('active');
        }
      } catch (err) {
        console.error('Search error:', err);
      }
    }, 250);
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
   Product Quick View Modal
   ========================================================================== */
let allLoadedProducts = [];

async function loadProductsCache() {
  if (allLoadedProducts.length > 0) return allLoadedProducts;
  try {
    const res = await fetch('api/products.php');
    const json = await res.json();
    if (json.success) {
      allLoadedProducts = json.data;
    }
  } catch (e) {
    console.error(e);
  }
  return allLoadedProducts;
}

async function openProductModal(productId) {
  const products = await loadProductsCache();
  const prod = products.find(p => p.id === productId);
  if (!prod) return;

  const modalOverlay = document.getElementById('product-modal');
  const modalContent = document.getElementById('product-modal-content');
  if (!modalOverlay || !modalContent) return;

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
          <span style="font-size:24px;font-weight:800;color:#0f172a;">₹${prod.price.toLocaleString('en-IN')}</span>
          <span style="font-size:14px;color:#94a3b8;text-decoration:line-through;">₹${prod.original_price.toLocaleString('en-IN')}</span>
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
