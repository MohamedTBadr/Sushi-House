<!DOCTYPE html><html lang="en"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Shopping Cart — Sushi House</title>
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
          <a href="{{ url('/') }}" data-design-text-token="label-lg" data-i18n="nav_home" class="text-label-lg text-on-surface dark:text-on-secondary hover:text-primary dark:hover:text-accent">Home</a>
          <a href="{{ route('products.index') }}" data-design-text-token="label-lg" data-i18n="nav_menu" class="text-label-lg text-on-surface dark:text-on-secondary hover:text-primary dark:hover:text-accent">Menu</a>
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
          <a href="{{ route('carts.index') }}" aria-label="Shopping cart" class="relative w-10 h-10 rounded-full border-2 border-primary bg-primary-container text-on-primary-container flex items-center justify-center">
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">shopping_bag</span>
          </a>
          <a href="{{ route('orders.index') }}" class="hidden sm:inline-flex items-center gap-gutter-xs px-gutter-md py-2 rounded border border-border dark:border-outline/40 bg-surface-container-lowest dark:bg-secondary text-on-surface dark:text-on-secondary">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">person</span>
            <span data-design-text-token="label-lg" data-i18n="nav_account" class="text-label-lg">Account</span>
          </a>
        </div>
      </div>
    </header>

    <main class="flex-1 max-w-7xl w-full mx-auto px-gutter-md lg:px-gutter-xl py-gutter-xl">
      <div class="flex flex-wrap items-center justify-between gap-gutter-md mb-gutter-xl">
        <div>
          <h1 data-design-text-token="headline-lg" data-i18n="cart_title" class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface dark:text-on-secondary">Your Order Bag</h1>
          <p data-design-text-token="body-md" data-i18n="cart_sub" class="text-body-md text-on-surface-variant dark:text-secondary-container">Review your sushi selections, variants, and add-ons before checkout.</p>
        </div>
        <button type="button" onclick="toggleEmptyCart()" data-i18n="preview_empty" class="px-gutter-md py-2 rounded border border-border dark:border-outline/40 bg-surface-container-lowest dark:bg-on-secondary-container text-label-md text-on-surface-variant dark:text-secondary-container hover:text-on-surface dark:hover:text-on-secondary">Preview Empty State</button>
      </div>

      <!-- Populated Cart -->
      <div id="cart-filled" class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
        <div class="lg:col-span-8 flex flex-col gap-gutter-md">
          <article class="bg-surface-container-lowest dark:bg-on-secondary-container rounded-xl border border-border dark:border-outline/30 p-gutter-lg flex flex-col sm:flex-row items-start sm:items-center justify-between gap-gutter-md">
            <div class="flex items-center gap-gutter-md">
              <img src="https://lh3.googleusercontent.com/aida/ALJJyrCjeFh2ljvdkaU7jLBgT8ExngHvEd0tzlbUxx4zFU6IwLB4EKw_FIf3tWPTbh84vOinO2Hd5VagspoEVnLgpdxY0URtqXOQAfT6hWmojoSXh0RfFwtDlQ8vd20yGL4suvkLsCfICh_kl68SYmiABlMTgQrOgolhB9YOJ-6k4BLZQu4CA1SScdseMGqFl7IYtKe-x0-6O7ZC9HxCHk8Wk0vyrP2iWQDnHEC46p4nFnr_U37TGDPf" alt="Otoro Bluefin Nigiri" class="w-24 h-20 rounded-lg object-cover shrink-0">
              <div>
                <h2 data-design-text-token="title-md" data-i18n="prod_otoro" class="text-title-md text-on-surface dark:text-on-secondary">Otoro Bluefin Nigiri</h2>
                <p data-design-text-token="body-sm" data-i18n="item1_var" class="text-body-sm text-on-surface-variant dark:text-secondary-container">Variant: Regular (2 pcs) · Add-on: Fresh Shizuoka Wasabi</p>
                <p data-design-text-token="label-lg" class="text-label-lg text-primary dark:text-accent tabular-nums mt-1">$21.50 each</p>
              </div>
            </div>
            <div class="flex items-center gap-gutter-md self-end sm:self-center">
              <div class="inline-flex items-center rounded border border-border dark:border-outline/40 bg-surface dark:bg-secondary">
                <button type="button" aria-label="Decrease quantity" class="w-9 h-9 flex items-center justify-center">−</button>
                <span data-design-text-token="label-lg" class="w-8 text-center text-label-lg tabular-nums">2</span>
                <button type="button" aria-label="Increase quantity" class="w-9 h-9 flex items-center justify-center">+</button>
              </div>
              <button type="button" aria-label="Remove item" class="text-on-surface-variant dark:text-secondary-container hover:text-error">
                <span class="material-symbols-outlined" aria-hidden="true">delete</span>
              </button>
            </div>
          </article>

          <article class="bg-surface-container-lowest dark:bg-on-secondary-container rounded-xl border border-border dark:border-outline/30 p-gutter-lg flex flex-col sm:flex-row items-start sm:items-center justify-between gap-gutter-md">
            <div class="flex items-center gap-gutter-md">
              <img src="https://lh3.googleusercontent.com/aida/ALJJyrA4llyZYpTOMppOXR-X7YWHGbu69ah5oevMx3eNcx0gI208q_k79LE3N_Wk_OQcUUYuqsE0bHjIB-WoTfbs4QKKSzywi1lACY5_7RSctZWsQRlcKrHeFB3iWYBMtG6t6-aaCmwy24gjZa2YcYKBpvw5KTiXZbCerBAvW7FFnqX4ZRfKDsXGCTIJw8J38OZUZPGNsxn39ANHxmxjluVUmAAB88RoIbaMh56nbzXVgN8-DHEyeLDljjQBx9k" alt="Kyoto Dragon Roll" class="w-24 h-20 rounded-lg object-cover shrink-0">
              <div>
                <h2 data-design-text-token="title-md" data-i18n="prod_dragon" class="text-title-md text-on-surface dark:text-on-secondary">Kyoto Dragon Roll</h2>
                <p data-design-text-token="body-sm" data-i18n="item2_var" class="text-body-sm text-on-surface-variant dark:text-secondary-container">Variant: 8 pcs · Add-on: Extra Unagi Tare</p>
                <p data-design-text-token="label-lg" class="text-label-lg text-primary dark:text-accent tabular-nums mt-1">$22.00 each</p>
              </div>
            </div>
            <div class="flex items-center gap-gutter-md self-end sm:self-center">
              <div class="inline-flex items-center rounded border border-border dark:border-outline/40 bg-surface dark:bg-secondary">
                <button type="button" aria-label="Decrease quantity" class="w-9 h-9 flex items-center justify-center">−</button>
                <span data-design-text-token="label-lg" class="w-8 text-center text-label-lg tabular-nums">1</span>
                <button type="button" aria-label="Increase quantity" class="w-9 h-9 flex items-center justify-center">+</button>
              </div>
              <button type="button" aria-label="Remove item" class="text-on-surface-variant dark:text-secondary-container hover:text-error">
                <span class="material-symbols-outlined" aria-hidden="true">delete</span>
              </button>
            </div>
          </article>
        </div>

        <!-- Order Summary -->
        <aside class="lg:col-span-4 bg-surface-container-lowest dark:bg-on-secondary-container rounded-xl border border-border dark:border-outline/30 p-gutter-lg flex flex-col gap-gutter-md">
          <h2 data-design-text-token="headline-sm" data-i18n="order_summary" class="font-headline text-headline-sm text-on-surface dark:text-on-secondary">Order Summary</h2>
          <form onsubmit="event.preventDefault(); applyCoupon();" class="flex gap-gutter-sm">
            <input id="coupon-input" type="text" placeholder="Coupon code (OMAKASE15)" class="min-w-0 flex-1 rounded border border-border dark:border-outline/40 bg-surface dark:bg-secondary px-3 py-2 text-body-md text-on-surface dark:text-on-secondary placeholder:text-on-surface-variant dark:placeholder:text-secondary-container">
            <button type="submit" data-i18n="apply_btn" class="shrink-0 px-gutter-md py-2 rounded bg-secondary dark:bg-primary text-on-secondary dark:text-on-primary text-label-md">Apply</button>
          </form>
          <div class="flex flex-col gap-gutter-sm border-t border-border dark:border-outline/30 pt-gutter-md">
            <div class="flex justify-between text-body-md"><span data-i18n="subtotal" class="text-on-surface-variant dark:text-secondary-container">Subtotal</span><span class="tabular-nums">$65.00</span></div>
            <div class="flex justify-between text-body-md"><span data-i18n="delivery_fee" class="text-on-surface-variant dark:text-secondary-container">Chilled Delivery Fee</span><span class="tabular-nums">$4.50</span></div>
            <div class="flex justify-between text-body-md text-success"><span data-i18n="discount">Discount (OMAKASE15)</span><span id="discount-val" class="tabular-nums">−$9.75</span></div>
            <div class="flex justify-between text-title-lg font-headline border-t border-border dark:border-outline/30 pt-gutter-sm"><span data-i18n="total">Total</span><span id="total-val" class="text-primary dark:text-accent tabular-nums">$59.75</span></div>
          </div>
          <a href="{{ route('orders.create') }}" class="w-full inline-flex items-center justify-center gap-gutter-sm bg-primary text-on-primary px-gutter-lg py-3 rounded hover:opacity-90">
            <span data-design-text-token="label-lg" data-i18n="proceed_checkout" class="text-label-lg">Proceed to Checkout</span>
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
          </a>
          <a href="{{ route('products.index') }}" class="w-full inline-flex items-center justify-center bg-surface-container-lowest dark:bg-secondary text-on-surface dark:text-on-secondary border border-border dark:border-outline/40 px-gutter-lg py-3 rounded hover:bg-surface-container-low dark:hover:bg-on-surface-variant/20">
            <span data-design-text-token="label-lg" data-i18n="continue_shop" class="text-label-lg">Continue Shopping</span>
          </a>
        </aside>
      </div>

      <!-- Empty Cart State -->
      <div id="cart-empty" hidden class="bg-surface-container-lowest dark:bg-on-secondary-container rounded-xl border border-border dark:border-outline/30 p-section-md text-center flex flex-col items-center gap-gutter-md max-w-lg mx-auto">
        <span class="w-16 h-16 rounded-full bg-surface-container-low dark:bg-secondary text-on-surface-variant dark:text-secondary-container flex items-center justify-center">
          <span class="material-symbols-outlined text-headline-lg" aria-hidden="true">shopping_bag</span>
        </span>
        <h2 data-design-text-token="headline-md" data-i18n="empty_title" class="font-headline text-headline-md text-on-surface dark:text-on-secondary">Your Order Bag is Empty</h2>
        <p data-design-text-token="body-md" data-i18n="empty_desc" class="text-body-md text-on-surface-variant dark:text-secondary-container">Explore our daily nigiri, sashimi, and chef tasting boxes to begin your order.</p>
        <a href="{{ route('products.index') }}" class="inline-flex items-center gap-gutter-sm bg-primary text-on-primary px-gutter-lg py-3 rounded">
          <span data-design-text-token="label-lg" data-i18n="explore_menu" class="text-label-lg">Explore Menu</span>
        </a>
      </div>
    </main>
  </div>
  <script>
    var i18n = {
      en: {
        brand: 'Sushi House', nav_home: 'Home', nav_menu: 'Menu', nav_about: 'About Us', nav_contact: 'Contact', nav_account: 'Account',
        cart_title: 'Your Order Bag', cart_sub: 'Review your sushi selections, variants, and add-ons before checkout.', preview_empty: 'Preview Empty State',
        prod_otoro: 'Otoro Bluefin Nigiri', item1_var: 'Variant: Regular (2 pcs) · Add-on: Fresh Shizuoka Wasabi',
        prod_dragon: 'Kyoto Dragon Roll', item2_var: 'Variant: 8 pcs · Add-on: Extra Unagi Tare',
        order_summary: 'Order Summary', apply_btn: 'Apply', subtotal: 'Subtotal', delivery_fee: 'Chilled Delivery Fee',
        discount: 'Discount (OMAKASE15)', total: 'Total', proceed_checkout: 'Proceed to Checkout', continue_shop: 'Continue Shopping',
        empty_title: 'Your Order Bag is Empty', empty_desc: 'Explore our daily nigiri, sashimi, and chef tasting boxes to begin your order.', explore_menu: 'Explore Menu'
      },
      ar: {
        brand: 'سوشي هاوس', nav_home: 'الرئيسية', nav_menu: 'القائمة', nav_about: 'من نحن', nav_contact: 'تواصل معنا', nav_account: 'حسابي',
        cart_title: 'حقيبة الطلبات', cart_sub: 'راجع اختياراتك من السوشي والأحجام والإضافات قبل إتمام الطلب.', preview_empty: 'معاينة السلة الفارغة',
        prod_otoro: 'نيغيري تونة أوتورو', item1_var: 'الحجم: عادي (قطعتان) · إضافة: واسبي شيزوكا طازج',
        prod_dragon: 'لفائف كيوتو دراغون', item2_var: 'الحجم: 8 قطع · إضافة: صلصة أوناغي إضافية',
        order_summary: 'ملخص الطلب', apply_btn: 'تطبيق', subtotal: 'المجموع الفرعي', delivery_fee: 'رسوم التوصيل المبرّد',
        discount: 'الخصم (OMAKASE15)', total: 'الإجمالي', proceed_checkout: 'متابعة الدفع', continue_shop: 'مواصلة التسوق',
        empty_title: 'حقيبة الطلبات فارغة', empty_desc: 'استكشف النيغيري والساشيمي وصناديق التذوق اليومية لبدء طلبك.', explore_menu: 'تصفح القائمة'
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
    function toggleEmptyCart() {
      var filled = document.getElementById('cart-filled');
      var empty = document.getElementById('cart-empty');
      filled.hidden = !filled.hidden;
      empty.hidden = !empty.hidden;
    }
    function applyCoupon() {
      document.getElementById('discount-val').textContent = '−$9.75';
      document.getElementById('total-val').textContent = '$59.75';
    }
  </script>


</body></html>