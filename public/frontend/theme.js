
document.addEventListener('DOMContentLoaded', function () {

    const toggle = document.getElementById('themeToggle');
    const drawer = document.getElementById('themeDrawer');
    const overlay = document.getElementById('themeOverlay');
    const close = document.getElementById('themeClose');
    const applyBtn = document.getElementById('themeApply');

    // Drawer functionality
    if (toggle && drawer && overlay && close) {

        function openDrawer() {
            drawer.classList.add('active');
            overlay.classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeDrawer() {
            drawer.classList.remove('active');
            overlay.classList.remove('active');
            document.body.style.overflow = '';
        }

        toggle.addEventListener('click', openDrawer);
        close.addEventListener('click', closeDrawer);
        overlay.addEventListener('click', closeDrawer);
    }

    // Apply theme
    if (applyBtn) {
        applyBtn.addEventListener('click', function () {

            // Get theme values from your existing theme controls
            const theme = {
                primary: document.getElementById('themePrimary')?.value,
                accent: document.getElementById('themeAccent')?.value,
                background: document.getElementById('themeBackground')?.value,
                text: document.getElementById('themeText')?.value,
                layout: document.querySelector('[name="theme_layout"]:checked')?.value || 'full',
                mode: document.querySelector('[name="theme_mode"]:checked')?.value || 'light'
            };

            saveTheme(theme);
        });
    }

});

// LIVE PREVIEW
window.updateThemePreview = function (theme) {

    const iframe = document.getElementById('themePreviewFrame');

    if (!iframe || !iframe.contentWindow) {
        return;
    }

    iframe.contentWindow.postMessage({
        type: 'LIVE_THEME_UPDATE',
        theme: theme
    }, window.location.origin);
};


// SAVE THEME
function saveTheme(theme) {

    $.ajax({
        url: "{{ route('frontend.theme.update') }}",
        method: "POST",
        data: {
            _token: "{{ csrf_token() }}",
            theme_primary: theme.primary,
            theme_accent: theme.accent,
            theme_background: theme.background,
            theme_text: theme.text,
            theme_layout: theme.layout,
            theme_mode: theme.mode
        },

        success: function (response) {

            if (response.status) {
                alert(response.message);
            }
        },

        error: function (xhr) {
            console.error(xhr.responseJSON || xhr.responseText);
        }
    });
}
