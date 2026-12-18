<!DOCTYPE html><html lang="en"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign In &amp; Register — Sushi House</title>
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
  <div class="min-h-[1024px] grid grid-cols-1 lg:grid-cols-12" data-stitch-vh="min-h-[1024px]===min-h-screen">
    <!-- Left Editorial Sushi Imagery -->
    <div class="hidden lg:flex lg:col-span-6 relative bg-secondary text-on-secondary flex-col justify-between p-gutter-xl overflow-hidden">
      <img src="https://lh3.googleusercontent.com/aida/ALJJyrBjl-F4_a2XTiqFOds5djHqs7G6k5Q2BTYQUoM5XnMSS4V0vt92PrPWkYeINP_Jd9ixgj3vFxr5Ked-ThVTDUc8nuHlSyRQysS_ywlctYKZ4QZCCNxQk59DpH-8jOn9qPvPImtoVnFwaP7NyZgETMUPGWma9g7jw3Cgh3NPyFQ9pVFTyP7OrV6V1yoDl3cVl97Dx3zzueivoMFxOH2DGPuIlBEBuHKWAbGOh9q0Hn4jL1nER9leOs2W06O0mjsr" alt="Master chef preparing sushi" class="absolute inset-0 w-full h-full object-cover opacity-55">
      <div class="relative z-10 flex items-center gap-gutter-sm">
        <span class="w-9 h-9 rounded-full bg-primary text-on-primary flex items-center justify-center font-headline text-title-md">寿</span>
        <span data-design-text-token="headline-sm" data-i18n="brand" class="font-headline text-headline-sm">Sushi House</span>
      </div>
      <div class="relative z-10 max-w-md flex flex-col gap-gutter-sm bg-secondary/85 p-gutter-lg rounded-xl border border-outline-variant/20">
        <h2 data-design-text-token="headline-md" data-i18n="promo_title" class="font-headline text-headline-md text-on-secondary">Private Tasting &amp; Express Ordering</h2>
        <p data-design-text-token="body-md" data-i18n="promo_desc" class="text-body-md text-secondary-container">Save delivery addresses, reorder favorite omakase sets in one tap, and track every courier in real time.</p>
      </div>
    </div>

    <!-- Right Auth Card -->
    <div class="lg:col-span-6 flex flex-col items-center justify-center p-gutter-lg lg:p-section-md">
      <div class="w-full max-w-md flex justify-end gap-gutter-sm mb-gutter-md">
        <button type="button" id="lang-toggle" aria-label="Switch language to Arabic" class="h-9 px-3 rounded-full border border-border dark:border-outline/40 bg-surface-container-lowest dark:bg-on-secondary-container text-on-surface dark:text-on-secondary flex items-center justify-center transition-colors duration-state-change">
          <span id="lang-toggle-label" data-design-text-token="label-md" class="text-label-md">عربي</span>
        </button>
        <button type="button" id="theme-toggle" aria-label="Toggle dark mode" class="w-9 h-9 rounded-full border border-border dark:border-outline/40 bg-surface-container-lowest dark:bg-on-secondary-container text-on-surface dark:text-on-secondary flex items-center justify-center transition-colors duration-state-change">
          <span id="theme-toggle-icon" class="material-symbols-outlined text-title-md" aria-hidden="true">dark_mode</span>
        </button>
      </div>
      <div class="w-full max-w-md bg-surface-container-lowest dark:bg-on-secondary-container rounded-xl border border-border dark:border-outline/30 p-gutter-xl shadow-sm flex flex-col gap-gutter-lg">
        <div class="flex flex-wrap gap-gutter-xs border-b border-border dark:border-outline/30 pb-gutter-sm" role="tablist">
          <button type="button" onclick="showAuthTab(&#39;login&#39;, this)" data-i18n="tab_login" class="auth-tab px-3 py-1.5 rounded bg-primary text-on-primary text-label-md">Sign In</button>
          <button type="button" onclick="showAuthTab(&#39;register&#39;, this)" data-i18n="tab_register" class="auth-tab px-3 py-1.5 rounded text-on-surface-variant dark:text-secondary-container hover:text-on-surface dark:hover:text-on-secondary text-label-md">Register</button>
          <button type="button" onclick="showAuthTab(&#39;forgot&#39;, this)" data-i18n="tab_forgot" class="auth-tab px-3 py-1.5 rounded text-on-surface-variant dark:text-secondary-container hover:text-on-surface dark:hover:text-on-secondary text-label-md">Forgot</button>
          <button type="button" onclick="showAuthTab(&#39;reset&#39;, this)" data-i18n="tab_reset" class="auth-tab px-3 py-1.5 rounded text-on-surface-variant dark:text-secondary-container hover:text-on-surface dark:hover:text-on-secondary text-label-md">Reset</button>
        </div>

        @if ($errors->any())
          <div class="mb-4 rounded border border-red-300 bg-red-50 p-3 text-body-sm text-red-700">
            <ul class="list-disc pl-4">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <!-- Login -->
        <form id="tab-login" method="POST" action="{{ route('login') }}" class="auth-panel flex flex-col gap-gutter-md">
          @csrf
          <h1 data-design-text-token="headline-md" data-i18n="login_title" class="font-headline text-headline-md text-on-surface dark:text-on-secondary">Welcome Back</h1>
          <label class="flex flex-col gap-gutter-xs">
            <span data-design-text-token="label-md" data-i18n="lbl_email" class="text-label-md text-on-surface dark:text-on-secondary">Email Address</span>
            <input type="email" name="email" value="{{ old('email') }}" required placeholder="aiko.sato@example.com" class="rounded border border-border dark:border-outline/40 bg-surface dark:bg-secondary px-3 py-2.5 text-body-md text-on-surface dark:text-on-secondary">
          </label>
          <label class="flex flex-col gap-gutter-xs">
            <span data-design-text-token="label-md" data-i18n="lbl_password" class="text-label-md text-on-surface dark:text-on-secondary">Password</span>
            <input type="password" name="password" required placeholder="••••••••" class="rounded border border-border dark:border-outline/40 bg-surface dark:bg-secondary px-3 py-2.5 text-body-md text-on-surface dark:text-on-secondary">
          </label>
          <button type="submit" data-i18n="btn_signin" class="w-full bg-primary text-on-primary py-3 rounded text-label-lg hover:opacity-90">Sign In</button>
        </form>

        <!-- Register -->
        <form id="tab-register" hidden method="POST" action="{{ route('register') }}" class="auth-panel flex flex-col gap-gutter-md">
          @csrf
          <h1 data-design-text-token="headline-md" data-i18n="reg_title" class="font-headline text-headline-md text-on-surface dark:text-on-secondary">Create Account</h1>
          <label class="flex flex-col gap-gutter-xs">
            <span data-design-text-token="label-md" data-i18n="lbl_name" class="text-label-md text-on-surface dark:text-on-secondary">Full Name</span>
            <input type="text" name="name" value="{{ old('name') }}" required placeholder="Aiko Sato" class="rounded border border-border dark:border-outline/40 bg-surface dark:bg-secondary px-3 py-2.5 text-body-md text-on-surface dark:text-on-secondary">
          </label>
          <label class="flex flex-col gap-gutter-xs">
            <span data-design-text-token="label-md" data-i18n="lbl_email" class="text-label-md text-on-surface dark:text-on-secondary">Email Address</span>
            <input type="email" name="email" value="{{ old('email') }}" required placeholder="aiko.sato@example.com" class="rounded border border-border dark:border-outline/40 bg-surface dark:bg-secondary px-3 py-2.5 text-body-md text-on-surface dark:text-on-secondary">
          </label>
          <label class="flex flex-col gap-gutter-xs">
            <span data-design-text-token="label-md" data-i18n="lbl_password" class="text-label-md text-on-surface dark:text-on-secondary">Password</span>
            <input type="password" name="password" required placeholder="Minimum 8 characters" class="rounded border border-border dark:border-outline/40 bg-surface dark:bg-secondary px-3 py-2.5 text-body-md text-on-surface dark:text-on-secondary">
          </label>
          <label class="flex flex-col gap-gutter-xs">
            <span data-design-text-token="label-md" class="text-label-md text-on-surface dark:text-on-secondary">Confirm Password</span>
            <input type="password" name="password_confirmation" required placeholder="Confirm password" class="rounded border border-border dark:border-outline/40 bg-surface dark:bg-secondary px-3 py-2.5 text-body-md text-on-surface dark:text-on-secondary">
          </label>
          <button type="submit" data-i18n="btn_create" class="w-full bg-primary text-on-primary py-3 rounded text-label-lg hover:opacity-90">Create Account</button>
        </form>

        <div class="mt-gutter-md pt-gutter-md border-t border-border dark:border-outline/30">
          <a href="{{ route('auth.google') }}" class="w-full inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-2.5 rounded border border-border dark:border-outline/40 bg-surface dark:bg-secondary text-on-surface dark:text-on-secondary hover:border-primary text-label-lg">
            <span>Continue with Google</span>
          </a>
        </div>

        <!-- Forgot Password -->
        <form id="tab-forgot" hidden onsubmit="event.preventDefault();" class="auth-panel flex flex-col gap-gutter-md">
          <h1 data-design-text-token="headline-md" data-i18n="forgot_title" class="font-headline text-headline-md text-on-surface dark:text-on-secondary">Forgot Password</h1>
          <p data-design-text-token="body-md" data-i18n="forgot_desc" class="text-body-md text-on-surface-variant dark:text-secondary-container">Enter your email address and we will send a secure reset link.</p>
          <label class="flex flex-col gap-gutter-xs">
            <span data-design-text-token="label-md" data-i18n="lbl_email" class="text-label-md text-on-surface dark:text-on-secondary">Email Address</span>
            <input type="email" required placeholder="aiko.sato@example.com" class="rounded border border-border dark:border-outline/40 bg-surface dark:bg-secondary px-3 py-2.5 text-body-md text-on-surface dark:text-on-secondary">
          </label>
          <button type="submit" data-i18n="btn_reset_link" class="w-full bg-primary text-on-primary py-3 rounded text-label-lg hover:opacity-90">Send Reset Link</button>
        </form>

        <!-- Reset Password -->
        <form id="tab-reset" hidden onsubmit="event.preventDefault();" class="auth-panel flex flex-col gap-gutter-md">
          <h1 data-design-text-token="headline-md" data-i18n="reset_title" class="font-headline text-headline-md text-on-surface dark:text-on-secondary">Reset Password</h1>
          <label class="flex flex-col gap-gutter-xs">
            <span data-design-text-token="label-md" data-i18n="lbl_new_pw" class="text-label-md text-on-surface dark:text-on-secondary">New Password</span>
            <input type="password" required placeholder="••••••••" class="rounded border border-border dark:border-outline/40 bg-surface dark:bg-secondary px-3 py-2.5 text-body-md text-on-surface dark:text-on-secondary">
          </label>
          <label class="flex flex-col gap-gutter-xs">
            <span data-design-text-token="label-md" data-i18n="lbl_conf_pw" class="text-label-md text-on-surface dark:text-on-secondary">Confirm New Password</span>
            <input type="password" required placeholder="••••••••" class="rounded border border-border dark:border-outline/40 bg-surface dark:bg-secondary px-3 py-2.5 text-body-md text-on-surface dark:text-on-secondary">
          </label>
          <button type="submit" data-i18n="btn_update_pw" class="w-full bg-primary text-on-primary py-3 rounded text-label-lg hover:opacity-90">Update Password</button>
        </form>

        <a href="../customer-home/CustomerHome.html" data-design-text-token="label-md" data-i18n="return_home" class="text-label-md text-on-surface-variant dark:text-secondary-container hover:text-primary dark:hover:text-accent text-center">← Return to Sushi House</a>
      </div>
    </div>
  </div>
  <script>
    var i18n = {
      en: {
        brand: 'Sushi House', promo_title: 'Private Tasting & Express Ordering',
        promo_desc: 'Save delivery addresses, reorder favorite omakase sets in one tap, and track every courier in real time.',
        tab_login: 'Sign In', tab_register: 'Register', tab_forgot: 'Forgot', tab_reset: 'Reset',
        login_title: 'Welcome Back', reg_title: 'Create Account', forgot_title: 'Forgot Password',
        forgot_desc: 'Enter your email address and we will send a secure reset link.', reset_title: 'Reset Password',
        lbl_email: 'Email Address', lbl_password: 'Password', lbl_name: 'Full Name', lbl_new_pw: 'New Password', lbl_conf_pw: 'Confirm New Password',
        btn_signin: 'Sign In', btn_create: 'Create Account', btn_reset_link: 'Send Reset Link', btn_update_pw: 'Update Password',
        return_home: '← Return to Sushi House'
      },
      ar: {
        brand: 'سوشي هاوس', promo_title: 'تذوق خاص وطلب سريع',
        promo_desc: 'احفظ عناوين التوصيل، أعد طلب تشكيلات الأوماكاسي المفضلة بلمسة واحدة، وتابع التوصيل لحظة بلحظة.',
        tab_login: 'تسجيل الدخول', tab_register: 'إنشاء حساب', tab_forgot: 'نسيت كلمة المرور', tab_reset: 'إعادة تعيين',
        login_title: 'مرحباً بعودتك', reg_title: 'إنشاء حساب جديد', forgot_title: 'استعادة كلمة المرور',
        forgot_desc: 'أدخل بريدك الإلكتروني وسنرسل لك رابطاً آمناً لإعادة تعيين كلمة المرور.', reset_title: 'تعيين كلمة مرور جديدة',
        lbl_email: 'البريد الإلكتروني', lbl_password: 'كلمة المرور', lbl_name: 'الاسم الكامل', lbl_new_pw: 'كلمة المرور الجديدة', lbl_conf_pw: 'تأكيد كلمة المرور',
        btn_signin: 'تسجيل الدخول', btn_create: 'إنشاء حساب', btn_reset_link: 'إرسال رابط الاستعادة', btn_update_pw: 'تحديث كلمة المرور',
        return_home: '← العودة إلى سوشي هاوس'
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
    function showAuthTab(id, btn) {
      document.querySelectorAll('.auth-panel').forEach(function (p) { p.hidden = true; });
      document.getElementById('tab-' + id).hidden = false;
      document.querySelectorAll('.auth-tab').forEach(function (b) {
        b.className = 'auth-tab px-3 py-1.5 rounded text-on-surface-variant dark:text-secondary-container hover:text-on-surface dark:hover:text-on-secondary text-label-md';
      });
      btn.className = 'auth-tab px-3 py-1.5 rounded bg-primary text-on-primary text-label-md';
    }
  </script>


</body></html>