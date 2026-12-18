<!DOCTYPE html><html lang="en"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard — Sushi House</title>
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
    <!-- Persistent Admin Sidebar -->
    <aside id="admin-sidebar" class="w-64 shrink-0 hidden lg:flex flex-col justify-between min-h-[1024px] bg-secondary dark:bg-on-secondary-container text-on-secondary border-e border-border dark:border-outline/30 p-gutter-md" data-stitch-vh="min-h-[1024px]===min-h-screen">
      <div class="flex flex-col gap-gutter-lg">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-gutter-sm px-gutter-sm py-2">
          <span class="w-8 h-8 rounded-full bg-primary text-on-primary flex items-center justify-center font-headline text-title-sm">寿</span>
          <div>
            <span data-design-text-token="title-md" data-i18n="brand" class="block font-headline text-title-md text-on-secondary">Sushi House</span>
            <span data-design-text-token="label-md" data-i18n="admin_console" class="block text-label-md text-accent">Admin Console</span>
          </div>
        </a>

        <nav class="flex flex-col gap-gutter-xs" aria-label="Admin Navigation">
          <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-gutter-sm px-3 py-2.5 rounded bg-primary text-on-primary text-label-lg"><span class="material-symbols-outlined text-title-md" aria-hidden="true">dashboard</span><span data-i18n="nav_dash">Dashboard</span></a>
          <a href="{{ route('orders.index') }}" class="flex items-center gap-gutter-sm px-3 py-2.5 rounded text-secondary-container hover:bg-on-surface-variant/20 text-label-lg"><span class="material-symbols-outlined text-title-md" aria-hidden="true">receipt_long</span><span data-i18n="nav_orders">Orders</span></a>
          <a href="{{ route('products.create') }}" class="flex items-center gap-gutter-sm px-3 py-2.5 rounded text-secondary-container hover:bg-on-surface-variant/20 text-label-lg"><span class="material-symbols-outlined text-title-md" aria-hidden="true">restaurant_menu</span><span data-i18n="nav_products">Products</span></a>
          <a href="{{ route('categories.index') }}" class="flex items-center gap-gutter-sm px-3 py-2.5 rounded text-secondary-container hover:bg-on-surface-variant/20 text-label-lg"><span class="material-symbols-outlined text-title-md" aria-hidden="true">category</span><span data-i18n="nav_cats">Categories</span></a>
          <a href="{{ route('admin.inventory') }}" class="flex items-center gap-gutter-sm px-3 py-2.5 rounded text-secondary-container hover:bg-on-surface-variant/20 text-label-lg"><span class="material-symbols-outlined text-title-md" aria-hidden="true">inventory_2</span><span data-i18n="nav_inv">Inventory</span></a>
          <a href="{{ route('admin.customers') }}" class="flex items-center gap-gutter-sm px-3 py-2.5 rounded text-secondary-container hover:bg-on-surface-variant/20 text-label-lg"><span class="material-symbols-outlined text-title-md" aria-hidden="true">group</span><span data-i18n="nav_cust">Customers</span></a>
          <a href="{{ route('admin.promotions') }}" class="flex items-center gap-gutter-sm px-3 py-2.5 rounded text-secondary-container hover:bg-on-surface-variant/20 text-label-lg"><span class="material-symbols-outlined text-title-md" aria-hidden="true">local_offer</span><span data-i18n="nav_promo">Promotions</span></a>
          <a href="{{ route('admin.reviews') }}" class="flex items-center gap-gutter-sm px-3 py-2.5 rounded text-secondary-container hover:bg-on-surface-variant/20 text-label-lg"><span class="material-symbols-outlined text-title-md" aria-hidden="true">reviews</span><span data-i18n="nav_rev">Reviews</span></a>
          <a href="{{ route('admin.reports') }}" class="flex items-center gap-gutter-sm px-3 py-2.5 rounded text-secondary-container hover:bg-on-surface-variant/20 text-label-lg"><span class="material-symbols-outlined text-title-md" aria-hidden="true">bar_chart</span><span data-i18n="nav_rep">Reports</span></a>
          <a href="{{ route('admin.settings') }}" class="flex items-center gap-gutter-sm px-3 py-2.5 rounded text-secondary-container hover:bg-on-surface-variant/20 text-label-lg"><span class="material-symbols-outlined text-title-md" aria-hidden="true">settings</span><span data-i18n="nav_set">Settings</span></a>
        </nav>
      </div>

      <div class="border-t border-outline/30 pt-gutter-md flex flex-col gap-gutter-xs">
        <div class="px-3 py-2">
          <p data-design-text-token="title-sm" class="text-title-sm text-on-secondary">Kenji Mori</p>
          <p data-design-text-token="body-sm" data-i18n="ops_mgr" class="text-body-sm text-secondary-container">Operations Manager</p>
        </div>
        <a href="{{ route('admin.settings') }}" data-i18n="prof_set" class="px-3 py-1.5 text-label-md text-secondary-container hover:text-on-secondary">Profile Settings</a>
        <a href="{{ route('login') }}" data-i18n="logout" class="px-3 py-1.5 text-label-md text-accent hover:underline">Log Out</a>
      </div>
    </aside>

    <!-- Main Workspace -->
    <div class="flex-1 flex flex-col min-w-0">
      <!-- Admin Top Navbar -->
      <header class="bg-surface-container-lowest dark:bg-on-secondary-container border-b border-border dark:border-outline/30 px-gutter-lg h-16 flex items-center justify-between gap-gutter-md">
        <div class="flex items-center gap-gutter-md">
          <button type="button" onclick="document.getElementById(&#39;admin-sidebar&#39;).classList.toggle(&#39;hidden&#39;)" aria-label="Toggle sidebar" class="lg:hidden p-2 rounded border border-border dark:border-outline/40 text-on-surface dark:text-on-secondary">
            <span class="material-symbols-outlined" aria-hidden="true">menu</span>
          </button>
          <div>
            <p data-design-text-token="label-md" data-i18n="crumb" class="text-label-md text-on-surface-variant dark:text-secondary-container">Admin / Overview</p>
            <h1 data-design-text-token="title-lg" data-i18n="page_title" class="font-headline text-title-lg text-on-surface dark:text-on-secondary">Dashboard Overview</h1>
          </div>
        </div>
        <div class="flex items-center gap-gutter-sm">
          <input type="search" placeholder="Search orders, SKUs..." class="hidden md:block w-56 rounded border border-border dark:border-outline/40 bg-surface dark:bg-secondary px-3 py-1.5 text-body-md text-on-surface dark:text-on-secondary placeholder:text-on-surface-variant dark:placeholder:text-secondary-container">
          <button type="button" id="lang-toggle" aria-label="Switch language to Arabic" class="h-9 px-3 rounded-full border border-border dark:border-outline/40 bg-surface-container-lowest dark:bg-secondary text-on-surface dark:text-on-secondary flex items-center justify-center transition-colors duration-state-change">
            <span id="lang-toggle-label" data-design-text-token="label-md" class="text-label-md">عربي</span>
          </button>
          <button type="button" id="theme-toggle" aria-label="Toggle dark mode" class="w-9 h-9 rounded-full border border-border dark:border-outline/40 bg-surface-container-lowest dark:bg-secondary text-on-surface dark:text-on-secondary flex items-center justify-center transition-colors duration-state-change">
            <span id="theme-toggle-icon" class="material-symbols-outlined text-title-md" aria-hidden="true">dark_mode</span>
          </button>
          <button type="button" aria-label="4 notifications" class="relative w-9 h-9 rounded-full border border-border dark:border-outline/40 flex items-center justify-center text-on-surface dark:text-on-secondary">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">notifications</span>
            <span class="absolute -top-1 -right-1 w-4 h-4 rounded-full bg-primary text-on-primary text-label-md flex items-center justify-center tabular-nums">4</span>
          </button>
          <a href="{{ route('products.create') }}" data-i18n="add_prod" class="hidden sm:inline-flex bg-primary text-on-primary px-gutter-md py-2 rounded text-label-md hover:opacity-90">+ Add Product</a>
        </div>
      </header>

      <main class="flex-1 p-gutter-lg flex flex-col gap-gutter-lg">
        <!-- Date Filters -->
        <div class="flex flex-wrap items-center justify-between gap-gutter-md">
          <div class="flex flex-wrap gap-gutter-xs">
            <button type="button" data-i18n="flt_today" class="px-3 py-1.5 rounded bg-secondary dark:bg-primary text-on-secondary dark:text-on-primary text-label-md">Today</button>
            <button type="button" data-i18n="flt_7d" class="px-3 py-1.5 rounded bg-surface-container-lowest dark:bg-on-secondary-container border border-border dark:border-outline/40 text-on-surface dark:text-on-secondary text-label-md">Last 7 Days</button>
            <button type="button" data-i18n="flt_30d" class="px-3 py-1.5 rounded bg-surface-container-lowest dark:bg-on-secondary-container border border-border dark:border-outline/40 text-on-surface dark:text-on-secondary text-label-md">Last 30 Days</button>
            <button type="button" data-i18n="flt_year" class="px-3 py-1.5 rounded bg-surface-container-lowest dark:bg-on-secondary-container border border-border dark:border-outline/40 text-on-surface dark:text-on-secondary text-label-md">This Year</button>
          </div>
          <span data-design-text-token="body-sm" data-i18n="updated_at" class="text-body-sm text-on-surface-variant dark:text-secondary-container tabular-nums">Updated Dec 16, 2026 · 4:21 PM</span>
        </div>

        <!-- 6 KPI Cards -->
        <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-gutter-md">
          <article class="bg-surface-container-lowest dark:bg-on-secondary-container rounded-lg border border-border dark:border-outline/30 p-gutter-lg flex flex-col gap-gutter-xs">
            <div class="flex justify-between"><span data-i18n="kpi_rev" class="text-label-md text-on-surface-variant dark:text-secondary-container">Total Revenue</span><span class="px-2 py-0.5 rounded-full bg-success-container text-on-success-container text-label-md tabular-nums">+14.2%</span></div>
            <p class="font-headline text-headline-md text-on-surface dark:text-on-secondary tabular-nums">{{ number_format($totalRevenue, 2) }} EGP</p>
            <p data-i18n="kpi_rev_sub" class="text-body-sm text-on-surface-variant dark:text-secondary-container">vs. $130,400 previous period</p>
          </article>
          <article class="bg-surface-container-lowest dark:bg-on-secondary-container rounded-lg border border-border dark:border-outline/30 p-gutter-lg flex flex-col gap-gutter-xs">
            <div class="flex justify-between"><span data-i18n="kpi_today" class="text-label-md text-on-surface-variant dark:text-secondary-container">Today&#39;s Revenue</span><span class="px-2 py-0.5 rounded-full bg-success-container text-on-success-container text-label-md tabular-nums">+8.6%</span></div>
            <p class="font-headline text-headline-md text-on-surface dark:text-on-secondary tabular-nums">$3,842.50</p>
            <p data-i18n="kpi_today_sub" class="text-body-sm text-on-surface-variant dark:text-secondary-container">vs. $3,538 yesterday</p>
          </article>
          <article class="bg-surface-container-lowest dark:bg-on-secondary-container rounded-lg border border-border dark:border-outline/30 p-gutter-lg flex flex-col gap-gutter-xs">
            <div class="flex justify-between"><span data-i18n="kpi_orders" class="text-label-md text-on-surface-variant dark:text-secondary-container">Total Orders</span><span class="px-2 py-0.5 rounded-full bg-success-container text-on-success-container text-label-md tabular-nums">+11.4%</span></div>
            <p class="font-headline text-headline-md text-on-surface dark:text-on-secondary tabular-nums">{{ $totalOrders }}</p>
            <p data-i18n="kpi_orders_sub" class="text-body-sm text-on-surface-variant dark:text-secondary-container">vs. 2,170 previous period</p>
          </article>
          <article class="bg-surface-container-lowest dark:bg-on-secondary-container rounded-lg border border-border dark:border-outline/30 p-gutter-lg flex flex-col gap-gutter-xs">
            <div class="flex justify-between"><span data-i18n="kpi_pend" class="text-label-md text-on-surface-variant dark:text-secondary-container">Pending Orders</span><span data-i18n="action_needed" class="px-2 py-0.5 rounded-full bg-warning-container text-on-warning-container text-label-md tabular-nums">Action Needed</span></div>
            <p class="font-headline text-headline-md text-primary dark:text-accent tabular-nums">7</p>
            <p data-i18n="kpi_pend_sub" class="text-body-sm text-on-surface-variant dark:text-secondary-container">Awaiting kitchen confirmation</p>
          </article>
          <article class="bg-surface-container-lowest dark:bg-on-secondary-container rounded-lg border border-border dark:border-outline/30 p-gutter-lg flex flex-col gap-gutter-xs">
            <div class="flex justify-between"><span data-i18n="kpi_cust" class="text-label-md text-on-surface-variant dark:text-secondary-container">Total Customers</span><span class="px-2 py-0.5 rounded-full bg-success-container text-on-success-container text-label-md tabular-nums">+6.1%</span></div>
            <p class="font-headline text-headline-md text-on-surface dark:text-on-secondary tabular-nums">{{ $totalCustomers }}</p>
            <p data-i18n="kpi_cust_sub" class="text-body-sm text-on-surface-variant dark:text-secondary-container">412 repeat monthly diners</p>
          </article>
          <article class="bg-surface-container-lowest dark:bg-on-secondary-container rounded-lg border border-border dark:border-outline/30 p-gutter-lg flex flex-col gap-gutter-xs">
            <div class="flex justify-between"><span data-i18n="kpi_prod" class="text-label-md text-on-surface-variant dark:text-secondary-container">Active Products</span><span data-i18n="kpi_cats" class="px-2 py-0.5 rounded-full bg-surface-container-low dark:bg-secondary text-on-surface dark:text-on-secondary text-label-md tabular-nums">8 Categories</span></div>
            <p class="font-headline text-headline-md text-on-surface dark:text-on-secondary tabular-nums">{{ $totalProducts }}</p>
            <p data-i18n="kpi_prod_sub" class="text-body-sm text-on-surface-variant dark:text-secondary-container">2 items low on stock</p>
          </article>
        </section>

        <!-- Charts Row -->
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg">
          <div class="lg:col-span-8 bg-surface-container-lowest dark:bg-on-secondary-container rounded-lg border border-border dark:border-outline/30 p-gutter-lg flex flex-col gap-gutter-md">
            <div class="flex items-center justify-between">
              <h2 data-i18n="chart_rev" class="font-headline text-title-lg text-on-surface dark:text-on-secondary">Revenue &amp; Orders Over Time</h2>
              <span data-i18n="trend_7d" class="text-label-md text-on-surface-variant dark:text-secondary-container">7-Day Trend</span>
            </div>
            <div class="h-48 flex items-end gap-gutter-md pt-gutter-md border-b border-border dark:border-outline/30 pb-2">
              <div class="flex-1 flex flex-col items-center gap-1"><div class="w-full bg-primary/80 rounded-t" style="height: 55%"></div><span class="text-label-md text-on-surface-variant dark:text-secondary-container">Mon</span></div>
              <div class="flex-1 flex flex-col items-center gap-1"><div class="w-full bg-primary/80 rounded-t" style="height: 62%"></div><span class="text-label-md text-on-surface-variant dark:text-secondary-container">Tue</span></div>
              <div class="flex-1 flex flex-col items-center gap-1"><div class="w-full bg-primary/80 rounded-t" style="height: 70%"></div><span class="text-label-md text-on-surface-variant dark:text-secondary-container">Wed</span></div>
              <div class="flex-1 flex flex-col items-center gap-1"><div class="w-full bg-primary/80 rounded-t" style="height: 68%"></div><span class="text-label-md text-on-surface-variant dark:text-secondary-container">Thu</span></div>
              <div class="flex-1 flex flex-col items-center gap-1"><div class="w-full bg-primary rounded-t" style="height: 92%"></div><span class="text-label-md text-on-surface dark:text-on-secondary">Fri</span></div>
              <div class="flex-1 flex flex-col items-center gap-1"><div class="w-full bg-primary rounded-t" style="height: 100%"></div><span class="text-label-md text-on-surface dark:text-on-secondary">Sat</span></div>
              <div class="flex-1 flex flex-col items-center gap-1"><div class="w-full bg-primary/85 rounded-t" style="height: 84%"></div><span class="text-label-md text-on-surface-variant dark:text-secondary-container">Sun</span></div>
            </div>
          </div>

          <div class="lg:col-span-4 bg-surface-container-lowest dark:bg-on-secondary-container rounded-lg border border-border dark:border-outline/30 p-gutter-lg flex flex-col gap-gutter-md">
            <h2 data-i18n="chart_cat" class="font-headline text-title-lg text-on-surface dark:text-on-secondary">Sales by Category</h2>
            <div class="flex flex-col gap-gutter-sm">
              <div><div class="flex justify-between text-body-sm mb-1"><span>Nigiri</span><span class="tabular-nums">34%</span></div><div class="w-full h-2 rounded-full bg-surface-container-low dark:bg-secondary"><div class="h-2 rounded-full bg-primary" style="width:34%"></div></div></div>
              <div><div class="flex justify-between text-body-sm mb-1"><span>Special Rolls</span><span class="tabular-nums">28%</span></div><div class="w-full h-2 rounded-full bg-surface-container-low dark:bg-secondary"><div class="h-2 rounded-full bg-accent" style="width:28%"></div></div></div>
              <div><div class="flex justify-between text-body-sm mb-1"><span>Sushi Sets</span><span class="tabular-nums">22%</span></div><div class="w-full h-2 rounded-full bg-surface-container-low dark:bg-secondary"><div class="h-2 rounded-full bg-secondary dark:bg-secondary-container" style="width:22%"></div></div></div>
              <div><div class="flex justify-between text-body-sm mb-1"><span>Sashimi</span><span class="tabular-nums">16%</span></div><div class="w-full h-2 rounded-full bg-surface-container-low dark:bg-secondary"><div class="h-2 rounded-full bg-success" style="width:16%"></div></div></div>
            </div>
          </div>
        </section>

        <!-- Recent Orders & Best Sellers -->
        <section class="grid grid-cols-1 xl:grid-cols-12 gap-gutter-lg">
          <div class="xl:col-span-8 bg-surface-container-lowest dark:bg-on-secondary-container rounded-lg border border-border dark:border-outline/30 overflow-hidden">
            <div class="p-gutter-md border-b border-border dark:border-outline/30 flex items-center justify-between">
              <h2 data-i18n="recent_orders" class="font-headline text-title-lg text-on-surface dark:text-on-secondary">Recent Orders</h2>
              <a href="{{ route('orders.index') }}" data-i18n="view_all" class="text-label-md text-primary dark:text-accent hover:underline">View All Orders</a>
            </div>
            <div class="overflow-x-auto">
              <table class="w-full text-start border-collapse">
                <thead class="bg-surface-container-low dark:bg-secondary/80 border-b border-border dark:border-outline/30">
                  <tr>
                    <th data-i18n="th_order" class="px-4 py-3 text-label-md text-on-surface-variant dark:text-secondary-container">Order</th>
                    <th data-i18n="th_cust" class="px-4 py-3 text-label-md text-on-surface-variant dark:text-secondary-container">Customer</th>
                    <th data-i18n="th_items" class="px-4 py-3 text-label-md text-on-surface-variant dark:text-secondary-container">Items</th>
                    <th data-i18n="th_total" class="px-4 py-3 text-label-md text-on-surface-variant dark:text-secondary-container">Total</th>
                    <th data-i18n="th_status" class="px-4 py-3 text-label-md text-on-surface-variant dark:text-secondary-container">Status</th>
                    <th data-i18n="th_action" class="px-4 py-3 text-label-md text-on-surface-variant dark:text-secondary-container text-end">Action</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-border dark:divide-outline/30">
                  <tr>
                    <td class="px-4 py-3 font-mono text-mono-md tabular-nums">#SH-4829</td>
                    <td class="px-4 py-3 text-body-md">Aiko Sato</td>
                    <td class="px-4 py-3 text-body-md tabular-nums">3</td>
                    <td class="px-4 py-3 text-body-md tabular-nums">$59.75</td>
                    <td class="px-4 py-3"><span data-i18n="st_prep" class="px-2.5 py-0.5 rounded-full bg-warning-container text-on-warning-container text-label-md">Preparing</span></td>
                    <td class="px-4 py-3 text-end"><a href="admin_order_details.html" data-i18n="view_details" class="text-label-md text-primary dark:text-accent hover:underline">View details</a></td>
                  </tr>
                  <tr>
                    <td class="px-4 py-3 font-mono text-mono-md tabular-nums">#SH-4828</td>
                    <td class="px-4 py-3 text-body-md">Marcus Chen</td>
                    <td class="px-4 py-3 text-body-md tabular-nums">2</td>
                    <td class="px-4 py-3 text-body-md tabular-nums">$86.00</td>
                    <td class="px-4 py-3"><span data-i18n="st_deliv" class="px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container text-label-md">Delivered</span></td>
                    <td class="px-4 py-3 text-end"><a href="admin_order_details.html" data-i18n="view_details" class="text-label-md text-primary dark:text-accent hover:underline">View details</a></td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>

          <div class="xl:col-span-4 bg-surface-container-lowest dark:bg-on-secondary-container rounded-lg border border-border dark:border-outline/30 p-gutter-md flex flex-col gap-gutter-md">
            <h2 data-i18n="best_sellers" class="font-headline text-title-lg text-on-surface dark:text-on-secondary">Best Sellers</h2>
            <div class="flex items-center justify-between gap-gutter-sm">
              <div class="flex items-center gap-gutter-sm">
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrCjeFh2ljvdkaU7jLBgT8ExngHvEd0tzlbUxx4zFU6IwLB4EKw_FIf3tWPTbh84vOinO2Hd5VagspoEVnLgpdxY0URtqXOQAfT6hWmojoSXh0RfFwtDlQ8vd20yGL4suvkLsCfICh_kl68SYmiABlMTgQrOgolhB9YOJ-6k4BLZQu4CA1SScdseMGqFl7IYtKe-x0-6O7ZC9HxCHk8Wk0vyrP2iWQDnHEC46p4nFnr_U37TGDPf" alt="Otoro Nigiri" class="w-12 h-12 rounded object-cover">
                <div><p class="text-title-sm text-on-surface dark:text-on-secondary">Otoro Bluefin Nigiri</p><p class="text-body-sm text-on-surface-variant dark:text-secondary-container tabular-nums">342 sold</p></div>
              </div>
              <span class="text-title-sm text-primary dark:text-accent tabular-nums">$6,156</span>
            </div>
            <div class="flex items-center justify-between gap-gutter-sm">
              <div class="flex items-center gap-gutter-sm">
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrA4llyZYpTOMppOXR-X7YWHGbu69ah5oevMx3eNcx0gI208q_k79LE3N_Wk_OQcUUYuqsE0bHjIB-WoTfbs4QKKSzywi1lACY5_7RSctZWsQRlcKrHeFB3iWYBMtG6t6-aaCmwy24gjZa2YcYKBpvw5KTiXZbCerBAvW7FFnqX4ZRfKDsXGCTIJw8J38OZUZPGNsxn39ANHxmxjluVUmAAB88RoIbaMh56nbzXVgN8-DHEyeLDljjQBx9k" alt="Kyoto Dragon Roll" class="w-12 h-12 rounded object-cover">
                <div><p class="text-title-sm text-on-surface dark:text-on-secondary">Kyoto Dragon Roll</p><p class="text-body-sm text-on-surface-variant dark:text-secondary-container tabular-nums">289 sold</p></div>
              </div>
              <span class="text-title-sm text-primary dark:text-accent tabular-nums">$6,358</span>
            </div>
          </div>
        </section>
      </main>
    </div>
  </div>
  <script>
    var i18n = {
      en: {
        brand: 'Sushi House', admin_console: 'Admin Console',
        nav_dash: 'Dashboard', nav_orders: 'Orders', nav_products: 'Products', nav_cats: 'Categories', nav_inv: 'Inventory',
        nav_cust: 'Customers', nav_promo: 'Promotions', nav_rev: 'Reviews', nav_rep: 'Reports', nav_set: 'Settings',
        ops_mgr: 'Operations Manager', prof_set: 'Profile Settings', logout: 'Log Out',
        crumb: 'Admin / Overview', page_title: 'Dashboard Overview', add_prod: '+ Add Product',
        flt_today: 'Today', flt_7d: 'Last 7 Days', flt_30d: 'Last 30 Days', flt_year: 'This Year', updated_at: 'Updated Dec 16, 2026 · 4:21 PM',
        kpi_rev: 'Total Revenue', kpi_rev_sub: 'vs. $130,400 previous period', kpi_today: "Today's Revenue", kpi_today_sub: 'vs. $3,538 yesterday',
        kpi_orders: 'Total Orders', kpi_orders_sub: 'vs. 2,170 previous period', kpi_pend: 'Pending Orders', action_needed: 'Action Needed', kpi_pend_sub: 'Awaiting kitchen confirmation',
        kpi_cust: 'Total Customers', kpi_cust_sub: '412 repeat monthly diners', kpi_prod: 'Active Products', kpi_cats: '8 Categories', kpi_prod_sub: '2 items low on stock',
        chart_rev: 'Revenue & Orders Over Time', trend_7d: '7-Day Trend', chart_cat: 'Sales by Category',
        recent_orders: 'Recent Orders', view_all: 'View All Orders', th_order: 'Order', th_cust: 'Customer', th_items: 'Items', th_total: 'Total', th_status: 'Status', th_action: 'Action',
        st_prep: 'Preparing', st_deliv: 'Delivered', view_details: 'View details', best_sellers: 'Best Sellers'
      },
      ar: {
        brand: 'سوشي هاوس', admin_console: 'لوحة الإدارة',
        nav_dash: 'لوحة التحكم', nav_orders: 'الطلبات', nav_products: 'المنتجات', nav_cats: 'الأقسام', nav_inv: 'المخزون',
        nav_cust: 'العملاء', nav_promo: 'العروض', nav_rev: 'التقييمات', nav_rep: 'التقارير', nav_set: 'الإعدادات',
        ops_mgr: 'مدير العمليات', prof_set: 'إعدادات الحساب', logout: 'تسجيل الخروج',
        crumb: 'الإدارة / نظرة عامة', page_title: 'ملخص لوحة التحكم', add_prod: '+ إضافة منتج',
        flt_today: 'اليوم', flt_7d: 'آخر 7 أيام', flt_30d: 'آخر 30 يوماً', flt_year: 'هذا العام', updated_at: 'آخر تحديث 16 ديسمبر 2026 · 4:21 م',
        kpi_rev: 'إجمالي الإيرادات', kpi_rev_sub: 'مقابل 130,400$ للفترة السابقة', kpi_today: 'إيرادات اليوم', kpi_today_sub: 'مقابل 3,538$ بالأمس',
        kpi_orders: 'إجمالي الطلبات', kpi_orders_sub: 'مقابل 2,170 للفترة السابقة', kpi_pend: 'طلبات قيد الانتظار', action_needed: 'يتطلب إجراء', kpi_pend_sub: 'بانتظار تأكيد المطبخ',
        kpi_cust: 'إجمالي العملاء', kpi_cust_sub: '412 عميل متكرر شهرياً', kpi_prod: 'المنتجات النشطة', kpi_cats: '8 أقسام', kpi_prod_sub: 'صنفان بمخزون منخفض',
        chart_rev: 'الإيرادات والطلبات عبر الوقت', trend_7d: 'اتجاه 7 أيام', chart_cat: 'المبيعات حسب القسم',
        recent_orders: 'أحدث الطلبات', view_all: 'عرض كل الطلبات', th_order: 'الطلب', th_cust: 'العميل', th_items: 'الأصناف', th_total: 'الإجمالي', th_status: 'الحالة', th_action: 'الإجراء',
        st_prep: 'قيد التحضير', st_deliv: 'تم التوصيل', view_details: 'عرض التفاصيل', best_sellers: 'الأكثر مبيعاً'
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
  </script>


</body></html>