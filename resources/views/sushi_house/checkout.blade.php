<!DOCTYPE html><html lang="en"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Checkout — Sushi House</title>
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
    <!-- Focused Task Flow Header -->
    <header class="bg-surface-container-lowest dark:bg-on-secondary-container border-b border-border dark:border-outline/30">
      <div class="max-w-6xl mx-auto px-gutter-md lg:px-gutter-xl h-20 flex items-center justify-between gap-gutter-sm">
        <a href="sushi_house_shopping_cart.html" class="inline-flex items-center gap-gutter-xs text-label-lg text-on-surface dark:text-on-secondary hover:text-primary dark:hover:text-accent">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
          <span data-design-text-token="label-lg" data-i18n="back_bag">Back to Bag</span>
        </a>
        <span data-design-text-token="headline-sm" data-i18n="checkout_header" class="font-headline text-headline-sm text-on-surface dark:text-on-secondary">Sushi House Checkout</span>
        <div class="flex items-center gap-gutter-sm">
          <button type="button" id="lang-toggle" aria-label="Switch language to Arabic" class="h-9 px-3 rounded-full border border-border dark:border-outline/40 bg-surface-container-lowest dark:bg-secondary text-on-surface dark:text-on-secondary flex items-center justify-center transition-colors duration-state-change">
            <span id="lang-toggle-label" data-design-text-token="label-md" class="text-label-md">عربي</span>
          </button>
          <button type="button" id="theme-toggle" aria-label="Toggle dark mode" class="w-9 h-9 rounded-full border border-border dark:border-outline/40 bg-surface-container-lowest dark:bg-secondary text-on-surface dark:text-on-secondary flex items-center justify-center transition-colors duration-state-change">
            <span id="theme-toggle-icon" class="material-symbols-outlined text-title-md" aria-hidden="true">dark_mode</span>
          </button>
          <span class="hidden sm:flex items-center gap-gutter-xs text-label-md text-on-surface-variant dark:text-secondary-container">
            <span class="material-symbols-outlined text-success text-title-md" aria-hidden="true">lock</span>
            <span data-i18n="secure">Secure</span>
          </span>
        </div>
      </div>
    </header>

    <main class="flex-1 max-w-6xl w-full mx-auto px-gutter-md lg:px-gutter-xl py-gutter-xl">
      <form id="checkout-form" onsubmit="event.preventDefault(); window.location.href=&#39;sushi_house_order_confirmation.html&#39;;" class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
        <div class="lg:col-span-7 flex flex-col gap-gutter-lg">
          <!-- Customer Information -->
          <section class="bg-surface-container-lowest dark:bg-on-secondary-container rounded-xl border border-border dark:border-outline/30 p-gutter-lg flex flex-col gap-gutter-md">
            <h2 data-design-text-token="headline-sm" data-i18n="sec_cust" class="font-headline text-headline-sm text-on-surface dark:text-on-secondary">1. Customer Information</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
              <label class="flex flex-col gap-gutter-xs sm:col-span-2">
                <span data-design-text-token="label-md" data-i18n="lbl_name" class="text-label-md text-on-surface dark:text-on-secondary">Full Name</span>
                <input type="text" required value="Aiko Sato" class="rounded border border-border dark:border-outline/40 bg-surface dark:bg-secondary px-3 py-2.5 text-body-md text-on-surface dark:text-on-secondary focus:border-primary focus:ring-1 focus:ring-primary">
              </label>
              <label class="flex flex-col gap-gutter-xs">
                <span data-design-text-token="label-md" data-i18n="lbl_email" class="text-label-md text-on-surface dark:text-on-secondary">Email</span>
                <input type="email" required value="aiko.sato@example.com" class="rounded border border-border dark:border-outline/40 bg-surface dark:bg-secondary px-3 py-2.5 text-body-md text-on-surface dark:text-on-secondary focus:border-primary focus:ring-1 focus:ring-primary">
              </label>
              <label class="flex flex-col gap-gutter-xs">
                <span data-design-text-token="label-md" data-i18n="lbl_phone" class="text-label-md text-on-surface dark:text-on-secondary">Phone Number</span>
                <input type="tel" required value="+1 (415) 602-8814" class="rounded border border-border dark:border-outline/40 bg-surface dark:bg-secondary px-3 py-2.5 text-body-md text-on-surface dark:text-on-secondary focus:border-primary focus:ring-1 focus:ring-primary">
              </label>
            </div>
          </section>

          <!-- Fulfillment -->
          <section class="bg-surface-container-lowest dark:bg-on-secondary-container rounded-xl border border-border dark:border-outline/30 p-gutter-lg flex flex-col gap-gutter-md">
            <h2 data-design-text-token="headline-sm" data-i18n="sec_fulfill" class="font-headline text-headline-sm text-on-surface dark:text-on-secondary">2. Fulfillment Method</h2>
            <div class="grid grid-cols-2 gap-gutter-md">
              <button type="button" onclick="setFulfillment(&#39;delivery&#39;, this)" class="fulfill-btn p-gutter-md rounded-lg border-2 border-primary bg-primary-container text-on-primary-container text-start">
                <span data-design-text-token="title-sm" data-i18n="ful_deliv" class="block text-title-sm">Chilled Delivery</span>
                <span data-design-text-token="body-sm" data-i18n="ful_deliv_sub" class="block text-body-sm">Est. 25–35 mins</span>
              </button>
              <button type="button" onclick="setFulfillment(&#39;pickup&#39;, this)" class="fulfill-btn p-gutter-md rounded-lg border border-border dark:border-outline/40 bg-surface dark:bg-secondary text-on-surface dark:text-on-secondary text-start hover:border-primary">
                <span data-design-text-token="title-sm" data-i18n="ful_pick" class="block text-title-sm">Restaurant Pickup</span>
                <span data-design-text-token="body-sm" data-i18n="ful_pick_sub" class="block text-body-sm">Ready in 15 mins</span>
              </button>
            </div>

            <div id="delivery-fields" class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md pt-gutter-sm">
              <label class="flex flex-col gap-gutter-xs sm:col-span-2">
                <span data-design-text-token="label-md" data-i18n="lbl_street" class="text-label-md text-on-surface dark:text-on-secondary">Street Address</span>
                <input type="text" value="742 Chestnut Street" class="rounded border border-border dark:border-outline/40 bg-surface dark:bg-secondary px-3 py-2.5 text-body-md text-on-surface dark:text-on-secondary">
              </label>
              <label class="flex flex-col gap-gutter-xs">
                <span data-design-text-token="label-md" data-i18n="lbl_city" class="text-label-md text-on-surface dark:text-on-secondary">City / Area</span>
                <input type="text" value="San Francisco, CA" class="rounded border border-border dark:border-outline/40 bg-surface dark:bg-secondary px-3 py-2.5 text-body-md text-on-surface dark:text-on-secondary">
              </label>
              <label class="flex flex-col gap-gutter-xs">
                <span data-design-text-token="label-md" data-i18n="lbl_apt" class="text-label-md text-on-surface dark:text-on-secondary">Building / Apartment</span>
                <input type="text" value="Apt 4B" class="rounded border border-border dark:border-outline/40 bg-surface dark:bg-secondary px-3 py-2.5 text-body-md text-on-surface dark:text-on-secondary">
              </label>
              <label class="flex flex-col gap-gutter-xs sm:col-span-2">
                <span data-design-text-token="label-md" data-i18n="lbl_notes" class="text-label-md text-on-surface dark:text-on-secondary">Additional Instructions</span>
                <textarea rows="2" placeholder="Ring bell 4B, extra ginger please" class="rounded border border-border dark:border-outline/40 bg-surface dark:bg-secondary px-3 py-2 text-body-md text-on-surface dark:text-on-secondary placeholder:text-on-surface-variant dark:placeholder:text-secondary-container"></textarea>
              </label>
            </div>
          </section>

          <!-- Payment Method -->
          <section class="bg-surface-container-lowest dark:bg-on-secondary-container rounded-xl border border-border dark:border-outline/30 p-gutter-lg flex flex-col gap-gutter-md">
            <h2 data-design-text-token="headline-sm" data-i18n="sec_pay" class="font-headline text-headline-sm text-on-surface dark:text-on-secondary">3. Payment Method</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
              <label class="flex items-center gap-gutter-sm p-gutter-md rounded-lg border-2 border-primary bg-primary-container text-on-primary-container cursor-pointer">
                <input type="radio" name="payment" checked class="text-primary focus:ring-primary">
                <span data-design-text-token="title-sm" data-i18n="pay_card" class="text-title-sm">Online Card Payment</span>
              </label>
              <label class="flex items-center gap-gutter-sm p-gutter-md rounded-lg border border-border dark:border-outline/40 bg-surface dark:bg-secondary text-on-surface dark:text-on-secondary cursor-pointer">
                <input type="radio" name="payment" class="text-primary focus:ring-primary">
                <span data-design-text-token="title-sm" data-i18n="pay_cod" class="text-title-sm">Cash on Delivery</span>
              </label>
            </div>
          </section>
        </div>

        <!-- Summary -->
        <aside class="lg:col-span-5 bg-surface-container-lowest dark:bg-on-secondary-container rounded-xl border border-border dark:border-outline/30 p-gutter-lg flex flex-col gap-gutter-md">
          <h2 data-design-text-token="headline-sm" data-i18n="order_summary" class="font-headline text-headline-sm text-on-surface dark:text-on-secondary">Order Summary</h2>
          <div class="flex flex-col gap-gutter-sm divide-y divide-border dark:divide-outline/30">
            <div class="flex justify-between py-2 text-body-md"><span data-i18n="item_1">2 × Otoro Bluefin Nigiri</span><span class="tabular-nums">$43.00</span></div>
            <div class="flex justify-between py-2 text-body-md"><span data-i18n="item_2">1 × Kyoto Dragon Roll</span><span class="tabular-nums">$22.00</span></div>
          </div>
          <div class="flex flex-col gap-gutter-xs border-t border-border dark:border-outline/30 pt-gutter-md text-body-md">
            <div class="flex justify-between"><span data-i18n="subtotal" class="text-on-surface-variant dark:text-secondary-container">Subtotal</span><span class="tabular-nums">$65.00</span></div>
            <div class="flex justify-between"><span data-i18n="delivery_fee" class="text-on-surface-variant dark:text-secondary-container">Delivery Fee</span><span class="tabular-nums">$4.50</span></div>
            <div class="flex justify-between text-success"><span data-i18n="coupon">Coupon (OMAKASE15)</span><span class="tabular-nums">−$9.75</span></div>
            <div class="flex justify-between text-title-lg font-headline border-t border-border dark:border-outline/30 pt-gutter-sm mt-gutter-xs"><span data-i18n="final_total">Final Total</span><span class="text-primary dark:text-accent tabular-nums">$59.75</span></div>
          </div>
          <button type="submit" class="w-full inline-flex items-center justify-center gap-gutter-sm bg-primary text-on-primary px-gutter-lg py-3.5 rounded hover:opacity-90">
            <span data-design-text-token="label-lg" data-i18n="place_order" class="text-label-lg tabular-nums">Place Order · $59.75</span>
          </button>
        </aside>
      </form>
    </main>
  </div>
  <script>
    var i18n = {
      en: {
        back_bag: 'Back to Bag', checkout_header: 'Sushi House Checkout', secure: 'Secure',
        sec_cust: '1. Customer Information', lbl_name: 'Full Name', lbl_email: 'Email', lbl_phone: 'Phone Number',
        sec_fulfill: '2. Fulfillment Method', ful_deliv: 'Chilled Delivery', ful_deliv_sub: 'Est. 25–35 mins',
        ful_pick: 'Restaurant Pickup', ful_pick_sub: 'Ready in 15 mins',
        lbl_street: 'Street Address', lbl_city: 'City / Area', lbl_apt: 'Building / Apartment', lbl_notes: 'Additional Instructions',
        sec_pay: '3. Payment Method', pay_card: 'Online Card Payment', pay_cod: 'Cash on Delivery',
        order_summary: 'Order Summary', item_1: '2 × Otoro Bluefin Nigiri', item_2: '1 × Kyoto Dragon Roll',
        subtotal: 'Subtotal', delivery_fee: 'Delivery Fee', coupon: 'Coupon (OMAKASE15)', final_total: 'Final Total',
        place_order: 'Place Order · $59.75'
      },
      ar: {
        back_bag: 'العودة إلى الحقيبة', checkout_header: 'إتمام الطلب — سوشي هاوس', secure: 'دفع آمن',
        sec_cust: '1. بيانات العميل', lbl_name: 'الاسم الكامل', lbl_email: 'البريد الإلكتروني', lbl_phone: 'رقم الهاتف',
        sec_fulfill: '2. طريقة الاستلام', ful_deliv: 'توصيل مبرّد', ful_deliv_sub: 'خلال 25–35 دقيقة',
        ful_pick: 'استلام من المطعم', ful_pick_sub: 'جاهز خلال 15 دقيقة',
        lbl_street: 'عنوان الشارع', lbl_city: 'المدينة / المنطقة', lbl_apt: 'المبنى / الشقة', lbl_notes: 'تعليمات إضافية',
        sec_pay: '3. طريقة الدفع', pay_card: 'الدفع الإلكتروني بالبطاقة', pay_cod: 'الدفع عند الاستلام',
        order_summary: 'ملخص الطلب', item_1: '2 × نيغيري تونة أوتورو', item_2: '1 × لفائف كيوتو دراغون',
        subtotal: 'المجموع الفرعي', delivery_fee: 'رسوم التوصيل', coupon: 'الخصم (OMAKASE15)', final_total: 'الإجمالي النهائي',
        place_order: 'تأكيد الطلب · $59.75'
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
    function setFulfillment(mode, btn) {
      document.querySelectorAll('.fulfill-btn').forEach(function (b) {
        b.className = 'fulfill-btn p-gutter-md rounded-lg border border-border dark:border-outline/40 bg-surface dark:bg-secondary text-on-surface dark:text-on-secondary text-start hover:border-primary';
      });
      btn.className = 'fulfill-btn p-gutter-md rounded-lg border-2 border-primary bg-primary-container text-on-primary-container text-start';
      document.getElementById('delivery-fields').hidden = (mode === 'pickup');
    }
  </script>


</body></html>