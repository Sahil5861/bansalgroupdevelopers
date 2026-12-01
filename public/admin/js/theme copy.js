document.addEventListener('DOMContentLoaded', function () {

    const toggle = document.getElementById('themeToggle');
    const drawer = document.getElementById('themeDrawer');
    const overlay = document.getElementById('themeOverlay');
    const close = document.getElementById('themeClose');
    const applyBtn = document.getElementById('themeApply');

    if (!toggle || !drawer || !overlay || !close) {
        console.error('Theme customizer elements not found');
        return;
    }

    // OPEN DRAWER
    function openDrawer() {

        drawer.classList.add('active');
        overlay.classList.add('active');

        drawer.setAttribute('aria-hidden', 'false');

        document.body.style.overflow = 'hidden';

        if (typeof loadPreview === 'function') {
            loadPreview();
        }

        if (typeof updatePreview === 'function' &&
            typeof draftTheme !== 'undefined') {
            updatePreview(draftTheme);
        }
    }


    // CLOSE DRAWER
    function closeDrawer() {

        drawer.classList.remove('active');
        overlay.classList.remove('active');

        drawer.setAttribute('aria-hidden', 'true');

        document.body.style.overflow = '';
    }


    // EVENTS
    toggle.addEventListener('click', openDrawer);

    close.addEventListener('click', closeDrawer);

    overlay.addEventListener('click', closeDrawer);


    // ESCAPE KEY
    document.addEventListener('keydown', function (e) {

        if (e.key === 'Escape' && drawer.classList.contains('active')) {
            closeDrawer();
        }

    });

    window.saveTheme = function (theme) {

        $.ajax({
            url: window.BANSAL_THEME_CONFIG.updateUrl,
            method: 'POST',
    
            data: {
                _token: window.BANSAL_THEME_CONFIG.csrfToken,
    
                theme_primary: theme.primary,
                theme_accent: theme.accent,
                theme_background: theme.background,
                theme_text: theme.text,
    
                theme_layout: theme.layout,
                theme_mode: theme.mode,
    
                theme_preset: theme.preset,
                theme_font: theme.font
            },
    
            success: function (response) {
    
                if (response.status) {
                    alert(response.message || 'Theme updated successfully!');
                }
    
            },
    
            error: function (xhr) {
    
                console.error(xhr.responseJSON || xhr.responseText);
    
                alert('Failed to save theme.');
            }
        });
    
    };


    // APPLY THEME
    if (applyBtn) {

        applyBtn.addEventListener('click', function () {
            alert('hii')

            if (typeof saveTheme === 'function' &&
                typeof draftTheme !== 'undefined') {

                saveTheme(draftTheme);

            }

        });
    }

});