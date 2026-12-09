@font-face {
    font-family: 'Space Grotesk';
    font-style: normal;
    font-weight: 500 700;
    font-display: swap;
    src: url('{{ asset('fonts/space-grotesk-latin.woff2') }}') format('woff2');
    unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+2074-2079, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD;
}

@font-face {
    font-family: 'Inter';
    font-style: normal;
    font-weight: 400 700;
    font-display: swap;
    src: url('{{ asset('fonts/inter-latin.woff2') }}') format('woff2');
    unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+2074-2079, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD;
}

@font-face {
    font-family: 'IBM Plex Mono';
    font-style: normal;
    font-weight: 400;
    font-display: swap;
    src: url('{{ asset('fonts/ibm-plex-mono-400-latin.woff2') }}') format('woff2');
    unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+2074-2079, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD;
}

@font-face {
    font-family: 'IBM Plex Mono';
    font-style: normal;
    font-weight: 500;
    font-display: swap;
    src: url('{{ asset('fonts/ibm-plex-mono-500-latin.woff2') }}') format('woff2');
    unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+2074-2079, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD;
}

:root,
[data-theme="dark"] {
    --bg: #09090B;
    --bg-elevated: #111115;
    --bg-subtle: #18181F;
    --bg-glass: rgba(9, 9, 11, 0.76);
    --border: rgba(255, 255, 255, 0.08);
    --border-strong: rgba(255, 255, 255, 0.16);
    --highlight-top: rgba(255, 255, 255, 0.06);
    --text: #F4F4F6;
    --text-secondary: #A1A1AA;
    --text-muted: #71717A;
    --accent: #818CF8;
    --accent-strong: #6366F1;
    --accent-hover: #7579F5;
    --accent-soft: rgba(129, 140, 248, 0.12);
    --accent-border: rgba(129, 140, 248, 0.28);
    --spotlight: rgba(129, 140, 248, 0.14);
    --status-dot: #34D399;
    --status-soft: rgba(52, 211, 153, 0.12);
    --status-border: rgba(52, 211, 153, 0.26);
    --card-shadow: none;

    --font-display: 'Space Grotesk', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    --font-body: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    --font-mono: 'IBM Plex Mono', ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;

    --ease-out: cubic-bezier(0.22, 1, 0.36, 1);
    --ease-std: cubic-bezier(0.4, 0, 0.2, 1);
    --max-width: 1120px;
}

[data-theme="light"] {
    --bg: #FAFAFC;
    --bg-elevated: #FFFFFF;
    --bg-subtle: #F2F3F7;
    --bg-glass: rgba(250, 250, 252, 0.82);
    --border: rgba(15, 23, 42, 0.09);
    --border-strong: rgba(15, 23, 42, 0.18);
    --highlight-top: rgba(255, 255, 255, 0.9);
    --text: #0F1117;
    --text-secondary: #4B5563;
    --text-muted: #6B7280;
    --accent: #4F46E5;
    --accent-strong: #4338CA;
    --accent-hover: #3730A3;
    --accent-soft: rgba(79, 70, 229, 0.08);
    --accent-border: rgba(79, 70, 229, 0.22);
    --spotlight: rgba(79, 70, 229, 0.08);
    --status-dot: #10B981;
    --status-soft: rgba(16, 185, 129, 0.10);
    --status-border: rgba(16, 185, 129, 0.24);
    --card-shadow: 0 1px 2px rgba(15, 23, 42, 0.04), 0 8px 24px rgba(15, 23, 42, 0.04);
}

html[data-theme="dark"] { color-scheme: dark; }
html[data-theme="light"] { color-scheme: light; }

