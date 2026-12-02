(function () {

    window.addEventListener('message', function (event) {

        if (event.origin !== window.location.origin) {
            return;
        }

        const data = event.data;


        console.log(data);
        

        if (!data || data.type !== 'LIVE_THEME_UPDATE') {
            return;
        }

        const theme = data.theme;

        if (!theme) {
            return;
        }

        const runtime = window.BANSAL_THEME_RUNTIME || {};
        const presets = runtime.presets || {};
        const fonts = runtime.fonts || {};

        const preset = presets[theme.preset] || {};

        // ------------------------------------------
        // LOGO UPDATE
        // ------------------------------------------

        const themeLogo = theme.logo || preset.logo;

        if (themeLogo) {

            const logoUrl = themeLogo.startsWith('http') || themeLogo.startsWith('/')
                ? themeLogo
                : '/' + themeLogo.replace(/^\/+/, '');

            document.querySelectorAll('[data-theme-logo]').forEach(function(img) {
                img.src = logoUrl;
            });
        }

        const isDark = theme.mode === 'dark';

        const root = document.documentElement;

        // ------------------------------------------
        // BASIC THEME VARIABLES
        // ------------------------------------------

        root.style.setProperty('--c-navy', theme.primary);
        root.style.setProperty('--c-navy-deep', preset.primary_deep || theme.primary);

        root.style.setProperty('--c-sea', theme.accent);
        root.style.setProperty('--c-accent', theme.accent);
        root.style.setProperty('--c-cream', theme.background);
        root.style.setProperty('--c-text', theme.text);

        root.style.setProperty('--c-heading', isDark ? '#f8fafc' : theme.primary);

        root.style.setProperty('--c-nav-bg', theme.background);

        root.style.setProperty(
            '--c-footer-bg',
            isDark ? '#090d12' : theme.primary
        );

        root.style.setProperty('--c-cta-bg', preset.mint || theme.accent);

        // ------------------------------------------
        // SURFACE / SECONDARY VARIABLES
        // ------------------------------------------

        root.style.setProperty(
            '--c-surface',
            preset.surface || (isDark ? '#151c26' : '#ffffff')
        );

        root.style.setProperty(
            '--c-mist',
            preset.mist || (isDark ? '#121821' : '#edf5f3')
        );

        root.style.setProperty(
            '--c-sand',
            preset.sand || (isDark ? '#1a222d' : '#f3e8d7')
        );

        root.style.setProperty(
            '--c-mint',
            preset.mint || (isDark ? '#1f2833' : '#bfe6dc')
        );

        root.style.setProperty(
            '--c-mint-soft',
            preset.mint_soft || (isDark ? '#1b242e' : '#e6f4ef')
        );

        root.style.setProperty(
            '--c-line',
            preset.line || (isDark ? '#283240' : '#d9e6e4')
        );

        root.style.setProperty(
            '--c-muted',
            preset.muted || (isDark ? '#9aa5b4' : '#5f7385')
        );

        root.style.setProperty(
            '--c-strip-bg',
            preset.strip_bg || (isDark ? '#070a0e' : theme.primary)
        );

        root.style.setProperty(
            '--c-gold',
            preset.gold || '#c99a2e'
        );

        // ------------------------------------------
        // BUTTON TEXT COLORS
        // ------------------------------------------

        function getContrastColor(hex) {

            hex = hex.replace('#', '');

            if (hex.length !== 6) {
                return '#ffffff';
            }

            const r = parseInt(hex.substring(0, 2), 16);
            const g = parseInt(hex.substring(2, 4), 16);
            const b = parseInt(hex.substring(4, 6), 16);

            const luminance = (0.299 * r + 0.587 * g + 0.114 * b);

            return luminance > 160 ? '#111827' : '#ffffff';
        }

        root.style.setProperty(
            '--c-btn-primary-text',
            getContrastColor(theme.primary)
        );

        root.style.setProperty(
            '--c-btn-accent-text',
            getContrastColor(theme.accent)
        );

        // ------------------------------------------
        // MODE & LAYOUT
        // ------------------------------------------

        root.setAttribute('data-theme-mode', theme.mode || 'light');
        root.setAttribute('data-theme-layout', theme.layout || 'full');
        root.setAttribute('data-theme-preset', theme.preset || 'custom');

        root.style.colorScheme = theme.mode || 'light';

        // ------------------------------------------
        // FONT
        // ------------------------------------------

        const font = fonts[theme.font] || {};

        if (font.display) {
            root.style.setProperty('--f-display', font.display);
        }

        if (font.body) {
            root.style.setProperty('--f-body', font.body);
        }

        if (font.logo) {
            root.style.setProperty('--f-logo', font.logo);
        }

        root.style.setProperty(
            '--bs-body-font-family',
            font.body || 'system-ui, sans-serif'
        );

        // ------------------------------------------
        // GOOGLE FONT LINK
        // ------------------------------------------

        if (font.google_query) {

            let fontLink = document.getElementById('dynamic-theme-font-link');

            if (fontLink) {

                fontLink.href =
                    'https://fonts.googleapis.com/css2?' +
                    font.google_query +
                    '&display=swap';
            }
        }

    });

})();