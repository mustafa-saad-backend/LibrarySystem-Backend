<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script>
        (() => {
            let theme = 'light';
            try { theme = localStorage.getItem('library-theme') || 'light'; } catch (_) {}
            document.documentElement.dataset.theme = theme === 'dark' ? 'dark' : 'light';
        })();
    </script>

    <meta name="theme-color" content="#202629">
    <title>@yield('title', __('app.admin_panel')) — {{ __('app.app_name') }}</title>

    <script src="{{ asset('vendor/tailwind.js') }}"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        ink: {
                            50: '#f6f5f2',
                            100: '#eeece7',
                            200: '#e0ddd6',
                            300: '#cbc7bf',
                            400: '#a7a29a',
                            500: '#6B7071',
                            600: '#5e6365',
                            700: '#474d50',
                            800: '#30373a',
                            900: '#202629',
                            950: '#15191b',
                        },
                        brass: {
                            50: '#faf6f1',
                            100: '#f0e5d8',
                            200: '#e5d0b7',
                            300: '#d1ae85',
                            400: '#c1976a',
                            500: '#b58a5a',
                            600: '#8E633A',
                            700: '#76502E',
                        },
                        success: {
                            50: '#eef6ef',
                            100: '#dcebdd',
                            500: '#4d8a5c',
                            600: '#397448',
                            700: '#2d603b'
                        },
                        warning: {
                            50: '#fbf5e9',
                            100: '#f2e5c8',
                            500: '#b48635',
                            600: '#98702b',
                            700: '#795821'
                        },
                        danger: {
                            50: '#fbefed',
                            100: '#f4dcd8',
                            500: '#bc6257',
                            600: '#a64c42',
                            700: '#883c34'
                        },
                    },
                    fontFamily: {
                        sans: ['"IBM Plex Sans Arabic"', 'system-ui', '-apple-system', '"Segoe UI"', 'Tahoma',
                            'sans-serif'
                        ],
                    },
                    borderRadius: {
                        sm: '6px',
                        DEFAULT: '8px',
                        md: '10px',
                        lg: '13px',
                        xl: '16px',
                        '2xl': '20px',
                        '3xl': '26px',
                    },
                    boxShadow: {
                        card: '0 2px 12px rgba(25, 29, 31, 0.045)',
                        soft: '0 12px 34px rgba(25, 29, 31, 0.075)',
                        pop: '0 18px 45px rgba(16, 19, 21, 0.20)',
                    },
                },
            },
        };
    </script>

    <link rel="stylesheet" href="{{ asset('fonts/ibm-plex.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin-theme.css') }}">
    <style>
        :root {
            color-scheme: light;
            --library-paper: #f4f3f0;
            --library-surface: #fffefa;
            --library-border: #e2ded8;
            --library-text: #202629;
            --library-muted: #6B7071;
            --library-sidebar: #202427;
            --library-accent: #b58a5a;
        }

        html {
            -webkit-text-size-adjust: 100%;
            scroll-behavior: smooth;
        }

        body {
            min-width: 320px;
            font-family: 'IBM Plex Sans Arabic', system-ui, -apple-system, 'Segoe UI', Tahoma, sans-serif;
            background: var(--library-paper);
            color: var(--library-text);
            -webkit-font-smoothing: antialiased;
            text-rendering: optimizeLegibility;
        }

        ::selection {
            background: #e5d0b7;
            color: #202629;
        }

        ::-webkit-scrollbar {
            width: 9px;
            height: 9px;
        }

        ::-webkit-scrollbar-track {
            background: transparent;
        }

        ::-webkit-scrollbar-thumb {
            background: #c5c1ba;
            border: 2px solid var(--library-paper);
            border-radius: 999px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #a7a29a;
        }

        button,
        a,
        input,
        select,
        textarea {
            -webkit-tap-highlight-color: transparent;
        }

        button:focus-visible,
        a:focus-visible,
        input:focus-visible,
        select:focus-visible,
        textarea:focus-visible {
            outline: 3px solid rgba(181, 138, 90, .34);
            outline-offset: 2px;
        }

        main table {
            border-collapse: separate;
            border-spacing: 0;
        }

        main table thead th {
            letter-spacing: .015em;
            white-space: nowrap;
        }

        main table tbody tr:last-child td {
            border-bottom: 0;
        }

        main input:not([type="checkbox"]):not([type="radio"]),
        main select,
        main textarea {
            border-radius: 10px;
            transition: border-color .16s ease, box-shadow .16s ease, background-color .16s ease;
        }

        main input:not([type="checkbox"]):not([type="radio"]):focus,
        main select:focus,
        main textarea:focus {
            border-color: #b58a5a;
            box-shadow: 0 0 0 3px rgba(181, 138, 90, .12);
            outline: none;
        }

        .library-sidebar-pattern {
            background-image: radial-gradient(rgba(255, 255, 255, .075) .8px, transparent .8px);
            background-size: 18px 18px;
        }

        .library-nav-link {
            position: relative;
            isolation: isolate;
        }

        .library-nav-link::before {
            content: '';
            position: absolute;
            inset-block: 10px;
            inset-inline-start: 0;
            width: 3px;
            border-radius: 999px;
            background: var(--library-accent);
            opacity: 0;
            transform: scaleY(.45);
            transition: opacity .18s ease, transform .18s ease;
        }

        .library-nav-link.is-active::before {
            opacity: 1;
            transform: scaleY(1);
        }

        @media (prefers-reduced-motion: reduce) {

            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
                animation-duration: .01ms !important;
            }
        }
    </style>
