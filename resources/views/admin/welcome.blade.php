<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#090807">
    <title>THE GRAND LIBRARY — {{ __('app.app_name') }}</title>
    <link rel="stylesheet" href="{{ asset('fonts/ibm-plex.css') }}">
    <link rel="stylesheet" href="{{ asset('css/grand-library.css') }}">
    <script>document.documentElement.classList.add('gl-js');</script>
</head>
<body class="grand-library" data-locale="{{ app()->getLocale() }}">
    <main class="gl-scene" id="grandScene">
        <div class="gl-backdrop" aria-hidden="true"></div>
        <div class="gl-architecture" aria-hidden="true">
            <div class="gl-shelf gl-shelf-left"></div><div class="gl-shelf gl-shelf-right"></div>
            <div class="gl-columns"></div>
        </div>
        <div class="gl-light gl-light-one" aria-hidden="true"></div>
        <div class="gl-light gl-light-two" aria-hidden="true"></div>
        <div class="gl-grain" aria-hidden="true"></div>
        <div class="gl-dust" id="glDust" aria-hidden="true"></div>

        <header class="gl-topbar">
            <a class="gl-brand" href="{{ route('admin.welcome') }}" aria-label="The Grand Library">
                <span class="gl-brand-mark">G</span><span><strong>THE GRAND LIBRARY</strong><small>A WORLD BEYOND BOOKS</small></span>
            </a>
            <div class="gl-top-meta">
                <span class="gl-live"><i></i>{{ app()->getLocale() === 'ar' ? 'الجلسة نشطة' : 'SESSION ACTIVE' }}</span>
                <a class="gl-language" href="{{ route('language.switch', app()->getLocale() === 'ar' ? 'en' : 'ar') }}">{{ app()->getLocale() === 'ar' ? 'EN' : 'عربي' }}</a>
            </div>
        </header>

        <section class="gl-stage" aria-labelledby="glTitle">
            <div class="gl-book-world" id="glBookWorld" aria-hidden="true">
                <div class="gl-book gl-book-back gl-book-amber"><div class="gl-book-pages"></div><div class="gl-cover"><span>THE ART<br>OF KNOWING</span><i></i></div></div>
                <div class="gl-book gl-book-side gl-book-ivory"><div class="gl-book-pages"></div><div class="gl-cover"><span>ATLAS<br>OF IDEAS</span><i></i></div></div>
                <div class="gl-book gl-book-hero"><div class="gl-book-pages"></div><div class="gl-cover"><small>THE GRAND COLLECTION</small><span>THE<br>INFINITE<br>LIBRARY</span><i></i><em>VOL. MMXXVI</em></div></div>
                <div class="gl-book gl-book-front gl-book-brown"><div class="gl-book-pages"></div><div class="gl-cover"><span>WONDERS<br>OF THE WORLD</span><i></i></div></div>
                <div class="gl-book gl-book-mini"><div class="gl-book-pages"></div><div class="gl-cover"><span>POETRY</span></div></div>
            </div>

            <div class="gl-copy">
                <div class="gl-eyebrow"><span></span>{{ app()->getLocale() === 'ar' ? 'مساحة للمعرفة • منذ اللحظة الأولى' : 'A SPACE FOR KNOWLEDGE · EST. FOR THE CURIOUS' }}<span></span></div>
                <h1 id="glTitle">BEYOND <span>THE PAGES</span></h1>
                <p class="gl-subtitle">Every book opens a new universe.</p>
                <p class="gl-arabic">وراء كل كتاب... عالم ينتظر اكتشافه.</p>
                <div class="gl-rule"><span></span><b>✦</b><span></span></div>
            </div>

            <aside class="gl-welcome glass-panel" aria-label="Administrator welcome">
                <div class="gl-panel-head"><span class="gl-overline">{{ app()->getLocale() === 'ar' ? 'مساحة الإدارة' : 'ADMINISTRATOR ACCESS' }}</span><span class="gl-seal">✧</span></div>
                <p class="gl-greeting">{{ app()->getLocale() === 'ar' ? 'أهلاً بعودتك' : 'WELCOME BACK,' }}</p>
                <h2>{{ $administrator->name }}</h2>
                <p class="gl-message">{{ app()->getLocale() === 'ar' ? 'عالم مكتبتك بانتظارك. تابع رحلتك في إدارة المعرفة.' : 'Your library universe is waiting. Continue shaping a world of knowledge.' }}</p>
                <div class="gl-panel-divider"></div>
                <div class="gl-panel-foot">
                    <div><span>{{ app()->getLocale() === 'ar' ? 'التاريخ' : 'TODAY' }}</span><strong>{{ $welcomeDate }}</strong></div>
                    <div><span>{{ app()->getLocale() === 'ar' ? 'الحساب' : 'ACCOUNT' }}</span><strong>{{ $administrator->isAdmin() ? (app()->getLocale() === 'ar' ? 'مدير النظام' : 'Administrator') : (app()->getLocale() === 'ar' ? 'موظف' : 'Library Staff') }}</strong></div>
                </div>
                @if($canManageBooks || $canManageCategories)
                    <div class="gl-stats">
                        @if($canManageBooks)<div><strong>{{ number_format($booksCount) }}</strong><span>{{ app()->getLocale() === 'ar' ? 'كتاب' : 'BOOKS' }}</span></div>@endif
                        @if($canManageCategories)<div><strong>{{ number_format($categoriesCount) }}</strong><span>{{ app()->getLocale() === 'ar' ? 'تصنيف' : 'CATEGORIES' }}</span></div>@endif
                    </div>
                @endif
            </aside>

            <div class="gl-entry-wrap">
                <a href="{{ route('admin.dashboard') }}" class="gl-entry" id="glEnter">
                    <span class="gl-entry-text"><strong>ENTER THE LIBRARY</strong><small>ادخل إلى عالم المكتبة</small></span>
                    <span class="gl-entry-arrow" aria-hidden="true">↗</span>
                    <span class="gl-entry-sheen" aria-hidden="true"></span>
                </a>
                <p class="gl-entry-note">{{ app()->getLocale() === 'ar' ? 'رحلتك تبدأ من هنا' : 'YOUR NEXT CHAPTER STARTS HERE' }}</p>
            </div>
        </section>

        <footer class="gl-footer"><span>KNOWLEDGE HAS NO FINAL CHAPTER.</span><span>© {{ now()->year }} THE GRAND LIBRARY</span></footer>
        <div class="gl-transition" id="glTransition" aria-hidden="true"><span class="gl-transition-mark">G</span></div>
    </main>
    <script src="{{ asset('js/grand-library.js') }}" defer></script>
</body>
</html>
