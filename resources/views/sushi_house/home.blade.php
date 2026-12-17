<!DOCTYPE html><html lang="en"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sushi House — Authentic Japanese Taste, Delivered Fresh</title>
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
  <div class="min-h-[1024px] flex flex-col" data-stitch-vh="min-h-[1024px]===min-h-screen">
    <!-- Customer Header Shell -->
    <header class="sticky top-0 z-40 bg-surface-container-lowest dark:bg-on-secondary-container border-b border-border dark:border-outline/30">
      <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-xl h-20 flex items-center justify-between gap-gutter-md">
        <a href="{{ url('/') }}" class="flex items-center gap-gutter-sm">
          <span class="w-9 h-9 rounded-full bg-primary text-on-primary flex items-center justify-center font-headline text-title-md">寿</span>
          <span data-design-text-token="headline-sm" data-i18n="brand" class="font-headline text-headline-sm text-on-surface dark:text-on-secondary">Sushi House</span>
        </a>

        <nav class="hidden md:flex items-center gap-gutter-xl" aria-label="Primary">
          <a href="{{ url('/') }}" data-design-text-token="label-lg" data-i18n="nav_home" class="text-label-lg text-primary dark:text-accent border-b-2 border-primary dark:border-accent py-1">Home</a>
          <a href="{{ route('products.index') }}" data-design-text-token="label-lg" data-i18n="nav_menu" class="text-label-lg text-on-surface dark:text-on-secondary hover:text-primary dark:hover:text-accent transition-colors duration-state-change">Menu</a>
          <a href="sushi_house_about_us.html" data-design-text-token="label-lg" data-i18n="nav_about" class="text-label-lg text-on-surface dark:text-on-secondary hover:text-primary dark:hover:text-accent transition-colors duration-state-change">About Us</a>
          <a href="sushi_house_contact_us.html" data-design-text-token="label-lg" data-i18n="nav_contact" class="text-label-lg text-on-surface dark:text-on-secondary hover:text-primary dark:hover:text-accent transition-colors duration-state-change">Contact</a>
        </nav>

        <div class="flex items-center gap-gutter-sm">
          <button type="button" id="lang-toggle" aria-label="Switch language to Arabic" class="h-10 px-3 rounded-full border border-border dark:border-outline/40 bg-surface-container-lowest dark:bg-secondary text-on-surface dark:text-on-secondary hover:bg-surface-container-low dark:hover:bg-on-surface-variant/20 flex items-center justify-center transition-colors duration-state-change">
            <span id="lang-toggle-label" data-design-text-token="label-md" class="text-label-md">عربي</span>
          </button>
          <button type="button" id="theme-toggle" aria-label="Toggle dark mode" class="w-10 h-10 rounded-full border border-border dark:border-outline/40 bg-surface-container-lowest dark:bg-secondary text-on-surface dark:text-on-secondary hover:bg-surface-container-low dark:hover:bg-on-surface-variant/20 flex items-center justify-center transition-colors duration-state-change">
            <span id="theme-toggle-icon" class="material-symbols-outlined text-title-lg" aria-hidden="true">dark_mode</span>
          </button>
          <a href="{{ route('products.index') }}" aria-label="Search menu" class="w-10 h-10 rounded-full border border-border dark:border-outline/40 bg-surface-container-lowest dark:bg-secondary text-on-surface dark:text-on-secondary hover:bg-surface-container-low dark:hover:bg-on-surface-variant/20 flex items-center justify-center transition-colors duration-state-change">
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">search</span>
          </a>
          <a href="{{ route('carts.index') }}" aria-label="Shopping cart with 3 items" class="relative w-10 h-10 rounded-full border border-border dark:border-outline/40 bg-surface-container-lowest dark:bg-secondary text-on-surface dark:text-on-secondary hover:bg-surface-container-low dark:hover:bg-on-surface-variant/20 flex items-center justify-center transition-colors duration-state-change">
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">shopping_bag</span>
            <span id="header-cart-count" data-design-text-token="label-md" class="absolute -top-1 -right-1 min-w-[20px] h-5 px-1 rounded-full bg-primary text-on-primary text-label-md flex items-center justify-center tabular-nums">3</span>
          </a>
          <a href="{{ route('orders.index') }}" class="hidden sm:inline-flex items-center gap-gutter-xs px-gutter-md py-2 rounded border border-border dark:border-outline/40 bg-surface-container-lowest dark:bg-secondary text-on-surface dark:text-on-secondary hover:bg-surface-container-low dark:hover:bg-on-surface-variant/20 transition-colors duration-state-change">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">person</span>
            <span data-design-text-token="label-lg" data-i18n="nav_account" class="text-label-lg">Account</span>
          </a>
          <button type="button" id="mobile-nav-btn" aria-label="Toggle navigation" class="md:hidden w-10 h-10 rounded border border-border dark:border-outline/40 flex items-center justify-center text-on-surface dark:text-on-secondary">
            <span class="material-symbols-outlined" aria-hidden="true">menu</span>
          </button>
        </div>
      </div>
      <div id="mobile-nav-panel" hidden class="md:hidden border-t border-border dark:border-outline/30 bg-surface-container-lowest dark:bg-on-secondary-container px-gutter-md py-gutter-md flex flex-col gap-gutter-sm">
        <a href="{{ url('/') }}" data-design-text-token="label-lg" data-i18n="nav_home" class="text-label-lg text-primary dark:text-accent py-2">Home</a>
        <a href="{{ route('products.index') }}" data-design-text-token="label-lg" data-i18n="nav_menu" class="text-label-lg text-on-surface dark:text-on-secondary py-2">Menu</a>
        <a href="sushi_house_about_us.html" data-design-text-token="label-lg" data-i18n="nav_about" class="text-label-lg text-on-surface dark:text-on-secondary py-2">About Us</a>
        <a href="sushi_house_contact_us.html" data-design-text-token="label-lg" data-i18n="nav_contact" class="text-label-lg text-on-surface dark:text-on-secondary py-2">Contact</a>
        <a href="{{ route('login') }}" data-design-text-token="label-lg" data-i18n="nav_signin" class="text-label-lg text-on-surface dark:text-on-secondary py-2 border-t border-border dark:border-outline/30">Sign In / Register</a>
      </div>
    </header>

    <main class="flex-1">
      <!-- Hero Section -->
      <section class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-xl py-gutter-xl lg:py-section-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
        <div class="lg:col-span-6 flex flex-col gap-gutter-lg">
          <span data-design-text-token="label-md" data-i18n="hero_badge" class="inline-flex w-fit items-center gap-gutter-xs px-3 py-1 rounded-full bg-accent-container text-on-accent-container text-label-md">Edomae Craft · Prepared to Order</span>
          <h1 data-design-text-token="display-lg" data-i18n="hero_title" class="font-headline text-display-lg-mobile lg:text-display-lg text-on-surface dark:text-on-secondary text-balance">
            Authentic Japanese Taste, Delivered Fresh.
          </h1>
          <p data-design-text-token="body-lg" data-i18n="hero_desc" class="text-body-lg text-on-surface-variant dark:text-secondary-container max-w-prose text-pretty">
            Line-caught Toyosu seafood, warm seasoned akazu rice, and seasonal omakase sets handcrafted by our master itamae and delivered to your table within 35 minutes.
          </p>
          <div class="flex flex-wrap items-center gap-gutter-md">
            <a href="{{ route('products.index') }}" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" class="inline-flex items-center justify-center gap-gutter-sm bg-primary text-on-primary px-gutter-lg py-3.5 rounded hover:opacity-90 transition-opacity duration-state-change">
              <span data-design-text-token="label-lg" data-i18n="hero_cta_primary" class="text-label-lg">Explore Menu</span>
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
            </a>
            <a href="sushi_house_about_us.html" data-component-id="button-tertiary" data-component-type="button" data-component-variant="tertiary" class="inline-flex items-center justify-center gap-gutter-sm bg-surface-container-lowest dark:bg-on-secondary-container text-on-surface dark:text-on-secondary border border-border dark:border-outline/40 px-gutter-lg py-3.5 rounded hover:bg-surface-container-low dark:hover:bg-on-surface-variant/20 transition-colors duration-state-change">
              <span data-design-text-token="label-lg" data-i18n="hero_cta_secondary" class="text-label-lg">Discover Our Story</span>
            </a>
          </div>
          <div class="pt-gutter-sm flex flex-wrap items-center gap-gutter-lg border-t border-border dark:border-outline/30">
            <div>
              <p data-design-text-token="title-lg" class="font-headline text-title-lg text-on-surface dark:text-on-secondary tabular-nums">4.9 / 5.0</p>
              <p data-design-text-token="body-sm" data-i18n="hero_stat_reviews" class="text-body-sm text-on-surface-variant dark:text-secondary-container">1,420+ verified reviews</p>
            </div>
            <div class="h-8 w-px bg-border dark:bg-outline/30"></div>
            <div>
              <p data-design-text-token="title-lg" data-i18n="hero_stat_time" class="font-headline text-title-lg text-on-surface dark:text-on-secondary tabular-nums">25–35 min</p>
              <p data-design-text-token="body-sm" data-i18n="hero_stat_delivery" class="text-body-sm text-on-surface-variant dark:text-secondary-container">Chilled courier delivery</p>
            </div>
          </div>
        </div>

        <div class="lg:col-span-6">
          <div class="relative rounded-xl overflow-hidden border border-border dark:border-outline/30 shadow-sm bg-surface-container-lowest dark:bg-on-secondary-container">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrA076FeLkyFMHPOdowIM64yoStZILFxLs78WH0ucTHqvdS-wAccVxBFbu36AGIfzCHDafQIjNeI1ZyC-l5IhQtlHRne20CC7HaBEkTwtI6fTwOSkR1S62qEeaGXqyQ3yoiCyBl-CbRReGiVWtucUKuKExy-7_qPY5qm_cwIFRPxZuCulPnsxc96-Hm4Yb5bLq8P6iVSJDWAdpVUzfmQdQMkkYw0VRjut1ptGdRPXdIQTZSq2130" alt="Sushi House signature omakase platter with otoro nigiri and sashimi" class="w-full aspect-[4/3] object-cover">
            <div class="p-gutter-md bg-surface-container-lowest dark:bg-on-secondary-container border-t border-border dark:border-outline/30 flex items-center justify-between gap-gutter-md">
              <div>
                <p data-design-text-token="title-sm" data-i18n="hero_card_title" class="text-title-sm text-on-surface dark:text-on-secondary">Chef&#39;s Omakase Box (16 pcs)</p>
                <p data-design-text-token="body-sm" data-i18n="hero_card_desc" class="text-body-sm text-on-surface-variant dark:text-secondary-container">Bluefin Otoro, Hokkaido Scallop, Uni &amp; Tamago</p>
              </div>
              <span data-design-text-token="title-md" class="text-title-md text-primary dark:text-accent tabular-nums">$64.00</span>
            </div>
          </div>
        </div>
      </section>

      <!-- Popular Categories -->
      <section class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-xl py-section-md border-t border-border dark:border-outline/30">
        <div class="flex flex-wrap items-end justify-between gap-gutter-md mb-gutter-xl">
          <div>
            <h2 data-design-text-token="headline-lg" data-i18n="cat_heading" class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface dark:text-on-secondary">Popular Categories</h2>
            <p data-design-text-token="body-md" data-i18n="cat_sub" class="text-body-md text-on-surface-variant dark:text-secondary-container">Explore eight traditional and signature sushi collections.</p>
          </div>
          <a href="{{ route('products.index') }}" data-design-text-token="label-lg" class="text-label-lg text-primary dark:text-accent hover:underline inline-flex items-center gap-gutter-xs">
            <span data-i18n="cat_view_all">View Full Menu</span> <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_right</span>
          </a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-md items-stretch">
          <a href="{{ route('products.index') }}" data-component-id="card-interactive" data-component-type="card" data-component-variant="interactive" class="bg-surface-container-lowest dark:bg-on-secondary-container rounded-xl border border-border dark:border-outline/30 p-gutter-lg hover:border-primary dark:hover:border-accent transition-colors duration-state-change flex items-center justify-between gap-gutter-md h-full">
            <div>
              <h3 data-design-text-token="title-lg" data-i18n="cat_nigiri" class="font-headline text-title-lg text-on-surface dark:text-on-secondary">Nigiri</h3>
              <p data-design-text-token="body-sm" data-i18n="cat_nigiri_sub" class="text-body-sm text-on-surface-variant dark:text-secondary-container">12 hand-pressed cuts</p>
            </div>
            <span class="material-symbols-outlined text-primary dark:text-accent" aria-hidden="true">arrow_forward</span>
          </a>
          <a href="{{ route('products.index') }}" data-component-id="card-interactive" data-component-type="card" data-component-variant="interactive" class="bg-surface-container-lowest dark:bg-on-secondary-container rounded-xl border border-border dark:border-outline/30 p-gutter-lg hover:border-primary dark:hover:border-accent transition-colors duration-state-change flex items-center justify-between gap-gutter-md h-full">
            <div>
              <h3 data-design-text-token="title-lg" data-i18n="cat_sashimi" class="font-headline text-title-lg text-on-surface dark:text-on-secondary">Sashimi</h3>
              <p data-design-text-token="body-sm" data-i18n="cat_sashimi_sub" class="text-body-sm text-on-surface-variant dark:text-secondary-container">9 chilled seafood cuts</p>
            </div>
            <span class="material-symbols-outlined text-primary dark:text-accent" aria-hidden="true">arrow_forward</span>
          </a>
          <a href="{{ route('products.index') }}" data-component-id="card-interactive" data-component-type="card" data-component-variant="interactive" class="bg-surface-container-lowest dark:bg-on-secondary-container rounded-xl border border-border dark:border-outline/30 p-gutter-lg hover:border-primary dark:hover:border-accent transition-colors duration-state-change flex items-center justify-between gap-gutter-md h-full">
            <div>
              <h3 data-design-text-token="title-lg" data-i18n="cat_special" class="font-headline text-title-lg text-on-surface dark:text-on-secondary">Special Rolls</h3>
              <p data-design-text-token="body-sm" data-i18n="cat_special_sub" class="text-body-sm text-on-surface-variant dark:text-secondary-container">10 house creations</p>
            </div>
            <span class="material-symbols-outlined text-primary dark:text-accent" aria-hidden="true">arrow_forward</span>
          </a>
          <a href="{{ route('products.index') }}" data-component-id="card-interactive" data-component-type="card" data-component-variant="interactive" class="bg-surface-container-lowest dark:bg-on-secondary-container rounded-xl border border-border dark:border-outline/30 p-gutter-lg hover:border-primary dark:hover:border-accent transition-colors duration-state-change flex items-center justify-between gap-gutter-md h-full">
            <div>
              <h3 data-design-text-token="title-lg" data-i18n="cat_sets" class="font-headline text-title-lg text-on-surface dark:text-on-secondary">Sushi Sets</h3>
              <p data-design-text-token="body-sm" data-i18n="cat_sets_sub" class="text-body-sm text-on-surface-variant dark:text-secondary-container">6 curated tasting boxes</p>
            </div>
            <span class="material-symbols-outlined text-primary dark:text-accent" aria-hidden="true">arrow_forward</span>
          </a>
        </div>
      </section>

      <!-- Best-Selling Sushi -->
      <section class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-xl py-section-md border-t border-border dark:border-outline/30">
        <div class="flex flex-wrap items-end justify-between gap-gutter-md mb-gutter-xl">
          <div>
            <h2 data-design-text-token="headline-lg" data-i18n="best_heading" class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface dark:text-on-secondary">Best-Selling Sushi</h2>
            <p data-design-text-token="body-md" data-i18n="best_sub" class="text-body-md text-on-surface-variant dark:text-secondary-container">Guest favorites crafted fresh throughout the day.</p>
          </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-lg items-stretch">
          <article data-component-id="card-action" data-component-type="card" data-component-variant="action" class="bg-surface-container-lowest dark:bg-on-secondary-container rounded-xl border border-border dark:border-outline/30 overflow-hidden shadow-sm hover:shadow-md transition-shadow duration-state-change flex flex-col justify-between h-full">
            <a href="sushi_house_product_details.html" class="relative block aspect-[4/3] overflow-hidden">
              <img src="https://lh3.googleusercontent.com/aida/ALJJyrCjeFh2ljvdkaU7jLBgT8ExngHvEd0tzlbUxx4zFU6IwLB4EKw_FIf3tWPTbh84vOinO2Hd5VagspoEVnLgpdxY0URtqXOQAfT6hWmojoSXh0RfFwtDlQ8vd20yGL4suvkLsCfICh_kl68SYmiABlMTgQrOgolhB9YOJ-6k4BLZQu4CA1SScdseMGqFl7IYtKe-x0-6O7ZC9HxCHk8Wk0vyrP2iWQDnHEC46p4nFnr_U37TGDPf" alt="Otoro Bluefin Nigiri" class="w-full h-full object-cover">
              <span data-design-text-token="label-md" data-i18n="badge_bestseller" class="absolute top-3 left-3 bg-accent text-on-accent px-3 py-1 rounded-full text-label-md">Bestseller</span>
            </a>
            <div class="p-gutter-lg flex flex-col gap-gutter-sm flex-1">
              <div class="flex items-start justify-between gap-gutter-sm">
                <a href="sushi_house_product_details.html" data-design-text-token="title-lg" data-i18n="prod_otoro" class="font-headline text-title-lg text-on-surface dark:text-on-secondary hover:text-primary dark:hover:text-accent">Otoro Bluefin Nigiri</a>
                <span data-design-text-token="title-md" class="text-title-md text-primary dark:text-accent tabular-nums">$18.00</span>
              </div>
              <p data-design-text-token="body-sm" data-i18n="prod_otoro_desc" class="text-body-sm text-on-surface-variant dark:text-secondary-container">2 pcs · Aged nikiri soy &amp; fresh Shizuoka wasabi</p>
              <div class="flex items-center gap-gutter-xs text-label-md text-on-surface-variant dark:text-secondary-container">
                <span class="material-symbols-outlined text-accent text-title-md" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">star</span>
                <span data-design-text-token="label-md" class="tabular-nums text-on-surface dark:text-on-secondary">4.9</span>
                <span data-design-text-token="body-sm">(142)</span>
              </div>
              <footer class="pt-gutter-sm mt-auto">
                <button type="button" onclick="addCartDemo(&#39;Otoro Bluefin Nigiri&#39;)" data-component-id="button-with-icon" data-component-type="button" data-component-variant="with-icon" class="w-full inline-flex items-center justify-center gap-gutter-sm bg-primary text-on-primary px-gutter-md py-2.5 rounded hover:opacity-90 transition-opacity duration-state-change">
                  <span class="material-symbols-outlined text-title-md" aria-hidden="true">add_shopping_cart</span>
                  <span data-design-text-token="label-lg" data-i18n="add_to_cart" class="text-label-lg">Add to Cart</span>
                </button>
              </footer>
            </div>
          </article>

          <article data-component-id="card-action" data-component-type="card" data-component-variant="action" class="bg-surface-container-lowest dark:bg-on-secondary-container rounded-xl border border-border dark:border-outline/30 overflow-hidden shadow-sm hover:shadow-md transition-shadow duration-state-change flex flex-col justify-between h-full">
            <a href="sushi_house_product_details.html" class="relative block aspect-[4/3] overflow-hidden">
              <img src="https://lh3.googleusercontent.com/aida/ALJJyrBZX_H0R8shLXhyssMtnO9N4aG2UCJDFC2ArJUdF9czkBrFkw4c2fFNyxaAi0A66AIdXcO3_onanAcfQCrLkurPxhYvR8nHSjYZcijZHQFUfJZqW9F9ggdWgPr2WuPZ0PK31S8JSs8NumIkmAD8teKn7rO0QKJ9nxtDk7VJJIr5s_h-MBNl38yshQ29DKUTaV8ZcdOcUgo3mnESJIy3U__DxwfM0oOzicY0WHPN76ByylCDn7rfDLedDA" alt="Imperial Sashimi Trio" class="w-full h-full object-cover">
              <span data-design-text-token="label-md" data-i18n="badge_chefs_pick" class="absolute top-3 left-3 bg-accent text-on-accent px-3 py-1 rounded-full text-label-md">Chef&#39;s Pick</span>
            </a>
            <div class="p-gutter-lg flex flex-col gap-gutter-sm flex-1">
              <div class="flex items-start justify-between gap-gutter-sm">
                <a href="sushi_house_product_details.html" data-design-text-token="title-lg" data-i18n="prod_sashimi" class="font-headline text-title-lg text-on-surface dark:text-on-secondary hover:text-primary dark:hover:text-accent">Imperial Sashimi Trio</a>
                <span data-design-text-token="title-md" class="text-title-md text-primary dark:text-accent tabular-nums">$34.00</span>
              </div>
              <p data-design-text-token="body-sm" data-i18n="prod_sashimi_desc" class="text-body-sm text-on-surface-variant dark:text-secondary-container">9 pcs · Wild salmon, hamachi &amp; Hokkaido scallop</p>
              <div class="flex items-center gap-gutter-xs text-label-md text-on-surface-variant dark:text-secondary-container">
                <span class="material-symbols-outlined text-accent text-title-md" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">star</span>
                <span data-design-text-token="label-md" class="tabular-nums text-on-surface dark:text-on-secondary">4.8</span>
                <span data-design-text-token="body-sm">(96)</span>
              </div>
              <footer class="pt-gutter-sm mt-auto">
                <button type="button" onclick="addCartDemo(&#39;Imperial Sashimi Trio&#39;)" data-component-id="button-with-icon" data-component-type="button" data-component-variant="with-icon" class="w-full inline-flex items-center justify-center gap-gutter-sm bg-primary text-on-primary px-gutter-md py-2.5 rounded hover:opacity-90 transition-opacity duration-state-change">
                  <span class="material-symbols-outlined text-title-md" aria-hidden="true">add_shopping_cart</span>
                  <span data-design-text-token="label-lg" data-i18n="add_to_cart" class="text-label-lg">Add to Cart</span>
                </button>
              </footer>
            </div>
          </article>

          <article data-component-id="card-action" data-component-type="card" data-component-variant="action" class="bg-surface-container-lowest dark:bg-on-secondary-container rounded-xl border border-border dark:border-outline/30 overflow-hidden shadow-sm hover:shadow-md transition-shadow duration-state-change flex flex-col justify-between h-full">
            <a href="sushi_house_product_details.html" class="relative block aspect-[4/3] overflow-hidden">
              <img src="https://lh3.googleusercontent.com/aida/ALJJyrDbpH9ob0yhvT0J_YXQjpDW0DNLbMzv0Vq28Z7U5rVk1t3bnefiRVJBl-BpBpXnWG6Rm4J3_yKXUL4vjUawdek7ngp5F0AsDeqFz7TJxcOas58K-CEvj4knHuMRTspKMZz7QuWhyNEz3zV2m5SkOrx-P9WO3UVlUb_KnJtS_4Tiu2NIQSj86CRQDMpUzTyiP2vbFaxwUPS-sPHA-M6A50PQmpDaa9btyTcBi03VLiJL5dNP96NTUf59WIQ" alt="Kyoto Dragon Roll" class="w-full h-full object-cover">
              <span data-design-text-token="label-md" data-i18n="badge_bestseller" class="absolute top-3 left-3 bg-accent text-on-accent px-3 py-1 rounded-full text-label-md">Bestseller</span>
            </a>
            <div class="p-gutter-lg flex flex-col gap-gutter-sm flex-1">
              <div class="flex items-start justify-between gap-gutter-sm">
                <a href="sushi_house_product_details.html" data-design-text-token="title-lg" data-i18n="prod_dragon" class="font-headline text-title-lg text-on-surface dark:text-on-secondary hover:text-primary dark:hover:text-accent">Kyoto Dragon Roll</a>
                <span data-design-text-token="title-md" class="text-title-md text-primary dark:text-accent tabular-nums">$22.00</span>
              </div>
              <p data-design-text-token="body-sm" data-i18n="prod_dragon_desc" class="text-body-sm text-on-surface-variant dark:text-secondary-container">8 pcs · Tempura prawn, avocado &amp; unagi tare</p>
              <div class="flex items-center gap-gutter-xs text-label-md text-on-surface-variant dark:text-secondary-container">
                <span class="material-symbols-outlined text-accent text-title-md" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">star</span>
                <span data-design-text-token="label-md" class="tabular-nums text-on-surface dark:text-on-secondary">4.9</span>
                <span data-design-text-token="body-sm">(215)</span>
              </div>
              <footer class="pt-gutter-sm mt-auto">
                <button type="button" onclick="addCartDemo(&#39;Kyoto Dragon Roll&#39;)" data-component-id="button-with-icon" data-component-type="button" data-component-variant="with-icon" class="w-full inline-flex items-center justify-center gap-gutter-sm bg-primary text-on-primary px-gutter-md py-2.5 rounded hover:opacity-90 transition-opacity duration-state-change">
                  <span class="material-symbols-outlined text-title-md" aria-hidden="true">add_shopping_cart</span>
                  <span data-design-text-token="label-lg" data-i18n="add_to_cart" class="text-label-lg">Add to Cart</span>
                </button>
              </footer>
            </div>
          </article>

          <article data-component-id="card-action" data-component-type="card" data-component-variant="action" class="bg-surface-container-lowest dark:bg-on-secondary-container rounded-xl border border-border dark:border-outline/30 overflow-hidden shadow-sm hover:shadow-md transition-shadow duration-state-change flex flex-col justify-between h-full">
            <a href="sushi_house_product_details.html" class="relative block aspect-[4/3] overflow-hidden">
              <img src="https://lh3.googleusercontent.com/aida/ALJJyrDNlImxoDmirjWw70F3ib2j6OKQvZ9Y5yHfhFm_UlUwkp0YAq9hnR10knTj02sObUs9RzWFjChgiWhVgw0KCqVQivgJlgMIdjIuunTIPPCxbSA2OrAQwGdXhf3-805RW9FNjWXq9nkLLvGw42NzPUOid0Re8nUuLExZpM_dhYRTs6SzHKpfKqLHWrlcFxZUi3tdrKrZiD3yTsBeGPT5Cf7KhBqMh0nBOu1xENR9WeDDwpcNrWhEByW37Fu5_vfQ2Xs" alt="Salmon Avocado Uramaki" class="w-full h-full object-cover">
            </a>
            <div class="p-gutter-lg flex flex-col gap-gutter-sm flex-1">
              <div class="flex items-start justify-between gap-gutter-sm">
                <a href="sushi_house_product_details.html" data-design-text-token="title-lg" data-i18n="prod_salmon" class="font-headline text-title-lg text-on-surface dark:text-on-secondary hover:text-primary dark:hover:text-accent">Salmon Avocado Uramaki</a>
                <span data-design-text-token="title-md" class="text-title-md text-primary dark:text-accent tabular-nums">$16.50</span>
              </div>
              <p data-design-text-token="body-sm" data-i18n="prod_salmon_desc" class="text-body-sm text-on-surface-variant dark:text-secondary-container">8 pcs · Scottish salmon, creamy avocado &amp; tobiko</p>
              <div class="flex items-center gap-gutter-xs text-label-md text-on-surface-variant dark:text-secondary-container">
                <span class="material-symbols-outlined text-accent text-title-md" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">star</span>
                <span data-design-text-token="label-md" class="tabular-nums text-on-surface dark:text-on-secondary">4.7</span>
                <span data-design-text-token="body-sm">(184)</span>
              </div>
              <footer class="pt-gutter-sm mt-auto">
                <button type="button" onclick="addCartDemo(&#39;Salmon Avocado Uramaki&#39;)" data-component-id="button-with-icon" data-component-type="button" data-component-variant="with-icon" class="w-full inline-flex items-center justify-center gap-gutter-sm bg-primary text-on-primary px-gutter-md py-2.5 rounded hover:opacity-90 transition-opacity duration-state-change">
                  <span class="material-symbols-outlined text-title-md" aria-hidden="true">add_shopping_cart</span>
                  <span data-design-text-token="label-lg" data-i18n="add_to_cart" class="text-label-lg">Add to Cart</span>
                </button>
              </footer>
            </div>
          </article>
        </div>
      </section>

      <!-- Special Offer Banner -->
      <section class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-xl py-section-md">
        <div class="bg-secondary dark:bg-on-secondary-container text-on-secondary rounded-xl border border-transparent dark:border-outline/30 p-gutter-xl lg:p-section-md grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-center">
          <div class="lg:col-span-8 flex flex-col gap-gutter-sm">
            <span data-design-text-token="label-md" data-i18n="offer_badge" class="text-label-md text-accent">Limited Weekly Offer · Code: OMAKASE15</span>
            <h2 data-design-text-token="headline-lg" data-i18n="offer_title" class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-secondary">Enjoy 15% Off Evening Tasting Sets</h2>
            <p data-design-text-token="body-md" data-i18n="offer_desc" class="text-body-md text-secondary-container max-w-prose">Order any Chef&#39;s Combo or Sushi Set over $50 before 9:00 PM and apply code OMAKASE15 at checkout.</p>
          </div>
          <div class="lg:col-span-4 flex lg:justify-end">
            <a href="{{ route('products.index') }}" class="inline-flex items-center gap-gutter-sm bg-primary text-on-primary px-gutter-lg py-3 rounded hover:opacity-90 transition-opacity duration-state-change">
              <span data-design-text-token="label-lg" data-i18n="offer_cta" class="text-label-lg">Order Tasting Sets</span>
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
            </a>
          </div>
        </div>
      </section>

      <!-- Why Choose Us (4 Benefits) -->
      <section class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-xl py-section-md border-t border-border dark:border-outline/30">
        <h2 data-design-text-token="headline-lg" data-i18n="why_heading" class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface dark:text-on-secondary mb-gutter-xl">The Sushi House Standard</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-lg items-stretch">
          <div class="bg-surface-container-lowest dark:bg-on-secondary-container rounded-xl border border-border dark:border-outline/30 p-gutter-lg flex flex-col gap-gutter-sm">
            <span class="material-symbols-outlined text-primary dark:text-accent text-headline-md" aria-hidden="true">set_meal</span>
            <h3 data-design-text-token="title-md" data-i18n="why_1_title" class="text-title-md text-on-surface dark:text-on-secondary">Fresh Ingredients</h3>
            <p data-design-text-token="body-sm" data-i18n="why_1_desc" class="text-body-sm text-on-surface-variant dark:text-secondary-container">Daily morning deliveries of sashimi-grade fish and organic Koshihikari rice.</p>
          </div>
          <div class="bg-surface-container-lowest dark:bg-on-secondary-container rounded-xl border border-border dark:border-outline/30 p-gutter-lg flex flex-col gap-gutter-sm">
            <span class="material-symbols-outlined text-primary dark:text-accent text-headline-md" aria-hidden="true">restaurant</span>
            <h3 data-design-text-token="title-md" data-i18n="why_2_title" class="text-title-md text-on-surface dark:text-on-secondary">Expert Chefs</h3>
            <p data-design-text-token="body-sm" data-i18n="why_2_desc" class="text-body-sm text-on-surface-variant dark:text-secondary-container">Trained in Tokyo Edomae traditions with 18+ years of knife mastery.</p>
          </div>
          <div class="bg-surface-container-lowest dark:bg-on-secondary-container rounded-xl border border-border dark:border-outline/30 p-gutter-lg flex flex-col gap-gutter-sm">
            <span class="material-symbols-outlined text-primary dark:text-accent text-headline-md" aria-hidden="true">local_shipping</span>
            <h3 data-design-text-token="title-md" data-i18n="why_3_title" class="text-title-md text-on-surface dark:text-on-secondary">Fast Delivery</h3>
            <p data-design-text-token="body-sm" data-i18n="why_3_desc" class="text-body-sm text-on-surface-variant dark:text-secondary-container">Temperature-controlled packaging keeps nigiri crisp and chilled to your door.</p>
          </div>
          <div class="bg-surface-container-lowest dark:bg-on-secondary-container rounded-xl border border-border dark:border-outline/30 p-gutter-lg flex flex-col gap-gutter-sm">
            <span class="material-symbols-outlined text-primary dark:text-accent text-headline-md" aria-hidden="true">verified</span>
            <h3 data-design-text-token="title-md" data-i18n="why_4_title" class="text-title-md text-on-surface dark:text-on-secondary">Authentic Japanese Taste</h3>
            <p data-design-text-token="body-sm" data-i18n="why_4_desc" class="text-body-sm text-on-surface-variant dark:text-secondary-container">House-brewed nikiri soy, red akazu vinegar, and freshly grated real wasabi.</p>
          </div>
        </div>
      </section>

      <!-- Testimonials & Newsletter -->
      <section class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-xl py-section-md border-t border-border dark:border-outline/30 grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl">
        <div class="lg:col-span-7 flex flex-col gap-gutter-md">
          <h2 data-design-text-token="headline-md" data-i18n="test_heading" class="font-headline text-headline-md text-on-surface dark:text-on-secondary">Guest Impressions</h2>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
            <blockquote class="bg-surface-container-lowest dark:bg-on-secondary-container rounded-xl border border-border dark:border-outline/30 p-gutter-lg flex flex-col gap-gutter-sm">
              <p data-design-text-token="body-md" data-i18n="test_1_quote" class="text-body-md text-on-surface dark:text-on-secondary">“The Otoro nigiri arrived at the exact temperature of a counter seating. Easily the finest sushi delivery in the city.”</p>
              <footer data-design-text-token="label-md" data-i18n="test_1_author" class="text-label-md text-on-surface-variant dark:text-secondary-container">— Elena Rostova · Verified Order</footer>
            </blockquote>
            <blockquote class="bg-surface-container-lowest dark:bg-on-secondary-container rounded-xl border border-border dark:border-outline/30 p-gutter-lg flex flex-col gap-gutter-sm">
              <p data-design-text-token="body-md" data-i18n="test_2_quote" class="text-body-md text-on-surface dark:text-on-secondary">“Clean packaging, generous cuts of hamachi, and real wasabi root. We order the Chef&#39;s Omakase Box every Friday.”</p>
              <footer data-design-text-token="label-md" data-i18n="test_2_author" class="text-label-md text-on-surface-variant dark:text-secondary-container">— Marcus Chen · Verified Order</footer>
            </blockquote>
          </div>
        </div>

        <div class="lg:col-span-5 bg-surface-container-lowest dark:bg-on-secondary-container rounded-xl border border-border dark:border-outline/30 p-gutter-lg flex flex-col justify-center gap-gutter-md">
          <h2 data-design-text-token="headline-sm" data-i18n="news_title" class="font-headline text-headline-sm text-on-surface dark:text-on-secondary">Seasonal Menu Dispatch</h2>
          <p data-design-text-token="body-md" data-i18n="news_desc" class="text-body-md text-on-surface-variant dark:text-secondary-container">Receive private invitations for seasonal fish arrivals and members-only tasting boxes.</p>
          <form onsubmit="event.preventDefault(); showToast(&#39;Subscribed to Sushi House seasonal dispatches.&#39;);" class="flex flex-col sm:flex-row gap-gutter-sm">
            <input type="email" required placeholder="you@example.com" class="min-w-0 flex-1 rounded border border-border dark:border-outline/40 bg-surface dark:bg-secondary px-gutter-md py-2.5 text-body-md text-on-surface dark:text-on-secondary placeholder:text-on-surface-variant dark:placeholder:text-secondary-container focus:border-primary focus:ring-1 focus:ring-primary">
            <button type="submit" class="bg-secondary dark:bg-primary text-on-secondary dark:text-on-primary px-gutter-lg py-2.5 rounded hover:opacity-90 transition-opacity duration-state-change">
              <span data-design-text-token="label-lg" data-i18n="news_cta" class="text-label-lg">Subscribe</span>
            </button>
          </form>
        </div>
      </section>
    </main>

    <!-- Customer Footer Shell -->
    <footer class="bg-secondary dark:bg-on-secondary-container text-on-secondary border-t border-border dark:border-outline/30 mt-section-md">
      <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-xl py-section-md grid grid-cols-1 md:grid-cols-4 gap-gutter-xl">
        <div class="flex flex-col gap-gutter-sm">
          <span data-design-text-token="headline-sm" data-i18n="brand" class="font-headline text-headline-sm text-on-secondary">Sushi House</span>
          <p data-design-text-token="body-sm" data-i18n="footer_desc" class="text-body-sm text-secondary-container">Authentic Edomae sushi prepared daily and delivered chilled to your table.</p>
        </div>
        <div class="flex flex-col gap-gutter-xs">
          <h3 data-design-text-token="title-sm" data-i18n="footer_explore" class="text-title-sm text-on-secondary mb-gutter-xs">Explore</h3>
          <a href="{{ route('products.index') }}" data-design-text-token="body-sm" data-i18n="footer_menu" class="text-body-sm text-secondary-container hover:text-on-secondary">Full Menu</a>
          <a href="sushi_house_about_us.html" data-design-text-token="body-sm" data-i18n="footer_story" class="text-body-sm text-secondary-container hover:text-on-secondary">Our Story</a>
          <a href="sushi_house_order_tracking.html" data-design-text-token="body-sm" data-i18n="footer_track" class="text-body-sm text-secondary-container hover:text-on-secondary">Track Order</a>
        </div>
        <div class="flex flex-col gap-gutter-xs">
          <h3 data-design-text-token="title-sm" data-i18n="footer_visit" class="text-title-sm text-on-secondary mb-gutter-xs">Visit &amp; Hours</h3>
          <p data-design-text-token="body-sm" data-i18n="footer_addr" class="text-body-sm text-secondary-container">418 Hinoki Lane, Suite 2B</p>
          <p data-design-text-token="body-sm" data-i18n="footer_hours" class="text-body-sm text-secondary-container">Tue–Sun: 11:30 AM – 10:30 PM</p>
        </div>
        <div class="flex flex-col gap-gutter-xs">
          <h3 data-design-text-token="title-sm" data-i18n="footer_contact" class="text-title-sm text-on-secondary mb-gutter-xs">Contact</h3>
          <a href="sushi_house_contact_us.html" data-design-text-token="body-sm" class="text-body-sm text-secondary-container hover:text-on-secondary">concierge@sushihouse.jp</a>
          <p data-design-text-token="body-sm" class="text-body-sm text-secondary-container tabular-nums">+1 (415) 890-3310</p>
        </div>
      </div>
    </footer>
  </div>

  <!-- Toast Notification -->
  <div id="toast" hidden role="status" class="fixed bottom-6 right-6 z-50 bg-secondary dark:bg-on-secondary-container text-on-secondary border border-border/20 px-gutter-lg py-3 rounded-lg shadow-lg flex items-center gap-gutter-sm">
    <span class="material-symbols-outlined text-accent" aria-hidden="true">check_circle</span>
    <span id="toast-msg" data-design-text-token="label-lg" class="text-label-lg">Added to cart</span>
  </div>

  <script>
    var i18n = {
      en: {
        brand: 'Sushi House',
        nav_home: 'Home',
        nav_menu: 'Menu',
        nav_about: 'About Us',
        nav_contact: 'Contact',
        nav_account: 'Account',
        nav_signin: 'Sign In / Register',
        hero_badge: 'Edomae Craft · Prepared to Order',
        hero_title: 'Authentic Japanese Taste, Delivered Fresh.',
        hero_desc: 'Line-caught Toyosu seafood, warm seasoned akazu rice, and seasonal omakase sets handcrafted by our master itamae and delivered to your table within 35 minutes.',
        hero_cta_primary: 'Explore Menu',
        hero_cta_secondary: 'Discover Our Story',
        hero_stat_reviews: '1,420+ verified reviews',
        hero_stat_time: '25–35 min',
        hero_stat_delivery: 'Chilled courier delivery',
        hero_card_title: "Chef's Omakase Box (16 pcs)",
        hero_card_desc: 'Bluefin Otoro, Hokkaido Scallop, Uni & Tamago',
        cat_heading: 'Popular Categories',
        cat_sub: 'Explore eight traditional and signature sushi collections.',
        cat_view_all: 'View Full Menu',
        cat_nigiri: 'Nigiri',
        cat_nigiri_sub: '12 hand-pressed cuts',
        cat_sashimi: 'Sashimi',
        cat_sashimi_sub: '9 chilled seafood cuts',
        cat_special: 'Special Rolls',
        cat_special_sub: '10 house creations',
        cat_sets: 'Sushi Sets',
        cat_sets_sub: '6 curated tasting boxes',
        best_heading: 'Best-Selling Sushi',
        best_sub: 'Guest favorites crafted fresh throughout the day.',
        badge_bestseller: 'Bestseller',
        badge_chefs_pick: "Chef's Pick",
        prod_otoro: 'Otoro Bluefin Nigiri',
        prod_otoro_desc: '2 pcs · Aged nikiri soy & fresh Shizuoka wasabi',
        prod_sashimi: 'Imperial Sashimi Trio',
        prod_sashimi_desc: '9 pcs · Wild salmon, hamachi & Hokkaido scallop',
        prod_dragon: 'Kyoto Dragon Roll',
        prod_dragon_desc: '8 pcs · Tempura prawn, avocado & unagi tare',
        prod_salmon: 'Salmon Avocado Uramaki',
        prod_salmon_desc: '8 pcs · Scottish salmon, creamy avocado & tobiko',
        add_to_cart: 'Add to Cart',
        offer_badge: 'Limited Weekly Offer · Code: OMAKASE15',
        offer_title: 'Enjoy 15% Off Evening Tasting Sets',
        offer_desc: "Order any Chef's Combo or Sushi Set over $50 before 9:00 PM and apply code OMAKASE15 at checkout.",
        offer_cta: 'Order Tasting Sets',
        why_heading: 'The Sushi House Standard',
        why_1_title: 'Fresh Ingredients',
        why_1_desc: 'Daily morning deliveries of sashimi-grade fish and organic Koshihikari rice.',
        why_2_title: 'Expert Chefs',
        why_2_desc: 'Trained in Tokyo Edomae traditions with 18+ years of knife mastery.',
        why_3_title: 'Fast Delivery',
        why_3_desc: 'Temperature-controlled packaging keeps nigiri crisp and chilled to your door.',
        why_4_title: 'Authentic Japanese Taste',
        why_4_desc: 'House-brewed nikiri soy, red akazu vinegar, and freshly grated real wasabi.',
        test_heading: 'Guest Impressions',
        test_1_quote: '“The Otoro nigiri arrived at the exact temperature of a counter seating. Easily the finest sushi delivery in the city.”',
        test_1_author: '— Elena Rostova · Verified Order',
        test_2_quote: '“Clean packaging, generous cuts of hamachi, and real wasabi root. We order the Chef\'s Omakase Box every Friday.”',
        test_2_author: '— Marcus Chen · Verified Order',
        news_title: 'Seasonal Menu Dispatch',
        news_desc: 'Receive private invitations for seasonal fish arrivals and members-only tasting boxes.',
        news_cta: 'Subscribe',
        footer_desc: 'Authentic Edomae sushi prepared daily and delivered chilled to your table.',
        footer_explore: 'Explore',
        footer_menu: 'Full Menu',
        footer_story: 'Our Story',
        footer_track: 'Track Order',
        footer_visit: 'Visit & Hours',
        footer_addr: '418 Hinoki Lane, Suite 2B',
        footer_hours: 'Tue–Sun: 11:30 AM – 10:30 PM',
        footer_contact: 'Contact'
      },
      ar: {
        brand: 'سوشي هاوس',
        nav_home: 'الرئيسية',
        nav_menu: 'القائمة',
        nav_about: 'من نحن',
        nav_contact: 'تواصل معنا',
        nav_account: 'حسابي',
        nav_signin: 'تسجيل الدخول / إنشاء حساب',
        hero_badge: 'حرفية إيدوماي · يُحضّر عند الطلب',
        hero_title: 'مذاق ياباني أصيل، يصلك طازجاً.',
        hero_desc: 'مأكولات بحرية منتقاة يومياً، أرز كوشيهيكاري متبّل بخلّ الأكاوزو، وتشكيلات أوماكاسي موسمية يحضّرها أمهر الطهاة وتصلك خلال 35 دقيقة.',
        hero_cta_primary: 'تصفح القائمة',
        hero_cta_secondary: 'اكتشف قصتنا',
        hero_stat_reviews: 'أكثر من 1,420 تقييم موثّق',
        hero_stat_time: '25–35 دقيقة',
        hero_stat_delivery: 'توصيل مبرّد سريع',
        hero_card_title: 'صندوق أوماكاسي الشيف (16 قطعة)',
        hero_card_desc: 'تونة أوتورو، اسكالوب هوكايدو، أوني وتاماغو',
        cat_heading: 'الأقسام الأكثر طلباً',
        cat_sub: 'استكشف ثماني تشكيلات يابانية تقليدية ومبتكرة.',
        cat_view_all: 'عرض القائمة الكاملة',
        cat_nigiri: 'نيغيري',
        cat_nigiri_sub: '12 قطعة محضّرة يدوياً',
        cat_sashimi: 'ساشيمي',
        cat_sashimi_sub: '9 شرائح سمك مبرّدة',
        cat_special: 'لفائف خاصة',
        cat_special_sub: '10 إبداعات من المطبخ',
        cat_sets: 'تشكيلات السوشي',
        cat_sets_sub: '6 صناديق تذوق مختارة',
        best_heading: 'الأكثر مبيعاً',
        best_sub: 'أطباقنا المفضلة لدى الضيوف والمحضّرة طازجة طوال اليوم.',
        badge_bestseller: 'الأكثر مبيعاً',
        badge_chefs_pick: 'اختيار الشيف',
        prod_otoro: 'نيغيري تونة أوتورو',
        prod_otoro_desc: 'قطعتان · صلصة صويا معتّقة وواسبي شيزوكا طازج',
        prod_sashimi: 'ثلاثي الساشيمي الفاخر',
        prod_sashimi_desc: '9 قطع · سلمون بري، هاماتشي واسكالوب هوكايدو',
        prod_dragon: 'لفائف كيوتو دراغون',
        prod_dragon_desc: '8 قطع · روبيان تمبورا، أفوكادو وصلصة أوناغي',
        prod_salmon: 'أوراماكي السلمون والأفوكادو',
        prod_salmon_desc: '8 قطع · سلمون اسكتلندي، أفوكادو وتوبيكو',
        add_to_cart: 'أضف إلى السلة',
        offer_badge: 'عرض أسبوعي محدود · الرمز: OMAKASE15',
        offer_title: 'خصم 15% على تشكيلات التذوق المسائية',
        offer_desc: 'اطلب أي كومبو الشيف أو مجموعة سوشي بقيمة تزيد عن 50$ قبل الساعة 9:00 مساءً واستخدم الرمز OMAKASE15.',
        offer_cta: 'اطلب تشكيلات التذوق',
        why_heading: 'معايير سوشي هاوس',
        why_1_title: 'مكونات طازجة',
        why_1_desc: 'إمدادات صباحية يومية من الأسماك الفاخرة وأرز كوشيهيكاري العضوي.',
        why_2_title: 'طهاة خبراء',
        why_2_desc: 'تدريب في تقاليد إيدوماي بطوكيو مع خبرة تتجاوز 18 عاماً.',
        why_3_title: 'توصيل سريع',
        why_3_desc: 'تغليف يحفظ درجة الحرارة لتصل قطع النيغيري طازجة ومبرّدة.',
        why_4_title: 'مذاق ياباني أصيل',
        why_4_desc: 'صلصة نيكيري محضّرة منزلياً وخلّ أكازو وواسبي طبيعي مبشور.',
        test_heading: 'آراء ضيوفنا',
        test_1_quote: '«وصل نيغيري الأوتورو بدرجة حرارة مثالية وكأنني أجلس أمام الشيف. بلا شك أفضل سوشي في المدينة.»',
        test_1_author: '— إيلينا روستوفا · طلب موثّق',
        test_2_quote: '«تغليف أنيق، شرائح سخية من الهاماتشي، وواسبي طبيعي. نطلب صندوق أوماكاسي الشيف كل جمعة.»',
        test_2_author: '— ماركوس تشين · طلب موثّق',
        news_title: 'نشرة القائمة الموسمية',
        news_desc: 'احصل على دعوات خاصة للأسماك الموسمية وصناديق التذوق الحصرية.',
        news_cta: 'اشترك',
        footer_desc: 'سوشي إيدوماي أصيل يُحضّر يومياً ويُوصّل مبرّداً إلى مائدتك.',
        footer_explore: 'استكشف',
        footer_menu: 'القائمة الكاملة',
        footer_story: 'قصتنا',
        footer_track: 'تتبع الطلب',
        footer_visit: 'الموقع وساعات العمل',
        footer_addr: '418 هينوكي لين، جناح 2B',
        footer_hours: 'الثلاثاء–الأحد: 11:30 ص – 10:30 م',
        footer_contact: 'تواصل معنا'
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

    document.getElementById('lang-toggle').addEventListener('click', function () {
      applyLanguage(currentLang === 'en' ? 'ar' : 'en');
    });

    document.getElementById('theme-toggle').addEventListener('click', function () {
      applyTheme(!document.documentElement.classList.contains('dark'));
    });

    try {
      if (localStorage.getItem('sushi_theme') === 'dark') applyTheme(true);
      if (localStorage.getItem('sushi_lang') === 'ar') applyLanguage('ar');
    } catch (e) {}

    document.getElementById('mobile-nav-btn').addEventListener('click', function () {
      var panel = document.getElementById('mobile-nav-panel');
      panel.hidden = !panel.hidden;
    });
    function addCartDemo(name) {
      var badge = document.getElementById('header-cart-count');
      badge.textContent = String(parseInt(badge.textContent || '3', 10) + 1);
      showToast(currentLang === 'ar' ? 'تمت الإضافة إلى السلة' : name + ' added to cart');
    }
    function showToast(msg) {
      var toast = document.getElementById('toast');
      document.getElementById('toast-msg').textContent = msg;
      toast.hidden = false;
      setTimeout(function () { toast.hidden = true; }, 2600);
    }
  </script>


</body></html>