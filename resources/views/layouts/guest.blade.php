<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', __('app.login')) — {{ __('app.app_name') }}</title>

   
    <script src="{{ asset('vendor/tailwind.js') }}"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        ink: {
                            50: '#f7f6f0',
                            100: '#efeee5',
                            200: '#e1dfd3',
                            300: '#cbc8b9',
                            400: '#a6a28f',
                            500: '#777968',
                            600: '#5c695f',
                            700: '#40564b',
                            800: '#29483d',
                            900: '#183b32',
                            950: '#102720',
                        },
                        brass: { 50: '#faf7f0', 100: '#f1e9d8', 200: '#e4d4b5', 300: '#d1b98e', 400: '#bd9d6c', 500: '#a98555', 600: '#8e6d42', 700: '#725535' },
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
