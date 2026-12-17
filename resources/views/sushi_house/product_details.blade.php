<!DOCTYPE html><html lang="en"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Otoro Bluefin Nigiri — Sushi House</title>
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
        <a href="sushi_house_home.html" class="flex items-center gap-gutter-sm">
          <span class="w-9 h-9 rounded-full bg-primary text-on-primary flex items-center justify-center font-headline text-title-md">寿</span>
          <span data-design-text-token="headline-sm" data-i18n="brand" class="font-headline text-headline-sm text-on-surface dark:text-on-secondary">Sushi House</span>
        </a>
        <nav class="hidden md:flex items-center gap-gutter-xl" aria-label="Primary">
          <a href="sushi_house_home.html" data-design-text-token="label-lg" data-i18n="nav_home" class="text-label-lg text-on-surface dark:text-on-secondary hover:text-primary dark:hover:text-accent">Home</a>
          <a href="sushi_house_menu.html" data-design-text-token="label-lg" data-i18n="nav_menu" class="text-label-lg text-primary dark:text-accent border-b-2 border-primary dark:border-accent py-1">Menu</a>
          <a href="sushi_house_about_us.html" data-design-text-token="label-lg" data-i18n="nav_about" class="text-label-lg text-on-surface dark:text-on-secondary hover:text-primary dark:hover:text-accent">About Us</a>
          <a href="sushi_house_contact_us.html" data-design-text-token="label-lg" data-i18n="nav_contact" class="text-label-lg text-on-surface dark:text-on-secondary hover:text-primary dark:hover:text-accent">Contact</a>
        </nav>
        <div class="flex items-center gap-gutter-sm">
          <button type="button" id="lang-toggle" aria-label="Switch language to Arabic" class="h-10 px-3 rounded-full border border-border dark:border-outline/40 bg-surface-container-lowest dark:bg-secondary text-on-surface dark:text-on-secondary hover:bg-surface-container-low dark:hover:bg-on-surface-variant/20 flex items-center justify-center transition-colors duration-state-change">
            <span id="lang-toggle-label" data-design-text-token="label-md" class="text-label-md">عربي</span>
          </button>
          <button type="button" id="theme-toggle" aria-label="Toggle dark mode" class="w-10 h-10 rounded-full border border-border dark:border-outline/40 bg-surface-container-lowest dark:bg-secondary text-on-surface dark:text-on-secondary hover:bg-surface-container-low dark:hover:bg-on-surface-variant/20 flex items-center justify-center transition-colors duration-state-change">
            <span id="theme-toggle-icon" class="material-symbols-outlined text-title-lg" aria-hidden="true">dark_mode</span>
          </button>
          <a href="sushi_house_shopping_cart.html" aria-label="Shopping cart with 3 items" class="relative w-10 h-10 rounded-full border border-border dark:border-outline/40 bg-surface-container-lowest dark:bg-secondary text-on-surface dark:text-on-secondary flex items-center justify-center">
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">shopping_bag</span>
            <span id="header-cart-count" data-design-text-token="label-md" class="absolute -top-1 -right-1 min-w-[20px] h-5 px-1 rounded-full bg-primary text-on-primary text-label-md flex items-center justify-center tabular-nums">3</span>
          </a>
          <a href="sushi_house_my_account.html" class="hidden sm:inline-flex items-center gap-gutter-xs px-gutter-md py-2 rounded border border-border dark:border-outline/40 bg-surface-container-lowest dark:bg-secondary text-on-surface dark:text-on-secondary">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">person</span>
            <span data-design-text-token="label-lg" data-i18n="nav_account" class="text-label-lg">Account</span>
          </a>
        </div>
      </div>
    </header>

    <main class="flex-1 max-w-7xl w-full mx-auto px-gutter-md lg:px-gutter-xl py-gutter-xl">
      <nav aria-label="Breadcrumb" class="mb-gutter-lg flex items-center gap-gutter-xs text-label-md text-on-surface-variant dark:text-secondary-container">
        <a href="sushi_house_menu.html" data-i18n="nav_menu" class="hover:text-primary dark:hover:text-accent">Menu</a>
        <span>/</span>
        <span data-i18n="cat_nigiri">Nigiri</span>
        <span>/</span>
        <span data-i18n="prod_otoro" class="text-on-surface dark:text-on-secondary">Otoro Bluefin Nigiri</span>
      </nav>

      <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl">
        <!-- Gallery -->
        <div class="lg:col-span-6 flex flex-col gap-gutter-md">
          <div class="rounded-xl overflow-hidden border border-border dark:border-outline/30 bg-surface-container-lowest dark:bg-on-secondary-container">
            <img id="main-gallery-img" src="https://lh3.googleusercontent.com/aida/ALJJyrCjeFh2ljvdkaU7jLBgT8ExngHvEd0tzlbUxx4zFU6IwLB4EKw_FIf3tWPTbh84vOinO2Hd5VagspoEVnLgpdxY0URtqXOQAfT6hWmojoSXh0RfFwtDlQ8vd20yGL4suvkLsCfICh_kl68SYmiABlMTgQrOgolhB9YOJ-6k4BLZQu4CA1SScdseMGqFl7IYtKe-x0-6O7ZC9HxCHk8Wk0vyrP2iWQDnHEC46p4nFnr_U37TGDPf" alt="Otoro Bluefin Nigiri" class="w-full aspect-[4/3] object-cover">
          </div>
          <div class="grid grid-cols-3 gap-gutter-md">
            <button type="button" onclick="setGallery(&#39;../../images/nigiri_otoro.jpg&#39;)" class="rounded-lg overflow-hidden border-2 border-primary">
              <img src="https://lh3.googleusercontent.com/aida/ALJJyrCjeFh2ljvdkaU7jLBgT8ExngHvEd0tzlbUxx4zFU6IwLB4EKw_FIf3tWPTbh84vOinO2Hd5VagspoEVnLgpdxY0URtqXOQAfT6hWmojoSXh0RfFwtDlQ8vd20yGL4suvkLsCfICh_kl68SYmiABlMTgQrOgolhB9YOJ-6k4BLZQu4CA1SScdseMGqFl7IYtKe-x0-6O7ZC9HxCHk8Wk0vyrP2iWQDnHEC46p4nFnr_U37TGDPf" alt="Otoro view 1" class="w-full aspect-[4/3] object-cover">
            </button>
            <button type="button" onclick="setGallery(&#39;../../images/hero_omakase.jpg&#39;)" class="rounded-lg overflow-hidden border border-border dark:border-outline/30 hover:border-primary">
              <img src="https://lh3.googleusercontent.com/aida/ALJJyrA076FeLkyFMHPOdowIM64yoStZILFxLs78WH0ucTHqvdS-wAccVxBFbu36AGIfzCHDafQIjNeI1ZyC-l5IhQtlHRne20CC7HaBEkTwtI6fTwOSkR1S62qEeaGXqyQ3yoiCyBl-CbRReGiVWtucUKuKExy-7_qPY5qm_cwIFRPxZuCulPnsxc96-Hm4Yb5bLq8P6iVSJDWAdpVUzfmQdQMkkYw0VRjut1ptGdRPXdIQTZSq2130" alt="Otoro platter view" class="w-full aspect-[4/3] object-cover">
            </button>
            <button type="button" onclick="setGallery(&#39;../../images/sashimi_platter.jpg&#39;)" class="rounded-lg overflow-hidden border border-border dark:border-outline/30 hover:border-primary">
              <img src="https://lh3.googleusercontent.com/aida/ALJJyrD1g4BMz-AmltqSS0_xSAZNvqb7uIGwGUBqsNYUAUwLiEa-u0crVp_1DDpMXu8Sqinb-1MOmK9sAxpCQF81MgaHW96EHVdelDEJPT3F1d-i1AFiE0VGTkZrj5rC9EnZ5Hf5AzmnIDhZNHlwYxyFHCBUtJToQ0i7m2Hj4xMiX6C10SPHXwiCAsFQlPJUCVMcYbmoT8zzOkeNg02jsdaBzG9ZBmXdqC9FOqDV8NSlkk3gfLMvCvvLEkhFSg" alt="Fresh cuts view" class="w-full aspect-[4/3] object-cover">
            </button>
          </div>
        </div>

        <!-- Product Configuration -->
        <div class="lg:col-span-6 flex flex-col gap-gutter-lg">
          <div class="flex flex-col gap-gutter-sm border-b border-border dark:border-outline/30 pb-gutter-lg">
            <div class="flex items-center gap-gutter-sm">
              <span data-design-text-token="label-md" data-i18n="badge_bestseller" class="px-3 py-1 rounded-full bg-accent text-on-accent text-label-md">Bestseller</span>
              <span class="flex items-center gap-gutter-xs text-label-md text-on-surface dark:text-on-secondary">
                <span class="material-symbols-outlined text-accent text-title-md" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">star</span>
                <span class="tabular-nums">4.9</span> <span data-i18n="reviews_count" class="text-on-surface-variant dark:text-secondary-container">(142 reviews)</span>
              </span>
            </div>
            <h1 data-design-text-token="headline-lg" data-i18n="prod_otoro" class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface dark:text-on-secondary">Otoro Bluefin Nigiri</h1>
            <p id="unit-price" data-design-text-token="headline-md" class="font-headline text-headline-md text-primary dark:text-accent tabular-nums">$18.00</p>
            <p data-design-text-token="body-md" data-i18n="prod_full_desc" class="text-body-md text-on-surface-variant dark:text-secondary-container">
              Melt-in-your-mouth prime fatty bluefin tuna belly, gently scored and brushed with house-aged nikiri soy glaze over warm akazu-seasoned Koshihikari rice.
            </p>
          </div>

          <!-- Variants -->
          <div class="flex flex-col gap-gutter-sm">
            <span data-design-text-token="title-sm" data-i18n="portion_size" class="text-title-sm text-on-surface dark:text-on-secondary">Portion Size</span>
            <div class="grid grid-cols-3 gap-gutter-sm">
              <button type="button" onclick="selectVariant(this, 18)" class="variant-btn px-gutter-md py-3 rounded border-2 border-primary bg-primary-container text-on-primary-container text-start">
                <span data-design-text-token="title-sm" data-i18n="var_reg" class="block text-title-sm">Regular (2 pcs)</span>
                <span data-design-text-token="body-sm" class="block text-body-sm tabular-nums">$18.00</span>
              </button>
              <button type="button" onclick="selectVariant(this, 34)" class="variant-btn px-gutter-md py-3 rounded border border-border dark:border-outline/40 bg-surface-container-lowest dark:bg-on-secondary-container text-on-surface dark:text-on-secondary text-start hover:border-primary">
                <span data-design-text-token="title-sm" data-i18n="var_lg" class="block text-title-sm">Large (4 pcs)</span>
                <span data-design-text-token="body-sm" class="block text-body-sm tabular-nums">$34.00</span>
              </button>
              <button type="button" onclick="selectVariant(this, 50)" class="variant-btn px-gutter-md py-3 rounded border border-border dark:border-outline/40 bg-surface-container-lowest dark:bg-on-secondary-container text-on-surface dark:text-on-secondary text-start hover:border-primary">
                <span data-design-text-token="title-sm" data-i18n="var_chef" class="block text-title-sm">Chef (6 pcs)</span>
                <span data-design-text-token="body-sm" class="block text-body-sm tabular-nums">$50.00</span>
              </button>
            </div>
          </div>

          <!-- Add-ons -->
          <div class="flex flex-col gap-gutter-sm">
            <span data-design-text-token="title-sm" data-i18n="extras_title" class="text-title-sm text-on-surface dark:text-on-secondary">Optional Extras</span>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-sm">
              <label class="flex items-center justify-between p-3 rounded border border-border dark:border-outline/40 bg-surface-container-lowest dark:bg-on-secondary-container cursor-pointer">
                <span class="flex items-center gap-gutter-sm">
                  <input type="checkbox" class="addon-chk rounded text-primary focus:ring-primary" data-price="3.5" onchange="recalcPrice()">
                  <span data-design-text-token="body-md" data-i18n="addon_wasabi" class="text-body-md text-on-surface dark:text-on-secondary">Fresh Shizuoka Wasabi</span>
                </span>
                <span data-design-text-token="label-md" class="text-label-md text-on-surface-variant dark:text-secondary-container tabular-nums">+$3.50</span>
              </label>
              <label class="flex items-center justify-between p-3 rounded border border-border dark:border-outline/40 bg-surface-container-lowest dark:bg-on-secondary-container cursor-pointer">
                <span class="flex items-center gap-gutter-sm">
                  <input type="checkbox" class="addon-chk rounded text-primary focus:ring-primary" data-price="4.0" onchange="recalcPrice()">
                  <span data-design-text-token="body-md" data-i18n="addon_soy" class="text-body-md text-on-surface dark:text-on-secondary">Extra Aged Nikiri Soy</span>
                </span>
                <span data-design-text-token="label-md" class="text-label-md text-on-surface-variant dark:text-secondary-container tabular-nums">+$4.00</span>
              </label>
            </div>
          </div>

          <!-- Quantity + Add to Cart -->
          <div class="flex flex-wrap items-center gap-gutter-md pt-gutter-sm">
            <div class="inline-flex items-center rounded border border-border dark:border-outline/40 bg-surface-container-lowest dark:bg-on-secondary-container">
              <button type="button" onclick="stepQty(-1)" aria-label="Decrease quantity" class="w-11 h-11 flex items-center justify-center text-on-surface dark:text-on-secondary hover:bg-surface-container-low dark:hover:bg-secondary">−</button>
              <span id="qty-val" data-design-text-token="title-md" class="w-10 text-center text-title-md tabular-nums">1</span>
              <button type="button" onclick="stepQty(1)" aria-label="Increase quantity" class="w-11 h-11 flex items-center justify-center text-on-surface dark:text-on-secondary hover:bg-surface-container-low dark:hover:bg-secondary">+</button>
            </div>
            <button type="button" onclick="addDetailToCart()" class="flex-1 inline-flex items-center justify-center gap-gutter-sm bg-primary text-on-primary px-gutter-lg py-3 rounded hover:opacity-90">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">shopping_bag</span>
              <span id="add-btn-label" data-design-text-token="label-lg" class="text-label-lg tabular-nums">Add to Cart · $18.00</span>
            </button>
          </div>

          <!-- Ingredients, Allergens, Dietary -->
          <div class="bg-surface-container-lowest dark:bg-on-secondary-container rounded-xl border border-border dark:border-outline/30 p-gutter-lg grid grid-cols-1 sm:grid-cols-3 gap-gutter-md">
            <div>
              <h2 data-design-text-token="title-sm" data-i18n="ing_title" class="text-title-sm text-on-surface dark:text-on-secondary mb-1">Ingredients</h2>
              <p data-design-text-token="body-sm" data-i18n="ing_desc" class="text-body-sm text-on-surface-variant dark:text-secondary-container">Bluefin tuna belly, Koshihikari rice, akazu vinegar, nikiri soy.</p>
            </div>
            <div>
              <h2 data-design-text-token="title-sm" data-i18n="all_title" class="text-title-sm text-on-surface dark:text-on-secondary mb-1">Allergens</h2>
              <p data-design-text-token="body-sm" data-i18n="all_desc" class="text-body-sm text-on-surface-variant dark:text-secondary-container">Fish (Bluefin Tuna), Soy, Wheat (in aged soy).</p>
            </div>
            <div>
              <h2 data-design-text-token="title-sm" data-i18n="diet_title" class="text-title-sm text-on-surface dark:text-on-secondary mb-1">Dietary Info</h2>
              <p data-design-text-token="body-sm" data-i18n="diet_desc" class="text-body-sm text-on-surface-variant dark:text-secondary-container">Dairy-free · Tamari gluten-free option on request.</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Customer Reviews & Related Products -->
      <section class="mt-section-md pt-section-md border-t border-border dark:border-outline/30 grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl">
        <div class="lg:col-span-5 flex flex-col gap-gutter-md">
          <h2 data-design-text-token="headline-md" data-i18n="guest_reviews" class="font-headline text-headline-md text-on-surface dark:text-on-secondary">Guest Reviews</h2>
          <div class="bg-surface-container-lowest dark:bg-on-secondary-container rounded-xl border border-border dark:border-outline/30 p-gutter-lg flex flex-col gap-gutter-sm">
            <div class="flex items-center justify-between">
              <span data-design-text-token="title-sm" class="text-title-sm text-on-surface dark:text-on-secondary">Kenji S.</span>
              <span data-design-text-token="body-sm" data-i18n="rev_time" class="text-body-sm text-on-surface-variant dark:text-secondary-container">2 days ago</span>
            </div>
            <p data-design-text-token="body-md" data-i18n="rev_quote" class="text-body-md text-on-surface-variant dark:text-secondary-container">“Rich marbling and warm rice temperature—rare to see this quality outside of an omakase counter.”</p>
          </div>
        </div>
        <div class="lg:col-span-7 flex flex-col gap-gutter-md">
          <h2 data-design-text-token="headline-md" data-i18n="pairs_with" class="font-headline text-headline-md text-on-surface dark:text-on-secondary">Pairs Well With</h2>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
            <a href="sushi_house_product_details.html" class="bg-surface-container-lowest dark:bg-on-secondary-container rounded-xl border border-border dark:border-outline/30 p-gutter-md flex items-center gap-gutter-md hover:border-primary">
              <img src="https://lh3.googleusercontent.com/aida/ALJJyrD1g4BMz-AmltqSS0_xSAZNvqb7uIGwGUBqsNYUAUwLiEa-u0crVp_1DDpMXu8Sqinb-1MOmK9sAxpCQF81MgaHW96EHVdelDEJPT3F1d-i1AFiE0VGTkZrj5rC9EnZ5Hf5AzmnIDhZNHlwYxyFHCBUtJToQ0i7m2Hj4xMiX6C10SPHXwiCAsFQlPJUCVMcYbmoT8zzOkeNg02jsdaBzG9ZBmXdqC9FOqDV8NSlkk3gfLMvCvvLEkhFSg" alt="Imperial Sashimi Trio" class="w-20 h-20 rounded-lg object-cover shrink-0">
              <div>
                <h3 data-design-text-token="title-sm" data-i18n="prod_sashimi" class="text-title-sm text-on-surface dark:text-on-secondary">Imperial Sashimi Trio</h3>
                <p data-design-text-token="label-lg" class="text-label-lg text-primary dark:text-accent tabular-nums">$34.00</p>
              </div>
            </a>
            <a href="sushi_house_product_details.html" class="bg-surface-container-lowest dark:bg-on-secondary-container rounded-xl border border-border dark:border-outline/30 p-gutter-md flex items-center gap-gutter-md hover:border-primary">
              <img src="https://lh3.googleusercontent.com/aida/ALJJyrA4llyZYpTOMppOXR-X7YWHGbu69ah5oevMx3eNcx0gI208q_k79LE3N_Wk_OQcUUYuqsE0bHjIB-WoTfbs4QKKSzywi1lACY5_7RSctZWsQRlcKrHeFB3iWYBMtG6t6-aaCmwy24gjZa2YcYKBpvw5KTiXZbCerBAvW7FFnqX4ZRfKDsXGCTIJw8J38OZUZPGNsxn39ANHxmxjluVUmAAB88RoIbaMh56nbzXVgN8-DHEyeLDljjQBx9k" alt="Kyoto Dragon Roll" class="w-20 h-20 rounded-lg object-cover shrink-0">
              <div>
                <h3 data-design-text-token="title-sm" data-i18n="prod_dragon" class="text-title-sm text-on-surface dark:text-on-secondary">Kyoto Dragon Roll</h3>
                <p data-design-text-token="label-lg" class="text-label-lg text-primary dark:text-accent tabular-nums">$22.00</p>
              </div>
            </a>
          </div>
        </div>
      </section>
    </main>
  </div>

  <script>
    var i18n = {
      en: {
        brand: 'Sushi House', nav_home: 'Home', nav_menu: 'Menu', nav_about: 'About Us', nav_contact: 'Contact', nav_account: 'Account',
        cat_nigiri: 'Nigiri', prod_otoro: 'Otoro Bluefin Nigiri', badge_bestseller: 'Bestseller', reviews_count: '(142 reviews)',
        prod_full_desc: 'Melt-in-your-mouth prime fatty bluefin tuna belly, gently scored and brushed with house-aged nikiri soy glaze over warm akazu-seasoned Koshihikari rice.',
        portion_size: 'Portion Size', var_reg: 'Regular (2 pcs)', var_lg: 'Large (4 pcs)', var_chef: 'Chef (6 pcs)',
        extras_title: 'Optional Extras', addon_wasabi: 'Fresh Shizuoka Wasabi', addon_soy: 'Extra Aged Nikiri Soy',
        ing_title: 'Ingredients', ing_desc: 'Bluefin tuna belly, Koshihikari rice, akazu vinegar, nikiri soy.',
        all_title: 'Allergens', all_desc: 'Fish (Bluefin Tuna), Soy, Wheat (in aged soy).',
        diet_title: 'Dietary Info', diet_desc: 'Dairy-free · Tamari gluten-free option on request.',
        guest_reviews: 'Guest Reviews', rev_time: '2 days ago',
        rev_quote: '“Rich marbling and warm rice temperature—rare to see this quality outside of an omakase counter.”',
        pairs_with: 'Pairs Well With', prod_sashimi: 'Imperial Sashimi Trio', prod_dragon: 'Kyoto Dragon Roll',
        add_prefix: 'Add to Cart · $'
      },
      ar: {
        brand: 'سوشي هاوس', nav_home: 'الرئيسية', nav_menu: 'القائمة', nav_about: 'من نحن', nav_contact: 'تواصل معنا', nav_account: 'حسابي',
        cat_nigiri: 'نيغيري', prod_otoro: 'نيغيري تونة أوتورو', badge_bestseller: 'الأكثر مبيعاً', reviews_count: '(142 تقييم)',
        prod_full_desc: 'بطن تونة زرقاء فاخرة تذوب في الفم، مشرّحة بعناية ومدهونة بصلصة نيكيري المعتّقة فوق أرز كوشيهيكاري الدافئ المتبّل بخل الأكاوزو.',
        portion_size: 'حجم الحصة', var_reg: 'عادي (قطعتان)', var_lg: 'كبير (4 قطع)', var_chef: 'حصة الشيف (6 قطع)',
        extras_title: 'إضافات اختيارية', addon_wasabi: 'واسبي شيزوكا طازج', addon_soy: 'صلصة نيكيري إضافية',
        ing_title: 'المكونات', ing_desc: 'بطن تونة زرقاء، أرز كوشيهيكاري، خل أكازو، صلصة نيكيري.',
        all_title: 'مسببات الحساسية', all_desc: 'أسماك (تونة زرقاء)، صويا، قمح (في صلصة الصويا المعتّقة).',
        diet_title: 'معلومات غذائية', diet_desc: 'خالي من الألبان · يتوفر خيار تاماري خالي من الغلوتين عند الطلب.',
        guest_reviews: 'تقييمات الضيوف', rev_time: 'منذ يومين',
        rev_quote: '«توزيع دهون رائع وحرارة أرز مثالية—نادراً ما تجد هذه الجودة خارج طاولة الأوماكاسي.»',
        pairs_with: 'يُقدّم غالباً مع', prod_sashimi: 'ثلاثي الساشيمي الفاخر', prod_dragon: 'لفائف كيوتو دراغون',
        add_prefix: 'أضف إلى السلة · $'
      }
    };
    var currentLang = 'en';
    var basePrice = 18;
    var qty = 1;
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
      recalcPrice();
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
    function setGallery(src) { document.getElementById('main-gallery-img').src = src; }
    function selectVariant(btn, price) {
      basePrice = price;
      document.querySelectorAll('.variant-btn').forEach(function (b) {
        b.className = 'variant-btn px-gutter-md py-3 rounded border border-border dark:border-outline/40 bg-surface-container-lowest dark:bg-on-secondary-container text-on-surface dark:text-on-secondary text-start hover:border-primary';
      });
      btn.className = 'variant-btn px-gutter-md py-3 rounded border-2 border-primary bg-primary-container text-on-primary-container text-start';
      recalcPrice();
    }
    function stepQty(delta) {
      qty = Math.max(1, qty + delta);
      document.getElementById('qty-val').textContent = String(qty);
      recalcPrice();
    }
    function recalcPrice() {
      var addons = 0;
      document.querySelectorAll('.addon-chk:checked').forEach(function (c) { addons += parseFloat(c.getAttribute('data-price')); });
      var total = (basePrice + addons) * qty;
      document.getElementById('unit-price').textContent = '$' + (basePrice + addons).toFixed(2);
      document.getElementById('add-btn-label').textContent = i18n[currentLang].add_prefix + total.toFixed(2);
    }
    function addDetailToCart() {
      var badge = document.getElementById('header-cart-count');
      badge.textContent = String(parseInt(badge.textContent || '3', 10) + qty);
    }
  </script>


</body></html>