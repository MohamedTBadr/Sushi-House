<!DOCTYPE html><html lang="en"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Account — Sushi House</title>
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
        <a href="sushi_house_home.html" class="flex items-center gap-gutter-sm">
          <span class="w-9 h-9 rounded-full bg-primary text-on-primary flex items-center justify-center font-headline text-title-md">寿</span>
          <span data-design-text-token="headline-sm" data-i18n="brand" class="font-headline text-headline-sm text-on-surface dark:text-on-secondary">Sushi House</span>
        </a>
        <nav class="hidden md:flex items-center gap-gutter-xl" aria-label="Primary">
          <a href="sushi_house_home.html" data-design-text-token="label-lg" data-i18n="nav_home" class="text-label-lg text-on-surface dark:text-on-secondary hover:text-primary dark:hover:text-accent">Home</a>
          <a href="sushi_house_menu.html" data-design-text-token="label-lg" data-i18n="nav_menu" class="text-label-lg text-on-surface dark:text-on-secondary hover:text-primary dark:hover:text-accent">Menu</a>
          <a href="sushi_house_about_us.html" data-design-text-token="label-lg" data-i18n="nav_about" class="text-label-lg text-on-surface dark:text-on-secondary hover:text-primary dark:hover:text-accent">About Us</a>
          <a href="sushi_house_contact_us.html" data-design-text-token="label-lg" data-i18n="nav_contact" class="text-label-lg text-on-surface dark:text-on-secondary hover:text-primary dark:hover:text-accent">Contact</a>
        </nav>
        <div class="flex items-center gap-gutter-sm">
          <button type="button" id="lang-toggle" aria-label="Switch language to Arabic" class="h-10 px-3 rounded-full border border-border dark:border-outline/40 bg-surface-container-lowest dark:bg-secondary text-on-surface dark:text-on-secondary flex items-center justify-center transition-colors duration-state-change">
            <span id="lang-toggle-label" data-design-text-token="label-md" class="text-label-md">عربي</span>
          </button>
          <button type="button" id="theme-toggle" aria-label="Toggle dark mode" class="w-10 h-10 rounded-full border border-border dark:border-outline/40 bg-surface-container-lowest dark:bg-secondary text-on-surface dark:text-on-secondary flex items-center justify-center transition-colors duration-state-change">
            <span id="theme-toggle-icon" class="material-symbols-outlined text-title-lg" aria-hidden="true">dark_mode</span>
          </button>
          <a href="sushi_house_shopping_cart.html" aria-label="Shopping cart" class="relative w-10 h-10 rounded-full border border-border dark:border-outline/40 bg-surface-container-lowest dark:bg-secondary text-on-surface dark:text-on-secondary flex items-center justify-center">
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">shopping_bag</span>
          </a>
          <a href="sushi_house_my_account.html" class="hidden sm:inline-flex items-center gap-gutter-xs px-gutter-md py-2 rounded border-2 border-primary bg-primary-container text-on-primary-container">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">person</span>
            <span data-design-text-token="label-lg" class="text-label-lg">Aiko Sato</span>
          </a>
        </div>
      </div>
    </header>

    <main class="flex-1 max-w-7xl w-full mx-auto px-gutter-md lg:px-gutter-xl py-gutter-xl grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
      <!-- Account Sidebar -->
      <aside class="lg:col-span-3 bg-surface-container-lowest dark:bg-on-secondary-container rounded-xl border border-border dark:border-outline/30 p-gutter-md flex flex-col gap-gutter-xs">
        <div class="p-gutter-sm border-b border-border dark:border-outline/30 mb-gutter-xs">
          <p data-design-text-token="title-md" class="text-title-md text-on-surface dark:text-on-secondary">Aiko Sato</p>
          <p data-design-text-token="body-sm" class="text-body-sm text-on-surface-variant dark:text-secondary-container">aiko.sato@example.com</p>
        </div>
        <button type="button" data-i18n="side_overview" class="text-start px-3 py-2 rounded bg-primary-container text-on-primary-container text-label-lg">Account Overview</button>
        <button type="button" data-i18n="side_profile" class="text-start px-3 py-2 rounded text-on-surface dark:text-on-secondary hover:bg-surface-container-low dark:hover:bg-secondary text-label-lg">Edit Profile</button>
        <button type="button" data-i18n="side_addresses" class="text-start px-3 py-2 rounded text-on-surface dark:text-on-secondary hover:bg-surface-container-low dark:hover:bg-secondary text-label-lg">Saved Addresses</button>
        <button type="button" data-i18n="side_history" class="text-start px-3 py-2 rounded text-on-surface dark:text-on-secondary hover:bg-surface-container-low dark:hover:bg-secondary text-label-lg">Order History</button>
        <a href="sushi_house_sign_in_register.html" data-i18n="side_logout" class="px-3 py-2 rounded text-error hover:bg-error-container text-label-lg mt-gutter-sm border-t border-border dark:border-outline/30 pt-gutter-sm">Log Out</a>
      </aside>

      <!-- Account Content -->
      <div class="lg:col-span-9 flex flex-col gap-gutter-lg">
        <section class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-md">
          <div class="bg-surface-container-lowest dark:bg-on-secondary-container rounded-xl border border-border dark:border-outline/30 p-gutter-lg">
            <p data-design-text-token="label-md" data-i18n="kpi_orders" class="text-label-md text-on-surface-variant dark:text-secondary-container">Total Orders</p>
            <p data-design-text-token="headline-md" class="font-headline text-headline-md text-on-surface dark:text-on-secondary tabular-nums">14</p>
          </div>
          <div class="bg-surface-container-lowest dark:bg-on-secondary-container rounded-xl border border-border dark:border-outline/30 p-gutter-lg">
            <p data-design-text-token="label-md" data-i18n="kpi_active" class="text-label-md text-on-surface-variant dark:text-secondary-container">Active Order</p>
            <a href="sushi_house_order_tracking.html" data-design-text-token="title-md" data-i18n="kpi_active_val" class="text-title-md text-primary dark:text-accent hover:underline tabular-nums">#SH-4829 · Preparing</a>
          </div>
          <div class="bg-surface-container-lowest dark:bg-on-secondary-container rounded-xl border border-border dark:border-outline/30 p-gutter-lg">
            <p data-design-text-token="label-md" data-i18n="kpi_addr" class="text-label-md text-on-surface-variant dark:text-secondary-container">Saved Addresses</p>
            <p data-design-text-token="headline-md" class="font-headline text-headline-md text-on-surface dark:text-on-secondary tabular-nums">2</p>
          </div>
        </section>

        <!-- Personal Info & Saved Addresses -->
        <section class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg">
          <div class="bg-surface-container-lowest dark:bg-on-secondary-container rounded-xl border border-border dark:border-outline/30 p-gutter-lg flex flex-col gap-gutter-md">
            <h2 data-design-text-token="headline-sm" data-i18n="personal_info" class="font-headline text-headline-sm text-on-surface dark:text-on-secondary">Personal Information</h2>
            <label class="flex flex-col gap-gutter-xs">
              <span data-design-text-token="label-md" data-i18n="lbl_name" class="text-label-md text-on-surface-variant dark:text-secondary-container">Full Name</span>
              <input type="text" value="Aiko Sato" class="rounded border border-border dark:border-outline/40 bg-surface dark:bg-secondary px-3 py-2 text-body-md text-on-surface dark:text-on-secondary">
            </label>
            <label class="flex flex-col gap-gutter-xs">
              <span data-design-text-token="label-md" data-i18n="lbl_phone" class="text-label-md text-on-surface-variant dark:text-secondary-container">Phone</span>
              <input type="tel" value="+1 (415) 602-8814" class="rounded border border-border dark:border-outline/40 bg-surface dark:bg-secondary px-3 py-2 text-body-md text-on-surface dark:text-on-secondary">
            </label>
            <button type="button" data-i18n="save_changes" class="w-fit bg-secondary dark:bg-primary text-on-secondary dark:text-on-primary px-gutter-lg py-2 rounded text-label-md">Save Changes</button>
          </div>

          <div class="bg-surface-container-lowest dark:bg-on-secondary-container rounded-xl border border-border dark:border-outline/30 p-gutter-lg flex flex-col gap-gutter-md">
            <h2 data-design-text-token="headline-sm" data-i18n="saved_addr_title" class="font-headline text-headline-sm text-on-surface dark:text-on-secondary">Saved Addresses</h2>
            <div class="p-gutter-md rounded-lg border border-primary bg-primary-container/30 flex flex-col gap-gutter-xs">
              <span data-design-text-token="label-md" data-i18n="addr_home" class="text-label-md text-primary dark:text-accent">Default Home</span>
              <p data-design-text-token="body-md" class="text-body-md text-on-surface dark:text-on-secondary">742 Chestnut Street, Apt 4B, San Francisco, CA</p>
            </div>
            <div class="p-gutter-md rounded-lg border border-border dark:border-outline/40 bg-surface dark:bg-secondary flex flex-col gap-gutter-xs">
              <span data-design-text-token="label-md" data-i18n="addr_office" class="text-label-md text-on-surface-variant dark:text-secondary-container">Studio Office</span>
              <p data-design-text-token="body-md" class="text-body-md text-on-surface dark:text-on-secondary">510 Montgomery St, Floor 6, San Francisco, CA</p>
            </div>
          </div>
        </section>

        <!-- Order History -->
        <section class="bg-surface-container-lowest dark:bg-on-secondary-container rounded-xl border border-border dark:border-outline/30 overflow-hidden">
          <div class="p-gutter-lg border-b border-border dark:border-outline/30 flex items-center justify-between">
            <h2 data-design-text-token="headline-sm" data-i18n="recent_orders" class="font-headline text-headline-sm text-on-surface dark:text-on-secondary">Recent Orders</h2>
          </div>
          <div class="overflow-x-auto">
            <table class="w-full text-start border-collapse">
              <thead class="bg-surface-container-low dark:bg-secondary/80 border-b border-border dark:border-outline/30">
                <tr>
                  <th data-i18n="th_order" class="px-gutter-md py-3 text-label-md text-on-surface-variant dark:text-secondary-container">Order</th>
                  <th data-i18n="th_date" class="px-gutter-md py-3 text-label-md text-on-surface-variant dark:text-secondary-container">Date</th>
                  <th data-i18n="th_total" class="px-gutter-md py-3 text-label-md text-on-surface-variant dark:text-secondary-container">Total</th>
                  <th data-i18n="th_status" class="px-gutter-md py-3 text-label-md text-on-surface-variant dark:text-secondary-container">Status</th>
                  <th data-i18n="th_action" class="px-gutter-md py-3 text-label-md text-on-surface-variant dark:text-secondary-container text-end">Action</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-border dark:divide-outline/30">
                <tr class="bg-surface-container-lowest dark:bg-on-secondary-container">
                  <td class="px-gutter-md py-3 font-mono text-mono-md tabular-nums">#SH-4829</td>
                  <td class="px-gutter-md py-3 text-body-md tabular-nums">Dec 16, 2026</td>
                  <td class="px-gutter-md py-3 text-body-md tabular-nums">$59.75</td>
                  <td class="px-gutter-md py-3"><span data-i18n="st_preparing" class="px-2.5 py-0.5 rounded-full bg-warning-container text-on-warning-container text-label-md">Preparing</span></td>
                  <td class="px-gutter-md py-3 text-end"><a href="sushi_house_order_tracking.html" data-i18n="act_track" class="text-label-md text-on-primary-container dark:text-accent hover:underline">Track Order</a></td>
                </tr>
                <tr>
                  <td class="px-gutter-md py-3 font-mono text-mono-md tabular-nums">#SH-4710</td>
                  <td class="px-gutter-md py-3 text-body-md tabular-nums">Dec 08, 2026</td>
                  <td class="px-gutter-md py-3 text-body-md tabular-nums">$82.00</td>
                  <td class="px-gutter-md py-3"><span data-i18n="st_delivered" class="px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container text-label-md">Delivered</span></td>
                  <td class="px-gutter-md py-3 text-end"><a href="sushi_house_order_tracking.html" data-i18n="act_receipt" class="text-label-md text-primary dark:text-accent hover:underline">View Receipt</a></td>
                </tr>
              </tbody>
            </table>
          </div>
        </section>
      </div>
    </main>
  </div>
  <script>
    var i18n = {
      en: {
        brand: 'Sushi House', nav_home: 'Home', nav_menu: 'Menu', nav_about: 'About Us', nav_contact: 'Contact',
        side_overview: 'Account Overview', side_profile: 'Edit Profile', side_addresses: 'Saved Addresses', side_history: 'Order History', side_logout: 'Log Out',
        kpi_orders: 'Total Orders', kpi_active: 'Active Order', kpi_active_val: '#SH-4829 · Preparing', kpi_addr: 'Saved Addresses',
        personal_info: 'Personal Information', lbl_name: 'Full Name', lbl_phone: 'Phone', save_changes: 'Save Changes',
        saved_addr_title: 'Saved Addresses', addr_home: 'Default Home', addr_office: 'Studio Office',
        recent_orders: 'Recent Orders', th_order: 'Order', th_date: 'Date', th_total: 'Total', th_status: 'Status', th_action: 'Action',
        st_preparing: 'Preparing', st_delivered: 'Delivered', act_track: 'Track Order', act_receipt: 'View Receipt'
      },
      ar: {
        brand: 'سوشي هاوس', nav_home: 'الرئيسية', nav_menu: 'القائمة', nav_about: 'من نحن', nav_contact: 'تواصل معنا',
        side_overview: 'نظرة عامة', side_profile: 'تعديل الملف', side_addresses: 'العناوين المحفوظة', side_history: 'سجل الطلبات', side_logout: 'تسجيل الخروج',
        kpi_orders: 'إجمالي الطلبات', kpi_active: 'الطلب النشط', kpi_active_val: '#SH-4829 · قيد التحضير', kpi_addr: 'العناوين المحفوظة',
        personal_info: 'المعلومات الشخصية', lbl_name: 'الاسم الكامل', lbl_phone: 'رقم الهاتف', save_changes: 'حفظ التغييرات',
        saved_addr_title: 'العناوين المحفوظة', addr_home: 'المنزل الافتراضي', addr_office: 'مكتب الاستوديو',
        recent_orders: 'أحدث الطلبات', th_order: 'الطلب', th_date: 'التاريخ', th_total: 'الإجمالي', th_status: 'الحالة', th_action: 'الإجراء',
        st_preparing: 'قيد التحضير', st_delivered: 'تم التوصيل', act_track: 'تتبع الطلب', act_receipt: 'عرض الفاتورة'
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