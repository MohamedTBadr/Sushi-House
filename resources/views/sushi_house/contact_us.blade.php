<!DOCTYPE html><html lang="en"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact Us — Sushi House</title>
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
          <a href="sushi_house_contact_us.html" data-design-text-token="label-lg" data-i18n="nav_contact" class="text-label-lg text-primary dark:text-accent border-b-2 border-primary dark:border-accent py-1">Contact</a>
        </nav>
        <div class="flex items-center gap-gutter-sm">
          <button type="button" id="lang-toggle" aria-label="Switch language to Arabic" class="h-10 px-3 rounded-full border border-border dark:border-outline/40 bg-surface-container-lowest dark:bg-secondary text-on-surface dark:text-on-secondary flex items-center justify-center transition-colors duration-state-change">
            <span id="lang-toggle-label" data-design-text-token="label-md" class="text-label-md">عربي</span>
          </button>
          <button type="button" id="theme-toggle" aria-label="Toggle dark mode" class="w-10 h-10 rounded-full border border-border dark:border-outline/40 bg-surface-container-lowest dark:bg-secondary text-on-surface dark:text-on-secondary flex items-center justify-center transition-colors duration-state-change">
            <span id="theme-toggle-icon" class="material-symbols-outlined text-title-lg" aria-hidden="true">dark_mode</span>
          </button>
          <a href="{{ route('products.index') }}" data-i18n="explore_menu" class="bg-primary text-on-primary px-gutter-md py-2 rounded text-label-lg">Explore Menu</a>
        </div>
      </div>
    </header>

    <main class="flex-1 max-w-6xl w-full mx-auto px-gutter-md lg:px-gutter-xl py-gutter-xl grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
      <div class="lg:col-span-5 flex flex-col gap-gutter-lg">
        <div>
          <h1 data-design-text-token="headline-lg" data-i18n="contact_title" class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface dark:text-on-secondary">Contact Sushi House</h1>
          <p data-design-text-token="body-md" data-i18n="contact_sub" class="text-body-md text-on-surface-variant dark:text-secondary-container">Private catering, dietary inquiries, or order assistance from our hospitality team.</p>
        </div>
        <div class="bg-surface-container-lowest dark:bg-on-secondary-container rounded-xl border border-border dark:border-outline/30 p-gutter-lg flex flex-col gap-gutter-md">
          <div>
            <h2 data-design-text-token="title-sm" data-i18n="loc_title" class="text-title-sm text-on-surface dark:text-on-secondary">Location</h2>
            <p data-design-text-token="body-md" data-i18n="loc_val" class="text-body-md text-on-surface-variant dark:text-secondary-container">418 Hinoki Lane, Suite 2B, San Francisco, CA 94108</p>
          </div>
          <div>
            <h2 data-design-text-token="title-sm" data-i18n="phone_title" class="text-title-sm text-on-surface dark:text-on-secondary">Phone &amp; Email</h2>
            <p data-design-text-token="body-md" class="text-body-md text-on-surface-variant dark:text-secondary-container tabular-nums">+1 (415) 890-3310 · concierge@sushihouse.jp</p>
          </div>
          <div>
            <h2 data-design-text-token="title-sm" data-i18n="hours_title" class="text-title-sm text-on-surface dark:text-on-secondary">Working Hours</h2>
            <p data-design-text-token="body-md" data-i18n="hours_val" class="text-body-md text-on-surface-variant dark:text-secondary-container">Tuesday – Sunday: 11:30 AM – 10:30 PM (Closed Mondays)</p>
          </div>
        </div>
      </div>

      <form onsubmit="event.preventDefault();" class="lg:col-span-7 bg-surface-container-lowest dark:bg-on-secondary-container rounded-xl border border-border dark:border-outline/30 p-gutter-xl flex flex-col gap-gutter-md">
        <h2 data-design-text-token="headline-sm" data-i18n="form_title" class="font-headline text-headline-sm text-on-surface dark:text-on-secondary">Send a Message</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
          <label class="flex flex-col gap-gutter-xs">
            <span data-design-text-token="label-md" data-i18n="lbl_name" class="text-label-md text-on-surface dark:text-on-secondary">Your Name</span>
            <input type="text" required placeholder="Elena Rostova" class="rounded border border-border dark:border-outline/40 bg-surface dark:bg-secondary px-3 py-2.5 text-body-md text-on-surface dark:text-on-secondary">
          </label>
          <label class="flex flex-col gap-gutter-xs">
            <span data-design-text-token="label-md" data-i18n="lbl_email" class="text-label-md text-on-surface dark:text-on-secondary">Email Address</span>
            <input type="email" required placeholder="elena@example.com" class="rounded border border-border dark:border-outline/40 bg-surface dark:bg-secondary px-3 py-2.5 text-body-md text-on-surface dark:text-on-secondary">
          </label>
        </div>
        <label class="flex flex-col gap-gutter-xs">
          <span data-design-text-token="label-md" data-i18n="lbl_msg" class="text-label-md text-on-surface dark:text-on-secondary">Message</span>
          <textarea rows="4" required placeholder="Tell us about your event, dietary needs, or question..." class="rounded border border-border dark:border-outline/40 bg-surface dark:bg-secondary px-3 py-2.5 text-body-md text-on-surface dark:text-on-secondary"></textarea>
        </label>
        <button type="submit" data-i18n="btn_send" class="w-fit bg-primary text-on-primary px-gutter-lg py-3 rounded text-label-lg hover:opacity-90">Send Message</button>
      </form>
    </main>
  </div>
  <script>
    var i18n = {
      en: {
        brand: 'Sushi House', nav_home: 'Home', nav_menu: 'Menu', nav_about: 'About Us', nav_contact: 'Contact', explore_menu: 'Explore Menu',
        contact_title: 'Contact Sushi House', contact_sub: 'Private catering, dietary inquiries, or order assistance from our hospitality team.',
        loc_title: 'Location', loc_val: '418 Hinoki Lane, Suite 2B, San Francisco, CA 94108',
        phone_title: 'Phone & Email', hours_title: 'Working Hours', hours_val: 'Tuesday – Sunday: 11:30 AM – 10:30 PM (Closed Mondays)',
        form_title: 'Send a Message', lbl_name: 'Your Name', lbl_email: 'Email Address', lbl_msg: 'Message', btn_send: 'Send Message'
      },
      ar: {
        brand: 'سوشي هاوس', nav_home: 'الرئيسية', nav_menu: 'القائمة', nav_about: 'من نحن', nav_contact: 'تواصل معنا', explore_menu: 'تصفح القائمة',
        contact_title: 'تواصل مع سوشي هاوس', contact_sub: 'طلبات الضيافة الخاصة، الاستفسارات الغذائية، أو مساعدة الطلبات من فريق الضيافة لدينا.',
        loc_title: 'الموقع', loc_val: '418 هينوكي لين، جناح 2B، سان فرانسيسكو',
        phone_title: 'الهاتف والبريد الإلكتروني', hours_title: 'ساعات العمل', hours_val: 'الثلاثاء – الأحد: 11:30 ص – 10:30 م (مغلق الاثنين)',
        form_title: 'أرسل رسالة', lbl_name: 'الاسم', lbl_email: 'البريد الإلكتروني', lbl_msg: 'الرسالة', btn_send: 'إرسال الرسالة'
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