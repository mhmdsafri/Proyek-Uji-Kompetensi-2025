<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Use same base font as public pages (Bootstrap-like system stack) -->
        <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&display=swap" rel="stylesheet">
        <style>
            :root{
                --base-font: system-ui, -apple-system, "Segoe UI", Roboto, Helvetica, Arial, "Noto Sans", "Liberation Sans", "Apple Color Emoji", "Segoe UI Emoji";
                --brown:#8b5e3c; --black:#0b0b0b; --latte:#f4ece6; --latte-2:#faf5f1;
            }
            html, body, input, button, select, textarea { font-family: var(--base-font); }
            /* Soft neutral background for the whole page */
            .page-bg{ background: linear-gradient(115deg, #ffffff 0%, #fff7f0 35%, #f0e2d6 65%, #b48056 100%); }

            /* Full-bleed hero background with right floating card */
            .login-shell{ position:relative; width: 100%; max-width: 1100px; min-height: 580px; display:flex; align-items:center; justify-content:flex-end; border-radius: 18px; overflow: hidden; box-shadow: 0 12px 30px rgba(0,0,0,.18); background: linear-gradient(110deg, #ffffff 5%, #fff7f0 35%, #f6eadf 60%, #c7976e 90%); }
            .hero-overlay{ display:none; }
            .login-left h2{ font-size: 26px; font-weight: 800; letter-spacing:.4px; margin-bottom: 8px; }
            .login-left p{ opacity:.95; line-height:1.6; }
            .login-left::after{ display:none; }

            /* (optional) stacked images — disabled for now for reliability */
            .stack-hero, .stack-hero.secondary, .stack-hero.third, .stack-hero.fourth{ display:none; }

            .login-right{ position:relative; z-index:2; flex: 0 0 520px; display:flex; align-items:center; justify-content:center; padding: 32px 40px; margin-right: 26px; }
            /* left illustration/photo */
            .scene-left{ position:absolute; inset:0 auto 0 0; width:55%; background-position:center left; background-size:cover; background-repeat:no-repeat; z-index:1; }
            .scene-mask{ position:absolute; inset:0; background: linear-gradient(90deg, rgba(255,255,255,1) 0%, rgba(255,247,240,0.85) 40%, rgba(246,234,223,0.35) 70%, rgba(199,151,110,0.00) 100%); z-index:2; pointer-events:none; }
            .login-panel{ width:100%; max-width: 520px; background: linear-gradient(180deg, #d0a276, #8b5e3c); border-radius: 28px; padding: 28px 28px 22px; box-shadow: 0 18px 40px rgba(0,0,0,.18); position: relative; }
            .login-panel::after{ content:""; position:absolute; right:-10px; top:12px; width:6px; height:85%; border-radius: 999px; background: rgba(0,0,0,.08); filter: blur(1px); }
            .login-content{ width:100%; max-width: 420px; margin: 0 auto; }
            .login-card{ background: transparent; color:#ffffff; border-radius: 0; padding: 0; box-shadow: none; }
            .form-heading{ text-align:center; margin-bottom: 18px; }
            .form-heading h1{ color:#ffffff; font-size:28px; font-weight:800; margin:0; }
            .form-heading small{ color:#f8e4d2; font-weight:600; letter-spacing:.3px; }

            /* Inputs with icons in pills */
            .input-group{ position: relative; margin-bottom: 12px; }
            .input-group .icon{ position:absolute; left:18px; top:50%; transform: translateY(-50%); color: var(--brown); pointer-events: none; width:28px; text-align:center; }
            .input-group .icon img{ display:block; width:20px; height:20px; object-fit:contain; margin:0 auto; filter: invert(31%) sepia(14%) saturate(1012%) hue-rotate(349deg) brightness(95%) contrast(88%); }
            .input-rounded{ border-radius: 9999px !important; height: 46px !important; padding-left: 20px; width:100%; border:2px solid rgba(255,255,255,.65); background: #ffffff; box-shadow: 0 3px 10px rgba(0,0,0,.08); color:#1f2937; }
            .input-rounded::placeholder{ color:#6b7280; }
            .input-rounded:focus{ outline:none; box-shadow: 0 0 0 3px rgba(255,255,255,.35); border-color:#ffffff; }

            /* Primary button: brown → white gradient */
            .primary-btn{ background: linear-gradient(90deg, #8b5e3c 0%, #dcb997 55%, #ffffff 100%); border:0; color:#ffffff; padding-inline: 18px; border-radius: 999px; height:44px; box-shadow: 0 6px 0 rgba(0,0,0,.15); transition: filter .2s ease, transform .05s ease; }
            .primary-btn:hover{ filter: brightness(1.05); }
            .primary-btn:active{ transform: translateY(1px); box-shadow: 0 4px 0 rgba(0,0,0,.15); }
            .brand-script{ font-family:'Great Vibes', cursive; font-size: 1.8rem; color:#ffffff; text-shadow: 0 2px 10px rgba(0,0,0,.35); }
            .brand-script-dark{ font-family:'Great Vibes', cursive; font-size: 1.8rem; color:#8b5e3c; text-shadow: 0 1px 0 rgba(255,255,255,.6); }
            .copyright{ text-align:center; color:#6b7280; font-size: 12px; margin-top: 18px; }
        </style>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="text-gray-900 antialiased page-bg">
        <div class="min-h-screen w-full flex items-center justify-center p-4">
            <div class="login-shell">
                <div class="scene-left" style="background-image:url('https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?q=80&w=1600&auto=format&fit=crop');"></div>
                <div class="scene-mask"></div>
                <div class="login-right">
                    <div class="login-panel">
                        <div class="login-content">
                            <div class="login-card">
                                {{ $slot }}
                            </div>
                            <div class="copyright">Copyright © {{ date('Y') }} CaffeCoffe. All rights reserved.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </body>
    </html>
