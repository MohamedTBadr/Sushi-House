<!DOCTYPE html><html lang="en"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Order #SH-4829 — Sushi House Admin</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script id="tailwind-config">/** @type {import('tailwindcss').Config} */
globalThis.tailwind = globalThis.tailwind || {};
globalThis.tailwind.config = {
  darkMode: 'class',
  theme: {
    extend: {
      colors: {
        'primary': '#B83D35',
        'on-primary': '#FFFFFF',
        'primary-container': '#FFEDEA',
        'on-primary-container': '#8A1B18',
        'secondary': '#242424',
        'on-secondary': '#FFFFFF',
        'secondary-container': '#E7E2D9',
        'on-secondary-container': '#1D1C16',
        'accent': '#D9A45B',
        'on-accent': '#242424',
        'accent-container': '#FFEEDD',
        'on-accent-container': '#452B00',
        'surface': '#FAF5EC',
        'on-surface': '#242424',
        'surface-container-lowest': '#FFFFFF',
        'surface-container-low': '#F5F0E7',
        'surface-container': '#E8E0D5',
        'on-surface-variant': '#615E57',
        'muted-text': '#777777',
        'border': '#E8E0D5',
        'outline': '#7A7770',
        'outline-variant': '#E8E0D5',
        'success': '#27845B',
        'on-success': '#FFFFFF',
        'success-container': '#E6F4ED',
        'on-success-container': '#144D34',
        'warning': '#D99A36',
        'on-warning': '#242424',
        'warning-container': '#FFF4E0',
        'on-warning-container': '#633F00',
        'error': '#C43D3D',
        'on-error': '#FFFFFF',
        'error-container': '#FFEDEA',
        'on-error-container': '#690005',
      },
      borderRadius: {
        'sm': '8px',
        'DEFAULT': '12px',
        'md': '14px',
        'lg': '16px',
        'xl': '18px',
        'full': '9999px',
      },
      spacing: {
        'gutter-xs': '4px',
        'gutter-sm': '8px',
        'gutter-md': '16px',
        'gutter-lg': '24px',
        'gutter-xl': '32px',
        'section-md': '48px',
        'section-lg': '64px',
        'page-margin': '24px',
      },
      fontFamily: {
        'display': ['"Playfair"', 'sans-serif'],
        'headline': ['"Playfair"', 'sans-serif'],
        'title': ['"Poppins"', 'sans-serif'],
        'body': ['"Poppins"', 'sans-serif'],
        'label': ['"Poppins"', 'sans-serif'],
        'mono': ['"Source Code Pro"', 'monospace'],
      },
      fontSize: {
        'display-lg': ['56px', { lineHeight: '62px', letterSpacing: '-0.75px', fontWeight: '700' }],
        'display-lg-mobile': ['32px', { lineHeight: '38px', letterSpacing: '-0.5px', fontWeight: '700' }],
        'headline-lg': ['36px', { lineHeight: '44px', letterSpacing: '-0.25px', fontWeight: '600' }],
        'headline-lg-mobile': ['28px', { lineHeight: '34px', letterSpacing: '-0.25px', fontWeight: '600' }],
        'headline-md': ['28px', { lineHeight: '34px', letterSpacing: '0px', fontWeight: '600' }],
        'headline-sm': ['22px', { lineHeight: '28px', letterSpacing: '0px', fontWeight: '600' }],
        'title-lg': ['18px', { lineHeight: '26px', letterSpacing: '0px', fontWeight: '600' }],
        'title-md': ['16px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '600' }],
        'title-sm': ['14px', { lineHeight: '20px', letterSpacing: '0.1px', fontWeight: '600' }],
        'body-lg': ['16px', { lineHeight: '26px', letterSpacing: '0px', fontWeight: '400' }],
        'body-md': ['14px', { lineHeight: '22px', letterSpacing: '0px', fontWeight: '400' }],
        'body-sm': ['12px', { lineHeight: '18px', letterSpacing: '0.1px', fontWeight: '400' }],
        'label-lg': ['14px', { lineHeight: '20px', letterSpacing: '0.1px', fontWeight: '500' }],
        'label-md': ['12px', { lineHeight: '16px', letterSpacing: '0.25px', fontWeight: '500' }],
        'label-sm': ['11px', { lineHeight: '14px', letterSpacing: '0.4px', fontWeight: '500' }],
        'mono-md': ['13px', { lineHeight: '18px', letterSpacing: '0px', fontWeight: '500' }],
      },
      transitionDuration: {
        'state-change': '150ms',
        'surface-enter': '220ms',
        'surface-exit': '150ms',
      },
      transitionDelay: {
        'state-change': '0ms',
        'surface-enter': '0ms',
        'surface-exit': '0ms',
      },
      transitionTimingFunction: {
        'state-change': 'ease-out',
        'surface-enter': 'cubic-bezier(0.2, 0, 0, 1)',
        'surface-exit': 'cubic-bezier(0.3, 0, 1, 1)',
      },
    },
  },
};
if (typeof module !== 'undefined') module.exports = globalThis.tailwind.config;
</script>
  <link href="https://fonts.googleapis.com/css2?family=Playfair:wght@600;700&amp;family=Poppins:wght@400;500;600&amp;family=Source+Code+Pro:wght@500&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet">
  <style>.material-symbols-outlined { display: inline-block; width: 1em; height: 1em; line-height: 1 !important; box-sizing: content-box; overflow: hidden; white-space: nowrap; direction: ltr; vertical-align: middle; } [hidden] { display: none !important; }</style>
</head>
<body class="bg-surface text-on-surface dark:bg-secondary dark:text-on-secondary font-body antialiased transition-colors duration-state-change">
  <div class="min-h-[1024px] flex" data-stitch-vh="min-h-[1024px]===min-h-screen">
    <aside class="w-64 shrink-0 hidden lg:flex flex-col justify-between min-h-[1024px] bg-secondary dark:bg-on-secondary-container text-on-secondary border-e border-border dark:border-outline/30 p-gutter-md" data-stitch-vh="min-h-[1024px]===min-h-screen">
      <div class="flex flex-col gap-gutter-lg">
        <a href="admin_dashboard_overview.html" class="flex items-center gap-gutter-sm px-gutter-sm py-2">
          <span class="w-8 h-8 rounded-full bg-primary text-on-primary flex items-center justify-center font-headline text-title-sm">寿</span>
          <div><span data-i18n="brand" class="block font-headline text-title-md text-on-secondary">Sushi House</span><span data-i18n="admin_console" class="block text-label-md text-accent">Admin Console</span></div>
        </a>
        <nav class="flex flex-col gap-gutter-xs">
          <a href="admin_dashboard_overview.html" class="flex items-center gap-gutter-sm px-3 py-2.5 rounded text-secondary-container hover:bg-on-surface-variant/20 text-label-lg"><span class="material-symbols-outlined text-title-md" aria-hidden="true">dashboard</span><span data-i18n="nav_dash">Dashboard</span></a>
          <a href="{{ route('orders.index') }}" class="flex items-center gap-gutter-sm px-3 py-2.5 rounded bg-primary text-on-primary text-label-lg"><span class="material-symbols-outlined text-title-md" aria-hidden="true">receipt_long</span><span data-i18n="nav_orders">Orders</span></a>
          <a href="{{ route('products.create') }}" class="flex items-center gap-gutter-sm px-3 py-2.5 rounded text-secondary-container hover:bg-on-surface-variant/20 text-label-lg"><span class="material-symbols-outlined text-title-md" aria-hidden="true">restaurant_menu</span><span data-i18n="nav_products">Products</span></a>
          <a href="{{ route('categories.index') }}" class="flex items-center gap-gutter-sm px-3 py-2.5 rounded text-secondary-container hover:bg-on-surface-variant/20 text-label-lg"><span class="material-symbols-outlined text-title-md" aria-hidden="true">category</span><span data-i18n="nav_cats">Categories</span></a>
          <a href="admin_inventory.html" class="flex items-center gap-gutter-sm px-3 py-2.5 rounded text-secondary-container hover:bg-on-surface-variant/20 text-label-lg"><span class="material-symbols-outlined text-title-md" aria-hidden="true">inventory_2</span><span data-i18n="nav_inv">Inventory</span></a>
          <a href="admin_customers.html" class="flex items-center gap-gutter-sm px-3 py-2.5 rounded text-secondary-container hover:bg-on-surface-variant/20 text-label-lg"><span class="material-symbols-outlined text-title-md" aria-hidden="true">group</span><span data-i18n="nav_cust">Customers</span></a>
          <a href="admin_promotions_coupons.html" class="flex items-center gap-gutter-sm px-3 py-2.5 rounded text-secondary-container hover:bg-on-surface-variant/20 text-label-lg"><span class="material-symbols-outlined text-title-md" aria-hidden="true">local_offer</span><span data-i18n="nav_promo">Promotions</span></a>
          <a href="admin_reviews.html" class="flex items-center gap-gutter-sm px-3 py-2.5 rounded text-secondary-container hover:bg-on-surface-variant/20 text-label-lg"><span class="material-symbols-outlined text-title-md" aria-hidden="true">reviews</span><span data-i18n="nav_rev">Reviews</span></a>
          <a href="admin_reports_analytics.html" class="flex items-center gap-gutter-sm px-3 py-2.5 rounded text-secondary-container hover:bg-on-surface-variant/20 text-label-lg"><span class="material-symbols-outlined text-title-md" aria-hidden="true">bar_chart</span><span data-i18n="nav_rep">Reports</span></a>
          <a href="admin_settings.html" class="flex items-center gap-gutter-sm px-3 py-2.5 rounded text-secondary-container hover:bg-on-surface-variant/20 text-label-lg"><span class="material-symbols-outlined text-title-md" aria-hidden="true">settings</span><span data-i18n="nav_set">Settings</span></a>
        </nav>
      </div>
      <div class="border-t border-outline/30 pt-gutter-md"><p class="px-3 text-title-sm text-on-secondary">Kenji Mori</p></div>
    </aside>

    <div class="flex-1 flex flex-col min-w-0">
      <header class="bg-surface-container-lowest dark:bg-on-secondary-container border-b border-border dark:border-outline/30 px-gutter-lg h-16 flex items-center justify-between gap-gutter-md">
        <div class="flex items-center gap-gutter-md">
          <a href="{{ route('orders.index') }}" data-i18n="back_orders" class="text-label-md text-on-surface-variant dark:text-secondary-container hover:text-primary dark:hover:text-accent">← Orders</a>
          <h1 class="font-headline text-title-lg text-on-surface dark:text-on-secondary tabular-nums">Order #SH-4829</h1>
          <span id="order-status-pill" data-i18n="st_prep" class="px-3 py-1 rounded-full bg-warning-container text-on-warning-container text-label-md">Preparing</span>
        </div>
        <div class="flex flex-wrap items-center gap-gutter-sm">
          <button type="button" id="lang-toggle" aria-label="Switch language to Arabic" class="h-9 px-3 rounded-full border border-border dark:border-outline/40 bg-surface-container-lowest dark:bg-secondary text-on-surface dark:text-on-secondary flex items-center justify-center transition-colors duration-state-change">
            <span id="lang-toggle-label" data-design-text-token="label-md" class="text-label-md">عربي</span>
          </button>
          <button type="button" id="theme-toggle" aria-label="Toggle dark mode" class="w-9 h-9 rounded-full border border-border dark:border-outline/40 bg-surface-container-lowest dark:bg-secondary text-on-surface dark:text-on-secondary flex items-center justify-center transition-colors duration-state-change">
            <span id="theme-toggle-icon" class="material-symbols-outlined text-title-md" aria-hidden="true">dark_mode</span>
          </button>
          <button type="button" onclick="confirmStatus(&#39;Ready for Pickup / Out for Delivery&#39;)" data-i18n="btn_ready" class="bg-primary text-on-primary px-gutter-md py-2 rounded text-label-md">Mark Ready</button>
          <button type="button" onclick="confirmStatus(&#39;Cancelled&#39;)" data-i18n="btn_cancel" class="bg-error text-on-error px-gutter-md py-2 rounded text-label-md">Cancel Order</button>
        </div>
      </header>

      <main class="flex-1 p-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-start">
        <div class="lg:col-span-8 flex flex-col gap-gutter-lg">
          <section class="bg-surface-container-lowest dark:bg-on-secondary-container rounded-lg border border-border dark:border-outline/30 overflow-hidden">
            <div class="p-gutter-md border-b border-border dark:border-outline/30"><h2 data-i18n="order_items" class="font-headline text-title-lg">Order Items</h2></div>
            <table class="w-full text-start border-collapse">
              <thead class="bg-surface-container-low dark:bg-secondary/80 border-b border-border dark:border-outline/30">
                <tr>
                  <th data-i18n="th_prod" class="px-4 py-3 text-label-md text-on-surface-variant dark:text-secondary-container">Product</th>
                  <th data-i18n="th_var" class="px-4 py-3 text-label-md text-on-surface-variant dark:text-secondary-container">Variant &amp; Add-ons</th>
                  <th data-i18n="th_qty" class="px-4 py-3 text-label-md text-on-surface-variant dark:text-secondary-container">Qty</th>
                  <th data-i18n="th_sub" class="px-4 py-3 text-label-md text-on-surface-variant dark:text-secondary-container text-end">Subtotal</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-border dark:divide-outline/30">
                <tr>
                  <td class="px-4 py-3 flex items-center gap-3"><img src="https://lh3.googleusercontent.com/aida/ALJJyrCjeFh2ljvdkaU7jLBgT8ExngHvEd0tzlbUxx4zFU6IwLB4EKw_FIf3tWPTbh84vOinO2Hd5VagspoEVnLgpdxY0URtqXOQAfT6hWmojoSXh0RfFwtDlQ8vd20yGL4suvkLsCfICh_kl68SYmiABlMTgQrOgolhB9YOJ-6k4BLZQu4CA1SScdseMGqFl7IYtKe-x0-6O7ZC9HxCHk8Wk0vyrP2iWQDnHEC46p4nFnr_U37TGDPf" alt="Otoro" class="w-12 h-10 rounded object-cover"><span>Otoro Bluefin Nigiri</span></td>
                  <td class="px-4 py-3 text-body-sm text-on-surface-variant dark:text-secondary-container">Regular (2 pcs), Fresh Wasabi</td>
                  <td class="px-4 py-3 tabular-nums">2</td>
                  <td class="px-4 py-3 text-end tabular-nums">$43.00</td>
                </tr>
                <tr>
                  <td class="px-4 py-3 flex items-center gap-3"><img src="https://lh3.googleusercontent.com/aida/ALJJyrA4llyZYpTOMppOXR-X7YWHGbu69ah5oevMx3eNcx0gI208q_k79LE3N_Wk_OQcUUYuqsE0bHjIB-WoTfbs4QKKSzywi1lACY5_7RSctZWsQRlcKrHeFB3iWYBMtG6t6-aaCmwy24gjZa2YcYKBpvw5KTiXZbCerBAvW7FFnqX4ZRfKDsXGCTIJw8J38OZUZPGNsxn39ANHxmxjluVUmAAB88RoIbaMh56nbzXVgN8-DHEyeLDljjQBx9k" alt="Dragon Roll" class="w-12 h-10 rounded object-cover"><span>Kyoto Dragon Roll</span></td>
                  <td class="px-4 py-3 text-body-sm text-on-surface-variant dark:text-secondary-container">8 pcs, Extra Unagi Tare</td>
                  <td class="px-4 py-3 tabular-nums">1</td>
                  <td class="px-4 py-3 text-end tabular-nums">$22.00</td>
                </tr>
              </tbody>
            </table>
          </section>

          <section class="bg-surface-container-lowest dark:bg-on-secondary-container rounded-lg border border-border dark:border-outline/30 p-gutter-lg flex flex-col gap-gutter-sm">
            <h2 data-i18n="timeline" class="font-headline text-title-lg">Order Timeline</h2>
            <div class="flex flex-wrap gap-gutter-md text-body-sm pt-gutter-xs">
              <span class="px-3 py-1.5 rounded bg-success-container text-on-success-container">1. Placed · 6:42 PM</span>
              <span class="px-3 py-1.5 rounded bg-success-container text-on-success-container">2. Confirmed · 6:44 PM</span>
              <span class="px-3 py-1.5 rounded bg-warning-container text-on-warning-container">3. Preparing · Active</span>
              <span class="px-3 py-1.5 rounded bg-surface-container-low dark:bg-secondary text-on-surface-variant dark:text-secondary-container">4. Out for Delivery</span>
              <span class="px-3 py-1.5 rounded bg-surface-container-low dark:bg-secondary text-on-surface-variant dark:text-secondary-container">5. Delivered</span>
            </div>
          </section>
        </div>

        <aside class="lg:col-span-4 flex flex-col gap-gutter-lg">
          <div class="bg-surface-container-lowest dark:bg-on-secondary-container rounded-lg border border-border dark:border-outline/30 p-gutter-lg flex flex-col gap-gutter-xs">
            <h2 data-i18n="cust_deliv" class="font-headline text-title-lg mb-gutter-xs">Customer &amp; Delivery</h2>
            <p class="text-title-sm">Aiko Sato</p>
            <p class="text-body-sm text-on-surface-variant dark:text-secondary-container">+1 (415) 602-8814 · aiko.sato@example.com</p>
            <p class="text-body-sm text-on-surface dark:text-on-secondary mt-2">742 Chestnut Street, Apt 4B, San Francisco, CA</p>
            <p class="text-body-sm text-on-surface-variant dark:text-secondary-container italic">Note: “Ring bell 4B, extra ginger please”</p>
          </div>

          <div class="bg-surface-container-lowest dark:bg-on-secondary-container rounded-lg border border-border dark:border-outline/30 p-gutter-lg flex flex-col gap-gutter-xs">
            <h2 data-i18n="pay_sum" class="font-headline text-title-lg mb-gutter-xs">Payment &amp; Summary</h2>
            <p class="text-body-sm text-on-surface-variant dark:text-secondary-container">Method: Online Card · Ref <span class="font-mono">TXN-994812</span></p>
            <div class="flex justify-between text-body-sm mt-2"><span data-i18n="subtotal">Subtotal</span><span class="tabular-nums">$65.00</span></div>
            <div class="flex justify-between text-body-sm"><span data-i18n="delivery">Delivery</span><span class="tabular-nums">$4.50</span></div>
            <div class="flex justify-between text-body-sm text-success"><span data-i18n="discount">Discount</span><span class="tabular-nums">−$9.75</span></div>
            <div class="flex justify-between text-title-md border-t border-border dark:border-outline/30 pt-2 mt-1"><span data-i18n="total">Total</span><span class="text-primary dark:text-accent tabular-nums">$59.75</span></div>
          </div>
        </aside>
      </main>
    </div>
  </div>

  <!-- Confirmation Dialog -->
  <div id="confirm-modal" hidden class="fixed inset-0 z-50 bg-secondary/50 flex items-center justify-center p-gutter-md">
    <div class="bg-surface-container-lowest dark:bg-on-secondary-container rounded-xl border border-border dark:border-outline/30 p-gutter-lg max-w-md w-full flex flex-col gap-gutter-md">
      <h2 data-i18n="modal_title" class="font-headline text-headline-sm text-on-surface dark:text-on-secondary">Confirm Status Update</h2>
      <p id="confirm-text" class="text-body-md text-on-surface-variant dark:text-secondary-container">Update order #SH-4829 status?</p>
      <div class="flex justify-end gap-gutter-sm">
        <button type="button" onclick="document.getElementById(&#39;confirm-modal&#39;).hidden=true" data-i18n="cancel" class="px-4 py-2 rounded border border-border dark:border-outline/40 text-label-md">Cancel</button>
        <button type="button" onclick="applyStatus()" data-i18n="confirm" class="px-4 py-2 rounded bg-primary text-on-primary text-label-md">Confirm</button>
      </div>
    </div>
  </div>

  <script>
    var i18n = {
      en: {
        brand: 'Sushi House', admin_console: 'Admin Console',
        nav_dash: 'Dashboard', nav_orders: 'Orders', nav_products: 'Products', nav_cats: 'Categories', nav_inv: 'Inventory',
        nav_cust: 'Customers', nav_promo: 'Promotions', nav_rev: 'Reviews', nav_rep: 'Reports', nav_set: 'Settings',
        back_orders: '← Orders', st_prep: 'Preparing', btn_ready: 'Mark Ready', btn_cancel: 'Cancel Order',
        order_items: 'Order Items', th_prod: 'Product', th_var: 'Variant & Add-ons', th_qty: 'Qty', th_sub: 'Subtotal',
        timeline: 'Order Timeline', cust_deliv: 'Customer & Delivery', pay_sum: 'Payment & Summary',
        subtotal: 'Subtotal', delivery: 'Delivery', discount: 'Discount', total: 'Total',
        modal_title: 'Confirm Status Update', cancel: 'Cancel', confirm: 'Confirm'
      },
      ar: {
        brand: 'سوشي هاوس', admin_console: 'لوحة الإدارة',
        nav_dash: 'لوحة التحكم', nav_orders: 'الطلبات', nav_products: 'المنتجات', nav_cats: 'الأقسام', nav_inv: 'المخزون',
        nav_cust: 'العملاء', nav_promo: 'العروض', nav_rev: 'التقييمات', nav_rep: 'التقارير', nav_set: 'الإعدادات',
        back_orders: '← الطلبات', st_prep: 'قيد التحضير', btn_ready: 'تحديد كجاهز', btn_cancel: 'إلغاء الطلب',
        order_items: 'أصناف الطلب', th_prod: 'المنتج', th_var: 'الحجم والإضافات', th_qty: 'الكمية', th_sub: 'المجموع',
        timeline: 'مسار الطلب', cust_deliv: 'العميل والتوصيل', pay_sum: 'الدفع والملخص',
        subtotal: 'المجموع الفرعي', delivery: 'التوصيل', discount: 'الخصم', total: 'الإجمالي',
        modal_title: 'تأكيد تحديث الحالة', cancel: 'إلغاء', confirm: 'تأكيد'
      }
    };
    var currentLang = 'en';
    function applyLanguage(lang) {
      currentLang = lang;
      document.documentElement.lang = lang;
      document.documentElement.dir = lang === 'ar' ? 'rtl' : 'ltr';
      document.getElementById('lang-toggle-label').textContent = lang === 'ar' ? 'EN' : 'عربي';
      document.getElementById('lang-toggle').setAttribute('aria-label', lang === 'ar' ? 'Switch language to English' : 'Switch language to Arabic');
      var dict = i18n[lang];
      document.querySelectorAll('[data-i18n]').forEach(function (el) {
        var key = el.getAttribute('data-i18n');
        if (dict[key]) el.textContent = dict[key];
      });
      try { localStorage.setItem('sushi_lang', lang); } catch (e) {}
    }
    function applyTheme(isDark) {
      document.documentElement.classList.toggle('dark', isDark);
      document.getElementById('theme-toggle-icon').textContent = isDark ? 'light_mode' : 'dark_mode';
      document.getElementById('theme-toggle').setAttribute('aria-label', isDark ? 'Switch to light mode' : 'Toggle dark mode');
      try { localStorage.setItem('sushi_theme', isDark ? 'dark' : 'light'); } catch (e) {}
    }
    document.getElementById('lang-toggle').addEventListener('click', function () { applyLanguage(currentLang === 'en' ? 'ar' : 'en'); });
    document.getElementById('theme-toggle').addEventListener('click', function () { applyTheme(!document.documentElement.classList.contains('dark')); });
    try {
      if (localStorage.getItem('sushi_theme') === 'dark') applyTheme(true);
      if (localStorage.getItem('sushi_lang') === 'ar') applyLanguage('ar');
    } catch (e) {}
    var nextStatus = '';
    function confirmStatus(s) {
      nextStatus = s;
      document.getElementById('confirm-text').textContent = 'Update order #SH-4829 to "' + s + '"?';
      document.getElementById('confirm-modal').hidden = false;
    }
    function applyStatus() {
      document.getElementById('order-status-pill').textContent = nextStatus;
      document.getElementById('confirm-modal').hidden = true;
    }
  </script>


</body></html>