</head>

<body class="bg-[#F4F3F0] text-ink-900">

    @php
        $currentUser = auth()->user();
        $links = [
            [
                'route' => 'admin.dashboard',
                'pattern' => 'admin.dashboard',
                'icon' => 'home',
                'label' => __('app.nav_dashboard'),
            ],
        ];

        if ($currentUser->isAdmin() || $currentUser->hasPermission('categories')) {
            $links[] = [
                'route' => 'admin.categories.index',
                'pattern' => 'admin.categories.*',
                'icon' => 'tag',
                'label' => __('app.nav_categories'),
            ];
        }
        if ($currentUser->isAdmin() || $currentUser->hasPermission('books')) {
            $links[] = [
                'route' => 'admin.books.index',
                'pattern' => 'admin.books.*',
                'icon' => 'book',
                'label' => __('app.nav_books'),
            ];
        }
        if ($currentUser->isAdmin() || $currentUser->hasPermission('orders')) {
            $links[] = [
                'route' => 'admin.orders.index',
                'pattern' => 'admin.orders.*',
                'icon' => 'bag',
                'label' => __('app.nav_orders'),
            ];
        }
        // Library AI appears only for authorized staff.
        if (
            $currentUser->isAdmin() ||
            $currentUser->hasPermission('books') ||
            $currentUser->hasPermission('categories') ||
            $currentUser->hasPermission('orders')
        ) {
            $links[] = [
                'route' => 'admin.ai.index',
                'pattern' => 'admin.ai.*',
                'icon' => 'chart',
                'label' => __('app.nav_ai'),
            ];
        }
        if ($currentUser->isAdmin()) {
            $links[] = [
                'route' => 'admin.users.index',
                'pattern' => 'admin.users.*',
                'icon' => 'users',
                'label' => __('app.nav_users'),
            ];
            $links[] = [
                'route' => 'admin.employees.index',
                'pattern' => 'admin.employees.*',
                'icon' => 'users',
                'label' => __('app.nav_employees'),
            ];
        }
        $links[] = [
            'route' => 'admin.notifications.index',
            'pattern' => 'admin.notifications.*',
            'icon' => 'bell',
            'label' => __('app.nav_notifications'),
        ];
    @endphp

    <div class="flex min-h-screen">
        {{-- القائمة الجانبية --}}
        <aside id="sidebar"
            class="library-sidebar-pattern fixed inset-y-0 z-40 flex w-[278px] shrink-0 flex-col overflow-hidden bg-[#202427] text-white shadow-pop transition-transform duration-300 ease-out max-lg:-translate-x-full max-lg:rtl:translate-x-full lg:sticky lg:top-0 lg:h-screen">
            <div class="pointer-events-none absolute -end-24 -top-24 h-64 w-64 rounded-full border border-white/[0.07]">
            </div>
            <div class="pointer-events-none absolute -end-10 -top-10 h-36 w-36 rounded-full border border-white/[0.06]">
            </div>

            <div class="relative flex h-[88px] items-center gap-3 border-b border-white/10 px-6">
                <div
                    class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-[#D1AE85] text-[#202629] shadow-lg shadow-black/10">
                    <x-icon name="book-open" class="h-6 w-6" />
                </div>
                <div class="min-w-0">
                    <p class="truncate text-[15px] font-bold tracking-tight text-white">{{ __('app.app_name') }}</p>
                    <p class="mt-0.5 truncate text-[11px] font-medium text-[#AEB4B5]">{{ __('app.admin_panel') }}</p>
                </div>
            </div>

            <div class="relative px-6 pb-2 pt-7">
                <p class="text-[10px] font-semibold tracking-[.18em] text-[#92999B]">{{ __('app.admin_panel') }}</p>
            </div>

            <nav class="relative flex-1 space-y-1 overflow-y-auto px-3 pb-5">
                @foreach ($links as $link)
                    @php $active = request()->routeIs($link['pattern']); @endphp
                    <a href="{{ route($link['route']) }}" @class([
                        'library-nav-link group flex items-center gap-3 rounded-xl px-3.5 py-3 text-[13px] font-medium transition-all duration-200',
                        'is-active bg-white/[0.13] text-white shadow-inner shadow-white/[0.025]' => $active,
                        'text-[#CFD3D2] hover:bg-white/[0.075] hover:text-white' => !$active,
                    ])>
                        <span @class([
                            'flex h-9 w-9 shrink-0 items-center justify-center rounded-xl transition-colors',
                            'bg-[#D1AE85] text-[#202629]' => $active,
                            'bg-white/[0.075] text-[#AEB4B5] group-hover:bg-white/[0.12] group-hover:text-white' => !$active,
                        ])>
                            <x-icon :name="$link['icon']" class="h-[17px] w-[17px]" />
                        </span>
                        <span class="min-w-0 flex-1 truncate">{{ $link['label'] }}</span>
                        @if ($link['route'] === 'admin.notifications.index' && $unreadNotificationsCount > 0)
                            <span
                                class="inline-flex h-[22px] min-w-[22px] items-center justify-center rounded-full bg-[#c98270] px-1.5 text-[10px] font-bold text-white shadow-sm">
                                {{ $unreadNotificationsCount }}
                            </span>
                        @elseif ($active)
                            <span class="h-1.5 w-1.5 rounded-full bg-[#D1AE85]"></span>
                        @endif
                    </a>
                @endforeach
            </nav>

            <div class="relative border-t border-white/10 px-4 pb-5 pt-4">
                <div class="mb-4 flex items-center gap-3 rounded-2xl border border-white/10 bg-white/[0.06] p-3">
                    <div
                        class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full border border-[#d7c19a]/50 bg-[#D1AE85]/15 text-sm font-bold text-[#E4C9A8]">
                        {{ mb_substr($currentUser->name ?? '؟', 0, 1) }}
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-xs font-semibold text-white">{{ $currentUser->name }}</p>
                        <p class="mt-0.5 truncate text-[10px] text-[#AEB4B5]">
                            {{ $currentUser->isAdmin() ? __('app.role_admin') : __('app.role_employee') }}</p>
                    </div>
                </div>

                <div class="mb-3 flex gap-1 rounded-xl bg-black/15 p-1 text-[11px]">
                    <a href="{{ route('language.switch', 'ar') }}"
                        @class([
                            'flex-1 rounded-lg px-2 py-2 text-center font-medium transition-colors',
                            'bg-[#E5D0B7] text-[#202629] shadow-sm' => app()->getLocale() === 'ar',
                            'text-[#CFD3D2] hover:bg-white/10 hover:text-white' =>
                                app()->getLocale() !== 'ar',
                        ])>{{ __('app.arabic') }}</a>
                    <a href="{{ route('language.switch', 'en') }}"
                        @class([
                            'flex-1 rounded-lg px-2 py-2 text-center font-medium transition-colors',
                            'bg-[#E5D0B7] text-[#202629] shadow-sm' => app()->getLocale() === 'en',
                            'text-[#CFD3D2] hover:bg-white/10 hover:text-white' =>
                                app()->getLocale() !== 'en',
                        ])>{{ __('app.english') }}</a>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="flex w-full items-center gap-3 rounded-xl px-3.5 py-2.5 text-xs font-medium text-[#d4d9d2] transition-colors hover:bg-[#9d554b]/20 hover:text-white">
                        <x-icon name="logout" class="h-[17px] w-[17px]" />
                        {{ __('app.logout') }}
                    </button>
                </form>
            </div>
        </aside>

        <div id="sidebar-overlay" class="fixed inset-0 z-30 hidden bg-[#15191b]/60 backdrop-blur-[2px] lg:hidden"
            onclick="toggleSidebar()"></div>

        {{-- مساحة العمل --}}
        <div class="flex min-w-0 flex-1 flex-col">
            <header
                class="sticky top-0 z-20 flex h-[76px] items-center gap-3 border-b border-[#E2DED8] bg-[#fffefa]/95 px-4 backdrop-blur-xl sm:px-6 lg:px-9">
                <button type="button" onclick="toggleSidebar()"
                    class="rounded-xl border border-[#E2DED8] bg-white p-2.5 text-ink-700 shadow-card transition-colors hover:bg-ink-50 lg:hidden"
                    aria-label="{{ __('app.admin_panel') }}">
                    <x-icon name="menu" class="h-5 w-5" />
                </button>

                <div class="min-w-0 flex-1">
                    <p class="truncate text-[10px] font-semibold tracking-[.12em] text-ink-500">
                        {{ __('app.app_name') }}</p>
                    <p class="mt-0.5 truncate text-sm font-bold text-ink-900">@yield('title', __('app.admin_panel'))</p>
                </div>

                <button id="theme-toggle" type="button"
                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-[#e2ded8] bg-white text-ink-700 shadow-card transition-colors hover:border-brass-400 hover:text-ink-900"
                    aria-label="{{ app()->getLocale() === 'ar' ? 'تبديل المظهر' : 'Toggle theme' }}"
                    title="{{ app()->getLocale() === 'ar' ? 'تبديل المظهر' : 'Toggle theme' }}" aria-pressed="false">
                    <span data-theme-icon="light"><x-icon name="moon" class="h-[18px] w-[18px]" /></span>
                    <span data-theme-icon="dark" class="hidden"><x-icon name="sun" class="h-[18px] w-[18px]" /></span>
                </button>

                <a href="{{ route('admin.notifications.index') }}"
                    class="relative flex h-10 w-10 items-center justify-center rounded-xl border border-[#E2DED8] bg-white text-ink-700 shadow-card transition-all hover:-translate-y-0.5 hover:border-[#c9b58e] hover:text-ink-900"
                    title="{{ __('app.nav_notifications') }}" aria-label="{{ __('app.nav_notifications') }}">
                    <x-icon name="bell" class="h-[18px] w-[18px]" />
                    @if ($unreadNotificationsCount > 0)
                        <span class="absolute end-2 top-2 h-2 w-2 rounded-full bg-[#bd675b] ring-2 ring-white"></span>
                    @endif
                </a>

                <div class="hidden h-9 items-center gap-2.5 border-s border-[#E2DED8] ps-4 sm:flex">
                    <div
                        class="flex h-9 w-9 items-center justify-center rounded-full bg-[#E8E0D6] text-xs font-bold text-ink-900">
                        {{ mb_substr($currentUser->name ?? '؟', 0, 1) }}
                    </div>
                    <div class="max-w-[150px] min-w-0">
                        <p class="truncate text-xs font-semibold text-ink-900">{{ $currentUser->name }}</p>
                        <p class="mt-0.5 truncate text-[10px] text-ink-500">
                            {{ $currentUser->isAdmin() ? __('app.role_admin') : __('app.role_employee') }}</p>
                    </div>
                </div>
            </header>

            <main class="flex-1 px-4 py-6 sm:px-6 sm:py-8 lg:px-9 lg:py-9">
                <div class="mx-auto w-full max-w-[1480px] space-y-6">
                    <x-alert type="success" />
                    <x-alert type="error" />
                    @yield('content')
                </div>
            </main>

            <footer class="border-t border-[#E2DED8] bg-[#fffefa]/70 px-6 py-4 text-center text-[11px] text-ink-500">
                {{ __('app.app_name') }} <span class="mx-1 text-brass-500">·</span> {{ __('app.admin_panel') }}
            </footer>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            if (!sidebar || !overlay) return;
            sidebar.classList.toggle('max-lg:-translate-x-full');
            sidebar.classList.toggle('max-lg:rtl:translate-x-full');
            overlay.classList.toggle('hidden');
            document.body.classList.toggle('overflow-hidden', !overlay.classList.contains('hidden'));
        }

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                const overlay = document.getElementById('sidebar-overlay');
                if (overlay && !overlay.classList.contains('hidden')) toggleSidebar();
            }
        });

        window.addEventListener('resize', function() {
            if (window.innerWidth >= 1024) {
                const sidebar = document.getElementById('sidebar');
                const overlay = document.getElementById('sidebar-overlay');
                if (sidebar) {
                    sidebar.classList.add('max-lg:-translate-x-full');
                    sidebar.classList.add('max-lg:rtl:translate-x-full');
                }
                if (overlay) overlay.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            }
        });

        (function () {
            const root = document.documentElement;
            const toggle = document.getElementById('theme-toggle');
            const syncThemeControl = () => {
                const isDark = root.dataset.theme === 'dark';
                const lightIcon = document.querySelector('[data-theme-icon="light"]');
                const darkIcon = document.querySelector('[data-theme-icon="dark"]');
                if (lightIcon) lightIcon.classList.toggle('hidden', isDark);
                if (darkIcon) darkIcon.classList.toggle('hidden', !isDark);
                if (toggle) toggle.setAttribute('aria-pressed', String(isDark));
            };
            syncThemeControl();
            if (toggle) {
                toggle.addEventListener('click', () => {
                    const nextTheme = root.dataset.theme === 'dark' ? 'light' : 'dark';
                    root.dataset.theme = nextTheme;
                    try { localStorage.setItem('library-theme', nextTheme); } catch (_) {}
                    syncThemeControl();
                });
            }
        })();

        // Load the single decorative dashboard video only when its hero enters view.
        (function () {
            const video = document.querySelector('[data-background-video]');
            if (!video || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
            const loadVideo = () => {
                const source = video.querySelector('source[data-src]');
                if (!source || source.src) return;
                source.src = source.dataset.src;
                video.load();
                const playAttempt = video.play();
                if (playAttempt && typeof playAttempt.catch === 'function') playAttempt.catch(() => {});
            };
            if ('IntersectionObserver' in window) {
                const observer = new IntersectionObserver((entries) => {
                    if (entries.some(entry => entry.isIntersecting)) {
                        loadVideo();
                        observer.disconnect();
                    }
                }, { rootMargin: '160px' });
                observer.observe(video);
            } else {
                loadVideo();
            }
        })();
    </script>
</body>

</html>
