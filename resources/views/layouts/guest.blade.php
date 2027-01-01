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
    <title>@yield('title', __('app.login')) — {{ __('app.app_name') }}</title>

   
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
                        brass: { 50: '#faf6f1', 100: '#f0e5d8', 200: '#e5d0b7', 300: '#d1ae85', 400: '#c1976a', 500: '#b58a5a', 600: '#8E633A', 700: '#76502E' },
                        success: { 50: '#eef6ef', 100: '#dcebdd', 500: '#4d8a5c', 600: '#397448', 700: '#2d603b' },
                        warning: { 50: '#fbf5e9', 100: '#f2e5c8', 500: '#b48635', 600: '#98702b', 700: '#795821' },
                        danger:  { 50: '#fbefed', 100: '#f4dcd8', 500: '#bc6257', 600: '#a64c42', 700: '#883c34' },
                    },
                    fontFamily: {
                        sans: ['"IBM Plex Sans Arabic"', 'system-ui', '-apple-system', '"Segoe UI"', 'Tahoma', 'sans-serif'],
                    },
                    borderRadius: {
                        sm: '6px', DEFAULT: '8px', md: '10px', lg: '13px', xl: '16px', '2xl': '20px', '3xl': '26px',
                    },
                },
            },
        };
    </script>

    <link rel="stylesheet" href="{{ asset('fonts/ibm-plex.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin-theme.css') }}">

    <style>
        body {
            font-family: 'IBM Plex Sans Arabic', system-ui, -apple-system, 'Segoe UI', Tahoma, sans-serif;
            -webkit-font-smoothing: antialiased;
        }
    </style>
</head>

<body class="min-h-screen bg-[#f5f3ec] text-ink-900">
    @yield('content')
</body>
</html>
