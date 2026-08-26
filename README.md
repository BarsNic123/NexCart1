# ⚡ NexCart - Premium Refurbished Laptops & Tech Buyback Platform

A complete frontend and lightweight PHP backend startup web application inspired by [nexcart.in](https://nexcart.in/). Designed for buying certified refurbished laptops and selling old devices with doorstep pickup, instant valuation, shopping cart, and live tracking.

---

## 🚀 Key Features & Functionalities

1. **Interactive Device Valuation Engine & Pickup Scheduler (`sell.php` / `js/valuation.js` / `api/sell_request.php`)**:
   - Multi-step interactive pricing wizard (Select Brand -> Select Processor/Specs -> Select Condition).
   - Dynamic real-time payout quote calculator.
   - Schedule free doorstep pickup with time slot and address validation.
   - Backend PHP API creates a unique ticket reference (`NEX-SELL-XXXX`).

2. **Refurbished Laptops Store & Live Search Filter (`shop.php` / `api/products.php`)**:
   - Certified refurbished laptops & MacBooks (Apple, Dell, HP, Lenovo, Asus, Acer, MSI).
   - Real-time instant live search with dropdown suggestions.
   - Filter by Category (MacBooks, Gaming, Business, Budget) and Brand.
   - Interactive Product Quick-View modal with specifications, warranty details, and condition grades.

3. **Shopping Cart Drawer & Checkout (`cart.php` / `js/cart.js` / `api/order.php`)**:
   - Slide-out mini cart drawer and dedicated cart page.
   - Add to cart, quantity modifier, item remover, promo code discount (`NEXCART1000`).
   - Order checkout form with doorstep delivery and Cash/UPI on Delivery payment options.
   - Generates Order confirmation with ID (`NEX-ORD-XXXX`).

4. **Real-time Order & Pickup Status Tracker (`track.php` / `api/track.php` / `js/tracker.js`)**:
   - Customers can look up status using their Order ID, Pickup Ticket, or Phone number.
   - Visual milestone timeline displaying progress stages (Request Received -> Inspection -> Dispatched/Paid).

5. **Startup Operations / Founder Admin Panel (`admin.php` / `api/admin_action.php`)**:
   - High-level business metrics (Total Orders, Total Sell Tickets, Revenue, Inquiries).
   - Interactive status updater for sell pickup tickets and store orders.
   - View contact messages and bulk corporate buyback inquiries.

6. **Modern UI with Bootstrap 5 & Custom Nexcart Aesthetics**:
   - Bootstrap 5.3 UI framework & Bootstrap Icons integration.
   - Dark tech hero banner with autoplaying slider.
   - Luxury brand strip with smooth hover animations.
   - Services grid and trust stats (50+ checks, 1-Year Warranty).
   - Tabbed FAQ accordion (Buying FAQs vs Selling FAQs).
   - 100% responsive across mobile phones, tablets, and desktops.

---

## 📂 Project Architecture

```
NexCart1/
├── index.php                 # Main homepage (Hero Slider, Services, Valuation CTA, Store, Reviews, FAQ)
├── index.html                # Static fallback entrypoint
├── sell.php                  # Dedicated Sell Laptop & Valuation Booking Page
├── shop.php                  # Refurbished Laptops & MacBooks Catalog with Filters & Search
├── cart.php                  # Cart & Checkout Page
├── track.php                 # Order & Pickup Status Tracker
├── contact.php               # Contact & Support Page
├── admin.php                 # Lightweight Admin Dashboard for Orders & Pickup Requests
├── api/
│   ├── sell_request.php      # PHP handler for valuation & pickup booking
│   ├── order.php             # PHP handler for checkout and order placement
│   ├── track.php             # PHP endpoint for tracking order/pickup tickets
│   ├── products.php          # PHP endpoint for product data & live search
│   ├── contact.php           # PHP handler for contact messages
│   └── admin_action.php      # PHP handler for status updates in admin
├── data/
│   ├── products.json         # Seed catalog of refurbished laptops & MacBooks
│   ├── sell_requests.json    # Persistent JSON datastore for pickup tickets
│   ├── orders.json           # Persistent JSON datastore for orders
│   └── messages.json         # Persistent JSON datastore for contact inquiries
├── css/
│   ├── style.css             # Main stylesheet matching nexcart.in colors and typography
│   └── responsive.css        # Mobile and tablet layout adaptations
├── js/
│   ├── main.js               # Global UI, Hero Slider, FAQ accordion, Live Search, Mini-Cart
│   ├── valuation.js          # Multi-step device pricing engine & booking handler
│   ├── cart.js               # Cart state management & checkout validation
│   └── tracker.js            # Status lookup & timeline renderer
└── README.md                 # Documentation
```

---

## 🛠️ Quick Start & Local Running

### Option 1: Using PHP Built-in Server (Zero Configuration)
Navigate to the project root and run:
```bash
php -S localhost:8000
```
Open your browser at [http://localhost:8000](http://localhost:8000).

### Option 2: Using XAMPP / WAMP / Apache
1. Copy the `NexCart1` folder into your `htdocs` or `www` directory.
2. Start the Apache service.
3. Visit `http://localhost/NexCart1/` in your browser.

---

## 🧪 Testing & Verification Sample IDs

- **Track Sample Pickup Ticket**: Enter `NEX-SELL-8921` on [track.php](track.php)
- **Track Sample Store Order**: Enter `NEX-ORD-1042` on [track.php](track.php)
- **Promo Code for Checkout**: Use `NEXCART1000` on the checkout page for ₱1,000 off!
- **Admin Panel**: Visit [admin.php](admin.php) to update ticket and order statuses in real-time.