*, *::before, *::after {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

html {
    scroll-behavior: smooth;
    overflow-x: clip;
}

body {
    font-family: var(--font-body);
    font-size: 16px;
    line-height: 1.6;
    color: var(--text);
    background-color: var(--bg);
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
    overflow-x: clip;
    position: relative;
}

.ambient-bg {
    position: fixed;
    inset: 0;
    pointer-events: none;
    z-index: -1;
    overflow: hidden;
}

.ambient-bg::before {
    content: "";
    position: absolute;
    top: -160px;
    left: 50%;
    transform: translateX(-50%);
    width: min(1100px, 120vw);
    height: 520px;
    background: radial-gradient(ellipse at 50% 0%, rgba(99, 102, 241, 0.18), rgba(129, 140, 248, 0.05) 45%, transparent 72%);
    filter: blur(24px);
}

.ambient-bg::after {
    content: "";
    position: absolute;
    inset: 0;
    background-image:
        linear-gradient(to right, var(--border) 1px, transparent 1px),
        linear-gradient(to bottom, var(--border) 1px, transparent 1px);
    background-size: 64px 64px;
    mask-image: radial-gradient(ellipse 75% 45% at 50% 0%, #000 0%, transparent 80%);
    -webkit-mask-image: radial-gradient(ellipse 75% 45% at 50% 0%, #000 0%, transparent 80%);
    opacity: 0.45;
}

[data-theme="light"] .ambient-bg::before {
    background: radial-gradient(ellipse at 50% 0%, rgba(79, 70, 229, 0.10), rgba(99, 102, 241, 0.03) 45%, transparent 72%);
}

a { color: inherit; text-decoration: none; }
ul { list-style: none; }
img { max-width: 100%; height: auto; display: block; }
button { font: inherit; color: inherit; }

a:focus-visible,
button:focus-visible,
[role="button"]:focus-visible {
    outline: 2px solid var(--accent);
    outline-offset: 2px;
}

.container {
    width: 100%;
    max-width: var(--max-width);
    margin: 0 auto;
    padding: 0 20px;
}

@media (min-width: 768px) {
    .container { padding: 0 32px; }
}

/* Floating Glass Navbar */
.site-header {
    position: sticky;
    top: 0;
    z-index: 90;
    padding: 16px 20px 0;
}

.nav-shell {
    max-width: var(--max-width);
    margin: 0 auto;
    height: 60px;
    padding: 0 12px 0 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    background: var(--bg-glass);
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
    border: 1px solid var(--border);
    border-radius: 16px;
    box-shadow: inset 0 1px 0 var(--highlight-top), var(--card-shadow);
}

.brand-mark {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    font-family: var(--font-display);
    font-weight: 700;
    font-size: 1rem;
    letter-spacing: -0.02em;
    color: var(--text);
    white-space: nowrap;
}

.brand-dot {
    width: 8px;
    height: 8px;
    border-radius: 999px;
    background: var(--accent);
    box-shadow: 0 0 12px var(--accent);
}

.nav-links {
    display: none;
    align-items: center;
    gap: 4px;
}

.nav-link {
    padding: 8px 14px;
    border-radius: 10px;
    font-size: 0.9rem;
    font-weight: 500;
    color: var(--text-secondary);
    transition: color 180ms var(--ease-std), background-color 180ms var(--ease-std);
}

.nav-link:hover {
    color: var(--text);
    background: var(--bg-subtle);
}

.nav-link.is-current {
    color: var(--text);
    background: var(--accent-soft);
}

.nav-actions {
    display: flex;
    align-items: center;
    gap: 8px;
}

.cmd-trigger {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    height: 36px;
    padding: 0 12px;
    border-radius: 10px;
    border: 1px solid var(--border);
    background: var(--bg-elevated);
    color: var(--text-secondary);
    font-size: 0.82rem;
    cursor: pointer;
    transition: border-color 180ms var(--ease-std), color 180ms var(--ease-std), transform 150ms var(--ease-std);
}

.cmd-trigger:hover {
    border-color: var(--border-strong);
    color: var(--text);
}

.cmd-trigger:active { transform: scale(0.97); }

.cmd-kbd {
    font-family: var(--font-mono);
    font-size: 0.72rem;
    padding: 2px 6px;
    border-radius: 6px;
    background: var(--bg-subtle);
    border: 1px solid var(--border);
    color: var(--text-muted);
}

.icon-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 36px;
    height: 36px;
    border-radius: 10px;
    border: 1px solid var(--border);
    background: var(--bg-elevated);
    color: var(--text-secondary);
    cursor: pointer;
    transition: border-color 180ms var(--ease-std), color 180ms var(--ease-std), transform 150ms var(--ease-std);
}

.icon-btn:hover {
    border-color: var(--border-strong);
    color: var(--text);
}

.icon-btn:active { transform: scale(0.96); }

#theme-toggle .theme-icon { width: 18px; height: 18px; }
#theme-toggle .theme-icon-sun { display: none; }
#theme-toggle .theme-icon-moon { display: block; }
html[data-theme="dark"] #theme-toggle .theme-icon-sun { display: block; }
html[data-theme="dark"] #theme-toggle .theme-icon-moon { display: none; }

@media (min-width: 768px) {
    .nav-links { display: flex; }
    .nav-mobile-toggle { display: none; }
}

@media (max-width: 767px) {
    .cmd-trigger-label { display: none; }
}

@media (prefers-reduced-motion: no-preference) {
    html.js-reveal .reveal {
        opacity: 0;
        transform: translateY(16px);
        transition: opacity 520ms var(--ease-out), transform 520ms var(--ease-out);
    }
    html.js-reveal .reveal.is-visible {
        opacity: 1;
        transform: translateY(0);
    }
}
