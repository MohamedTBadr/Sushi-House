<!DOCTYPE html><html lang="en"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Order Confirmed — Sushi House</title>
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
  <style>.material-symbols-outlined { display: inline-block; width: 1em; height: 1em; line-height: 1 !important; box-sizing: content-box; overflow: hidden; white-space: nowrap; direction: ltr; vertical-align: middle; }</style>
</head>
<body class="bg-surface text-on-surface dark:bg-secondary dark:text-on-secondary font-body antialiased transition-colors duration-state-change">
  <div class="min-h-[1024px] flex flex-col" data-stitch-vh="min-h-[1024px]===min-h-screen">
    <div class="max-w-2xl w-full mx-auto px-gutter-md pt-gutter-lg flex justify-end gap-gutter-sm">
      <button type="button" id="lang-toggle" aria-label="Switch language to Arabic" class="h-9 px-3 rounded-full border border-border dark:border-outline/40 bg-surface-container-lowest dark:bg-on-secondary-container text-on-surface dark:text-on-secondary flex items-center justify-center transition-colors duration-state-change">
        <span id="lang-toggle-label" data-design-text-token="label-md" class="text-label-md">عربي</span>
      </button>
      <button type="button" id="theme-toggle" aria-label="Toggle dark mode" class="w-9 h-9 rounded-full border border-border dark:border-outline/40 bg-surface-container-lowest dark:bg-on-secondary-container text-on-surface dark:text-on-secondary flex items-center justify-center transition-colors duration-state-change">
        <span id="theme-toggle-icon" class="material-symbols-outlined text-title-md" aria-hidden="true">dark_mode</span>
      </button>
    </div>

    <div class="flex-1 flex items-center justify-center px-gutter-md py-gutter-xl">
      <main class="max-w-2xl w-full bg-surface-container-lowest dark:bg-on-secondary-container rounded-xl border border-border dark:border-outline/30 p-gutter-xl shadow-sm flex flex-col items-center text-center gap-gutter-lg">
        <div class="w-16 h-16 rounded-full bg-success-container text-on-success-container flex items-center justify-center">
          <span class="material-symbols-outlined text-headline-lg" aria-hidden="true">check_circle</span>
        </div>
        <div class="flex flex-col gap-gutter-xs">
          <span data-design-text-token="mono-md" class="font-mono text-mono-md text-primary dark:text-accent tabular-nums">ORDER #SH-4829</span>
          <h1 data-design-text-token="headline-lg" data-i18n="conf_title" class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface dark:text-on-secondary">Thank You, Aiko!</h1>
          <p data-design-text-token="body-md" data-i18n="conf_desc" class="text-body-md text-on-surface-variant dark:text-secondary-container">Our sushi chefs have received your order and begun preparing your fresh nigiri and rolls.</p>
        </div>

        <div class="w-full bg-surface dark:bg-secondary rounded-xl border border-border dark:border-outline/30 p-gutter-lg text-start flex flex-col gap-gutter-sm">
          <div class="flex items-center justify-between text-body-md">
            <span data-i18n="est_arrival" class="text-on-surface-variant dark:text-secondary-container">Estimated Arrival</span>
            <span class="text-on-surface dark:text-on-secondary font-medium tabular-nums">7:15 PM – 7:25 PM</span>
          </div>
          <div class="flex items-center justify-between text-body-md">
            <span data-i18n="deliv_addr" class="text-on-surface-variant dark:text-secondary-container">Delivery Address</span>
            <span class="text-on-surface dark:text-on-secondary">742 Chestnut St, Apt 4B</span>
          </div>
          <div class="border-t border-border dark:border-outline/30 pt-gutter-sm mt-gutter-xs flex items-center justify-between text-title-md">
            <span data-i18n="total_paid">Total Paid (Card)</span>
            <span class="text-primary dark:text-accent tabular-nums">$59.75</span>
          </div>
        </div>

        <div class="flex flex-wrap items-center justify-center gap-gutter-md w-full">
          <a href="sushi_house_order_tracking.html" class="inline-flex items-center gap-gutter-sm bg-primary text-on-primary px-gutter-lg py-3 rounded hover:opacity-90">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">local_shipping</span>
            <span data-design-text-token="label-lg" data-i18n="track_order" class="text-label-lg">Track Order</span>
          </a>
          <a href="sushi_house_home.html" class="inline-flex items-center gap-gutter-sm bg-surface-container-lowest dark:bg-secondary text-on-surface dark:text-on-secondary border border-border dark:border-outline/40 px-gutter-lg py-3 rounded hover:bg-surface-container-low dark:hover:bg-on-surface-variant/20">
            <span data-design-text-token="label-lg" data-i18n="back_home" class="text-label-lg">Back to Home</span>
          </a>
        </div>
      </main>
    </div>
  </div>
  <script>
    var i18n = {
      en: {
        conf_title: 'Thank You, Aiko!',
        conf_desc: 'Our sushi chefs have received your order and begun preparing your fresh nigiri and rolls.',
        est_arrival: 'Estimated Arrival', deliv_addr: 'Delivery Address', total_paid: 'Total Paid (Card)',
        track_order: 'Track Order', back_home: 'Back to Home'
      },
      ar: {
        conf_title: 'شكراً لك، أيكو!',
        conf_desc: 'استلم طهاتنا طلبك وبدأوا بتحضير قطع النيغيري واللفائف الطازجة.',
        est_arrival: 'الوقت المتوقع للوصول', deliv_addr: 'عنوان التوصيل', total_paid: 'المبلغ المدفوع (بطاقة)',
        track_order: 'تتبع الطلب', back_home: 'العودة للرئيسية'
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