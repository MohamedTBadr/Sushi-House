<!DOCTYPE html><html lang="en"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Menu — Sushi House</title>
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
          <a href="{{ url('/') }}" data-design-text-token="label-lg" data-i18n="nav_home" class="text-label-lg text-on-surface dark:text-on-secondary hover:text-primary dark:hover:text-accent transition-colors duration-state-change">Home</a>
          <a href="{{ route('products.index') }}" data-design-text-token="label-lg" data-i18n="nav_menu" class="text-label-lg text-primary dark:text-accent border-b-2 border-primary dark:border-accent py-1">Menu</a>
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
        <a href="{{ url('/') }}" data-design-text-token="label-lg" data-i18n="nav_home" class="text-label-lg text-on-surface dark:text-on-secondary py-2">Home</a>
        <a href="{{ route('products.index') }}" data-design-text-token="label-lg" data-i18n="nav_menu" class="text-label-lg text-primary dark:text-accent py-2">Menu</a>
        <a href="sushi_house_about_us.html" data-design-text-token="label-lg" data-i18n="nav_about" class="text-label-lg text-on-surface dark:text-on-secondary py-2">About Us</a>
        <a href="sushi_house_contact_us.html" data-design-text-token="label-lg" data-i18n="nav_contact" class="text-label-lg text-on-surface dark:text-on-secondary py-2">Contact</a>
        <a href="{{ route('orders.index') }}" data-design-text-token="label-lg" data-i18n="nav_account" class="text-label-lg text-on-surface dark:text-on-secondary py-2 border-t border-border dark:border-outline/30">Account</a>
      </div>
    </header>

    <main class="flex-1 max-w-7xl w-full mx-auto px-gutter-md lg:px-gutter-xl py-gutter-xl">
      <div class="flex flex-col gap-gutter-sm mb-gutter-xl">
        <h1 data-design-text-token="headline-lg" data-i18n="menu_title" class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface dark:text-on-secondary">Sushi Menu</h1>
        <p data-design-text-token="body-md" data-i18n="menu_sub" class="text-body-md text-on-surface-variant dark:text-secondary-container">Handcrafted nigiri, sashimi, maki, and curated tasting sets prepared fresh to order.</p>
      </div>

      <!-- Search, Price Filter & Sort Bar -->
      <!-- Search & Filter Bar -->
      <form method="GET" action="{{ route('products.index') }}" class="bg-surface-container-lowest dark:bg-on-secondary-container rounded-xl border border-border dark:border-outline/30 p-gutter-md mb-gutter-lg grid grid-cols-1 md:grid-cols-12 gap-gutter-md items-center">
        <div class="md:col-span-6 relative flex items-center">
          <span aria-hidden="true" class="material-symbols-outlined absolute left-3 text-on-surface-variant dark:text-secondary-container text-title-lg pointer-events-none">search</span>
          <input id="menu-search" name="search" type="search" value="{{ request('search') }}" placeholder="Search salmon, otoro, dragon roll..." class="w-full rounded border border-border dark:border-outline/40 bg-surface dark:bg-secondary pl-10 pr-gutter-md py-2.5 text-body-md text-on-surface dark:text-on-secondary placeholder:text-on-surface-variant dark:placeholder:text-secondary-container focus:border-primary focus:ring-1 focus:ring-primary">
        </div>
        <div class="md:col-span-4 flex items-center gap-gutter-sm">
          <label for="category-filter" class="text-label-md text-on-surface-variant dark:text-secondary-container shrink-0">Category:</label>
          <select id="category-filter" name="category" class="w-full rounded border border-border dark:border-outline/40 bg-surface dark:bg-secondary px-gutter-md py-2.5 text-body-md text-on-surface dark:text-on-secondary focus:border-primary focus:ring-1 focus:ring-primary">
            <option value="">All Categories</option>
            @foreach ($categories as $cat)
              <option value="{{ $cat->id }}" @selected(request('category') === $cat->id)>{{ $cat->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="md:col-span-2 flex items-center gap-gutter-sm">
          <button type="submit" class="w-full bg-primary text-on-primary px-gutter-md py-2.5 rounded text-label-lg hover:opacity-90">Filter</button>
        </div>
      </form>

      <!-- Category Pills -->
      <div class="flex flex-wrap items-center gap-gutter-sm mb-gutter-xl" role="tablist" aria-label="Sushi categories">
        <a href="{{ route('products.index') }}" class="px-4 py-2 rounded-full {{ !request('category') ? 'bg-primary text-on-primary' : 'bg-surface-container-lowest dark:bg-on-secondary-container border border-border dark:border-outline/40 text-on-surface dark:text-on-secondary hover:border-primary' }} text-label-lg transition-colors duration-state-change">All Sushi</a>
        @foreach ($categories as $cat)
          <a href="{{ route('products.index', array_merge(request()->except('page'), ['category' => $cat->id])) }}" class="px-4 py-2 rounded-full {{ request('category') === $cat->id ? 'bg-primary text-on-primary' : 'bg-surface-container-lowest dark:bg-on-secondary-container border border-border dark:border-outline/40 text-on-surface dark:text-on-secondary hover:border-primary' }} text-label-lg transition-colors duration-state-change">{{ $cat->name }}</a>
        @endforeach
      </div>

      <!-- Product Grid -->
      <div id="product-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
        @forelse ($products as $product)
          <article class="product-card bg-surface-container-lowest dark:bg-on-secondary-container rounded-xl border border-border dark:border-outline/30 overflow-hidden shadow-sm flex flex-col justify-between h-full">
            <a href="{{ route('products.show', $product->id) }}" class="relative block aspect-[4/3] overflow-hidden bg-surface-container">
              @if ($product->image)
                <img src="{{ $product->image }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
              @endif
              @if ($product->is_featured)
                <span class="absolute top-3 left-3 bg-accent text-on-accent px-3 py-1 rounded-full text-label-md">Featured</span>
              @endif
            </a>
            <div class="p-gutter-lg flex flex-col gap-gutter-sm flex-1">
              <div class="flex items-start justify-between gap-gutter-sm">
                <a href="{{ route('products.show', $product->id) }}" class="text-title-md text-on-surface dark:text-on-secondary hover:text-primary">{{ $product->name }}</a>
                <span class="text-title-md text-primary tabular-nums shrink-0">{{ number_format($product->price, 2) }} EGP</span>
              </div>
              @if ($product->category)
                <span class="text-label-sm text-on-surface-variant dark:text-secondary-container">{{ $product->category->name }}</span>
              @endif
              <p class="text-body-sm text-on-surface-variant dark:text-secondary-container">{{ $product->description }}</p>
              <form method="POST" action="{{ route('carts.store') }}" class="mt-auto">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <input type="hidden" name="quantity" value="1">
                <button type="submit" @disabled(!$product->is_available) class="w-full inline-flex items-center justify-center gap-gutter-sm bg-primary text-on-primary px-gutter-md py-2.5 rounded hover:opacity-90 disabled:opacity-50">
                  <span class="material-symbols-outlined text-title-md" aria-hidden="true">add_shopping_cart</span>
                  <span class="text-label-lg">{{ $product->is_available ? 'Add to Cart' : 'Unavailable' }}</span>
                </button>
              </form>
            </div>
          </article>
        @empty
          <div class="col-span-full text-center py-12 text-on-surface-variant dark:text-secondary-container">
            No products found.
          </div>
        @endforelse
      </div>

      <!-- Pagination -->
      <div class="mt-gutter-xl border-t border-border dark:border-outline/30 pt-gutter-lg">
        {{ $products->links() }}
      </div>
    </main>

    <!-- Footer -->
    <footer class="bg-secondary dark:bg-on-secondary-container text-on-secondary border-t border-border dark:border-outline/30 mt-section-md">
      <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-xl py-gutter-xl flex flex-wrap items-center justify-between gap-gutter-md">
        <span data-design-text-token="headline-sm" data-i18n="brand" class="font-headline text-headline-sm">Sushi House</span>
        <p data-design-text-token="body-sm" data-i18n="footer_hours" class="text-body-sm text-secondary-container">418 Hinoki Lane · Open Tue–Sun 11:30 AM – 10:30 PM</p>
      </div>
    </footer>
  </div>

  <script>
    var i18n = {
      en: {
        brand: 'Sushi House', nav_home: 'Home', nav_menu: 'Menu', nav_about: 'About Us', nav_contact: 'Contact', nav_account: 'Account',
        menu_title: 'Sushi Menu', menu_sub: 'Handcrafted nigiri, sashimi, maki, and curated tasting sets prepared fresh to order.',
        label_price: 'Price:', price_all: 'All Prices', price_under20: 'Under $20', price_20to40: '$20 – $40', price_over40: '$40+',
        label_sort: 'Sort:', sort_pop: 'Popularity', sort_asc: 'Price: Low to High', sort_desc: 'Price: High to Low', sort_new: 'Newest',
        cat_all: 'All Sushi', cat_nigiri: 'Nigiri', cat_sashimi: 'Sashimi', cat_maki: 'Maki Rolls', cat_uramaki: 'Uramaki', cat_special: 'Special Rolls', cat_sets: 'Sushi Sets', cat_combos: 'Combos',
        badge_bestseller: 'Bestseller', badge_signature: 'Signature', stock_in: 'In Stock', stock_low: 'Low Stock', add_to_cart: 'Add to Cart',
        prod_otoro: 'Otoro Bluefin Nigiri', prod_otoro_desc: '2 pcs · Prime fatty bluefin belly brushed with nikiri soy glaze.',
        prod_sashimi: 'Imperial Sashimi Trio', prod_sashimi_desc: '9 pcs · Wild salmon, yellowtail hamachi, and Hokkaido scallop.',
        prod_dragon: 'Kyoto Dragon Roll', prod_dragon_desc: '8 pcs · Crispy prawn tempura, sliced avocado, and roasted unagi tare.',
        prod_salmon: 'Salmon Avocado Uramaki', prod_salmon_desc: '8 pcs · Wild Scottish salmon, avocado, cucumber, and orange tobiko.',
        prod_omakase: "Chef's Omakase Box", prod_omakase_desc: '16 pcs · Curated nigiri, sashimi, and seasonal uni tasting box.',
        prod_combo: 'Tokyo Evening Combo', prod_combo_desc: '14 pcs · Dragon roll, 6 pcs salmon nigiri, and miso soup.',
        pagination_info: 'Showing 1–6 of 28 dishes', prev: 'Previous', next: 'Next',
        footer_hours: '418 Hinoki Lane · Open Tue–Sun 11:30 AM – 10:30 PM'
      },
      ar: {
        brand: 'سوشي هاوس', nav_home: 'الرئيسية', nav_menu: 'القائمة', nav_about: 'من نحن', nav_contact: 'تواصل معنا', nav_account: 'حسابي',
        menu_title: 'قائمة السوشي', menu_sub: 'نيغيري وساشيمي وماكي وتشكيلات تذوق محضّرة يدوياً عند الطلب.',
        label_price: 'السعر:', price_all: 'جميع الأسعار', price_under20: 'أقل من 20$', price_20to40: '20$ – 40$', price_over40: '40$ فأكثر',
        label_sort: 'الترتيب:', sort_pop: 'الأكثر طلباً', sort_asc: 'السعر: من الأقل للأعلى', sort_desc: 'السعر: من الأعلى للأقل', sort_new: 'الأحدث',
        cat_all: 'كل السوشي', cat_nigiri: 'نيغيري', cat_sashimi: 'ساشيمي', cat_maki: 'لفائف ماكي', cat_uramaki: 'أوراماكي', cat_special: 'لفائف خاصة', cat_sets: 'تشكيلات السوشي', cat_combos: 'كومبو',
        badge_bestseller: 'الأكثر مبيعاً', badge_signature: 'توقيع الشيف', stock_in: 'متوفر', stock_low: 'كمية محدودة', add_to_cart: 'أضف إلى السلة',
        prod_otoro: 'نيغيري تونة أوتورو', prod_otoro_desc: 'قطعتان · بطن تونة زرقاء فاخرة مع صلصة نيكيري المعتّقة.',
        prod_sashimi: 'ثلاثي الساشيمي الفاخر', prod_sashimi_desc: '9 قطع · سلمون بري، هاماتشي، واسكالوب هوكايدو.',
        prod_dragon: 'لفائف كيوتو دراغون', prod_dragon_desc: '8 قطع · روبيان تمبورا مقرمش، أفوكادو، وصلصة أوناغي.',
        prod_salmon: 'أوراماكي السلمون والأفوكادو', prod_salmon_desc: '8 قطع · سلمون اسكتلندي، أفوكادو، خيار، وتوبيكو.',
        prod_omakase: 'صندوق أوماكاسي الشيف', prod_omakase_desc: '16 قطعة · تشكيلة منتقاة من النيغيري والساشيمي والأوني.',
        prod_combo: 'كومبو طوكيو المسائي', prod_combo_desc: '14 قطعة · لفائف دراغون، 6 قطع نيغيري سلمون، وحساء ميسو.',
        pagination_info: 'عرض 1–6 من أصل 28 طبقاً', prev: 'السابق', next: 'التالي',
        footer_hours: '418 هينوكي لين · مفتوح الثلاثاء–الأحد 11:30 ص – 10:30 م'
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
    document.getElementById('mobile-nav-btn').addEventListener('click', function () {
      var panel = document.getElementById('mobile-nav-panel');
      panel.hidden = !panel.hidden;
    });
    document.querySelectorAll('.cat-pill').forEach(function (btn) {
      btn.addEventListener('click', function () {
        document.querySelectorAll('.cat-pill').forEach(function (b) {
          b.className = 'cat-pill px-4 py-2 rounded-full bg-surface-container-lowest dark:bg-on-secondary-container border border-border dark:border-outline/40 text-on-surface dark:text-on-secondary hover:border-primary text-label-lg transition-colors duration-state-change';
        });
        btn.className = 'cat-pill px-4 py-2 rounded-full bg-primary text-on-primary text-label-lg transition-colors duration-state-change';
        var cat = btn.getAttribute('data-cat');
        document.querySelectorAll('.product-card').forEach(function (card) {
          card.hidden = !(cat === 'all' || card.getAttribute('data-cat') === cat);
        });
      });
    });
    function addMenuCart() {
      var badge = document.getElementById('header-cart-count');
      badge.textContent = String(parseInt(badge.textContent || '3', 10) + 1);
    }
  </script>


</body></html>
