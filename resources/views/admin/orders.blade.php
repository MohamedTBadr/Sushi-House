<!DOCTYPE html><html lang="en"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Orders — Sushi House Admin</title>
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
    <aside id="admin-sidebar" class="w-64 shrink-0 hidden lg:flex flex-col justify-between min-h-[1024px] bg-secondary dark:bg-on-secondary-container text-on-secondary border-e border-border dark:border-outline/30 p-gutter-md" data-stitch-vh="min-h-[1024px]===min-h-screen">
      <div class="flex flex-col gap-gutter-lg">
        <a href="admin_dashboard_overview.html" class="flex items-center gap-gutter-sm px-gutter-sm py-2">
          <span class="w-8 h-8 rounded-full bg-primary text-on-primary flex items-center justify-center font-headline text-title-sm">寿</span>
          <div><span data-i18n="brand" class="block font-headline text-title-md text-on-secondary">Sushi House</span><span data-i18n="admin_console" class="block text-label-md text-accent">Admin Console</span></div>
        </a>
        <nav class="flex flex-col gap-gutter-xs" aria-label="Admin Navigation">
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
        <div>
          <p data-i18n="crumb" class="text-label-md text-on-surface-variant dark:text-secondary-container">Admin / Orders</p>
          <h1 data-i18n="page_title" class="font-headline text-title-lg text-on-surface dark:text-on-secondary">Order Management</h1>
        </div>
        <div class="flex items-center gap-gutter-sm">
          <button type="button" id="lang-toggle" aria-label="Switch language to Arabic" class="h-9 px-3 rounded-full border border-border dark:border-outline/40 bg-surface-container-lowest dark:bg-secondary text-on-surface dark:text-on-secondary flex items-center justify-center transition-colors duration-state-change">
            <span id="lang-toggle-label" data-design-text-token="label-md" class="text-label-md">عربي</span>
          </button>
          <button type="button" id="theme-toggle" aria-label="Toggle dark mode" class="w-9 h-9 rounded-full border border-border dark:border-outline/40 bg-surface-container-lowest dark:bg-secondary text-on-surface dark:text-on-secondary flex items-center justify-center transition-colors duration-state-change">
            <span id="theme-toggle-icon" class="material-symbols-outlined text-title-md" aria-hidden="true">dark_mode</span>
          </button>
          <a href="admin_order_details.html" data-i18n="inspect_btn" class="bg-primary text-on-primary px-gutter-md py-2 rounded text-label-md">Inspect Active Order</a>
        </div>
      </header>

      <main class="flex-1 p-gutter-lg flex flex-col gap-gutter-lg">
        <!-- Filters -->
        <div class="bg-surface-container-lowest dark:bg-on-secondary-container rounded-lg border border-border dark:border-outline/30 p-gutter-md grid grid-cols-1 md:grid-cols-12 gap-gutter-md">
          <input id="order-search" type="search" placeholder="Search order # or customer..." class="md:col-span-4 rounded border border-border dark:border-outline/40 bg-surface dark:bg-secondary px-3 py-2 text-body-md text-on-surface dark:text-on-secondary">
          <select id="status-filter" class="md:col-span-3 rounded border border-border dark:border-outline/40 bg-surface dark:bg-secondary px-3 py-2 text-body-md text-on-surface dark:text-on-secondary">
            <option value="all" data-i18n="st_all">All Order Statuses</option>
            <option value="Pending">Pending</option>
            <option value="Confirmed">Confirmed</option>
            <option value="Preparing">Preparing</option>
            <option value="Ready for Pickup">Ready for Pickup</option>
            <option value="Out for Delivery">Out for Delivery</option>
            <option value="Delivered">Delivered</option>
            <option value="Cancelled">Cancelled</option>
          </select>
          <select class="md:col-span-3 rounded border border-border dark:border-outline/40 bg-surface dark:bg-secondary px-3 py-2 text-body-md text-on-surface dark:text-on-secondary">
            <option data-i18n="ful_all">All Fulfillment</option>
            <option data-i18n="ful_deliv">Delivery</option>
            <option data-i18n="ful_pick">Pickup</option>
          </select>
          <select class="md:col-span-2 rounded border border-border dark:border-outline/40 bg-surface dark:bg-secondary px-3 py-2 text-body-md text-on-surface dark:text-on-secondary">
            <option data-i18n="pay_all">Paid &amp; Unpaid</option>
            <option data-i18n="pay_paid">Paid</option>
            <option data-i18n="pay_pend">Pending</option>
          </select>
        </div>

        <!-- Orders Table -->
        <div class="bg-surface-container-lowest dark:bg-on-secondary-container rounded-lg border border-border dark:border-outline/30 overflow-hidden">
          <div class="overflow-x-auto">
            <table class="w-full text-start border-collapse">
              <thead class="bg-surface-container-low dark:bg-secondary/80 border-b border-border dark:border-outline/30">
                <tr>
                  <th data-i18n="th_id" class="px-4 py-3 text-label-md text-on-surface-variant dark:text-secondary-container">Order ID</th>
                  <th data-i18n="th_cust" class="px-4 py-3 text-label-md text-on-surface-variant dark:text-secondary-container">Customer</th>
                  <th data-i18n="th_date" class="px-4 py-3 text-label-md text-on-surface-variant dark:text-secondary-container">Date</th>
                  <th data-i18n="th_total" class="px-4 py-3 text-label-md text-on-surface-variant dark:text-secondary-container">Total</th>
                  <th data-i18n="th_pay" class="px-4 py-3 text-label-md text-on-surface-variant dark:text-secondary-container">Payment</th>
                  <th data-i18n="th_ful" class="px-4 py-3 text-label-md text-on-surface-variant dark:text-secondary-container">Fulfillment</th>
                  <th data-i18n="th_status" class="px-4 py-3 text-label-md text-on-surface-variant dark:text-secondary-container">Order Status</th>
                  <th data-i18n="th_act" class="px-4 py-3 text-label-md text-on-surface-variant dark:text-secondary-container text-end">Actions</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-border dark:divide-outline/30">
                <tr class="order-row hover:bg-surface-container-low dark:hover:bg-secondary/40" data-status="Preparing">
                  <td class="px-4 py-3.5 font-mono text-mono-md tabular-nums">#SH-4829</td>
                  <td class="px-4 py-3.5 text-body-md">Aiko Sato</td>
                  <td class="px-4 py-3.5 text-body-sm text-on-surface-variant dark:text-secondary-container tabular-nums">Dec 16, 6:42 PM</td>
                  <td class="px-4 py-3.5 text-body-md tabular-nums">$59.75</td>
                  <td class="px-4 py-3.5 text-body-sm">Card · Paid</td>
                  <td class="px-4 py-3.5 text-body-sm">Delivery</td>
                  <td class="px-4 py-3.5"><span class="px-2.5 py-0.5 rounded-full bg-warning-container text-on-warning-container text-label-md">Preparing</span></td>
                  <td class="px-4 py-3.5 text-end"><a href="admin_order_details.html" data-i18n="manage" class="text-label-md text-primary dark:text-accent hover:underline">Manage</a></td>
                </tr>
                <tr class="order-row hover:bg-surface-container-low dark:hover:bg-secondary/40" data-status="Pending">
                  <td class="px-4 py-3.5 font-mono text-mono-md tabular-nums">#SH-4830</td>
                  <td class="px-4 py-3.5 text-body-md">Daniel Park</td>
                  <td class="px-4 py-3.5 text-body-sm text-on-surface-variant dark:text-secondary-container tabular-nums">Dec 16, 6:50 PM</td>
                  <td class="px-4 py-3.5 text-body-md tabular-nums">$42.00</td>
                  <td class="px-4 py-3.5 text-body-sm">COD · Unpaid</td>
                  <td class="px-4 py-3.5 text-body-sm">Pickup</td>
                  <td class="px-4 py-3.5"><span class="px-2.5 py-0.5 rounded-full bg-primary-container text-on-primary-container text-label-md">Pending</span></td>
                  <td class="px-4 py-3.5 text-end"><a href="admin_order_details.html" data-i18n="manage" class="text-label-md text-primary dark:text-accent hover:underline">Manage</a></td>
                </tr>
                <tr class="order-row hover:bg-surface-container-low dark:hover:bg-secondary/40" data-status="Delivered">
                  <td class="px-4 py-3.5 font-mono text-mono-md tabular-nums">#SH-4828</td>
                  <td class="px-4 py-3.5 text-body-md">Marcus Chen</td>
                  <td class="px-4 py-3.5 text-body-sm text-on-surface-variant dark:text-secondary-container tabular-nums">Dec 16, 5:15 PM</td>
                  <td class="px-4 py-3.5 text-body-md tabular-nums">$86.00</td>
                  <td class="px-4 py-3.5 text-body-sm">Card · Paid</td>
                  <td class="px-4 py-3.5 text-body-sm">Delivery</td>
                  <td class="px-4 py-3.5"><span class="px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container text-label-md">Delivered</span></td>
                  <td class="px-4 py-3.5 text-end"><a href="admin_order_details.html" data-i18n="manage" class="text-label-md text-primary dark:text-accent hover:underline">Manage</a></td>
                </tr>
                <tr class="order-row hover:bg-surface-container-low dark:hover:bg-secondary/40" data-status="Cancelled">
                  <td class="px-4 py-3.5 font-mono text-mono-md tabular-nums">#SH-4825</td>
                  <td class="px-4 py-3.5 text-body-md">Nadia Vance</td>
                  <td class="px-4 py-3.5 text-body-sm text-on-surface-variant dark:text-secondary-container tabular-nums">Dec 16, 4:02 PM</td>
                  <td class="px-4 py-3.5 text-body-md tabular-nums">$34.00</td>
                  <td class="px-4 py-3.5 text-body-sm">Card · Refunded</td>
                  <td class="px-4 py-3.5 text-body-sm">Delivery</td>
                  <td class="px-4 py-3.5"><span class="px-2.5 py-0.5 rounded-full bg-error-container text-on-error-container text-label-md">Cancelled</span></td>
                  <td class="px-4 py-3.5 text-end"><a href="admin_order_details.html" data-i18n="manage" class="text-label-md text-primary dark:text-accent hover:underline">Manage</a></td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </main>
    </div>
  </div>
  <script>
    var i18n = {
      en: {
        brand: 'Sushi House', admin_console: 'Admin Console',
        nav_dash: 'Dashboard', nav_orders: 'Orders', nav_products: 'Products', nav_cats: 'Categories', nav_inv: 'Inventory',
        nav_cust: 'Customers', nav_promo: 'Promotions', nav_rev: 'Reviews', nav_rep: 'Reports', nav_set: 'Settings',
        crumb: 'Admin / Orders', page_title: 'Order Management', inspect_btn: 'Inspect Active Order',
        st_all: 'All Order Statuses', ful_all: 'All Fulfillment', ful_deliv: 'Delivery', ful_pick: 'Pickup', pay_all: 'Paid & Unpaid', pay_paid: 'Paid', pay_pend: 'Pending',
        th_id: 'Order ID', th_cust: 'Customer', th_date: 'Date', th_total: 'Total', th_pay: 'Payment', th_ful: 'Fulfillment', th_status: 'Order Status', th_act: 'Actions', manage: 'Manage'
      },
      ar: {
        brand: 'سوشي هاوس', admin_console: 'لوحة الإدارة',
        nav_dash: 'لوحة التحكم', nav_orders: 'الطلبات', nav_products: 'المنتجات', nav_cats: 'الأقسام', nav_inv: 'المخزون',
        nav_cust: 'العملاء', nav_promo: 'العروض', nav_rev: 'التقييمات', nav_rep: 'التقارير', nav_set: 'الإعدادات',
        crumb: 'الإدارة / الطلبات', page_title: 'إدارة الطلبات', inspect_btn: 'فحص الطلب النشط',
        st_all: 'كل حالات الطلب', ful_all: 'كل طرق الاستلام', ful_deliv: 'توصيل', ful_pick: 'استلام', pay_all: 'المدفوعة وغير المدفوعة', pay_paid: 'مدفوع', pay_pend: 'قيد الانتظار',
        th_id: 'رقم الطلب', th_cust: 'العميل', th_date: 'التاريخ', th_total: 'الإجمالي', th_pay: 'الدفع', th_ful: 'الاستلام', th_status: 'الحالة', th_act: 'إجراءات', manage: 'إدارة'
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
    document.getElementById('status-filter').addEventListener('change', function (e) {
      var val = e.target.value;
      document.querySelectorAll('.order-row').forEach(function (row) {
        row.hidden = !(val === 'all' || row.getAttribute('data-status') === val);
      });
    });
  </script>


</body></html>