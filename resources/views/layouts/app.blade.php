<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'uangku')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500&family=IBM+Plex+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <script>
        (() => {
            let theme = 'light';
            try { theme = localStorage.getItem('uangku-theme') || 'light'; } catch (_) {}
            document.documentElement.dataset.theme = theme;
            window.uangkuTheme = theme;
        })();
    </script>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root {
            color-scheme: light;
            --bg: #f7f4ee;
            --surface: #fdfbf7;
            --raised: #efe9df;
            --hairline: rgba(31, 27, 22, 0.10);
            --ink-1: #1f1b16;
            --ink-2: #5e554a;
            --ink-3: #7b7266;
            --accent: #15803d;
            --accent-ink: #ffffff;
            --pos: #16a34a;
            --neg: #dc2626;
            --pos-bg: #eef7f0;
            --neg-bg: #fdf1f1;
            --ease: cubic-bezier(0.22, 1, 0.36, 1);
        }
        :root[data-theme="dark"] {
            color-scheme: dark;
            --bg: #161513;
            --surface: #1c1a18;
            --raised: #262421;
            --hairline: rgba(239, 233, 222, 0.10);
            --ink-1: #efe9de;
            --ink-2: #aaa398;
            --ink-3: #8a847a;
            --accent: #4cc38a;
            --accent-ink: #12110f;
            --pos: #4cc38a;
            --neg: #e5484d;
            --pos-bg: #17261e;
            --neg-bg: #2a1819;
        }
        html { scroll-behavior: smooth; }
        body {
            font-family: 'IBM Plex Sans', system-ui, -apple-system, sans-serif;
            background-color: var(--bg);
            color: var(--ink-1);
            transition: background-color 220ms var(--ease), color 220ms var(--ease);
        }
        .font-mono-num {
            font-family: 'IBM Plex Mono', ui-monospace, monospace;
            font-variant-numeric: tabular-nums;
        }
        .tabular { font-variant-numeric: tabular-nums; }
        .surface {
            background-color: var(--surface);
            border: 1px solid var(--hairline);
            transition: background-color 220ms var(--ease), border-color 220ms var(--ease), box-shadow 220ms var(--ease);
        }
        .surface-raised {
            background-color: var(--raised);
            border: 1px solid var(--hairline);
            transition: background-color 220ms var(--ease), border-color 220ms var(--ease), transform 240ms var(--ease), box-shadow 240ms var(--ease);
        }
        .card-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px -8px rgba(0, 0, 0, 0.12);
        }
        .ctrl {
            background-color: var(--surface);
            color: var(--ink-1);
            border: 1px solid var(--hairline);
            border-radius: 8px;
            transition: border-color 180ms var(--ease), background-color 180ms var(--ease), box-shadow 180ms var(--ease);
        }
        .ctrl:hover { border-color: color-mix(in srgb, var(--ink-3) 45%, transparent); }
        .ctrl:focus {
            outline: 2px solid var(--accent);
            outline-offset: 1px;
        }
        button, [role="button"], summary, a { touch-action: manipulation; }
        .btn-primary, .btn-accent, .btn-ghost {
            transition: opacity 180ms var(--ease), background-color 180ms var(--ease), color 180ms var(--ease), border-color 180ms var(--ease), transform 140ms var(--ease);
        }
        .btn-primary {
            background-color: var(--ink-1);
            color: var(--surface);
            border-radius: 8px;
        }
        .btn-primary:hover { opacity: 0.88; }
        .btn-primary:active { transform: scale(0.97); }
        .btn-accent {
            background-color: var(--accent);
            color: var(--accent-ink);
            border-radius: 8px;
        }
        .btn-accent:hover { opacity: 0.9; }
        .btn-accent:active { transform: scale(0.97); }
        .btn-ghost {
            background-color: transparent;
            color: var(--ink-2);
            border: 1px solid var(--hairline);
            border-radius: 8px;
        }
        .btn-ghost:hover {
            background-color: var(--raised);
            color: var(--ink-1);
        }
        .btn-ghost:active { transform: scale(0.97); }

        @keyframes fadeSlideIn {
            from { opacity: 0; transform: translateY(-6px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes barGrow {
            from { transform: scaleX(0); }
            to { transform: scaleX(1); }
        }
        .animate-in { animation: fadeSlideIn 260ms var(--ease) both; }
        .bar-fill { transform-origin: left; }
        tbody tr { transition: background-color 180ms var(--ease); }
        tbody tr:hover { background-color: color-mix(in srgb, var(--raised) 55%, transparent); }

        @keyframes backdropFade {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        dialog[open]::backdrop {
            background: rgba(18, 17, 15, 0.48);
            backdrop-filter: blur(4px);
            animation: backdropFade 280ms var(--ease) both;
        }

        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }
    </style>
</head>
<body class="min-h-screen antialiased">
    @auth
    <nav class="border-b" style="background-color: var(--surface); border-color: var(--hairline);">
        <div class="mx-auto flex h-14 max-w-6xl items-center justify-between px-4 sm:px-6">
            <a href="{{ route('dashboard') }}" class="text-base font-medium tracking-tight" style="color: var(--ink-1);">
                uangku
            </a>
            <div class="flex items-center gap-3 text-sm">
                <span class="hidden sm:inline" style="color: var(--ink-2);">{{ auth()->user()->name }}</span>
                <button type="button" id="themeToggle" class="btn-ghost inline-flex h-8 items-center gap-2 px-3 text-xs font-medium" aria-label="Ganti tema">
                    <svg id="iconMoon" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg>
                    <svg id="iconSun" class="hidden h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/></svg>
                    <span id="themeToggleLabel">Gelap</span>
                </button>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn-ghost h-8 px-3 text-xs font-medium">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </nav>
    @else
    <div class="mx-auto flex max-w-5xl justify-end px-4 pt-6 sm:px-6">
        <button type="button" id="themeToggle" class="btn-ghost inline-flex h-8 items-center gap-2 px-3 text-xs font-medium" aria-label="Ganti tema">
            <svg id="iconMoon" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg>
            <svg id="iconSun" class="hidden h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/></svg>
            <span id="themeToggleLabel">Gelap</span>
        </button>
    </div>
    @endauth

    <main class="mx-auto max-w-6xl px-4 py-6 sm:px-6">
        @if (session('success'))
            <div class="animate-in mb-6 rounded-lg px-4 py-3 text-sm" style="background-color: var(--pos-bg); color: var(--pos); border: 1px solid var(--hairline);">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="animate-in mb-6 rounded-lg px-4 py-3 text-sm" style="background-color: var(--neg-bg); color: var(--neg); border: 1px solid var(--hairline);">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.7/dist/gsap.min.js"></script>
    <script>
        (() => {
            const root = document.documentElement;
            const button = document.getElementById('themeToggle');
            const label = document.getElementById('themeToggleLabel');
            const iconMoon = document.getElementById('iconMoon');
            const iconSun = document.getElementById('iconSun');
            const syncUi = () => {
                const isDark = root.dataset.theme === 'dark';
                if (label) label.textContent = isDark ? 'Terang' : 'Gelap';
                if (iconMoon) iconMoon.classList.toggle('hidden', isDark);
                if (iconSun) iconSun.classList.toggle('hidden', !isDark);
            };
            syncUi();
            button?.addEventListener('click', () => {
                const next = root.dataset.theme === 'dark' ? 'light' : 'dark';
                root.dataset.theme = next;
                window.uangkuTheme = next;
                try { localStorage.setItem('uangku-theme', next); } catch (_) {}
                syncUi();
                window.dispatchEvent(new CustomEvent('uangku-theme-change', { detail: next }));
            });

            const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches || typeof gsap === 'undefined';

            const closeDetails = (details) => {
                const content = details.querySelector('summary ~ *');
                if (reduced || !content || !details.open) {
                    details.removeAttribute('open');
                    return;
                }
                gsap.killTweensOf(content);
                content.style.overflow = 'hidden';
                gsap.to(content, {
                    height: 0,
                    opacity: 0,
                    duration: 0.22,
                    ease: 'power2.inOut',
                    onComplete: () => {
                        details.removeAttribute('open');
                        gsap.set(content, { clearProps: 'height,opacity,overflow' });
                    }
                });
            };

            const openDetails = (details) => {
                const content = details.querySelector('summary ~ *');
                details.setAttribute('open', '');
                if (reduced || !content) return;
                gsap.killTweensOf(content);
                content.style.overflow = 'hidden';
                gsap.fromTo(content,
                    { height: 0, opacity: 0 },
                    {
                        height: 'auto',
                        opacity: 1,
                        duration: 0.32,
                        ease: 'power3.out',
                        onComplete: () => gsap.set(content, { clearProps: 'height,overflow' })
                    }
                );
            };

            document.querySelectorAll('details > summary').forEach((summary) => {
                summary.addEventListener('click', (e) => {
                    e.preventDefault();
                    const details = summary.parentElement;
                    details.open ? closeDetails(details) : openDetails(details);
                });
            });

            if (!reduced) {
                const revealObserver = new IntersectionObserver((entries, obs) => {
                    entries.forEach((entry) => {
                        if (!entry.isIntersecting) return;
                        const el = entry.target;
                        obs.unobserve(el);

                        if (el.hasAttribute('data-stagger')) {
                            gsap.fromTo(el.children,
                                { y: 28, opacity: 0, scale: 0.96 },
                                { y: 0, opacity: 1, scale: 1, duration: 0.65, stagger: 0.075, ease: 'power3.out', clearProps: 'transform,opacity' }
                            );
                        } else {
                            gsap.fromTo(el,
                                { y: 32, opacity: 0, scale: 0.98 },
                                { y: 0, opacity: 1, scale: 1, duration: 0.7, ease: 'power3.out', clearProps: 'transform,opacity' }
                            );
                        }

                        const bars = el.querySelectorAll('.bar-fill');
                        if (bars.length) {
                            gsap.fromTo(bars,
                                { scaleX: 0 },
                                { scaleX: 1, duration: 0.85, stagger: 0.07, delay: 0.15, ease: 'power3.out', clearProps: 'transform' }
                            );
                        }
                    });
                }, { threshold: 0.05 });

                document.querySelectorAll('[data-scroll-reveal], [data-stagger]').forEach((el) => {
                    gsap.set(el.hasAttribute('data-stagger') ? el.children : el, { opacity: 0 });
                    revealObserver.observe(el);
                });
            }

            window.uangkuMotion = {
                closeDetails,
                openDialog: (dialog) => {
                    if (reduced) {
                        dialog.showModal();
                        return;
                    }
                    gsap.killTweensOf(dialog);
                    gsap.set(dialog, { opacity: 0, y: 28, scale: 0.92 });
                    dialog.showModal();
                    gsap.to(dialog, {
                        opacity: 1,
                        y: 0,
                        scale: 1,
                        duration: 0.42,
                        ease: 'power3.out',
                        clearProps: 'transform,opacity'
                    });
                },
                closeDialog: (dialog) => {
                    if (reduced || !dialog.open) {
                        dialog.close();
                        return;
                    }
                    gsap.killTweensOf(dialog);
                    gsap.to(dialog, {
                        opacity: 0,
                        y: 16,
                        scale: 0.94,
                        duration: 0.24,
                        ease: 'power2.in',
                        onComplete: () => {
                            dialog.close();
                            gsap.set(dialog, { clearProps: 'transform,opacity' });
                        }
                    });
                }
            };
        })();
    </script>
</body>
</html>
