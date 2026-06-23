<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover, maximum-scale=1, user-scalable=no">
    <meta name="theme-color" content="#059669">
    <title>@yield('title', config('app.name'))</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50:'#ecfdf5',100:'#d1fae5',200:'#a7f3d0',300:'#6ee7b7',
                            400:'#34d399',500:'#10b981',600:'#059669',700:'#047857',
                            800:'#065f46',900:'#064e3b',
                        },
                    },
                    fontFamily: { sans: ['Inter','system-ui','-apple-system','Segoe UI','sans-serif'] },
                    borderRadius: { '2.5xl':'1.25rem' },
                },
            },
        }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        html,body{ -webkit-tap-highlight-color:transparent; }
        body{ overscroll-behavior-y:none; }
        .no-select{ -webkit-user-select:none; user-select:none; }
        .safe-top{ padding-top:env(safe-area-inset-top); }
        .safe-bottom{ padding-bottom:env(safe-area-inset-bottom); }
        ::-webkit-scrollbar{ display:none; }
        .tap{ transition:transform .08s ease; }
        .tap:active{ transform:scale(.97); }
        @keyframes floatUp{ from{opacity:0;transform:translateY(8px)} to{opacity:1;transform:translateY(0)} }
        .rise{ animation:floatUp .35s ease both; }
    </style>
    @livewireStyles
</head>
<body class="h-full bg-slate-50 font-sans text-slate-800 antialiased no-select">
    @yield('body')
    @livewireScripts
</body>
</html>
